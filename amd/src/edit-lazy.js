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
 * Test Builder of qtype_shelllab on the editing form: the checks of the scenario as a list of forms. The JSON field of the
 * form stays the source of truth and follows every change; a change typed into the JSON field is read back.
 *
 * @module     qtype_shelllab/edit-lazy
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Templates from 'core/templates';
import Notification from 'core/notification';
import {get_strings as getStrings} from 'core/str';
import {CHECKS, GROUPS, find, readField, writeField, create} from 'qtype_shelllab/checkschema-lazy';
import {markExpanded} from 'qtype_shelllab/scenario-lazy';
import {PRESETS, PRESET_IDS} from 'filter_shelllab/presets-lazy';
import {normalise} from 'filter_shelllab/config-lazy';
import {mount} from 'filter_shelllab/viewer-lazy';

const FIELDS = Array.from(new Set(CHECKS.reduce((acc, c) => acc.concat((c.fields || []).map((f) => f.name)), [])));
const GROUP_KEYS = GROUPS.map((g) => 'builder_group_' + g);
const EXTRA_KEYS = ['builder_group_linux', 'builder_try', 'builder_try_hide'];
const KEYS = [].concat(
    CHECKS.map((c) => 'check_' + c.type),
    FIELDS.map((f) => 'field_' + f),
    GROUP_KEYS,
    EXTRA_KEYS
);

/**
 * Parse the scenario field; an empty or broken text gives null.
 *
 * @param {string} text JSON text
 * @returns {Object|null}
 */
const parse = (text) => {
    try {
        const config = JSON.parse(text);
        return config && typeof config === 'object' && !Array.isArray(config) ? config : null;
    } catch (e) {
        return null;
    }
};

/**
 * Mount the builder on the editing form.
 */
