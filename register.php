<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") 
{
    $email = trim($_POST["email"]);
    $senha = trim($_POST["senha"]);

    // 1. GERAÇÃO DO HASH DE SEGURANÇA (A MELHOR PRÁTICA)
    $senha_hash = password_hash($senha, PASSWORD_DEFAULT); 
    
    // 2. TENTATIVA DE INSERÇÃO
    // ATENÇÃO: Verifique se o nome da sua coluna de senha no DB é 'senha' ou 'password'
    $stmt = $conn->prepare("INSERT INTO usuarios (email, senha) VALUES (?, ?)");
    
    // O tipo 's' para a senha agora se refere ao hash gerado
    $stmt->bind_param("ss", $email, $senha_hash); 

    if ($stmt->execute()) {
        header("Location: login.php?cadastro_sucesso=1");
        exit();
    } else {
        // Se houver erro, mostre o erro real do banco de dados (apenas para debug!)
        $erro = "Erro ao registrar: " . $conn->error;
    }
}
?>
            <!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Criar Conta - CRUD</title>
    <link rel="stylesheet" href="css/style.css"> 
</head>
<body>

    <header>Sistema CRUD da Gabi</header>

    <div class="container">

        <h1>Criar Conta</h1>

        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
          <input type="email" name="email" placeholder="E-mail" required>
          <input type="password" name="senha" placeholder="Senha" required>
          <button type="submit">Cadastrar</button>
       </form>

        <p>
            Já possui conta? <a href="login.php" class="btn">Entrar</a>
        </p>

        <div style="margin-top: 20px;">
            <a href="index.php">Voltar à Página Inicial</a> | 
            <a href="sobre.php">Sobre o Sistema</a>
        </div>
        
    </div> </body>
</html>
