# Changelog

## 1.1.0 (2027010101), 2027-01-01

- New option *Lab Tutor hints* of a question: with the plugin `local_labtutor` 0.8.0 or later installed and switched on, students can ask for hints on that question, also in a quiz. Off by default. The option is kept in Moodle XML and in backups.
- Fixed: PHP warnings when questions are imported from Moodle XML.

## 1.0.0 (2027010100), 2027-01-01

- Graduated from beta to `MATURITY_STABLE` (1.0.0) alongside `filter_shelllab` 1.0.0.

## 0.8.1 (2026122800), 2026-12-28

- Fixed **Load preset**: the preset was applied once more in the terminal, so every check was listed twice and the checks or files that the teacher removed came back for the student. Questions already saved with 0.8.0 are shown correctly too.

## 0.8.0 (2026122700), 2026-12-27

- Fixed missing field labels in the Test Builder for `file_yaml`, `gh_issue`, `gh_pr` (including `reviewer`) and `gh_run` by deriving field string keys automatically from `checkschema-lazy.js`.
- Added **Start from a preset / Load preset** (all 61 Linux and Git presets) and **Try scenario** live terminal preview directly in the question editing form.
- Lazy-loaded `edit-lazy.js`, `checkschema-lazy.js` and `attempt-lazy.js` behind thin entry points.
- Extracted snapshot structure, Git SHA-1 and history validation into `classes/local/snapshot_integrity.php`.
- Added CI `js-tests` job with `en`/`sr_lt`/`sr_cr` schema string checks and `grading.json` freshness verification; raised maturity to beta. Requires `filter_shelllab` 0.9.0.

## 0.7.0 (2026120703), 2026-12-07

- The check `gh_pr` has a new field `reviewer`: the pull request must be approved by that account (also in the Test
  Builder). The server checks the reviews in the snapshot.
- Needs filter_shelllab 0.8.0.

## 0.6.0 (2026120702), 2026-12-07

- New checks `gh_issue`, `gh_pr`, `gh_run` (simulated GitHub: issue state, pull request state, base and merge method,
  latest workflow run) and `file_yaml` (a key of a YAML file, with an optional value), also in the Test Builder (a new
  GitHub group). The server checks the state of the simulated GitHub (a merged pull request needs its merge commit) and
  reads YAML with the Symfony parser of Moodle.
- A merge commit made by `gh pr merge` counts as made by a command line of the student.
- Needs filter_shelllab 0.7.0.

## 0.5.0 (2026120701), 2026-12-07

- Test Builder on the editing form: a list of forms for all checks (files, commands, Git), with weight, text for the
  student, up, down and remove; system checks (ACL, quota, sudo, service, partition, mount, package) are edited as JSON.
  The scenario field stays in step in both directions.
- Replay bar in the review of an attempt: a slider and step buttons show the terminal after the first N commands.
- Behat test for the preview, Node test for the builder schema, browser tests for the builder and the review.

## 0.4.1 (2026120601), 2026-12-06

- The `disk_partition` check also knows `swap`, `active`, `gpt`, `extended` and `logical`.
- Grading fixtures for the swap, logical partition and GPT exercises of filter_shelllab.
- Requires filter_shelllab 0.5.1.

## 0.4.0 (2026120500), 2026-12-05

- New checks in the server verifier: `git_file_not_tracked`, `file_acl`, `quota_limits`, `service_state`,
  `disk_partition`, `mounted`, `package_state` and `sudo_allowed`, with language strings (en, sr_lt, sr_cr).
- The clean working tree check respects `.gitignore`, `.git/info/exclude` and `core.excludesFile`.
- Requires filter_shelllab 0.4.0.

## 0.3.0 (2026120302), 2026-12-03

- Added `git_remote_synced` assertion in the server verifier (`qtype_shelllab\local\verifier`) and language strings (en,
  sr_lt, sr_cr).
- Added annotated tag object integrity verification and bare repository support in snapshots.
- Requires filter_shelllab 0.3.0.

## 0.2.0 (2026120301), 2026-12-03

- The attempt uses the new terminal of filter_shelllab 0.2.0 (colours, Tab completion, Ctrl+R, file tree, nano).
- The saved answer also carries the edits made in nano; reopening an attempt replays the commands and the edits to the
  same state.
- Requires filter_shelllab 0.2.0.

## 0.1.0 (2026120300), 2026-12-03

- Phase 0 scaffold of qtype_shelllab: version, language strings (en, sr_lt, sr_cr), privacy provider and CI.
- Automatic grading: the attempt saves a snapshot of the final state, the server verifier checks its integrity (Git
  object ids, refs, virtual clock against the command history) and grades the assertions like the browser grader.
