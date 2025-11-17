<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sobre o Sistema</title>
    <link rel="stylesheet" href="css/style.css"> 
</head>
<body>

<header>Sistema CRUD da Gabi</header>

<nav>
    <a href="index.php">Início</a>
    <a href="list.php">Lista de Amigos</a>
    <a href="sobre.php">Sobre</a>
    <a href="logout.php">Sair</a>
</nav>

<div class="container">

    <h1>Sobre o Sistema</h1>
    <p><strong>Desenvolvedor:</strong> Carlos Rogerio Roque</p>
    <p><strong>Ano:</strong> 2025</p>
    <p>
        Este projeto foi desenvolvido para demonstrar um sistema CRUD completo,
        incluindo login, cadastro, edição e exclusão de amigos.
    </p>

    <a href="index.php" class="btn">Voltar ao início</a>

</div>

</body>
</html>