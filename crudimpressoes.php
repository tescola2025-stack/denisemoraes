<?php

$host = 'localhost'; 
$dbname = 'sistema_documentos';
$user = 'root';    
$pass = '';        
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $mensagem = ''; 
    $usuario_simulado_id = 1;
} catch (PDOException $e) {
    die("❌ Erro na conexão com o banco de dados: " . $e->getMessage());
}

$acao = $_POST['acao'] ?? $_GET['acao'] ?? '';
$id_pedido = $_POST['id'] ?? $_GET['id'] ?? null;

// --- AÇÃO DE CRIAR NOVO PEDIDO (CREATE) ---
if ($acao === 'criar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $documento_id = $_POST['documento_id'] ?? 0;

    try {
        $sql = "INSERT INTO impressoes (usuario_id, documento_id, data_requisicao, status) VALUES (?, ?, NOW(), 'Requisitado')";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$usuario_simulado_id, $documento_id]);
        $mensagem = "✅ Requerimento criado com sucesso! Status: Requisitado.";
    } catch (Exception $e) {
        $mensagem = "❌ Erro ao criar requerimento: " . $e->getMessage();
    }
    header('Location: crud_impressoes_completo.php?msg=' . urlencode($mensagem));
    exit();
}

if ($acao === 'atualizar_status' && $id_pedido && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $novo_status = $_POST['novo_status'] ?? '';

    $data_conclusao_sql = ($novo_status == 'Impresso') ? 'NOW()' : 'NULL';

    try {
        $sql = "UPDATE impressoes SET status = ?, data_conclusao = $data_conclusao_sql WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$novo_status, $id_pedido]);
        $mensagem = "✅ Status do pedido #{$id_pedido} atualizado para '{$novo_status}'!";
    } catch (Exception $e) {
        $mensagem = "❌ Erro ao atualizar status: " . $e->getMessage();
    }
    header('Location: crud_impressoes_completo.php?msg=' . urlencode($mensagem));
    exit();
}

$sql = "SELECT i.id, i.data_requisicao, i.status, d.titulo AS documento_titulo 
        FROM impressoes i 
        JOIN documentos d ON i.documento_id = d.id 
        ORDER BY i.data_requisicao DESC";
$impressoes = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

$documentos_disponiveis = $pdo->query('SELECT id, titulo FROM documentos WHERE ativo = 1')->fetchAll(PDO::FETCH_ASSOC);

if (isset($_GET['msg'])) {
    $mensagem = htmlspecialchars($_GET['msg']);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <title>CRUD Completo de Impressões</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .form-container { border: 2px solid #28a745; padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .mensagem { padding: 10px; margin-bottom: 15px; border-radius: 5px; background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    </style>
</head>
<body>
    <h1>🖨️ Gerenciamento de Pedidos de Impressão</h1>
    
    <?php if ($mensagem): ?>
        <div class="mensagem"><?php echo $mensagem; ?></div>
    <?php endif; ?>

    <div class="form-container">
        <h2>Fazer Novo Requerimento (CREATE)</h2>
        <?php if (empty($documentos_disponiveis)): ?>
            <p style="color:red;">⚠️ Não há modelos de documentos ativos para requisição. Cadastre um em seu outro CRUD primeiro.</p>
        <?php else: ?>
            <form method="POST">
                <input type="hidden" name="acao" value="criar">
                <label>Documento Solicitado:</label><br>
                <select name="documento_id" required>
                    <?php foreach ($documentos_disponiveis as $doc): ?>
                        <option value="<?php echo $doc['id']; ?>"><?php echo htmlspecialchars($doc['titulo']); ?></option>
                    <?php endforeach; ?>
                </select><br><br>
                <button type="submit">Requisitar Impressão</button>
            </form>
        <?php endif; ?>
    </div>

    <h2>Pedidos em Andamento</h2>
    <?php if (empty($impressoes)): ?>
        <p>Nenhum pedido de impressão encontrado.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr><th>ID Pedido</th><th>Documento</th><th>Data Req.</th><th>Status Atual</th><th>Ações</th></tr>
            </thead>
            <tbody>
                <?php foreach ($impressoes as $imp): ?>
                <tr>
                    <td><?php echo htmlspecialchars($imp['id']); ?></td>
                    <td><?php echo htmlspecialchars($imp['documento_titulo']); ?></td>
                    <td><?php echo htmlspecialchars($imp['data_requisicao']); ?></td>
                    <td>**<?php echo htmlspecialchars($imp['status']); ?>**</td>
                    <td>
                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="acao" value="atualizar_status">
                            <input type="hidden" name="id" value="<?php echo $imp['id']; ?>">
                            <select name="novo_status" onchange="this.form.submit()">
                                <option value="">Alterar Status</option>
                                <option value="Em Processamento">Em Processamento</option>
                                <option value="Pronto para Retirada">Pronto p/ Retirada</option>
                                <option value="Impresso">Impresso</option>
                            </select>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>