<?php require_once __DIR__ . '/config.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Loreto Contabilidade</title>
  <link rel="stylesheet" href="style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap" rel="stylesheet">
</head>
<body>
  <header class="navbar">
    <div class="container">
      <nav>
        <div class="logo">Loreto Contabilidade</div>

        <button class="hamburger" aria-label="Abrir menu">
          <span></span>
          <span></span>
          <span></span>
        </button>

        <div class="menu">
          <a href="#inicio">Início</a>
          <a href="#sobre">Sobre</a>
          <a href="#servicos">Serviços</a>
          <a href="#contato">Contato</a>
          <a href="produtos.php" class="btn-outline">PLANOS</a>

          <?php if (current_user()): ?>
            <a href="usuario.php" class="btn-outline">PAINEL</a>
            <a href="logout.php" class="btn-solid">SAIR</a>
          <?php else: ?>
            <a href="login.php" class="btn-outline">LOGIN</a>
            <a href="cadastro.php" class="btn-solid">CADASTRE-SE</a>
          <?php endif; ?>
        </div>
      </nav>
    </div>
  </header>

  <section id="inicio" class="hero">
    <div class="container hero-layout">
      <div class="hero-content">
        <p class="hero-subtitle">BOAS-VINDAS À LORETO CONTABILIDADE 👋</p>
        <h1>Contabilidade eficiente para todos</h1>
        <p class="hero-texto">
          Os contadores da Loreto oferecem soluções contábeis personalizadas para ajudar você a crescer com segurança.
          Tecnologia, transparência e atendimento humanizado ao seu lado.
        </p>

        <div class="hero-actions">
          <a href="#contato" class="btn-whatsapp">
            <img src="imagens/icon-wpp.png" alt="WhatsApp" class="icon">
            FAÇA SEU ORÇAMENTO
          </a>

          <?php if (current_user()): ?>
            <a href="usuario.php" class="btn-secondary">IR PARA O PAINEL</a>
          <?php else: ?>
            <a href="login.php" class="btn-secondary">ENTRAR NO SISTEMA</a>
          <?php endif; ?>
        </div>
      </div>

      <div class="mulher1">
        <img src="imagens/mulher1.png" alt="Mulher sorrindo com blusa verde">
      </div>
    </div>

    <div class="container">
      <div class="estatisticas-box">
        <div class="estatistica">
          <h3>+300</h3>
          <p>Clientes Atendidos</p>
        </div>
        <div class="estatistica">
          <h3>+10</h3>
          <p>Contadores disponíveis</p>
        </div>
        <div class="estatistica">
          <h3>+40</h3>
          <p>Anos no mercado</p>
        </div>
      </div>
    </div>
  </section>

  <section id="servicos">
    <div class="container">
      <h2 class="titulo-servicos">SERVIÇOS</h2>
      <h3 class="subtitulo-servicos">Como podemos ajudar com as suas finanças?</h3>

      <div class="cards-servicos">
        <div class="servico-card">
          <div class="servico-topo">
            <span class="numero">01</span>
            <h4>Declaração de Imposto de Renda</h4>
          </div>
          <div class="servico-body">
            <p>Auxiliamos no preenchimento, conferência e envio da sua declaração com mais segurança, clareza e organização.</p>
          </div>
        </div>

        <div class="servico-card">
          <div class="servico-topo">
            <span class="numero">02</span>
            <h4>Onboarding contábil</h4>
          </div>
          <div class="servico-body">
            <p>Estruturamos a entrada do cliente no escritório, organizando documentos, dados e as primeiras demandas de atendimento.</p>
          </div>
        </div>

        <div class="servico-card">
          <div class="servico-topo">
            <span class="numero">03</span>
            <h4>Atendimento contábil ao cliente</h4>
          </div>
          <div class="servico-body">
            <p>Oferecemos acompanhamento contínuo para esclarecer dúvidas, orientar processos e apoiar rotinas do dia a dia.</p>
          </div>
        </div>

        <div class="servico-card">
          <div class="servico-topo">
            <span class="numero">04</span>
            <h4>Inconsistências contábeis</h4>
          </div>
          <div class="servico-body">
            <p>Identificamos e tratamos divergências em registros, documentos e informações para manter a conformidade do cliente.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="sobre" class="sobre-nos">
    <div class="container sobre-layout">
      <div class="sobre-img">
        <img src="imagens/contador-sobre.png" alt="Contador sorrindo com notebook">
      </div>

      <div class="sobre-texto">
        <h2 class="tag">SOBRE NÓS</h2>
        <h2>Por que escolher nosso escritório de contabilidade?</h2>

        <p><strong>Expertise de mercado:</strong> unimos atendimento contábil e organização digital para facilitar a rotina do cliente.</p>
        <p><strong>Soluções personalizadas:</strong> entregamos apoio próximo, clareza e segurança em cada etapa do processo.</p>
        <p><strong>Equipe qualificada:</strong> nossa atuação combina experiência, tecnologia e atendimento humanizado.</p>
      </div>
    </div>
  </section>

  <section id="contato" class="contato">
    <div class="container contato-layout">
      <div class="contato-info">
        <h2>Entre em contato<br>com a gente!</h2>

        <p class="contato-linha">
          <img src="imagens/icon-mapa.png" alt="Ícone endereço" class="icon">
          Rua Gen. Osório 1212, 2° andar, cj. 201 (Centro), Campinas, SP
        </p>

        <p class="contato-linha">
          <img src="imagens/icon-email.png" alt="Ícone e-mail" class="icon">
          contato@loreto.com
        </p>

        <a href="https://wa.me/5511999999999" class="btn-whatsapp" target="_blank">
          <img src="imagens/icon-wpp.png" alt="WhatsApp" class="icon">
          FAÇA SEU ORÇAMENTO
        </a>
      </div>

      <div class="contato-img">
        <img src="imagens/contato-img.png" alt="Pessoa sorrindo com celular">
      </div>
    </div>
  </section>

  <footer class="rodape">
    <div class="container rodape-layout">
      <div class="rodape-info">
        <strong>Loreto<br>Contabilidade</strong>
        <p>©2026 – Loreto.</p>
        <p>Todos os direitos reservados.</p>
      </div>

      <div class="rodape-social">
        <a href="https://www.instagram.com/loretocontabilidade/" target="_blank">
          <img src="imagens/icon-instagram.png" alt="Instagram">
        </a>
        <a href="#" target="_blank">
          <img src="imagens/icon-facebook.png" alt="Facebook">
        </a>
        <a href="#" target="_blank">
          <img src="imagens/icon-yt.png" alt="YouTube">
        </a>
      </div>
    </div>
  </footer>

  <script>
    const hamburger = document.querySelector('.hamburger');
    const menu = document.querySelector('.menu');

    hamburger?.addEventListener('click', () => {
      menu.classList.toggle('open');
      hamburger.classList.toggle('open');
    });
  </script>
</body>
</html>