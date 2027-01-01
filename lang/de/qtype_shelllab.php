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
 * Strings for component 'qtype_shelllab', language 'de'.
 *
 * @package    qtype_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aihints'] = 'Lab-Tutor-Hinweise';
$string['aihints_desc'] = 'Lernenden erlauben, bei dieser Frage schrittweise Hinweise vom Lab Tutor anzufordern';
$string['aihints_help'] = 'Wenn aktiviert und das optionale Plugin Lab Tutor (local_labtutor) auf der Website aktiv ist, können Lernende schrittweise Hinweise anfordern, ohne die Lösung zu sehen.';
$string['builder_add'] = 'Neue Prüfung';
$string['builder_addbutton'] = 'Prüfung hinzufügen';
$string['builder_down'] = 'Nach unten';
$string['builder_error_json'] = 'Dies ist kein gültiges JSON oder der Prüfungstyp wurde geändert. Die Prüfung behält ihren letzten gültigen Wert.';
$string['builder_group_commands'] = 'Befehle';
$string['builder_group_files'] = 'Dateien';
$string['builder_group_git'] = 'Git';
$string['builder_group_github'] = 'GitHub (simuliert)';
$string['builder_group_linux'] = 'Linux';
$string['builder_group_system'] = 'System (JSON)';
$string['builder_intro'] = 'Die Prüfungen, die der Server am Endzustand des Terminals auswertet. Das Szenariofeld unten bleibt mit dieser Liste synchron.';
$string['builder_json'] = 'Prüfung als JSON';
$string['builder_label'] = 'Text für Lernende (optional)';
$string['builder_loadpreset'] = 'Vorlage laden';
$string['builder_preset'] = 'Mit einer Vorlage beginnen';
$string['builder_preset_none'] = 'Vorlage auswählen...';
$string['builder_remove'] = 'Entfernen';
$string['builder_try'] = 'Szenario testen';
$string['builder_try_hide'] = 'Vorschau ausblenden';
$string['builder_up'] = 'Nach oben';
$string['builder_weight'] = 'Gewichtung';
$string['check_command_not_used'] = 'Befehl nicht verwendet';
$string['check_command_used'] = 'Befehl verwendet';
$string['check_cwd_equals'] = 'Aktuelles Verzeichnis';
$string['check_dir_exists'] = 'Verzeichnis existiert';
$string['check_disk_partition'] = 'Festplattenpartition';
$string['check_file_acl'] = 'ACL-Eintrag';
$string['check_file_content_equals'] = 'Dateiinhalt';
$string['check_file_content_regex'] = 'Dateiinhalt entspricht Muster';
$string['check_file_exists'] = 'Datei existiert';
$string['check_file_mode'] = 'Berechtigungen';
$string['check_file_not_exists'] = 'Datei existiert nicht';
$string['check_file_owner'] = 'Eigentümer';
$string['check_file_yaml'] = 'YAML-Datei enthält Schlüssel';
$string['check_gh_issue'] = 'GitHub-Issue';
$string['check_gh_pr'] = 'GitHub-Pull-Request';
$string['check_gh_run'] = 'GitHub-Actions-Lauf';
$string['check_git_branch_exists'] = 'Branch existiert';
$string['check_git_clean_working_tree'] = 'Sauberes Arbeitsverzeichnis';
$string['check_git_commit_count'] = 'Anzahl der Commits';
$string['check_git_file_not_tracked'] = 'Datei nicht committet';
$string['check_git_file_tracked'] = 'Datei committet';
$string['check_git_head_branch'] = 'Aktueller Branch';
$string['check_git_merged_into'] = 'Branch zusammengeführt';
$string['check_git_remote_synced'] = 'Remote-Branch synchronisiert';
$string['check_git_tag_exists'] = 'Tag existiert';
$string['check_last_exit_code'] = 'Exit-Status des letzten Befehls';
$string['check_max_commands'] = 'Höchstens so viele Befehle';
$string['check_mounted'] = 'Eingehängtes Dateisystem';
$string['check_package_state'] = 'Paketstatus';
$string['check_quota_limits'] = 'Festplattenkontingent';
$string['check_service_state'] = 'Dienststatus';
$string['check_sudo_allowed'] = 'Sudo-Berechtigung';
$string['check_symlink_target'] = 'Symbolischer Link';
$string['checkfailed'] = 'Nicht erledigt';
$string['checkpassed'] = 'Erledigt';
$string['config'] = 'Szenario (shelllab-v1 JSON)';
$string['config_help'] = 'Startdateien, anfängliche Git-Historie, Benutzer, Arbeitsverzeichnis und Prüfungen (Assertions), die der Server am Endzustand auswertet. Der Test-Builder oben bearbeitet die Prüfungen.';
$string['error_assertion'] = 'Prüfung Nummer {$a} hat einen unbekannten Typ.';
$string['error_config'] = 'Dies ist kein gültiges shelllab-v1-Szenario.';
$string['error_noassertions'] = 'Fügen Sie mindestens eine Prüfung (assertions) hinzu.';
$string['error_snapshot_history'] = 'Die Antwort passt nicht zu den eingegebenen Befehlen und wurde daher nicht bewertet.';
$string['error_snapshot_integrity'] = 'Die Git-Daten der Antwort sind beschädigt, daher wurde sie nicht bewertet.';
$string['error_snapshot_invalid'] = 'Die Antwort konnte nicht gelesen werden.';
$string['error_snapshot_toolarge'] = 'Die Antwort ist größer als 256 KB und wurde daher nicht bewertet.';
$string['error_toolarge'] = 'Die Antwort ist größer als 256 KB. Entfernen Sie große Dateien und versuchen Sie es erneut.';
$string['field_base'] = 'Basis-Branch';
$string['field_branch'] = 'Branch';
$string['field_command'] = 'Befehlsname';
$string['field_conclusion'] = 'Ergebnis des letzten Laufs (leer: success)';
$string['field_event'] = 'Ereignis (push, pull_request)';
$string['field_expected'] = 'Erwarteter Wert';
$string['field_file'] = 'Datei im Repository';
$string['field_flags'] = 'Groß-/Kleinschreibung ignorieren';
$string['field_head'] = 'Quell-Branch des Pull Requests';
$string['field_into'] = 'In Branch (leer: HEAD)';
$string['field_key'] = 'Schlüssel (Punktpfad, z. B. jobs.test.steps.1.run)';
$string['field_max'] = 'Maximum';
$string['field_method'] = 'Merge-Methode (merge, squash, rebase)';
$string['field_min'] = 'Minimum';
$string['field_number'] = 'Nummer';
$string['field_path'] = 'Pfad';
$string['field_pattern'] = 'Muster (regulärer Ausdruck)';
$string['field_remote'] = 'Remote (leer: origin)';
$string['field_repo'] = 'Repository-Ordner (leer: das erste)';
$string['field_reviewer'] = 'Genehmigt von (Kontoname)';
$string['field_state'] = 'Status (open, closed, merged)';
$string['field_tag'] = 'Tag';
$string['field_title'] = 'Titel enthält';
$string['field_trim'] = 'Abschließende Zeilenumbrüche ignorieren';
$string['field_value'] = 'Wert (leer: beliebig)';
$string['field_workflow'] = 'Workflow-Name enthält';
$string['noresponse'] = 'Keine Befehle eingegeben.';
$string['pleaseuseterminal'] = 'Bitte lösen Sie die Aufgabe im Terminal.';
$string['pluginname'] = 'ShellLab';
$string['pluginname_help'] = 'Lernende lösen eine Aufgabe in einem simulierten Linux-Terminal mit Dateisystem und Git. Der Server prüft den Endzustand: Dateien, Berechtigungen, Branches und Commits.';
$string['pluginname_link'] = 'question/type/shelllab';
$string['pluginnameadding'] = 'ShellLab-Frage hinzufügen';
$string['pluginnameediting'] = 'ShellLab-Frage bearbeiten';
$string['pluginnamesummary'] = 'Linux und Git: Lernende arbeiten in einem simulierten Terminal und der Server prüft den Endzustand von Dateien und Repositories.';
$string['privacy:metadata'] = 'Der Fragetyp ShellLab speichert über die Frage-Engine hinaus keine personenbezogenen Daten.';
$string['replay_end'] = 'Ende';
$string['replay_next'] = 'Nächster Befehl';
$string['replay_prev'] = 'Vorheriger Befehl';
$string['replay_start'] = 'Vor dem ersten Befehl.';
$string['replay_status'] = 'Befehl {$a->current} von {$a->total}: {$a->command}';
$string['replay_title'] = 'Wiedergabe der Befehle der Lernenden';
$string['shelllabheader'] = 'ShellLab';
$string['summary'] = '{$a} Befehle:';
