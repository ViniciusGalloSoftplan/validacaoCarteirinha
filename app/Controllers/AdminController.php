<?php

namespace App\Controllers;

use App\Core\Controller;
use App\DAO\CarteirinhaDAO;
use App\Services\ArquivoService;
use Exception;

class AdminController extends Controller
{
    /**
     * Exibe o formulário de upload de PDF
     */
    public function uploadForm()
    {
        // Verifica se o usuário está autenticado (você pode implementar sua lógica de autenticação aqui)
        // $this->verificarAutenticacao();
        
        $this->render('admin/upload_form', [
            'title' => 'Upload de Carteirinha',
            'error' => flash_get('error'),
            'success' => flash_get('success'),
            'old' => $_SESSION['old_input'] ?? []
        ], 'Upload de Carteirinha');
    }
    
    /**
     * Processa o upload do PDF
     */
    public function processarUpload()
    {
        // Verifica se o usuário está autenticado
        // $this->verificarAutenticacao();
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/upload');
        }

        // Armazena os dados do formulário para exibição em caso de erro
        $_SESSION['old_input'] = [
            'tipo' => $_POST['tipo'] ?? '',
            'numero' => $_POST['numero'] ?? ''
        ];

        $tipo = strtoupper(trim($_POST['tipo'] ?? ''));
        $numero = trim($_POST['numero'] ?? '');
        $arquivo = $_FILES['arquivo'] ?? null;

        // Validações
        if (empty($tipo) || !in_array($tipo, ['TEA', 'FIBRO'])) {
            flash_set('error', 'Tipo de carteirinha inválido');
            $this->redirect('/admin/upload');
        }

        if (empty($numero)) {
            flash_set('error', 'Número da carteirinha é obrigatório');
            $this->redirect('/admin/upload');
        }

        if (!$arquivo || $arquivo['error'] !== UPLOAD_ERR_OK) {
            flash_set('error', 'Selecione um arquivo PDF válido');
            $this->redirect('/admin/upload');
        }

        try {
            // Busca a carteirinha
            $dao = new CarteirinhaDAO();
            $carteirinha = $dao->buscarPorTipoNumero($tipo, $numero);
            
            if (!$carteirinha) {
                throw new Exception('Carteirinha não encontrada');
            }

            // Faz o upload do PDF
            $caminhoRelativo = ArquivoService::uploadPdf($arquivo, 'uploads/carteirinhas', 'carteirinha_' . $tipo . '_' . $carteirinha->card_id);
            
            if (!$caminhoRelativo) {
                throw new Exception('Falha ao fazer upload do arquivo');
            }
            
            // Remove o arquivo antigo, se existir
            if (!empty($carteirinha->pdf_path)) {
                ArquivoService::removerArquivo($carteirinha->pdf_path);
            }
            
            // Atualiza o caminho no banco de dados
            $sucesso = $dao->atualizarCaminhoPdf($carteirinha->card_id, $tipo, $caminhoRelativo);
            
            if (!$sucesso) {
                throw new Exception('Falha ao atualizar o banco de dados');
            }
            
            // Limpa os dados do formulário
            unset($_SESSION['old_input']);
            
            flash_set('success', 'PDF vinculado com sucesso à carteirinha ' . $tipo . '-' . $numero);
            $this->redirect('/admin/upload');
            
        } catch (Exception $e) {
            error_log('Erro ao processar upload: ' . $e->getMessage());
            flash_set('error', 'Erro: ' . $e->getMessage());
            $this->redirect('/admin/upload');
        }
    }
    
    /**
     * Verifica se o usuário está autenticado
     * (Implemente sua lógica de autenticação aqui)
     */
    private function verificarAutenticacao()
    {
        // Exemplo básico de verificação de autenticação
        if (!isset($_SESSION['usuario_autenticado']) || $_SESSION['usuario_autenticado'] !== true) {
            $this->redirect('/login');
        }
    }
}
