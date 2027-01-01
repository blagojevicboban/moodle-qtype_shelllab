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
 * ShellLab question definition class.
 *
 * @package    qtype_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->dirroot . '/question/type/questionbase.php');

use qtype_shelllab\local\verifier;

/**
 * A question in which the student works in a simulated Linux terminal and the server checks the final state.
 *
 * @package    qtype_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_shelllab_question extends question_graded_automatically {
    /** @var string shelllab-v1 JSON: starting files, Git history, interface and checks. */
    public $config = '';

    /** @var int|bool May students ask the Lab Tutor for hints on this question. */
    public $aihints = 0;

    /** @var int 2026-01-01 00:00:00 UTC, the default start of the virtual clock. */
    public const DEFAULT_CLOCK = 1767225600;

    /**
     * The configuration as an array.
     *
     * @return array
     */
    public function get_config(): array {
        $config = json_decode($this->config ?: '[]', true);
        return is_array($config) ? $config : [];
    }

    /**
     * The checks of the question.
     *
     * @return array
     */
    public function get_assertions(): array {
        $assertions = $this->get_config()['assertions'] ?? [];
        return is_array($assertions) ? array_values($assertions) : [];
    }

    /**
     * Start of the virtual clock of the scenario.
     *
     * @return int
     */
    public function get_clock(): int {
        $clock = $this->get_config()['clock'] ?? null;
        return is_int($clock) && $clock > 0 ? $clock : self::DEFAULT_CLOCK;
    }

    /**
     * Expected response variables: the snapshot JSON.
     *
     * @return array
     */
    public function get_expected_data(): array {
        return ['snapshot' => PARAM_RAW];
    }

    /**
     * A response is complete when it holds a snapshot within the size limit.
     *
     * @param array $response
     * @return bool
     */
    public function is_complete_response(array $response): bool {
        $snapshot = $response['snapshot'] ?? '';
        return is_string($snapshot) && $snapshot !== '' && strlen($snapshot) <= verifier::MAX_BYTES;
    }

    /**
     * Gradable when complete.
     *
     * @param array $response
     * @return bool
     */
    public function is_gradable_response(array $response): bool {
        return $this->is_complete_response($response);
    }

    /**
     * Validation message for an incomplete response.
     *
     * @param array $response
     * @return string
     */
    public function get_validation_error(array $response): string {
        if ($this->is_complete_response($response)) {
            return '';
        }
        $snapshot = $response['snapshot'] ?? '';
        $key = is_string($snapshot) && strlen($snapshot) > verifier::MAX_BYTES ? 'error_toolarge' : 'pleaseuseterminal';
        return get_string($key, 'qtype_shelllab');
    }

    /**
     * Are two responses the same?
     *
     * @param array $prevresponse
     * @param array $newresponse
     * @return bool
     */
    public function is_same_response(array $prevresponse, array $newresponse): bool {
        return question_utils::arrays_same_at_key_missing_is_blank($prevresponse, $newresponse, 'snapshot');
    }

    /**
     * Plain-text summary of the response: the commands the student typed.
     *
     * @param array $response
     * @return string
     */
    public function summarise_response(array $response): string {
        $snap = json_decode($response['snapshot'] ?? '', true);
        if (!is_array($snap) || !is_array($snap['history'] ?? null)) {
            return get_string('noresponse', 'qtype_shelllab');
        }
        $lines = array_filter($snap['history'], 'is_string');
        return get_string('summary', 'qtype_shelllab', count($lines)) . ($lines ? ' ' . implode(' ; ', $lines) : '');
    }

    /**
     * There is no single correct sequence of commands.
     *
     * @return array|null
     */
    public function get_correct_response() {
        return null;
    }

    /**
     * Grade the snapshot with the server side verifier.
     *
     * @param array $response
     * @return array [fraction, question_state]
     */
    public function grade_response(array $response): array {
        $result = $this->verify($response);
        $fraction = $result['fraction'];
        return [$fraction, question_state::graded_state_for_fraction($fraction)];
    }

    /**
     * The result of the verifier for a response.
     *
     * @param array $response
     * @return array ['fraction', 'results', 'error']
     */
    public function verify(array $response): array {
        return verifier::verify((string)($response['snapshot'] ?? ''), $this->get_assertions(), $this->get_clock());
    }
}
