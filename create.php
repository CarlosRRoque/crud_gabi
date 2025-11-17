<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

include "config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST["nome"]);
    $telefone = trim($_POST["telefone"]);
    $email = trim($_POST["email"]);

    $stmt = $conn->prepare("INSERT INTO amigos (nome, telefone, email) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nome, $telefone, $email);

    if ($stmt->execute()) {
        header("Location: list.php");
        exit();
    } else {
        $erro = "Erro ao adicionar amigo!";
    }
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

<div class="container-login">
    <h1>Adicionar Amigo</h1>

    <?php if (!empty($erro)) echo "<p class='erro'>$erro</p>"; ?>

    <form method="POST">
        <input type="text" name="nome" placeholder="Nome" required>
        <input type="text" name="telefone" placeholder="Telefone" required>
        <input type="email" name="email" placeholder="E-mail" required>
        <button type="submit">Salvar</button>
    </form>

    <p><a href="list.php">⬅ Voltar</a></p>
</div>

</body>
</html>