<?php require_once __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Planos | Loreto Contabilidade</title>
  <link rel="stylesheet" href="produtos.css" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body>
<header class="navbar">
  <div class="container">
    <nav>
      <div class="logo">Loreto</div>
      <button class="hamburger" aria-label="Abrir menu"><span></span><span></span><span></span></button>
      <div class="menu">
        <a href="index.php#inicio">Início</a>
        <a href="index.php#sobre">Sobre</a>
        <a href="index.php#funcionalidades">Funcionalidades</a>
        <a href="index.php#visoes">Perfis</a>
        <a href="index.php#contato">Contato</a>
        <?php if (current_user()): ?>
          <a href="usuario.php" class="btn-outline">Painel</a>
        <?php else: ?>
          <a href="login.php" class="btn-outline">Login</a>
          <a href="cadastro.php" class="btn-solid-header">Cadastre-se</a>
        <?php endif; ?>
      </div>
    </nav>
  </div>
</header>
<section class="comparativo-header"><div class="container"><p class="section-tag">PLANOS</p><h1>Nossos Planos de Atendimento</h1><p class="header-texto">Escolha a opção ideal para o momento da sua empresa e conte com uma estrutura contábil mais organizada, clara e eficiente.</p></div></section>
<main class="comparativo-tabela container"><div class="planos-topo"><div class="plano"><h2>Standard</h2><p class="descricao">Atendimento essencial para organização contábil e administrativa</p><div class="preco">R$ 189<span>/mês</span></div><p class="extra">Ideal para empresas que precisam de orientação inicial, suporte recorrente e mais controle sobre processos e documentos.</p><a href="cadastro.php" class="plano-btn">Contratar</a></div><div class="plano destaque"><span class="badge">Mais escolhido</span><h2>Premium</h2><p class="descricao">Acompanhamento completo com suporte prioritário</p><div class="preco">R$ 369<span>/mês</span></div><p class="extra">Para empresas que buscam apoio mais próximo, visão estratégica e acompanhamento contínuo das rotinas contábeis.</p><a href="cadastro.php" class="plano-btn">Contratar</a></div></div><div class="tabela-wrapper"><table class="tabela-comparativa"><thead><tr><th>Recursos</th><th>Standard</th><th>Premium</th></tr></thead><tbody><tr><td colspan="3" class="secao">Consultoria</td></tr><tr><td>Consultoria estratégica completa</td><td>✔️</td><td>✔️</td></tr><tr><td>Análise organizacional inicial</td><td>✔️</td><td>✔️</td></tr><tr><td>Diagnóstico de processos</td><td>✔️</td><td>✔️</td></tr><tr><td colspan="3" class="secao">Atendimento</td></tr><tr><td>Chat e e-mail (9h às 17h30)</td><td>✔️</td><td>✔️</td></tr><tr><td>WhatsApp (9h às 22h)</td><td>✔️</td><td>✔️</td></tr><tr><td>Reuniões por videochamada</td><td>❌</td><td>✔️</td></tr><tr><td>Consultor dedicado</td><td>❌</td><td>✔️</td></tr><tr><td colspan="3" class="secao">Serviços Técnicos</td></tr><tr><td>Modelagem de processos (BPMN)</td><td>✔️</td><td>✔️</td></tr><tr><td>Análise de inconsistências</td><td>✔️</td><td>✔️</td></tr><tr><td>Automação de rotinas</td><td>❌</td><td>✔️</td></tr><tr><td colspan="3" class="secao">Benefícios</td></tr><tr><td>Material e relatórios personalizados</td><td>2 relatórios/mês</td><td>Ilimitado</td></tr><tr><td>Suporte estratégico</td><td>Básico</td><td>Prioritário</td></tr><tr><td>Acompanhamento mensal</td><td>❌</td><td>✔️</td></tr></tbody></table></div><div class="info-final"><a href="index.php#funcionalidades">Saiba mais sobre o sistema →</a></div></main>
<script>const hamburger=document.querySelector('.hamburger');const menu=document.querySelector('.menu');hamburger?.addEventListener('click',()=>{menu.classList.toggle('open');hamburger.classList.toggle('open');});</script></body></html>
