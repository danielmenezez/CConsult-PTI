<?php
require_once __DIR__ . '/config.php';
require_admin();

sync_processes_from_uploads();

$user      = current_user();
$processos = read_json_file(PROCESSOS_FILE);
$uploads   = read_json_file(UPLOADS_FILE);

// Doc count per (client_id, servico)
$doc_counts = [];
foreach ($uploads as $up) {
    $key = (int)$up['user_id'] . '|' . ($up['servico'] ?? 'Outros');
    $doc_counts[$key] = ($doc_counts[$key] ?? 0) + 1;
}

// Group by status
$colunas = ['aguardando' => [], 'em_andamento' => [], 'concluido' => []];
foreach ($processos as $p) {
    $s = $p['status'] ?? 'aguardando';
    if (array_key_exists($s, $colunas)) {
        $colunas[$s][] = $p;
    }
}

$col_config = [
    'aguardando'   => ['label' => 'Aguardando',    'class' => 'col-aguardando'],
    'em_andamento' => ['label' => 'Em andamento',  'class' => 'col-em_andamento'],
    'concluido'    => ['label' => 'Concluído',      'class' => 'col-concluido'],
];

$total_processos = count($processos);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Quadro de Processos | Loreto</title>
  <link rel="stylesheet" href="kanban.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body>

<header class="kb-header">
  <div class="container kb-header-inner">
    <div class="kb-title">
      <a href="usuario.php" class="btn-back">&#8592; Painel</a>
      <h1>Quadro de Processos</h1>
    </div>
    <p class="kb-sub">Gerencie e atribua os processos dos clientes</p>
  </div>
</header>

<main class="container kb-main">

  <?php if ($total_processos === 0): ?>
  <div class="kb-empty-global">
    <div class="kb-empty-icon">&#128193;</div>
    <h2>Nenhum processo encontrado</h2>
    <p>Os processos aparecem aqui automaticamente quando clientes enviam documentos pelo painel.</p>
    <a href="usuario.php" class="btn-back" style="display:inline-flex;margin-top:1rem;">&#8592; Voltar ao painel</a>
  </div>
  <?php else: ?>
  <div class="kb-board">

    <?php foreach ($colunas as $status_key => $items): ?>
    <?php $cfg = $col_config[$status_key]; ?>
    <div class="kb-col">
      <div class="kb-col-header <?php echo $cfg['class']; ?>">
        <span class="kb-col-title"><?php echo $cfg['label']; ?></span>
        <span class="kb-col-count"><?php echo count($items); ?></span>
      </div>

      <?php if (!$items): ?>
        <p class="kb-col-empty">Nenhum processo aqui.</p>
      <?php endif; ?>

      <?php foreach ($items as $proc): ?>
        <?php
        $doc_key   = (int)$proc['cliente_id'] . '|' . $proc['servico'];
        $ndocs     = $doc_counts[$doc_key] ?? 0;
        $is_mine   = (int)($proc['responsavel_id'] ?? 0) === (int)$user['id'];
        ?>
        <div class="kb-card <?php echo htmlspecialchars($status_key); ?>">
          <p class="kb-card-service"><?php echo htmlspecialchars($proc['servico']); ?></p>
          <p class="kb-card-client"><?php echo htmlspecialchars($proc['cliente_nome']); ?></p>
          <div class="kb-card-meta">
            <span><?php echo $ndocs; ?> documento<?php echo $ndocs !== 1 ? 's' : ''; ?></span>
            <span>Criado <?php echo htmlspecialchars($proc['criado_em']); ?></span>
          </div>

          <?php if (!empty($proc['responsavel_nome'])): ?>
            <div class="kb-card-assignee <?php echo $is_mine ? 'kb-mine' : ''; ?>">
              &#8594; <?php echo $is_mine ? 'Atribuído a mim' : htmlspecialchars($proc['responsavel_nome']); ?>
            </div>
          <?php endif; ?>

          <div class="kb-card-actions">
            <?php if ($status_key === 'aguardando'): ?>
              <form method="POST" action="processo_action.php">
                <input type="hidden" name="processo_id" value="<?php echo (int)$proc['id']; ?>">
                <input type="hidden" name="action" value="atribuir">
                <button type="submit" class="kbtn kbtn-primary">Atribuir a mim &amp; iniciar</button>
              </form>

            <?php elseif ($status_key === 'em_andamento'): ?>
              <form method="POST" action="processo_action.php">
                <input type="hidden" name="processo_id" value="<?php echo (int)$proc['id']; ?>">
                <input type="hidden" name="action" value="concluir">
                <button type="submit" class="kbtn kbtn-success">Marcar como concluído</button>
              </form>
              <?php if (!$is_mine): ?>
              <form method="POST" action="processo_action.php">
                <input type="hidden" name="processo_id" value="<?php echo (int)$proc['id']; ?>">
                <input type="hidden" name="action" value="atribuir">
                <button type="submit" class="kbtn kbtn-outline">Atribuir a mim</button>
              </form>
              <?php endif; ?>

            <?php elseif ($status_key === 'concluido'): ?>
              <form method="POST" action="processo_action.php">
                <input type="hidden" name="processo_id" value="<?php echo (int)$proc['id']; ?>">
                <input type="hidden" name="action" value="reabrir">
                <button type="submit" class="kbtn kbtn-outline">Reabrir</button>
              </form>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>

    </div>
    <?php endforeach; ?>

  </div>
  <?php endif; ?>

</main>

</body>
</html>