export const init = async() => {
    const host = document.getElementById('qtype-shelllab-builder');
    const configEl = document.getElementById('id_config');
    if (!host || !configEl) {
        return;
    }
    const texts = {};
    const reqs = KEYS.map((key) => ({key, component: 'qtype_shelllab'}))
        .concat(PRESET_IDS.map((id) => ({key: 'preset_' + id + '_title', component: 'filter_shelllab'})));
    const loaded = await getStrings(reqs);
    KEYS.forEach((key, i) => {
        texts[key] = loaded[i];
    });
    const presetTitles = {};
    PRESET_IDS.forEach((id, i) => {
        presetTitles[id] = loaded[KEYS.length + i] || id;
    });
    const presetGroups = ['linux', 'git'].map((mode) => ({
        label: texts['builder_group_' + mode],
        items: PRESET_IDS
            .filter((id) => (PRESETS[id].mode === 'git' ? 'git' : 'linux') === mode)
            .map((id) => ({id, label: `${presetTitles[id]} (${id})`})),
    })).filter((g) => g.items.length > 0);
    const uniq = Math.random().toString(36).slice(2, 8);
    let config = parse(configEl.value);

    /**
     * Write the scenario back to the JSON field.
     */
    const save = () => {
        configEl.value = JSON.stringify(config, null, 2);
    };

    /**
     * The assertions of the scenario.
     *
     * @returns {Array<Object>}
     */
    const list = () => {
        if (!Array.isArray(config.assertions)) {
            config.assertions = [];
        }
        return config.assertions;
    };

    /**
     * The template context of one check.
     *
     * @param {Object} check assertion
     * @param {number} index position
     * @param {number} count number of checks
     * @returns {Object}
     */
    const rowContext = (check, index, count) => {
        const def = find(check.type);
        const row = {
            index, number: index + 1, canup: index > 0, candown: index < count - 1,
            typelabel: texts['check_' + check.type] || String(check.type),
            advanced: !def || def.fields === null, json: '', fields: [],
            label: typeof check.label === 'string' ? check.label : '', weight: check.weight === undefined ? 1 : check.weight,
        };
        if (row.advanced) {
            const rest = Object.assign({}, check);
            delete rest.label;
            delete rest.weight;
            row.json = JSON.stringify(rest, null, 2);
            return row;
        }
        def.fields.forEach((field) => {
            const value = readField(check, field);
            row.fields.push({
                name: field.name, label: texts['field_' + field.name], value: field.kind === 'flag' ? '' : value,
                istext: field.kind === 'text', isarea: field.kind === 'area', isnumber: field.kind === 'number',
                isflag: field.kind === 'flag' || field.kind === 'icase', checked: value === true,
            });
        });
        return row;
    };

    /**
     * Draw the whole builder again (after a structural change).
     */
    const render = async() => {
        if (config === null) {
            host.textContent = '';
            return;
        }
        const checks = list();
        const context = {
            uniq,
            rows: checks.map((check, i) => rowContext(check, i, checks.length)),
            groups: GROUPS.map((g) => ({
                label: texts['builder_group_' + g],
                types: CHECKS.filter((c) => c.group === g).map((c) => ({value: c.type, label: texts['check_' + c.type]})),
            })),
            presetgroups: presetGroups,
        };
        const {html, js} = await Templates.renderForPromise('qtype_shelllab/builder', context);
        Templates.replaceNodeContents(host, html, js);
    };

    /**
     * Apply the edit of one input to its check.
     *
     * @param {HTMLElement} input the input
     */
    const onInput = (input) => {
        const row = input.closest('[data-region="check"]');
        if (!row) {
            return;
        }
        const check = list()[Number(row.dataset.index)];
        const name = input.dataset.field;
        if (!check || !name) {
            return;
        }
        if (name === 'label') {
            if (input.value === '') {
                delete check.label;
            } else {
                check.label = input.value;
            }
        } else if (name === 'weight') {
            check.weight = input.value === '' || Number.isNaN(Number(input.value)) ? 1 : Number(input.value);
        } else if (name === 'json') {
            const parsed = parse(input.value);
            const bad = parsed === null || parsed.type !== check.type;
            input.classList.toggle('is-invalid', bad);
            row.querySelector('[data-region="jsonerror"]').classList.toggle('d-none', !bad);
            if (bad) {
                return;
            }
            const keep = {label: check.label, weight: check.weight};
            Object.keys(check).forEach((k) => delete check[k]);
            Object.assign(check, parsed);
            Object.keys(keep).forEach((k) => {
                if (keep[k] !== undefined) {
                    check[k] = keep[k];
                }
            });
        } else {
            const field = (find(check.type).fields || []).find((f) => f.name === name);
            if (!field) {
                return;
            }
            writeField(check, field, input.type === 'checkbox' ? input.checked : input.value);
        }
        save();
    };

    host.addEventListener('input', (e) => onInput(e.target));
    host.addEventListener('change', (e) => onInput(e.target));
    host.addEventListener('click', (e) => {
        const button = e.target.closest('[data-action]');
        if (!button || config === null) {
            return;
        }
        const checks = list();
        const row = button.closest('[data-region="check"]');
        const index = row ? Number(row.dataset.index) : -1;
        switch (button.dataset.action) {
            case 'loadpreset': {
                const presetId = host.querySelector('[data-field="loadpreset"]')?.value;
                if (!presetId || !PRESETS[presetId]) {
                    return;
                }
                // The scenario keeps presetApplied: its files and checks are the ones in the form from now on.
                config = normalise({schema: 'shelllab-v1', preset: presetId});
                break;
            }
            case 'try': {
                const preview = host.querySelector('[data-region="preview"]');
                if (!preview) {
                    return;
                }
                const show = preview.classList.contains('d-none');
                preview.classList.toggle('d-none', !show);
                button.textContent = show ? texts.builder_try_hide : texts.builder_try;
                if (show) {
                    mount(preview, markExpanded(config)).catch(Notification.exception);
                } else {
                    preview.replaceChildren();
                }
                return;
            }
            case 'add':
                checks.push(create(host.querySelector('[data-field="addtype"]').value));
                break;
            case 'remove':
                checks.splice(index, 1);
                break;
            case 'up':
                checks.splice(index - 1, 0, checks.splice(index, 1)[0]);
                break;
            case 'down':
                checks.splice(index + 1, 0, checks.splice(index, 1)[0]);
                break;
            default:
                return;
        }
        save();
        render().catch(Notification.exception);
    });
    // A change typed into the JSON field is read back into the builder.
    configEl.addEventListener('change', () => {
        config = parse(configEl.value);
        render().catch(Notification.exception);
    });
    render().catch(Notification.exception);
};
