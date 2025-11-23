<?php
if(!isset($_SESSION)){ session_start(); }
class FormacaoAcadController {
    public function inserir($idusuario, $inicio, $fim, $descricao){
        require_once dirname(__DIR__) . '/Model/FormacaoAcad.php';
        $f = new FormacaoAcad();
        $f->setIdUsuario($idusuario); $f->setInicio($inicio); $f->setFim($fim); $f->setDescricao($descricao);
        return $f->inserirBD();
    }
    public function excluir($id){ require_once '../Model/FormacaoAcad.php'; $f = new FormacaoAcad(); return $f->excluirBD($id); }
    public function listar($idusuario){ require_once '../Model/FormacaoAcad.php'; $f = new FormacaoAcad(); return $f->listaFormacoes($idusuario); }
}
?>