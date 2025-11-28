<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit;
}

include "conec.php";

$id = $_SESSION["usuario"]["id"];

$sql = $pdo->prepare("SELECT * FROM historico WHERE usuario_id = ? ORDER BY id DESC");
$sql->execute([$id]);
$dados = $sql->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Histórico</title>

<style>
body { background:#e7ffff; font-family:Arial; }
.box {
    background:white;
    width:600px;
    margin:40px auto;
    padding:20px;
    border-radius:10px;
    border:2px solid #29c7c7;
}
.item {
    background:#f3ffff;
    border-left:5px solid #29c7c7;
    padding:10px;
    margin:10px 0;
    border-radius:8px;
}
</style>

</head>
<body>

<div class="box">
    <h2>Histórico de Solicitações</h2>

    <?php foreach ($dados as $d): ?>
        <div class="item">
            <b><?php echo $d["tipo"]; ?></b><br>
            <?php echo $d["descricao"]; ?><br>
            <small>Pedido #<?php echo $d["id"]; ?></small>
        </div>
    <?php endforeach; ?>

</div>

</body>
</html>
