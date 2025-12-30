<?php
namespace App\Controllers;

use App\Core\Controller;
use App\DAO\CarteirinhaDAO;
use App\Services\ArquivoService;
use Exception;
use PDOException;

class ValidacaoController extends Controller
{
    /**
     * Exibe o formulário de validação
     */
    public function index(): void
    {
        $this->render('validacao/index', [
            'title' => 'Validar Carteirinha',
            'error' => flash_get('error'),
            'old' => $_SESSION['old_input'] ?? []
        ]);
        
        unset($_SESSION['old_input']);
    }
    
    /**
     * Exibe o PDF da carteirinha
     * 
     * @param string $tipo Tipo da carteirinha (TEA ou FIBRO)
     * @param int $id ID da carteirinha
     */
    public function exibirPdf(string $tipo, int $id)
    {
        try {
            // Log de depuração
            error_log("=== INÍCIO exibirPdf ===");
            error_log("Tentando exibir PDF - Tipo: $tipo, ID: $id");
            error_log("DOCUMENT_ROOT: " . $_SERVER['DOCUMENT_ROOT']);
            
            $dao = new CarteirinhaDAO();
            $carteirinha = $dao->buscarPorTipoNumeroCodigo($tipo, $id, '');
            
            if (!$carteirinha) {
                error_log("Carteirinha não encontrada - Tipo: $tipo, ID: $id");
                header('HTTP/1.0 404 Not Found');
                echo 'Carteirinha não encontrada';
                exit;
            }
            
            error_log("Carteirinha encontrada - ID: {$carteirinha->card_id}, Nome: {$carteirinha->usr_nm}");
            error_log("card_url: " . ($carteirinha->card_url ?? 'NULL'));
            
            if (empty($carteirinha->card_url)) {
                error_log("URL do PDF não encontrada para a carteirinha - Tipo: $tipo, ID: $id");
                header('HTTP/1.0 404 Not Found');
                echo 'Arquivo PDF não encontrado para esta carteirinha';
                exit;
            }
            
            // Caminho completo para o arquivo
            $caminhoArquivo = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']) . '/validacaoCarteirinha/public/' . ltrim($carteirinha->card_url, '/');
            $caminhoArquivo = str_replace('//', '/', $caminhoArquivo); // Remove barras duplas
            
            error_log("Caminho completo do arquivo: " . $caminhoArquivo);
            
            if (!file_exists($caminhoArquivo)) {
                error_log("ERRO: Arquivo não encontrado no caminho: $caminhoArquivo");
                error_log("Verificando se o diretório existe: " . dirname($caminhoArquivo));
                error_log("Conteúdo do diretório: " . print_r(scandir(dirname($caminhoArquivo)), true));
                
                header('HTTP/1.0 404 Not Found');
                echo 'Arquivo PDF não encontrado no servidor: ' . htmlspecialchars($caminhoArquivo);
                exit;
            }
            
            error_log("Tamanho do arquivo: " . filesize($caminhoArquivo) . " bytes");
            
            // Define os cabeçalhos para exibir o PDF no navegador
            header('Content-Type: application/pdf');
            header('Content-Disposition: inline; filename="' . basename($caminhoArquivo) . '"');
            header('Content-Length: ' . filesize($caminhoArquivo));
            
            error_log("Enviando cabeçalhos...");
            
            // Lê e exibe o conteúdo do arquivo
            readfile($caminhoArquivo);
            error_log("Arquivo enviado com sucesso!");
            exit;
            
        } catch (Exception $e) {
            error_log('Erro ao exibir PDF: ' . $e->getMessage());
            header('HTTP/1.0 500 Internal Server Error');
            echo 'Erro ao carregar o arquivo';
            exit;
        }
    }
    
