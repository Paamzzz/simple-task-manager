<?php
session_start();

// Inicializa a sessão apenas se não existir
if (!isset($_SESSION['tarefas'])) {
    $_SESSION['tarefas'] = ['Estudar PHP', 'Limpar o quarto'];
    $_SESSION['status'] = [false, false];
}


$tarefas = &$_SESSION['tarefas'];
$status = &$_SESSION['status'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['taskInsertContent'])) {
    $new = trim($_POST['taskInsertContent']);
    if ($new !== '') {
        $tarefas[] = $new;
        $status[] = false;

        // Evita duplicar tarefas no refresh
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    } else {
        $erro = "Digite uma tarefa válida.";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['taskCheckBox'])) {
    $checkedIndexes = $_POST['taskCheckBox'];

    foreach ($status as $i => $s) {
        $status[$i] = in_array($i, $checkedIndexes);
    }

    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciador de Tarefas</title>

    <style>
        body {
            background-color: #090212;
            padding: 0;
            margin: 0;
            font-family: 'Lucida Sans', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .content {
            width: 100%;
            padding: 70px;
            margin: 10px;
            color: #fefefe;
            border-radius: 24px;
            background: rgb(16, 10, 19);
            box-shadow: 23px 23px 63px #05010a,
                -23px -23px 63px #0d031a;
        }

        /* Área de texto */
        .textArea {
            text-align: center;
            padding-bottom: 15px;

        }

        .textArea h1 {
            font-size: 46px;
            margin: 0;
        }

        .textParagraph {
            margin: 0 auto;
            max-width: 500px;
        }

        .textArea p {
            color: rgb(176, 174, 174);
            font-size: 18px;
            margin-bottom: 30px
        }

        /* Fim Área de texto */

        /* Área de preenchimento de tarefa*/
        #taskAreaForm {
            text-align: center;
            display: flex;
            flex-direction: column;
        }

        .taskInsertInputs {
            /* Conjunto do Input de texto e do botão*/
            display: flex;
            column-gap: 1px;
            padding-top: 10px;
            margin: 0 auto;
        }

        #taskInsertInput {
            width: 400px;
            height: 30px;
            margin-right: 10px;
            border-radius: 10px;
            font-size: 16px;
            background-color: rgb(21, 19, 24);
            border: rgb(38, 35, 42) 2px solid;
            color: #fefefe;
        }

        #taskInsertButton {
            width: 100px;
            height: 30px;
            border-radius: 5px;
            background-color: rgb(41, 1, 93);
            color: #fefefe;
            border: none;
            font-size: 14px;
            margin-left: 0;
        }

        input[type="checkbox"]:checked+label {
            text-decoration: line-through;
            color: gray;
        }

        li {
            list-style: none;
            margin-bottom: 4px;
        }

        /* Fim Área de preenchimento de tarefa*/

    </style>
</head>

<body>
    <div class="container">
        <div class="content">
            <div class="textArea">
                <h1>Gerenciador de tarefas</h1>
                <div class="textParagraph">
                    <p>Organize suas tarefas, priorize seus objetivos e aumente sua produtividade com nosso gerenciador
                        de tarefas intuitivo e fácil de usar!</p>
                </div>
            </div>
            <div id="taskArea">
                <form id="taskAreaForm" method="POST">
                    <label for="taskInsert" class="taskInsertLabel">Digite sua tarefa:</label>
                    <div class="taskInsertInputs">
                        <input type="text" name="taskInsertContent" id="taskInsertContent" placeholder="Ex: Estudar PHP"
                            required>
                        <button type="submit" id="taskInsertButton">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                class="bi bi-plus-circle" viewBox="0 0 16 16">
                                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16" />
                                <path
                                    d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4" />
                            </svg>
                            Enviar
                        </button>

                    </div>
                </form>

                <form method="POST" id="tasksForm">
                    <div class="taskAreaView">
                        <ul>
                            <?php foreach ($tarefas as $i => $tarefa): ?>
                                <li>
                                    <input type="checkbox" name="taskCheckBox[]" value="<?= $i ?>" <?= $status[$i] ? 'checked' : '' ?>>
                                    <label><?= htmlspecialchars($tarefa) ?></label>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>

        document.querySelectorAll('#tasksForm input[type="checkbox"]').forEach(checkbox => {
            checkbox.addEventListener('change', () => {
                document.getElementById('tasksForm').submit();
            });
        });
    </script>
</body>

</html>