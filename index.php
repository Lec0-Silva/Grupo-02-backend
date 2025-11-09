<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AquaMind</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!--Tela de navegação navbar-->
    <!-- Navbar -->
    <div class="navbar">
        <div class="header-inner-content">
            <h1 class="logo">Aqua<span>Mind</span></h1>
                <nav>
                    <ul>
                        <li><a href="index.php">Início</a></li>
                        <li><a href="index.php#sobre-empresa">Sobre Nós</a></li>
                        <li class="dropdown">
                            <a href="#">Serviços &#9662;</a> <!-- Seta para baixo -->
                                <ul class="dropdown-menu">
                                    <li><a href="Produtos/produtos.php">Produtos</a></li>
                                    <li><a href="SERVIÇOS/servicos.php">Nossos serviços</a></li>
                                     <li><a href="erro.php">Outros Serviços</a></li>
                            
                                 </ul>
                        </li>
                        <li><a href="login/login.php" id="login-link">Login</a></li>
                        <li><a href="cadastro/cadastro.php" id="cadastro-link">Cadastro</a></li>
                       
                    </ul>
                </nav>
                <div class="nav-icon-container">
                    <button id="darkmode-toggle">🌙</button>

                    <!-- Botões de acessibilidade -->
                    <div id="accessibility-controls">
                        <button id="increase-font" title="Aumentar tamanho da fonte" aria-label="Aumentar fonte">A+</button>
                        <button id="decrease-font" title="Diminuir tamanho da fonte" aria-label="Diminuir fonte">A-</button>
        </div>


                    <span id="user-info" style="margin-right: 15px; font-weight: bold;"></span>
                    <button id="btn-logout" style="display: none;">Sair</button>
                    <img src="img/menu.png" class="menu-button" alt="Ícone de Menu">
            </div>
        </div>
    </div>

        <div class="header-inner-content">
            <div class="header-botton-side">
                <div class="header-botton-side-left">
                    <h2 class="rr">Encontre um piscineiro
                        em qualquer lugar
                        que você estiver.</h2>
                    <p>Nossa equipe liga você cliente a um piscineiro próximo de onde
                        você precise e em qualquer hora, seja piscina residencial,
                        condomínio, clube, seja piscina de salão de festa.
                    </p>
                    <button>Ver Agora &#8594;</button>
                </div>
                <div class="header-botton-side-right">
                    <img src="img/tratadores de piscinas.6.webp" alt="">
                </div>
            </div>
        </div>

    <main>
        <div class="gray-background">
            <div class="page-inner-content">
                <div class="cols cols-3">
                    <img src="img/manutenção de bombas.jpg" alt="">
                    <img src="img/tratadores de piscinas.jpg" alt="">
                    <img src="img/tratadores de piscinas.3.jpg" alt="">
                </div>
            </div>
        </div>

        <div>
            <div class="page-inner-content" id="produtos">
                <h3 class="section-title">Produtos Selecionados</h3>
                <div class="subtitle-underline"></div>
                <div class="cols cols-4">
                    <div class="produto">
                        <img class="img1" src="img produtos/balde cloro Genco.1.webp" alt="">
                        <p class="product-name">Balde de cloro granulado Genco</p>
                        <p class="rate">&#9733;&#9733;&#9733;&#9733;&#9733;</p>
                        <p class="product-price">R$300.00 <span>BR</span></p>
                    </div>
                    <div class="produto">
                        <img class="img2" src="img produtos/download.jfif" alt="">
                        <p class="product-name">Balde de cloro granulado Genco</p>
                        <p class="rate">&#9733;&#9733;&#9733;&#9733;&#9733;</p>
                        <p class="product-price">R$209.00 <span>BR</span></p>
                    </div>
                    <div class="produto">
                        <img class="img3" src="img produtos/sulfato de aluminio.jpg" alt="">
                        <p class="product-name">Balde de cloro granulado Genco</p>
                        <p class="rate">&#9733;&#9733;&#9733;&#9733;&#9733;</p>
                        <p class="product-price">R$209.00 <span>BR</span></p>
                    </div>
                    <div class="produto">
                        <img class="img4" src="img produtos/barrilha.jfif" alt="">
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
                        <img class="img1" src="img produtos/balde de cloro Damcló.1.png" alt="">
                        <p class="product-name">Balde de cloro granulado Genco</p>
                        <p class="rate">&#9733;&#9733;&#9733;&#9733;&#9733;</p>
                        <p class="product-price">R$300.00 <span>BR</span></p>
                    </div>
                    <div class="produto">
                        <img class="img2" src="img produtos/pote pastilha de cloro.jpeg" alt="">
                        <p class="product-name">Balde de cloro granulado Genco</p>
                        <p class="rate">&#9733;&#9733;&#9733;&#9733;&#9733;</p>
                        <p class="product-price">R$209.00 <span>BR</span></p>
                    </div>
                    <div class="produto">
                        <img class="img3" src="img produtos/sulfato de aluminio danclo 1.webp" alt="">
                        <p class="product-name">Balde de cloro granulado Genco</p>
                        <p class="rate">&#9733;&#9733;&#9733;&#9733;&#9733;</p>
                        <p class="product-price">R$209.00 <span>BR</span></p>
                    </div>
                    <div class="produto">
                        <img class="img4" src="img produtos/elevador de ph dancló.1.webp" alt="">
                        <p class="product-name">Balde de cloro granulado Genco</p>
                        <p class="rate">&#9733;&#9733;&#9733;&#9733;&#9733;</p>
                        <p class="product-price">R$209.00 <span>BR</span></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="gray-background">
            <div class="header-inner-content">
                <div class="header-botton-side exclusive-container">
                    <div class="header-botton-side-left">
                        <h2>Lançamento Kit equipamentos para manutenção</h2>
                        <p class="darckmode">Venha aproveitar, kit de equipamentos para a limpeza 
                            de sua piscina, com a melhor e maior qualidade e com 
                            o melhor preço de mercado. Venha e aproveite, não perca 
                            essa oportunidade!
                        </p>
                        <button>Ver Agora &#8594;</button>
                    </div>
                    <div class="header-botton-side-right">
                        <img src="img produtos/kit equipamento.1.jpg" alt="">
                    </div>
                </div>
            </div>
        </div>

        <div>
            <div class="page-inner-content">
                <div class="testemunhos">
                    <div class="testemunhal">
                        <p>"</p>
                        <p>A melhor empresa de gestão e e-comerc que ja contratei, 
                            atendeu muito bem minhas exigências e expectativas.
                        </p>
                        <p class="rate">&#9733;&#9733;&#9733;&#9733;&#9733;</p>
                        <p>Anderson M Falcão</p>
                    </div>
                    <div class="testemunhal">
                        <p>"</p>
                        <p>A melhor empresa de gestão e e-comerc que ja contratei, 
                            atendeu muito bem minhas exigências e expectativas.
                        </p>
                        <p class="rate">&#9733;&#9733;&#9733;&#9733;&#9733;</p>
                        <p>Maria</p>
                    </div>
                    <div class="testemunhal">
                        <p>"</p>
                        <p>A melhor empresa de gestão e e-comerc que ja contratei, 
                            atendeu muito bem minhas exigências e expectativas.
                        </p>
                        <p class="rate">&#9733;&#9733;&#9733;&#9733;&#9734;</p>
                        <p>Lice</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <header>
        <div class="header-inner-content" id="sobre-empresa">
            <div class="header-botton-sider">
                <div class="header-botton-sider-left"><br><br><br><br><br><br><br>
                    <h2 class="rr">Sobre Nós</h2>
                    <p class="sobre"><br>Somos uma empresa especializada em gestão de piscinas, comprometida em oferecer serviços de alta qualidade e segurança aos nossos clientes. Nossa equipe é composta por profissionais experientes e dedicados, que compartilham a nossa visão de excelência e compromisso com a satisfação do cliente.</p><br>
                    <p class="sobre"><br>Valorizamos a escolha de profissionais qualificados e simpáticos, que sejam capazes de executar serviços de forma eficiente, limpa e dentro do cronograma estabelecido. Nosso objetivo é criar relacionamentos duradouros com nossos clientes, baseados na confiança e na qualidade dos nossos serviços.</p><br>
                    <p class="sobre"><br>Nossa missão é conectar clientes e profissionais de piscinas de forma segura e eficiente, sem que haja contato direto entre as partes. Nossa empresa atua como intermediária, garantindo que os serviços sejam prestados de acordo com as necessidades e expectativas dos nossos clientes.</p><br>
                    <p class="sobre"><br>Estamos comprometidos em fornecer serviços de gestão de piscinas de alta qualidade, com foco na segurança, eficiência e satisfação do cliente. Nossa equipe está sempre pronta para atender às necessidades dos nossos clientes e garantir a melhor experiência possível.</p><br><br>
                </div>
            </div>
        </div>
    </header>
    <footer class="gray-backgroud">
  <div class="page-inner-content footer-content">

    <!-- LOGO FOOTER PRIMEIRO -->
    <div class="logo-footer">
      <h1 class="logo">Aqua<span>Mind</span></h1>
      <p>
        Nosso objetivo é ajudar pessoas a encontrarem profissionais com mão de obra especializadas e de alta confiabilidade.
      </p>
    </div>

    <!-- DOWNLOAD ICONS SEGUNDO -->
    <div class="dowload-aptions">
      <p class="contato"> Entre em contato 👇</p><br><br>
      <div class="social-icons">
         <a href="https://wa.me/5521967211323" target="_blank" title="Fale conosco no WhatsApp" aria-label="WhatsApp">
             <img src="img/zap.png" alt="WhatsApp" class="footer-social-icon"/>
         </a>
         <a href="https://www.instagram.com/aquamind_projeto?igsh=OHBzdzkwY3Yxb3Mx" target="_blank" title="Siga-nos no Instagram" aria-label="Instagram">
             <img src="img/instagram.png" alt="Instagram" class="footer-social-icon"/>
         </a>
         <a href="mailto:ortiz.clara2409@gmail.com?subject=Suporte&body=entrar+em+contato." target="_blank" title="Siga-nos no Instagram" aria-label="Instagram">
             <img src="img/email.png" alt="email" class="footer-social-icon"/>
         </a>
      </div>
    </div>

  </div>
</footer>




    <script>
    // Menu toggle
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
        window.location.href = "/login/login.html";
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