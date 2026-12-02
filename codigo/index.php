<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="verifica_login.php" method="post">
        Nome <br>
        <input type="text" name="nome"> <br><br>
        Senha: <br>
        <input type="text" name="senha"> <br><br>

        <input type="submit" value="Logar">

        <a href="cad_usuario.php">Não tem conta? Crie agora!</a>
    </form>
</body>
</html>