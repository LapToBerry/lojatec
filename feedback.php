<?php include 'header.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Feedback de Produto</title>
    <link rel="stylesheet" href="feedback.css">
</head>
<body>
<div class="container">
    <h2>Feedback do Produto</h2>
    <form action="processar_feedback.php" method="POST">
        <input type="text" name="produto" placeholder="Nome do Produto" required>
        <select name="nota" required>
            <option value="">Escolha a Nota</option>
            <option value="1">1 ⭐</option>
            <option value="2">2 ⭐</option>
            <option value="3">3 ⭐</option>
            <option value="4">4 ⭐</option>
            <option value="5">5 ⭐</option>
        </select>
        <textarea name="comentario" rows="5" placeholder="Seu comentário" required></textarea>
        <button type="submit">Enviar Feedback</button>
    </form>
    <a href="ver_feedbacks.php">Ver todos os feedbacks</a>
</div>
</body>
</html>