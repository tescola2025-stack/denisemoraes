<?php include "conec.php"; ?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Novo Requerimento</title>
</head>
<body>

<h2>Novo Requerimento</h2>

<form action="salvar.php" method="POST">

    Nome do aluno:<br>
    <input type="text" name="nome" required><br><br>

    Matrícula:<br>
    <input type="text" name="matricula" required><br><br>

    Tipo de Documento:<br>
    <select name="documento" required>
        <option>Declaração de Matrícula</option>
        <option>Histórico Escolar</option>
        <option>Atestado de Frequência</option>
        <option>Diploma</option>
    </select>
    <br><br>

    Observações:<br>
    <textarea name="obs"></textarea><br><br>

    <button type="submit">Salvar</button>

</form>

</body>
</html>

