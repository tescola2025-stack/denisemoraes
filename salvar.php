<?php
include "conec.php";

$nome = $_POST['nome'];
$matricula = $_POST['matricula'];
$documento = $_POST['documento'];
$obs = $_POST['obs'];

$insert = $pdo->prepare("INSERT INTO requerimentos 
(aluno_nome, aluno_matricula, tipo_documento, observacoes)
VALUES (?, ?, ?, ?)");
$insert->execute([$nome, $matricula, $documento, $obs]);

header("Location: index.php");
