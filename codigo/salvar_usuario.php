<?php
require_once "conexao.php";

$nome = $_POST['nome'];
$senha = $_POST['senha'];

$senha_nova = password_hash($senha, PASSWORD_DEFAULT);

$sql = "INSERT INTO usuario (nome, senha) VALUES ('$nome', '$senha_nova')";

$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "ss", $nome, $senha_nova);
mysqli_stmt_execute($comando);

header("Location: index.php");
?>