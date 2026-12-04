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
 * Git ignore rules of a repository in a ShellLab snapshot.
 *
 * @package    qtype_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_shelllab\local;

/**
 * The ignore rules of one repository: .gitignore in every directory, .git/info/exclude and core.excludesFile (or
 * ~/.config/git/ignore), with the precedence of git.
 *
 * The PHP twin of the Ignore class of filter_shelllab/engine/git_ignore, read from the snapshot files.
 *
 * @package    qtype_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class ignore_rules {
    /** @var string[] POSIX bracket classes as PCRE class bodies. */
    private const CLASSES = [
        'alnum' => 'a-zA-Z0-9', 'alpha' => 'a-zA-Z', 'blank' => ' \t', 'digit' => '0-9', 'lower' => 'a-z',
        'upper' => 'A-Z', 'space' => ' \t\n\r\f\v', 'punct' => '!-\/:-@\[-\x60{-~', 'xdigit' => '0-9a-fA-F',
    ];

    /** @var array Snapshot files. */
    private $files;

    /** @var string Root of the work tree without the trailing slash ('' for /). */
    private $top;

    /** @var array Rules of .gitignore files by directory. */
    private $dirs = [];

    /** @var array Lists of rules of .git/info/exclude and the global excludes file. */
    private $global = [];

    /**
     * Read the rules of a repository.
     *
     * @param array $snap the snapshot
     * @param array $repo one repository of the snapshot
     */
    public function __construct(array $snap, array $repo) {
        $this->files = $snap['files'];
        $this->top = $repo['root'] === '/' ? '' : $repo['root'];
        if (isset($repo['exclude']) && is_string($repo['exclude'])) {
            $this->global[] = self::parse($repo['exclude'], '');
        }
        $user = isset($snap['user']) && is_string($snap['user']) && $snap['user'] !== '' ? $snap['user'] : 'student';
        $home = $user === 'root' ? '/root' : '/home/' . $user;
        $file = $home . '/.config/git/ignore';
        foreach (is_array($repo['config'] ?? null) ? $repo['config'] : [] as $key => $value) {
            if (strtolower((string)$key) === 'core.excludesfile' && is_string($value)) {
                $file = $value;
                break;
            }
        }
        if (strpos($file, '~/') === 0) {
            $file = $home . substr($file, 1);
        }
        $global = $this->read(verifier::norm(strpos($file, '/') === 0 ? $file : $repo['root'] . '/' . $file));
        if ($global !== null) {
            $this->global[] = self::parse($global, '');
        }
    }

    /**
     * Content of a regular file of the snapshot or null.
     *
     * @param string $path absolute, normalised
     * @return string|null
     */
    private function read(string $path): ?string {
        $f = $this->files[$path] ?? null;
        return is_array($f) && ($f['type'] ?? '') === 'file' && is_string($f['content'] ?? null) ? $f['content'] : null;
    }

    /**
     * PCRE of a wildmatch pattern with WM_PATHNAME: * and ? do not match a slash, ** as a whole path component matches
     * any number of directories.
     *
     * @param string $pat
     * @return string
     */
    public static function wild_regex(string $pat): string {
        $c = preg_split('//u', $pat, -1, PREG_SPLIT_NO_EMPTY);
        $n = count($c);
        $re = '';
        $i = 0;
        while ($i < $n) {
            $ch = $c[$i];
            if ($ch === '*') {
                $j = $i;
                while ($j < $n && $c[$j] === '*') {
                    $j++;
                }
                $whole = $j - $i >= 2 && ($i === 0 || $c[$i - 1] === '/') && ($j === $n || $c[$j] === '/');
                if ($whole && $j === $n) {
                    $re .= '.*';
                    $i = $j;
                } else if ($whole) {
                    $re .= '(?:.*/)?';
                    $i = $j + 1;
                } else {
                    $re .= '[^/]*';
                    $i = $j;
                }
            } else if ($ch === '?') {
                $re .= '[^/]';
                $i++;
            } else if ($ch === '[') {
                [$class, $next] = self::bracket($c, $i);
                if ($class === null) {
                    $re .= '\[';
                    $i++;
                } else {
                    $re .= $class;
                    $i = $next;
                }
            } else if ($ch === '\\' && $i + 1 < $n) {
                $re .= preg_quote($c[$i + 1], '#');
                $i += 2;
            } else {
                $re .= preg_quote($ch, '#');
                $i++;
            }
        }
        return '#^' . $re . '$#u';
    }

    /**
     * A bracket expression starting at $i.
     *
     * @param string[] $c characters of the pattern
     * @param int $i index of the "["
     * @return array [PCRE class or null when it is not closed, index after the "]"]
     */
    private static function bracket(array $c, int $i): array {
        $n = count($c);
        $j = $i + 1;
        $neg = false;
        if ($j < $n && ($c[$j] === '!' || $c[$j] === '^')) {
            $neg = true;
            $j++;
        }
        $body = '';
        $first = true;
        while ($j < $n) {
            $d = $c[$j];
            if ($d === ']' && !$first) {
                return [$neg ? '[^/' . $body . ']' : '[' . $body . ']', $j + 1];
            }
            $first = false;
            $rest = implode('', array_slice($c, $j, 10));
            if ($d === '[' && preg_match('/^\[:([a-z]+):\]/', $rest, $m) && isset(self::CLASSES[$m[1]])) {
                $body .= self::CLASSES[$m[1]];
                $j += strlen($m[0]);
            } else if ($d === '\\' && $j + 1 < $n) {
                $body .= preg_quote($c[$j + 1], '#');
                $j += 2;
            } else if ($d === '-' && $body !== '' && $j + 1 < $n && $c[$j + 1] !== ']') {
                $body .= '-';
                $j++;
            } else {
                $body .= preg_quote($d, '#');
                $j++;
            }
        }
        return [null, $i + 1];
    }

    /**
     * Rules of one ignore file.
     *
     * @param string $text
     * @param string $base directory of the file relative to the root ('' for the root and the global files)
     * @return array
     */
    public static function parse(string $text, string $base): array {
        $rules = [];
        foreach (explode("\n", $text) as $line) {
            $raw = preg_replace('/\r$/', '', $line);
            while (substr($raw, -1) === ' ' && substr($raw, -2) !== '\\ ') {
                $raw = substr($raw, 0, -1);
            }
            if ($raw === '' || $raw[0] === '#') {
                continue;
            }
            $pat = $raw;
            $negate = $pat[0] === '!';
            if ($negate) {
                $pat = substr($pat, 1);
            }
            $dironly = substr($pat, -1) === '/';
            $pat = rtrim($pat, '/');
            $anchored = strpos($pat, '/') !== false;
            if ($pat !== '' && $pat[0] === '/') {
                $pat = substr($pat, 1);
            }
            if ($pat === '') {
                continue;
            }
            $rules[] = ['negate' => $negate, 'dironly' => $dironly, 'anchored' => $anchored, 'base' => $base,
                're' => self::wild_regex($pat)];
        }
        return $rules;
    }

    /**
     * Rules of the .gitignore in a directory.
     *
     * @param string $dir relative to the root
     * @return array
     */
    private function rules_of(string $dir): array {
        if (!array_key_exists($dir, $this->dirs)) {
            $text = $this->read($this->top . '/' . ($dir !== '' ? $dir . '/' : '') . '.gitignore');
            $this->dirs[$dir] = $text === null ? [] : self::parse($text, $dir);
        }
        return $this->dirs[$dir];
    }

    /**
     * The rule that decides a path by itself (without its parent directories), or null.
     *
     * @param string $path relative to the root
     * @param bool $isdir
     * @return array|null
     */
    private function match(string $path, bool $isdir): ?array {
        $parts = explode('/', $path);
        $sources = [];
        for ($n = count($parts) - 1; $n >= 0; $n--) {
            $sources[] = $this->rules_of(implode('/', array_slice($parts, 0, $n)));
        }
        array_push($sources, ...$this->global);
        $name = end($parts);
        foreach ($sources as $rules) {
            for ($i = count($rules) - 1; $i >= 0; $i--) {
                $r = $rules[$i];
                if ($r['dironly'] && !$isdir) {
                    continue;
                }
                if ($r['base'] !== '' && strpos($path, $r['base'] . '/') !== 0) {
                    continue;
                }
                $rel = $r['base'] !== '' ? substr($path, strlen($r['base']) + 1) : $path;
                if (preg_match($r['re'], $r['anchored'] ? $rel : $name)) {
                    return $r;
                }
            }
        }
        return null;
    }

    /**
     * Whether a path is ignored, also because of a parent directory.
     *
     * @param string $path relative to the root
     * @param bool $isdir
     * @return bool
     */
    public function ignored(string $path, bool $isdir): bool {
        $parts = explode('/', $path);
        for ($n = 1; $n < count($parts); $n++) {
            $m = $this->match(implode('/', array_slice($parts, 0, $n)), true);
            if ($m !== null && !$m['negate']) {
                return true;
            }
        }
        $m = $this->match($path, $isdir);
        return $m !== null && !$m['negate'];
    }
}
