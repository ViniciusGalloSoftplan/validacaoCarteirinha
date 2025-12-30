<?php
/**
 * Ponto de entrada principal da aplicação
 * 
 * Este arquivo é responsável por inicializar a aplicação e direcionar as requisições
 * para o controlador apropriado com base nas rotas definidas.
 */

// Configurações de exibição de erros
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Carrega o autoloader do Composer se existir
$composerAutoload = dirname(__DIR__) . '/vendor/autoload.php';
if (file_exists($composerAutoload)) {
    require_once $composerAutoload;
}

// Carrega as configurações iniciais
require_once __DIR__ . '/../app/bootstrap.php';

// Inicializa o roteador com as rotas definidas
$router = require __DIR__ . '/../app/routes.php';

// Despacha a requisição para o controlador apropriado
$router->dispatch();
