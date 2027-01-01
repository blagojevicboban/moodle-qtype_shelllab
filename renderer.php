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
 * ShellLab question renderer class.
 *
 * @package    qtype_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Renders the ShellLab terminal in a quiz attempt and the checklist of the checks in the feedback.
 *
 * @package    qtype_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_shelllab_renderer extends qtype_renderer {
    /**
     * The question text, a hidden input that holds the snapshot, and the terminal.
     *
     * @param question_attempt $qa
     * @param question_display_options $options
     * @return string
     */
    public function formulation_and_controls(question_attempt $qa, question_display_options $options): string {
        if (class_exists('\\local_labtutor\\local\\question')) {
            \local_labtutor\local\question::mount($this->page, $qa, $options, 'shelllab');
        }
        $question = $qa->get_question();
        $containerid = 'qtype-shelllab-' . $qa->get_outer_question_div_unique_id();
        $inputid = $containerid . '-snapshot';
        $output = html_writer::tag('div', $question->format_questiontext($qa), ['class' => 'qtext']);
        $output .= html_writer::empty_tag('input', [
            'type' => 'hidden',
            'name' => $qa->get_qt_field_name('snapshot'),
            'id' => $inputid,
            'value' => $qa->get_last_qt_var('snapshot') ?? '',
        ]);
        $output .= html_writer::tag('div', '', ['id' => $containerid, 'class' => 'qtype-shelllab-mount']);
        $this->page->requires->js_call_amd('qtype_shelllab/attempt', 'init', [[
            'containerId' => $containerid,
            'inputId' => $inputid,
            'config' => $question->get_config(),
            'readOnly' => !empty($options->readonly),
        ]]);
        if ($qa->get_state() == question_state::$invalid) {
            $output .= html_writer::div($question->get_validation_error($qa->get_last_qt_data()), 'validationerror');
        }
        return $output;
    }

    /**
     * The checklist: which checks passed.
     *
     * @param question_attempt $qa
     * @return string
     */
    public function specific_feedback(question_attempt $qa): string {
        $question = $qa->get_question();
        $response = $qa->get_last_qt_data();
        if (!$question->is_complete_response($response)) {
            return '';
        }
        $result = $question->verify($response);
        if ($result['error'] !== null) {
            return html_writer::div(get_string('error_snapshot_' . $result['error'], 'qtype_shelllab'), 'alert alert-warning');
        }
        $assertions = $question->get_assertions();
        $items = '';
        foreach ($result['results'] as $r) {
            $a = $assertions[$r['index']];
            $label = isset($a['label']) && is_string($a['label']) ? format_string($a['label'])
                : s(self::describe($a));
            $status = get_string($r['passed'] ? 'checkpassed' : 'checkfailed', 'qtype_shelllab');
            $items .= html_writer::tag('li', html_writer::span($status, $r['passed'] ? 'text-success' : 'text-danger') .
                ' ' . $label);
        }
        return html_writer::tag('ul', $items, ['class' => 'qtype-shelllab-checklist list-unstyled']);
    }

    /**
     * A readable text of a check without its own label.
     *
     * @param array $a
     * @return string
     */
    public static function describe(array $a): string {
        $type = (string)($a['type'] ?? '');
        $values = [];
        foreach (['path', 'branch', 'into', 'file', 'command', 'tag', 'expected', 'max'] as $key) {
            if (isset($a[$key]) && is_scalar($a[$key])) {
                $values[] = (string)$a[$key];
            }
        }
        $name = get_string_manager()->string_exists('check_' . $type, 'qtype_shelllab')
            ? get_string('check_' . $type, 'qtype_shelllab') : $type;
        return $name . ($values ? ': ' . implode(', ', $values) : '');
    }
}
