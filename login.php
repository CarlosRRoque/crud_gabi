<?php
session_start();
include "config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $senha = trim($_POST["senha"]);

    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE email=? AND senha=?");
    $stmt->bind_param("ss", $email, $senha);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $_SESSION["email"] = $email;
        header("Location: list.php");
        exit();
    } else {
        $erro = "E-mail ou senha incorretos!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - CRUD</title>
    <link rel="stylesheet" href="css/style.css"> 
</head>
<body>

    <header>Sistema CRUD da Gabi</header>

    <div class="container">

        <h1>Login</h1>

        <form method="post" action="login_action.php">
            <input type="email" name="email" placeholder="E-mail" required>
            <input type="password" name="senha" placeholder="Senha" required>
            <button type="submit">Entrar</button>
        </form>

        <p>
            Não tem conta? <a href="register.php">Cadastre-se</a>
        </p>

        <div style="margin-top: 20px;">
            <a href="index.php">Voltar à Página Inicial</a> | 
            <a href="sobre.php">Sobre o Sistema</a>
        </div>
        
    </div> </body>
</html>