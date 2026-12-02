
<?php
require_once "../verificar_sessao.php";
require_once "../conexao.php";

$sql_clientes = "SELECT idcliente, nome FROM cliente ORDER BY nome";
$clientes = mysqli_query($conexao, $sql_clientes);

$sql_produtos = "SELECT idproduto, nome, preco, estoque FROM produto ORDER BY nome";
$produtos = mysqli_query($conexao, $sql_produtos);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Realizar Pedido</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>

    <h2>Realizar Pedido</h2>

    <form action="salvar_pedido.php" method="POST">

        <h3>Cliente:</h3>

        <select name="idcliente" required>
            <option value="">Selecione um cliente</option>

            <?php while ($cliente = mysqli_fetch_assoc($clientes)) { ?>
                <option value="<?php echo $cliente['idcliente']; ?>">
                    <?php echo htmlspecialchars($cliente['nome']); ?>
                </option>
            <?php } ?>

        </select>

        <h3>Produto:</h3>

        <select name="idproduto" required>
            <option value="">Selecione um produto</option>

            <?php while ($produto = mysqli_fetch_assoc($produtos)) { ?>

                <?php if ($produto['estoque'] > 0) { ?>

                    <option value="<?php echo $produto['idproduto']; ?>">
                        <?php
                        echo htmlspecialchars($produto['nome']);
                        echo " | R$ " . number_format($produto['preco'], 2, ',', '.');
                        echo " | Estoque: " . $produto['estoque'];
                        ?>
                    </option>

                <?php } ?>

            <?php } ?>

        </select>

        <h3>Quantidade:</h3>
        <input type="number" name="quantidade" min="1" required>

        <br><br>

        <input type="submit" value="Realizar Pedido">

    </form>

    <a href="lista_pedido.php">Consultar pedidos</a>
    <br><br>
    <a href="../home.php">Voltar</a>

</body>
</html>
