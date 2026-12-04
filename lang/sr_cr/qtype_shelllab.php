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
 * Language strings for qtype_shelllab, language 'sr_cr'.
 *
 * @package    qtype_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['check_command_not_used'] = 'Команда није коришћена';
$string['check_command_used'] = 'Коришћена команда';
$string['check_cwd_equals'] = 'Тренутни директоријум';
$string['check_dir_exists'] = 'Директоријум постоји';
$string['check_disk_partition'] = 'Партиција диска';
$string['check_file_acl'] = 'ACL ставка';
$string['check_file_content_equals'] = 'Садржај фајла';
$string['check_file_content_regex'] = 'Садржај фајла одговара';
$string['check_file_exists'] = 'Фајл постоји';
$string['check_file_mode'] = 'Дозволе';
$string['check_file_not_exists'] = 'Фајл не постоји';
$string['check_file_owner'] = 'Власник';
$string['check_git_branch_exists'] = 'Грана постоји';
$string['check_git_clean_working_tree'] = 'Чист радни директоријум';
$string['check_git_commit_count'] = 'Број commit-ова';
$string['check_git_file_not_tracked'] = 'Фајл није у commit-у';
$string['check_git_file_tracked'] = 'Фајл је у commit-у';
$string['check_git_head_branch'] = 'Тренутна грана';
$string['check_git_merged_into'] = 'Грана је спојена';
$string['check_git_remote_synced'] = 'Удаљена грана је синхронизована';
$string['check_git_tag_exists'] = 'Таг постоји';
$string['check_last_exit_code'] = 'Излазни код последње команде';
$string['check_max_commands'] = 'Највише оволико команди';
$string['check_mounted'] = 'Монтиран фајл систем';
$string['check_package_state'] = 'Стање пакета';
$string['check_quota_limits'] = 'Квота диска';
$string['check_service_state'] = 'Стање сервиса';
$string['check_sudo_allowed'] = 'Sudo дозвола';
$string['check_symlink_target'] = 'Симболичка веза';
$string['checkfailed'] = 'Није урађено';
$string['checkpassed'] = 'Урађено';
$string['config'] = 'Сценарио (shelllab-v1 JSON)';
$string['config_help'] = 'Почетни фајлови, почетна Git историја, корисник, радни директоријум и провере (assertions) које сервер проверава над крајњим стањем. Визуелни Test Builder долази у каснијој верзији.';
$string['error_assertion'] = 'Провера број {$a} има непознат тип.';
$string['error_config'] = 'Ово није shelllab-v1 сценарио.';
$string['error_noassertions'] = 'Додај бар једну проверу (assertions).';
$string['error_snapshot_history'] = 'Одговор се не слаже са унетим командама, па није оцењен.';
$string['error_snapshot_integrity'] = 'Git подаци одговора су оштећени, па одговор није оцењен.';
$string['error_snapshot_invalid'] = 'Одговор не може да се прочита.';
$string['error_snapshot_toolarge'] = 'Одговор је већи од 256 KB, па није оцењен.';
$string['error_toolarge'] = 'Одговор је већи од 256 KB. Обриши велике фајлове и покушај поново.';
$string['noresponse'] = 'Ниједна команда није унета.';
$string['pleaseuseterminal'] = 'Реши задатак у терминалу.';
$string['pluginname'] = 'ShellLab';
$string['pluginname_help'] = 'Ученик решава задатак у симулираном Linux терминалу са фајл-системом и Git-ом. Сервер проверава крајње стање: фајлове, дозволе, гране и commit-ове.';
$string['pluginname_link'] = 'question/type/shelllab';
$string['pluginnameadding'] = 'Додавање ShellLab питања';
$string['pluginnameediting'] = 'Уређивање ShellLab питања';
$string['pluginnamesummary'] = 'Linux и Git: ученик ради у симулираном терминалу, а сервер проверава крајње стање фајлова и репозиторијума.';
$string['privacy:metadata'] = 'Тип питања ShellLab не чува личне податке осим оних у систему питања.';
$string['shelllabheader'] = 'ShellLab';
$string['summary'] = 'Команде ({$a}):';
