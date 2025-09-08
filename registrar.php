<?php
session_start();
include("conexao.php"); // Arquivo de conexão com o banco

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $telefone = $_POST['telefone'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    // Verifica se o email já existe
    $check = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
    if (!$check) die("Erro no prepare SELECT: " . $conn->error);

    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result(); // Compatível com qualquer PHP

    if ($check->num_rows > 0) {
        $mensagem = "Este email já está cadastrado!";
    } else {
        // Insere usuário no banco
        $stmt = $conn->prepare("INSERT INTO usuarios (nome, email, telefone, senha) VALUES (?, ?, ?, ?)");
        if (!$stmt) die("Erro no prepare INSERT: " . $conn->error);

        $stmt->bind_param("ssss", $nome, $email, $telefone, $senha);

        if ($stmt->execute()) {
            // Recupera o id do usuário inserido
            $user_id = $stmt->insert_id;
            $_SESSION['id'] = $user_id;
            $_SESSION['nome'] = $nome;

            // Redireciona para homepage.php
            header("Location: homepage.php");
            exit;
        } else {
            $mensagem = "Erro ao cadastrar: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Registrar</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
<div class="container">
    <h2>Cadastro de Usuário</h2>

    <?php if ($mensagem != "") echo "<p class='mensagem'>$mensagem</p>"; ?>

    <form method="POST">
        <input type="text" name="nome" placeholder="Nome" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="telefone" placeholder="Telefone">
        <input type="password" name="senha" placeholder="Senha" required>
        <button type="submit">Cadastrar</button>
    </form>

    <p class="login">Já tem uma conta? <a href="login.php">Faça login</a></p>
</div>
</body>
</html>