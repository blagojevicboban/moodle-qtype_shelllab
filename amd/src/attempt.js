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
 * The ShellLab terminal in a quiz attempt: keeps the hidden snapshot input in step with the terminal.
 *
 * A saved attempt is restored by running its command history again on the starting scenario, so the terminal shows
 * the same state as when the student left it.
 *
 * @module     qtype_shelllab/attempt
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Notification from 'core/notification';
import {mount} from 'filter_shelllab/viewer';
import {serialiseSnapshot} from 'filter_shelllab/snapshot';

/**
 * Mount the terminal for one question.
 *
 * @param {Object} params
 * @param {string} params.containerId element that receives the terminal
 * @param {string} params.inputId id of the hidden input that holds the snapshot
 * @param {Object} params.config shelllab-v1 scenario of the question
 * @param {boolean} params.readOnly review mode
 */
export const init = (params) => {
    const container = document.getElementById(params.containerId);
    const input = document.getElementById(params.inputId);
    if (!container || !input) {
        return;
    }
    let replay = [];
    let edits = [];
    try {
        const saved = input.value ? JSON.parse(input.value) : null;
        if (saved && Array.isArray(saved.history)) {
            replay = saved.history.filter((line) => typeof line === 'string');
        }
        if (saved && Array.isArray(saved.edits)) {
            edits = saved.edits.filter((e) => e && typeof e === 'object');
        }
    } catch (e) {
        replay = [];
        edits = [];
    }
    mount(container, params.config, {
        readOnly: params.readOnly,
        replay,
        edits,
        onChange: (snapshot) => {
            const json = serialiseSnapshot(snapshot);
            // Too large: keep the marker so that the server reports it instead of grading an old state.
            input.value = json === null ? JSON.stringify({schema: 'shelllab-snapshot-v1', toolarge: true}) : json;
        },
    }).catch(Notification.exception);
};
