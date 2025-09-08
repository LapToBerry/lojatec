<?php include 'header.php';
$arquivo = "feedbacks.txt";
$feedbacks = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apagar'])) {
    // Apaga todo o conteúdo do arquivo
    file_put_contents($arquivo, '');
}

// Carrega os feedbacks
if(file_exists($arquivo)) {
    $linhas = file($arquivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach($linhas as $linha) {
        $partes = explode("||", $linha);
        if(count($partes) == 3) {
            $feedbacks[] = [
                'produto' => $partes[0],
                'nota' => $partes[1],
                'comentario' => $partes[2]
            ];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Todos os Feedbacks</title>
    <link rel="stylesheet" href="feedback.css">
</head>
<body class="ver_feedbacks">
<h2>Todos os Feedbacks</h2>

<?php if(count($feedbacks) == 0): ?>
    <p style="text-align:center;">Nenhum feedback enviado ainda.</p>
<?php else: ?>
    <?php foreach($feedbacks as $f): ?>
        <div class="feedback">
            <p><strong>Produto:</strong> <?php echo htmlspecialchars($f['produto']); ?></p>
            <p><strong>Nota:</strong> <?php echo htmlspecialchars($f['nota']); ?> ⭐</p>
            <div class="comentario"><?php echo htmlspecialchars($f['comentario']); ?></div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
<form method="POST" style="text-align:center; margin-top:20px;">
    <button type="submit" name="apagar" onclick="return confirm('Tem certeza que deseja apagar todos os feedbacks?');">Apagar todos os feedbacks</button>
</form>

<a href="feedback.php">Voltar para enviar feedback</a>
</body>
</html>