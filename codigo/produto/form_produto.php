<?php
    require_once "verificar_sessao.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Produto</title>
</head>
<body>
    <form action="salvar_produto.php" method="POST" enctype="multipart/form-data">
        <h6>Nome do Produto:</h6>
        <input type="text" id="nome" name="nome"><br><br>

        <h6>Descrição:</h6>
        <textarea id="descricao" name="descricao"></textarea><br><br>

        <h6>Preço:</h6>
        <input type="number" id="preco" name="preco"><br><br>

        <h6>Quantidade em Estoque:</h6>
        <input type="number" id="quantidade" name="quantidade"><br><br>

        <h6>Foto do produto</h6>
        <input type="file" name="foto"><br><br>

        <input type="submit" value="Cadastrar Produto">
    </form>
</body>
</html>