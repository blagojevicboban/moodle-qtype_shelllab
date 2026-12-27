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
 * The fields of every check type of a ShellLab question, used by the Test Builder on the editing form.
 *
 * @module     qtype_shelllab/checkschema-lazy
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/** Field kinds: text (one line), area (several lines), number, flag (true/false, default true), icase (flag i). */
const PATH = {name: 'path', kind: 'text'};
const EXPECTED = {name: 'expected', kind: 'text'};
const num = (name) => ({name, kind: 'number'});
const txt = (name) => ({name, kind: 'text'});

/** Check types in the order of the type menu, with their groups and fields. */
export const CHECKS = [
    {type: 'file_exists', group: 'files', fields: [PATH]},
    {type: 'dir_exists', group: 'files', fields: [PATH]},
    {type: 'file_not_exists', group: 'files', fields: [PATH]},
    {type: 'file_content_equals', group: 'files', fields: [PATH, {name: 'expected', kind: 'area'}, {name: 'trim', kind: 'flag'}]},
    {type: 'file_content_regex', group: 'files', fields: [PATH, txt('pattern'), {name: 'flags', kind: 'icase'}]},
    {type: 'file_mode', group: 'files', fields: [PATH, EXPECTED]},
    {type: 'file_owner', group: 'files', fields: [PATH, EXPECTED]},
    {type: 'symlink_target', group: 'files', fields: [PATH, EXPECTED]},
    {type: 'cwd_equals', group: 'files', fields: [EXPECTED]},
    {type: 'file_yaml', group: 'files', fields: [PATH, txt('key'), txt('value')]},
    {type: 'command_used', group: 'commands', fields: [txt('command'), txt('pattern')]},
    {type: 'command_not_used', group: 'commands', fields: [txt('command'), txt('pattern')]},
    {type: 'max_commands', group: 'commands', fields: [num('max')]},
    {type: 'last_exit_code', group: 'commands', fields: [num('expected')]},
    {type: 'git_branch_exists', group: 'git', fields: [txt('branch'), txt('repo')]},
    {type: 'git_head_branch', group: 'git', fields: [txt('branch'), txt('repo')]},
    {type: 'git_tag_exists', group: 'git', fields: [txt('tag'), txt('repo')]},
    {type: 'git_commit_count', group: 'git', fields: [txt('branch'), num('expected'), num('min'), num('max'), txt('repo')]},
    {type: 'git_file_tracked', group: 'git', fields: [txt('file'), txt('branch'), txt('repo')]},
    {type: 'git_file_not_tracked', group: 'git', fields: [txt('file'), txt('branch'), txt('repo')]},
    {type: 'git_clean_working_tree', group: 'git', fields: [txt('repo')]},
    {type: 'git_merged_into', group: 'git', fields: [txt('branch'), txt('into'), txt('repo')]},
    {type: 'git_remote_synced', group: 'git', fields: [txt('remote'), txt('branch'), txt('repo')]},
    {type: 'gh_issue', group: 'github', fields: [num('number'), txt('title'), txt('state')]},
    {type: 'gh_pr', group: 'github',
        fields: [num('number'), txt('title'), txt('head'), txt('base'), txt('state'), txt('method'), txt('reviewer')]},
    {type: 'gh_run', group: 'github', fields: [txt('workflow'), txt('branch'), txt('event'), txt('conclusion')]},
    // The checks below have structured data (ACL entries, quotas, services, partitions): they are edited as JSON.
    {type: 'file_acl', group: 'system', fields: null},
    {type: 'quota_limits', group: 'system', fields: null},
    {type: 'sudo_allowed', group: 'system', fields: null},
    {type: 'service_state', group: 'system', fields: null},
    {type: 'disk_partition', group: 'system', fields: null},
    {type: 'mounted', group: 'system', fields: null},
    {type: 'package_state', group: 'system', fields: null},
];

export const GROUPS = ['files', 'commands', 'git', 'github', 'system'];

/**
 * The definition of a check type.
 *
 * @param {string} type check type
 * @returns {Object|null}
 */
export const find = (type) => CHECKS.find((c) => c.type === type) || null;

/**
 * Read the value of a field from a check as the text of an input.
 *
 * @param {Object} check one assertion
 * @param {Object} field field definition
 * @returns {string|boolean}
 */
export const readField = (check, field) => {
    const v = check[field.name];
    if (field.kind === 'flag') {
        return v !== false && v !== 'false';
    }
    if (field.kind === 'icase') {
        return v === 'i';
    }
    return v === undefined || v === null ? '' : String(v);
};

/**
 * Set a field of a check from the value of an input. An empty value removes the field.
 *
 * @param {Object} check one assertion, changed in place
 * @param {Object} field field definition
 * @param {string|boolean} value value of the input
 */
export const writeField = (check, field, value) => {
    if (field.kind === 'flag') {
        if (value) {
            delete check[field.name];
        } else {
            check[field.name] = false;
        }
        return;
    }
    if (field.kind === 'icase') {
        if (value) {
            check[field.name] = 'i';
        } else {
            delete check[field.name];
        }
        return;
    }
    if (value === '' && field.kind !== 'area' && !(field.kind === 'text' && field.name === 'expected')) {
        delete check[field.name];
    } else if (field.kind === 'number') {
        const n = Number(value);
        if (value === '' || Number.isNaN(n)) {
            delete check[field.name];
        } else {
            check[field.name] = n;
        }
    } else {
        check[field.name] = value;
    }
};

/**
 * A new check of a type with sensible empty fields.
 *
 * @param {string} type check type
 * @returns {Object}
 */
export const create = (type) => ({type, weight: 1});
