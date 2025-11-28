<?php
include "conexao.php";

$id = $_GET['id'];

$pdo->query("DELETE FROM requerimentos WHERE id = $id");

header("Location: index.php");

