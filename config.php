<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('APP_ROOT', __DIR__);
define('DATA_DIR', APP_ROOT . '/data');
define('UPLOAD_DIR', APP_ROOT . '/uploads');
define('USERS_FILE', DATA_DIR . '/users.json');
define('UPLOADS_FILE', DATA_DIR . '/uploads.json');
define('SERVICES_FILE', DATA_DIR . '/services.json');
define('PROCESSOS_FILE', DATA_DIR . '/processos.json');

if (!is_dir(DATA_DIR)) {
    mkdir(DATA_DIR, 0777, true);
}
if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0777, true);
}
if (!file_exists(USERS_FILE)) {
    $defaultUsers = [
        [
            'id' => 1,
            'nome' => 'Administrador Loreto',
            'email' => 'admin@loreto.com',
            'senha' => password_hash('admin123', PASSWORD_DEFAULT),
            'telefone' => '',
            'cpf_cnpj' => '',
            'cidade' => 'Campinas',
            'uf' => 'SP',
            'cep' => '',
            'logradouro' => '',
            'numero' => '',
            'bairro' => '',
            'perfil' => 'admin',
            'data_cadastro' => date('Y-m-d')
        ]
    ];
    file_put_contents(USERS_FILE, json_encode($defaultUsers, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}
if (!file_exists(UPLOADS_FILE)) {
    file_put_contents(UPLOADS_FILE, json_encode([], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}
if (!file_exists(SERVICES_FILE)) {
    $defaultServices = [
        ['id' => 1, 'nome' => 'Imposto de Renda'],
        ['id' => 2, 'nome' => 'Folha de Pagamento'],
        ['id' => 3, 'nome' => 'Escrituração Contábil'],
        ['id' => 4, 'nome' => 'Obrigações Acessórias'],
        ['id' => 5, 'nome' => 'Departamento Pessoal'],
        ['id' => 6, 'nome' => 'Outros'],
    ];
    file_put_contents(SERVICES_FILE, json_encode($defaultServices, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}
if (!file_exists(PROCESSOS_FILE)) {
    file_put_contents(PROCESSOS_FILE, json_encode([], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function read_json_file(string $path): array {
    $content = @file_get_contents($path);
    if ($content === false || $content === '') {
        return [];
    }
    $data = json_decode($content, true);
    return is_array($data) ? $data : [];
}

function write_json_file(string $path, array $data): bool {
    return file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) !== false;
}

function find_user_by_email(string $email): ?array {
    $users = read_json_file(USERS_FILE);
    foreach ($users as $user) {
        if (mb_strtolower($user['email']) === mb_strtolower($email)) {
            return $user;
        }
    }
    return null;
}

function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

function require_login(): void {
    if (!current_user()) {
        header('Location: login.php');
        exit;
    }
}

function require_admin(): void {
    require_login();
    if (current_user()['perfil'] !== 'admin') {
        header('Location: usuario.php');
        exit;
    }
}

function ensure_process(int $client_id, string $client_nome, string $servico): void {
    $processos = read_json_file(PROCESSOS_FILE);
    foreach ($processos as $p) {
        if ((int)$p['cliente_id'] === $client_id && $p['servico'] === $servico) {
            return;
        }
    }
    $ids     = array_column($processos, 'id');
    $next_id = $ids ? max($ids) + 1 : 1;
    $processos[] = [
        'id'               => $next_id,
        'cliente_id'       => $client_id,
        'cliente_nome'     => $client_nome,
        'servico'          => $servico,
        'status'           => 'aguardando',
        'responsavel_id'   => null,
        'responsavel_nome' => null,
        'criado_em'        => date('d/m/Y H:i'),
        'atualizado_em'    => date('d/m/Y H:i'),
    ];
    write_json_file(PROCESSOS_FILE, $processos);
}

function sync_processes_from_uploads(): void {
    foreach (read_json_file(UPLOADS_FILE) as $up) {
        ensure_process(
            (int)$up['user_id'],
            $up['user_nome'],
            $up['servico'] ?? 'Outros'
        );
    }
}

function status_label(string $status): string {
    if ($status === 'aguardando')   return 'Aguardando';
    if ($status === 'em_andamento') return 'Em andamento';
    if ($status === 'concluido')    return 'Concluído';
    return ucfirst($status);
}
