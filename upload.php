<?php
ob_start();
require_once __DIR__ . '/config.php';
require_login();

$is_ajax = strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest';

function upload_respond(bool $ok, string $msg, bool $ajax): void {
    ob_end_clean();
    if ($ajax) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => $ok, 'msg' => $msg]);
        exit;
    }
    header('Location: usuario.php?upload=' . ($ok ? 'ok' : 'erro') . '&msg=' . rawurlencode($msg));
    exit;
}

$allowed_ext  = ['pdf','doc','docx','xls','xlsx','csv','txt','odt','ods','png','jpg','jpeg','gif'];
$allowed_mime = [
    'application/pdf',
    'application/msword',
    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    'application/vnd.ms-excel',
    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    'text/csv', 'text/plain',
    'application/vnd.oasis.opendocument.text',
    'application/vnd.oasis.opendocument.spreadsheet',
    'image/png', 'image/jpeg', 'image/gif',
];

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_FILES['arquivo'])) {
    upload_respond(false, 'Requisição inválida.', $is_ajax);
}

$user    = current_user();
$titulo  = trim($_POST['titulo'] ?? 'Arquivo sem título');
$servico = trim($_POST['servico'] ?? 'Outros');

$file = $_FILES['arquivo'];
if ($file['error'] !== UPLOAD_ERR_OK) {
    $err_map = [
        UPLOAD_ERR_INI_SIZE   => 'O arquivo excede o tamanho máximo permitido.',
        UPLOAD_ERR_FORM_SIZE  => 'O arquivo excede o tamanho máximo do formulário.',
        UPLOAD_ERR_NO_FILE    => 'Nenhum arquivo foi enviado.',
    ];
    upload_respond(false, $err_map[$file['error']] ?? 'Erro ao receber o arquivo.', $is_ajax);
}

$original = $file['name'];
$ext      = strtolower(pathinfo($original, PATHINFO_EXTENSION));

if (!in_array($ext, $allowed_ext, true)) {
    upload_respond(false, 'Tipo de arquivo não permitido. Use: ' . implode(', ', $allowed_ext) . '.', $is_ajax);
}

$detected_mime = mime_content_type($file['tmp_name']);
if (!in_array($detected_mime, $allowed_mime, true)) {
    upload_respond(false, 'Conteúdo do arquivo não reconhecido. Envie apenas documentos e imagens.', $is_ajax);
}

if ($file['size'] > 10 * 1024 * 1024) {
    upload_respond(false, 'O arquivo não pode ultrapassar 10 MB.', $is_ajax);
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

$safeName    = uniqid('arquivo_', true) . '.' . preg_replace('/[^a-z0-9]/', '', $ext);
$destination = UPLOAD_DIR . '/' . $safeName;

if (!move_uploaded_file($file['tmp_name'], $destination)) {
    upload_respond(false, 'Não foi possível salvar o arquivo. Verifique as permissões do servidor.', $is_ajax);
}

$items   = read_json_file(UPLOADS_FILE);
$ids     = array_column($items, 'id');
$next_id = $ids ? max($ids) + 1 : 1;

$items[] = [
    'id'               => $next_id,
    'user_id'          => $target_user_id,
    'user_nome'        => $target_user_nome,
    'servico'          => $servico,
    'titulo'           => $titulo,
    'arquivo'          => $safeName,
    'arquivo_original' => $original,
    'data_envio'       => date('d/m/Y H:i'),
];

if (!write_json_file(UPLOADS_FILE, $items)) {
    @unlink($destination);
    upload_respond(false, 'Erro ao registrar o documento. Tente novamente.', $is_ajax);
}

ensure_process((int)$target_user_id, $target_user_nome, $servico);

upload_respond(true, 'Documento enviado com sucesso!', $is_ajax);
