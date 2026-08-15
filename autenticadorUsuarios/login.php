<?php

session_start();

$usuario = $_POST['usuario'];
$senha = $_POST['senha'];

if ($usuario == "usuario01" && $senha == "123") {

    $_SESSION['usuario'] = "usuario01";

    ?>

    <!DOCTYPE html>
    <html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <title>Usuário 01</title>
    </head>
    <body>

        <h1>Olá, Usuário 01!</h1>

        <p>Bem-vindo à sua página pessoal.</p>

        <p>Este é o conteúdo exclusivo do Usuário 01.</p>

        <!-- Substitua pela foto que você tiver -->
        <img src="usuario01.jpg" width="200">

        <br><br>

        <a href="sair.php">Encerrar sessão</a>

    </body>
    </html>

    <?php

} elseif ($usuario == "usuario02" && $senha == "456") {

    $_SESSION['usuario'] = "usuario02";

    ?>

    <!DOCTYPE html>
    <html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <title>Usuário 02</title>
    </head>
    <body>

        <h1>Olá, Usuário 02!</h1>

        <p>Bem-vindo à sua página pessoal.</p>

        <p>Este é o conteúdo exclusivo do Usuário 02.</p>

        <!-- Substitua pela foto que você tiver -->
        <img src="usuario02.jpg" width="200">

        <br><br>

        <a href="sair.php">Encerrar sessão</a>

    </body>
    </html>

    <?php

} else {

    echo "<h1>Usuário invalido</h1>";
    echo "<a href='index.php'>Voltar para o login</a>";

}

?>