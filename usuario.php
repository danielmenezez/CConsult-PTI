<?php
require_once __DIR__ . '/config.php';
require_login();
$user = current_user();
$uploads = array_values(array_filter(read_json_file(UPLOADS_FILE), function ($item) use ($user) {
    return $user['perfil'] === 'admin' || (int)$item['user_id'] === (int)$user['id'];
}));
$users = read_json_file(USERS_FILE);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Painel do Usuário | Loreto</title>
  <link rel="stylesheet" href="dashboard.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body>
<header class="dash-header"><div class="container dash-top"><div><p class="mini-tag"><?php echo strtoupper(htmlspecialchars($user['perfil'])); ?></p><h1>Olá, <?php echo htmlspecialchars($user['nome']); ?></h1><p class="sub">Bem-vindo ao painel da Loreto. Aqui o sistema se comunica entre homepage, cadastro, login e área restrita do usuário.</p></div><div class="dash-actions"><a href="index.php" class="btn-light">Voltar ao site</a><a href="logout.php" class="btn-danger">Sair</a></div></div></header>
<main class="container dash-main">
  <section class="grid-cards">
    <article class="card metric"><span>Perfil</span><strong><?php echo htmlspecialchars($user['perfil']); ?></strong></article>
    <article class="card metric"><span>Arquivos visíveis</span><strong><?php echo count($uploads); ?></strong></article>
    <article class="card metric"><span>Usuários cadastrados</span><strong><?php echo count($users); ?></strong></article>
  </section>

  <section class="dash-grid">
    <article class="card form-card">
      <h2>Upload de arquivos</h2>
      <p>Envie documentos para acompanhamento contábil diretamente pelo painel.</p>
      <form action="upload.php" method="POST" enctype="multipart/form-data" class="upload-form">
        <label for="titulo">Título do arquivo</label>
        <input type="text" id="titulo" name="titulo" placeholder="Ex: Contrato social" required>
        <label for="arquivo">Selecionar arquivo</label>
        <input type="file" id="arquivo" name="arquivo" required>
        <button type="submit">Enviar arquivo</button>
      </form>
      <?php if (isset($_GET['upload']) && $_GET['upload'] === 'ok'): ?><p class="flash success">Arquivo enviado com sucesso.</p><?php endif; ?>
      <?php if (isset($_GET['upload']) && $_GET['upload'] === 'erro'): ?><p class="flash error">Não foi possível enviar o arquivo.</p><?php endif; ?>
    </article>

    <article class="card list-card">
      <h2><?php echo $user['perfil'] === 'admin' ? 'Todos os arquivos enviados' : 'Meus arquivos'; ?></h2>
      <div class="table-wrap">
        <table>
          <thead><tr><th>Título</th><th>Usuário</th><th>Data</th><th>Arquivo</th></tr></thead>
          <tbody>
            <?php if (!$uploads): ?>
              <tr><td colspan="4">Nenhum arquivo enviado até o momento.</td></tr>
            <?php else: ?>
              <?php foreach (array_reverse($uploads) as $item): ?>
                <tr>
                  <td><?php echo htmlspecialchars($item['titulo']); ?></td>
                  <td><?php echo htmlspecialchars($item['user_nome']); ?></td>
                  <td><?php echo htmlspecialchars($item['data_envio']); ?></td>
                  <td><a href="uploads/<?php echo rawurlencode($item['arquivo']); ?>" target="_blank">Abrir</a></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </article>
  </section>

  <section class="dash-grid second">
    <article class="card info-card">
      <h2>Como o sistema funciona</h2>
      <ul>
        <li>O cliente cria a conta em <strong>cadastro.php</strong>.</li>
        <li>O acesso ao sistema é feito em uma <strong>página própria de login</strong>.</li>
        <li>Após autenticação, o usuário entra em <strong>usuario.php</strong>.</li>
        <li>As funcionalidades são exibidas conforme o perfil autenticado.</li>
      </ul>
    </article>

    <?php if ($user['perfil'] === 'admin'): ?>
    <article class="card info-card">
      <h2>Visão do administrador</h2>
      <ul>
        <li>Vê todos os usuários cadastrados.</li>
        <li>Visualiza todos os arquivos enviados.</li>
        <li>Consegue acompanhar o uso geral do sistema.</li>
        <li>Representa a interação do contador com a operação.</li>
      </ul>
      <div class="admin-users">
        <?php foreach ($users as $u): ?>
          <div class="user-chip"><?php echo htmlspecialchars($u['nome']); ?> <span><?php echo htmlspecialchars($u['perfil']); ?></span></div>
        <?php endforeach; ?>
      </div>
    </article>
    <?php else: ?>
    <article class="card info-card">
      <h2>Visão do cliente</h2>
      <ul>
        <li>Envia documentos pelo próprio painel.</li>
        <li>Acompanha somente os próprios arquivos.</li>
        <li>Interage com o sistema a partir do front-end de forma simples.</li>
        <li>Possui acesso restrito ao que é pertinente ao seu perfil.</li>
      </ul>
    </article>
    <?php endif; ?>
  </section>
</main>
</body>
</html>
