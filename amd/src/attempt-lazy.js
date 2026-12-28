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
 * @module     qtype_shelllab/attempt-lazy
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Notification from 'core/notification';
import Templates from 'core/templates';
import {get_string as getString} from 'core/str';
import {mount} from 'filter_shelllab/viewer-lazy';
import {serialiseSnapshot} from 'filter_shelllab/snapshot-lazy';
import {markExpanded} from 'qtype_shelllab/scenario-lazy';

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
    const replayHost = params.readOnly && replay.length > 0 ? document.createElement('div') : null;
    if (replayHost) {
        container.before(replayHost);
    }
    mount(container, markExpanded(params.config), {
        readOnly: params.readOnly,
        replay,
        edits,
        onChange: (snapshot) => {
            const json = serialiseSnapshot(snapshot);
            // Too large: keep the marker so that the server reports it instead of grading an old state.
            input.value = json === null ? JSON.stringify({schema: 'shelllab-snapshot-v1', toolarge: true}) : json;
        },
    }).then((widget) => (replayHost ? mountReplay(replayHost, widget, replay, edits) : null)).catch(Notification.exception);
};

/**
 * The replay bar of the review: the terminal shows the state after the first N commands of the student.
 *
 * @param {HTMLElement} host element that receives the bar
 * @param {Object} widget the mounted terminal
 * @param {string[]} lines the commands of the attempt
 * @param {Object[]} edits the saved edits of nano
 */
const mountReplay = async(host, widget, lines, edits) => {
    const uniq = Math.random().toString(36).slice(2, 8);
    const {html, js} = await Templates.renderForPromise('qtype_shelllab/replay', {uniq, total: lines.length});
    Templates.replaceNodeContents(host, html, js);
    const slider = host.querySelector('[data-field="step"]');
    const status = host.querySelector('[data-region="replaystatus"]');
    const show = async(step) => {
        const n = Math.max(0, Math.min(lines.length, step));
        slider.value = String(n);
        widget.work.load(JSON.stringify({h: lines.slice(0, n), e: edits}));
        status.textContent = n === 0 ? await getString('replay_start', 'qtype_shelllab') :
            await getString('replay_status', 'qtype_shelllab', {current: n, total: lines.length, command: lines[n - 1]});
    };
    slider.addEventListener('input', () => show(Number(slider.value)).catch(Notification.exception));
    host.addEventListener('click', (e) => {
        const action = e.target.closest('[data-action]')?.dataset.action;
        const step = Number(slider.value);
        if (action === 'prev') {
            show(step - 1).catch(Notification.exception);
        } else if (action === 'next') {
            show(step + 1).catch(Notification.exception);
        } else if (action === 'end') {
            show(lines.length).catch(Notification.exception);
        }
    });
    await show(lines.length);
};
