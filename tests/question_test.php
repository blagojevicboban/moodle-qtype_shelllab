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

use question_engine;
use question_state;
use test_question_maker;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/question/engine/tests/helpers.php');

/**
 * Unit tests for the ShellLab question definition.
 *
 * The responses are snapshots of the logs fixtures in tests/fixtures/grading.json (the logs template of
 * tests/helper.php has the same scenario and checks).
 *
 * @package    qtype_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \qtype_shelllab_question
 */
final class question_test extends \advanced_testcase {
    /**
     * The response of one fixture.
     *
     * @param string $name
     * @return array
     */
    private static function response(string $name): array {
        $data = json_decode(file_get_contents(__DIR__ . '/fixtures/grading.json'), true);
        foreach ($data as $fixture) {
            if ($fixture['name'] === $name) {
                return ['snapshot' => json_encode($fixture['snapshot'])];
            }
        }
        throw new \coding_exception('No fixture ' . $name);
    }

    /**
     * Checks and the clock come from the configuration.
     */
    public function test_config(): void {
        $q = test_question_maker::make_question('shelllab', 'logs');
        $this->assertCount(4, $q->get_assertions());
        $this->assertSame(\qtype_shelllab_question::DEFAULT_CLOCK, $q->get_clock());
        $q->config = json_encode(['schema' => 'shelllab-v1', 'clock' => 1800000000]);
        $this->assertSame(1800000000, $q->get_clock());
        $this->assertSame([], $q->get_assertions());
    }

    /**
     * Complete, same, summary and validation of responses.
     */
    public function test_responses(): void {
        $q = test_question_maker::make_question('shelllab', 'logs');
        $correct = self::response('logs-correct');
        $this->assertFalse($q->is_complete_response([]));
        $this->assertFalse($q->is_complete_response(['snapshot' => str_repeat('x', 262145)]));
        $this->assertTrue($q->is_complete_response($correct));
        $this->assertTrue($q->is_same_response($correct, $correct));
        $this->assertFalse($q->is_same_response($correct, self::response('logs-nothing')));
        $this->assertStringContainsString('chmod 600 errors.txt', $q->summarise_response($correct));
        $this->assertSame(get_string('noresponse', 'qtype_shelllab'), $q->summarise_response(['snapshot' => '{']));
        $this->assertSame(get_string('pleaseuseterminal', 'qtype_shelllab'), $q->get_validation_error([]));
        $toolarge = $q->get_validation_error(['snapshot' => str_repeat('x', 262145)]);
        $this->assertSame(get_string('error_toolarge', 'qtype_shelllab'), $toolarge);
        $this->assertSame('', $q->get_validation_error($correct));
        $this->assertNull($q->get_correct_response());
    }

    /**
     * The server grades the snapshots like the JS grader.
     */
    public function test_grade_response(): void {
        $q = test_question_maker::make_question('shelllab', 'logs');
        $this->assertEquals([1.0, question_state::$gradedright], $q->grade_response(self::response('logs-correct')));
        [$fraction, $state] = $q->grade_response(self::response('logs-wrong-mode'));
        $this->assertEqualsWithDelta(0.7, $fraction, 1e-6);
        $this->assertSame(question_state::$gradedpartial, $state);
        $this->assertEquals([0.0, question_state::$gradedwrong], $q->grade_response(self::response('logs-nothing')));
        $this->assertSame('invalid', $q->verify(['snapshot' => '{'])['error']);
    }

    /**
     * A whole attempt with deferred feedback is graded automatically.
     */
    public function test_attempt(): void {
        $this->resetAfterTest();
        $q = test_question_maker::make_question('shelllab', 'logs');
        $quba = question_engine::make_questions_usage_by_activity('qtype_shelllab', \context_system::instance());
        $quba->set_preferred_behaviour('deferredfeedback');
        $slot = $quba->add_question($q, 10);
        $quba->start_question($slot);
        $this->assertSame('deferredfeedback', $quba->get_question_attempt($slot)->get_behaviour_name());
        $quba->process_action($slot, self::response('logs-wrong-mode'));
        $quba->finish_all_questions();
        $this->assertEqualsWithDelta(7.0, $quba->get_question_mark($slot), 1e-6);
        $this->assertSame(question_state::$gradedpartial, $quba->get_question_state($slot));
    }
}
