<?php

use App\Core\Router;

// Cria uma nova instância do roteador
$router = new Router('/validacaoCarteirinha/public');

// Rotas da aplicação
$router->get('', 'ValidacaoController@index', 'home');
$router->get('home', 'ValidacaoController@index');
$router->get('validacao', 'ValidacaoController@index');

// Processamento do formulário
$router->post('consultar', 'ValidacaoController@consultar');

// Rotas para exibição de PDF
$router->get('validacao/pdf/{tipo}/{id}', 'ValidacaoController@exibirPdf', 'pdf.view');
$router->get('validacao/{tipo}/{id}/pdf', 'ValidacaoController@exibirPdf', 'pdf.alternative');

return $router;
