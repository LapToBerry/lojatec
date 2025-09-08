<?php include 'header.php';
$produto = htmlspecialchars($_POST['produto']);
$nota = htmlspecialchars($_POST['nota']);
$comentario = htmlspecialchars($_POST['comentario']);

// Monta a linha do feedback
$linha = $produto . "||" . $nota . "||" . str_replace(array("\r","\n"), ' ', $comentario) . "\n";

// Salva no arquivo feedbacks.txt
file_put_contents("feedbacks.txt", $linha, FILE_APPEND);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Feedback Recebido</title>
    <link rel="stylesheet" href="feedback.css">
</head>
<body>
<div class="container">
    <h2>Obrigado pelo seu feedback!</h2>
    <p><strong>Produto:</strong> <?php echo $produto; ?></p>
    <p><strong>Nota:</strong> <?php echo $nota; ?> ⭐</p>
    <p><strong>Comentário:</strong></p>
    <div class="comentario"><?php echo nl2br($comentario); ?></div>
    <a href="feedback.php">Enviar outro feedback</a>
    <br>
    <a href="ver_feedbacks.php">Ver todos os feedbacks</a>
</div>
</body>
</html>