    /**
     * Faz o upload de um arquivo PDF para uma carteirinha
     * 
     * @param int $cardId ID da carteirinha
     * @param string $tipo Tipo da carteirinha (TEA ou FIBRO)
     * @param array $arquivo Array $_FILES com o arquivo enviado
     * @return bool True em caso de sucesso, False em caso de erro
     */
    public function uploadPdf(int $cardId, string $tipo, array $arquivo): bool
    {
        try {
            // Faz o upload do arquivo
            $caminhoRelativo = ArquivoService::uploadPdf($arquivo, 'uploads/carteirinhas', 'carteirinha_' . $tipo . '_' . $cardId);
            
            if (!$caminhoRelativo) {
                return false;
            }
            
            // Atualiza o caminho do arquivo no banco de dados
            $dao = new CarteirinhaDAO();
            return $dao->atualizarCaminhoPdf($cardId, $tipo, $caminhoRelativo);
            
        } catch (Exception $e) {
            error_log('Erro ao fazer upload do PDF: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Processa a consulta de uma carteirinha
     */
    public function consultar()
    {
        // Inicia a sessão se ainda não estiver iniciada
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Log dos dados recebidos
        error_log("Dados do POST: " . print_r($_POST, true));

        // Verifica se os campos obrigatórios foram preenchidos
        if (empty($_POST['tipo']) || empty($_POST['numero']) || empty($_POST['codigo'])) {
            \flash_set('error', 'Todos os campos são obrigatórios.');
            $_SESSION['old_input'] = $_POST;
            $this->redirect('');
        }

        $tipo = strtoupper(trim($_POST['tipo']));
        $numero = trim($_POST['numero']); // Mantém como string
        $codigo = trim($_POST['codigo']);
        
        // Log dos dados processados
        error_log("Dados processados - Tipo: $tipo, Número: $numero, Código: $codigo");

        $erros = [];

        // Validações básicas
        if (empty($tipo) || !in_array($tipo, ['TEA', 'FIBRO'])) {
            $erros[] = 'Selecione um tipo de carteirinha válido.';
        }
        
        if (empty($numero)) {
            $erros[] = 'O número da carteirinha é obrigatório.';
        }
        
        if (empty($codigo)) {
            $erros[] = 'O código de validação é obrigatório.';
        }
        
        // Se houver erros, retorna para o formulário
        if (!empty($erros)) {
            foreach ($erros as $erro) {
                \flash_set('error', $erro);
            }
            
            // Armazena os dados antigos para preencher o formulário novamente
            $_SESSION['old_input'] = [
                'tipo' => $tipo,
                'numero' => $numero,
                'codigo' => $codigo
            ];
            
            $this->redirect('');
        }

        try {
            error_log("Iniciando busca no banco de dados - Tipo: $tipo, Número: $numero");
            
            // Busca a carteirinha no banco de dados
            $dao = new CarteirinhaDAO();
            
            // Remove caracteres não numéricos do número da carteirinha para busca
            $numeroLimpo = preg_replace('/[^0-9]/', '', $numero);
            
            // Tenta encontrar a carteirinha com o número limpo primeiro
            $carteirinha = $dao->buscarPorTipoNumeroCodigo($tipo, $numeroLimpo, $codigo);
            
            // Se não encontrar, tenta com o número original (caso já esteja no formato limpo)
            if (!$carteirinha && $numeroLimpo !== $numero) {
                $carteirinha = $dao->buscarPorTipoNumeroCodigo($tipo, $numero, $codigo);
            }

            // Verifica se a carteirinha foi encontrada
            if (!$carteirinha) {
                $mensagemErro = "Carteirinha não encontrada. Tipo: $tipo, Número: $numero, Código: $codigo";
                error_log($mensagemErro);
                
                // Verifica se o número ou código estão incorretos
                $carteirinhaPorNumero = $dao->buscarPorTipoNumero($tipo, $numeroLimpo);
                
                if ($carteirinhaPorNumero) {
                    // Se encontrou pelo número mas o código está errado
                    \flash_set('error', 'Código de validação incorreto. Por favor, verifique o código e tente novamente.');
                } else {
                    // Se não encontrou nem pelo número
                    \flash_set('error', 'Carteirinha não encontrada. Verifique os dados informados.');
                }
                
                // Armazena os dados para exibição no formulário
                $_SESSION['old_input'] = [
                    'tipo' => $tipo,
                    'numero' => $numero,
                    'codigo' => $codigo
                ];
                
                $this->redirect('');
            }
            
            error_log("Carteirinha encontrada - ID: " . $carteirinha->card_id);
            
            // Verifica o status da carteirinha
            if ($carteirinha->card_status !== 'EM') {
                $statusFormatado = $this->obterStatusFormatado($carteirinha->card_status);
                \flash_set('error', "Esta carteirinha está com o status: {$statusFormatado}.");
                
                // Armazena os dados para exibição no formulário
                $_SESSION['old_input'] = [
                    'tipo' => $tipo,
                    'numero' => $numero,
                    'codigo' => $codigo
                ];
                
                $this->redirect('');
            }

            // Verifica se a carteirinha está vencida
            $hoje = new \DateTime();
            $dataValidade = new \DateTime($carteirinha->card_valid);
            
            if ($dataValidade < $hoje) {
                $dataFormatada = $dataValidade->format('d/m/Y');
                \flash_set('error', "Esta carteirinha está vencida desde {$dataFormatada}.");
                
                // Armazena os dados para exibição no formulário
                $_SESSION['old_input'] = [
                    'tipo' => $tipo,
                    'numero' => $numero,
                    'codigo' => $codigo
                ];
                
                $this->redirect('');
            }

            // Prepara os dados para exibição
            $dados = [
                'tipo' => $tipo,
                'id' => $carteirinha->card_id,
                'numero' => $carteirinha->card_num,
                'nome' => $carteirinha->usr_nm,
                'cpf' => $carteirinha->usr_doc_cpf,
                'data_emissao' => $carteirinha->card_dt_emission ? date('d/m/Y', strtotime($carteirinha->card_dt_emission)) : 'Não informada',
                'data_validade' => $carteirinha->card_valid ? date('d/m/Y', strtotime($carteirinha->card_valid)) : 'Não informada',
                'data_validacao' => date('d/m/Y H:i:s'),
                'status' => $this->obterStatusFormatado($carteirinha->card_status),
                'tipo_sanguineo' => $carteirinha->usr_blood ?? 'Não informado',
                'cid' => $carteirinha->usr_cid ?? 'Não informado',
                'rg' => $carteirinha->usr_doc_rg ?? 'Não informado',
                'naturalidade' => $carteirinha->usr_birthplace ?? 'Não informada',
                'card_url' => $carteirinha->card_url ?? null,
                'foto' => $carteirinha->usr_photo
            ];
            
            // Log de depuração dos dados
            error_log('=== DADOS DA CARTEIRINHA ===');
            error_log('ID: ' . $dados['id']);
            error_log('Tipo: ' . $dados['tipo']);
            error_log('Número: ' . $dados['numero']);
            error_log('Card URL: ' . ($dados['card_url'] ?? 'NULL'));
            error_log('Tipo de usr_photo: ' . gettype($carteirinha->usr_photo));
            error_log('Tamanho de usr_photo: ' . ($carteirinha->usr_photo ? strlen($carteirinha->usr_photo) : '0'));
            error_log('Tem foto: ' . (!empty($dados['foto']) ? 'sim' : 'não'));
            
            // Log detalhado para depuração
            error_log('=== DADOS COMPLETOS DA CARTEIRINHA ===');
            error_log(print_r($dados, true));
            
            // Log do objeto carteirinha
            error_log('=== OBJETO CARTEIRINHA ===');
            error_log('card_id: ' . $carteirinha->card_id);
            error_log('usr_photo type: ' . gettype($carteirinha->usr_photo));
            error_log('usr_photo size: ' . ($carteirinha->usr_photo ? strlen($carteirinha->usr_photo) : '0'));
            error_log('usr_photo first 10 bytes: ' . ($carteirinha->usr_photo ? bin2hex(substr($carteirinha->usr_photo, 0, 10)) : 'NULL'));

            // Exibe o resultado diretamente
            $this->render('validacao/resultado', [ 
                'dados' => $dados, 
                'title' => 'Resultado da Validação - ' . $dados['tipo'] . ' - ' . $dados['numero']
            ]);
            
        } catch (Exception $e) {
            // Log detalhado do erro
            error_log('Erro ao validar carteirinha: ' . $e->getMessage());
            error_log('Arquivo: ' . $e->getFile() . ' - Linha: ' . $e->getLine());
            error_log('Stack trace: ' . $e->getTraceAsString());
            
            // Mensagem genérica para o usuário
            \flash_set('error', 'Ocorreu um erro ao processar sua solicitação. Por favor, tente novamente.');
            $this->redirect('');
        }
    }
    
    /**
     * Retorna o status formatado para exibição
     */
    private function obterStatusFormatado(string $status): string
    {
        $statusMap = [
            'EM' => 'Válida',
            'BL' => 'Bloqueada',
            'VE' => 'Vencida'
        ];
        
        return $statusMap[$status] ?? 'Desconhecido';
    }
}
