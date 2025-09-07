<?php
/*
    Desafio: Construindo um Gerenciador de Tarefas Simples em PHP
    Versão com HTML + Formulários (para navegador)
    Objetivo: Praticar integração PHP e formulários.
*/

// Inicia a sessão para manter os dados entre requisições
session_start();

// Se ainda não existir a lista de tarefas na sessão, cria arrays vazios
if (!isset($_SESSION['tarefas'])) {
    $_SESSION['tarefas'] = ["Estudar PHP", "Ler documentação", "Praticar exercícios"];
    $_SESSION['status'] = [false, false, false];
}

// Recupera as listas da sessão
$tarefas = $_SESSION['tarefas'];
$status = $_SESSION['status'];

// ================== 1. Adicionar Nova Tarefa ==================
if (isset($_POST['nova_tarefa'])) {
    $novaTarefa = trim($_POST['nova_tarefa']);
    if (!empty($novaTarefa)) {
        $tarefas[] = $novaTarefa;
        $status[] = false; // nova tarefa começa como não concluída
    } else {
        $erro = "Não é possível adicionar uma tarefa vazia!";
    }
}

// ================== 2. Concluir Tarefa ==================
if (isset($_POST['concluir'])) {
    $indice = (int) $_POST['concluir'];
    if (isset($tarefas[$indice])) {
        if ($status[$indice] === false) {
            $status[$indice] = true;
        } else {
            $erro = "A tarefa '{$tarefas[$indice]}' já está concluída!";
        }
    }
}

// Atualiza as listas na sessão
$_SESSION['tarefas'] = $tarefas;
$_SESSION['status'] = $status;
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciador de Tarefas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        h1 { color: #2c3e50; }
        ul { list-style-type: none; padding: 0; }
        li {
            margin: 8px 0;
            padding: 10px;
            border-radius: 5px;
            background: #ecf0f1;
        }
        .concluida {
            text-decoration: line-through;
            color: green;
        }
        form { display: inline; }
        .erro { color: red; margin: 10px 0; }
    </style>
</head>
<body>
    <h1>Gerenciador de Tarefas</h1>

    <?php if (!empty($erro)): ?>
        <p class="erro"><?= $erro ?></p>
    <?php endif; ?>

    <!-- Formulário para adicionar nova tarefa -->
    <form method="post">
        <input type="text" name="nova_tarefa" placeholder="Digite uma nova tarefa">
        <button type="submit">Adicionar</button>
    </form>

    <h2>Lista de Tarefas</h2>
    <ul>
        <?php foreach ($tarefas as $indice => $tarefa): ?>
            <li>
                <?php if ($status[$indice]): ?>
                    <span class="concluida">[Concluída] <?= htmlspecialchars($tarefa) ?></span>
                <?php else: ?>
                    <?= htmlspecialchars($tarefa) ?>
                    <!-- Botão para concluir tarefa -->
                    <form method="post" style="display:inline;">
                        <input type="hidden" name="concluir" value="<?= $indice ?>">
                        <button type="submit">Concluir</button>
                    </form>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>