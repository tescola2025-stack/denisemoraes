<?php
session_start();
include "conec.php";

$erro = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $userId = $_POST["userid"];
    $senha = $_POST["senha"];

   
    $sql = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
    $sql->execute([$userId]);

    if ($sql->rowCount() > 0) {
        $user = $sql->fetch();

       
        if (password_verify($senha, $user["senha"])) {

            $_SESSION["usuario"] = [
    "id"   => $user["id"],
    "nome" => $user["nome"]
];


          
            header("Location: telainicialusuario.php");
            exit;
        } else {
            $erro = "❌ Senha incorreta!";
        }
    } else {
        $erro = "❌ Usuário não encontrado!";
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Sistema de Documentos</title>

  <link rel="stylesheet" href="style.css">
  <style>@view-transition { navigation: auto; }</style>
</head>

<body>
<div class="container">

   <div class="header">
        <div class="icon">📄</div>
        <h1>Sistema de Documentos</h1>
        <p>Requerimento e Impressão</p>
   </div>

   <?php if ($erro): ?>
        <div style="background:#ffd2d2; padding:10px; border-radius:6px; margin-bottom:15px; color:#7d0000;">
            <?= $erro ?>
        </div>
   <?php endif; ?>

   <form method="POST" action="">
        <div class="form-group">
            <label>Número de Usuário</label>
            <input type="text" name="userid" placeholder="Digite seu ID de usuário" required>
        </div>

        <div class="form-group">
            <label>Senha</label>
            <input type="password" name="senha" placeholder="Digite sua senha" required>
        </div>

        <button type="submit" class="primary-btn">🔐 Entrar no Sistema</button>
   </form>

   <button class="secondary-btn" onclick="window.location.href='cadastro.php'">✨ Faça seu cadastro</button>

   <button class="admin-btn" onclick="window.location.href='login_admin.php'">🔧 Painel do Administrador</button>

</div>

</body>
