<?php
require_once "../verificar_sessao.php";
require_once "../conexao.php";

$busca = trim($_GET['busca'] ?? '');

if ($busca != '') {

    $termo = "%" . $busca . "%";

    $sql = "SELECT * FROM produto WHERE nome LIKE ? OR descricao LIKE ?";

    $comando = mysqli_prepare($conexao, $sql);

    mysqli_stmt_bind_param($comando, "ss", $termo, $termo);

    mysqli_stmt_execute($comando);

    $resultados = mysqli_stmt_get_result($comando);

} else {

    $sql = "SELECT * FROM produto";

    $resultados = mysqli_query($conexao, $sql);
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de produtos</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>

    <h2>Lista de produtos</h2>

    <form action="lista_produto.php" method="GET">

        <input
            type="text"
            name="busca"
            placeholder="Pesquisar produto..."
            value="<?php echo htmlspecialchars($busca); ?>"
        >

        <input type="submit" value="Pesquisar">

        <a href="lista_produto.php">Limpar pesquisa</a>
        <a href="form_produto.php"> Voltar ao cadastro</a>

    </form>

    <br>

    <table border="1">

        <tr>
            <th>Identificador</th>
            <th>Foto</th>
            <th>Nome do produto</th>
            <th>Descrição</th>
            <th>Preço</th>
            <th>Estoque</th>
            <th>Ação</th>
        </tr>

        <?php

        if (mysqli_num_rows($resultados) > 0) {

            while ($linha = mysqli_fetch_assoc($resultados)) {

                $id_produto = $linha['idproduto'];
                $nome = $linha['nome'];
                $descricao = $linha['descricao'] ?? '';
                $preco = $linha['preco'];
                $estoque = $linha['estoque'];
                $foto = $linha['foto'];

                echo "<tr>";

                echo "<td>$id_produto</td>";

                echo "<td>";

                if (!empty($foto)) {
                    echo "<img src='imagem_produto/" . htmlspecialchars($foto) . "' width='100'>";
                }

                echo "</td>";

                echo "<td>" . htmlspecialchars($nome) . "</td>";
                echo "<td>" . htmlspecialchars($descricao) . "</td>";
                echo "<td>$preco</td>";
                echo "<td>$estoque</td>";

                echo "<td><a href='editar_produto.php?id=$id_produto'>Editar</a></td>";

                echo "</tr>";
            }

        } else {

            echo "<tr>";
            echo "<td colspan='7'>Nenhum produto encontrado.</td>";
            echo "</tr>";

        }

        ?>

    </table>

</body>
</html>
