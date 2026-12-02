<?php
    require_once "verificar_sessao.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
    <h1>Produtos</h1>
    <a href="produto/form_produto.php"><button>Cadastrar Produto</button></a> <br><br>
    <a href="produto/lista_produto.php"><button>Lista de Produtos</button></a> <br><br>
    <h1>Pedidos</h1>
    <a href="pedido/form_pedido.php"><button>Cadastrar Pedido</button></a> <br><br>
    <a href="pedido/lista_pedido.php"><button>Lista de Pedidos</button></a> <br><br>
    <a href="regras.php" target="_blank">Regras do trabalho</a> <br><br>
    <a href="deslogar.php">Deslogar</a>
    <h1>Clientes</h1>
    <a href="cliente/form_cliente.php"><button>Cadastrar Cliente</button></a> <br><br>
    <a href="cliente/lista_cliente.php"><button>Lista de Clientes</button></a> <br><br>
</body>
</html>
