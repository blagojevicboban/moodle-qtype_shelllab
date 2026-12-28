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
 * The scenario of a question: a preset loaded into the form is already written out in full.
 *
 * @module     qtype_shelllab/scenario-lazy
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Mark a scenario whose preset is already written out, so that the terminal does not apply the preset once more.
 *
 * Version 0.8.0 saved such scenarios without the mark. They are recognised by the keys that only a written out scenario
 * has; a short scenario typed by hand ({"preset": "first-steps"}) stays as it is.
 *
 * @param {Object|null} config shelllab-v1 scenario
 * @returns {Object|null} the same scenario, or a marked copy
 */
export const markExpanded = (config) => {
    if (!config || typeof config.preset !== 'string' || config.presetApplied) {
        return config;
    }
    const expanded = ['limits', 'clock', 'services', 'disks', 'packages', 'files', 'assertions']
        .every((key) => Object.prototype.hasOwnProperty.call(config, key));
    return expanded ? Object.assign({}, config, {presetApplied: true}) : config;
};
