<?php
    require_once "verificar_sessao.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Regras do trabalho</title>
<style>
    body {
        font-family: Arial, sans-serif;
        margin: 20px;
    }

    h1 {
        color: #333;
    }

    h4 {
        margin-bottom: 10px;
        font-weight: normal;
    }
    span {
        font-weight: bold;
        color: #c20a0a;
    }

</style>
</head>

<body>

<h1>Regras do trabalho</h1>
    <h4> <input type="checkbox" checked> Criar um banco de dados (ao menos 03 tabelas);</h4>
    <h4> <input type="checkbox" checked> O banco de dados deve possuir relacionamentos entre as tabelas;</h4>
    <h4> <input type="checkbox" checked> Deve possuir formulários capazes de inserir registros;</h4>
    <h4> <input type="checkbox"> Todo cadastro deve oferecer uma opção para edição dos registros já cadastrados;</h4>
    <h4> <input type="checkbox"> Ao menos um dos cadastros deve utilizar o campo <span>input type="checkbox"</span> com opções;</h4>
    <h4> <input type="checkbox" checked> Deve possuir ao menos uma página capaz de listar registros;</h4>
    <h4> <input type="checkbox"> Deve possuir opções de pesquisa de registros;</h4>
    <h4> <input type="checkbox" checked> Deve usar SESSION para controlar o acesso ao sistema (via login/senha);</h4>
    <h4> <input type="checkbox" checked> Deve trabalhar com envio de arquivos (foto ou outro que fizer sentido);</h4>
    <h4> <input type="checkbox"> Todo o projeto deve ser estilizado com CSS (Bootstrap, por exemplo);</h4>
    <h4> <input type="checkbox" checked> Deve utilizar Docker;</h4>
    <h4> <input type="checkbox" checked> O repositório deve conter o SQL capaz de criar o banco de dados;</h4>
    <h4> <input type="checkbox" checked> O repositório deve conter o SQL capaz de inserir alguns registros em todas as tabelas;</h4>
    <h4> <input type="checkbox" checked> O banco de dados deve ser criado automaticamente ao executar o comando docker compose up --build</h4>
    <a href="index.php"><button>Voltar</button></a>

</body>

</html>