<?php
// telainicialusuario.php
session_start();

// se não estiver logado, redireciona para login
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

// tudo certo → ir direto para o dashboard
header('Location: dashboard.php');
exit;
?>
