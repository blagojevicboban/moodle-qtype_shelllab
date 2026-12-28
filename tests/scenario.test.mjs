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
 * Tests of the scenario of a question with a loaded preset.
 *
 * Run: node --test tests/scenario.test.mjs
 *
 * @package    qtype_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
import test from 'node:test';
import assert from 'node:assert/strict';
import {markExpanded} from '../amd/src/scenario-lazy.js';

const full = {schema: 'shelllab-v1', preset: 'first-steps', clock: 1, limits: {}, files: {}, services: null, disks: null,
    packages: null, assertions: [{type: 'dir_exists', path: '/home/student/projects'}]};

test('a written out preset saved by 0.8.0 is marked, the original is not changed', () => {
    assert.equal(markExpanded(full).presetApplied, true);
    assert.equal(full.presetApplied, undefined);
    assert.deepEqual(markExpanded(full).assertions, full.assertions);
});

test('a short scenario, a scenario without a preset and a broken one stay as they are', () => {
    const short = {schema: 'shelllab-v1', preset: 'first-steps', assertions: [{type: 'file_exists', path: '/x'}]};
    assert.equal(markExpanded(short), short);
    const own = Object.assign({}, full, {preset: null});
    assert.equal(markExpanded(own), own);
    const marked = Object.assign({}, full, {presetApplied: true});
    assert.equal(markExpanded(marked), marked);
    assert.equal(markExpanded(null), null);
});
