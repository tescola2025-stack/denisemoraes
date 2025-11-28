<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit;
}

include "conec.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = $_SESSION["usuario"]["id"];
    $tipo = "Requerimento";
    $motivo = $_POST["motivo"];

    $sql = $pdo->prepare("INSERT INTO historico (usuario_id, tipo, descricao) VALUES (?,?,?)");
    $sql->execute([$id, $tipo, $motivo]);

    header("Location: historico.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Novo Requerimento</title>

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
input, textarea {
    width:100%;
    padding:10px;
    margin:10px 0;
    border-radius:8px;
    border:1px solid #1ba7a7;
}
button {
    background:#29c7c7;
    padding:12px;
    border:none;
    width:100%;
    color:white;
    border-radius:10px;
    font-size:16px;
    cursor:pointer;
}
button:hover { background:#1ba7a7; }
</style>

</head>
<body>

<div class="box">
    <h2>Novo Requerimento</h2>

    <form method="POST">
        <label>Descreva o que deseja:</label>
        <textarea name="motivo" required></textarea>

        <button type="submit">Enviar</button>
    </form>
</div>

</body>
</html>
