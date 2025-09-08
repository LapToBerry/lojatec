<?php
$arquivo = "agendamentos.txt";
$agendamentos = [];

if(file_exists($arquivo)) {
    $linhas = file($arquivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach($linhas as $linha) {
        $partes = explode("||", $linha);
        if(count($partes) == 6) {
            $agendamentos[] = [
                'nome' => $partes[0],
                'email' => $partes[1],
                'telefone' => $partes[2],
                'data' => $partes[3],
                'hora' => $partes[4],
                'assunto' => $partes[5]
            ];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Todos os Agendamentos</title>
    <link rel="stylesheet" href="feedback.css">
</head>
<body class="ver_feedbacks">
<?php include 'header.php'; ?>

<div class="container">
    <h2>Agendamentos</h2>

    <?php if(count($agendamentos) == 0): ?>
        <p style="text-align:center;">Nenhum agendamento registrado ainda.</p>
    <?php else: ?>
        <?php foreach($agendamentos as $a): ?>
            <div class="feedback">
                <p><strong>Nome:</strong> <?php echo htmlspecialchars($a['nome']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($a['email']); ?></p>
                <p><strong>Telefone:</strong> <?php echo htmlspecialchars($a['telefone']); ?></p>
                <p><strong>Data:</strong> <?php echo htmlspecialchars($a['data']); ?></p>
                <p><strong>Hora:</strong> <?php echo htmlspecialchars($a['hora']); ?></p>
                <div class="comentario"><strong>Assunto:</strong> <?php echo htmlspecialchars($a['assunto']); ?></div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <form method="POST" style="text-align:center; margin-top:20px;">
        <button type="submit" name="apagar" onclick="return confirm('Tem certeza que deseja apagar todos os agendamentos?');">Apagar todos os agendamentos</button>
    </form>

    <a href="agendar.php">Voltar para agendar</a>
</div>

<?php
// Apagar todos os agendamentos
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apagar'])) {
    file_put_contents($arquivo, '');
    header("Location: ver_agendamentos.php");
    exit;
}
?>
</body>
</html>
