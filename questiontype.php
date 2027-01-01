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
 * ShellLab question type class.
 *
 * @package    qtype_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/questionlib.php');
require_once($CFG->dirroot . '/question/engine/lib.php');

/**
 * The ShellLab question type: Linux terminal and Git exercises checked on the server.
 *
 * @package    qtype_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class qtype_shelllab extends question_type {
    /**
     * Extra database fields stored in qtype_shelllab_options.
     *
     * @return array
     */
    public function extra_question_fields(): array {
        return ['qtype_shelllab_options', 'config', 'aihints'];
    }

    /**
     * There is no single right answer to show in the response analysis.
     *
     * @param stdClass $questiondata
     * @return array
     */
    public function get_possible_responses($questiondata) {
        return [];
    }

    /**
     * Import from Moodle XML. A question of this type has no answers, which the parent expects to find.
     *
     * @param array $data
     * @param stdClass $question
     * @param qformat_xml $format
     * @param mixed $extra
     * @return stdClass|bool
     */
    public function import_from_xml($data, $question, qformat_xml $format, $extra = null) {
        if (($data['@']['type'] ?? '') !== $this->name()) {
            return false;
        }
        $data['#'] += ['answer' => []];
        return parent::import_from_xml($data, $question, $format, $extra);
    }
}
