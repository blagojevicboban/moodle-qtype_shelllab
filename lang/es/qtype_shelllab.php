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
 * Strings for component 'qtype_shelllab', language 'es'.
 *
 * @package    qtype_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aihints'] = 'Pistas de Lab Tutor';
$string['aihints_desc'] = 'Permitir que los estudiantes pidan pistas progresivas a Lab Tutor en esta pregunta';
$string['aihints_help'] = 'Cuando está activado y la extensión opcional Lab Tutor (local_labtutor) está activa en el sitio, los estudiantes pueden pedir pistas progresivas sin ver la solución.';
$string['builder_add'] = 'Nueva comprobación';
$string['builder_addbutton'] = 'Añadir comprobación';
$string['builder_down'] = 'Bajar';
$string['builder_error_json'] = 'Este no es un JSON válido o se cambió el tipo de comprobación. La comprobación conserva su último valor válido.';
$string['builder_group_commands'] = 'Comandos';
$string['builder_group_files'] = 'Archivos';
$string['builder_group_git'] = 'Git';
$string['builder_group_github'] = 'GitHub (simulado)';
$string['builder_group_linux'] = 'Linux';
$string['builder_group_system'] = 'Sistema (JSON)';
$string['builder_intro'] = 'Las comprobaciones que el servidor evalúa en el estado final del terminal. El campo de escenario inferior se mantiene sincronizado con esta lista.';
$string['builder_json'] = 'Comprobación como JSON';
$string['builder_label'] = 'Texto mostrado al estudiante (opcional)';
$string['builder_loadpreset'] = 'Cargar plantilla';
$string['builder_preset'] = 'Empezar desde una plantilla';
$string['builder_preset_none'] = 'Elija una plantilla...';
$string['builder_remove'] = 'Eliminar';
$string['builder_try'] = 'Probar escenario';
$string['builder_try_hide'] = 'Ocultar vista previa';
$string['builder_up'] = 'Subir';
$string['builder_weight'] = 'Peso';
$string['check_command_not_used'] = 'Comando no utilizado';
$string['check_command_used'] = 'Comando utilizado';
$string['check_cwd_equals'] = 'Directorio actual';
$string['check_dir_exists'] = 'El directorio existe';
$string['check_disk_partition'] = 'Partición de disco';
$string['check_file_acl'] = 'Entrada ACL';
$string['check_file_content_equals'] = 'Contenido del archivo';
$string['check_file_content_regex'] = 'El contenido del archivo coincide';
$string['check_file_exists'] = 'El archivo existe';
$string['check_file_mode'] = 'Permisos';
$string['check_file_not_exists'] = 'El archivo no existe';
$string['check_file_owner'] = 'Propietario';
$string['check_file_yaml'] = 'El archivo YAML tiene la clave';
$string['check_gh_issue'] = 'Incidencia (issue) de GitHub';
$string['check_gh_pr'] = 'Pull request de GitHub';
$string['check_gh_run'] = 'Ejecución de GitHub Actions';
$string['check_git_branch_exists'] = 'La rama existe';
$string['check_git_clean_working_tree'] = 'Árbol de trabajo limpio';
$string['check_git_commit_count'] = 'Número de commits';
$string['check_git_file_not_tracked'] = 'Archivo no confirmado (commit)';
$string['check_git_file_tracked'] = 'Archivo confirmado (commit)';
$string['check_git_head_branch'] = 'Rama actual';
$string['check_git_merged_into'] = 'Rama fusionada';
$string['check_git_remote_synced'] = 'Rama remota sincronizada';
$string['check_git_tag_exists'] = 'La etiqueta existe';
$string['check_last_exit_code'] = 'Código de salida del último comando';
$string['check_max_commands'] = 'Como máximo este número de comandos';
$string['check_mounted'] = 'Sistema de archivos montado';
$string['check_package_state'] = 'Estado del paquete';
$string['check_quota_limits'] = 'Cuota de disco';
$string['check_service_state'] = 'Estado del servicio';
$string['check_sudo_allowed'] = 'Permiso sudo';
$string['check_symlink_target'] = 'Enlace simbólico';
$string['checkfailed'] = 'No completado';
$string['checkpassed'] = 'Completado';
$string['config'] = 'Escenario (shelllab-v1 JSON)';
$string['config_help'] = 'Los archivos iniciales, el historial Git inicial, el usuario, el directorio de trabajo y las comprobaciones (assertions) que el servidor evalúa en el estado final. El constructor de pruebas superior edita las comprobaciones.';
$string['error_assertion'] = 'La comprobación número {$a} tiene un tipo desconocido.';
$string['error_config'] = 'Este no es un escenario shelllab-v1.';
$string['error_noassertions'] = 'Añada al menos una comprobación (assertions).';
$string['error_snapshot_history'] = 'La respuesta no coincide con los comandos escritos, por lo que no se calificó.';
$string['error_snapshot_integrity'] = 'Los datos Git de la respuesta están dañados, por lo que no se calificó.';
$string['error_snapshot_invalid'] = 'No se pudo leer la respuesta.';
$string['error_snapshot_toolarge'] = 'La respuesta supera los 256 KB, por lo que no se calificó.';
$string['error_toolarge'] = 'La respuesta supera los 256 KB. Elimine archivos grandes e inténtelo de nuevo.';
$string['field_base'] = 'Rama base';
$string['field_branch'] = 'Rama';
$string['field_command'] = 'Nombre del comando';
$string['field_conclusion'] = 'Conclusión de la última ejecución (vacío: success)';
$string['field_event'] = 'Evento (push, pull_request)';
$string['field_expected'] = 'Valor esperado';
$string['field_file'] = 'Archivo en el repositorio';
$string['field_flags'] = 'Ignorar mayúsculas/minúsculas';
$string['field_head'] = 'Rama origen del pull request';
$string['field_into'] = 'En la rama (vacío: HEAD)';
$string['field_key'] = 'Clave (ruta con puntos, por ejemplo jobs.test.steps.1.run)';
$string['field_max'] = 'Máximo';
$string['field_method'] = 'Método de fusión (merge, squash, rebase)';
$string['field_min'] = 'Mínimo';
$string['field_number'] = 'Número';
$string['field_path'] = 'Ruta';
$string['field_pattern'] = 'Patrón (expresión regular)';
$string['field_remote'] = 'Remoto (vacío: origin)';
$string['field_repo'] = 'Carpeta del repositorio (vacío: el primero)';
$string['field_reviewer'] = 'Aprobado por (nombre de cuenta)';
$string['field_state'] = 'Estado (open, closed, merged)';
$string['field_tag'] = 'Etiqueta (tag)';
$string['field_title'] = 'El título contiene';
$string['field_trim'] = 'Ignorar saltos de línea finales';
$string['field_value'] = 'Valor (vacío: cualquiera)';
$string['field_workflow'] = 'El nombre del flujo de trabajo contiene';
$string['noresponse'] = 'No se escribieron comandos.';
$string['pleaseuseterminal'] = 'Por favor, resuelva la tarea en el terminal.';
$string['pluginname'] = 'ShellLab';
$string['pluginname_help'] = 'El estudiante resuelve una tarea en un terminal Linux simulado con sistema de archivos y Git. El servidor comprueba el estado final: archivos, permisos, ramas y commits.';
$string['pluginname_link'] = 'question/type/shelllab';
$string['pluginnameadding'] = 'Añadir una pregunta ShellLab';
$string['pluginnameediting'] = 'Editar una pregunta ShellLab';
$string['pluginnamesummary'] = 'Linux y Git: el estudiante trabaja en un terminal simulado y el servidor comprueba el estado final de archivos y repositorios.';
$string['privacy:metadata'] = 'El tipo de pregunta ShellLab no almacena ningún dato personal más allá del motor de preguntas.';
$string['replay_end'] = 'Final';
$string['replay_next'] = 'Comando siguiente';
$string['replay_prev'] = 'Comando anterior';
$string['replay_start'] = 'Antes del primer comando.';
$string['replay_status'] = 'Comando {$a->current} de {$a->total}: {$a->command}';
$string['replay_title'] = 'Reproducción de los comandos del estudiante';
$string['shelllabheader'] = 'ShellLab';
$string['summary'] = '{$a} comandos:';
