<?php
$arquivo = "agendamentos.txt";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $telefone = trim($_POST['telefone']);
    $data = $_POST['data'];
    $hora = $_POST['hora'];
    $assunto = trim($_POST['assunto']);

    $linha = $nome."||".$email."||".$telefone."||".$data."||".$hora."||".$assunto."\n";
    file_put_contents($arquivo, $linha, FILE_APPEND | LOCK_EX);

    header("Location: processar_agendamento.php?sucesso=1");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Agendamento</title>
    <link rel="stylesheet" href="feedback.css">
</head>
<body>
<?php include 'header.php'; ?>

<div class="container">
    <?php if(isset($_GET['sucesso'])): ?>
        <h2>Reunião agendada com sucesso!</h2>
        <a href="agendar.php">Agendar outra reunião</a>
        <a href="ver_agendamentos.php">Ver todos os agendamentos</a>
    <?php else: ?>
        <p>Ocorreu um erro ao processar seu agendamento.</p>
        <a href="agendar.php">Tentar novamente</a>
    <?php endif; ?>
</div>
</body>
</html>
