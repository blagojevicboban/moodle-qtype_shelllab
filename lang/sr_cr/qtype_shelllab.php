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

$string['aihints'] = 'Lab Tutor наговештаји';
$string['aihints_desc'] = 'Дозволи ученицима да траже постепене наговештаје од Lab Tutor-а на овом питању';
$string['aihints_help'] = 'Када је укључено и опциони додатак Lab Tutor (local_labtutor) је активан на сајту, ученици могу тражити постепене наговештаје без готовог решења.';
$string['builder_add'] = 'Нова провера';
$string['builder_addbutton'] = 'Додај проверу';
$string['builder_down'] = 'Доле';
$string['builder_error_json'] = 'Ово није исправан JSON или је промењен тип провере. Провера задржава последњу исправну вредност.';
$string['builder_group_commands'] = 'Команде';
$string['builder_group_files'] = 'Фајлови';
$string['builder_group_git'] = 'Git';
$string['builder_group_github'] = 'GitHub (симулиран)';
$string['builder_group_linux'] = 'Linux';
$string['builder_group_system'] = 'Систем (JSON)';
$string['builder_intro'] = 'Провере које сервер проверава над крајњим стањем терминала. Поље са сценаријем испод остаје усклађено са овом листом.';
$string['builder_json'] = 'Провера као JSON';
$string['builder_label'] = 'Текст који види студент (није обавезно)';
$string['builder_loadpreset'] = 'Учитај пример';
$string['builder_preset'] = 'Почни од примера';
$string['builder_preset_none'] = 'Изабери пример...';
$string['builder_remove'] = 'Уклони';
$string['builder_try'] = 'Испробај сценарио';
$string['builder_try_hide'] = 'Сакриј преглед';
$string['builder_up'] = 'Горе';
$string['builder_weight'] = 'Тежина';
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
$string['check_file_yaml'] = 'YAML фајл има кључ';
$string['check_gh_issue'] = 'GitHub проблем (issue)';
$string['check_gh_pr'] = 'GitHub pull request';
$string['check_gh_run'] = 'GitHub Actions извршавање';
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
$string['config_help'] = 'Почетни фајлови, почетна Git историја, корисник, радни директоријум и провере (assertions) које сервер проверава над крајњим стањем. Test Builder изнад уређује провере.';
$string['error_assertion'] = 'Провера број {$a} има непознат тип.';
$string['error_config'] = 'Ово није shelllab-v1 сценарио.';
$string['error_noassertions'] = 'Додај бар једну проверу (assertions).';
$string['error_snapshot_history'] = 'Одговор се не слаже са унетим командама, па није оцењен.';
$string['error_snapshot_integrity'] = 'Git подаци одговора су оштећени, па одговор није оцењен.';
$string['error_snapshot_invalid'] = 'Одговор не може да се прочита.';
$string['error_snapshot_toolarge'] = 'Одговор је већи од 256 KB, па није оцењен.';
$string['error_toolarge'] = 'Одговор је већи од 256 KB. Обриши велике фајлове и покушај поново.';
$string['field_base'] = 'Циљна грана';
$string['field_branch'] = 'Грана';
$string['field_command'] = 'Име команде';
$string['field_conclusion'] = 'Исход последњег извршавања (празно: success)';
$string['field_event'] = 'Догађај (push, pull_request)';
$string['field_expected'] = 'Очекивана вредност';
$string['field_file'] = 'Фајл у репозиторијуму';
$string['field_flags'] = 'Занемари велика и мала слова';
$string['field_head'] = 'Грана pull request-а';
$string['field_into'] = 'У грану (празно: HEAD)';
$string['field_key'] = 'Кључ (путања са тачкама, на пример jobs.test.steps.1.run)';
$string['field_max'] = 'Највише';
$string['field_method'] = 'Начин спајања (merge, squash, rebase)';
$string['field_min'] = 'Најмање';
$string['field_number'] = 'Број';
$string['field_path'] = 'Путања';
$string['field_pattern'] = 'Шаблон (регуларни израз)';
$string['field_remote'] = 'Удаљени репозиторијум (празно: оригин)';
$string['field_repo'] = 'Фолдер репозиторијума (празно: први)';
$string['field_reviewer'] = 'Одобрио (име налога)';
$string['field_state'] = 'Стање (open, closed, merged)';
$string['field_tag'] = 'Ознака';
$string['field_title'] = 'Наслов садржи';
$string['field_trim'] = 'Занемари завршне нове редове';
$string['field_value'] = 'Вредност (празно: било која)';
$string['field_workflow'] = 'Назив радног тока садржи';
$string['noresponse'] = 'Ниједна команда није унета.';
$string['pleaseuseterminal'] = 'Реши задатак у терминалу.';
$string['pluginname'] = 'ShellLab';
$string['pluginname_help'] = 'Ученик решава задатак у симулираном Linux терминалу са фајл-системом и Git-ом. Сервер проверава крајње стање: фајлове, дозволе, гране и commit-ове.';
$string['pluginname_link'] = 'question/type/shelllab';
$string['pluginnameadding'] = 'Додавање ShellLab питања';
$string['pluginnameediting'] = 'Уређивање ShellLab питања';
$string['pluginnamesummary'] = 'Linux и Git: ученик ради у симулираном терминалу, а сервер проверава крајње стање фајлова и репозиторијума.';
$string['privacy:metadata'] = 'Тип питања ShellLab не чува личне податке осим оних у систему питања.';
$string['replay_end'] = 'Крај';
$string['replay_next'] = 'Следећа команда';
$string['replay_prev'] = 'Претходна команда';
$string['replay_start'] = 'Пре прве команде.';
$string['replay_status'] = 'Команда {$a->current} од {$a->total}: {$a->command}';
$string['replay_title'] = 'Понављање команди студента';
$string['shelllabheader'] = 'ShellLab';
$string['summary'] = 'Команде ({$a}):';
