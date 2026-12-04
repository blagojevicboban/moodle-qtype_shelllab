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

use qtype_shelllab\local\verifier;

/**
 * Tests of the server side verifier on the fixtures that the JS grader of filter_shelllab produced.
 *
 * tests/fixtures/grading.json is written by tests/fixtures/write-grading-json.mjs of filter_shelllab: real engine
 * snapshots and the results of the JS grader. The PHP verifier must give the same results and must reject changed snapshots.
 *
 * @package    qtype_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_shelllab\local\verifier
 */
final class verifier_test extends \basic_testcase {
    /**
     * The fixtures.
     *
     * @return array
     */
    private static function fixtures(): array {
        $data = json_decode(file_get_contents(__DIR__ . '/fixtures/grading.json'), true);
        $byname = [];
        foreach ($data as $fixture) {
            $byname[$fixture['name']] = $fixture;
        }
        return $byname;
    }

    /**
     * One fixture.
     *
     * @param string $name
     * @return array
     */
    private static function fixture(string $name): array {
        return self::fixtures()[$name];
    }

    /**
     * Data provider: every fixture.
     *
     * @return array
     */
    public static function fixture_provider(): array {
        $cases = [];
        foreach (array_keys(self::fixtures()) as $name) {
            $cases[$name] = [$name];
        }
        return $cases;
    }

    /**
     * The PHP verifier gives the same result as the JS grader.
     *
     * @dataProvider fixture_provider
     * @param string $name
     */
    public function test_same_as_js_grader(string $name): void {
        $f = self::fixture($name);
        $result = verifier::verify(json_encode($f['snapshot']), $f['assertions'], $f['clock']);
        $this->assertNull($result['error']);
        $this->assertEqualsWithDelta($f['expected']['fraction'], $result['fraction'], 1e-6);
        $this->assertSame($f['expected']['passed'], array_column($result['results'], 'passed'));
    }

    /**
     * A snapshot larger than the limit, or marked as too large by the attempt, is not graded.
     */
    public function test_too_large(): void {
        $f = self::fixture('logs-correct');
        $snap = $f['snapshot'];
        $snap['files']['/home/student/big.txt'] = ['type' => 'file', 'mode' => '0644', 'content' => str_repeat('x', 300000)];
        $this->assertSame('toolarge', verifier::verify(json_encode($snap), $f['assertions'], $f['clock'])['error']);
        $marker = json_encode(['schema' => 'shelllab-snapshot-v1', 'toolarge' => true]);
        $this->assertSame('toolarge', verifier::verify($marker, $f['assertions'], $f['clock'])['error']);
    }

    /**
     * Broken JSON and wrong structures are rejected.
     */
    public function test_invalid(): void {
        $f = self::fixture('logs-correct');
        $this->assertSame('invalid', verifier::verify('{', $f['assertions'], $f['clock'])['error']);
        $this->assertSame('invalid', verifier::verify('{"schema":"other"}', $f['assertions'], $f['clock'])['error']);
        $snap = $f['snapshot'];
        $snap['files']['/home/student/x'] = ['type' => 'file', 'mode' => '0644'];
        $this->assertSame('invalid', verifier::verify(json_encode($snap), $f['assertions'], $f['clock'])['error']);
    }

    /**
     * Writing the expected file into the snapshot by hand without typing commands is caught by the clock check.
     */
    public function test_forged_history(): void {
        $f = self::fixture('logs-nothing');
        $snap = $f['snapshot'];
        $snap['files']['/home/student/errors.txt'] = ['type' => 'file', 'mode' => '0600', 'owner' => 'student',
            'group' => 'student', 'content' => "404 /missing\n404 /old\n"];
        $snap['history'] = ['grep 404 logs/access.log > errors.txt', 'chmod 600 errors.txt'];
        $this->assertSame('history', verifier::verify(json_encode($snap), $f['assertions'], $f['clock'])['error']);
        // With a matching clock the forged files pass: the server does not run the commands again (documented limit).
        $snap['clock'] = $snap['startClock'] + 120;
        $result = verifier::verify(json_encode($snap), $f['assertions'], $f['clock']);
        $this->assertNull($result['error']);
        $this->assertEqualsWithDelta(1.0, $result['fraction'], 1e-6);
    }

    /**
     * A start before the scenario's clock is rejected.
     */
    public function test_start_before_scenario(): void {
        $f = self::fixture('logs-correct');
        $snap = $f['snapshot'];
        $snap['startClock'] -= 60;
        $snap['clock'] -= 60;
        $this->assertSame('history', verifier::verify(json_encode($snap), $f['assertions'], $f['clock'])['error']);
    }

