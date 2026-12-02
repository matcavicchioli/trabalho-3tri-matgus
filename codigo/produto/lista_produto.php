<?php
    require_once "../verificar_sessao.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <h2>Lista de produtos</h2>

    <table>
        <tr>
            <td>identificador</td>
            <td>foto</td>
            <td>nome do produto</td>
            <td>descricao</td>
            <td>preço</td>            
            <td>estoque</td>
            <td>ação</td>
        </tr>
        <?php
        require_once "../conexao.php";
        
        $sql = "SELECT * FROM produto";
        
        $resultados = mysqli_query($conexao, $sql);
        
        //fatia os resultados em linhas (1 por 1)
        while ($linha = mysqli_fetch_array($resultados)) {
            $id_produto = $linha['idproduto'];
            $nome = $linha['nome'];
            $descricao = $linha['descricao'];
            $preco = $linha['preco'];
            $estoque = $linha['estoque'];
            $foto = $linha['foto'];


            echo "<tr>";
            echo "<td>$id_produto</td>";
            echo "<td><img src='$foto' width='100'></td>";
            echo "<td>$nome</td>";
            echo "<td>$descricao</td>";
            echo "<td>$preco</td>";
            echo "<td>$estoque</td>";

            echo "<td><a href='editar_produto.php?id=$id_produto'>Editar</a></td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>