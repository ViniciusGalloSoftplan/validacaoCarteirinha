<?php
use App\Config\Config;
$base = rtrim(Config::BASE_URL, '/');

// Função auxiliar para formatar CPF
function formatarCPF($cpf) {
    if (strlen($cpf) === 11) {
        return substr($cpf, 0, 3) . '.' . 
               substr($cpf, 3, 3) . '.' . 
               substr($cpf, 6, 3) . '-' . 
               substr($cpf, 9, 2);
    }
    return $cpf;
}
?>

<div class="d-flex align-items-center justify-content-center bg-light main-content py-2 resultado-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-xl-5">
                <div class="shadow-sm border-0 rounded overflow-hidden">
                    <div class="card-header bg-primary text-white py-3">
                        <div class="d-flex align-items-center justify-content-center">
                            <h3 class="h4 mb-0 text-center">
                                <i class="fas fa-address-card me-2"></i>Dados da Carteirinha                            
                            </h3>
                        </div>
                    </div>
                    <div class="card-body p-3 p-md-4">
                        <div class="row g-1">
                        <!-- Dados da Carteirinha -->
                        <div class="col-12">
                            <div class="border-0 shadow-sm">
                                <h3 class="h5 fw-bold text-primary m-2 text-end">
                                    <span class="badge bg-<?= $dados['status'] === 'Válida' ? 'success' : 'warning' ?> fs-6">
                                                            <?= $dados['status'] === 'Válida' ? 'Válida' : 'Pendente' ?>
                                                        </span>
                                    </h3>
                                <div class="card-body">
                                    <div class="row g-1">
                                        <!-- Foto do Perfil -->
                                        <div class="col-12 mb-3">
                                            <div class="d-flex align-items-center justify-content-center">
                                                <div class="profile-photo-container">
                                                    <?php 
                                                    // Log para depuração
                                                    error_log('=== TENTANDO EXIBIR FOTO ===');
                                                    error_log('Tipo de $dados: ' . gettype($dados));
                                                    error_log('Chaves de $dados: ' . implode(', ', array_keys($dados)));
                                                    error_log('Tem foto: ' . (!empty($dados['foto']) ? 'sim' : 'não'));
                                                    error_log('Tipo de foto: ' . gettype($dados['foto']));
                                                    error_log('Tamanho da foto: ' . (!empty($dados['foto']) ? strlen($dados['foto']) : '0'));
                                                    
                                                    if (!empty($dados['foto'])) {
                                                        // Verifica se já está em base64 ou se é um blob
                                                        error_log('Foto encontrada, verificando formato...');
                                                        if (is_string($dados['foto']) && strpos($dados['foto'], 'data:image/') === 0) {
                                                            // Já está em formato data URL
                                                            error_log('Foto já está em formato data URL');
                                                            $fotoSrc = $dados['foto'];
                                                        } else {
                                                            // Converte o blob para base64
                                                            try {
                                                                error_log('Convertendo blob para base64...');
                                                                $fotoBase64 = base64_encode($dados['foto']);
                                                                $fotoSrc = 'data:image/jpeg;base64,' . $fotoBase64;
                                                                error_log('Conversão para base64 concluída. Tamanho: ' . strlen($fotoBase64) . ' bytes');
                                                                error_log('Primeiros 20 caracteres do base64: ' . substr($fotoBase64, 0, 20) . '...');
                                                            } catch (Exception $e) {
                                                                $errorMsg = 'Erro ao converter foto para base64: ' . $e->getMessage();
                                                                error_log($errorMsg);
                                                                $fotoSrc = 'https://ui-avatars.com/api/?name=' . urlencode($dados['nome']) . '&background=124072&color=fff&size=128';
                                                            }
                                                        }
                                                        ?>
                                                        <img src="<?= $fotoSrc ?>" 
                                                             alt="Foto do Perfil" 
                                                             class="profile-photo"
                                                             onerror="console.error('Erro ao carregar a imagem'); this.src='https://ui-avatars.com/api/?name=<?= urlencode($dados['nome']) ?>&background=124072&color=fff&size=128'">
                                                    <?php } else { ?>
                                                        <img src="https://ui-avatars.com/api/?name=<?= urlencode($dados['nome']) ?>&background=124072&color=fff&size=128" 
                                                             alt="Foto do Perfil" 
                                                             class="profile-photo">
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Nome Completo -->
                                        <div class="col-12">
                                            <div class="info-field">
                                                <div class="field-icon">
                                                    <i class="fas fa-user"></i>
                                                </div>
                                                <div class="field-content">
                                                    <span class="field-label">Nome Completo</span>
                                                    <div class="field-value"><?= htmlspecialchars($dados['nome']) ?></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="info-field">
                                                <div class="field-icon">
                                                    <i class="fas fa-id-card"></i>
                                                </div>
                                                <div class="field-content">
                                                    <span class="field-label">CPF</span>
                                                    <div class="field-value"><?= htmlspecialchars(formatarCPF($dados['cpf'])) ?></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="info-field">
                                                <div class="field-icon">
                                                    <i class="fas fa-tag"></i>
                                                </div>
                                                <div class="field-content">
                                                    <span class="field-label">Tipo</span>
                                                    <div class="field-value">
                                                        <?php if ($dados['tipo'] === 'TEA'): ?>
                                                            <span class="badge bg-info text-dark">
                                                                <i class="fas fa-puzzle-piece me-1"></i> TEA - Transtorno do Espectro Autista
                                                            </span>
                                                        <?php else: ?>
                                                            <span class="badge bg-purple text-white">
                                                                <img src="<?= $base ?>/assets/img/2029679.svg" alt="Borboleta" class="butterfly-icon">
                                                                FIBRO - Fibromialgia
                                                            </span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="info-field">
                                                <div class="field-icon">
                                                    <i class="fas fa-hashtag"></i>
                                                </div>
                                                <div class="field-content">
                                                    <span class="field-label">Número</span>
                                                    <div class="field-value"><?= htmlspecialchars($dados['numero']) ?></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="info-field">
                                                <div class="field-icon">
                                                    <i class="far fa-calendar-alt"></i>
                                                </div>
                                                <div class="field-content">
                                                    <span class="field-label">Emissão</span>
                                                    <div class="field-value"><?= $dados['data_emissao'] ?></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="info-field">
                                                <div class="field-icon">
                                                    <i class="far fa-calendar-check"></i>
                                                </div>
                                                <div class="field-content">
                                                    <span class="field-label">Validade</span>
                                                    <div class="field-value"><?= $dados['data_validade'] ?></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> <!-- Fecha col-12 -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Adiciona o CSS específico para a página de resultado -->
<link href="<?= $base ?>/assets/css/resultado.css" rel="stylesheet">
