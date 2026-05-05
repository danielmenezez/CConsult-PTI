<?php
require_once __DIR__ . '/config.php';
require_login();

$is_ajax = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest';

function upload_respond(bool $ok, string $msg, bool $ajax): void {
    if ($ajax) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $ok, 'msg' => $msg]);
        exit;
    }
    header('Location: usuario.php?upload=' . ($ok ? 'ok' : 'erro'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_FILES['arquivo'])) {
    upload_respond(false, 'Requisição inválida.', $is_ajax);
}

$user   = current_user();
$titulo = trim($_POST['titulo'] ?? 'Arquivo sem título');
$servico = trim($_POST['servico'] ?? 'Outros');

$file = $_FILES['arquivo'];
if ($file['error'] !== UPLOAD_ERR_OK) {
    upload_respond(false, 'Erro ao receber o arquivo.', $is_ajax);
}

$target_user_id   = $user['id'];
$target_user_nome = $user['nome'];

if ($user['perfil'] === 'admin' && !empty($_POST['destinatario_id'])) {
    $dest_id = (int)$_POST['destinatario_id'];
    foreach (read_json_file(USERS_FILE) as $u) {
        if ((int)$u['id'] === $dest_id) {
            $target_user_id   = $u['id'];
            $target_user_nome = $u['nome'];
            break;
        }
    }
}

$original    = $file['name'];
$ext         = pathinfo($original, PATHINFO_EXTENSION);
$safeName    = uniqid('arquivo_', true) . ($ext ? '.' . preg_replace('/[^a-zA-Z0-9]/', '', $ext) : '');
$destination = UPLOAD_DIR . '/' . $safeName;

if (!move_uploaded_file($file['tmp_name'], $destination)) {
    upload_respond(false, 'Não foi possível salvar o arquivo.', $is_ajax);
}

$items    = read_json_file(UPLOADS_FILE);
$items[]  = [
    'id'               => count($items) + 1,
    'user_id'          => $target_user_id,
    'user_nome'        => $target_user_nome,
    'servico'          => $servico,
    'titulo'           => $titulo,
    'arquivo'          => $safeName,
    'arquivo_original' => $original,
    'data_envio'       => date('d/m/Y H:i'),
];
write_json_file(UPLOADS_FILE, $items);

upload_respond(true, 'Documento enviado com sucesso!', $is_ajax);
