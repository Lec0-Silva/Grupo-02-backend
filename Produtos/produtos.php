<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Produtos | AquaMind</title>
    <link rel="stylesheet" href="../style.css" />
</head>
<body>

<!-- Navbar -->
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
                        <li><a href="../SERVIÇOS/servicos.php">Nossos serviços</a></li>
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
            <img src="../img/menu.png" class="menu-button" alt="Ícone de Menu">
        </div>
    </div>
</div>

<!-- Banner Produtos -->
<header>
    <div class="header-inner-content">
        <div class="header-botton-side">
            <div class="header-botton-side-left">
                <h2 class="rr">Produtos de Qualidade para sua Piscina</h2>
                <p>Encontre os melhores produtos químicos e equipamentos com segurança, procedência e preço justo.</p>
                <button>Ver Promoções &#8594;</button>
            </div>
            <div class="header-botton-side-right">
                <img src="../img produtos/kit equipamento.1.jpg" alt="Kit produtos piscina">
            </div>
        </div>
    </div>
</header>

<main>
    <!-- Catálogo de Produtos -->
    <div class="page-inner-content" id="produtos">
        <h3 class="section-title">Produtos em Destaque</h3>
        <div class="subtitle-underline"></div>

        <div class="cols cols-4">
            <div class="produto">
                        <img class="img1" src="../img produtos/balde cloro Genco.1.webp" alt="">
                        <p class="product-name">Balde de cloro granulado Genco</p>
                        <p class="rate">&#9733;&#9733;&#9733;&#9733;&#9733;</p>
                        <p class="product-price">R$300.00 <span>BR</span></p>
                    </div>
                    <div class="produto">
                        <img class="img2" src="../img produtos/download.jfif" alt="">
                        <p class="product-name">Balde de cloro granulado Genco</p>
                        <p class="rate">&#9733;&#9733;&#9733;&#9733;&#9733;</p>
                        <p class="product-price">R$209.00 <span>BR</span></p>
                    </div>
                    <div class="produto">
                        <img class="img3" src="../img produtos/sulfato de aluminio.jpg" alt="">
                        <p class="product-name">Balde de cloro granulado Genco</p>
                        <p class="rate">&#9733;&#9733;&#9733;&#9733;&#9733;</p>
                        <p class="product-price">R$209.00 <span>BR</span></p>
                    </div>
                    <div class="produto">
                        <img class="img4" src="../img produtos/barrilha.jfif" alt="">
                        <p class="product-name">Balde de cloro granulado Genco</p>
                        <p class="rate">&#9733;&#9733;&#9733;&#9733;&#9733;</p>
                        <p class="product-price">R$209.00 <span>BR</span></p>
                    </div>
                </div>0
            </div>
            <div class="page-inner-content">
                <div class="subtitle-underline"></div>
                <div class="cols cols-4">
                    <div class="produto">
                        <img class="img1" src="../img produtos/balde de cloro Damcló.1.png" alt="">
                        <p class="product-name">Balde de cloro granulado Genco</p>
                        <p class="rate">&#9733;&#9733;&#9733;&#9733;&#9733;</p>
                        <p class="product-price">R$300.00 <span>BR</span></p>
                    </div>
                    <div class="produto">
                        <img class="img2" src="../img produtos/pote pastilha de cloro.jpeg" alt="">
                        <p class="product-name">Balde de cloro granulado Genco</p>
                        <p class="rate">&#9733;&#9733;&#9733;&#9733;&#9733;</p>
                        <p class="product-price">R$209.00 <span>BR</span></p>
                    </div>
                    <div class="produto">
                        <img class="img3" src="../img produtos/sulfato de aluminio danclo 1.webp" alt="">
                        <p class="product-name">Balde de cloro granulado Genco</p>
                        <p class="rate">&#9733;&#9733;&#9733;&#9733;&#9733;</p>
                        <p class="product-price">R$209.00 <span>BR</span></p>
                    </div>
                    <div class="produto">
                        <img class="img4" src="../img produtos/elevador de ph dancló.1.webp" alt="">
                        <p class="product-name">Balde de cloro granulado Genco</p>
                        <p class="rate">&#9733;&#9733;&#9733;&#9733;&#9733;</p>
                        <p class="product-price">R$209.00 <span>BR</span></p>
                    </div>
        </div>
    </div>

    <!-- Destaque de Promoção -->
    <div class="gray-background">
        <div class="header-inner-content">
            <div class="header-botton-side exclusive-container">
                <div class="header-botton-side-left">
                    <h2>Kit Especial de Limpeza</h2>
                    <p class="darckmode">Adquira nosso kit completo com peneira, aspirador, escova e cloro por um preço imperdível!</p>
                    <button>Comprar Agora &#8594;</button>
                </div>
                <div class="header-botton-side-right">
                    <img src="../img produtos/kit equipamento.1.jpg" alt="Kit limpeza">
                </div>
            </div>
        </div>
    </div>
</main>

<!-- Rodapé -->
<footer class="rodape">
    <div class="header-inner-content">
        <h1 class="logo">Aqua<span>Mind</span></h1>
        <p style="color: white;">&copy; 2025 AquaMind. Todos os direitos reservados.</p>
    </div>
</footer>

<script>
// Menu toggle mobile
const navbar = document.querySelector(".navbar");
const menubutton = document.querySelector(".menu-button");

menubutton.addEventListener("click", () => {
    navbar.classList.toggle("show-menu");
});

    // Exibe o nome do usuário se estiver logado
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

     // Dark Mode Toggle
const darkModeToggle = document.getElementById("darkmode-toggle");
const body = document.body;

// Aplica o modo salvo anteriormente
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