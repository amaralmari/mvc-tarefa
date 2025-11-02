<?php
class TarefaController {
    public function listar() {
        echo "TarefaController::listar() executado!<br>";
        include "views/lista.php";
    }
    
    public function criar() {
        echo "TarefaController::criar() executado!<br>";
        include "views/form.php";
    }
    
    public function salvar() {
        echo "TarefaController::salvar() executado!<br>";
        header('Location: index.php?acao=listar');
        exit;
    }
    
    public function concluir($id) {
        echo "TarefaController::concluir($id) executado!<br>";
        header('Location: index.php?acao=listar');
        exit;
    }
}