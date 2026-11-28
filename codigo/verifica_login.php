<?php
require_once "conexao.php";

$nome = $_POST['nome'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM usuario WHERE nome = ?";
$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param($comando, "s", $nome);
mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);

$quantidade = mysqli_num_rows($resultado);

if ($quantidade == 1) {
    $usuario = mysqli_fetch_array($resultado);
    $senha_banco = $usuario['senha'];

    if (password_verify($senha, $senha_banco)) {
        session_start();
        $_SESSION['nome'] = $usuario['nome'];
        $_SESSION['idusuario'] = $usuario['idusuario'];
        header("Location: home.php");
    } else {
        header("Location: index.php");
    }
} else {
    header("Location: index.php");
}
?>