    /**
     * Changing the content of a blob breaks its id.
     */
    public function test_changed_blob(): void {
        $f = self::fixture('git-merged');
        $snap = $f['snapshot'];
        foreach ($snap['repos'][0]['objects'] as $id => $obj) {
            if ($obj['type'] === 'blob') {
                $snap['repos'][0]['objects'][$id]['content'] .= 'changed';
                break;
            }
        }
        $this->assertSame('integrity', verifier::verify(json_encode($snap), $f['assertions'], $f['clock'])['error']);
    }

    /**
     * A branch moved to a commit that does not exist is rejected.
     */
    public function test_ref_to_missing_commit(): void {
        $f = self::fixture('git-not-merged');
        $snap = $f['snapshot'];
        $snap['repos'][0]['refs']['refs/heads/main'] = str_repeat('a', 40);
        $this->assertSame('integrity', verifier::verify(json_encode($snap), $f['assertions'], $f['clock'])['error']);
    }

    /**
     * A merge commit made up by hand (correct id, but no git command at that time) is rejected.
     */
    public function test_forged_merge_commit(): void {
        $f = self::fixture('git-not-merged');
        $snap = $f['snapshot'];
        $repo = $snap['repos'][0];
        $main = $repo['refs']['refs/heads/main'];
        $feature = $repo['refs']['refs/heads/feature'];
        $commit = $repo['objects'][$feature];
        $commit['parents'] = [$main, $feature];
        $commit['message'] = "Merge branch 'feature'\n";
        $commit['author']['time'] = $snap['startClock'] + 60;
        $commit['committer']['time'] = $snap['startClock'] + 60;
        $body = verifier::object_body($commit);
        $id = sha1('commit ' . strlen($body) . "\0" . $body);
        $snap['repos'][0]['objects'][$id] = $commit;
        $snap['repos'][0]['refs']['refs/heads/main'] = $id;
        // The id is right, but the only command line at that time was "git log --oneline --all".
        $this->assertTrue(verifier::repo_is_consistent($snap['repos'][0]));
        $this->assertSame(['git log --oneline --all'], $snap['history']);
        $this->assertSame('history', verifier::verify(json_encode($snap), $f['assertions'], $f['clock'])['error']);
        $snap['history'] = ['git merge feature'];
        $this->assertNull(verifier::verify(json_encode($snap), $f['assertions'], $f['clock'])['error']);
    }

    /**
     * Object ids are the same as real git's.
     */
    public function test_object_ids(): void {
        $this->assertSame('ce013625030ba8dba906f756967f9e9ca394464a', sha1("blob 6\0hello\n"));
        $body = verifier::object_body(['type' => 'blob', 'content' => "hello\n"]);
        $this->assertSame("hello\n", $body);
        $this->assertNull(verifier::object_body(['type' => 'tree', 'entries' => [['mode' => '100644', 'name' => 'a/b',
            'hash' => str_repeat('0', 40)]]]));
        $this->assertNull(verifier::object_body(['type' => 'tag']));
    }

    /**
     * Command names and unknown assertion types.
     */
    public function test_commands_and_unknown_type(): void {
        $names = verifier::command_names('grep 404 log | sort | uniq -c > x && LC_ALL=C ls; cd ..');
        $this->assertSame(['grep', 'sort', 'uniq', 'ls', 'cd'], $names);
        $f = self::fixture('logs-correct');
        $result = verifier::verify(json_encode($f['snapshot']), [['type' => 'rm_rf_root', 'weight' => 1]], $f['clock']);
        $this->assertSame(0.0, $result['fraction']);
        $this->assertFalse($result['results'][0]['passed']);
    }

    /**
     * Checks on files, the working directory and the history.
     */
    public function test_file_and_history_checks(): void {
        $f = self::fixture('logs-correct');
        $snap = json_decode(json_encode($f['snapshot']), true);
        $checks = [
            [['type' => 'dir_exists', 'path' => '/home/student/logs'], true],
            [['type' => 'file_not_exists', 'path' => '/home/student/nope'], true],
            [['type' => 'file_owner', 'path' => '/home/student/errors.txt', 'expected' => 'student'], true],
            [['type' => 'file_content_regex', 'path' => '/home/student/errors.txt', 'pattern' => '^404 /old$'], true],
            [['type' => 'cwd_equals', 'expected' => '/home/student/'], true],
            [['type' => 'command_not_used', 'command' => 'rm'], true],
            [['type' => 'command_used', 'pattern' => '\\|'], false],
            [['type' => 'max_commands', 'max' => 1], false],
            [['type' => 'last_exit_code', 'expected' => 0], true],
            [['type' => 'file_mode', 'path' => '/home/student/logs/access.log', 'expected' => '644'], true],
        ];
        foreach ($checks as [$assertion, $want]) {
            $this->assertSame($want, verifier::check($snap, $assertion), json_encode($assertion));
        }
    }

