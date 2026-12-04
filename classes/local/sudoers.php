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
 * The sudo rules of a ShellLab snapshot.
 *
 * @package    qtype_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_shelllab\local;

/**
 * Reads /etc/sudoers and the files it includes from the snapshot and answers whether a user may run a command.
 *
 * The PHP twin of filter_shelllab/engine/sudoers (without the messages and "sudo -l"). Lines with errors are left out.
 *
 * @package    qtype_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class sudoers {
    /** @var string[] Kinds of aliases. */
    private const ALIAS_KINDS = ['User_Alias', 'Runas_Alias', 'Host_Alias', 'Cmnd_Alias'];

    /** @var string[] Tags that may stand before a command. */
    private const TAGS = ['NOPASSWD', 'PASSWD', 'NOEXEC', 'EXEC', 'SETENV', 'NOSETENV', 'LOG_INPUT', 'NOLOG_INPUT',
        'LOG_OUTPUT', 'NOLOG_OUTPUT', 'FOLLOW', 'NOFOLLOW', 'MAIL', 'NOMAIL'];

    /** @var string[] Directories in which the built-in commands of the machine may be named. */
    private const BIN_DIRS = ['/bin', '/sbin', '/usr/bin', '/usr/sbin'];

    /** @var int Deepest chain of aliases. */
    private const MAX_ALIAS_DEPTH = 8;

    /** @var array Snapshot files. */
    private $files;

    /** @var array User specifications in the order of the files. */
    private $rules = [];

    /** @var array Aliases by kind and name. */
    private $aliases = ['User_Alias' => [], 'Runas_Alias' => [], 'Host_Alias' => [], 'Cmnd_Alias' => []];

    /** @var array Paths of the files already read. */
    private $read = [];

    /** @var array Tokens of the line being parsed. */
    private $tokens = [];

    /** @var int Position in the tokens. */
    private $at = 0;

    /**
     * Read the rules of a snapshot.
     *
     * @param array $files snapshot files
     */
    public function __construct(array $files) {
        $this->files = $files;
        $this->load('/etc/sudoers');
    }

    /**
     * Read one file and the files it includes. A file that everybody may change is not trusted.
     *
     * @param string $path
     */
    private function load(string $path): void {
        $file = $this->files[$path] ?? null;
        if (
            isset($this->read[$path]) || $file === null || ($file['type'] ?? null) !== 'file'
                || (octdec((string)($file['mode'] ?? '0')) & 2)
        ) {
            return;
        }
        $this->read[$path] = true;
        $lines = explode("\n", (string)($file['content'] ?? ''));
        $count = count($lines);
        for ($i = 0; $i < $count; $i++) {
            $line = $lines[$i];
            while (preg_match('/(^|[^\\\\])(\\\\\\\\)*\\\\$/D', $line) && $i + 1 < $count) {
                $line = substr($line, 0, -1) . $lines[++$i];
            }
            if (preg_match('/^\s*[#@](includedir|include)\s+(\S+)\s*$/D', $line, $m)) {
                if ($m[1] === 'include') {
                    $this->load($m[2]);
                } else {
                    $this->load_directory(rtrim($m[2], '/'));
                }
                continue;
            }
            $this->parse_line($line);
        }
    }

    /**
     * Read the files of an include directory; names with a dot or ending in ~ are skipped.
     *
     * @param string $dir
     */
    private function load_directory(string $dir): void {
        $names = [];
        foreach (array_keys($this->files) as $path) {
            $path = (string)$path;
            if (strpos($path, $dir . '/') !== 0) {
                continue;
            }
            $name = substr($path, strlen($dir) + 1);
            if (strpbrk($name, '/.') === false && substr($name, -1) !== '~') {
                $names[] = $name;
            }
        }
        sort($names, SORT_STRING);
        foreach ($names as $name) {
            $this->load($dir . '/' . $name);
        }
    }

    /**
     * Split a line into [text, offset, is punctuation]; a backslash keeps the next character in the word.
     *
     * @param string $line
     * @return array
     */
    private static function tokenize(string $line): array {
        $tokens = [];
        $length = strlen($line);
        $i = 0;
        while ($i < $length) {
            $c = $line[$i];
            if (ctype_space($c)) {
                $i++;
                continue;
            }
            if ($c === '#' && !ctype_digit(substr($line, $i + 1, 1))) {
                break;
            }
            if (strpos('=,():!', $c) !== false) {
                $tokens[] = [$c, $i, true];
                $i++;
                continue;
            }
            $start = $i;
            $text = '';
            while ($i < $length && !ctype_space($line[$i]) && strpos('=,():!', $line[$i]) === false) {
                if ($line[$i] === '\\' && $i + 1 < $length) {
                    $i++;
                }
                $text .= $line[$i++];
            }
            $tokens[] = [$text, $start, false];
        }
        return $tokens;
    }

    /**
     * Parse one logical line; a line with an error adds nothing.
     *
     * @param string $line
     */
    private function parse_line(string $line): void {
        if (preg_match('/^Defaults([@:!>\s]|$)/D', trim($line))) {
            return;
        }
        $this->tokens = self::tokenize($line);
        $this->at = 0;
        if (!$this->tokens) {
            return;
        }
        try {
            if (in_array($this->peek()[0], self::ALIAS_KINDS, true)) {
                $this->parse_aliases($this->next()[0]);
                return;
            }
            $users = $this->name_list();
            $specs = [];
            do {
                $hosts = $this->name_list();
                $this->expect('=');
                $specs[] = ['users' => $users, 'hosts' => $hosts, 'commands' => $this->command_list()];
            } while ($this->accept(':'));
            if ($this->at < count($this->tokens)) {
                $this->fail();
            }
            $this->rules = array_merge($this->rules, $specs);
        } catch (\UnexpectedValueException $e) {
            return;
        }
    }

    /**
     * Parse the definitions after an alias keyword.
     *
     * @param string $kind
     */
    private function parse_aliases(string $kind): void {
        $found = [];
        do {
            $name = $this->word();
            if (!self::is_alias_name($name) || $name === 'ALL') {
                $this->fail();
            }
            $this->expect('=');
            if ($kind === 'Cmnd_Alias') {
                $list = [];
                do {
                    $list[] = $this->command();
                } while ($this->accept(','));
            } else {
                $list = $this->name_list();
            }
            $found[$name] = $list;
        } while ($this->accept(':'));
        if ($this->at < count($this->tokens)) {
            $this->fail();
        }
        $this->aliases[$kind] = $found + $this->aliases[$kind];
    }

    /**
     * Is a word the name of an alias?
     *
     * @param string $name
     * @return bool
     */
    private static function is_alias_name(string $name): bool {
        return preg_match('/^[A-Z][A-Z0-9_]*$/D', $name) === 1;
    }

    /**
     * The token at the position, or an empty punctuation token after the end.
     *
     * @param int $offset
     * @return array
     */
    private function peek(int $offset = 0): array {
        return $this->tokens[$this->at + $offset] ?? ['', -1, true];
    }

    /**
     * Take the next token.
     *
     * @return array
     */
    private function next(): array {
        $token = $this->peek();
        $this->at++;
        return $token;
    }

    /**
     * Is the next token this punctuation?
     *
     * @param string $text
     * @return bool
     */
    private function is(string $text): bool {
        return $this->peek()[2] && $this->peek()[0] === $text;
    }

    /**
     * Take the punctuation if it comes next.
     *
     * @param string $text
     * @return bool
     */
    private function accept(string $text): bool {
        if (!$this->is($text)) {
            return false;
        }
        $this->at++;
        return true;
    }

    /**
     * The punctuation must come next.
     *
     * @param string $text
     */
    private function expect(string $text): void {
        if (!$this->accept($text)) {
            $this->fail();
        }
    }

    /**
     * Take a word.
     *
     * @return string
     */
    private function word(): string {
        if ($this->peek()[2]) {
            $this->fail();
        }
        return $this->next()[0];
    }

    /**
     * Stop parsing the line.
     *
     * @throws \UnexpectedValueException always
     */
    private function fail(): void {
        throw new \UnexpectedValueException('syntax error');
    }

    /**
     * A comma separated list of names, each possibly negated.
     *
     * @return array of ['name' => string, 'not' => bool]
     */
    private function name_list(): array {
        $list = [];
        do {
            $not = false;
            while ($this->accept('!')) {
                $not = !$not;
            }
            $list[] = ['name' => $this->word(), 'not' => $not];
        } while ($this->accept(','));
        return $list;
    }

    /**
     * One command: ALL, an alias, or a path with its arguments.
     *
     * @return array ['name' => string, 'not' => bool, 'args' => string|null]
     */
    private function command(): array {
        $not = false;
        while ($this->accept('!')) {
            $not = !$not;
        }
        $name = $this->word();
        if ($name !== 'ALL' && $name !== 'sudoedit' && !self::is_alias_name($name) && substr($name, 0, 1) !== '/') {
            $this->fail();
        }
        $args = [];
        $end = null;
        while (substr($name, 0, 1) === '/' && $this->at < count($this->tokens) && !$this->is(',') && !$this->is(':')) {
            [$text, $start, $punct] = $this->next();
            if ($args && ($punct || $end === $start)) {
                $args[count($args) - 1] .= $text;
            } else {
                $args[] = $text;
            }
            $end = $start + strlen($text);
        }
        return ['name' => $name, 'not' => $not, 'args' => $args ? implode(' ', $args) : null];
    }

    /**
     * The command specifications after the "=" of a user specification.
     *
     * @return array
     */
    private function command_list(): array {
        $list = [];
        $runas = null;
        do {
            if ($this->accept('(')) {
                $runas = ['users' => [], 'groups' => []];
                if (!$this->is(':') && !$this->is(')')) {
                    $runas['users'] = $this->name_list();
                }
                if ($this->accept(':') && !$this->is(')')) {
                    $runas['groups'] = $this->name_list();
                }
                $this->expect(')');
            }
            while (in_array($this->peek()[0], self::TAGS, true) && $this->peek(1)[0] === ':') {
                $this->at += 2;
            }
            $list[] = $this->command() + ['runas' => $runas];
        } while ($this->accept(','));
        return $list;
    }

    /**
     * Walk a name list with its aliases; the last matching entry decides.
     *
     * @param array $list
     * @param string $kind alias kind
     * @param callable $test fn(string $name): bool
     * @param int $depth
     * @return bool|null null when nothing matches
     */
    private function match_list(array $list, string $kind, callable $test, int $depth = 0): ?bool {
        $result = null;
        foreach ($list as $item) {
            $hit = null;
            if ($item['name'] === 'ALL') {
                $hit = true;
            } else if (isset($this->aliases[$kind][$item['name']])) {
                if ($depth < self::MAX_ALIAS_DEPTH) {
                    $hit = $this->match_list($this->aliases[$kind][$item['name']], $kind, $test, $depth + 1);
                }
            } else if ($test($item['name'])) {
                $hit = true;
            }
            if ($hit !== null) {
                $result = $item['not'] ? !$hit : $hit;
            }
        }
        return $result;
    }

    /**
     * Does a pattern with * ? and [...] match? In paths the wildcards do not match "/".
     *
     * @param string $pattern
     * @param string $text
     * @param bool $path
     * @return bool
     */
    private static function wildcard(string $pattern, string $text, bool $path): bool {
        $any = $path ? '[^\/]' : '[\s\S]';
        $source = '';
        $length = strlen($pattern);
        for ($i = 0; $i < $length; $i++) {
            $c = $pattern[$i];
            $close = $c === '[' && $i + 2 < $length ? strpos($pattern, ']', $i + 2) : false;
            if ($c === '*') {
                $source .= $any . '*';
            } else if ($c === '?') {
                $source .= $any;
            } else if ($close !== false) {
                $class = preg_replace('/^!/', '^', substr($pattern, $i + 1, $close - $i - 1));
                $source .= '[' . str_replace(['\\', '/'], ['\\\\', '\/'], $class) . ']';
                $i = $close;
            } else {
                $source .= preg_quote($c, '/');
            }
        }
        return @preg_match('/^' . $source . '$/D', $text) === 1;
    }

    /**
     * Does a command of a rule describe the requested one?
     *
     * @param array $spec
     * @param array $words the path and the arguments
     * @param bool $builtin a command of the machine without a file
     * @return bool
     */
    private static function command_matches(array $spec, array $words, bool $builtin): bool {
        $path = $words[0];
        $paths = [$path];
        if ($builtin) {
            $base = substr($path, strrpos($path, '/') + 1);
            $paths = array_map(static fn($dir) => $dir . '/' . $base, self::BIN_DIRS);
        }
        $name = $spec['name'];
        if (substr($name, -1) === '/') {
            foreach ($paths as $p) {
                if (substr($p, 0, strrpos($p, '/') + 1) === $name) {
                    return true;
                }
            }
            return false;
        }
        if (!array_filter($paths, static fn($p) => self::wildcard($name, $p, true))) {
            return false;
        }
        if ($spec['args'] === null) {
            return true;
        }
        if ($spec['args'] === '""') {
            return count($words) === 1;
        }
        return self::wildcard($spec['args'], implode(' ', array_slice($words, 1)), false);
    }

    /**
     * May a user run a command? The last matching command of the rules decides.
     *
     * @param string $user
     * @param string[] $groups
     * @param string $host
     * @param string $target the user the command runs as
     * @param string[] $words the full path of the command and its arguments
     * @return bool
     */
    public function allows(string $user, array $groups, string $host, string $target, array $words): bool {
        $builtin = preg_match('/^\/(usr\/)?s?bin\/[^\/]+$/D', $words[0]) === 1 && !isset($this->files[$words[0]]);
        $isuser = static function (string $name) use ($user, $groups): bool {
            return substr($name, 0, 1) === '%' ? in_array(substr($name, 1), $groups, true) : $name === $user;
        };
        $allowed = false;
        $walk = function (array $spec, bool $not, int $depth) use (&$walk, &$allowed, $words, $builtin): void {
            $alias = $spec['name'] === 'ALL' ? null : ($this->aliases['Cmnd_Alias'][$spec['name']] ?? null);
            $negated = $not !== $spec['not'];
            if ($alias !== null) {
                if ($depth < self::MAX_ALIAS_DEPTH) {
                    foreach ($alias as $inner) {
                        $walk($inner, $negated, $depth + 1);
                    }
                }
            } else if ($spec['name'] === 'ALL' || self::command_matches($spec, $words, $builtin)) {
                $allowed = !$negated;
            }
        };
        foreach ($this->rules as $rule) {
            if (
                $this->match_list($rule['users'], 'User_Alias', $isuser) !== true
                    || $this->match_list($rule['hosts'], 'Host_Alias', static fn($name) => $name === $host) !== true
            ) {
                continue;
            }
            foreach ($rule['commands'] as $spec) {
                $runas = $spec['runas'];
                if ($runas === null) {
                    $may = $target === 'root';
                } else if (!$runas['users']) {
                    $may = $target === $user;
                } else {
                    $may = $this->match_list($runas['users'], 'Runas_Alias', static fn($name) => $name === $target) === true;
                }
                if ($may) {
                    $walk($spec, false, 0);
                }
            }
        }
        return $allowed;
    }
}
