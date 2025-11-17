<?php
// Inicia a sessão
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

// Inclui o arquivo de configuração e conexão com o banco de dados
include "config.php";

// ===================================
// LÓGICA DE ADICIONAR AMIGO
// ===================================
if (isset($_POST['add'])) {
    // Coleta e limpa os dados do formulário
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $telefone = trim($_POST['telefone']);
    $data_nascimento = trim($_POST['data_nascimento']);

    // Verifica se os campos obrigatórios não estão vazios
    if (!empty($nome) && !empty($email)) {
        // Prepared statement (mais seguro para evitar SQL Injection)
        $stmt = $conn->prepare("INSERT INTO amigos (nome, email, telefone, data_nascimento) VALUES (?, ?, ?, ?)");
        // "ssss" indica que todos os parâmetros são strings
        $stmt->bind_param("ssss", $nome, $email, $telefone, $data_nascimento);

        if ($stmt->execute()) {
            // Redireciona para atualizar a lista e evitar reenvio do formulário
            header("Location: list.php");
            exit();
        } else {
            $erro_add = "Erro ao adicionar amigo: " . $conn->error;
        }
    } else {
        $erro_add = "Nome e Email são obrigatórios.";
    }
}

// ===================================
// LÓGICA DE BUSCAR AMIGOS
// ===================================
// Consulta todos os amigos ordenados por ID para exibir na tabela
$result = $conn->query("SELECT * FROM amigos ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Amigos</title>
    <link rel="stylesheet" href="css/style.css"> 
</head>
<body>

    <div class="usuario-logado">
        Logado como: <strong><?php echo $_SESSION["email"]; ?></strong>
        <a href="logout.php" class="logout-btn">Sair</a>
    </div>
    
<header>Sistema CRUD da Gabi</header>

<nav>
    <a href="index.php">Início</a>
    <a href="list.php">Lista de Amigos</a>
    <a href="sobre.php">Sobre</a>
    <a href="logout.php">Sair</a>
</nav>

<div class="container">

    <h1>Lista de Amigos</h1>

    <?php if (isset($erro_add)) echo "<p class='erro'>$erro_add</p>"; ?>

    <table class="styled-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Email</th>
                <th>Telefone</th>
                <th>Nascimento</th>
                <th>Ações</th>
            </tr>
        </thead>

        <tbody>
        <?php 
        // Verifica se há resultados antes de iterar
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) { 
        ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['nome']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= htmlspecialchars($row['telefone']) ?></td>
                <td><?= htmlspecialchars($row['data_nascimento']) ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['id'] ?>" class="btn">Editar</a>
                    <a href="delete.php?id=<?= $row['id'] ?>" class="btn-danger"
                       onclick="return confirm('Deseja excluir este amigo?')">Excluir</a>
                </td>
            </tr>
        <?php 
            }
        } else {
            echo "<tr><td colspan='6'>Nenhum amigo cadastrado ainda.</td></tr>";
        }
        ?>
        </tbody>
    </table>

    <h3>Adicionar Novo Amigo</h3>

    <form method="post" class="form-inline">
        <input type="text" name="nome" placeholder="Nome completo" required>
        <input type="email" name="email" placeholder="E-mail" required>
        <input type="text" name="telefone" placeholder="Telefone (opcional)">
        <input type="date" name="data_nascimento">
        <button type="submit" name="add">Salvar Amigo</button>
    </form>
</div>

</body>
</html>