    /**
     * Git checks with a repository given by path, a commit range and a missing repository.
     */
    public function test_git_checks(): void {
        $f = self::fixture('conflict-resolved');
        $snap = $f['snapshot'];
        $this->assertTrue(verifier::check($snap, ['type' => 'git_commit_count', 'repo' => '/home/student/repo', 'min' => 3]));
        $this->assertFalse(verifier::check($snap, ['type' => 'git_commit_count', 'max' => 2]));
        $this->assertFalse(verifier::check($snap, ['type' => 'git_branch_exists', 'repo' => '/tmp', 'branch' => 'main']));
        $this->assertFalse(verifier::check($snap, ['type' => 'git_tag_exists', 'tag' => 'v1']));
        $this->assertTrue(verifier::check($snap, ['type' => 'git_file_tracked', 'file' => 'pozdrav.txt', 'branch' => 'en']));
    }

    /**
     * Quota checks read the limits of the snapshot and reject malformed records and expectations.
     */
    public function test_quota_checks(): void {
        $f = self::fixture('quota-correct');
        $snap = $f['snapshot'];
        $check = ['type' => 'quota_limits', 'user' => 'ana', 'expected' => '10M 12M 100 120'];
        $this->assertTrue(verifier::check($snap, $check));
        $this->assertFalse(verifier::check($snap, ['expected' => '10M 12M 100 121'] + $check));
        $this->assertFalse(verifier::check($snap, ['expected' => "10M 12M 100"] + $check));
        $this->assertFalse(verifier::check($snap, ['type' => 'quota_limits', 'expected' => '10M 12M 100 120']));
        $snap['quotas'][0]['bsoft'] = '10240';
        $result = verifier::verify(json_encode($snap), [$check], $f['clock']);
        $this->assertSame('invalid', $result['error']);
    }

    /**
     * Service checks need every expected word, and a snapshot with malformed records is rejected.
     */
    public function test_service_checks(): void {
        $f = self::fixture('services-correct');
        $snap = $f['snapshot'];
        $check = ['type' => 'service_state', 'service' => 'nginx.service', 'expected' => 'active enabled'];
        $this->assertTrue(verifier::check($snap, $check));
        $this->assertFalse(verifier::check($snap, ['expected' => 'active disabled'] + $check));
        $this->assertFalse(verifier::check($snap, ['expected' => ''] + $check));
        $this->assertFalse(verifier::check($snap, ['expected' => 'running'] + $check));
        $this->assertFalse(verifier::check($snap, ['service' => 'nosuch', 'expected' => 'inactive'] + $check));
        $snap['services'][0]['enabled'] = 'yes';
        $result = verifier::verify(json_encode($snap), [$check], $f['clock']);
        $this->assertSame('invalid', $result['error']);
    }

    /**
     * ACL checks handle base permissions, short forms, symlinks, malformed entries and snapshot validation.
     */
    public function test_acl_checks(): void {
        $f = self::fixture('acl-correct');
        $snap = $f['snapshot'];
        $this->assertTrue(verifier::check($snap, [
            'type' => 'file_acl',
            'path' => '/srv/project',
            'expected' => 'u:ana:7,d:u:ana:rwx',
        ]));
        $this->assertTrue(verifier::check($snap, ['type' => 'file_acl', 'path' => '/srv/project/spec.txt', 'expected' => 'o::-']));
        foreach (['', 'u:ana', 'x:ana:r', 'mask:ana:r', 'u:ana:rr', 'u:ana:9'] as $bad) {
            $this->assertFalse(verifier::check($snap, ['type' => 'file_acl', 'path' => '/srv/project', 'expected' => $bad]), $bad);
        }
        $snap['files']['/srv/project/link'] = ['type' => 'link', 'mode' => '0777', 'target' => 'spec.txt'];
        $this->assertFalse(verifier::check($snap, ['type' => 'file_acl', 'path' => '/srv/project/link', 'expected' => 'u::rwx']));
        $badacl = $snap;
        $badacl['files']['/srv/project']['acl'] = 123;
        $this->assertSame('invalid', verifier::verify(json_encode($badacl), $f['assertions'], $f['clock'])['error']);
        $baddacl = $snap;
        $baddacl['files']['/srv/project/spec.txt']['defaultAcl'] = 'user::rw-';
        $this->assertSame('invalid', verifier::verify(json_encode($baddacl), $f['assertions'], $f['clock'])['error']);
    }
}
