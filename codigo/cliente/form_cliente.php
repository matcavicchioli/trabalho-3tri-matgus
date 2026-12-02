<?php
require_once "../verificar_sessao.php";
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Cliente</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>

    <h2>Cadastro de Cliente</h2>

    <form action="salvar_cliente.php" method="POST">

        <h3>Nome:</h3>
        <input type="text" name="nome" maxlength="50" required>

        <h3>E-mail:</h3>
        <input type="email" name="email" maxlength="100" required>

        <h3>Cidade:</h3>
        <input type="text" name="cidade" maxlength="100" required>

        <br><br>

        <input type="submit" value="Cadastrar Cliente">

    </form>

    <br>

    <a href="lista_cliente.php">Consultar clientes</a>

    <br><br>

    <a href="../home.php">Voltar</a>

</body>
</html>