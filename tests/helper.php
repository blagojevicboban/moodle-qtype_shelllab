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
 * Test helpers for the ShellLab question type.
 *
 * @package    qtype_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Test helper class for qtype_shelllab.
 *
 * @package    qtype_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_shelllab_test_helper extends question_test_helper {
    /**
     * List of available test question templates.
     *
     * @return string[]
     */
    public function get_test_questions(): array {
        return ['logs'];
    }

    /**
     * Scenario of the logs template (the same as the logs fixtures of tests/fixtures/grading.json).
     *
     * @return string
     */
    public static function logs_config(): string {
        return json_encode([
            'schema' => 'shelllab-v1',
            'mode' => 'linux',
            'files' => [
                '/home/student/logs/access.log' => ['content' => "200 /index.html\n404 /missing\n500 /api/err\n404 /old\n",
                    'mode' => '0644'],
            ],
            'assertions' => [
                ['type' => 'file_exists', 'path' => '/home/student/errors.txt', 'weight' => 20],
                ['type' => 'file_content_equals', 'path' => '/home/student/errors.txt', 'expected' => "404 /missing\n404 /old\n",
                    'weight' => 50],
                ['type' => 'file_mode', 'path' => '/home/student/errors.txt', 'expected' => '0600', 'weight' => 30],
                ['type' => 'command_used', 'command' => 'grep', 'weight' => 0],
            ],
        ]);
    }

    /**
     * Makes a qtype_shelllab_question instance for unit tests.
     *
     * @return qtype_shelllab_question
     */
    public function make_shelllab_question_logs(): qtype_shelllab_question {
        question_bank::load_question_definition_classes('shelllab');
        $q = new qtype_shelllab_question();
        test_question_maker::initialise_a_question($q);
        $q->name = 'ShellLab logs';
        $q->questiontext = 'Save the 404 lines of logs/access.log to errors.txt and allow only yourself to read and write it.';
        $q->generalfeedback = 'grep 404 logs/access.log > errors.txt; chmod 600 errors.txt';
        $q->config = self::logs_config();
        $q->qtype = question_bank::get_qtype('shelllab');
        return $q;
    }

    /**
     * Gets question form data for the Behat question generator.
     *
     * @return stdClass
     */
    public function get_shelllab_question_form_data_logs(): stdClass {
        $form = new stdClass();
        $form->name = 'ShellLab logs';
        $form->questiontext = [
            'text' => 'Save the 404 lines of logs/access.log to errors.txt and allow only yourself to read and write it.',
            'format' => FORMAT_HTML,
        ];
        $form->defaultmark = 1.0;
        $form->generalfeedback = ['text' => 'grep 404 logs/access.log > errors.txt; chmod 600 errors.txt', 'format' => FORMAT_HTML];
        $form->config = self::logs_config();
        $form->status = \core_question\local\bank\question_version_status::QUESTION_STATUS_READY;
        return $form;
    }
}
