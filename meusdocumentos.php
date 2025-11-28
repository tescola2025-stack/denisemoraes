<?php
session_start();

// REGRA DE AUTENTICAÇÃO (usando as chaves de sessão atualizadas)
if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit();
}

// PEGAR DADOS DO USUÁRIO
$usuarioId   = $_SESSION["usuario_id"];
$usuarioNome = $_SESSION["usuario_nome"];

// --- CONFIGURAÇÃO E CONEXÃO COM O BANCO ---
$dbHost = "localhost";
$dbUser = "root";
$dbPass = "";
$dbName = "sistema_docs"; // <<--- VERIFIQUE E AJUSTE O NOME DO SEU BANCO!

$conn = @new mysqli($dbHost, $dbUser, $dbPass, $dbName);

// Inicializa variáveis de estado
$erro_conexao = false;
$result = null;

if ($conn->connect_error) {
    $erro_conexao = true;
    $mensagem_erro = "Erro de Conexão com o BD: " . $conn->connect_error . ". Verifique se o MySQL está ativo no XAMPP.";
} else {
    // Consulta SQL usando prepared statements (Segurança!)
    $stmt = $conn->prepare("SELECT * FROM documentos_solicitados WHERE usuario_id = ? ORDER BY data_solicitacao DESC");
    
    // 'i' significa que a variável é um inteiro
    $stmt->bind_param("i", $usuarioId); 
    $stmt->execute();
    $result = $stmt->get_result();

    $stmt->close();
    $conn->close();
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus Documentos - Solicitações</title>
    <!-- Usa o CSS unificado -->
    <link rel="stylesheet" href="dashboard.css"> 
</head>
<body>

<div class="container">

    <!-- HEADER (Topo) - Estrutura idêntica ao Painel Inicial -->
    <header class="topo">
        <div class="logo">📄 Sistema de Documentos</div>

        <div class="usuario">
            <span>Olá, <?= htmlspecialchars($usuarioNome) ?></span>

            <form method="POST" action="logout.php">
                <button class="sair">🚪 Sair</button>
            </form>
        </div>
    </header>

    <!-- MENU (Navegação) - Estrutura idêntica ao Painel Inicial -->
    <nav class="menu">
        <button onclick="window.location.href='telainicialusuario.php'">➕ Solicitar Documento</button>
        <!-- Este botão está ATIVO (página atual) -->
        <button class="active" onclick="window.location.href='meus_documentos.php'">📄 Meus Documentos</button> 
        <button onclick="window.location.href='perfil.php'">👤 Meu Perfil</button>
    </nav>

    <!-- ÁREA PRINCIPAL (Conteúdo) -->
    <main class="conteudo">
        
        <div class="section-header">
            <h2>📄 Seus Documentos Solicitados</h2>
            <p>Acompanhe o status e as datas de entrega das suas solicitações.</p>
        </div>

        <?php if ($erro_conexao): ?>
            
            <!-- EXIBE ERRO DE CONEXÃO -->
            <div class="alerta-erro">
                <p><strong>🚨 Erro Crítico: Falha na Conexão com o Banco de Dados.</strong></p>
                <p><?= htmlspecialchars($mensagem_erro); ?></p>
            </div>

        <?php elseif ($result && $result->num_rows > 0): ?>

            <!-- LISTA DE DOCUMENTOS -->
            <div class="documentos-lista">
            <?php while ($row = $result->fetch_assoc()): 
                $status = htmlspecialchars($row["status"]);
                // Cria uma classe CSS limpa baseada no status (ex: status-pendente)
                $status_class = 'status-' . str_replace(' ', '_', strtolower($status)); 
                $data_formatada = date("d/m/Y H:i", strtotime($row["data_solicitacao"]));
            ?>

                <div class="documento-card <?= $status_class; ?>">
                    <div class="card-info">
                        <p class="doc-titulo">
                            <strong>Documento:</strong> <?= htmlspecialchars($row['documento']); ?>
                        </p>
                        <p class="doc-data">
                            Solicitado em: <?= $data_formatada; ?>
                        </p>
                    </div>
                    <div class="card-status-container">
                        <span class="status-tag <?= $status_class; ?>">
                            <?= $status; ?>
                        </span>
                    </div>
                </div>

            <?php endwhile; ?>
            </div>

        <?php else: ?>

            <!-- MENSAGEM DE NENHUM DOCUMENTO ENCONTRADO -->
            <div class="documentos-vazio">
                <p>Você não possui documentos solicitados até o momento.</p>
                <button class="btn-solicitar-agora" onclick="window.location.href='telainicialusuario.php'">
                    ➕ Solicitar Documento Agora
                </button>
            </div>

        <?php endif; ?>

    </main>

</div>

</body>
</html>