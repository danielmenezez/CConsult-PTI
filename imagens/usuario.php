<?php
require_once __DIR__ . '/config.php';
require_login();

$user = current_user();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Painel</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container" style="padding:40px 0">

<h2>Olá, <?php echo $user['nome']; ?></h2>
<p>Perfil: <?php echo $user['perfil']; ?></p>

<hr style="margin:20px 0">

<?php if ($user['perfil'] === 'cliente'): ?>

    <h3>Área do Cliente</h3>

    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="servicos.php" class="btn-solid">Solicitar serviço</a>
        <a href="meus_processos.php" class="btn-outline">Meus processos</a>
    </div>

<?php else: ?>

    <h3>Área do Contador</h3>

    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="contador.php" class="btn-solid">Ver processos</a>
    </div>

<?php endif; ?>

<hr style="margin:20px 0">

<a href="logout.php" class="btn-outline">Sair</a>

</div>

</body>
</html>