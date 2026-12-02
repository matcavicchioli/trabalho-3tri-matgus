<?php
require_once "../verificar_sessao.php";
require_once "../conexao.php";

if (isset($_POST['atualizar'])) {

    $id = $_POST['idproduto'];
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $preco = $_POST['preco'];
    $estoque = $_POST['estoque'];

    if (!empty($_FILES['foto']['name'])) { //esse empty() foi recomendado pelo chat, mas eu entendi pra q ele serve

        $nome_arquivo = $_FILES['foto']['name'];
        $caminho_temporario = $_FILES['foto']['tmp_name'];

        $extensao = pathinfo($nome_arquivo, PATHINFO_EXTENSION);
        $novo_nome = uniqid() . "." . $extensao;

        $caminho_destino = "imagem_produto/" . $novo_nome;

        move_uploaded_file($caminho_temporario, $caminho_destino);

        $sql = "UPDATE produto SET nome=?, descricao=?, preco=?, estoque=?, foto=? WHERE idproduto=?";

        $comando = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param($comando, "ssdisi", $nome, $descricao, $preco, $estoque, $novo_nome, $id);

    } else {

        $sql = "UPDATE produto SET nome=?, descricao=?, preco=?, estoque=? WHERE idproduto=?";

        $comando = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param($comando, "ssdii", $nome, $descricao, $preco, $estoque, $id);
    }

    mysqli_stmt_execute($comando);

    header("Location: lista_produto.php");
    exit;
}

$id = $_GET['id'];

$sql = "SELECT * FROM produto WHERE idproduto=?";
$comando = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($comando, "i", $id);
mysqli_stmt_execute($comando);

$resultado = mysqli_stmt_get_result($comando);
$produto = mysqli_fetch_assoc($resultado);

if (!$produto) {
    die("Produto não encontrado.");
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Editar Produto</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>

    <h2>Editar Produto</h2>

    <form action="editar_produto.php" method="POST" enctype="multipart/form-data">

        <input type="hidden" name="idproduto" value="<?php echo $produto['idproduto']; ?>">

        <h3>Nome do Produto:</h3>
        <input type="text" name="nome" value="<?php echo htmlspecialchars($produto['nome']); ?>">

        <h3>Descrição:</h3>
        <textarea name="descricao"><?php echo htmlspecialchars($produto['descricao'] ?? ''); ?></textarea> 
        <!-- esse ?? '' foi recomendado pelo chat, ele verifica se ta vazio, se tiver ele retorna uma string vazia, se n ele ignora e retorna o valor normal, evita erro -->
        <h3>Preço:</h3>
        <input type="text" name="preco" value="<?php echo $produto['preco']; ?>">

        <h3>Quantidade em Estoque:</h3>
        <input type="number" name="estoque" value="<?php echo $produto['estoque']; ?>">

        <h3>Foto atual:</h3>

        <?php if (!empty($produto['foto'])) { ?>
            <img src="imagem_produto/<?php echo htmlspecialchars($produto['foto']); ?>" width="100">
        <?php } ?>

        <h3>Alterar foto:</h3>
        <input type="file" name="foto">

        <br><br>

        <input type="submit" name="atualizar" value="Salvar Alterações">

    </form>

    <br>

    <a href="lista_produto.php">Voltar</a>

</body>

</html>