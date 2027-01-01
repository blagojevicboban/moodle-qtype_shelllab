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
 * Strings for component 'qtype_shelllab', language 'it'.
 *
 * @package    qtype_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aihints'] = 'Suggerimenti Lab Tutor';
$string['aihints_desc'] = 'Consenti agli studenti di chiedere suggerimenti progressivi a Lab Tutor per questa domanda';
$string['aihints_help'] = 'Quando è attivo e il plugin facoltativo Lab Tutor (local_labtutor) è abilitato sul sito, gli studenti possono chiedere suggerimenti progressivi senza vedere la soluzione.';
$string['builder_add'] = 'Nuovo controllo';
$string['builder_addbutton'] = 'Aggiungi controllo';
$string['builder_down'] = 'Giù';
$string['builder_error_json'] = 'Questo non è un JSON valido oppure il tipo di controllo è stato cambiato. Il controllo mantiene l\'ultimo valore valido.';
$string['builder_group_commands'] = 'Comandi';
$string['builder_group_files'] = 'File';
$string['builder_group_git'] = 'Git';
$string['builder_group_github'] = 'GitHub (simulato)';
$string['builder_group_linux'] = 'Linux';
$string['builder_group_system'] = 'Sistema (JSON)';
$string['builder_intro'] = 'I controlli che il server valuta sullo stato finale del terminale. Il campo scenario qui sotto rimane sincronizzato con questo elenco.';
$string['builder_json'] = 'Controllo come JSON';
$string['builder_label'] = 'Testo mostrato allo studente (facoltativo)';
$string['builder_loadpreset'] = 'Carica predefinito';
$string['builder_preset'] = 'Parti da un predefinito';
$string['builder_preset_none'] = 'Scegli un predefinito...';
$string['builder_remove'] = 'Rimuovi';
$string['builder_try'] = 'Prova scenario';
$string['builder_try_hide'] = 'Nascondi anteprima';
$string['builder_up'] = 'Su';
$string['builder_weight'] = 'Peso';
$string['check_command_not_used'] = 'Comando non usato';
$string['check_command_used'] = 'Comando usato';
$string['check_cwd_equals'] = 'Directory corrente';
$string['check_dir_exists'] = 'La directory esiste';
$string['check_disk_partition'] = 'Partizione disco';
$string['check_file_acl'] = 'Voce ACL';
$string['check_file_content_equals'] = 'Contenuto del file';
$string['check_file_content_regex'] = 'Il contenuto del file corrisponde';
$string['check_file_exists'] = 'Il file esiste';
$string['check_file_mode'] = 'Permessi';
$string['check_file_not_exists'] = 'Il file non esiste';
$string['check_file_owner'] = 'Proprietario';
$string['check_file_yaml'] = 'Il file YAML contiene la chiave';
$string['check_gh_issue'] = 'Issue GitHub';
$string['check_gh_pr'] = 'Pull request GitHub';
$string['check_gh_run'] = 'Esecuzione GitHub Actions';
$string['check_git_branch_exists'] = 'Il branch esiste';
$string['check_git_clean_working_tree'] = 'Albero di lavoro pulito';
$string['check_git_commit_count'] = 'Numero di commit';
$string['check_git_file_not_tracked'] = 'File non committato';
$string['check_git_file_tracked'] = 'File committato';
$string['check_git_head_branch'] = 'Branch corrente';
$string['check_git_merged_into'] = 'Branch unito (merge)';
$string['check_git_remote_synced'] = 'Branch remoto sincronizzato';
$string['check_git_tag_exists'] = 'Il tag esiste';
$string['check_last_exit_code'] = 'Stato di uscita dell\'ultimo comando';
$string['check_max_commands'] = 'Al massimo questo numero di comandi';
$string['check_mounted'] = 'File system montato';
$string['check_package_state'] = 'Stato del pacchetto';
$string['check_quota_limits'] = 'Quota disco';
$string['check_service_state'] = 'Stato del servizio';
$string['check_sudo_allowed'] = 'Permesso sudo';
$string['check_symlink_target'] = 'Collegamento simbolico';
$string['checkfailed'] = 'Non completato';
$string['checkpassed'] = 'Completato';
$string['config'] = 'Scenario (shelllab-v1 JSON)';
$string['config_help'] = 'I file iniziali, la cronologia Git iniziale, l\'utente, la directory di lavoro e i controlli (assertions) che il server valuta sullo stato finale. Il costruttore di test qui sopra modifica i controlli.';
$string['error_assertion'] = 'Il controllo numero {$a} ha un tipo sconosciuto.';
$string['error_config'] = 'Questo non è uno scenario shelllab-v1.';
$string['error_noassertions'] = 'Aggiungi almeno un controllo (assertions).';
$string['error_snapshot_history'] = 'La risposta non corrisponde ai comandi digitati, quindi non è stata valutata.';
$string['error_snapshot_integrity'] = 'I dati Git della risposta sono danneggiati, quindi non è stata valutata.';
$string['error_snapshot_invalid'] = 'Impossibile leggere la risposta.';
$string['error_snapshot_toolarge'] = 'La risposta supera i 256 KB, quindi non è stata valutata.';
$string['error_toolarge'] = 'La risposta supera i 256 KB. Rimuovi i file grandi e riprova.';
$string['field_base'] = 'Branch di base';
$string['field_branch'] = 'Branch';
$string['field_command'] = 'Nome del comando';
$string['field_conclusion'] = 'Conclusione dell\'ultima esecuzione (vuoto: success)';
$string['field_event'] = 'Evento (push, pull_request)';
$string['field_expected'] = 'Valore atteso';
$string['field_file'] = 'File nel repository';
$string['field_flags'] = 'Ignora maiuscole/minuscole';
$string['field_head'] = 'Branch sorgente della pull request';
$string['field_into'] = 'Nel branch (vuoto: HEAD)';
$string['field_key'] = 'Chiave (percorso con punti, es. jobs.test.steps.1.run)';
$string['field_max'] = 'Massimo';
$string['field_method'] = 'Metodo di merge (merge, squash, rebase)';
$string['field_min'] = 'Minimo';
$string['field_number'] = 'Numero';
$string['field_path'] = 'Percorso';
$string['field_pattern'] = 'Modello (espressione regolare)';
$string['field_remote'] = 'Remoto (vuoto: origin)';
$string['field_repo'] = 'Cartella del repository (vuoto: il primo)';
$string['field_reviewer'] = 'Approvato da (nome account)';
$string['field_state'] = 'Stato (open, closed, merged)';
$string['field_tag'] = 'Tag';
$string['field_title'] = 'Il titolo contiene';
$string['field_trim'] = 'Ignora i ritorni a capo finali';
$string['field_value'] = 'Valore (vuoto: qualsiasi)';
$string['field_workflow'] = 'Il nome del workflow contiene';
$string['noresponse'] = 'Nessun comando digitato.';
$string['pleaseuseterminal'] = 'Risolvi l\'esercizio nel terminale.';
$string['pluginname'] = 'ShellLab';
$string['pluginname_help'] = 'Lo studente risolve un esercizio in un terminale Linux simulato con file system e Git. Il server verifica lo stato finale: file, permessi, branch e commit.';
$string['pluginname_link'] = 'question/type/shelllab';
$string['pluginnameadding'] = 'Aggiunta di una domanda ShellLab';
$string['pluginnameediting'] = 'Modifica di una domanda ShellLab';
$string['pluginnamesummary'] = 'Linux e Git: lo studente lavora in un terminale simulato e il server verifica lo stato finale di file e repository.';
$string['privacy:metadata'] = 'Il tipo di domanda ShellLab non memorizza alcun dato personale oltre al motore delle domande.';
$string['replay_end'] = 'Fine';
$string['replay_next'] = 'Comando successivo';
$string['replay_prev'] = 'Comando precedente';
$string['replay_start'] = 'Prima del primo comando.';
$string['replay_status'] = 'Comando {$a->current} di {$a->total}: {$a->command}';
$string['replay_title'] = 'Riproduzione dei comandi dello studente';
$string['shelllabheader'] = 'ShellLab';
$string['summary'] = '{$a} comandi:';
