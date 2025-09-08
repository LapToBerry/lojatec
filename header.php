<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="homepage.css">
    <title>Eletromax</title>
</head>
    <style>
.header {
    background-color: #1e1e1e;
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 2px solid #950606;
    position: sticky;
    top: 0;
    z-index: 1000;
}

.header-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 100%;
}

.header h1 {
    color: #950606;
    margin: 0;
    font-size: 24px;
}

.header nav a {
    color: #f5f5f5;
    text-decoration: none;
    margin-left: 20px;
    font-weight: bold;
    transition: 0.3s;
}

.header nav a:hover {
    color: #950606;
}
    </style>
<body>
<header class="header">
    <div class="header-container">
        <h1>Eletromax</h1>
        <nav>
            <a href="homepage.php">Início</a>
            <a href="feedback.php">Enviar Feedback</a>
            <a href="ver_feedbacks.php">Ver Feedbacks</a>
            <a href="agendar.php">Agendar Reunião</a>
            <a href="ver_agendamentos.php">Ver Agendamentos</a>
        </nav>
    </div>
</header>

