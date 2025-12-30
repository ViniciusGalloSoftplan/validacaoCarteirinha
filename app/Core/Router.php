<?php

namespace App\Core;

class Router
{
    private $routes = [];
    private $basePath = '';

    public function __construct($basePath = '')
    {
        $this->basePath = rtrim($basePath, '/');
    }

    public function addRoute($method, $path, $handler, $name = null)
    {
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $path,
            'handler' => $handler,
            'name' => $name
        ];
        return $this;
    }

    public function get($path, $handler, $name = null)
    {
        return $this->addRoute('GET', $path, $handler, $name);
    }

    public function post($path, $handler, $name = null)
    {
        return $this->addRoute('POST', $path, $handler, $name);
    }

    public function match($methods, $path, $handler, $name = null)
    {
        if (!is_array($methods)) {
            $methods = [$methods];
        }
        
        foreach ($methods as $method) {
            $this->addRoute($method, $path, $handler, $name);
        }
        
        return $this;
    }

    public function getRoutes()
    {
        return $this->routes;
    }

    public function dispatch()
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = $this->getCurrentUri();

        foreach ($this->routes as $route) {
            // Verifica se o método HTTP corresponde
            if ($route['method'] !== $method) {
                continue;
            }

            // Converte a rota em um padrão regex
            $pattern = $this->convertToRegex($route['path']);
            
            // Verifica se a URI atual corresponde ao padrão da rota
            if (preg_match($pattern, $uri, $matches)) {
                // Remove o match completo do array
                array_shift($matches);
                
                // Chama o handler com os parâmetros
                return $this->callHandler($route['handler'], $matches);
            }
        }

        // Nenhuma rota encontrada
        return $this->handleNotFound();
    }

    private function callHandler($handler, $params = [])
    {
        if (is_callable($handler)) {
            return call_user_func_array($handler, $params);
        }

        // Se for uma string no formato 'Controller@method'
        if (is_string($handler) && strpos($handler, '@') !== false) {
            list($controller, $method) = explode('@', $handler, 2);
            $controller = 'App\\Controllers\\' . $controller;
            
            if (class_exists($controller)) {
                $controllerInstance = new $controller();
                
                if (method_exists($controllerInstance, $method)) {
                    return call_user_func_array([$controllerInstance, $method], $params);
                }
            }
        }

        throw new \Exception("Handler inválido");
    }

    private function convertToRegex($path)
    {
        // Escapa barras
        $pattern = str_replace('/', '\/', $path);
        
        // Converte parâmetros {param} para regex
        $pattern = preg_replace('/\{([^\/]+)\}/', '(?P<$1>[^\/]+)', $pattern);
        
        // Adiciona delimitadores e âncoras
        return '/^' . $pattern . '$/';
    }

    private function getCurrentUri()
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri = str_replace($this->basePath, '', $uri);
        return '/' . trim($uri, '/');
    }

    private function handleNotFound()
    {
        http_response_code(404);
        echo '<h1>404 - Página não encontrada</h1>';
        exit;
    }
}
