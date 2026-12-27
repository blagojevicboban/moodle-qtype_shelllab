<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Integrity and structure checks for ShellLab snapshots.
 *
 * @package    qtype_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_shelllab\local;

/**
 * Validates size, schema, subsystem records, Git SHA-1 object hashes and command history timestamps.
 *
 * @package    qtype_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class snapshot_integrity {
    /** @var int Largest snapshot in bytes (the same limit as filter_shelllab/snapshot-lazy). */
    public const MAX_BYTES = 262144;

    /** @var int Seconds the virtual clock moves for every command line. */
    public const CLOCK_STEP = 60;

    /** @var string A command line that can create commits. */
    public const COMMIT_COMMANDS = '/\bgit\b.*\b(commit|merge|revert|cherry-pick|rebase|pull|stash)\b|\bgh\b.*\bpr\b.*\bmerge\b/';

    /**
     * Is the simulated GitHub state of a remote repository well formed, and is a merged pull request backed by a commit?
     *
     * @param array $repo
     * @return bool
     */
    private static function hub_is_valid(array $repo): bool {
        $hub = $repo['hub'];
        if (!is_array($hub)) {
            return false;
        }
        foreach (['issues' => 200, 'prs' => 200, 'runs' => 100] as $list => $max) {
            if (!is_array($hub[$list] ?? null) || count($hub[$list]) > $max) {
                return false;
            }
        }
        foreach ($hub['issues'] as $issue) {
            if (
                !is_array($issue) || !is_int($issue['number'] ?? null) || !is_string($issue['title'] ?? null)
                    || !in_array($issue['state'] ?? '', ['open', 'closed'], true)
            ) {
                return false;
            }
        }
        foreach ($hub['prs'] as $pr) {
            if (
                !is_array($pr) || !is_int($pr['number'] ?? null) || !is_string($pr['title'] ?? null)
                    || !is_string($pr['head'] ?? null) || !is_string($pr['base'] ?? null)
                    || !in_array($pr['state'] ?? '', ['open', 'closed', 'merged'], true)
            ) {
                return false;
            }
            if ($pr['state'] === 'merged' && !isset($repo['objects'][$pr['mergeCommit'] ?? ''])) {
                return false;
            }
        }
        foreach ($hub['runs'] as $run) {
            if (
                !is_array($run) || !is_string($run['workflow'] ?? null) || !is_string($run['path'] ?? null)
                    || !is_string($run['branch'] ?? null) || !is_string($run['event'] ?? null)
                    || !in_array($run['conclusion'] ?? '', ['success', 'failure'], true)
            ) {
                return false;
            }
        }
        return true;
    }

    /**
     * Are the service records of a snapshot well formed?
     *
     * @param mixed $services
     * @return bool
     */
    private static function services_are_valid($services): bool {
        if (!is_array($services)) {
            return false;
        }
        foreach ($services as $service) {
            if (
                !is_array($service) || !is_string($service['name'] ?? null)
                    || !in_array($service['active'] ?? null, ['active', 'inactive', 'failed'], true)
                    || !is_bool($service['enabled'] ?? null)
            ) {
                return false;
            }
        }
        return true;
    }

    /**
     * Are the partition records of a snapshot well formed?
     *
     * @param mixed $disks
     * @return bool
     */
    private static function disks_are_valid($disks): bool {
        if (!is_array($disks)) {
            return false;
        }
        foreach ($disks as $partition) {
            if (!is_array($partition) || !is_int($partition['sectors'] ?? null)) {
                return false;
            }
            foreach (['device', 'fstype', 'label', 'mountpoint'] as $key) {
                if (!is_string($partition[$key] ?? null)) {
                    return false;
                }
            }
        }
        return true;
    }

    /**
     * Is the package list of a snapshot well formed?
     *
     * @param mixed $packages
     * @return bool
     */
    private static function packages_are_valid($packages): bool {
        return is_array($packages) && count(array_filter($packages, 'is_string')) === count($packages);
    }

    /**
     * Are the quota records of a snapshot well formed?
     *
     * @param mixed $quotas
     * @return bool
     */
    private static function quotas_are_valid($quotas): bool {
        if (!is_array($quotas)) {
            return false;
        }
        foreach ($quotas as $quota) {
            if (
                !is_array($quota) || !in_array($quota['type'] ?? null, ['user', 'group'], true)
                    || !is_string($quota['name'] ?? null)
            ) {
                return false;
            }
            foreach (['bsoft', 'bhard', 'isoft', 'ihard'] as $key) {
                if (!is_int($quota[$key] ?? null) && !is_float($quota[$key] ?? null)) {
                    return false;
                }
            }
        }
        return true;
    }

    /**
     * Check size, structure, Git object ids and the history; returns the error key or null.
     *
     * @param string $json
     * @param int $startclock
     * @param array|null $snap the decoded snapshot (output)
     * @return string|null toolarge, invalid, integrity or history
     */
    public static function validate(string $json, int $startclock, ?array &$snap = null): ?string {
        if (strlen($json) > self::MAX_BYTES) {
            return 'toolarge';
        }
        $snap = json_decode($json, true);
        if (is_array($snap) && !empty($snap['toolarge'])) {
            // The attempt marks a snapshot it could not send because of the size limit.
            return 'toolarge';
        }
        if (
            !is_array($snap) || ($snap['schema'] ?? '') !== 'shelllab-snapshot-v1' || !is_array($snap['files'] ?? null)
                || !is_array($snap['repos'] ?? null) || !is_array($snap['history'] ?? null)
                || !is_string($snap['cwd'] ?? null)
        ) {
            return 'invalid';
        }
        foreach ($snap['history'] as $line) {
            if (!is_string($line)) {
                return 'invalid';
            }
        }
        foreach ($snap['files'] as $path => $file) {
            if (
                !is_string($path) || !is_array($file) || !in_array($file['type'] ?? '', ['file', 'dir', 'link'], true)
                    || !is_string($file['mode'] ?? null)
                    || ($file['type'] === 'file' && !is_string($file['content'] ?? null))
                    || ($file['type'] === 'link' && !is_string($file['target'] ?? null))
                    || (isset($file['acl']) && ($file['type'] === 'link' || !is_string($file['acl'])))
                    || (isset($file['defaultAcl']) && ($file['type'] !== 'dir' || !is_string($file['defaultAcl'])))
            ) {
                return 'invalid';
            }
        }
        if (isset($snap['quotas']) && !self::quotas_are_valid($snap['quotas'])) {
            return 'invalid';
        }
        if (isset($snap['services']) && !self::services_are_valid($snap['services'])) {
            return 'invalid';
        }
        if (isset($snap['disks']) && !self::disks_are_valid($snap['disks'])) {
            return 'invalid';
        }
        if (isset($snap['packages']) && !self::packages_are_valid($snap['packages'])) {
            return 'invalid';
        }
        foreach ($snap['repos'] as $repo) {
            if (!is_array($repo) || !self::repo_is_consistent($repo)) {
                return 'integrity';
            }
            if (isset($repo['hub']) && !self::hub_is_valid($repo)) {
                return 'invalid';
            }
        }
        // The clock moves 60 s for every command line, starting at the scenario's clock or later.
        $start = $snap['startClock'] ?? null;
        $clock = $snap['clock'] ?? null;
        if (
            !is_int($start) || !is_int($clock) || $start < $startclock
                || $clock !== $start + self::CLOCK_STEP * count($snap['history'])
        ) {
            return 'history';
        }
        // A commit made by the student must carry the time of a command line that ran git.
        foreach ($snap['repos'] as $repo) {
            foreach ($repo['objects'] as $obj) {
                if ($obj['type'] !== 'commit') {
                    continue;
                }
                $t = $obj['committer']['time'];
                if ($t <= $start) {
                    continue;
                }
                $k = intdiv($t - $start, self::CLOCK_STEP);
                if (
                    ($t - $start) % self::CLOCK_STEP !== 0 || $k < 1 || $k > count($snap['history'])
                        || !preg_match(self::COMMIT_COMMANDS, $snap['history'][$k - 1])
                ) {
                    return 'history';
                }
            }
        }
        return null;
    }

    /**
     * Recompute every object id of a repository and check that all references point to objects of the right type.
     *
     * @param array $repo
     * @return bool
     */
    public static function repo_is_consistent(array $repo): bool {
        $objects = $repo['objects'] ?? null;
        if (
            !is_array($objects) || !is_array($repo['refs'] ?? null) || !is_array($repo['index'] ?? null)
                || !is_string($repo['root'] ?? null) || !is_array($repo['head'] ?? null)
        ) {
            return false;
        }
        $typeof = function ($id) use ($objects) {
            return is_string($id) && isset($objects[$id]['type']) ? $objects[$id]['type'] : null;
        };
        foreach ($objects as $id => $obj) {
            if (!is_string($id) || !preg_match('/^[0-9a-f]{40}$/', $id) || !is_array($obj)) {
                return false;
            }
            $body = self::object_body($obj);
            if ($body === null || sha1($obj['type'] . ' ' . strlen($body) . "\0" . $body) !== $id) {
                return false;
            }
            if ($obj['type'] === 'tree') {
                foreach ($obj['entries'] as $e) {
                    $want = $e['mode'] === '40000' ? 'tree' : 'blob';
                    if ($typeof($e['hash']) !== $want) {
                        return false;
                    }
                }
            } else if ($obj['type'] === 'commit') {
                if ($typeof($obj['tree']) !== 'tree') {
                    return false;
                }
                foreach ($obj['parents'] as $p) {
                    if ($typeof($p) !== 'commit') {
                        return false;
                    }
                }
            } else if ($obj['type'] === 'tag') {
                if ($typeof($obj['object']) !== ($obj['objectType'] ?? null)) {
                    return false;
                }
            }
        }
        foreach ($repo['refs'] as $name => $id) {
            $t = $typeof($id);
            if (!is_string($name) || ($t !== 'commit' && !(strpos($name, 'refs/tags/') === 0 && $t === 'tag'))) {
                return false;
            }
        }
        if (isset($repo['head']['detached']) && $typeof($repo['head']['detached']) !== 'commit') {
            return false;
        }
        foreach ($repo['index'] as $entry) {
            if (!is_array($entry)) {
                return false;
            }
            if (!isset($entry['conflict']) && $typeof($entry['hash'] ?? null) !== 'blob') {
                return false;
            }
        }
        return true;
    }

    /**
     * The serialised body of a Git object, as git hashes it, or null when the object is malformed.
     *
     * @param array $obj
     * @return string|null
     */
    public static function object_body(array $obj): ?string {
        switch ($obj['type'] ?? '') {
            case 'blob':
                return is_string($obj['content'] ?? null) ? $obj['content'] : null;
            case 'tree':
                if (!is_array($obj['entries'] ?? null)) {
                    return null;
                }
                $body = '';
                foreach ($obj['entries'] as $e) {
                    if (
                        !is_array($e) || !in_array($e['mode'] ?? '', ['40000', '100644', '100755', '120000'], true)
                            || !is_string($e['name'] ?? null) || $e['name'] === '' || strpos($e['name'], '/') !== false
                            || !preg_match('/^[0-9a-f]{40}$/', $e['hash'] ?? '')
                    ) {
                        return null;
                    }
                    $body .= $e['mode'] . ' ' . $e['name'] . "\0" . hex2bin($e['hash']);
                }
                return $body;
            case 'commit':
                if (
                    !is_string($obj['tree'] ?? null) || !is_array($obj['parents'] ?? null) || !is_string($obj['message'] ?? null)
                        || !self::valid_person($obj['author'] ?? null) || !self::valid_person($obj['committer'] ?? null)
                ) {
                    return null;
                }
                $person = function (array $p): string {
                    return $p['name'] . ' <' . $p['email'] . '> ' . $p['time'] . ' ' . ($p['tz'] ?? '+0000');
                };
                $text = 'tree ' . $obj['tree'] . "\n";
                foreach ($obj['parents'] as $parent) {
                    $text .= 'parent ' . $parent . "\n";
                }
                return $text . 'author ' . $person($obj['author']) . "\ncommitter " . $person($obj['committer']) . "\n\n" .
                    $obj['message'];
            case 'tag':
                if (
                    !is_string($obj['object'] ?? null) || !is_string($obj['objectType'] ?? null)
                        || !is_string($obj['tag'] ?? null) || !is_string($obj['message'] ?? null)
                        || !self::valid_person($obj['tagger'] ?? null)
                ) {
                    return null;
                }
                $p = $obj['tagger'];
                return 'object ' . $obj['object'] . "\ntype " . $obj['objectType'] . "\ntag " . $obj['tag'] . "\ntagger " .
                    $p['name'] . ' <' . $p['email'] . '> ' . $p['time'] . ' ' . ($p['tz'] ?? '+0000') . "\n\n" . $obj['message'];
            default:
                return null;
        }
    }

    /**
     * Is this an author or committer?
     *
     * @param mixed $p
     * @return bool
     */
    private static function valid_person($p): bool {
        return is_array($p) && is_string($p['name'] ?? null) && is_string($p['email'] ?? null) && is_int($p['time'] ?? null);
    }
}
