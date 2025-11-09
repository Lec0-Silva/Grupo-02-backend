<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AquaMind</title>
  <link rel="stylesheet" href="../Cadastro/cadastro.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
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
              <li><a href="../SERVIÇOS/servicos.php">Nossos serviços</a></li>
              <li><a href="../erro.php">Outros Serviços</a></li>
            </ul>
          </li>
          <li><a href="../login/login.php">Login</a></li>
          <li><a href="../cadastro/cadastro.php">Cadastro</a></li>
        </ul>
      </nav>
      <div class="nav-icon-container">
        <img src="img/menu.png" class="menu-button" alt="Ícone de Menu">
      </div>
    </div>
  </div>

  <script>
    const navbar = document.querySelector(".navbar");
    const menubutton = document.querySelector(".menu-button");
    menubutton.addEventListener("click", () => navbar.classList.toggle("show-menu"));
  </script>

  <!-- Formulário de Cadastro -->
  <form id="form" action="salvar_cadastro.php" method="post">
    <h1>CADASTRO</h1>

    <div class="cadastro">
      <h2>Dados Pessoais</h2>

      <label for="nome">Nome Completo:</label>
      <input type="text" id="nomeCompleto" name="nomeCompleto" minlength="15" maxlength="80"
        placeholder="Nome Completo (entre 15 e 80 caracteres)." required>
      <span id="nome-erro" class="erro" style="color: red;"></span><br><br>

      <label for="data">Data de Nascimento:</label>
      <input type="date" id="data" name="data" required><br>
      <span id="data-erro" class="erro" style="color: red;"></span><br><br>

      <label>Gênero:</label>
      Masculino <input type="radio" name="genero" value="masculino" required>
      Feminino <input type="radio" name="genero" value="feminino" required>
      Outros <input type="radio" name="genero" value="outros" required><br><br>

      <label for="materno">Nome Materno:</label>
      <input type="text" id="nomeMaterno" name="nomeMaterno" minlength="15" maxlength="80"
        placeholder="Nome Materno (entre 15 e 80 caracteres)." required>
      <span id="nome-materno-erro" class="erro" style="color: red;"></span><br><br>

      <label for="email">E-mail:</label>
      <input type="email" id="email" name="email" placeholder="Digite seu e-mail" required><br>
      <span id="email-erro" class="erro" style="color: red;"></span><br><br>

      <label for="telefone">Telefone Celular:</label>
      <input type="tel" id="telefone" name="telefone"
        placeholder="Ex: (21) 99999-9999" required><br>
      <span id="telefone-erro" style="color: red;"></span><br><br>

      <label for="cpf">CPF:</label>
      <input type="text" id="cpf" name="cpf" maxlength="14" onblur="validarCPF()" placeholder="Digite seu CPF" required>
      <span id="resultado" style="color: red;"></span><br><br>

      <!-- Campo CEP corrigido -->
      <label for="cep">CEP:</label>
      <input type="text" id="cep" name="cep" maxlength="9"
        placeholder="Digite seu CEP" required><br>
      <span id="cep-erro" class="erro" style="color: red;"></span><br><br>

      <label for="rua">Endereço:</label>
      <input type="text" id="rua" name="rua"><br><br>

      <label for="bairro">Bairro:</label>
      <input type="text" id="bairro" name="bairro"><br><br>

      <label for="cidade">Cidade:</label>
      <input type="text" id="cidade" name="cidade"><br><br>

      <label for="uf">Estado:</label>
      <input type="text" id="uf" name="uf"><br><br>

      <label for="numero">Número:</label>
      <input type="text" id="numero" name="numero">
    </div>

    <div class="login"><br><br>
      <h2>Criando seu Login</h2>

      <label for="login">Login:</label>
      <input type="text" id="login" name="login" pattern="^[a-zA-Z]{6}$" minlength="6" maxlength="6"
        title="O login deve ter exatamente 6 letras." placeholder="Digite o login (6 letras)." required><br><br>

      <label for="senha">Senha:</label>
      <input type="password" id="senha" name="senha" minlength="8" maxlength="8"
        title="A senha deve ter 8 caracteres, podendo conter letras e números."
        placeholder="Digite a senha." required>
      <i class="bi bi-eye-fill" id="btn-senha" onclick="mostrarSenha()"></i><br><br>

      <label for="confirmacaoSenha">Confirmação de senha:</label>
      <input type="password" id="confirmacaoSenha" name="confirmacaoSenha" minlength="8" maxlength="8"
        title="Confirme sua senha (8 caracteres)." placeholder="Confirme sua senha." required>
      <i class="bi bi-eye-fill" id="btns-senha" onclick="mostrarSenhas()"></i><br><br>

      <p id="errorMessage" style="color: red;"></p>
    </div>

    <button class="btn" type="submit">Enviar</button>
    <button class="btn-r" type="reset">Redefinir</button>
  </form>

  <script src="cadastro.js"></script>
</body>
</html>
