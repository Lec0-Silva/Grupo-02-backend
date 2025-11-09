<?php
include_once("conexao.php");

// Recebe os dados do formulário
$nome = $_POST['nome'];
$data = $_POST['data'];
$genero = $_POST['genero'];
$nome_materno = $_POST['nome_materno'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];
$cpf = $_POST['cpf'];
$cep = $_POST['cep'];
$rua = $_POST['rua'];
$bairro = $_POST['bairro'];
$cidade = $_POST['cidade'];
$uf = $_POST['uf'];
$numero = $_POST['numero'];
$login = $_POST['login'];
$senha = password_hash($_POST['senha'], PASSWORD_DEFAULT); // senha segura

// SQL para inserir no banco
$sql = "INSERT INTO usuarios 
(nome, data_nascimento, genero, nome_materno, email, telefone, cpf, cep, rua, bairro, cidade, uf, numero, login, senha)
VALUES 
('$nome', '$data', '$genero', '$nome_materno', '$email', '$telefone', '$cpf', '$cep', '$rua', '$bairro', '$cidade', '$uf', '$numero', '$login', '$senha')";

if ($conn->query($sql) === TRUE) {
    echo "<script>alert('Cadastro realizado com sucesso!'); window.location.href='../login/login.php';</script>";
} else {
    echo "Erro ao cadastrar: " . $conn->error;
}

$conn->close();
?>