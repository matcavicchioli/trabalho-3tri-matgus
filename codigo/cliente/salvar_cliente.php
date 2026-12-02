<?php
require_once "../verificar_sessao.php";
require_once "../conexao.php";

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: form_cliente.php");
    exit;
}

$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');
$cidade = trim($_POST['cidade'] ?? '');

if ($nome == '' || $email == '' || $cidade == '') {
    die("Preencha todos os campos. <a href='form_cliente.php'>Voltar</a>");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("E-mail inválido. <a href='form_cliente.php'>Voltar</a>");
}

$sql = "INSERT INTO cliente (nome, email, cidade)
        VALUES (?, ?, ?)";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param(
    $comando,
    "sss",
    $nome,
    $email,
    $cidade
);

if (mysqli_stmt_execute($comando)) {

    echo "Cliente cadastrado com sucesso!";

    echo "<br><br>";

    echo "<a href='form_cliente.php'>Cadastrar outro cliente</a>";

    echo "<br><br>";

    echo "<a href='lista_cliente.php'>Consultar clientes</a>";

} else {

    echo "Erro ao cadastrar cliente: " . mysqli_error($conexao);

}
?>