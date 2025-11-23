<?php
if(!isset($_SESSION)) {
    session_start();
}

class UsuarioController {

    public function inserir($nome, $cpf, $email, $senha) {
        require_once dirname(__DIR__) . '/Model/Usuario.php';
        $usuario = new Usuario();
        $usuario->setNome($nome);
        $usuario->setCPF($cpf);
        $usuario->setEmail($email);
        $usuario->setSenha($senha);

        $r = $usuario->inserirBD();
        if($r){
            $_SESSION['Usuario'] = serialize($usuario);
        }
        return $r;
    }

    public function atualizar($id, $nome, $cpf, $email, $dataNascimento) {
        require_once dirname(__DIR__) . '/Model/Usuario.php';
        $usuario = new Usuario();
        $usuario->setID($id);
        $usuario->setNome($nome);
        $usuario->setCPF($cpf);
        $usuario->setEmail($email);
        $usuario->setDataNascimento($dataNascimento);

        $r = $usuario->atualizarBD();
        if($r){
            $_SESSION['Usuario'] = serialize($usuario);
        }
        return $r;
    }

    public function login($cpf, $senha) {
        require_once dirname(__DIR__) . '/Model/Usuario.php';
        $usuario = new Usuario();
        $usuario->carregarUsuario($cpf);
        $verSenha = $usuario->getSenha();

        if($senha == $verSenha){
            $_SESSION['Usuario'] = serialize($usuario);
            return true;
        } else {
            return false;
        }
    }

    public function listarTodosBD(): mixed {
        require_once dirname(__DIR__) . '/Model/Usuario.php';
        $u = new Usuario();
        return $u-> listarTodosBD();
    }
}

?>
