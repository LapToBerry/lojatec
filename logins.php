<?php
include("conexao.php");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="login.css">
    <title>Logins Cadastrados</title>
</head>
<body>
<div class="container">
    <h2>Usuários Cadastrados</h2>

    <?php
    $sql = "SELECT nome, email, telefone FROM usuarios";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<table border='1' cellpadding='10' cellspacing='0' style='width:100%; background-color:#fff; color:#000;'>";
        echo "<tr><th>Nome</th><th>Email</th><th>Telefone</th></tr>";
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".htmlspecialchars($row['nome'])."</td>";
            echo "<td>".htmlspecialchars($row['email'])."</td>";
            echo "<td>".htmlspecialchars($row['telefone'])."</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>Nenhum usuário cadastrado.</p>";
    }
    ?>
    <a href="login.php" style="display:inline-block; margin-top:20px; color:#950606;">Voltar para Login</a>
</div>
</body>
</html>