<?php
include "conec.php";
$id = $_GET['id'];

$req = $pdo->query("SELECT * FROM requerimentos WHERE id = $id")->fetch();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Impressão do Documento</title>
</head>
<body>

<h1><?= $req['tipo_documento'] ?></h1>
<hr>

<p><strong>Aluno:</strong> <?= $req['aluno_nome'] ?></p>
<p><strong>Matrícula:</strong> <?= $req['aluno_matricula'] ?></p>
<p><strong>Data da Solicitação:</strong> <?= $req['data_solicitacao'] ?></p>
<p><strong>Observações:</strong><br><?= nl2br($req['observacoes']) ?></p>

<br><br>
<button onclick="window.print()">Imprimir Documento</button>

</body>
</html>
