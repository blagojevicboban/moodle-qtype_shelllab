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
 * Server side verifier of ShellLab snapshots.
 *
 * @package    qtype_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_shelllab\local;

/**
 * Checks a snapshot (files, Git repositories, command history) against the assertions of a question.
 *
 * The PHP twin of filter_shelllab/grader; both are tested on tests/fixtures/grading.json. Before the assertions it
 * checks the structure and size of the snapshot, recomputes the SHA-1 id of every Git object and checks that new
 * commits fit the command history and the virtual clock. The server does not run the commands again.
 *
 * @package    qtype_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class verifier {
    /** @var int Largest snapshot in bytes (the same limit as filter_shelllab/snapshot). */
    public const MAX_BYTES = 262144;

    /** @var int Seconds the virtual clock moves for every command line. */
    public const CLOCK_STEP = 60;

    /** @var string A command line that can create commits. */
    public const COMMIT_COMMANDS = '/\bgit\b.*\b(commit|merge|revert|cherry-pick|rebase|pull|stash)\b|\bgh\b.*\bpr\b.*\bmerge\b/';

    /** @var string[] Known assertion types. */
    public const TYPES = ['file_exists', 'dir_exists', 'file_not_exists', 'file_content_equals', 'file_content_regex',
        'file_mode', 'file_owner', 'file_acl', 'quota_limits',
        'sudo_allowed', 'service_state', 'disk_partition', 'mounted', 'package_state', 'symlink_target', 'cwd_equals',
        'command_used', 'command_not_used',
        'max_commands', 'last_exit_code', 'git_branch_exists', 'git_head_branch', 'git_commit_count', 'git_file_tracked',
        'git_file_not_tracked', 'git_clean_working_tree', 'git_merged_into', 'git_tag_exists', 'git_remote_synced',
        'gh_issue', 'gh_pr', 'gh_run', 'file_yaml'];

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
     * Verify and grade a snapshot.
     *
     * @param string $json the snapshot sent by the attempt
     * @param array $assertions checks of the question
     * @param int $startclock the virtual clock of the scenario (earliest possible start of the student)
     * @return array ['fraction' => float, 'results' => array, 'error' => string|null]
     */
    public static function verify(string $json, array $assertions, int $startclock): array {
        $error = self::validate($json, $startclock, $snap);
        if ($error !== null) {
            return ['fraction' => 0.0, 'results' => [], 'error' => $error];
        }
        return self::grade($snap, $assertions) + ['error' => null];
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

    /**
     * Grade a valid snapshot.
     *
     * @param array $snap
     * @param array $assertions
     * @return array ['fraction' => float, 'results' => array of ['index', 'type', 'passed', 'weight']]
     */
    public static function grade(array $snap, array $assertions): array {
        $results = [];
        $total = 0.0;
        $got = 0.0;
        foreach (array_values($assertions) as $index => $a) {
            $a = is_array($a) ? $a : [];
            $type = $a['type'] ?? '';
            $weight = (float)($a['weight'] ?? 1);
            $weight = $weight > 0 ? $weight : 0.0;
            $passed = in_array($type, self::TYPES, true) && self::check($snap, $a);
            $results[] = ['index' => $index, 'type' => $type, 'passed' => $passed, 'weight' => $weight];
            $total += $weight;
            $got += $passed ? $weight : 0;
        }
        return ['fraction' => $total > 0 ? $got / $total : 0.0, 'results' => $results];
    }

    /**
     * Normalise a path (no "." or "..", no trailing slash).
     *
     * @param string $path
     * @return string
     */
    public static function norm(string $path): string {
        $parts = [];
        foreach (explode('/', $path) as $p) {
            if ($p === '' || $p === '.') {
                continue;
            }
            if ($p === '..') {
                array_pop($parts);
            } else {
                $parts[] = $p;
            }
        }
        return '/' . implode('/', $parts);
    }

    /**
     * Names of the commands of a command line (first word of every pipeline part).
     *
     * @param string $line
     * @return string[]
     */
    public static function command_names(string $line): array {
        $names = [];
        foreach (preg_split('/\|\||&&|[|;&\n]/', $line) as $part) {
            $part = preg_replace('/^(?:[A-Za-z_][A-Za-z0-9_]*=\S*\s+)*/', '', trim($part));
            $word = preg_split('/\s+/', $part)[0];
            if ($word !== '') {
                $names[] = $word;
            }
        }
        return $names;
    }

    /**
     * A JavaScript style pattern as a PCRE pattern.
     *
     * @param string $pattern
     * @param string $flags
     * @return string
     */
    private static function pcre(string $pattern, string $flags): string {
        return '/' . str_replace('/', '\/', $pattern) . '/u' . $flags;
    }

    /**
     * Commit id of a branch or HEAD.
     *
     * @param array $repo
     * @param string|null $name
     * @return string|null
     */
    private static function tip(array $repo, ?string $name): ?string {
        if ($name === null || $name === '' || $name === 'HEAD') {
            if (isset($repo['head']['detached'])) {
                return $repo['head']['detached'];
            }
            return $repo['refs'][$repo['head']['ref'] ?? ''] ?? null;
        }
        return $repo['refs']['refs/heads/' . $name] ?? null;
    }

    /**
     * Ancestors of a commit, itself included.
     *
     * @param array $repo
     * @param string|null $id
     * @return array id => true
     */
    private static function ancestors(array $repo, ?string $id): array {
        $seen = [];
        $stack = $id ? [$id] : [];
        while ($stack) {
            $c = array_pop($stack);
            if (isset($seen[$c]) || ($repo['objects'][$c]['type'] ?? '') !== 'commit') {
                continue;
            }
            $seen[$c] = true;
            foreach ($repo['objects'][$c]['parents'] as $p) {
                $stack[] = $p;
            }
        }
        return $seen;
    }

    /**
     * Files of a tree: path => blob id.
     *
     * @param array $repo
     * @param string $treeid
     * @param string $prefix
     * @return array
     */
    private static function tree_files(array $repo, string $treeid, string $prefix = ''): array {
        $out = [];
        foreach ($repo['objects'][$treeid]['entries'] ?? [] as $e) {
            if ($e['mode'] === '40000') {
                $out += self::tree_files($repo, $e['hash'], $prefix . $e['name'] . '/');
            } else {
                $out[$prefix . $e['name']] = $e['hash'];
            }
        }
        return $out;
    }

    /**
     * Is the work tree identical to HEAD (nothing staged, changed or untracked)? Untracked files that the ignore rules
     * ignore do not count, as in git status.
     *
     * @param array $snap
     * @param array $repo
     * @return bool
     */
    private static function clean_tree(array $snap, array $repo): bool {
        if (!empty($repo['merge'])) {
            return false;
        }
        $head = self::tip($repo, 'HEAD');
        $committed = $head ? self::tree_files($repo, $repo['objects'][$head]['tree']) : [];
        $index = $repo['index'];
        $prefix = $repo['root'] === '/' ? '/' : $repo['root'] . '/';
        $work = [];
        foreach ($snap['files'] as $path => $f) {
            if (strpos($path, $prefix) !== 0 || $f['type'] === 'dir') {
                continue;
            }
            $rel = substr($path, strlen($prefix));
            if ($rel === '.git' || strpos($rel, '.git/') === 0) {
                continue;
            }
            $content = $f['type'] === 'link' ? $f['target'] : $f['content'];
            $work[$rel] = sha1('blob ' . strlen($content) . "\0" . $content);
        }
        $ignore = null;
        foreach (array_keys($committed + $index + $work) as $k) {
            $i = $index[$k] ?? null;
            if (!$i && !isset($committed[$k])) {
                $ignore = $ignore ?? new ignore_rules($snap, $repo);
                if ($ignore->ignored((string)$k, false)) {
                    continue;
                }
            }
            if (
                !$i || isset($i['conflict']) || ($i['hash'] ?? null) !== ($committed[$k] ?? null)
                    || ($work[$k] ?? null) !== ($committed[$k] ?? null)
            ) {
                return false;
            }
        }
        return true;
    }

    /**
     * Format 3 permission bits (0..7) as rwx.
     *
     * @param int $n
     * @return string
     */
    private static function rwx_text(int $n): string {
        return (($n & 4) ? 'r' : '-') . (($n & 2) ? 'w' : '-') . (($n & 1) ? 'x' : '-');
    }

    /**
     * Parse and canonicalise one expected ACL entry like "u:ana:rw" or "default:group:devs:r-x".
     *
     * @param string $raw
     * @return array|null [bool $isdefault, string $entry]
     */
    private static function parse_acl_entry(string $raw): ?array {
        $tags = ['u' => 'user', 'user' => 'user', 'g' => 'group', 'group' => 'group',
            'm' => 'mask', 'mask' => 'mask', 'o' => 'other', 'other' => 'other'];
        $parts = explode(':', trim($raw));
        $isdefault = false;
        if ($parts[0] === 'd' || $parts[0] === 'default') {
            $isdefault = true;
            array_shift($parts);
        }
        if (count($parts) !== 3 || !isset($tags[$parts[0]])) {
            return null;
        }
        $tag = $tags[$parts[0]];
        $who = $parts[1];
        if (($tag === 'mask' || $tag === 'other') && $who !== '') {
            return null;
        }
        $p = $parts[2];
        $perm = null;
        if (preg_match('/^[0-7]$/', $p) === 1) {
            $perm = self::rwx_text((int)$p);
        } else if (preg_match('/^[rwx-]{1,3}$/', $p) === 1) {
            $counts = ['r' => 0, 'w' => 0, 'x' => 0];
            $len = strlen($p);
            for ($i = 0; $i < $len; $i++) {
                $c = $p[$i];
                if ($c !== '-' && ++$counts[$c] > 1) {
                    return null;
                }
            }
            $perm = ($counts['r'] ? 'r' : '-') . ($counts['w'] ? 'w' : '-') . ($counts['x'] ? 'x' : '-');
        }
        return $perm !== null ? [$isdefault, $tag . ':' . $who . ':' . $perm] : null;
    }

    /**
     * Check that every comma-separated ACL entry in expected is present on the file snapshot.
     *
     * @param array|null $file
     * @param mixed $expected
     * @return bool
     */
    private static function check_acl(?array $file, $expected): bool {
        if ($file === null || $file['type'] === 'link' || !is_string($expected) || trim($expected) === '') {
            return false;
        }
        if (isset($file['acl']) && is_string($file['acl']) && $file['acl'] !== '') {
            $access = explode(',', $file['acl']);
        } else {
            $m = octdec($file['mode']);
            $access = [
                'user::' . self::rwx_text(($m >> 6) & 7),
                'group::' . self::rwx_text(($m >> 3) & 7),
                'other::' . self::rwx_text($m & 7),
            ];
        }
        $def = $file['type'] === 'dir' && isset($file['defaultAcl']) && is_string($file['defaultAcl']) && $file['defaultAcl'] !== ''
            ? explode(',', $file['defaultAcl']) : [];
        foreach (explode(',', $expected) as $item) {
            $parsed = self::parse_acl_entry($item);
            if ($parsed === null) {
                return false;
            }
            [$isdefault, $entry] = $parsed;
            if (!in_array($entry, $isdefault ? $def : $access, true)) {
                return false;
            }
        }
        return true;
    }

    /**
     * Check a partition: expected holds words like "500M" (exact size), "ext4", "vfat", "swap", "unformatted",
     * "label=data", "active" (swap in use), "gpt" (the kind of table), "extended" or "logical".
     *
     * @param array $snap
     * @param array $a assertion with device
     * @return bool
     */
    private static function check_partition(array $snap, array $a): bool {
        $expected = $a['expected'] ?? null;
        if (!is_string($expected) || trim($expected) === '') {
            return false;
        }
        $record = null;
        foreach (is_array($snap['disks'] ?? null) ? $snap['disks'] : [] as $partition) {
            if (is_array($partition) && ($partition['device'] ?? null) === ($a['device'] ?? null)) {
                $record = $partition;
                break;
            }
        }
        if ($record === null) {
            return false;
        }
        foreach (preg_split('/\s+/', trim($expected)) as $word) {
            if (preg_match('/^([0-9]{1,9})([KMG])$/D', $word, $m)) {
                // Sectors of 512 bytes.
                $holds = ($record['sectors'] ?? null) === (int)$m[1] * ['K' => 2, 'M' => 2048, 'G' => 2097152][$m[2]];
            } else if ($word === 'ext4' || $word === 'vfat' || $word === 'swap') {
                $holds = ($record['fstype'] ?? null) === $word;
            } else if ($word === 'active') {
                $holds = ($record['mountpoint'] ?? null) === '[SWAP]';
            } else if ($word === 'gpt') {
                $holds = ($record['table'] ?? null) === 'gpt';
            } else if ($word === 'extended') {
                $holds = ($record['table'] ?? null) === 'dos' && in_array($record['type'] ?? null, ['5', '85'], true);
            } else if ($word === 'logical') {
                $holds = ($record['table'] ?? null) === 'dos' &&
                    preg_match('/[0-9]+$/D', (string)($record['device'] ?? ''), $number) && (int)$number[0] > 4;
            } else if ($word === 'unformatted') {
                $holds = ($record['fstype'] ?? null) === '';
            } else {
                $holds = strncmp($word, 'label=', 6) === 0 && ($record['label'] ?? null) === (string)substr($word, 6);
            }
            if (!$holds) {
                return false;
            }
        }
        return true;
    }

    /**
     * Check a package: expected is "installed" or "removed".
     *
     * @param array $snap
     * @param array $a assertion with package
     * @return bool
     */
    private static function check_package(array $snap, array $a): bool {
        if (!is_array($snap['packages'] ?? null) || !is_string($a['package'] ?? null) || $a['package'] === '') {
            return false;
        }
        $installed = in_array($a['package'], $snap['packages'], true);
        $expected = $a['expected'] ?? null;
        return $expected === 'installed' ? $installed : $expected === 'removed' && !$installed;
    }

    /**
     * Check that a partition (the one given, or any) is mounted on a directory.
     *
     * @param array $snap
     * @param array $a assertion with path and optionally device
     * @return bool
     */
    private static function check_mounted(array $snap, array $a): bool {
        if (!is_string($a['path'] ?? null) || $a['path'] === '') {
            return false;
        }
        $path = self::norm($a['path']);
        foreach (is_array($snap['disks'] ?? null) ? $snap['disks'] : [] as $partition) {
            if (
                is_array($partition) && ($partition['mountpoint'] ?? null) === $path
                    && (!is_string($a['device'] ?? null) || ($partition['device'] ?? null) === $a['device'])
            ) {
                return true;
            }
        }
        return false;
    }

    /**
     * Check a service: expected holds words of "active", "inactive", "failed", "enabled" and "disabled" that must all hold.
     *
     * @param array $snap
     * @param array $a assertion with service
     * @return bool
     */
    private static function check_service(array $snap, array $a): bool {
        $name = is_string($a['service'] ?? null) ? preg_replace('/\.service$/D', '', $a['service']) : '';
        $expected = $a['expected'] ?? null;
        if (!is_string($expected) || trim($expected) === '') {
            return false;
        }
        $record = null;
        foreach (is_array($snap['services'] ?? null) ? $snap['services'] : [] as $service) {
            if (is_array($service) && ($service['name'] ?? null) === $name) {
                $record = $service;
                break;
            }
        }
        if ($record === null) {
            return false;
        }
        foreach (preg_split('/\s+/', trim($expected)) as $word) {
            if ($word === 'enabled' || $word === 'disabled') {
                $holds = ($record['enabled'] ?? null) === ($word === 'enabled');
            } else {
                $holds = in_array($word, ['active', 'inactive', 'failed'], true) && ($record['active'] ?? null) === $word;
            }
            if (!$holds) {
                return false;
            }
        }
        return true;
    }

    /**
     * Check the limits of a user or group: expected is "bsoft bhard isoft ihard" as setquota takes them.
     *
     * @param array $snap
     * @param array $a assertion with user or group
     * @return bool
     */
    private static function check_quota(array $snap, array $a): bool {
        $type = isset($a['group']) && is_string($a['group']) ? 'group' : 'user';
        $name = $a[$type] ?? null;
        $expected = $a['expected'] ?? null;
        $fields = is_string($expected) ? preg_split('/\s+/', trim($expected)) : [];
        if (!is_string($name) || $name === '' || count($fields) !== 4) {
            return false;
        }
        $record = ['bsoft' => 0, 'bhard' => 0, 'isoft' => 0, 'ihard' => 0];
        foreach (is_array($snap['quotas'] ?? null) ? $snap['quotas'] : [] as $quota) {
            if (is_array($quota) && ($quota['type'] ?? null) === $type && ($quota['name'] ?? null) === $name) {
                $record = $quota;
                break;
            }
        }
        $space = ['' => 1, 'K' => 1, 'M' => 1024, 'G' => 1048576, 'T' => 1073741824];
        $count = ['' => 1, 'k' => 1000, 'm' => 1000000, 'g' => 1000000000, 't' => 1000000000000];
        foreach (['bsoft', 'bhard', 'isoft', 'ihard'] as $i => $key) {
            $units = $i < 2 ? $space : $count;
            if (!preg_match('/^([0-9]{1,12})([A-Za-z]?)$/D', $fields[$i], $m) || !isset($units[$m[2]])) {
                return false;
            }
            if ((float)$m[1] * $units[$m[2]] !== (float)($record[$key] ?? -1)) {
                return false;
            }
        }
        return true;
    }

    /**
     * May a user run a command with sudo under the rules in the files? The command is written with its full path;
     * expected false asks that the user may not run it.
     *
     * @param array $snap
     * @param array $a assertion with user, command, [runas], [expected]
     * @return bool
     */
    private static function check_sudo(array $snap, array $a): bool {
        $user = $a['user'] ?? null;
        $command = $a['command'] ?? null;
        $words = is_string($command) ? preg_split('/ +/', trim($command)) : [''];
        if (!is_string($user) || $user === '' || substr($words[0], 0, 1) !== '/') {
            return false;
        }
        $files = $snap['files'];
        $records = static function (string $path) use ($files): array {
            $f = $files[$path] ?? null;
            $content = $f !== null && ($f['type'] ?? null) === 'file' ? (string)($f['content'] ?? '') : '';
            return array_map(static fn($line) => explode(':', $line), explode("\n", $content));
        };
        $account = null;
        foreach ($records('/etc/passwd') as $record) {
            if ($record[0] === $user) {
                $account = $record;
                break;
            }
        }
        $allowed = false;
        if ($account !== null) {
            $groups = [];
            foreach ($records('/etc/group') as $record) {
                if (($record[2] ?? null) === ($account[3] ?? null) || in_array($user, explode(',', $record[3] ?? ''), true)) {
                    $groups[] = $record[0];
                }
            }
            $runas = is_string($a['runas'] ?? null) && $a['runas'] !== '' ? $a['runas'] : 'root';
            $host = is_string($snap['hostname'] ?? null) ? $snap['hostname'] : '';
            $allowed = (new sudoers($files))->allows($user, $groups, $host, $runas, $words);
        }
        $expected = $a['expected'] ?? true;
        return $allowed === ($expected !== false && $expected !== 'false');
    }

    /**
     * Canonical text of a scalar for comparisons: true, false, null or the string.
     *
     * @param mixed $value
     * @return string|null null for lists and maps
     */
    private static function scalar_text($value): ?string {
        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }
        if ($value === null) {
            return 'null';
        }
        return is_scalar($value) ? (string)$value : null;
    }

    /**
     * Does a YAML document have the key (a dotted path) and the value an assertion asks for?
     *
     * @param string $text content of the file
     * @param array $a the assertion {key, value}
     * @return bool
     */
    private static function yaml_holds(string $text, array $a): bool {
        if (!class_exists(\Symfony\Component\Yaml\Yaml::class)) {
            return false;
        }
        try {
            $data = \Symfony\Component\Yaml\Yaml::parse($text);
        } catch (\Throwable $e) {
            return false;
        }
        foreach (array_filter(explode('.', (string)($a['key'] ?? '')), 'strlen') as $part) {
            if (!is_array($data) || !array_key_exists($part, $data)) {
                return false;
            }
            $data = $data[$part];
        }
        if (!array_key_exists('value', $a)) {
            return true;
        }
        $actual = self::scalar_text($data);
        return $actual !== null && $actual === self::scalar_text($a['value']);
    }

    /**
     * The first item of a hub list that matches the number, title or head of an assertion.
     *
     * @param array $list issues or pull requests
     * @param array $a assertion
     * @return array|null
     */
    private static function hub_find(array $list, array $a): ?array {
        $found = null;
        foreach ($list as $item) {
            if (isset($a['number']) && $a['number'] !== '' && (int)$a['number'] !== ($item['number'] ?? null)) {
                continue;
            }
            $title = (string)($item['title'] ?? '');
            if (isset($a['title']) && $a['title'] !== '' && stripos($title, (string)$a['title']) === false) {
                continue;
            }
            if (isset($a['head']) && $a['head'] !== '' && ($item['head'] ?? null) !== $a['head']) {
                continue;
            }
            $found = $item;
        }
        return $found;
    }

    /**
     * Has the account approved the pull request in a review?
     *
     * @param array $pr
     * @param string $user
     * @return bool
     */
    private static function approved_by(array $pr, string $user): bool {
        foreach ($pr['reviews'] ?? [] as $review) {
            if (($review['author'] ?? null) === $user && ($review['state'] ?? null) === 'APPROVED') {
                return true;
            }
        }
        return false;
    }

    /**
     * Assertions about the simulated GitHub of the remote repository: gh_issue, gh_pr, gh_run.
     *
     * @param array $snap
     * @param array $a
     * @return bool
     */
    private static function check_hub(array $snap, array $a): bool {
        $hub = null;
        foreach ($snap['repos'] as $r) {
            if (isset($r['hub']) && is_array($r['hub'])) {
                $hub = $r['hub'];
                break;
            }
        }
        if ($hub === null) {
            return false;
        }
        $state = isset($a['state']) && is_string($a['state']) && $a['state'] !== '' ? $a['state'] : null;
        switch ($a['type']) {
            case 'gh_issue':
                $issue = self::hub_find($hub['issues'], $a);
                return $issue !== null && ($state === null || $issue['state'] === $state);
            case 'gh_pr':
                $pr = self::hub_find($hub['prs'], $a);
                return $pr !== null && ($state === null || $pr['state'] === $state)
                    && (empty($a['base']) || $pr['base'] === $a['base'])
                    && (empty($a['method']) || ($pr['method'] ?? null) === $a['method'])
                    && (empty($a['reviewer']) || self::approved_by($pr, (string) $a['reviewer']));
            default:
                $run = null;
                foreach ($hub['runs'] as $candidate) {
                    $name = strtolower($candidate['workflow'] . ' ' . $candidate['path']);
                    if (
                        (empty($a['workflow']) || strpos($name, strtolower((string)$a['workflow'])) !== false)
                            && (empty($a['branch']) || $candidate['branch'] === $a['branch'])
                            && (empty($a['event']) || $candidate['event'] === $a['event'])
                    ) {
                        $run = $candidate;
                    }
                }
                $want = !empty($a['conclusion']) && is_string($a['conclusion']) ? $a['conclusion'] : 'success';
                return $run !== null && $run['conclusion'] === $want;
        }
    }

    /**
     * Evaluate one assertion.
     *
     * @param array $snap
     * @param array $a
     * @return bool
     */
    public static function check(array $snap, array $a): bool {
        $files = $snap['files'];
        $f = isset($a['path']) && is_string($a['path']) ? ($files[self::norm($a['path'])] ?? null) : null;
        $history = $snap['history'];
        if (in_array($a['type'], ['gh_issue', 'gh_pr', 'gh_run'], true)) {
            return self::check_hub($snap, $a);
        }
        switch ($a['type']) {
            case 'file_yaml':
                return $f !== null && $f['type'] === 'file' && self::yaml_holds($f['content'], $a);
            case 'file_exists':
                return $f !== null && $f['type'] === 'file';
            case 'dir_exists':
                return $f !== null && $f['type'] === 'dir';
            case 'file_not_exists':
                return $f === null;
            case 'file_content_equals':
                if ($f === null || $f['type'] !== 'file') {
                    return false;
                }
                $expected = (string)($a['expected'] ?? '');
                if (($a['trim'] ?? true) !== false) {
                    return rtrim($f['content']) === rtrim($expected);
                }
                return $f['content'] === $expected;
            case 'file_content_regex':
                if ($f === null || $f['type'] !== 'file') {
                    return false;
                }
                $flags = ($a['flags'] ?? '') === 'i' ? 'mi' : 'm';
                $ok = @preg_match(self::pcre((string)($a['pattern'] ?? ''), $flags), $f['content']);
                return $ok === 1;
            case 'file_mode':
                return $f !== null && octdec($f['mode']) === octdec((string)($a['expected'] ?? ''));
            case 'file_owner':
                return $f !== null && ($f['owner'] ?? null) === ($a['expected'] ?? null);
            case 'file_acl':
                return self::check_acl($f, $a['expected'] ?? null);
            case 'quota_limits':
                return self::check_quota($snap, $a);
            case 'sudo_allowed':
                return self::check_sudo($snap, $a);
            case 'service_state':
                return self::check_service($snap, $a);
            case 'disk_partition':
                return self::check_partition($snap, $a);
            case 'mounted':
                return self::check_mounted($snap, $a);
            case 'package_state':
                return self::check_package($snap, $a);
            case 'symlink_target':
                return $f !== null && $f['type'] === 'link' && $f['target'] === ($a['expected'] ?? null);
            case 'cwd_equals':
                return self::norm($snap['cwd']) === self::norm((string)($a['expected'] ?? '/'));
            case 'command_used':
            case 'command_not_used':
                $used = false;
                foreach ($history as $line) {
                    if (isset($a['pattern']) && is_string($a['pattern'])) {
                        $used = @preg_match(self::pcre($a['pattern'], ''), $line) === 1;
                    } else {
                        $used = in_array($a['command'] ?? null, self::command_names($line), true);
                    }
                    if ($used) {
                        break;
                    }
                }
                return $a['type'] === 'command_used' ? $used : !$used;
            case 'max_commands':
                return count($history) <= (int)($a['max'] ?? $a['expected'] ?? 0);
            case 'last_exit_code':
                return (int)($snap['status'] ?? 0) === (int)($a['expected'] ?? 0);
        }
        $repo = null;
        if (isset($a['repo']) && is_string($a['repo'])) {
            foreach ($snap['repos'] as $r) {
                if ($r['root'] === self::norm($a['repo'])) {
                    $repo = $r;
                }
            }
        } else {
            foreach ($snap['repos'] as $r) {
                if (empty($r['bare'])) {
                    $repo = $r;
                    break;
                }
            }
            if ($repo === null) {
                $repo = $snap['repos'][0] ?? null;
            }
        }
        if ($repo === null) {
            return false;
        }
        switch ($a['type']) {
            case 'git_branch_exists':
                return isset($repo['refs']['refs/heads/' . ($a['branch'] ?? '')]);
            case 'git_tag_exists':
                return isset($repo['refs']['refs/tags/' . ($a['tag'] ?? '')]);
            case 'git_head_branch':
                return ($repo['head']['ref'] ?? null) === 'refs/heads/' . ($a['branch'] ?? '');
            case 'git_commit_count':
                $n = count(self::ancestors($repo, self::tip($repo, $a['branch'] ?? null)));
                if (isset($a['min']) || isset($a['max'])) {
                    return $n >= (int)($a['min'] ?? 0) && (!isset($a['max']) || $n <= (int)$a['max']);
                }
                return $n === (int)($a['expected'] ?? -1);
            case 'git_file_tracked':
                $tip = self::tip($repo, $a['branch'] ?? null);
                return $tip !== null && isset(self::tree_files($repo, $repo['objects'][$tip]['tree'])[(string)($a['file'] ?? '')]);
            case 'git_file_not_tracked':
                $tip = self::tip($repo, $a['branch'] ?? null);
                return $tip !== null && !isset(self::tree_files($repo, $repo['objects'][$tip]['tree'])[(string)($a['file'] ?? '')]);
            case 'git_clean_working_tree':
                return self::clean_tree($snap, $repo);
            case 'git_merged_into':
                $from = self::tip($repo, $a['branch'] ?? '');
                $into = self::tip($repo, $a['into'] ?? 'HEAD');
                return $from !== null && $into !== null && isset(self::ancestors($repo, $into)[$from]);
            case 'git_remote_synced':
                $remotename = isset($a['remote']) && is_string($a['remote']) && $a['remote'] !== '' ? $a['remote'] : 'origin';
                $branchname = isset($a['branch']) && is_string($a['branch']) && $a['branch'] !== ''
                    ? $a['branch'] : preg_replace('/^refs\/heads\//', '', (string)($repo['head']['ref'] ?? 'main'));
                $localtip = self::tip($repo, $branchname);
                $url = $repo['remotes'][$remotename] ?? null;
                if ($localtip === null || !is_string($url)) {
                    return false;
                }
                $remoteroot = strpos($url, '/') === 0 ? self::norm($url) : self::norm($repo['root'] . '/' . $url);
                $remoterepo = null;
                foreach ($snap['repos'] as $r) {
                    if ($r['root'] === $remoteroot) {
                        $remoterepo = $r;
                        break;
                    }
                }
                if ($remoterepo === null) {
                    return false;
                }
                $remotetip = $remoterepo['refs']['refs/heads/' . $branchname] ?? null;
                return $remotetip !== null && isset(self::ancestors($remoterepo, $remotetip)[$localtip]);
        }
        return false;
    }
}
