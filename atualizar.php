<?php
include "conec.php";

$id = $_POST['id'];
$nome = $_POST['nome'];
$matricula = $_POST['matricula'];
$documento = $_POST['documento'];
$obs = $_POST['obs'];

$update = $pdo->prepare("UPDATE requerimentos 
SET aluno_nome=?, aluno_matricula=?, tipo_documento=?, observacoes=? 
WHERE id=?");

$update->execute([$nome, $matricula, $documento, $obs, $id]);

header("Location: index.php");
