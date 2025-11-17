<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

include "config.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("DELETE FROM amigos WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

header("Location: list.php");
exit();
?>

