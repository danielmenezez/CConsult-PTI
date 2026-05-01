<?php
require_once __DIR__ . '/config.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_FILES['arquivo'])) {
    header('Location: usuario.php?upload=erro');
    exit;
}

$user = current_user();
$titulo = trim($_POST['titulo'] ?? 'Arquivo sem título');
$file = $_FILES['arquivo'];
if ($file['error'] !== UPLOAD_ERR_OK) {
    header('Location: usuario.php?upload=erro');
    exit;
}

$original = $file['name'];
$ext = pathinfo($original, PATHINFO_EXTENSION);
$safeName = uniqid('arquivo_', true) . ($ext ? '.' . preg_replace('/[^a-zA-Z0-9]/', '', $ext) : '');
$destination = UPLOAD_DIR . '/' . $safeName;

if (!move_uploaded_file($file['tmp_name'], $destination)) {
    header('Location: usuario.php?upload=erro');
    exit;
}

$items = read_json_file(UPLOADS_FILE);
$items[] = [
    'id' => count($items) + 1,
    'user_id' => $user['id'],
    'user_nome' => $user['nome'],
    'titulo' => $titulo,
    'arquivo' => $safeName,
    'arquivo_original' => $original,
    'data_envio' => date('d/m/Y H:i')
];
write_json_file(UPLOADS_FILE, $items);
header('Location: usuario.php?upload=ok');
