<?php
namespace App\Services;

class ArquivoService
{
    /**
     * Faz o upload de um arquivo PDF e retorna o caminho relativo
     * 
     * @param array $arquivo Array $_FILES do arquivo enviado
     * @param string $pastaDestino Pasta de destino relativa à pasta public
     * @param string $prefixo Prefixo para o nome do arquivo
     * @return string|false Caminho relativo do arquivo ou false em caso de erro
     */
    public static function uploadPdf(array $arquivo, string $pastaDestino = 'uploads/carteirinhas', string $prefixo = 'carteirinha')
    {
        // Verifica se houve erro no upload
        if ($arquivo['error'] !== UPLOAD_ERR_OK) {
            error_log("Erro no upload do arquivo: " . $arquivo['error']);
            return false;
        }

        // Verifica se é um PDF
        $tipoArquivo = mime_content_type($arquivo['tmp_name']);
        if ($tipoArquivo !== 'application/pdf') {
            error_log("Tipo de arquivo inválido: " . $tipoArquivo);
            return false;
        }

        // Cria a pasta de destino se não existir
        $caminhoCompleto = $_SERVER['DOCUMENT_ROOT'] . '/validacaoCarteirinha/public/' . trim($pastaDestino, '/');
        if (!is_dir($caminhoCompleto)) {
            if (!mkdir($caminhoCompleto, 0755, true)) {
                error_log("Falha ao criar diretório: " . $caminhoCompleto);
                return false;
            }
        }

        // Gera um nome único para o arquivo
        $extensao = pathinfo($arquivo['name'], PATHINFO_EXTENSION);
        $nomeArquivo = uniqid($prefixo . '_') . '.' . $extensao;
        $caminhoArquivo = $caminhoCompleto . '/' . $nomeArquivo;
        $caminhoRelativo = $pastaDestino . '/' . $nomeArquivo;

        // Move o arquivo para o diretório de destino
        if (move_uploaded_file($arquivo['tmp_name'], $caminhoArquivo)) {
            return $caminhoRelativo;
        }

        error_log("Falha ao mover o arquivo para: " . $caminhoArquivo);
        return false;
    }

    /**
     * Remove um arquivo
     * 
     * @param string $caminhoRelativo Caminho relativo ao diretório public
     * @return bool True em caso de sucesso, False em caso de erro
     */
    public static function removerArquivo(string $caminhoRelativo): bool
    {
        $caminhoCompleto = $_SERVER['DOCUMENT_ROOT'] . '/validacaoCarteirinha/public/' . ltrim($caminhoRelativo, '/');
        
        if (file_exists($caminhoCompleto) && is_file($caminhoCompleto)) {
            return unlink($caminhoCompleto);
        }
        
        return false;
    }
}
