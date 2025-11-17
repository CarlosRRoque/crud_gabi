<?php
session_start();
include "config.php";

$email = $_POST['email'];
$senha = $_POST['senha'];

// 1. BUSCAR O USUÁRIO E O HASH DA SENHA (Prepared Statement para segurança)
$stmt = $conn->prepare("SELECT senha FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $hash_armazenado = $row['senha'];

    // 2. VERIFICAR A SENHA (Usando o hash_verify para comparar o hash com a senha digitada)
    if (password_verify($senha, $hash_armazenado)) {
        // Login VÁLIDO
        $_SESSION['email'] = $email;
        header("Location: list.php");
        exit();
    }
}

// Se o loop não encontrar o usuário ou a senha for inválida
echo "<p>Login inválido. <a href='login.php'>Tentar novamente</a></p>";
?>