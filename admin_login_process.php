<?php
session_start();

$usuario = $_POST['adminUsername'];
$senha = $_POST['adminPassword'];

try {
    $pdo = new PDO("mysql:host=localhost;dbname=sistema_documentos;charset=utf8", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = $pdo->prepare("SELECT * FROM admin WHERE usuario = :u AND senha = :s");
    $sql->bindParam(':u', $usuario);
    $sql->bindParam(':s', $senha);
    $sql->execute();

    if ($sql->rowCount() === 1) {
        $_SESSION['admin_logado'] = true;
        header("Location: telainicialadmin.php");
        exit;
    } else {
        $_SESSION['erro_admin'] = "Usuário ou senha incorretos!";
        header("Location: login_admin.php");
        exit;
    }

} catch (PDOException $e) {
    die("Erro no banco: " . $e->getMessage());
}
