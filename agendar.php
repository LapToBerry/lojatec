<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Agendar Reunião</title>
    <link rel="stylesheet" href="feedback.css">
</head>
<body>
<?php include 'header.php'; ?>

<div class="container">
    <h2>Agendar Reunião</h2>
    <form action="processar_agendamento.php" method="POST">
        <input type="text" name="nome" placeholder="Seu Nome" required>
        <input type="email" name="email" placeholder="Seu Email" required>
        <input type="text" name="telefone" placeholder="Telefone" required>
        <input type="date" name="data" required>
        <input type="time" name="hora" required>
        <textarea name="assunto" rows="4" placeholder="Assunto da reunião" required></textarea>
        <button type="submit">Agendar</button>
    </form>
    <a href="ver_agendamentos.php">Ver todos os agendamentos</a>
</div>
</body>
</html>