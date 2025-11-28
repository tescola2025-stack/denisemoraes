<?php
include "conec.php";
$lista = $pdo->query("SELECT * FROM requerimentos ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Requerimentos</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f3f4f6;
            margin: 0;
            padding: 0;
        }

        .menu {
            background: #12bbb3ff;
            padding: 15px;
            text-align: center;
        }

        .menu a {
            margin: 0 15px;
            text-decoration: none;
            font-weight: bold;
            color: white;
        }

        .container {
            width: 90%;
            max-width: 1100px;
            margin: 40px auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.15);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        .btn-novo {
            display: inline-block;
            background: #065f66ff;
            color: white;
            padding: 10px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .btn-novo:hover {
            background: #159191ff;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th {
            background: #12bbb3ff;
            color: white;
            padding: 12px;
        }

        td {
            background: #f9fafb;
            border-bottom: 1px solid #ddd;
            padding: 10px;
        }

        tr:hover td {
            background: #eef1f7;
        }

        .acoes a {
            margin-right: 10px;
            text-decoration: none;
            font-weight: bold;
        }

        .edit { color: #18a34a; }
        .delete { color: #d62828; }
        .print { color: #444; }
    </style>
</head>

<body>

<div class="menu">
    <a href="index.php">📄 Lista de Requerimentos</a>
    <a href="login.php">Login</a>
</div>


<div class="container">
    <h2>📄 Lista de Requerimentos</h2>

    <a class="btn-novo" href="novo.php">+ Novo Requerimento</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Matrícula</th>
            <th>Documento</th>
            <th>Data</th>
            <th>Ações</th>
        </tr>

        <?php foreach ($lista as $linha): ?>
        <tr>
            <td><?= $linha['id'] ?></td>
            <td><?= $linha['aluno_nome'] ?></td>
            <td><?= $linha['aluno_matricula'] ?></td>
            <td><?= $linha['tipo_documento'] ?></td>
            <td><?= $linha['data_solicitacao'] ?></td>
            <td class="acoes">
                <a class="edit" href="editar.php?id=<?= $linha['id'] ?>">Editar</a>
                <a class="delete" href="excluir.php?id=<?= $linha['id'] ?>" onclick="return confirm('Excluir?')">Excluir</a>
                <a class="print" href="imprimir.php?id=<?= $linha['id'] ?>">Imprimir</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

</body>
</html>
