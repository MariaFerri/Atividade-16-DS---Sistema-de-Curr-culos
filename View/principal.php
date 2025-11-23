<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <title>Principal</title>

    <style>
        body {
            font-family: Arial, sans-serif;
        }

        /* Sidebar fixa */
        .w3-sidebar {
            width: 120px;
        }

        /* Área principal */
        #main {
            margin-left: 130px;
        }

        /* Títulos */
        h2.w3-text-cyan {
            margin-left: 40px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        /* Formulários */
        form {
            width: 70%;
            background-color: #f1f1f1;
            border-radius: 10px;
            padding: 25px 30px;
            margin-left: 40px;
        }

        /* Campos */
        .w3-input {
            width: 100%;
        }

        /* Ícones */
        .w3-col i {
            margin-top: 8px;
        }

        /* Botões */
        button.w3-button {
            width: 25%;
            border-radius: 8px;
            font-weight: bold;
        }

        /* Tabelas */
        .w3-container {
            width: 70%;
            margin-left: 40px;
            margin-bottom: 40px;
        }

        /* Espaçamento entre seções */
        .w3-content {
            margin-top: 60px;
        }

        /* Distância vertical */
        .w3-padding-128 {
            padding-top: 64px !important;
            padding-bottom: 32px !important;
        }

        /* Remove o recuo extra */
        form.w3-row {
            margin-left: 40px !important;
        }

        /* Botão alinhado à esquerda */
        .w3-center {
            text-align: left !important;
            margin-left: 0;
        }

        /* Linha divisória suave entre seções */
        .section-divider {
            width: 70%;
            margin: 60px 0 40px 40px;
            border-top: 1px solid #ccc;
            opacity: 0.8;
        }
    </style>
</head>

<body class="w3-light-grey">
    <?php
    if (!isset($_SESSION)) {
        session_start();
    }
    include_once '../Model/Usuario.php';
    ?>
    <nav class="w3-sidebar w3-bar-block w3-center w3-blue">
        <a href="#home" class="w3-bar-item w3-button"><i class="fa fa-home w3-xxlarge"></i>
            <p>HOME</p>
        </a>
        <a href="#dPessoais" class="w3-bar-item w3-button"><i class="fa fa-address-book-o w3-xxlarge"></i>
            <p>Dados Pessoais</p>
        </a>
        <a href="#formacao" class="w3-bar-item w3-button"><i class="fa fa-mortar-board w3-xxlarge"></i>
            <p>Formação</p>
        </a>
        <a href="#eProfissional" class="w3-bar-item w3-button"><i class="fa fa-briefcase w3-xxlarge"></i>
            <p>Experiência</p>
        </a>
        <a href="#outrasFormacoes" class="w3-bar-item w3-button"><i class="fa fa-book w3-xxlarge"></i>
            <p>Outras</p>
        </a>
    </nav>

    <div class="w3-padding-large" id="main">
        <header class="w3-container w3-padding-32 w3-center" id="home">
            <div class="w3-rest w3-section">

                <img src="..\View\img\enlatados.png" alt="Logo" class="w3-image" width="60%">
                </br>

                <a class="w3-text-cyan" href="http://www.freepik.com">Designed by brgfx / Freepik</a>
                <br>
                <h2 class="w3-text-cyan w3-center">SISTEMA DE CURRICULOS</h2>
            </div>

        </header>

        <hr class="section-divider">
        <!-- DADOS PESSOAIS -->
        <div class="w3-padding-128 w3-content w3-text-grey" id="dPessoais">
            <div class="w3-margin-left">
                <h2 class="w3-text-cyan">Dados Pessoais</h2>
                <form action="../Controller/Navegacao.php" method="post" class="w3-light-grey w3-text-blue w3-row">
                    <input type="hidden" name="txtID"
                        value="<?php echo isset($_SESSION['Usuario']) ? unserialize($_SESSION['Usuario'])->getID() : ''; ?>">

                    <div class="w3-row w3-section">
                        <div class="w3-col" style="width:11%;">
                            <i class="w3-xxlarge fa fa-user"></i>
                        </div>
                        <div class="w3-rest">
                            <input class="w3-input w3-border w3-round-large" name="txtNome" type="text"
                                placeholder="Nome Completo"
                                value="<?php echo isset($_SESSION['Usuario']) ? unserialize($_SESSION['Usuario'])->getNome() : ''; ?>">
                        </div>
                    </div>

                    <div class="w3-row w3-section">

                        <input class="w3-input w3-border w3-round-large" name="txtCPF" type="text" placeholder="CPF"
                            value="<?php echo isset($_SESSION['Usuario']) ? unserialize($_SESSION['Usuario'])->getCPF() : ''; ?>">
                    </div>

                    <div class="w3-row w3-section">
                        <input class="w3-input w3-border w3-round-large" name="txtData" type="date" placeholder="Data"
                            value="<?php echo isset($_SESSION['Usuario']) ? unserialize($_SESSION['Usuario'])->getDataNascimento() : ''; ?>">
                    </div>

                    <div class="w3-row w3-section">
                        <input class="w3-input w3-border w3-round-large" name="txtEmail" type="text" placeholder="Email"
                            value="<?php echo isset($_SESSION['Usuario']) ? unserialize($_SESSION['Usuario'])->getEmail() : ''; ?>">
                    </div>

                    <div class="w3-row w3-section">
                        <button name="btnAtualizar" class="w3-button w3-blue">Atualizar</button>
                    </div>
                </form>
            </div>
        </div>
        <hr class="section-divider">

        <!-- FORMAÇÃO ACADÊMICA -->
        <div class="w3-padding-128 w3-content w3-text-grey" id="formacao">
            <h2 class="w3-text-cyan">Formação Acadêmica</h2>
        </div>

        <form action="../Controller/Navegacao.php" method="post" class="w3-light-grey w3-text-blue">
            <div class="w3-row">
                <div class="w3-col" style="width:50%;"><b>Data Inicial</b></div>
                <div class="w3-rest"><b>Data Final</b></div>
            </div>

            <div class="w3-row w3-section">
                <div class="w3-col" style="width:45%;">
                    <div class="w3-col" style="width:15%;"><i class="w3-xxlarge fa fa-calendar"></i></div>
                    <div class="w3-rest"><input class="w3-input w3-border w3-round-large" name="txtInicioFA"
                            type="date"></div>
                </div>

                <div class="w3-rest">
                    <div class="w3-col w3-margin-left" style="width:13%;"><i class="w3-xxlarge fa fa-calendar"></i>
                    </div>
                    <div class="w3-rest"><input class="w3-input w3-border w3-round-large" name="txtFimFA" type="date">
                    </div>
                </div>
            </div>

            <div class="w3-row w3-section">
                <div class="w3-col" style="width:7%;"><i class="w3-xxlarge fa fa-align-justify"></i></div>
                <div class="w3-rest"><input class="w3-input w3-border w3-round-large" name="txtDescFA" type="text"
                        placeholder="Descrição"></div>
            </div>

            <div class="w3-row w3-section">
                <button name="btnAddFormacao" class="w3-button w3-blue">Adicionar</button>
            </div>
        </form>

        <div class="w3-container">
            <table class="w3-table-all w3-centered">
                <thead>
                    <tr class="w3-blue">
                        <th>Início</th>
                        <th>Fim</th>
                        <th>Descrição</th>
                        <th>Apagar</th>
                    </tr>
                </thead>
            </table>
        </div>

        <hr class="section-divider">

        <!-- EXPERIÊNCIA PROFISSIONAL -->
        <div class="w3-padding-128 w3-content w3-text-grey" id="eProfissional">
            <h2 class="w3-text-cyan">Experiência Profissional</h2>
        </div>

        <form action="../Controller/Navegacao.php" method="post" class="w3-light-grey w3-text-blue">
            <div class="w3-row w3-section">
                <div class="w3-col" style="width:45%;">
                    <div class="w3-col" style="width:15%;"><i class="w3-xxlarge fa fa-calendar"></i></div>
                    <div class="w3-rest"><input class="w3-input w3-border w3-round-large" name="txtInicioEP"
                            type="date"></div>
                </div>

                <div class="w3-rest">
                    <div class="w3-col w3-margin-left" style="width:13%;"><i class="w3-xxlarge fa fa-calendar"></i>
                    </div>
                    <div class="w3-rest"><input class="w3-input w3-border w3-round-large" name="txtFimEP" type="date">
                    </div>
                </div>
            </div>

            <div class="w3-row w3-section">
                <div class="w3-col" style="width:7%;"><i class="w3-xxlarge fa fa-align-justify"></i></div>
                <div class="w3-rest"><input class="w3-input w3-border w3-round-large" name="txtEmpEP" type="text"
                        placeholder="Empresa"></div>
            </div>

            <div class="w3-row w3-section">
                <div class="w3-col" style="width:7%;"><i class="w3-xxlarge fa fa-align-justify"></i></div>
                <div class="w3-rest"><input class="w3-input w3-border w3-round-large" name="txtDescEP" type="text"
                        placeholder="Descrição"></div>
            </div>

            <div class="w3-row w3-section">
                <button name="btnAddEP" class="w3-button w3-blue">Adicionar</button>
            </div>
        </form>

        <div class="w3-container">
            <table class="w3-table-all w3-centered">
                <thead>
                    <tr class="w3-blue">
                        <th>Início</th>
                        <th>Fim</th>
                        <th>Empresa</th>
                        <th>Descrição</th>
                        <th>Apagar</th>
                    </tr>
                </thead>
            </table>
        </div>

        <hr class="section-divider">

        <!-- OUTRAS FORMAÇÕES -->
        <div class="w3-padding-128 w3-content w3-text-grey" id="outrasFormacoes">
            <h2 class="w3-text-cyan">Outras Formações</h2>
        </div>

        <form action="../Controller/Navegacao.php" method="post" class="w3-light-grey w3-text-blue">
            <div class="w3-row">
                <div class="w3-col" style="width:50%;"><b>Data Inicial</b></div>
                <div class="w3-rest"><b>Data Final</b></div>
            </div>

            <div class="w3-row w3-section">
                <div class="w3-col" style="width:45%;">
                    <div class="w3-col" style="width:15%;"><i class="w3-xxlarge fa fa-calendar"></i></div>
                    <div class="w3-rest"><input class="w3-input w3-border w3-round-large" name="txtInicioOF"
                            type="date"></div>
                </div>

                <div class="w3-rest">
                    <div class="w3-col w3-margin-left" style="width:13%;"><i class="w3-xxlarge fa fa-calendar"></i>
                    </div>
                    <div class="w3-rest"><input class="w3-input w3-border w3-round-large" name="txtFimOF" type="date">
                    </div>
                </div>
            </div>

            <div class="w3-row w3-section">
                <div class="w3-col" style="width:7%;"><i class="w3-xxlarge fa fa-align-justify"></i></div>
                <div class="w3-rest"><input class="w3-input w3-border w3-round-large" name="txtDescOF" type="text"
                        placeholder="Ex: Curso de Inglês"></div>
            </div>

            <div class="w3-row w3-section">
                <button name="btnAddOF" class="w3-button w3-blue">Adicionar</button>
            </div>
        </form>

        <div class="w3-container">
            <table class="w3-table-all w3-centered">
                <thead>
                    <tr class="w3-blue">
                        <th>Início</th>
                        <th>Fim</th>
                        <th>Descrição</th>
                        <th>Apagar</th>
                    </tr>
                </thead>
            </table>
        </div>

    </div>
</body>

</html>