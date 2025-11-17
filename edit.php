<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

include "config.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM amigos WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $amigo = $stmt->get_result()->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = intval($_POST['id']);
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $telefone = trim($_POST['telefone']);
    $data_nascimento = trim($_POST['data_nascimento']);

    $stmt = $conn->prepare("UPDATE amigos SET nome=?, email=?, telefone=?, data_nascimento=? WHERE id=?");
    $stmt->bind_param("ssssi", $nome, $email, $telefone, $data_nascimento, $id);
    $stmt->execute();

    header("Location: list.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Amigo</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<header>Sistema CRUD da Gabi</header>

<nav>
    <a href="index.php">Início</a>
    <a href="list.php">Lista</a>
    <a href="sobre.php">Sobre</a>
    <a href="logout.php">Sair</a>
</nav>

<div class="container">
    <h1>Editar Amigo</h1>

    <form method="POST">
        <input type="hidden" name="id" value="<?= $amigo['id'] ?>">

        <input type="text" name="nome" value="<?= htmlspecialchars($amigo['nome']) ?>" required>
        <input type="email" name="email" value="<?= htmlspecialchars($amigo['email']) ?>" required>
        <input type="text" name="telefone" value="<?= htmlspecialchars($amigo['telefone']) ?>">
        <input type="date" name="data_nascimento" value="<?= htmlspecialchars($amigo['data_nascimento']) ?>">

        <button type="submit" class="btn-add">Salvar Alterações</button>
    </form>

    <a href="list.php" class="btn-voltar">Voltar</a>
</div>

</body>
</html>
