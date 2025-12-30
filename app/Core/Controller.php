<?php
namespace App\Core;

class Controller
{
    protected function render(string $view, array $data = [], string $title = 'Validação de Carteirinhas')
    {
        extract($data);
        ob_start();
        require __DIR__ . '/../Views/' . $view . '.php';
        $content = ob_get_clean();
        require __DIR__ . '/../Views/layouts/base.php';
    }

    protected function redirect(string $path): void
    {
        $base = \App\Config\Config::BASE_URL;
        header('Location: ' . rtrim($base, '/') . '/' . ltrim($path, '/'));
        exit;
    }
}
