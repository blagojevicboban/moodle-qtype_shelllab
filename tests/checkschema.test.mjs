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
 * Tests of the Test Builder schema: every check type of the verifier has a form, and the fields round trip.
 *
 * Run: node --test tests/checkschema.test.mjs
 *
 * @package    qtype_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import test from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import {CHECKS, find, readField, writeField, create} from '../amd/src/checkschema-lazy.js';

const php = fs.readFileSync(new URL('../classes/local/verifier.php', import.meta.url), 'utf8');
const langs = ['en', 'sr_lt', 'sr_cr'].map((code) => ({
    code,
    text: fs.readFileSync(new URL(`../lang/${code}/qtype_shelllab.php`, import.meta.url), 'utf8'),
}));
const types = [...php.match(/public const TYPES = \[([^\]]*)\]/)[1].matchAll(/'([a-z_]+)'/g)].map((m) => m[1]);

test('every verifier type has a builder entry and the other way round', () => {
    assert.deepEqual(CHECKS.map((c) => c.type).sort(), [...types].sort());
});

test('every type and field has a language string in en, sr_lt and sr_cr', () => {
    for (const {code, text} of langs) {
        for (const c of CHECKS) {
            assert.ok(text.includes(`$string['check_${c.type}']`), `${code}: check_${c.type}`);
            for (const f of c.fields || []) {
                assert.ok(text.includes(`$string['field_${f.name}']`), `${code}: field_${f.name}`);
            }
        }
    }
});

test('edit.js loads language strings for every checkschema field', () => {
    const editSrc = fs.readFileSync(new URL('../amd/src/edit-lazy.js', import.meta.url), 'utf8');
    assert.ok(editSrc.includes('CHECKS.reduce'), 'FIELDS should be derived from CHECKS');
});

test('fields round trip', () => {
    const check = create('file_content_equals');
    const [path, expected, trim] = find('file_content_equals').fields;
    writeField(check, path, '/a');
    writeField(check, expected, 'x\ny');
    writeField(check, trim, false);
    assert.deepEqual(check, {type: 'file_content_equals', weight: 1, path: '/a', expected: 'x\ny', trim: false});
    assert.equal(readField(check, trim), false);
    writeField(check, trim, true);
    assert.equal('trim' in check, false);
    assert.equal(readField(check, trim), true);
});

test('number and empty fields', () => {
    const check = create('git_commit_count');
    const fields = Object.fromEntries(find('git_commit_count').fields.map((f) => [f.name, f]));
    writeField(check, fields.expected, '3');
    writeField(check, fields.min, 'x');
    writeField(check, fields.branch, '');
    assert.deepEqual(check, {type: 'git_commit_count', weight: 1, expected: 3});
    writeField(check, fields.expected, '');
    assert.equal('expected' in check, false);
});

test('case flag and an empty expected value', () => {
    const check = create('file_content_regex');
    const flags = find('file_content_regex').fields[2];
    writeField(check, flags, true);
    assert.equal(check.flags, 'i');
    writeField(check, flags, false);
    assert.equal('flags' in check, false);
    const mode = create('file_mode');
    writeField(mode, find('file_mode').fields[1], '');
    assert.equal(mode.expected, '');
});
