<?php
session_start();
$nome = $_SESSION["usuario"]["nome"];
$id = $_SESSION["usuario"]["id"];
?>
<h2>👤 Seu Perfil</h2>
<p>Nome: <?php echo $nome ?></p>
<p>ID: <?php echo $id ?></p>
