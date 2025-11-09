<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela de Login</title>
    <link rel="stylesheet" href="../login/login.css">
</head>

<body>
    <!-- Tela de navegação navbar -->
    <div class="navbar">
        <div class="header-inner-content">
            <h1 class="logo">Aqua<span>Mind</span></h1>
            <nav>
                <ul>
                    <li><a href="../index.php">Início</a></li>
                    <li><a href="../index.php#sobre-empresa">Sobre Nós</a></li>
                    <li class="dropdown">
                        <a href="#">Serviços &#9662;</a> <!-- Seta para baixo -->
                            <ul class="dropdown-menu">
                                <li><a href="../Produtos/produtos.php">Produtos</a></li>
                                <li><a href="../SERVIÇOS/servicos.php">Nossos serviços</a></li>
                                <li><a href="../erro.php">Outros Serviços</a></li>
                            </ul>
                    </li>
                    <li><a href="../login/login.php">Login</a></li>
                    <li><a href="../cadastro/cadastro.php">Cadastro</a></li>
                    
                </ul>
            </nav>
            <div class="nav-icon-container">
                <img src="../img/menu.png" class="menu-button" alt="Ícone de Menu">
            </div>
        </div>
    </div>

    <!-- Formulário de Login -->
    <div class="caixa">
        <div class="conteiner">
            <form id="form" method="POST">
                <h1>Login</h1>
                <div class="tela-m">
                    <input type="text" id="username" name="username" pattern="^[a-zA-Z]{5}$" minlength="5" maxlength="5"
                        title="O login deve ter exatamente 5 letras." placeholder="Digite o login" required>
                    <i class="bx bxs-user"></i>
                </div>
                <div class="tela-m">
                    <input type="password" id="password" name="password" pattern="^[a-zA-Z]{8}$" minlength="8"
                        maxlength="8" title="A senha deve ter exatamente 8 letras." placeholder="Digite a senha"
                        required>
                    <i class="bx bxs-lock-alt"></i>
                </div>
                <button type="submit" class="clique">Entrar</button>
                <button type="reset" class="clique">Redefinir</button>
                <div class="registre">
                    <p id="paragrafo">Não tem uma conta? <a href="../cadastro/cadastro.php">Cadastre-se</a></p>
                </div>
            </form>
            <div id="mensagem"></div>
        </div>

        <div class="container-logado" style="display: none;">
            <p id="nome-usuario"></p>
            <button id="btn-logout">Sair</button>
        </div>


        <script src="/Login/login.js"></script>
</body>

</html>