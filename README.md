# ShellLab question type for Moodle (qtype_shelllab)

**Website:** [ShellLab on CodeLab Edu](https://codelabedu.com/linux-git-terminal-moodle) · [playground](https://codelabedu.com/play-shelllab) · [free question packs](https://codelabedu.com/packs)

Linux and Git questions: the student solves a task in the simulated ShellLab terminal (from `filter_shelllab`), and
the question is graded automatically from the final state: files, permissions, ACLs, disk quotas, sudo rules,
services, disks, packages, owners, the working directory, the commands used, branches and commits.

**Status: 0.5.0 alpha.** The student works in the full terminal of filter_shelllab 0.5.1 (Linux and Git, colours, Tab
completion, history search, file tree, nano, live Git graph). The question saves a snapshot of the final state, with the
commands and the nano edits, and grades it on the server with the assertions of the scenario (JSON). The Test Builder on
the editing form adds, fills, moves and removes the checks, and the review of an attempt has a replay bar that shows the
terminal after the first N commands of the student.

## How grading works

- The attempt replays the student's commands in the browser and saves the snapshot (at most 256 KB) as the response.
- The server verifier (`classes/local/verifier.php`) checks the structure, recomputes every Git object id, checks that
  refs point to existing commits of the right type, and checks the virtual clock: every commit after the start of the
  scenario must fall on a command line that runs a Git command that makes commits. Then it grades the assertions.
- The browser grader of `filter_shelllab` and the server verifier give the same results on the shared fixtures in
  `tests/fixtures/grading.json` (written by `tests/fixtures/write-grading-json.mjs` of filter_shelllab).
- Known limit: the server does not run the commands again. A student who edits the snapshot by hand, keeps the clock
  consistent and types matching command lines can make it pass. The checks above stop casual tampering, not a
  determined attacker; use ShellLab questions for practice and formative quizzes.

## Requirements

Moodle 4.5 to 5.3, PHP 8.2 or later, `filter_shelllab` 0.5.1 or later.

## Support the project

This plugin is free and open source, and every feature in it stays free. If it is useful in your teaching, you can support its development:

- [Sponsor on GitHub](https://github.com/sponsors/blagojevicboban)
- [Donate via PayPal](https://paypal.me/blagojevicboban)

A donation is voluntary. It does not unlock features or buy support. Bug reports and ideas are just as welcome in the issue tracker of this repository.

## License

GNU GPL v3 or later.
