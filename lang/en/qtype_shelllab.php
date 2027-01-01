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
 * Language strings for qtype_shelllab, language 'en'.
 *
 * @package    qtype_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['aihints'] = 'Lab Tutor hints';
$string['aihints_desc'] = 'Allow students to ask Lab Tutor for progressive hints on this question';
$string['aihints_help'] = 'When enabled and the optional Lab Tutor plugin (local_labtutor) is active on the site, students may ask for progressive hints without seeing the solution.';
$string['builder_add'] = 'New check';
$string['builder_addbutton'] = 'Add check';
$string['builder_down'] = 'Down';
$string['builder_error_json'] = 'This is not valid JSON, or the type of the check was changed. The check keeps its last valid value.';
$string['builder_group_commands'] = 'Commands';
$string['builder_group_files'] = 'Files';
$string['builder_group_git'] = 'Git';
$string['builder_group_github'] = 'GitHub (simulated)';
$string['builder_group_linux'] = 'Linux';
$string['builder_group_system'] = 'System (JSON)';
$string['builder_intro'] = 'The checks the server evaluates on the final state of the terminal. The scenario field below stays in step with this list.';
$string['builder_json'] = 'Check as JSON';
$string['builder_label'] = 'Text shown to the student (optional)';
$string['builder_loadpreset'] = 'Load preset';
$string['builder_preset'] = 'Start from a preset';
$string['builder_preset_none'] = 'Choose a preset...';
$string['builder_remove'] = 'Remove';
$string['builder_try'] = 'Try scenario';
$string['builder_try_hide'] = 'Hide preview';
$string['builder_up'] = 'Up';
$string['builder_weight'] = 'Weight';
$string['check_command_not_used'] = 'Command not used';
$string['check_command_used'] = 'Command used';
$string['check_cwd_equals'] = 'Current directory';
$string['check_dir_exists'] = 'Directory exists';
$string['check_disk_partition'] = 'Disk partition';
$string['check_file_acl'] = 'ACL entry';
$string['check_file_content_equals'] = 'File content';
$string['check_file_content_regex'] = 'File content matches';
$string['check_file_exists'] = 'File exists';
$string['check_file_mode'] = 'Permissions';
$string['check_file_not_exists'] = 'File does not exist';
$string['check_file_owner'] = 'Owner';
$string['check_file_yaml'] = 'YAML file has key';
$string['check_gh_issue'] = 'GitHub issue';
$string['check_gh_pr'] = 'GitHub pull request';
$string['check_gh_run'] = 'GitHub Actions run';
$string['check_git_branch_exists'] = 'Branch exists';
$string['check_git_clean_working_tree'] = 'Clean working tree';
$string['check_git_commit_count'] = 'Number of commits';
$string['check_git_file_not_tracked'] = 'File not committed';
$string['check_git_file_tracked'] = 'File committed';
$string['check_git_head_branch'] = 'Current branch';
$string['check_git_merged_into'] = 'Branch merged';
$string['check_git_remote_synced'] = 'Remote branch synced';
$string['check_git_tag_exists'] = 'Tag exists';
$string['check_last_exit_code'] = 'Exit status of the last command';
$string['check_max_commands'] = 'At most this many commands';
$string['check_mounted'] = 'Mounted file system';
$string['check_package_state'] = 'Package state';
$string['check_quota_limits'] = 'Disk quota';
$string['check_service_state'] = 'Service state';
$string['check_sudo_allowed'] = 'Sudo permission';
$string['check_symlink_target'] = 'Symbolic link';
$string['checkfailed'] = 'Not done';
$string['checkpassed'] = 'Done';
$string['config'] = 'Scenario (shelllab-v1 JSON)';
$string['config_help'] = 'The starting files, the starting Git history, the user, the working directory and the checks (assertions) the server evaluates on the final state. The Test Builder above edits the checks.';
$string['error_assertion'] = 'Check number {$a} has an unknown type.';
$string['error_config'] = 'This is not a shelllab-v1 scenario.';
$string['error_noassertions'] = 'Add at least one check (assertions).';
$string['error_snapshot_history'] = 'The answer does not match the commands that were typed, so it was not graded.';
$string['error_snapshot_integrity'] = 'The Git data of the answer is damaged, so it was not graded.';
$string['error_snapshot_invalid'] = 'The answer could not be read.';
$string['error_snapshot_toolarge'] = 'The answer is larger than 256 KB, so it was not graded.';
$string['error_toolarge'] = 'The answer is larger than 256 KB. Remove large files and try again.';
$string['field_base'] = 'Base branch';
$string['field_branch'] = 'Branch';
$string['field_command'] = 'Command name';
$string['field_conclusion'] = 'Conclusion of the latest run (empty: success)';
$string['field_event'] = 'Event (push, pull_request)';
$string['field_expected'] = 'Expected value';
$string['field_file'] = 'File in the repository';
$string['field_flags'] = 'Ignore case';
$string['field_head'] = 'Head branch of the pull request';
$string['field_into'] = 'Into branch (empty: HEAD)';
$string['field_key'] = 'Key (dotted path, for example jobs.test.steps.1.run)';
$string['field_max'] = 'Maximum';
$string['field_method'] = 'Merge method (merge, squash, rebase)';
$string['field_min'] = 'Minimum';
$string['field_number'] = 'Number';
$string['field_path'] = 'Path';
$string['field_pattern'] = 'Pattern (regular expression)';
$string['field_remote'] = 'Remote (empty: origin)';
$string['field_repo'] = 'Repository folder (empty: the first one)';
$string['field_reviewer'] = 'Approved by (account name)';
$string['field_state'] = 'State (open, closed, merged)';
$string['field_tag'] = 'Tag';
$string['field_title'] = 'Title contains';
$string['field_trim'] = 'Ignore trailing newlines';
$string['field_value'] = 'Value (empty: any)';
$string['field_workflow'] = 'Workflow name contains';
$string['noresponse'] = 'No commands typed.';
$string['pleaseuseterminal'] = 'Please solve the task in the terminal.';
$string['pluginname'] = 'ShellLab';
$string['pluginname_help'] = 'The student solves a task in a simulated Linux terminal with a file system and Git. The server checks the final state: files, permissions, branches and commits.';
$string['pluginname_link'] = 'question/type/shelllab';
$string['pluginnameadding'] = 'Adding a ShellLab question';
$string['pluginnameediting'] = 'Editing a ShellLab question';
$string['pluginnamesummary'] = 'Linux and Git: the student works in a simulated terminal and the server checks the final state of files and repositories.';
$string['privacy:metadata'] = 'The ShellLab question type does not store any personal data beyond the question engine.';
$string['replay_end'] = 'End';
$string['replay_next'] = 'Next command';
$string['replay_prev'] = 'Previous command';
$string['replay_start'] = 'Before the first command.';
$string['replay_status'] = 'Command {$a->current} of {$a->total}: {$a->command}';
$string['replay_title'] = 'Replay of the commands of the student';
$string['shelllabheader'] = 'ShellLab';
$string['summary'] = '{$a} commands:';
