<?php
require_once "../verificar_sessao.php";
require_once "../conexao.php";

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: form_pedido.php");
    exit;
}

$idcliente = filter_input(INPUT_POST, 'idcliente', FILTER_VALIDATE_INT);
$idproduto = filter_input(INPUT_POST, 'idproduto', FILTER_VALIDATE_INT);
$quantidade = filter_input(INPUT_POST, 'quantidade', FILTER_VALIDATE_INT);

if (!$idcliente || !$idproduto || !$quantidade || $quantidade < 1) {
    die("Dados inválidos. <a href='form_pedido.php'>Voltar</a>");
}

// Verifica se o cliente existe
$sql = "SELECT idcliente FROM cliente WHERE idcliente = ?";
$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "i", $idcliente);
mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);

if (!mysqli_fetch_assoc($resultado)) {
    die("Cliente não encontrado.");
}

// Verifica se o produto existe e possui estoque suficiente
$sql = "SELECT estoque FROM produto WHERE idproduto = ?";
$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "i", $idproduto);
mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);
$produto = mysqli_fetch_assoc($resultado);

if (!$produto) {
    die("Produto não encontrado.");
}

if ($produto['estoque'] < $quantidade) {
    die("Estoque insuficiente. <a href='form_pedido.php'>Voltar</a>");
}

// Insere somente na tabela pedido
$sql = "INSERT INTO pedido
        (idproduto, idcliente, quantidade, data_pedido)
        VALUES (?, ?, ?, NOW())";

$comando = mysqli_prepare($conexao, $sql);

mysqli_stmt_bind_param(
    $comando,
    "iii",
    $idproduto,
    $idcliente,
    $quantidade
);

if (mysqli_stmt_execute($comando)) {

    echo "Pedido realizado com sucesso!";
    echo "<br><br>";
    echo "<a href='form_pedido.php'>Realizar outro pedido</a>";
    echo "<br><br>";
    echo "<a href='lista_pedido.php'>Consultar pedidos</a>";

} else {

    echo "Erro ao realizar pedido: " . mysqli_error($conexao);

}
?>
