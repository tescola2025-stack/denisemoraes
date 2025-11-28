<?php
// ATENÇÃO: confirme se seu arquivo é conec.php ou conexao.php
include "conec.php";

$message = "";
$error = "";

// Quando o form for enviado
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $telefone = $_POST["telefone"];
    $data_nascimento = $_POST["data_nascimento"];
    $senha = $_POST["senha"];
    $senha2 = $_POST["senha2"];

    // Validar senha
    if ($senha !== $senha2) {
        $error = "❌ As senhas não coincidem!";
    } else {
        // Criptografar senha
        $hash = password_hash($senha, PASSWORD_BCRYPT);

        // Gerar ID único
        $id = "USR" . rand(100000, 999999);

        // Inserir no banco
        $sql = $pdo->prepare("INSERT INTO usuarios (id, nome, email, telefone, data_nascimento, senha)
                              VALUES (?, ?, ?, ?, ?, ?)");

        if ($sql->execute([$id, $nome, $email, $telefone, $data_nascimento, $hash])) {
            $message = "✅ Conta criada com sucesso! Seu ID é: <b>$id</b>";
        } else {
            $error = "❌ Erro ao cadastrar usuário!";
        }
    }
}
?>

<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Sistema de Documentos</title>

    <link rel="stylesheet" href="stylecadastro.css">
    <style>@view-transition { navigation: auto; }</style>
</head>

<body>

<div class="container">

    <div class="header">
        <div class="icon">✨</div>
        <h1>Criar Conta</h1>
        <p>Preencha seus dados para se cadastrar</p>
    </div>

    <?php if ($message): ?>
        <div style="background:#d4ffd4; padding:10px; border-radius:5px; margin-bottom:15px; color:#1a7d1a;">
            <?= $message ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div style="background:#ffd4d4; padding:10px; border-radius:5px; margin-bottom:15px; color:#7d1a1a;">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label>Nome Completo</label>
            <input type="text" name="nome" placeholder="Digite seu nome completo" required>
        </div>

        <div class="form-group">
            <label>E-mail</label>
            <input type="email" name="email" placeholder="seuemail@exemplo.com" required>
        </div>

        <div class="form-group">
            <label>Telefone</label>
            <input type="tel" name="telefone" placeholder="(00) 00000-0000" required>
        </div>

        <div class="form-group">
            <label>Data de Nascimento</label>
            <input type="date" name="data_nascimento" required>
        </div>

        <div class="form-group">
            <label>Senha</label>
            <input type="password" name="senha" minlength="6" placeholder="Mínimo 6 caracteres" required>
        </div>

        <div class="form-group">
            <label>Confirmar Senha</label>
            <input type="password" name="senha2" minlength="6" placeholder="Digite a senha novamente" required>
        </div>

        <button type="submit" class="primary-btn">✅ Criar Minha Conta</button>
    </form>

    <button class="secondary-btn" onclick="window.location.href='login.php'">
        🔙 Voltar para o Login
    </button>

</div>

</body>
</html>
