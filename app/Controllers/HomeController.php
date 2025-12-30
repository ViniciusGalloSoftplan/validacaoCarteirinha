<?php
namespace App\Controllers;

use App\Core\Controller;

class HomeController extends Controller
{
    public function index(): void
    {
        $error = \flash_get('error');
        $this->render('home/index', [
            'error' => $error,
            'title' => 'Validação de Carteirinhas - Prefeitura de Piracicaba'
        ]);
    }
}
