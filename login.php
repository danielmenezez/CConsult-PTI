<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = trim($_POST['senha'] ?? '');
    $user = find_user_by_email($email);

    if (!$user || !password_verify($senha, $user['senha'])) {
        header('Location: login.php?status=erro');
        exit;
    }

    $_SESSION['user'] = [
        'id' => $user['id'],
        'nome' => $user['nome'],
        'email' => $user['email'],
        'perfil' => $user['perfil']
    ];

    header('Location: usuario.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | Loreto</title>
  <link rel="stylesheet" href="cadastro_style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body>
<section class="cadastro-wrapper login-wrapper">
  <div class="cadastro-box login-box">
    <div class="cadastro-header">
      <p class="section-tag">LOGIN</p>
      <h1>Acesse sua conta</h1>
      <p>Entre no sistema para visualizar arquivos, acompanhar solicitações e acessar os recursos liberados para o seu perfil.</p>
    </div>

    <form action="login.php" method="POST" class="cadastro-form">
      <input type="email" name="email" placeholder="E-mail" required>
      <div class="campo-senha">
        <input type="password" name="senha" id="senha" placeholder="Senha" required>
        <span class="icon" onclick="toggleSenha('senha')">👁</span>
      </div>
      <button type="submit">Entrar</button>
    </form>

    <div class="login-support">
      <p><strong>Administrador de teste:</strong> admin@loreto.com / admin123</p>
      <p>Ainda não tem conta? <a href="cadastro.php">Cadastre-se</a></p>
      <p><a href="index.php">← Voltar para a homepage</a></p>
    </div>
  </div>
</section>

<div id="popup" class="popup">
  <div class="popup-content">
    <p id="popup-message"></p>
    <button onclick="fecharPopup()">OK</button>
  </div>
</div>

<script>
function toggleSenha(id){const input=document.getElementById(id);input.type=(input.type==='password')?'text':'password';}
function mostrarPopup(mensagem){document.getElementById('popup-message').innerText=mensagem;document.getElementById('popup').style.display='flex';}
function fecharPopup(){document.getElementById('popup').style.display='none';}
const params = new URLSearchParams(window.location.search);
if (params.get('status') === 'erro') { mostrarPopup('E-mail ou senha inválidos.'); }
</script>
</body>
</html>
