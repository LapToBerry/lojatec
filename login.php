<?php
session_start();
include("conexao.php"); // Arquivo de conexão com o banco

$mensagem_usuario = ""; // Mensagem de erro ou sucesso

// Login de usuário normal
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $stmt = $conn->prepare("SELECT id, nome, senha FROM usuarios WHERE email = ?");
    if (!$stmt) die("Erro no prepare SELECT usuario: " . $conn->error);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $nome, $hash_senha);
        $stmt->fetch();
        if (password_verify($senha, $hash_senha)) {
            $_SESSION['id'] = $id;
            $_SESSION['nome'] = $nome;
            $_SESSION['tipo'] = 'usuario';
            header("Location: homepage.php");
            exit;
        } else {
            $mensagem_usuario = "Senha incorreta!";
        }
    } else {
        $mensagem_usuario = "Usuário não encontrado!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="login.css">
    <title>Login</title>
</head>
<body>
<div class="container">
    <h2>Login de Usuário</h2>
    <?php if($mensagem_usuario != "") echo "<p class='mensagem'>$mensagem_usuario</p>"; ?>
    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="senha" placeholder="Senha" required>
        <button type="submit">Entrar</button>
    </form>
    <p class="cadastro">Não tem uma conta? <a href="registrar.php">Cadastre-se</a></p>
    <p class="cadastro" style="margin-top:10px;">
    <p class="cadastro"><a href="logins.php">Ver logins cadastrados</a></p>
    </p>
</div>
</body>
</html>