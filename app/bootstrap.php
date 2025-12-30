<?php
declare(strict_types=1);

/**
 * Bootstrap da aplicação
 * 
 * Este arquivo é responsável por carregar as configurações iniciais da aplicação,
 * como timezone, sessão, funções auxiliares e autoload de classes.
 */

// Configurações iniciais
error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('log_errors', '1');
ini_set('error_log', __DIR__ . '/../logs/error.log');

// Timezone
date_default_timezone_set('America/Sao_Paulo');

// Sessão
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_lifetime' => 86400, // 24 horas
        'cookie_httponly' => true,
        'cookie_secure' => isset($_SERVER['HTTPS']),
        'cookie_samesite' => 'Lax',
    ]);
}

// Cria o diretório de logs se não existir
if (!is_dir(__DIR__ . '/../logs')) {
    mkdir(__DIR__ . '/../logs', 0755, true);
}

// Funções de flash message
if (!function_exists('flash_set')) {
    /**
     * Define uma mensagem flash
     * 
     * @param string $key Chave da mensagem
     * @param string $message Conteúdo da mensagem
     * @return void
     */
    function flash_set(string $key, string $message): void {
        $_SESSION['flash'][$key] = $message;
    }
}

if (!function_exists('flash_get')) {
    /**
     * Obtém e remove uma mensagem flash
     * 
     * @param string $key Chave da mensagem
     * @return string|null Conteúdo da mensagem ou null se não existir
     */
    function flash_get(string $key): ?string {
        if (!empty($_SESSION['flash'][$key])) {
            $msg = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]);
            return $msg;
        }
        return null;
    }
}

// Autoload de classes personalizadas (para classes que não estão no composer)
spl_autoload_register(function ($class) {
    // Namespace base da aplicação
    $prefix = 'App\\';
    
    // Verifica se a classe usa o namespace da aplicação
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    // Obtém o caminho relativo da classe
    $relative_class = substr($class, $len);
    
    // Substitui o namespace pelo diretório base
    $file = __DIR__ . '/' . str_replace('\\', '/', $relative_class) . '.php';
    
    // Se o arquivo existir, carrega
    if (file_exists($file)) {
        require $file;
    }
});

// Funções auxiliares globais
if (!function_exists('base_url')) {
    /**
     * Retorna a URL base da aplicação
     * 
     * @param string $path Caminho a ser anexado à URL base
     * @return string URL completa
     */
    function base_url(string $path = ''): string {
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'];
        $base = rtrim(str_replace('public', '', dirname($_SERVER['SCRIPT_NAME'])), '/');
        
        return "$protocol://$host$base" . ($path ? '/' . ltrim($path, '/') : '');
    }
}

// Tratamento de erros
set_error_handler(function($errno, $errstr, $errfile, $errline) {
    if (!(error_reporting() & $errno)) {
        // Este código de erro não está em error_reporting
        return false;
    }
    
    $error = [
        'type' => $errno,
        'message' => $errstr,
        'file' => $errfile,
        'line' => $errline,
        'time' => date('Y-m-d H:i:s'),
        'uri' => $_SERVER['REQUEST_URI'] ?? '',
        'ip' => $_SERVER['REMOTE_ADDR'] ?? ''
    ];
    
    // Log do erro
    error_log(json_encode($error) . PHP_EOL, 3, __DIR__ . '/../logs/error.log');
    
    // Exibe erro detalhado em ambiente de desenvolvimento
    if (getenv('APP_ENV') === 'development') {
        echo "<pre>\nErro: {$error['message']}\n";
        echo "Arquivo: {$error['file']} (Linha: {$error['line']})\n";
        echo "URL: {$error['uri']}\n";
        echo "IP: {$error['ip']}\n";
        echo "Hora: {$error['time']}\n</pre>";
    } else {
        // Em produção, exibe uma mensagem genérica
        echo "Ocorreu um erro inesperado. Por favor, tente novamente mais tarde.";
    }
    
    return true; // Não executar o manipulador de erros interno do PHP
});

// Tratamento de exceções não capturadas
set_exception_handler(function($e) {
    $error = [
        'type' => get_class($e),
        'message' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine(),
        'trace' => $e->getTraceAsString(),
        'time' => date('Y-m-d H:i:s'),
        'uri' => $_SERVER['REQUEST_URI'] ?? '',
        'ip' => $_SERVER['REMOTE_ADDR'] ?? ''
    ];
    
    // Log do erro
    error_log(json_encode($error) . PHP_EOL, 3, __DIR__ . '/../logs/error.log');
    
    // Exibe erro detalhado em ambiente de desenvolvimento
    if (getenv('APP_ENV') === 'development') {
        echo "<pre>\nErro: {$error['message']}\n";
        echo "Tipo: {$error['type']}\n";
        echo "Arquivo: {$error['file']} (Linha: {$error['line']})\n";
        echo "URL: {$error['uri']}\n";
        echo "IP: {$error['ip']}\n";
        echo "Hora: {$error['time']}\n";
        echo "Stack Trace:\n{$error['trace']}\n</pre>";
    } else {
        // Em produção, exibe uma mensagem genérica
        echo "Ocorreu um erro inesperado. Por favor, tente novamente mais tarde.";
    }
});

// Define o ambiente da aplicação
if (!defined('APP_ENV')) {
    define('APP_ENV', getenv('APP_ENV') ?: 'production');
}
