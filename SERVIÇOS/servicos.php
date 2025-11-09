<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Serviços | AquaMind</title>
  <link rel="stylesheet" href="../style.css" />
</head>
<body>
  <div class="navbar">
    <div class="header-inner-content">
      <h1 class="logo">Aqua<span>Mind</span></h1>
      <nav>
        <ul>
          <li><a href="../index.php">Início</a></li>
          <li><a href="../index.php#sobre-empresa">Sobre Nós</a></li>
          <li class="dropdown">
            <a href="#">Serviços &#9662;</a>
            <ul class="dropdown-menu">
              <li><a href="../Produtos/produtos.php">Produtos</a></li>
              <li><a href="../SERVIÇOS/servicos.php">Nossos Serviços</a></li>
              <li><a href="../erro.php">Outros Serviços</a></li>
            </ul>
          </li>
          <li><a href="../login/login.php" id="login-link">Login</a></li>
          <li><a href="../cadastro/cadastro.php" id="cadastro-link">Cadastro</a></li>
        </ul>
      </nav>
      <div class="nav-icon-container">
        <button id="darkmode-toggle">🌙</button>
        <span id="user-info" style="margin-right: 15px; font-weight: bold;"></span>
        <button id="btn-logout" style="display: none;">Sair</button>
        <img src="../img/menu.png" class="menu-button" alt="Ícone de Menu" />
      </div>
    </div>
  </div>

  <header>
    <div class="header-inner-content">
      <div class="header-botton-side">
        <div class="header-botton-side-left">
          <h2 class="rr">Serviços Profissionais para Piscinas</h2>
          <p>
            Cuidamos da sua piscina com qualidade e segurança: limpeza, manutenção de equipamentos, aplicação de produtos e muito mais.
          </p>
          <button>Solicite um Orçamento &#8594;</button>
        </div>
        <div class="header-botton-side-right">
          <img src="../img/tratadores de piscinas.4.jpg" alt="Profissionais em piscina" />
        </div>
      </div>
    </div>
  </header>

  <main>
    <div class="page-inner-content">
      <h3 class="section-title">Nossos Serviços</h3>
      <div class="subtitle-underline"></div>

      <div class="cols cols-3">
        <div class="produto">
          <img src="../img/tratadores de piscinas.jpg" alt="Limpeza de piscina" />
          <p class="product-name">Limpeza Completa</p>
          <p>Serviço de aspiração, peneiração e escovação.</p>
        </div>
        <div class="produto">
          <img src="../img/manutenção de bombas.jpg" alt="Manutenção de bombas" />
          <p class="product-name">Manutenção de Equipamentos</p>
          <p>Reparos em bombas, filtros e acessórios.</p>
        </div>
        <div class="produto">
          <img src="../img/tratadores de piscinas.3.jpg" alt="Tratamento químico" />
          <p class="product-name">Tratamento Químico</p>
          <p>Cloração, correção de pH e algicidas.</p>
        </div>
      </div>
    </div>

    <div class="gray-background">
      <div class="header-inner-content">
        <div class="header-botton-side exclusive-container">
          <div class="header-botton-side-left">
            <h2>Kit completo para manutenção</h2>
            <p class="darckmode">
              Aproveite nosso kit com peneira, escova, cloro e aspirador com preço promocional!
            </p>
            <button>Comprar Agora &#8594;</button>
          </div>
          <div class="header-botton-side-right">
            <img src="../img produtos/kit equipamento.1.jpg" alt="Kit de manutenção" />
          </div>
        </div>
      </div>
    </div>
  </main>

  <script>
    const navbar = document.querySelector(".navbar");
    const menubutton = document.querySelector(".menu-button");

    menubutton.addEventListener("click", () => {
      navbar.classList.toggle("show-menu");
    });

    const userInfo = document.getElementById("user-info");
    const btnLogout = document.getElementById("btn-logout");
    const loginLink = document.getElementById("login-link");
    const cadastroLink = document.getElementById("cadastro-link");

    const usuarioLogado = localStorage.getItem("usuarioLogado");

    if (usuarioLogado) {
      userInfo.textContent = `Olá, ${usuarioLogado}`;
      btnLogout.style.display = "inline";
      loginLink.style.display = "none";
      cadastroLink.style.display = "none";
    }

    btnLogout.addEventListener("click", () => {
      localStorage.removeItem("usuarioLogado");
      window.location.href = "../login/login.php";
    });

    const darkModeToggle = document.getElementById("darkmode-toggle");
    const body = document.body;

    if (localStorage.getItem("darkMode") === "enabled") {
        body.classList.add("dark-mode");
        darkModeToggle.textContent = "☀️";
    }

    darkModeToggle.addEventListener("click", () => {
        body.classList.toggle("dark-mode");

        if (body.classList.contains("dark-mode")) {
            localStorage.setItem("darkMode", "enabled");
            darkModeToggle.textContent = "☀️";
        } else {
            localStorage.setItem("darkMode", "disabled");
            darkModeToggle.textContent = "🌙";
        }
    });
  </script>
</body>
</html>
