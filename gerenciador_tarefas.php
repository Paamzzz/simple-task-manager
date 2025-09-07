<?php 
    session_start(); // inicia ou retoma a sessão do usuário ligado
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

        .taskInsertInputs { /* Conjunto do Input de texto e do botão*/
            display: flex;
            column-gap: 1px;
            padding-top: 10px;
            margin: 0 auto;
        }

        #taskInsertInput {
            width: 400px;
            height: 30px;
            margin-right: 10px;
            border-radius: 16px;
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
           /* Fim Área de preenchimento de tarefa*/

            /* Área de */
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
                <form id="taskAreaForm">
                    <label for="taskInsert" class="taskInsertLabel">Digite sua tarefa:</label>
                    <div class="taskInsertInputs">
                        <input type="text" id="taskInsertInput" placeholder="Ex: Estudar PHP" required>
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

                <div class="taskAreaView">
                    <ul>
                        <li>
                            <input type="checkbox" name="taskCheckBox" class="classCheckbox" value="1">
                            <label for="">Text here</label>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</body>

</html>