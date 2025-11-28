<?php
include "conec.php";

$id = $_GET['id'];
$dados = $pdo->query("SELECT * FROM requerimentos WHERE id = $id")->fetch();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Requerimento</title>
</head>
<body>

<h2>Editar Requerimento</h2>

<form action="atualizar.php" method="POST">

    <input type="hidden" name="id" value="<?= $dados['id'] ?>">

    Nome:<br>
    <input type="text" name="nome" value="<?= $dados['aluno_nome'] ?>" required><br><br>

    Matrícula:<br>
    <input type="text" name="matricula" value="<?= $dados['aluno_matricula'] ?>" required><br><br>

    Documento:<br>
    <select name="documento">
        <option <?= $dados['tipo_documento']=="Declaração de Matrícula"?"selected":"" ?>>Declaração de Matrícula</option>
        <option <?= $dados['tipo_documento']=="Histórico Escolar"?"selected":"" ?>>Histórico Escolar</option>
        <option <?= $dados['tipo_documento']=="Atestado de Frequência"?"selected":"" ?>>Atestado de Frequência</option>
        <option <?= $dados['tipo_documento']=="Diploma"?"selected":"" ?>>Diploma</option>
    </select>
    <br><br>

    Observações:<br>
    <textarea name="obs"><?= $dados['observacoes'] ?></textarea><br><br>

    <button type="submit">Atualizar</button>

</form>

</body>
</html>
