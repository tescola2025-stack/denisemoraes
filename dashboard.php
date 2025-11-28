<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit;
}

$nome = $_SESSION["usuario"]["nome"];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Painel do Usuário</title>

<style>
body {
    font-family: Arial, sans-serif;
    margin: 0;
    background: #00ffbbff;
}

.header {
    background: #17cba1ff;
    color: white;
    padding: 20px;
    text-align: center;
    font-size: 22px;
    font-weight: bold;
}

.container {
    max-width: 600px;
    margin: 40px auto;
    text-align: center;
}

.card {
    background: white;
    padding: 20px;
    margin: 20px 0;
    border-radius: 12px;
    border: 2px solid #33af79ff;
    font-size: 20px;
    cursor: pointer;
    transition: 0.2s;
}

.card:hover {
    background: #0f744cff;
    color: white;
}

.logout {
    margin-top: 40px;
    background: #c72626;
    color: white;
    padding: 12px 20px;
    border-radius: 10px;
    border: none;
    cursor: pointer;
}
</style>

</head>
<body>

<div class="header">
    Olá, <b><?php echo $nome; ?></b> 👋
</div>

<div class="container">

    <div class="card" onclick="window.location.href='novo_requerimento.php'">
        📄 Novo Requerimento
    </div>

    <div class="card" onclick="window.location.href='nova_impressao.php'">
        🖨️ Nova Impressão
    </div>

    <div class="card" onclick="window.location.href='historico.php'">
        📚 Histórico de Solicitações
    </div>

    <button class="logout" onclick="window.location.href='logout2.php'">Sair</button>

</div>

</body>
</html>
