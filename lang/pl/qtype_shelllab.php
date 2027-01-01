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
 * Strings for component 'qtype_shelllab', language 'pl'.
 *
 * @package    qtype_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aihints'] = 'Wskazówki Lab Tutor';
$string['aihints_desc'] = 'Pozwól studentom prosić Lab Tutor o stopniowe wskazówki w tym pytaniu';
$string['aihints_help'] = 'Po włączeniu i gdy opcjonalna wtyczka Lab Tutor (local_labtutor) jest aktywna w witrynie, studenci mogą prosić o stopniowe wskazówki bez oglądania rozwiązania.';
$string['builder_add'] = 'Nowy test';
$string['builder_addbutton'] = 'Dodaj test';
$string['builder_down'] = 'W dół';
$string['builder_error_json'] = 'To nie jest poprawny JSON lub zmieniono typ testu. Test zachowuje ostatnią poprawną wartość.';
$string['builder_group_commands'] = 'Polecenia';
$string['builder_group_files'] = 'Pliki';
$string['builder_group_git'] = 'Git';
$string['builder_group_github'] = 'GitHub (symulowany)';
$string['builder_group_linux'] = 'Linux';
$string['builder_group_system'] = 'System (JSON)';
$string['builder_intro'] = 'Testy oceniane przez serwer na końcowym stanie terminala. Pole scenariusza poniżej pozostaje zsynchronizowane z tą listą.';
$string['builder_json'] = 'Test jako JSON';
$string['builder_label'] = 'Tekst pokazywany studentowi (opcjonalnie)';
$string['builder_loadpreset'] = 'Wczytaj szablon';
$string['builder_preset'] = 'Zacznij od szablonu';
$string['builder_preset_none'] = 'Wybierz szablon...';
$string['builder_remove'] = 'Usuń';
$string['builder_try'] = 'Wypróbuj scenariusz';
$string['builder_try_hide'] = 'Ukryj podgląd';
$string['builder_up'] = 'W górę';
$string['builder_weight'] = 'Waga';
$string['check_command_not_used'] = 'Polecenie nieużyte';
$string['check_command_used'] = 'Polecenie użyte';
$string['check_cwd_equals'] = 'Bieżący katalog';
$string['check_dir_exists'] = 'Katalog istnieje';
$string['check_disk_partition'] = 'Partycja dysku';
$string['check_file_acl'] = 'Wpis ACL';
$string['check_file_content_equals'] = 'Zawartość pliku';
$string['check_file_content_regex'] = 'Zawartość pliku pasuje do wzorca';
$string['check_file_exists'] = 'Plik istnieje';
$string['check_file_mode'] = 'Uprawnienia';
$string['check_file_not_exists'] = 'Plik nie istnieje';
$string['check_file_owner'] = 'Właściciel';
$string['check_file_yaml'] = 'Plik YAML zawiera klucz';
$string['check_gh_issue'] = 'Zgłoszenie (issue) GitHub';
$string['check_gh_pr'] = 'Pull request GitHub';
$string['check_gh_run'] = 'Uruchomienie GitHub Actions';
$string['check_git_branch_exists'] = 'Gałąź istnieje';
$string['check_git_clean_working_tree'] = 'Czyste drzewo robocze';
$string['check_git_commit_count'] = 'Liczba commitów';
$string['check_git_file_not_tracked'] = 'Plik niezatwierdzony (commit)';
$string['check_git_file_tracked'] = 'Plik zatwierdzony (commit)';
$string['check_git_head_branch'] = 'Bieżąca gałąź';
$string['check_git_merged_into'] = 'Gałąź scalona';
$string['check_git_remote_synced'] = 'Zdalna gałąź zsynchronizowana';
$string['check_git_tag_exists'] = 'Tag istnieje';
$string['check_last_exit_code'] = 'Kod wyjścia ostatniego polecenia';
$string['check_max_commands'] = 'Co najwyżej tyle poleceń';
$string['check_mounted'] = 'Zamontowany system plików';
$string['check_package_state'] = 'Stan pakietu';
$string['check_quota_limits'] = 'Limit dyskowy (quota)';
$string['check_service_state'] = 'Stan usługi';
$string['check_sudo_allowed'] = 'Uprawnienie sudo';
$string['check_symlink_target'] = 'Dowiązanie symboliczne';
$string['checkfailed'] = 'Niewykonane';
$string['checkpassed'] = 'Wykonane';
$string['config'] = 'Scenariusz (shelllab-v1 JSON)';
$string['config_help'] = 'Pliki początkowe, początkowa historia Git, użytkownik, katalog roboczy i testy (assertions), które serwer ocenia na stanie końcowym. Kreator testów powyżej edytuje testy.';
$string['error_assertion'] = 'Test numer {$a} ma nieznany typ.';
$string['error_config'] = 'To nie jest scenariusz shelllab-v1.';
$string['error_noassertions'] = 'Dodaj co najmniej jeden test (assertions).';
$string['error_snapshot_history'] = 'Odpowiedź nie zgadza się z wpisanymi poleceniami, więc nie została oceniona.';
$string['error_snapshot_integrity'] = 'Dane Git w odpowiedzi są uszkodzone, więc nie została oceniona.';
$string['error_snapshot_invalid'] = 'Nie udało się odczytać odpowiedzi.';
$string['error_snapshot_toolarge'] = 'Odpowiedź przekracza 256 KB, więc nie została oceniona.';
$string['error_toolarge'] = 'Odpowiedź przekracza 256 KB. Usuń duże pliki i spróbuj ponownie.';
$string['field_base'] = 'Gałąź bazowa';
$string['field_branch'] = 'Gałąź';
$string['field_command'] = 'Nazwa polecenia';
$string['field_conclusion'] = 'Wynik ostatniego uruchomienia (puste: success)';
$string['field_event'] = 'Zdarzenie (push, pull_request)';
$string['field_expected'] = 'Oczekiwana wartość';
$string['field_file'] = 'Plik w repozytorium';
$string['field_flags'] = 'Ignoruj wielkość liter';
$string['field_head'] = 'Gałąź źródłowa pull requesta';
$string['field_into'] = 'Do gałęzi (puste: HEAD)';
$string['field_key'] = 'Klucz (ścieżka z kropkami, np. jobs.test.steps.1.run)';
$string['field_max'] = 'Maksimum';
$string['field_method'] = 'Metoda scalania (merge, squash, rebase)';
$string['field_min'] = 'Minimum';
$string['field_number'] = 'Numer';
$string['field_path'] = 'Ścieżka';
$string['field_pattern'] = 'Wzorzec (wyrażenie regularne)';
$string['field_remote'] = 'Zdalne repozytorium (puste: origin)';
$string['field_repo'] = 'Folder repozytorium (puste: pierwsze)';
$string['field_reviewer'] = 'Zatwierdzone przez (nazwa konta)';
$string['field_state'] = 'Stan (open, closed, merged)';
$string['field_tag'] = 'Tag';
$string['field_title'] = 'Tytuł zawiera';
$string['field_trim'] = 'Ignoruj końcowe znaki nowej linii';
$string['field_value'] = 'Wartość (puste: dowolna)';
$string['field_workflow'] = 'Nazwa workflow zawiera';
$string['noresponse'] = 'Nie wpisano żadnych poleceń.';
$string['pleaseuseterminal'] = 'Rozwiąż zadanie w terminalu.';
$string['pluginname'] = 'ShellLab';
$string['pluginname_help'] = 'Student rozwiązuje zadanie w symulowanym terminalu Linux z systemem plików i Git. Serwer sprawdza stan końcowy: pliki, uprawnienia, gałęzie i commity.';
$string['pluginname_link'] = 'question/type/shelllab';
$string['pluginnameadding'] = 'Dodawanie pytania ShellLab';
$string['pluginnameediting'] = 'Edycja pytania ShellLab';
$string['pluginnamesummary'] = 'Linux i Git: student pracuje w symulowanym terminalu, a serwer sprawdza końcowy stan plików i repozytoriów.';
$string['privacy:metadata'] = 'Typ pytania ShellLab nie przechowuje żadnych danych osobowych poza silnikiem pytań.';
$string['replay_end'] = 'Koniec';
$string['replay_next'] = 'Następne polecenie';
$string['replay_prev'] = 'Poprzednie polecenie';
$string['replay_start'] = 'Przed pierwszym poleceniem.';
$string['replay_status'] = 'Polecenie {$a->current} z {$a->total}: {$a->command}';
$string['replay_title'] = 'Odtwarzanie poleceń studenta';
$string['shelllabheader'] = 'ShellLab';
$string['summary'] = '{$a} poleceń:';
