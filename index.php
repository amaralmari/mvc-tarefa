<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

echo "INICIANDO SISTEMA MVC...<br>";

echo "Diretório atual: " . __DIR__ . "<br>";

$controller_path = __DIR__ . '/controllers/TarefaController.php';
echo "Caminho do controller: " . $controller_path . "<br>";
echo "Arquivo existe: " . (file_exists($controller_path) ? 'SIM' : 'NÃO') . "<br>";

if (file_exists($controller_path)) {
    echo "Incluindo controller...<br>";
    require_once $controller_path;
    echo "Controller incluído!<br>";
    
    if (class_exists('TarefaController')) {
        echo "Classe TarefaController encontrada!<br>";
        $controller = new TarefaController();

    } else {
        echo "Classe TarefaController NÃO encontrada após inclusão!<br>";
    }
} else {
    echo "Arquivo do controller não encontrado!<br>";
}