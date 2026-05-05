<?php
require_once __DIR__ . '/config.php';
require_admin();

$user        = current_user();
$action      = $_POST['action']      ?? '';
$processo_id = (int)($_POST['processo_id'] ?? 0);

$processos = read_json_file(PROCESSOS_FILE);

foreach ($processos as &$p) {
    if ((int)$p['id'] !== $processo_id) continue;

    switch ($action) {
        case 'atribuir':
            $p['responsavel_id']   = $user['id'];
            $p['responsavel_nome'] = $user['nome'];
            $p['status']           = 'em_andamento';
            $p['atualizado_em']    = date('d/m/Y H:i');
            break;
        case 'concluir':
            $p['status']        = 'concluido';
            $p['atualizado_em'] = date('d/m/Y H:i');
            break;
        case 'reabrir':
            $p['status']           = 'aguardando';
            $p['responsavel_id']   = null;
            $p['responsavel_nome'] = null;
            $p['atualizado_em']    = date('d/m/Y H:i');
            break;
    }
    break;
}
unset($p);

write_json_file(PROCESSOS_FILE, $processos);
header('Location: kanban.php');
exit;
