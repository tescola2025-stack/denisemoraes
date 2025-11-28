<?php
session_start();

// VERIFICA LOGIN
if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit();
}

$usuarioId   = $_SESSION["usuario_id"];
$usuarioNome = $_SESSION["usuario_nome"];

// --- CONEXÃO BD ---
$conn = new mysqli("localhost", "root", "", "sistema_docs");

$erro_conexao = false;
$documentos = [];

if ($conn->connect_error) {
    $erro_conexao = true;
    $mensagem_erro = "Erro de conexão: " . $conn->connect_error;
} else {

    $stmt = $conn->prepare("SELECT * FROM documentos_solicitados WHERE usuario_id = ? ORDER BY data_solicitacao DESC");
    $stmt->bind_param("i", $usuarioId);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $documentos[] = $row;
    }

    $stmt->close();
    $conn->close();
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Meus Documentos</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>

<div class="container">

    <!-- TOPO -->
    <header class="topo">
        <div class="logo">📄 Sistema de Documentos</div>

        <div class="usuario">
            <span>Olá, <?= htmlspecialchars($usuarioNome) ?></span>
            <form action="logout.php" method="POST">
                <button class="sair">Sair</button>
            </form>
        </div>
    </header>

    <!-- MENU -->
    <nav class="menu">
        <button onclick="window.location.href='telainicialusuario.php'">🏠 Início</button>
        <button class="active" onclick="window.location.href='meus_documentos.php'">📄 Meus Documentos</button>
        <button onclick="window.location.href='perfil.php'">👤 Meu Perfil</button>
    </nav>

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="conteudo">

        <h2>📄 Meus Documentos Solicitados</h2>
        <p>Veja todos os documentos que você solicitou e seus respectivos status.</p>

        <?php if ($erro_conexao): ?>

            <!-- ERRO BD -->
            <div class="alerta-erro">
                <p><strong>Erro ao conectar ao banco de dados.</strong></p>
                <p><?= htmlspecialchars($mensagem_erro); ?></p>
            </div>

        <?php elseif (count($documentos) === 0): ?>

            <!-- SEM DOCUMENTOS -->
            <div class="documentos-vazio">
                <p>Você ainda não fez nenhuma solicitação.</p>
                <button onclick="window.location.href='telainicialusuario.php'">
                    ➕ Solicitar Documento
                </button>
            </div>

        <?php else: ?>

            <!-- LISTAGEM -->
            <div class="documentos-lista">

                <?php foreach ($documentos as $doc): 
                    $status = strtolower(str_replace(" ", "_", $doc["status"]));
                    $dataFormatada = date("d/m/Y H:i", strtotime($doc["data_solicitacao"]));
                ?>
                    <div class="documento-card status-<?= $status ?>">

                        <div class="documento-info">
                            <p><strong>Documento:</strong> <?= htmlspecialchars($doc["documento"]); ?></p>
                            <p>Solicitado em: <?= $dataFormatada ?></p>
                        </div>

                        <div class="documento-status">
                            <span class="status-badge status-<?= $status ?>">
                                <?= htmlspecialchars($doc["status"]); ?>
                            </span>
                        </div>

                    </div>
                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </main>

</div>

</body>
</html>
