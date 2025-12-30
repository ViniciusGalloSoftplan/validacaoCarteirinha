<?php
namespace App\DAO;

use App\Core\Database;
use App\Models\Carteirinha;
use PDO;
use PDOException;
use Exception;

class CarteirinhaDAO
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
        $this->criarTabelaLogSeNaoExistir();
        
        // Verificação de depuração - remover depois
        $this->verificarConexaoEDados();
    }
    
    /**
     * Método temporário para verificação de depuração
     */
    private function verificarConexaoEDados(): void
    {
        try {
            // Verificar se a tabela existe
            $tabelas = $this->db->query("SHOW TABLES LIKE 'tb_usr_card'")->rowCount();
            error_log("Tabela tb_usr_card existe? " . ($tabelas > 0 ? 'Sim' : 'Não'));
            
            // Verificar se existem registros
            $count = $this->db->query("SELECT COUNT(*) as total FROM tb_usr_card")->fetch(PDO::FETCH_ASSOC);
            error_log("Total de registros em tb_usr_card: " . $count['total']);
            
            // Verificar se o registro com número '00001' existe
            $stmt = $this->db->prepare("SELECT * FROM tb_usr_card WHERE card_num = '00001' LIMIT 1");
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($result) {
                error_log("=== REGISTRO ENCONTRADO DIRETAMENTE NO BANCO ===");
                error_log("ID: " . ($result['card_id'] ?? 'N/A'));
                error_log("Número: " . ($result['card_num'] ?? 'N/A'));
                error_log("Código QR: " . ($result['card_qr'] ?? 'N/A'));
                error_log("Status: " . ($result['card_status'] ?? 'N/A'));
                error_log("Código QR (hex): " . bin2hex($result['card_qr'] ?? ''));
            } else {
                error_log("=== NENHUM REGISTRO ENCONTRADO COM O NÚMERO '00001' ===");
                
                // Verificar se há algum registro que contenha parte do código
                $stmt = $this->db->query("SELECT card_num, card_qr FROM tb_usr_card WHERE card_qr LIKE '%7s5ORyCz%' LIMIT 5");
                $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
                if (!empty($results)) {
                    error_log("=== REGISTROS QUE CONTÊM PARTE DO CÓDIGO ===");
                    foreach ($results as $row) {
                        error_log("Número: " . $row['card_num'] . ", Código: " . $row['card_qr']);
                    }
                } else {
                    error_log("Nenhum registro encontrado com parte do código '7s5ORyCz'");
                }
            }
            
        } catch (Exception $e) {
            error_log("Erro na verificação de depuração: " . $e->getMessage());
        }
    }

    /**
     * Busca uma carteirinha por tipo, número e código QR
     * 
     * @param string $tipo 'TEA' ou 'FIBRO'
     * @param string $numero Número da carteirinha
     * @param string $codigo Código QR (card_qr)
     * @return Carteirinha|null Retorna o objeto Carteirinha ou null se não encontrado
     */
    public function buscarPorTipoNumeroCodigo(string $tipo, string $numero, string $codigo): ?Carteirinha
    {
        error_log("=== BUSCA DE CARTEIRINHA ===");
        error_log("Tipo: $tipo, Número: $numero, Código: $codigo");
        
        try {
            // Determina a tabela com base no tipo
            $tabela = ($tipo === 'TEA') ? 'tb_usr_card' : 'tb_usr_card_fibro';
            
            // Consulta para buscar a carteirinha
            $sql = "
                SELECT c.*, c.url_photo as card_url,
                       u.usr_nm, u.usr_doc_cpf, u.usr_dtn, u.usr_blood, 
                       u.usr_cid, u.usr_doc_rg, u.usr_birthplace, c.url_photo
                FROM {$tabela} c
                INNER JOIN tb_usr_info u ON c.usr_id = u.usr_id
                WHERE c.card_num = :numero 
                AND c.card_qr = :codigo
                LIMIT 1
            ";
            
            // Log da estrutura da tabela para depuração
            try {
                $columns = $this->db->query("SHOW COLUMNS FROM {$tabela}")->fetchAll(PDO::FETCH_COLUMN);
                error_log("Colunas na tabela {$tabela}: " . print_r($columns, true));
            } catch (Exception $e) {
                error_log("Erro ao verificar colunas da tabela: " . $e->getMessage());
            }
            
            // Log dos parâmetros
            error_log("=== PARÂMETROS DA BUSCA ===");
            error_log("Tipo: " . $tipo);
            error_log("Número: " . $numero . " (tamanho: " . strlen($numero) . ")");
            error_log("Código: " . $codigo . " (tamanho: " . strlen($codigo) . ")");
            error_log("Tabela: " . $tabela);
            
            // Verificar conexão com o banco de dados
            error_log("=== VERIFICAÇÃO DE CONEXÃO COM O BANCO ===");
            error_log("Status da conexão: " . ($this->db ? "Conectado" : "Desconectado"));
            
            // Verificar se a tabela existe
            $tableCheck = $this->db->query("SHOW TABLES LIKE '{$tabela}'")->rowCount() > 0;
            error_log("Tabela {$tabela} existe? " . ($tableCheck ? "Sim" : "Não"));
            
            // Verificar se existem registros na tabela
            $count = $this->db->query("SELECT COUNT(*) as total FROM {$tabela}")->fetch(PDO::FETCH_ASSOC);
            error_log("Total de registros em {$tabela}: " . $count['total']);
            
            // Verificar se existe algum registro com o número fornecido
            $checkNumero = $this->db->prepare("SELECT COUNT(*) as total FROM {$tabela} WHERE card_num = :numero");
            $checkNumero->bindValue(':numero', $numero, PDO::PARAM_STR);
            $checkNumero->execute();
            $numResult = $checkNumero->fetch(PDO::FETCH_ASSOC);
            error_log("Registros com o número {$numero}: " . $numResult['total']);
            
            // Executar a consulta principal
            error_log("=== EXECUTANDO CONSULTA PRINCIPAL ===");
            $sqlDebug = str_replace(["\n", "    "], " ", $sql);
            $sqlDebug = str_replace(":numero", "'" . $numero . "'", $sqlDebug);
            $sqlDebug = str_replace(":codigo", "'" . $codigo . "'", $sqlDebug);
            error_log("SQL: " . $sqlDebug);
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':numero', $numero, PDO::PARAM_STR);
            $stmt->bindValue(':codigo', $codigo, PDO::PARAM_STR);
            
            if (!$stmt->execute()) {
                $error = $stmt->errorInfo();
                error_log("Erro na execução da consulta SQL: " . print_r($error, true));
                return null;
            }
            
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$row) {
                error_log("=== NENHUM RESULTADO ENCONTRADO ===");
                
                // Verificação 1: Buscar por número exato
                $checkNumero = $this->db->prepare("SELECT card_num, card_qr, card_status FROM {$tabela} WHERE card_num = :numero LIMIT 1");
                $checkNumero->bindValue(':numero', $numero, PDO::PARAM_STR);
                $checkNumero->execute();
                $numRow = $checkNumero->fetch(PDO::FETCH_ASSOC);
                
                if ($numRow) {
                    error_log("=== REGISTRO ENCONTRADO PELO NÚMERO ===");
                    error_log("Número: " . $numRow['card_num']);
                    error_log("Código no banco: " . ($numRow['card_qr'] ?? 'N/A'));
                    error_log("Código fornecido: " . $codigo);
                    
                    // Verificação 2: Comparação exata dos códigos
                    $codigoBanco = $numRow['card_qr'] ?? '';
                    $codigoFornecido = trim($codigo);
                    $codigoIgual = ($codigoBanco === $codigoFornecido) ? 'SIM' : 'NÃO';
                    
                    error_log("Comparação exata dos códigos: " . $codigoIgual);
                    
                    // Verificação 3: Comparação case-insensitive
                    $codigoIgualCI = (strcasecmp($codigoBanco, $codigoFornecido) === 0) ? 'SIM' : 'NÃO';
                    error_log("Comparação case-insensitive: " . $codigoIgualCI);
                    
                    // Verificação 4: Comprimentos
                    error_log("Tamanho do código no banco: " . strlen($codigoBanco));
                    error_log("Tamanho do código fornecido: " . strlen($codigoFornecido));
                    
                    // Verificação 5: Caracteres especiais/ocultos
                    error_log("Código no banco (hex): " . bin2hex($codigoBanco));
                    error_log("Código fornecido (hex): " . bin2hex($codigoFornecido));
                    
                    // Verificação 6: Buscar por código exato para ver se existe
                    $checkCodigo = $this->db->prepare("SELECT COUNT(*) as total FROM {$tabela} WHERE card_qr = :codigo");
                    $checkCodigo->bindValue(':codigo', $codigoFornecido, PDO::PARAM_STR);
                    $checkCodigo->execute();
                    $codigoResult = $checkCodigo->fetch(PDO::FETCH_ASSOC);
                    error_log("Total de registros com o código fornecido: " . ($codigoResult['total'] ?? 0));
                    
                    // Verificação 7: Buscar por código case-insensitive
                    $checkCodigoCI = $this->db->prepare("SELECT COUNT(*) as total FROM {$tabela} WHERE LOWER(card_qr) = LOWER(:codigo)");
                    $checkCodigoCI->bindValue(':codigo', $codigoFornecido, PDO::PARAM_STR);
                    $checkCodigoCI->execute();
                    $codigoCIResult = $checkCodigoCI->fetch(PDO::FETCH_ASSOC);
                    error_log("Total de registros com o código (case-insensitive): " . ($codigoCIResult['total'] ?? 0));
                    
                } else {
                    error_log("=== NENHUM REGISTRO ENCONTRADO COM O NÚMERO {$numero} ===");
                    
                    // Verificar se o número existe em outra tabela
                    $outraTabela = ($tipo === 'TEA') ? 'tb_usr_card_fibro' : 'tb_usr_card';
                    $checkOutraTabela = $this->db->prepare("SELECT COUNT(*) as total FROM {$outraTabela} WHERE card_num = :numero");
                    $checkOutraTabela->bindValue(':numero', $numero, PDO::PARAM_STR);
                    $checkOutraTabela->execute();
                    $outraTabelaResult = $checkOutraTabela->fetch(PDO::FETCH_ASSOC);
                    
                    if ($outraTabelaResult && $outraTabelaResult['total'] > 0) {
                        error_log("ATENÇÃO: O número {$numero} foi encontrado na tabela {$outraTabela} (tipo diferente)");
                    }
                }
                
                return null;
            }
            
            // Mapeia os dados para o objeto Carteirinha
            $carteirinha = new Carteirinha();
            $carteirinha->card_id = (int)$row['card_id'];
            $carteirinha->usr_id = (int)$row['usr_id'];
            $carteirinha->card_num = $row['card_num'];
            $carteirinha->card_dt_emission = $row['card_dt_emission'];
            $carteirinha->card_valid = $row['card_valid'];
            $carteirinha->card_qr = $row['card_qr'];
            $carteirinha->card_status = $row['card_status'];
            $carteirinha->card_emission_type = $row['card_emission_type'];
            
            // Define o caminho do arquivo PDF, se existir
            error_log('Dados retornados do banco: ' . print_r($row, true));
            
            if (isset($row['card_url']) && !empty($row['card_url'])) {
                $carteirinha->card_url = $row['card_url'];
                error_log("Card URL definido: " . $carteirinha->card_url);
            } else {
                error_log("Card URL NÃO encontrado nos dados da carteirinha");
                $carteirinha->card_url = null;
            }
            
            // Dados do usuário
            $carteirinha->usr_nm = $row['usr_nm'];
            $carteirinha->usr_doc_cpf = $row['usr_doc_cpf'];
            $carteirinha->usr_dtn = $row['usr_dtn'];
            $carteirinha->usr_blood = $row['usr_blood'];
            $carteirinha->usr_cid = $row['usr_cid'];
            $carteirinha->usr_doc_rg = $row['usr_doc_rg'] ?? null;
            $carteirinha->usr_birthplace = $row['usr_birthplace'] ?? null;
            
            // Log para depuração da foto
            if (isset($row['url_photo']) && !empty($row['url_photo'])) {
                error_log('Tipo de url_photo: ' . gettype($row['url_photo']));
                error_log('Tamanho de url_photo: ' . strlen($row['url_photo']));
                $carteirinha->usr_photo = $row['url_photo'];
                error_log('Foto atribuída a partir de url_photo');
            } else if (isset($row['usr_photo']) && !empty($row['usr_photo'])) {
                error_log('Tipo de usr_photo: ' . gettype($row['usr_photo']));
                error_log('Tamanho de usr_photo: ' . strlen($row['usr_photo']));
                $carteirinha->usr_photo = $row['usr_photo'];
                error_log('Foto atribuída a partir de usr_photo');
            } else {
                error_log('Nenhuma foto encontrada nos campos url_photo ou usr_photo');
                $carteirinha->usr_photo = null;
            }
            
            // Define o tipo da carteirinha
            $carteirinha->tipo = $tipo;
            
            return $carteirinha;
            
        } catch (PDOException $e) {
            $errorInfo = $e->errorInfo;
            error_log('Erro PDO ao buscar carteirinha: ' . $e->getMessage());
            error_log('SQL State: ' . $errorInfo[0]);
            error_log('Driver Code: ' . $errorInfo[1]);
            error_log('Error Message: ' . $errorInfo[2]);
            return null;
        }
    }

    /**
     * Registra a validação de uma carteirinha em uma tabela de log
     * 
     * @param int $card_id ID da carteirinha
     * @param string $tipo 'TEA' ou 'FIBRO'
     * @return bool True em caso de sucesso, False em caso de erro
     */
    public function registrarValidacao(int $card_id, string $tipo): bool
    {
        try {
            // Determina a tabela de origem com base no tipo
            $tabela_origem = ($tipo === 'TEA') ? 'tb_usr_card' : 'tb_usr_card_fibro';
            
            // Verifica se a tabela de log existe, se não existir, a cria
            $this->criarTabelaLogSeNaoExistir();
            
            // Obtém o endereço IP do usuário
            $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
            $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'Desconhecido';
            $data_hora = date('Y-m-d H:i:s');
            
            // Prepara a consulta SQL para inserir o log de validação
            $sql = "
                INSERT INTO tb_usr_card_validation_log 
                (card_id, card_type, validation_date, ip_address, user_agent)
                VALUES (:card_id, :card_type, :validation_date, :ip_address, :user_agent)
            ";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':card_id', $card_id, PDO::PARAM_INT);
            $stmt->bindValue(':card_type', $tipo, PDO::PARAM_STR);
            $stmt->bindValue(':validation_date', $data_hora, PDO::PARAM_STR);
            $stmt->bindValue(':ip_address', $ip, PDO::PARAM_STR);
            $stmt->bindValue(':user_agent', $user_agent, PDO::PARAM_STR);
            
            return $stmt->execute();
            
        } catch (PDOException $e) {
            error_log('Erro ao registrar validação: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Cria a tabela de log de validações se ela não existir
     */
    private function criarTabelaLogSeNaoExistir(): void
    {
        try {
            $sql = "
                CREATE TABLE IF NOT EXISTS tb_usr_card_validation_log (
                    log_id INT AUTO_INCREMENT PRIMARY KEY,
                    card_id INT NOT NULL,
                    card_type ENUM('TEA', 'FIBRO') NOT NULL,
                    validation_date DATETIME NOT NULL,
                    ip_address VARCHAR(45) NOT NULL,
                    user_agent TEXT,
                    INDEX idx_card_id (card_id),
                    INDEX idx_validation_date (validation_date)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
            ";
            
            $this->db->exec($sql);
            
        } catch (PDOException $e) {
            error_log('Erro ao criar tabela de log de validações: ' . $e->getMessage());
            // Em um ambiente de produção, você pode querer lançar a exceção ou registrar em um log
        }
    }
    
    /**
     * Atualiza o caminho do arquivo PDF de uma carteirinha
     * 
     * @param int $card_id ID da carteirinha
     * @param string $tipo 'TEA' ou 'FIBRO'
     * @param string $pdf_path Caminho relativo do arquivo PDF
     * @return bool True em caso de sucesso, False em caso de erro
     */
    /**
     * Busca uma carteirinha por tipo e número
     * 
     * @param string $tipo 'TEA' ou 'FIBRO'
     * @param string $numero Número da carteirinha
     * @return Carteirinha|bool Retorna o objeto Carteirinha, true se existir (mas sem dados completos) ou false em caso de erro
     */
    public function buscarPorTipoNumero(string $tipo, string $numero): bool
    {
        try {
            $tabela = ($tipo === 'TEA') ? 'tb_usr_card' : 'tb_usr_card_fibro';
            
            $sql = "SELECT COUNT(*) as total 
                    FROM {$tabela} 
                    WHERE card_num = :numero";
            
            error_log("Verificando existência da carteirinha - Tipo: {$tipo}, Número: {$numero}");
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':numero', $numero, PDO::PARAM_STR);
            
            if (!$stmt->execute()) {
                $error = $stmt->errorInfo();
                error_log("Erro ao verificar existência da carteirinha: " . print_r($error, true));
                return false;
            }
            
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $existe = $result && $result['total'] > 0;
            
            error_log("Carteirinha com número {$numero} " . ($existe ? "encontrada" : "não encontrada"));
            
            return $existe;
        } catch (Exception $e) {
            error_log('Erro ao buscar carteirinha por tipo e número: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Atualiza o caminho do PDF de uma carteirinha
     */
    public function atualizarCaminhoPdf(int $card_id, string $tipo, string $card_url): bool
    {
        try {
            $tabela = ($tipo === 'TEA') ? 'tb_usr_card' : 'tb_usr_card_fibro';
            
            $sql = "UPDATE {$tabela} SET card_url = :card_url WHERE card_id = :card_id";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':card_url', $card_url, PDO::PARAM_STR);
            $stmt->bindValue(':card_id', $card_id, PDO::PARAM_INT);
            
            return $stmt->execute();
            
        } catch (PDOException $e) {
            error_log('Erro ao atualizar URL do PDF: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Obtém estatísticas de validações
     * 
     * @param int $dias Número de dias para buscar estatísticas (padrão: 30)
     * @return array Estatísticas de validações
     */
    public function obterEstatisticasValidacoes(int $dias = 30): array
    {
        try {
            $dataInicio = (new \DateTime())->modify("-{$dias} days")->format('Y-m-d 00:00:00');
            
            $sql = "
                SELECT 
                    COUNT(*) as total_validacoes,
                    COUNT(DISTINCT card_id) as cartoes_unicos,
                    COUNT(DISTINCT ip_address) as ips_unicos,
                    card_type as tipo,
                    DATE(validation_date) as data
                FROM 
                    tb_usr_card_validation_log
                WHERE 
                    validation_date >= :data_inicio
                GROUP BY 
                    DATE(validation_date), card_type
                ORDER BY 
                    data DESC, tipo
            ";
            
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':data_inicio', $dataInicio, PDO::PARAM_STR);
            $stmt->execute();
            
            $dados = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Processa os dados para um formato mais fácil de usar
            $estatisticas = [
                'total_validacoes' => 0,
                'cartoes_unicos' => 0,
                'ips_unicos' => 0,
                'por_tipo' => ['TEA' => 0, 'FIBRO' => 0],
                'por_dia' => []
            ];
            
            // Contadores para totais
            $cartoesUnicos = [];
            $ipsUnicos = [];
            
            foreach ($dados as $linha) {
                $data = $linha['data'];
                $tipo = $linha['tipo'];
                
                // Atualiza totais
                $estatisticas['total_validacoes'] += (int)$linha['total_validacoes'];
                
                // Conta cartões únicos
                if (!in_array($linha['card_id'], $cartoesUnicos)) {
                    $cartoesUnicos[] = $linha['card_id'];
                    $estatisticas['cartoes_unicos']++;
                }
                
                // Conta IPs únicos
                if (!in_array($linha['ip_address'], $ipsUnicos)) {
                    $ipsUnicos[] = $linha['ip_address'];
                    $estatisticas['ips_unicos']++;
                }
                
                // Atualiza contagem por tipo
                if (isset($estatisticas['por_tipo'][$tipo])) {
                    $estatisticas['por_tipo'][$tipo] += (int)$linha['total_validacoes'];
                }
                
                // Prepara dados para gráfico por dia
                if (!isset($estatisticas['por_dia'][$data])) {
                    $estatisticas['por_dia'][$data] = [
                        'TEA' => 0,
                        'FIBRO' => 0,
                        'total' => 0
                    ];
                }
                
                $estatisticas['por_dia'][$data][$tipo] = (int)$linha['total_validacoes'];
                $estatisticas['por_dia'][$data]['total'] += (int)$linha['total_validacoes'];
            }
            
            // Ordena os dias para garantir a ordem correta no gráfico
            ksort($estatisticas['por_dia']);
            
            return $estatisticas;
            
        } catch (PDOException $e) {
            error_log('Erro ao obter estatísticas de validações: ' . $e->getMessage());
            return [
                'total_validacoes' => 0,
                'cartoes_unicos' => 0,
                'ips_unicos' => 0,
                'por_tipo' => ['TEA' => 0, 'FIBRO' => 0],
                'por_dia' => [],
                'erro' => 'Não foi possível carregar as estatísticas.'
            ];
        }
    }
}
