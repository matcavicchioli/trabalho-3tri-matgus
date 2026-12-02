<?php
require_once "../verificar_sessao.php";
require_once "../conexao.php";

$sql = "SELECT
            pedido.idpedido,
            cliente.nome AS cliente,
            produto.nome AS produto,
            pedido.quantidade,
            pedido.data_pedido
        FROM pedido
        INNER JOIN cliente
            ON pedido.idcliente = cliente.idcliente
        INNER JOIN produto
            ON pedido.idproduto = produto.idproduto
        ORDER BY pedido.data_pedido DESC";

$resultados = mysqli_query($conexao, $sql);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Lista de Pedidos</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>

    <h2>Pedidos Realizados</h2>

    <table>

        <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>Produto</th>
            <th>Quantidade</th>
            <th>Data do Pedido</th>
        </tr>

        <?php if (mysqli_num_rows($resultados) > 0) { ?>

            <?php while ($pedido = mysqli_fetch_assoc($resultados)) { ?>

                <tr>
                    <td><?php echo $pedido['idpedido']; ?></td>

                    <td>
                        <?php echo htmlspecialchars($pedido['cliente']); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($pedido['produto']); ?>
                    </td>

                    <td><?php echo $pedido['quantidade']; ?></td>

                    <td><?php echo $pedido['data_pedido']; ?></td>
                </tr>

            <?php } ?>

        <?php } else { ?>

            <tr>
                <td colspan="5">Nenhum pedido encontrado.</td>
            </tr>

        <?php } ?>

    </table>

    <br>

    <a href="form_pedido.php">Realizar novo pedido</a>
    <br><br>
    <a href="../home.php">Voltar</a>

</body>
</html>
