<?php
if(!isset($_SESSION)) {
    session_start();
}

switch(true){

    // --- Primeiro Acesso ---
    case isset($_POST["btnPrimeiroAcesso"]):
        include_once dirname(__DIR__) . '/View/primeiroAcesso.php';
        break;

    // --- Cadastrar ---
    case isset($_POST["btnCadastrar"]):
        require_once dirname(__DIR__) . '/Controller/UsuarioController.php';
        $uController = new UsuarioController();

        if($uController->inserir($_POST["txtNome"], $_POST["txtCPF"], $_POST["txtEmail"], $_POST["txtSenha"])) {
            include_once dirname(__DIR__) . '/View/cadastroRealizado.php';
        } else {
            include_once dirname(__DIR__) . '/View/cadastroNaoRealizado.php';
        }
        break;

    // --- Login ---
    case isset($_POST["btnLogin"]):
        require_once dirname(__DIR__) . '/Controller/UsuarioController.php';
        $uController = new UsuarioController();

        if($uController->login($_POST["txtLogin"], $_POST["txtSenha"])) {
            include_once dirname(__DIR__) . '/View/principal.php';
        } else {
            include_once dirname(__DIR__) . '/View/cadastroNaoRealizado.php';
        }
        break;

    // --- Atualizar ---
    case isset($_POST["btnAtualizar"]):
        require_once dirname(__DIR__) . '/Controller/UsuarioController.php';
        $uController = new UsuarioController();

        if($uController->atualizar(
            $_POST["txtID"],
            $_POST["txtNome"],
            $_POST["txtCPF"],
            $_POST["txtEmail"],
            date("Y-m-d", strtotime($_POST["txtData"]))
        )) {
            include_once dirname(__DIR__) . '/View/atualizacaoRealizada.php';
        } else {
            include_once dirname(__DIR__) . '/View/operacaoNaoRealizada.php';
        }
        break;

    // --- Inserir Formação Acadêmica ---
    case isset($_POST['btnAddFormacao']):

        // Garantir que a classe esteja carregada antes do unserialize
        if (!class_exists('Usuario')) {
            require_once dirname(__DIR__) . '/Model/Usuario.php';
        }

        $idUsuario = null;

        // Recupera o ID do usuário salvo na sessão
        if(isset($_SESSION['Usuario'])) {
            $usuario = @unserialize($_SESSION['Usuario']);

            if (is_object($usuario) && method_exists($usuario, 'getID')) {
                $idUsuario = $usuario->getID();
            } else {
                // sessão inválida → força novo login
                unset($_SESSION['Usuario']);
                include_once dirname(__DIR__) . '/View/login.php';
                break;
            }
        }

        // Se não tiver vindo da sessão, tenta pegar do hidden do form
        if (!$idUsuario && isset($_POST['txtIdUsuario'])) {
            $idUsuario = intval($_POST['txtIdUsuario']);
        }

        if (!$idUsuario) {
            include_once dirname(__DIR__) . '/View/login.php';
            break;
        }

        // Chama controller para inserir
        require_once dirname(__DIR__) . '/Controller/FormacaoAcadController.php';
        $fController = new FormacaoAcadController();

        $inicio = $_POST['txtInicio'] ?? null;
        $fim = $_POST['txtFim'] ?? null;
        $descricao = $_POST['txtDescricao'] ?? '';

        if ($fController->inserir($idUsuario, $inicio, $fim, $descricao)) {
            include_once dirname(__DIR__) . '/View/informacaoinserida.php'; // ajuste se seu nome da view for diferente
        } else {
            include_once dirname(__DIR__) . '/View/operacaoNaoRealizada.php';
        }

        break;

    // --- Botão Voltar ---
    case isset($_POST["btnVoltar"]):
        include_once dirname(__DIR__) . '/View/ADMPrincipal.php';
        break;

    default:
        include_once dirname(__DIR__) . '/View/login.php';
        break;
}
?>
