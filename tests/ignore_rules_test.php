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

namespace qtype_shelllab;

use qtype_shelllab\local\ignore_rules;

/**
 * Tests of the git ignore rules (the expected values are those of filter_shelllab/engine/git_ignore).
 *
 * @package    qtype_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_shelllab\local\ignore_rules
 */
final class ignore_rules_test extends \basic_testcase {
    /**
     * Data provider: pattern, name, match.
     *
     * @return array
     */
    public static function wildmatch_provider(): array {
        return [
            ['*.log', 'debug.log', true],
            ['*.log', 'a/debug.log', false],
            ['**/*.log', 'a/b/c.log', true],
            ['**/*.log', 'c.log', true],
            ['a/**', 'a/b/c', true],
            ['a/**/z', 'a/z', true],
            ['a/**/z', 'a/b/c/z', true],
            ['?.txt', 'a.txt', true],
            ['?.txt', 'ab.txt', false],
            ['[abc].md', 'b.md', true],
            ['[!abc].md', 'b.md', false],
            ['[a-c]x', 'bx', true],
            ['[[:digit:]]*', '7up', true],
            ['[[:digit:]]*', 'up', false],
            ['\\*.txt', '*.txt', true],
            ['\\*.txt', 'a.txt', false],
            ['[', '[', true],
            ['ž?.txt', 'žš.txt', true],
            ['v[0-9].[0-9]', 'v1.2', true],
            ['#x', '#x', true],
        ];
    }

    /**
     * Wildmatch patterns with WM_PATHNAME.
     *
     * @dataProvider wildmatch_provider
     * @param string $pattern
     * @param string $name
     * @param bool $match
     */
    public function test_wildmatch(string $pattern, string $name, bool $match): void {
        $this->assertSame($match, preg_match(ignore_rules::wild_regex($pattern), $name) === 1);
    }

    /**
     * Precedence: a deeper .gitignore wins, a negation brings a file back, an ignored directory keeps its files ignored,
     * .git/info/exclude and core.excludesFile come last.
     */
    public function test_precedence(): void {
        $file = fn($content) => ['type' => 'file', 'mode' => '0644', 'content' => $content];
        $snap = ['user' => 'student', 'files' => [
            '/r/.gitignore' => $file("*.log\n!keep.log\nbuild/\n"),
            '/r/sub/.gitignore' => $file("!*.log\n"),
            '/home/student/ex' => $file("*.tmp\n"),
        ]];
        $repo = ['root' => '/r', 'exclude' => "secret\n", 'config' => ['core.excludesFile' => '~/ex']];
        $rules = new ignore_rules($snap, $repo);
        $this->assertTrue($rules->ignored('a.log', false));
        $this->assertFalse($rules->ignored('keep.log', false));
        $this->assertFalse($rules->ignored('sub/a.log', false));
        $this->assertTrue($rules->ignored('build/x/y.js', false));
        $this->assertTrue($rules->ignored('secret', false));
        $this->assertTrue($rules->ignored('sub/c.tmp', false));
        $this->assertFalse($rules->ignored('app.js', false));
        $this->assertFalse((new ignore_rules($snap, ['root' => '/r']))->ignored('secret', false));
    }
}
