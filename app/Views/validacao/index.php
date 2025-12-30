<?php
use App\Config\Config;
$base = rtrim(Config::BASE_URL, '/');
$old = $old ?? [];
?>

<div class="d-flex align-items-center justify-content-center bg-light main-content py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-xl-5">
                <!-- Cabeçalho -->
                <!-- Card do Formulário -->
                <div class="card-form">
                    <div class="card-header bg-primary text-white py-4">
                        <div class="d-flex align-items-center justify-content-center">
                            <h2 class="h4 mb-0 text-center">
                            Validação de Carteirinha
                            </h2>
                        </div>
                    </div>
                    
                    <div class="card-body p-4 p-md-5">
                        <?php if ($error): ?>
                            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-exclamation-circle me-2"></i>
                                    <div><?= htmlspecialchars($error) ?></div>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                            </div>
                        <?php endif; ?>
                        
                        <form action="<?= $base ?>/consultar" method="post" class="needs-validation" novalidate>
                            <!-- Campo Tipo de Carteirinha -->
                            <div class="mb-4">
                                <label for="tipo" class="form-label fw-bold text-primary">
                                    Tipo de Carteirinha
                                </label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-id-card"></i>
                                    </span>
                                    <select class="form-select form-select-lg" id="tipo" name="tipo" required>
                                        <option value="" <?= empty($old['tipo']) ? 'selected' : '' ?> disabled>Selecione o tipo...</option>
                                        <option value="TEA" <?= ($old['tipo'] ?? '') === 'TEA' ? 'selected' : '' ?>>
                                            TEA - Transtorno do Espectro Autista
                                        </option>
                                        <option value="FIBRO" <?= ($old['tipo'] ?? '') === 'FIBRO' ? 'selected' : '' ?>>
                                            FIBRO - Fibromialgia
                                        </option>
                                    </select>
                                </div>
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-circle me-1"></i> Por favor, selecione o tipo de carteirinha.
                                </div>
                            </div>
                            
                            <!-- Campo Número da Carteirinha -->
                            <div class="mb-4">
                                <label for="numero" class="form-label fw-bold text-primary">
                                    Número da Carteirinha
                                </label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-hashtag"></i>
                                    </span>
                                    <input type="text" class="form-control form-control-lg" id="numero" name="numero" 
                                           value="<?= htmlspecialchars($old['numero'] ?? '') ?>"
                                           placeholder="Digite o número da carteirinha" required>
                                </div>
                            </div>
                            
                            <!-- Campo Código de Validação -->
                            <div class="mb-4">
                                <label for="codigo" class="form-label fw-bold text-primary">
                                    Código de Validação
                                </label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-key"></i>
                                    </span>
                                    <input type="text" class="form-control form-control-lg" id="codigo" name="codigo" 
                                           value="<?= htmlspecialchars($old['codigo'] ?? '') ?>"
                                           placeholder="Digite o código de validação" required>
                                </div>
                                <div class="form-text mt-2">
                                    <i class="fas fa-info-circle me-1"></i>
                                    O código de validação está localizado no verso da sua carteirinha.
                                </div>
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-circle me-1"></i> Por favor, informe o código de validação.
                                </div>
                            </div>
                            
                            <!-- Botão de Envio -->
                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-primary btn-lg btn-gradient shadow-sm">
                                    <i class="fas fa-search me-2"></i> Validar Carteirinha
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Adiciona o CSS específico para a página de validação -->
<link href="<?= $base ?>/assets/css/validacao.css" rel="stylesheet">

<!-- Adiciona o JavaScript da página de validação -->
<script src="<?= $base ?>/assets/js/validacao.js"></script>
