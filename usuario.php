<?php
require_once __DIR__ . '/config.php';
require_login();

$user        = current_user();
$users       = read_json_file(USERS_FILE);
$services    = read_json_file(SERVICES_FILE);
$clients     = array_values(array_filter($users, fn($u) => $u['perfil'] === 'cliente'));
$all_uploads = read_json_file(UPLOADS_FILE);

$upload_flash = null;
if (isset($_GET['upload'])) {
    if ($_GET['upload'] === 'ok') {
        $upload_flash = ['type' => 'success', 'msg' => strip_tags($_GET['msg'] ?? 'Documento enviado com sucesso!')];
    } elseif ($_GET['upload'] === 'erro') {
        $upload_flash = ['type' => 'error', 'msg' => strip_tags($_GET['msg'] ?? 'Erro ao enviar o arquivo.')];
    }
}

if ($user['perfil'] === 'admin') {
    $processos = read_json_file(PROCESSOS_FILE);

    $process_map = [];
    foreach ($processos as $p) {
        $process_map[(int)$p['cliente_id'] . '|' . $p['servico']] = $p;
    }

    $uploads_by_client = [];
    foreach ($all_uploads as $up) {
        $uploads_by_client[(int)$up['user_id']][$up['servico'] ?? 'Outros'][] = $up;
    }

    $open_count     = count(array_filter($processos, fn($p) => $p['status'] !== 'concluido'));
    $aguardando_n   = count(array_filter($processos, fn($p) => $p['status'] === 'aguardando'));
    $em_andamento_n = count(array_filter($processos, fn($p) => $p['status'] === 'em_andamento'));
    $concluido_n    = count(array_filter($processos, fn($p) => $p['status'] === 'concluido'));
} else {
    $my_uploads = array_values(array_filter($all_uploads, fn($u) => (int)$u['user_id'] === (int)$user['id']));
    $grouped    = [];
    foreach (array_reverse($my_uploads) as $item) {
        $grouped[$item['servico'] ?? 'Outros'][] = $item;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Painel | Loreto</title>
  <link rel="stylesheet" href="dashboard.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body>

<header class="dash-header">
  <div class="container dash-top">
    <div>
      <p class="mini-tag"><?php echo strtoupper(htmlspecialchars($user['perfil'])); ?></p>
      <h1>Olá, <?php echo htmlspecialchars($user['nome']); ?></h1>
      <p class="sub"><?php echo $user['perfil'] === 'admin'
        ? 'Gerencie os clientes, distribua documentos e acompanhe os processos pelo quadro Kanban.'
        : 'Envie documentos e acompanhe o andamento dos seus processos contábeis.'; ?></p>
    </div>
    <div class="dash-actions">
      <a href="index.php" class="btn-light">Voltar ao site</a>
      <a href="logout.php" class="btn-danger">Sair</a>
    </div>
  </div>
</header>

<main class="container dash-main">

  <!-- ── MÉTRICAS ────────────────────────────────────────────── -->
  <?php if ($user['perfil'] === 'admin'): ?>
  <section class="grid-cards">
    <article class="card metric"><span>Clientes</span><strong><?php echo count($clients); ?></strong></article>
    <article class="card metric"><span>Processos em aberto</span><strong><?php echo $open_count; ?></strong></article>
    <article class="card metric"><span>Documentos totais</span><strong><?php echo count($all_uploads); ?></strong></article>
  </section>
  <?php else: ?>
  <section class="grid-cards">
    <article class="card metric"><span>Perfil</span><strong><?php echo htmlspecialchars($user['perfil']); ?></strong></article>
    <article class="card metric"><span>Meus documentos</span><strong><?php echo count($my_uploads); ?></strong></article>
    <article class="card metric"><span>Serviços ativos</span><strong><?php echo count($grouped); ?></strong></article>
  </section>
  <?php endif; ?>

  <!-- ── LINHA PRINCIPAL ────────────────────────────────────── -->
  <section class="dash-grid">

    <!-- Formulário de upload (admin e cliente) -->
    <article class="card form-card">
      <h2>Enviar documento</h2>
      <p>Envie documentos para acompanhamento contábil diretamente pelo painel.</p>
      <form action="upload.php" method="POST" enctype="multipart/form-data" class="upload-form">
        <label for="titulo">Título do arquivo</label>
        <input type="text" id="titulo" name="titulo" placeholder="Ex: Contrato social" required>

        <label for="servico">Serviço</label>
        <select id="servico" name="servico" required>
          <?php foreach ($services as $s): ?>
            <option value="<?php echo htmlspecialchars($s['nome']); ?>">
              <?php echo htmlspecialchars($s['nome']); ?>
            </option>
          <?php endforeach; ?>
        </select>

        <?php if ($user['perfil'] === 'admin' && $clients): ?>
        <label for="destinatario">Destinatário</label>
        <select id="destinatario" name="destinatario_id">
          <option value="">— Arquivo do administrador —</option>
          <?php foreach ($clients as $c): ?>
            <option value="<?php echo (int)$c['id']; ?>"><?php echo htmlspecialchars($c['nome']); ?></option>
          <?php endforeach; ?>
        </select>
        <?php endif; ?>

        <label for="arquivo">Selecionar arquivo</label>
        <input type="file" id="arquivo" name="arquivo"
               accept=".pdf,.doc,.docx,.xls,.xlsx,.csv,.txt,.odt,.ods,.png,.jpg,.jpeg,.gif"
               required>
        <p class="upload-hint">PDF, Word, Excel, CSV, imagem &mdash; máx. 10&nbsp;MB</p>
        <button type="submit">Enviar arquivo</button>
      </form>
      <?php if ($upload_flash): ?>
      <div class="flash <?php echo $upload_flash['type'] === 'success' ? 'success' : 'error'; ?>">
        <?php echo htmlspecialchars($upload_flash['msg']); ?>
      </div>
      <?php endif; ?>
      <div id="upload-feedback" style="display:none"></div>
    </article>

    <!-- Admin: card de acesso ao Kanban | Cliente: documentos agrupados -->
    <?php if ($user['perfil'] === 'admin'): ?>
    <article class="card kanban-access-card">
      <div class="kanban-access-icon">&#9776;</div>
      <h2>Quadro de Processos</h2>
      <p>Visualize, atribua e gerencie o andamento dos processos de cada cliente no quadro Kanban.</p>
      <a href="kanban.php" class="btn-kanban">Abrir Quadro Kanban &rarr;</a>
      <div class="kanban-mini-stats">
        <div class="kmi-stat kmi-aguardando">
          <strong><?php echo $aguardando_n; ?></strong>
          <span>Aguardando</span>
        </div>
        <div class="kmi-stat kmi-em_andamento">
          <strong><?php echo $em_andamento_n; ?></strong>
          <span>Em andamento</span>
        </div>
        <div class="kmi-stat kmi-concluido">
          <strong><?php echo $concluido_n; ?></strong>
          <span>Concluídos</span>
        </div>
      </div>
    </article>

    <?php else: ?>
    <article class="card list-card">
      <h2>Meus documentos</h2>
      <?php if (!$grouped): ?>
        <p class="empty-msg">Nenhum documento enviado até o momento.</p>
      <?php else: ?>
        <?php foreach ($grouped as $servico => $docs): ?>
        <details class="service-group" open>
          <summary class="service-header">
            <span><?php echo htmlspecialchars($servico); ?></span>
            <span class="badge"><?php echo count($docs); ?></span>
          </summary>
          <div class="table-wrap">
            <table>
              <thead><tr><th>Título</th><th>Data</th><th></th></tr></thead>
              <tbody>
                <?php foreach ($docs as $item): ?>
                <tr>
                  <td><?php echo htmlspecialchars($item['titulo']); ?></td>
                  <td><?php echo htmlspecialchars($item['data_envio']); ?></td>
                  <td><a href="uploads/<?php echo rawurlencode($item['arquivo']); ?>" target="_blank">Abrir</a></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </details>
        <?php endforeach; ?>
      <?php endif; ?>
    </article>
    <?php endif; ?>

  </section>

  <!-- ── CARDS DOS CLIENTES (admin only) ───────────────────── -->
  <?php if ($user['perfil'] === 'admin'): ?>
  <section class="clients-section">
    <h2 class="section-title">Processos dos Clientes</h2>
    <div class="clients-grid">
      <?php foreach ($clients as $client): ?>
        <?php
        $uid              = (int)$client['id'];
        $client_services  = $uploads_by_client[$uid] ?? [];
        $total_cli_docs   = array_sum(array_map('count', $client_services));
        $initial          = mb_strtoupper(mb_substr($client['nome'], 0, 1));
        ?>
        <article class="card client-card">
          <div class="client-card-header">
            <div class="client-avatar"><?php echo htmlspecialchars($initial); ?></div>
            <div class="client-info">
              <h3><?php echo htmlspecialchars($client['nome']); ?></h3>
              <p class="client-meta">
                <?php echo count($client_services); ?> processo(s)
                &middot; <?php echo $total_cli_docs; ?> documento(s)
                <?php if (!empty($client['cidade'])): ?>
                  &middot; <?php echo htmlspecialchars($client['cidade']); ?>
                <?php endif; ?>
              </p>
            </div>
          </div>

          <?php if (!$client_services): ?>
            <p class="empty-msg">Nenhum documento enviado por este cliente.</p>
          <?php else: ?>
            <div class="process-list">
              <?php foreach ($client_services as $servico => $docs): ?>
                <?php
                $proc   = $process_map[$uid . '|' . $servico] ?? null;
                $status = $proc['status'] ?? 'aguardando';
                ?>
                <details class="process-item">
                  <summary class="process-item-header">
                    <span class="process-name"><?php echo htmlspecialchars($servico); ?></span>
                    <div class="process-badges">
                      <span class="status-badge status-<?php echo $status; ?>"><?php echo status_label($status); ?></span>
                      <span class="doc-count"><?php echo count($docs); ?> doc<?php echo count($docs) !== 1 ? 's' : ''; ?></span>
                    </div>
                  </summary>
                  <div class="process-docs">
                    <?php if ($proc && $proc['responsavel_nome']): ?>
                      <p class="proc-assignee">&#8594; Responsável: <strong><?php echo htmlspecialchars($proc['responsavel_nome']); ?></strong></p>
                    <?php endif; ?>
                    <table>
                      <thead><tr><th>Título</th><th>Data</th><th></th></tr></thead>
                      <tbody>
                        <?php foreach (array_reverse($docs) as $doc): ?>
                        <tr>
                          <td><?php echo htmlspecialchars($doc['titulo']); ?></td>
                          <td><?php echo htmlspecialchars($doc['data_envio']); ?></td>
                          <td><a href="uploads/<?php echo rawurlencode($doc['arquivo']); ?>" target="_blank">Abrir</a></td>
                        </tr>
                        <?php endforeach; ?>
                      </tbody>
                    </table>
                  </div>
                </details>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </article>
      <?php endforeach; ?>
    </div>
  </section>
  <?php endif; ?>

</main>
<script>
(function () {
  var form = document.querySelector('.upload-form');
  if (!form) return;

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var btn = form.querySelector('button[type=submit]');
    var label = btn.textContent;
    btn.disabled = true;
    btn.textContent = 'Enviando…';

    fetch('upload.php', {
      method: 'POST',
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
      body: new FormData(form)
    })
    .then(function (res) { return res.json(); })
    .then(function (data) {
      if (data.ok) {
        showToast(data.msg || 'Documento enviado com sucesso!', 'success');
        form.reset();
        setTimeout(function () { location.reload(); }, 2000);
      } else {
        showToast(data.msg || 'Erro ao enviar o arquivo.', 'error');
      }
    })
    .catch(function () {
      showToast('Erro ao enviar o arquivo.', 'error');
    })
    .finally(function () {
      btn.disabled = false;
      btn.textContent = label;
    });
  });

  function showToast(msg, type) {
    document.querySelectorAll('.toast').forEach(function (t) { t.remove(); });
    var t = document.createElement('div');
    t.className = 'toast toast-' + type;
    t.innerHTML =
      '<div class="toast-icon">' + (type === 'success' ? '&#10003;' : '&#10005;') + '</div>' +
      '<div class="toast-body">' +
        '<strong class="toast-title">' + (type === 'success' ? 'Enviado!' : 'Atenção') + '</strong>' +
        '<span class="toast-msg">' + msg + '</span>' +
      '</div>';
    document.body.appendChild(t);
    requestAnimationFrame(function () {
      requestAnimationFrame(function () { t.classList.add('toast-show'); });
    });
    setTimeout(function () {
      t.classList.remove('toast-show');
      setTimeout(function () { t.remove(); }, 350);
    }, 3500);
  }
})();
</script>
</body>
</html>
