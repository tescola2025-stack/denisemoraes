<?php
header("Content-Type: application/json");

$adminUser = "Admin";
$adminPass = "admin123";

$action = $_GET['action'] ?? '';

if ($action === "login") {
    $username = $_GET['username'] ?? '';
    $senha = $_GET['senha'] ?? '';

    if ($username === $adminUser && $senha === $adminPass) {
        
        echo json_encode([
            "success" => true,
            "admin" => [
                "usuario" => $username
            ]
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "error" => "Usuário ou senha incorretos!"
        ]);
    }
}
?>
