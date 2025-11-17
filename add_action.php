<?php

include('config.php');

$nome = $_POST['nome'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];

$sql = "INSERT INTO amigos (nome, email, telefone) VALUES ('$nome', '$email', '$telefone')";

if ($conn->query($sql) === TRUE) {
    header("Location: list.php");
    exit;
} else {
    echo "Erro ao cadastrar: " . $conn->error;
}

$conn->close();
?>