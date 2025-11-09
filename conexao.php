<?php
$servidor = "localhost";
$usuario = "root";     // Usuário do seu MySQL
$senha = "";           // Senha do MySQL (deixe vazio se não tiver)
$banco = "aquamind";

$conn = new mysqli($servidor, $usuario, $senha, $banco);

// Testa a conexão
if ($conn->connect_error) {
    die("Erro na conexão com o banco de dados: " . $conn->connect_error);
}
?>