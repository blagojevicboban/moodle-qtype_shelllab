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
 * Strings for component 'qtype_shelllab', language 'pt'.
 *
 * @package    qtype_shelllab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['aihints'] = 'Dicas do Lab Tutor';
$string['aihints_desc'] = 'Permitir que os estudantes peçam dicas progressivas ao Lab Tutor nesta questão';
$string['aihints_help'] = 'Quando ativado e o plugin opcional Lab Tutor (local_labtutor) estiver ativo no site, os estudantes podem pedir dicas progressivas sem ver a solução.';
$string['builder_add'] = 'Nova verificação';
$string['builder_addbutton'] = 'Adicionar verificação';
$string['builder_down'] = 'Descer';
$string['builder_error_json'] = 'Este não é um JSON válido ou o tipo da verificação foi alterado. A verificação mantém seu último valor válido.';
$string['builder_group_commands'] = 'Comandos';
$string['builder_group_files'] = 'Arquivos';
$string['builder_group_git'] = 'Git';
$string['builder_group_github'] = 'GitHub (simulado)';
$string['builder_group_linux'] = 'Linux';
$string['builder_group_system'] = 'Sistema (JSON)';
$string['builder_intro'] = 'As verificações que o servidor avalia no estado final do terminal. O campo de cenário abaixo permanece sincronizado com esta lista.';
$string['builder_json'] = 'Verificação em JSON';
$string['builder_label'] = 'Texto exibido ao estudante (opcional)';
$string['builder_loadpreset'] = 'Carregar modelo';
$string['builder_preset'] = 'Começar de um modelo';
$string['builder_preset_none'] = 'Escolha um modelo...';
$string['builder_remove'] = 'Remover';
$string['builder_try'] = 'Testar cenário';
$string['builder_try_hide'] = 'Ocultar pré-visualização';
$string['builder_up'] = 'Subir';
$string['builder_weight'] = 'Peso';
$string['check_command_not_used'] = 'Comando não utilizado';
$string['check_command_used'] = 'Comando utilizado';
$string['check_cwd_equals'] = 'Diretório atual';
$string['check_dir_exists'] = 'Diretório existe';
$string['check_disk_partition'] = 'Partição de disco';
$string['check_file_acl'] = 'Entrada ACL';
$string['check_file_content_equals'] = 'Conteúdo do arquivo';
$string['check_file_content_regex'] = 'Conteúdo do arquivo corresponde';
$string['check_file_exists'] = 'Arquivo existe';
$string['check_file_mode'] = 'Permissões';
$string['check_file_not_exists'] = 'Arquivo não existe';
$string['check_file_owner'] = 'Proprietário';
$string['check_file_yaml'] = 'Arquivo YAML contém a chave';
$string['check_gh_issue'] = 'Issue do GitHub';
$string['check_gh_pr'] = 'Pull request do GitHub';
$string['check_gh_run'] = 'Execução do GitHub Actions';
$string['check_git_branch_exists'] = 'Branch existe';
$string['check_git_clean_working_tree'] = 'Árvore de trabalho limpa';
$string['check_git_commit_count'] = 'Número de commits';
$string['check_git_file_not_tracked'] = 'Arquivo não commitado';
$string['check_git_file_tracked'] = 'Arquivo commitado';
$string['check_git_head_branch'] = 'Branch atual';
$string['check_git_merged_into'] = 'Branch mesclada';
$string['check_git_remote_synced'] = 'Branch remota sincronizada';
$string['check_git_tag_exists'] = 'Tag existe';
$string['check_last_exit_code'] = 'Código de saída do último comando';
$string['check_max_commands'] = 'No máximo esta quantidade de comandos';
$string['check_mounted'] = 'Sistema de arquivos montado';
$string['check_package_state'] = 'Estado do pacote';
$string['check_quota_limits'] = 'Cota de disco';
$string['check_service_state'] = 'Estado do serviço';
$string['check_sudo_allowed'] = 'Permissão sudo';
$string['check_symlink_target'] = 'Link simbólico';
$string['checkfailed'] = 'Não concluído';
$string['checkpassed'] = 'Concluído';
$string['config'] = 'Cenário (shelllab-v1 JSON)';
$string['config_help'] = 'Os arquivos iniciais, o histórico Git inicial, o usuário, o diretório de trabalho e as verificações (assertions) que o servidor avalia no estado final. O construtor de testes acima edita as verificações.';
$string['error_assertion'] = 'A verificação número {$a} tem um tipo desconhecido.';
$string['error_config'] = 'Este não é um cenário shelllab-v1.';
$string['error_noassertions'] = 'Adicione pelo menos uma verificação (assertions).';
$string['error_snapshot_history'] = 'A resposta não corresponde aos comandos digitados e por isso não foi avaliada.';
$string['error_snapshot_integrity'] = 'Os dados Git da resposta estão danificados e por isso ela não foi avaliada.';
$string['error_snapshot_invalid'] = 'Não foi possível ler a resposta.';
$string['error_snapshot_toolarge'] = 'A resposta é maior que 256 KB e por isso não foi avaliada.';
$string['error_toolarge'] = 'A resposta é maior que 256 KB. Remova arquivos grandes e tente novamente.';
$string['field_base'] = 'Branch base';
$string['field_branch'] = 'Branch';
$string['field_command'] = 'Nome do comando';
$string['field_conclusion'] = 'Conclusão da última execução (vazio: success)';
$string['field_event'] = 'Evento (push, pull_request)';
$string['field_expected'] = 'Valor esperado';
$string['field_file'] = 'Arquivo no repositório';
$string['field_flags'] = 'Ignorar maiúsculas/minúsculas';
$string['field_head'] = 'Branch de origem do pull request';
$string['field_into'] = 'Na branch (vazio: HEAD)';
$string['field_key'] = 'Chave (caminho com pontos, por exemplo jobs.test.steps.1.run)';
$string['field_max'] = 'Máximo';
$string['field_method'] = 'Método de merge (merge, squash, rebase)';
$string['field_min'] = 'Mínimo';
$string['field_number'] = 'Número';
$string['field_path'] = 'Caminho';
$string['field_pattern'] = 'Padrão (expressão regular)';
$string['field_remote'] = 'Remoto (vazio: origin)';
$string['field_repo'] = 'Pasta do repositório (vazio: o primeiro)';
$string['field_reviewer'] = 'Aprovado por (nome da conta)';
$string['field_state'] = 'Estado (open, closed, merged)';
$string['field_tag'] = 'Tag';
$string['field_title'] = 'Título contém';
$string['field_trim'] = 'Ignorar quebras de linha finais';
$string['field_value'] = 'Valor (vazio: qualquer)';
$string['field_workflow'] = 'Nome do workflow contém';
$string['noresponse'] = 'Nenhum comando digitado.';
$string['pleaseuseterminal'] = 'Por favor, resolva a tarefa no terminal.';
$string['pluginname'] = 'ShellLab';
$string['pluginname_help'] = 'O estudante resolve uma tarefa em um terminal Linux simulado com sistema de arquivos e Git. O servidor verifica o estado final: arquivos, permissões, branches e commits.';
$string['pluginname_link'] = 'question/type/shelllab';
$string['pluginnameadding'] = 'Adicionando uma questão ShellLab';
$string['pluginnameediting'] = 'Editando uma questão ShellLab';
$string['pluginnamesummary'] = 'Linux e Git: o estudante trabalha em um terminal simulado e o servidor verifica o estado final de arquivos e repositórios.';
$string['privacy:metadata'] = 'O tipo de questão ShellLab não armazena nenhum dado pessoal além do mecanismo de questões.';
$string['replay_end'] = 'Fim';
$string['replay_next'] = 'Próximo comando';
$string['replay_prev'] = 'Comando anterior';
$string['replay_start'] = 'Antes do primeiro comando.';
$string['replay_status'] = 'Comando {$a->current} de {$a->total}: {$a->command}';
$string['replay_title'] = 'Reprodução dos comandos do estudante';
$string['shelllabheader'] = 'ShellLab';
$string['summary'] = '{$a} comandos:';
