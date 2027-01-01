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
 * Editing form for ShellLab questions.
 *
 * @package    qtype_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * ShellLab question editing form: the shelllab-v1 scenario as JSON with a visual Test Builder.
 *
 * @package    qtype_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_shelllab_edit_form extends question_edit_form {
    /** @var string Configuration of a new question. */
    public const DEFAULT_CONFIG = '{"schema": "shelllab-v1", "mode": "linux", "files": {}, "git": null, ' .
        '"assertions": [{"type": "file_exists", "path": "/home/student/hello.txt", "weight": 1}]}';

    /**
     * Add the ShellLab fields.
     *
     * @param MoodleQuickForm $mform
     */
    protected function definition_inner($mform) {
        global $PAGE;
        $PAGE->requires->js_call_amd('qtype_shelllab/edit', 'init');

        $mform->addElement('header', 'shelllabheader', get_string('shelllabheader', 'qtype_shelllab'));
        $mform->addElement('html', html_writer::div('', 'qtype-shelllab-builder', ['id' => 'qtype-shelllab-builder']));
        $mform->addElement(
            'textarea',
            'config',
            get_string('config', 'qtype_shelllab'),
            ['rows' => 14, 'cols' => 80, 'class' => 'text-monospace']
        );
        $mform->setType('config', PARAM_RAW);
        $mform->setDefault('config', self::DEFAULT_CONFIG);
        $mform->addHelpButton('config', 'config', 'qtype_shelllab');

        $mform->addElement(
            'advcheckbox',
            'aihints',
            get_string('aihints', 'qtype_shelllab'),
            get_string('aihints_desc', 'qtype_shelllab')
        );
        $mform->addHelpButton('aihints', 'aihints', 'qtype_shelllab');
        $mform->setDefault('aihints', 0);
    }

    /**
     * Validate the configuration.
     *
     * @param array $fromform
     * @param array $files
     * @return array errors by field
     */
    public function validation($fromform, $files) {
        $errors = parent::validation($fromform, $files);
        $config = json_decode($fromform['config'] ?? '', true);
        if (!is_array($config) || ($config['schema'] ?? '') !== 'shelllab-v1') {
            $errors['config'] = get_string('error_config', 'qtype_shelllab');
        } else if (!is_array($config['assertions'] ?? null) || !$config['assertions']) {
            $errors['config'] = get_string('error_noassertions', 'qtype_shelllab');
        } else {
            foreach ($config['assertions'] as $i => $a) {
                if (!is_array($a) || !in_array($a['type'] ?? '', \qtype_shelllab\local\verifier::TYPES, true)) {
                    $errors['config'] = get_string('error_assertion', 'qtype_shelllab', $i + 1);
                    break;
                }
            }
        }
        return $errors;
    }

    /**
     * Question type identifier.
     *
     * @return string
     */
    public function qtype(): string {
        return 'shelllab';
    }
}
