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
 * Language strings for qtype_shelllab, language 'sr_lt'.
 *
 * @package    qtype_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['aihints'] = 'Lab Tutor nagoveštaji';
$string['aihints_desc'] = 'Dozvoli učenicima da traže postepene nagoveštaje od Lab Tutora na ovom pitanju';
$string['aihints_help'] = 'Kada je uključeno i opcioni plugin Lab Tutor (local_labtutor) je aktivan na sajtu, učenici mogu tražiti postepene nagoveštaje bez gotovog rešenja.';
$string['builder_add'] = 'Nova provera';
$string['builder_addbutton'] = 'Dodaj proveru';
$string['builder_down'] = 'Dole';
$string['builder_error_json'] = 'Ovo nije ispravan JSON ili je promenjen tip provere. Provera zadržava poslednju ispravnu vrednost.';
$string['builder_group_commands'] = 'Komande';
$string['builder_group_files'] = 'Fajlovi';
$string['builder_group_git'] = 'Git';
$string['builder_group_github'] = 'GitHub (simuliran)';
$string['builder_group_linux'] = 'Linux';
$string['builder_group_system'] = 'Sistem (JSON)';
$string['builder_intro'] = 'Provere koje server proverava nad krajnjim stanjem terminala. Polje sa scenarijem ispod ostaje usklađeno sa ovom listom.';
$string['builder_json'] = 'Provera kao JSON';
$string['builder_label'] = 'Tekst koji vidi student (nije obavezno)';
$string['builder_loadpreset'] = 'Učitaj primer';
$string['builder_preset'] = 'Počni od primera';
$string['builder_preset_none'] = 'Izaberi primer...';
$string['builder_remove'] = 'Ukloni';
$string['builder_try'] = 'Isprobaj scenario';
$string['builder_try_hide'] = 'Sakrij pregled';
$string['builder_up'] = 'Gore';
$string['builder_weight'] = 'Težina';
$string['check_command_not_used'] = 'Komanda nije korišćena';
$string['check_command_used'] = 'Korišćena komanda';
$string['check_cwd_equals'] = 'Trenutni direktorijum';
$string['check_dir_exists'] = 'Direktorijum postoji';
$string['check_disk_partition'] = 'Particija diska';
$string['check_file_acl'] = 'ACL stavka';
$string['check_file_content_equals'] = 'Sadržaj fajla';
$string['check_file_content_regex'] = 'Sadržaj fajla odgovara';
$string['check_file_exists'] = 'Fajl postoji';
$string['check_file_mode'] = 'Dozvole';
$string['check_file_not_exists'] = 'Fajl ne postoji';
$string['check_file_owner'] = 'Vlasnik';
$string['check_file_yaml'] = 'YAML fajl ima ključ';
$string['check_gh_issue'] = 'GitHub problem (issue)';
$string['check_gh_pr'] = 'GitHub pull request';
$string['check_gh_run'] = 'GitHub Actions izvršavanje';
$string['check_git_branch_exists'] = 'Grana postoji';
$string['check_git_clean_working_tree'] = 'Čist radni direktorijum';
$string['check_git_commit_count'] = 'Broj commit-ova';
$string['check_git_file_not_tracked'] = 'Fajl nije u commit-u';
$string['check_git_file_tracked'] = 'Fajl je u commit-u';
$string['check_git_head_branch'] = 'Trenutna grana';
$string['check_git_merged_into'] = 'Grana je spojena';
$string['check_git_remote_synced'] = 'Udaljena grana je sinhronizovana';
$string['check_git_tag_exists'] = 'Tag postoji';
$string['check_last_exit_code'] = 'Izlazni kod poslednje komande';
$string['check_max_commands'] = 'Najviše ovoliko komandi';
$string['check_mounted'] = 'Montiran fajl sistem';
$string['check_package_state'] = 'Stanje paketa';
$string['check_quota_limits'] = 'Kvota diska';
$string['check_service_state'] = 'Stanje servisa';
$string['check_sudo_allowed'] = 'Sudo dozvola';
$string['check_symlink_target'] = 'Simbolička veza';
$string['checkfailed'] = 'Nije urađeno';
$string['checkpassed'] = 'Urađeno';
$string['config'] = 'Scenario (shelllab-v1 JSON)';
$string['config_help'] = 'Početni fajlovi, početna Git istorija, korisnik, radni direktorijum i provere (assertions) koje server proverava nad krajnjim stanjem. Test Builder iznad uređuje provere.';
$string['error_assertion'] = 'Provera broj {$a} ima nepoznat tip.';
$string['error_config'] = 'Ovo nije shelllab-v1 scenario.';
$string['error_noassertions'] = 'Dodaj bar jednu proveru (assertions).';
$string['error_snapshot_history'] = 'Odgovor se ne slaže sa unetim komandama, pa nije ocenjen.';
$string['error_snapshot_integrity'] = 'Git podaci odgovora su oštećeni, pa odgovor nije ocenjen.';
$string['error_snapshot_invalid'] = 'Odgovor ne može da se pročita.';
$string['error_snapshot_toolarge'] = 'Odgovor je veći od 256 KB, pa nije ocenjen.';
$string['error_toolarge'] = 'Odgovor je veći od 256 KB. Obriši velike fajlove i pokušaj ponovo.';
$string['field_base'] = 'Ciljna grana';
$string['field_branch'] = 'Grana';
$string['field_command'] = 'Ime komande';
$string['field_conclusion'] = 'Ishod poslednjeg izvršavanja (prazno: success)';
$string['field_event'] = 'Događaj (push, pull_request)';
$string['field_expected'] = 'Očekivana vrednost';
$string['field_file'] = 'Fajl u repozitorijumu';
$string['field_flags'] = 'Zanemari velika i mala slova';
$string['field_head'] = 'Grana pull request-a';
$string['field_into'] = 'U granu (prazno: HEAD)';
$string['field_key'] = 'Ključ (putanja sa tačkama, na primer jobs.test.steps.1.run)';
$string['field_max'] = 'Najviše';
$string['field_method'] = 'Način spajanja (merge, squash, rebase)';
$string['field_min'] = 'Najmanje';
$string['field_number'] = 'Broj';
$string['field_path'] = 'Putanja';
$string['field_pattern'] = 'Šablon (regularni izraz)';
$string['field_remote'] = 'Udaljeni repozitorijum (prazno: origin)';
$string['field_repo'] = 'Folder repozitorijuma (prazno: prvi)';
$string['field_reviewer'] = 'Odobrio (ime naloga)';
$string['field_state'] = 'Stanje (open, closed, merged)';
$string['field_tag'] = 'Oznaka';
$string['field_title'] = 'Naslov sadrži';
$string['field_trim'] = 'Zanemari završne nove redove';
$string['field_value'] = 'Vrednost (prazno: bilo koja)';
$string['field_workflow'] = 'Naziv radnog toka sadrži';
$string['noresponse'] = 'Nijedna komanda nije uneta.';
$string['pleaseuseterminal'] = 'Reši zadatak u terminalu.';
$string['pluginname'] = 'ShellLab';
$string['pluginname_help'] = 'Učenik rešava zadatak u simuliranom Linux terminalu sa fajl-sistemom i Git-om. Server proverava krajnje stanje: fajlove, dozvole, grane i commit-ove.';
$string['pluginname_link'] = 'question/type/shelllab';
$string['pluginnameadding'] = 'Dodavanje ShellLab pitanja';
$string['pluginnameediting'] = 'Uređivanje ShellLab pitanja';
$string['pluginnamesummary'] = 'Linux i Git: učenik radi u simuliranom terminalu, a server proverava krajnje stanje fajlova i repozitorijuma.';
$string['privacy:metadata'] = 'Tip pitanja ShellLab ne čuva lične podatke osim onih u sistemu pitanja.';
$string['replay_end'] = 'Kraj';
$string['replay_next'] = 'Sledeća komanda';
$string['replay_prev'] = 'Prethodna komanda';
$string['replay_start'] = 'Pre prve komande.';
$string['replay_status'] = 'Komanda {$a->current} od {$a->total}: {$a->command}';
$string['replay_title'] = 'Ponavljanje komandi studenta';
$string['shelllabheader'] = 'ShellLab';
$string['summary'] = 'Komande ({$a}):';
