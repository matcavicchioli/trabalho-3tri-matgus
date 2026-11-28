<?php
require_once "../conexao.php";

$nome = $_POST['nome'];
$preco = $_POST['preco'];
$estoque = $_POST['estoque'];
$descricao = $_POST['descricao'];

$nome_arquivo = $_FILES['foto']['name'];
$caminho_temporario = $_FILES['foto']['tmp_name'];

$extensao = pathinfo($nome_arquivo, PATHINFO_EXTENSION);

$novo_nome = uniqid() . "." . $extensao;

$caminho_destino = "imagem_produto/" . $novo_nome;

move_uploaded_file($caminho_temporario, $caminho_destino);

$sql = "INSERT INTO produto (nome, preco, estoque, descricao, foto) VALUES (?, ?, ?, ?, ?)";
$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "sssss", $nome, $preco, $estoque, $descricao, $novo_nome);
mysqli_stmt_execute($comando);

header("Location: ../home.php");
?>