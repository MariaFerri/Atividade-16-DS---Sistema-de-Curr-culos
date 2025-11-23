<?php
if(!isset($_SESSION)){ session_start(); }
class OutrasFormacoesController {
    public function inserir($idusuario,$inicio,$fim,$descricao){
        require_once dirname(__DIR__) . '/Model/OutrasFormacoes.php';
        $o = new OutrasFormacoes();
        $o->setIdUsuario($idusuario); $o->setInicio($inicio); $o->setFim($fim); $o->setDescricao($descricao);
        return $o->inserirBD();
    }
    public function excluir($id){ require_once '../Model/OutrasFormacoes.php'; $o = new OutrasFormacoes(); return $o->excluirBD($id); }
    public function listar($idusuario){ require_once '../Model/OutrasFormacoes.php'; $o = new OutrasFormacoes(); return $o->listaFormacoes($idusuario); }
}
?>