<?php
require_once "../verificar_sessao.php";
require_once "../conexao.php";

$busca = trim($_GET['busca'] ?? '');

if ($busca != '') {

    $termo = "%" . $busca . "%";

    $sql = "SELECT * FROM cliente
            WHERE nome LIKE ?
            OR email LIKE ?
            OR cidade LIKE ?";

    $comando = mysqli_prepare($conexao, $sql);

    mysqli_stmt_bind_param(
        $comando,
        "sss",
        $termo,
        $termo,
        $termo
    );

    mysqli_stmt_execute($comando);

    $resultados = mysqli_stmt_get_result($comando);

} else {

    $sql = "SELECT * FROM cliente ORDER BY nome";

    $resultados = mysqli_query($conexao, $sql);

}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Clientes</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>

    <h2>Lista de Clientes</h2>

    <form action="lista_cliente.php" method="GET">

        <input
            type="text"
            name="busca"
            placeholder="Pesquisar cliente..."
            value="<?php echo htmlspecialchars($busca); ?>"
        >

        <input type="submit" value="Pesquisar">

        <a href="lista_cliente.php">Limpar pesquisa</a>

        <a href="form_cliente.php">Voltar ao cadastro</a>

    </form>

    <br>

    <table border="1">

        <tr>
            <th>Identificador</th>
            <th>Nome</th>
            <th>E-mail</th>
            <th>Cidade</th>
        </tr>

        <?php

        if (mysqli_num_rows($resultados) > 0) {

            while ($linha = mysqli_fetch_assoc($resultados)) {

                $idcliente = $linha['idcliente'];
                $nome = $linha['nome'];
                $email = $linha['email'];
                $cidade = $linha['cidade'];

                echo "<tr>";

                echo "<td>$idcliente</td>";

                echo "<td>" . htmlspecialchars($nome) . "</td>";

                echo "<td>" . htmlspecialchars($email) . "</td>";

                echo "<td>" . htmlspecialchars($cidade) . "</td>";

                echo "</tr>";

            }

        } else {

            echo "<tr>";
            echo "<td colspan='4'>Nenhum cliente encontrado.</td>";
            echo "</tr>";

        }

        ?>

    </table>

    <br>

    <a href="../home.php">Voltar ao início</a>

</body>
</html>