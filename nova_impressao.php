<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit;
}

include "conec.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = $_SESSION["usuario"]["id"];
    $tipo = "Impressão";
    $doc = $_POST["documento"];

    $sql = $pdo->prepare("INSERT INTO historico (usuario_id, tipo, descricao) VALUES (?,?,?)");
    $sql->execute([$id, $tipo, $doc]);

    header("Location: historico.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Nova Impressão</title>

<style>
body { background:#e7ffff; font-family:Arial; }
.box {
    background:white;
    width:400px;
    margin:40px auto;
    padding:20px;
    border-radius:10px;
    border:2px solid #29c7c7;
}
select, button {
    width:100%;
    padding:12px;
    margin:10px 0;
    border-radius:10px;
    border:1px solid #1ba7a7;
}
button {
    background:#29c7c7;
    color:white;
    border:none;
    cursor:pointer;
}
button:hover { background:#1ba7a7; }
</style>

</head>
<body>

<div class="box">
    <h2>Nova Impressão</h2>

    <form method="POST">

        <label>Escolha o documento:</label>
        <select name="documento" required>
            <option value="">Selecione</option>
            <option>Declaração de Matrícula</option>
            <option>Histórico Escolar</option>
            <option>Comprovante de Frequência</option>
            <option>Boletim</option>
        </select>

        <button type="submit">Solicitar Impressão</button>
    </form>
</div>

</body>
</html>
