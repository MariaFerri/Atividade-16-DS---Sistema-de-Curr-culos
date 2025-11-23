<?php
if(!isset($_SESSION)){ session_start(); }
class ExperienciaProfissionalController {
    public function inserir($idusuario,$inicio,$fim,$empresa,$descricao){
        require_once dirname(__DIR__) . '/Model/ExperienciaProfissional.php';
        $e = new ExperienciaProfissional();
        $e->setIdUsuario($idusuario); $e->setInicio($inicio); $e->setFim($fim); $e->setEmpresa($empresa); $e->setDescricao($descricao);
        return $e->inserirBD();
    }
    public function excluir($id){ require_once dirname(__DIR__) . '/Model/ExperienciaProfissional.php'; $e = new ExperienciaProfissional(); return $e->excluirBD($id); }
    public function listar($idusuario){ require_once dirname(__DIR__) . '/Model/ExperienciaProfissional.php'; $e = new ExperienciaProfissional(); return $e->listaExperiencias($idusuario); }
}
?>
