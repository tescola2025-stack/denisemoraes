<?php
session_start();
?>

<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrador - Sistema de Documentos</title>

    <link rel="stylesheet" href="styleadmin.css">
    <style>@view-transition { navigation: auto; }</style>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body>
    <div class="container">
        <div class="header">
            <div class="icon">🔧</div>
            <h1>Painel do Administrador</h1>
            <p>Acesso restrito</p>
        </div>

        <?php if (isset($_SESSION['erro_admin'])): ?>
            <div class="notification error">
                <?= $_SESSION['erro_admin']; unset($_SESSION['erro_admin']); ?>
            </div>
        <?php endif; ?>

        <form action="admin_login_process.php" method="POST">
            <div class="form-group">
                <label for="adminUsername">Usuário Admin</label>
                <input type="text" name="adminUsername" placeholder="Digite seu usuário" required>
            </div>

            <div class="form-group">
                <label for="adminPassword">Senha Admin</label>
                <input type="password" name="adminPassword" placeholder="Digite sua senha" required>
            </div>

            <button type="submit" class="primary-btn">🔐 Acessar Painel</button>
        </form>

        <button class="secondary-btn" onclick="window.location.href='telalogin.php'">
            ← Voltar para Login de Usuário
        </button>
    </div>
</body>
</html>
