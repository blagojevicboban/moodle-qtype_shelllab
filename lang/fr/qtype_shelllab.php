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
 * Strings for component 'qtype_shelllab', language 'fr'.
 *
 * @package    qtype_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aihints'] = 'Indices Lab Tutor';
$string['aihints_desc'] = 'Autoriser les étudiants à demander des indices progressifs à Lab Tutor sur cette question';
$string['aihints_help'] = 'Lorsque cette option est activée et que le plugin facultatif Lab Tutor (local_labtutor) est actif sur le site, les étudiants peuvent demander des indices progressifs sans voir la solution.';
$string['builder_add'] = 'Nouvelle vérification';
$string['builder_addbutton'] = 'Ajouter une vérification';
$string['builder_down'] = 'Descendre';
$string['builder_error_json'] = 'Ce n\'est pas un JSON valide ou le type de vérification a été modifié. La vérification conserve sa dernière valeur valide.';
$string['builder_group_commands'] = 'Commandes';
$string['builder_group_files'] = 'Fichiers';
$string['builder_group_git'] = 'Git';
$string['builder_group_github'] = 'GitHub (simulé)';
$string['builder_group_linux'] = 'Linux';
$string['builder_group_system'] = 'Système (JSON)';
$string['builder_intro'] = 'Les vérifications que le serveur évalue sur l\'état final du terminal. Le champ de scénario ci-dessous reste synchronisé avec cette liste.';
$string['builder_json'] = 'Vérification en JSON';
$string['builder_label'] = 'Texte affiché à l\'étudiant (facultatif)';
$string['builder_loadpreset'] = 'Charger le préréglage';
$string['builder_preset'] = 'Partir d\'un préréglage';
$string['builder_preset_none'] = 'Choisir un préréglage...';
$string['builder_remove'] = 'Supprimer';
$string['builder_try'] = 'Essayer le scénario';
$string['builder_try_hide'] = 'Masquer l\'aperçu';
$string['builder_up'] = 'Monter';
$string['builder_weight'] = 'Coefficient';
$string['check_command_not_used'] = 'Commande non utilisée';
$string['check_command_used'] = 'Commande utilisée';
$string['check_cwd_equals'] = 'Répertoire courant';
$string['check_dir_exists'] = 'Le répertoire existe';
$string['check_disk_partition'] = 'Partition de disque';
$string['check_file_acl'] = 'Entrée ACL';
$string['check_file_content_equals'] = 'Contenu du fichier';
$string['check_file_content_regex'] = 'Le contenu du fichier correspond';
$string['check_file_exists'] = 'Le fichier existe';
$string['check_file_mode'] = 'Permissions';
$string['check_file_not_exists'] = 'Le fichier n\'existe pas';
$string['check_file_owner'] = 'Propriétaire';
$string['check_file_yaml'] = 'Le fichier YAML contient la clé';
$string['check_gh_issue'] = 'Ticket (issue) GitHub';
$string['check_gh_pr'] = 'Pull request GitHub';
$string['check_gh_run'] = 'Exécution GitHub Actions';
$string['check_git_branch_exists'] = 'La branche existe';
$string['check_git_clean_working_tree'] = 'Arbre de travail propre';
$string['check_git_commit_count'] = 'Nombre de commits';
$string['check_git_file_not_tracked'] = 'Fichier non commité';
$string['check_git_file_tracked'] = 'Fichier commité';
$string['check_git_head_branch'] = 'Branche courante';
$string['check_git_merged_into'] = 'Branche fusionnée';
$string['check_git_remote_synced'] = 'Branche distante synchronisée';
$string['check_git_tag_exists'] = 'L\'étiquette (tag) existe';
$string['check_last_exit_code'] = 'Code de retour de la dernière commande';
$string['check_max_commands'] = 'Au plus ce nombre de commandes';
$string['check_mounted'] = 'Système de fichiers monté';
$string['check_package_state'] = 'État du paquet';
$string['check_quota_limits'] = 'Quota disque';
$string['check_service_state'] = 'État du service';
$string['check_sudo_allowed'] = 'Autorisation sudo';
$string['check_symlink_target'] = 'Lien symbolique';
$string['checkfailed'] = 'Non effectué';
$string['checkpassed'] = 'Effectué';
$string['config'] = 'Scénario (shelllab-v1 JSON)';
$string['config_help'] = 'Les fichiers initiaux, l\'historique Git initial, l\'utilisateur, le répertoire de travail et les vérifications (assertions) que le serveur évalue sur l\'état final. Le constructeur de tests ci-dessus édite les vérifications.';
$string['error_assertion'] = 'La vérification numéro {$a} a un type inconnu.';
$string['error_config'] = 'Ce n\'est pas un scénario shelllab-v1.';
$string['error_noassertions'] = 'Ajoutez au moins une vérification (assertions).';
$string['error_snapshot_history'] = 'La réponse ne correspond pas aux commandes saisies ; elle n\'a donc pas été notée.';
$string['error_snapshot_integrity'] = 'Les données Git de la réponse sont endommagées ; elle n\'a donc pas été notée.';
$string['error_snapshot_invalid'] = 'La réponse n\'a pas pu être lue.';
$string['error_snapshot_toolarge'] = 'La réponse dépasse 256 Ko ; elle n\'a donc pas été notée.';
$string['error_toolarge'] = 'La réponse dépasse 256 Ko. Supprimez les gros fichiers et réessayez.';
$string['field_base'] = 'Branche de base';
$string['field_branch'] = 'Branche';
$string['field_command'] = 'Nom de la commande';
$string['field_conclusion'] = 'Conclusion de la dernière exécution (vide : success)';
$string['field_event'] = 'Événement (push, pull_request)';
$string['field_expected'] = 'Valeur attendue';
$string['field_file'] = 'Fichier dans le dépôt';
$string['field_flags'] = 'Ignorer la casse';
$string['field_head'] = 'Branche source de la pull request';
$string['field_into'] = 'Dans la branche (vide : HEAD)';
$string['field_key'] = 'Clé (chemin pointé, par ex. jobs.test.steps.1.run)';
$string['field_max'] = 'Maximum';
$string['field_method'] = 'Méthode de fusion (merge, squash, rebase)';
$string['field_min'] = 'Minimum';
$string['field_number'] = 'Numéro';
$string['field_path'] = 'Chemin';
$string['field_pattern'] = 'Motif (expression régulière)';
$string['field_remote'] = 'Distant (vide : origin)';
$string['field_repo'] = 'Dossier du dépôt (vide : le premier)';
$string['field_reviewer'] = 'Approuvé par (nom du compte)';
$string['field_state'] = 'État (open, closed, merged)';
$string['field_tag'] = 'Tag';
$string['field_title'] = 'Le titre contient';
$string['field_trim'] = 'Ignorer les sauts de ligne finaux';
$string['field_value'] = 'Valeur (vide : quelconque)';
$string['field_workflow'] = 'Le nom du workflow contient';
$string['noresponse'] = 'Aucune commande saisie.';
$string['pleaseuseterminal'] = 'Veuillez résoudre la tâche dans le terminal.';
$string['pluginname'] = 'ShellLab';
$string['pluginname_help'] = 'L\'étudiant résout une tâche dans un terminal Linux simulé avec système de fichiers et Git. Le serveur vérifie l\'état final : fichiers, permissions, branches et commits.';
$string['pluginname_link'] = 'question/type/shelllab';
$string['pluginnameadding'] = 'Ajout d\'une question ShellLab';
$string['pluginnameediting'] = 'Modification d\'une question ShellLab';
$string['pluginnamesummary'] = 'Linux et Git : l\'étudiant travaille dans un terminal simulé et le serveur vérifie l\'état final des fichiers et des dépôts.';
$string['privacy:metadata'] = 'Le type de question ShellLab ne stocke aucune donnée personnelle au-delà du moteur de questions.';
$string['replay_end'] = 'Fin';
$string['replay_next'] = 'Commande suivante';
$string['replay_prev'] = 'Commande précédente';
$string['replay_start'] = 'Avant la première commande.';
$string['replay_status'] = 'Commande {$a->current} sur {$a->total} : {$a->command}';
$string['replay_title'] = 'Relecture des commandes de l\'étudiant';
$string['shelllabheader'] = 'ShellLab';
$string['summary'] = '{$a} commandes :';
