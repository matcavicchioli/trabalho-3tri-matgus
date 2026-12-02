<?php
require_once "../verificar_sessao.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Produto</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <form action="salvar_produto.php" method="POST" enctype="multipart/form-data">
        <h3>Nome do Produto:</h3>
        <input type="text" id="nome" name="nome"><br><br>

        <h3>Descrição:</h3>
        <textarea id="descricao" name="descricao"></textarea><br><br>

        <h3>Preço:</h3>
        <input type="text" id="preco" name="preco"><br><br>

        <h3>Quantidade em Estoque:</h3>
        <input type="text" name="estoque"><br><br>

        <h3>Foto do produto</h3>
        <input type="file" name="foto"><br><br>

        <input type="submit" value="Cadastrar Produto">
        <a href="../home.php"> Voltar</a>
    </form>
</body>

</html>