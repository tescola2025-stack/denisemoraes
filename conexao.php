<?php

$host = 'localhost'; 
$dbname = 'sistema_documentos'; 
$user = 'root'; 
$pass = '';     
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $mensagem = '';
} catch (PDOException $e) {
    die("❌ Erro na conexão com o banco de dados: " . $e->getMessage());
}

$acao = $_POST['acao'] ?? $_GET['acao'] ?? '';
$id = $_POST['id'] ?? $_GET['id'] ?? null;
$documento_para_editar = null;

if ($acao === 'deletar' && $id) {
    try {
    
        $stmt = $pdo->prepare("DELETE FROM documentos WHERE id = ?");
        $stmt->execute([$id]);
        $mensagem = "✅ Documento excluído com sucesso!";
    } catch (Exception $e) {
        $mensagem = "❌ Erro ao excluir: " . $e->getMessage();
    }
    
    header('Location: crud_documentos_completo.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'] ?? '';
    $tipo = $_POST['tipo_documento'] ?? '';
    $conteudo = $_POST['conteudo_template'] ?? '';
    $ativo = isset($_POST['ativo']) ? 1 : 0; 
    
    if ($acao === 'criar') {
        try {
            $sql = "INSERT INTO documentos (titulo, tipo_documento, conteudo_template, ativo) VALUES (?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$titulo, $tipo, $conteudo, $ativo]);
            $mensagem = "✅ Documento criado com sucesso!";
        } catch (Exception $e) {
            $mensagem = "❌ Erro ao criar: " . $e->getMessage();
        }
    } elseif ($acao === 'editar' && $id) {
        try {
            $sql = "UPDATE documentos SET titulo = ?, tipo_documento = ?, conteudo_template = ?, ativo = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$titulo, $tipo, $conteudo, $ativo, $id]);
            $mensagem = "✅ Documento atualizado com sucesso!";
        } catch (Exception $e) {
            $mensagem = "❌ Erro ao atualizar: " . $e->getMessage();
        }
    }

    header('Location: crud_documentos_completo.php?msg=' . urlencode($mensagem));
    exit();
}

if ($acao === 'carregar_edicao' && $id) {
    $stmt = $pdo->prepare('SELECT * FROM documentos WHERE id = ?');
    $stmt->execute([$id]);
    $documento_para_editar = $stmt->fetch(PDO::FETCH_ASSOC);
}

$stmt = $pdo->query('SELECT id, titulo, tipo_documento, ativo FROM documentos ORDER BY id DESC');
$documentos = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (isset($_GET['msg'])) {
    $mensagem = htmlspecialchars($_GET['msg']);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <title>CRUD Completo de Documentos</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .form-container { border: 2px solid #007bff; padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .mensagem { padding: 10px; margin-bottom: 15px; border-radius: 5px; background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
    </style>
</head>
<body>
    <h1>📝 Gerenciamento de Modelos de Documentos</h1>
    
    <?php if ($mensagem): ?>
        <div class="mensagem"><?php echo $mensagem; ?></div>
    <?php endif; ?>

    <div class="form-container">
        <h2><?php echo $documento_para_editar ? 'Editar Documento' : 'Criar Novo Documento'; ?></h2>
        
        <form method="POST">
            <input type="hidden" name="acao" value="<?php echo $documento_para_editar ? 'editar' : 'criar'; ?>">
            <?php if ($documento_para_editar): ?>
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($documento_para_editar['id']); ?>">
            <?php endif; ?>

            <label>Título:</label><br>
            <input type="text" name="titulo" value="<?php echo htmlspecialchars($documento_para_editar['titulo'] ?? ''); ?>" required><br><br>
            
            <label>Tipo (Ex: Atestado):</label><br>
            <input type="text" name="tipo_documento" value="<?php echo htmlspecialchars($documento_para_editar['tipo_documento'] ?? ''); ?>" required><br><br>
            
            <label>Template (Conteúdo):</label><br>
            <textarea name="conteudo_template" rows="5"><?php echo htmlspecialchars($documento_para_editar['conteudo_template'] ?? ''); ?></textarea><br><br>
            
            <label>
                <input type="checkbox" name="ativo" value="1" 
                       <?php echo ($documento_para_editar && $documento_para_editar['ativo']) ? 'checked' : ''; ?>
                       <?php echo (!$documento_para_editar) ? 'checked' : ''; ?>
                       > Ativo (Disponível para requerimento)
            </label><br><br>
            
            <button type="submit"><?php echo $documento_para_editar ? 'Salvar Alterações (UPDATE)' : 'Salvar Novo Documento (CREATE)'; ?></button>
            <?php if ($documento_para_editar): ?>
                <a href="crud_documentos_completo.php">Cancelar Edição</a>
            <?php endif; ?>
        </form>
    </div>

    <h2>Documentos Cadastrados</h2>
    <table>
        <thead>
            <tr><th>ID</th><th>Título</th><th>Tipo</th><th>Ativo</th><th>Ações</th></tr>
        </thead>
        <tbody>
            <?php foreach ($documentos as $doc): ?>
            <tr>
                <td><?php echo $doc['id']; ?></td>
                <td><?php echo htmlspecialchars($doc['titulo']); ?></td>
                <td><?php echo htmlspecialchars($doc['tipo_documento']); ?></td>
                <td><?php echo $doc['ativo'] ? '✅ Sim' : '❌ Não'; ?></td>
                <td>
                    <a href="?acao=carregar_edicao&id=<?php echo $doc['id']; ?>">Editar</a> 
                    | 
                    <a href="?acao=deletar&id=<?php echo $doc['id']; ?>" 
                       onclick="return confirm('Tem certeza que deseja DELETAR este documento?');">Deletar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>