<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome       = trim($_POST['nom_cliente'] ?? '');
    $email      = trim($_POST['email'] ?? '');
    $telefone   = trim($_POST['telefone'] ?? '');
    $cpf_cnpj   = trim($_POST['cpf_cnpj'] ?? '');
    $cidade     = trim($_POST['cidade'] ?? '');
    $uf         = trim($_POST['uf'] ?? '');
    $cep        = trim($_POST['cep'] ?? '');
    $logradouro = trim($_POST['logradouro'] ?? '');
    $numero     = trim($_POST['numero'] ?? '');
    $bairro     = trim($_POST['bairro'] ?? '');
    $senha      = trim($_POST['senha'] ?? '');
    $confirma   = trim($_POST['confirma_senha'] ?? '');

    if ($senha !== $confirma) {
        header('Location: cadastro.php?status=erro');
        exit;
    }
    if (find_user_by_email($email)) {
        header('Location: cadastro.php?status=duplicado');
        exit;
    }

    $users = read_json_file(USERS_FILE);
    $users[] = [
        'id' => count($users) + 1,
        'nome' => $nome,
        'email' => $email,
        'telefone' => $telefone,
        'cpf_cnpj' => $cpf_cnpj,
        'cidade' => $cidade,
        'uf' => $uf,
        'cep' => $cep,
        'logradouro' => $logradouro,
        'numero' => $numero,
        'bairro' => $bairro,
        'senha' => password_hash($senha, PASSWORD_DEFAULT),
        'perfil' => 'cliente',
        'data_cadastro' => date('Y-m-d')
    ];

    write_json_file(USERS_FILE, $users);
    header('Location: cadastro.php?status=ok');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Loreto Contabilidade - Cadastro</title>
  <link rel="stylesheet" href="cadastro_style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body>
<section class="cadastro-wrapper"><div class="cadastro-box"><div class="cadastro-header"><p class="section-tag">CADASTRO</p><h1>Crie sua conta na Loreto</h1><p>Preencha seus dados para iniciar seu atendimento com uma estrutura contábil mais organizada, clara e segura.</p></div><form action="cadastro.php" method="POST" class="cadastro-form"><input type="text" name="nom_cliente" placeholder="Nome completo" required><input type="email" name="email" placeholder="E-mail" required><div class="campo-senha"><input type="password" name="senha" id="senha" placeholder="Crie uma senha" required><span class="icon" onclick="toggleSenha('senha')">👁</span></div><div class="campo-senha"><input type="password" name="confirma_senha" id="confirma_senha" placeholder="Confirme a senha" required><span class="icon" onclick="toggleSenha('confirma_senha')">👁</span></div><input type="text" name="telefone" placeholder="Telefone" maxlength="15" required><input type="text" name="cpf_cnpj" placeholder="CPF ou CNPJ" maxlength="18" required><input type="text" name="cidade" placeholder="Cidade" required><input type="text" name="uf" placeholder="UF" maxlength="2" required><input type="text" name="cep" placeholder="CEP" maxlength="9" required><input type="text" name="logradouro" placeholder="Rua/Avenida" required><input type="number" name="numero" placeholder="Número" required><input type="text" name="bairro" placeholder="Bairro" required><button type="submit">Cadastrar</button></form><div class="login-support"><p>Já possui conta? <a href="login.php">Fazer login</a></p><p><a href="index.php">← Voltar para a homepage</a></p></div></div></section>
<div id="popup" class="popup"><div class="popup-content"><p id="popup-message"></p><button onclick="fecharPopup()">OK</button></div></div>
<script>
let redirecionarParaLogin = false;
function toggleSenha(id){const input=document.getElementById(id);input.type=(input.type==='password')?'text':'password';}
function mostrarPopup(mensagem, redirecionar=false){document.getElementById('popup-message').innerText=mensagem;document.getElementById('popup').style.display='flex';redirecionarParaLogin=redirecionar;}
function fecharPopup(){document.getElementById('popup').style.display='none';if(redirecionarParaLogin){window.location.href='login.php';}}
const params = new URLSearchParams(window.location.search);
if (params.get('status') === 'ok') { mostrarPopup('Cadastro realizado com sucesso!', true); }
else if (params.get('status') === 'erro') { mostrarPopup('As senhas não coincidem.'); }
else if (params.get('status') === 'duplicado') { mostrarPopup('Já existe uma conta com este e-mail.'); }
</script>
</body></html>
