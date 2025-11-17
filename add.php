<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Adicionar Amigo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-box">
        <h2>Adicionar Novo Amigo</h2>
        <form action="add_action.php" method="post">
            <label for="nome">Nome:</label>
            <input type="text" name="nome" id="nome" required>

            <label for="email">Email:</label>
            <input type="email" name="email" id="email">

            <label for="telefone">Telefone:</label>
            <input type="text" name="telefone" id="telefone">

            <button type="submit">Salvar</button>
            <br><br>
            <a href="list.php" class="btn">Voltar</a>
        </form>
    </div>
</body>
</html>
