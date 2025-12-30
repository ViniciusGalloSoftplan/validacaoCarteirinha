<?php
use App\Config\Config;
$base = rtrim(Config::BASE_URL, '/');
?>

<div class="home-container">
    <div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-6">
            <div class="page-header text-center">
                <div class="d-flex align-items-center justify-content-center mb-3">
                    <img src="<?= $base ?>/assets/img/logo-piracicaba.png" alt="Logo" class="logo-header me-3">
                    <div class="text-start">
                        <h1 class="display-5 fw-bold text-white mb-1">
                            Validação de Carteirinhas
                        </h1>
                        <p class="lead text-white mb-0">Prefeitura Municipal de Piracicaba</p>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="icon-circle bg-primary bg-opacity-10 text-primary mb-3">
                        </div>
                        <h2 class="h4 mb-3">Verificar Validade</h2>
                        <p class="text-muted">Informe os dados da carteirinha para realizar a validação.</p>
                    </div>

                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger d-flex align-items-center" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <div><?= htmlspecialchars($error) ?></div>
                        </div>
                    <?php endif; ?>

                    <form method="post" action="<?= $base ?>/validacao/consultar" class="needs-validation" novalidate>
                        <div class="mb-4">
                            <label for="tipo" class="form-label fw-bold">Tipo de Carteirinha <span class="text-danger">*</span></label>
                            <select id="tipo" name="tipo" class="form-select form-select-lg" required>
                                <option value="" selected disabled>Selecione o tipo de carteirinha...</option>
                                <option value="TEA">
                                    <i class="fas fa-puzzle-piece me-2"></i> TEA - Transtorno do Espectro Autista
                                </option>
                                <option value="FIBRO">
                                    <i class="fas fa-bone me-2"></i> FIBRO - Fibromialgia
                                </option>
                            </select>
                            <div class="invalid-feedback">Por favor, selecione o tipo de carteirinha.</div>
                        </div>

                        <div class="mb-4">
                            <label for="numero" class="form-label fw-bold">Número da Carteirinha <span class="text-danger">*</span></label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light"><i class="fas fa-hashtag"></i></span>
                                <input type="text" id="numero" name="numero" class="form-control" placeholder="Ex: 000123" required>
                                <div class="invalid-feedback">Por favor, informe o número da carteirinha.</div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="codigo" class="form-label fw-bold">Código de Validação <span class="text-danger">*</span></label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-light"><i class="fas fa-key"></i></span>
                                <input type="text" id="codigo" name="codigo" class="form-control" placeholder="Código de 8 caracteres" required>
                                <div class="invalid-feedback">Por favor, informe o código de validação.</div>
                            </div>
                            <small class="form-text text-muted">Encontre o código no verso da sua carteirinha.</small>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-search me-2"></i> Validar Carteirinha
                            </button>
                        </div>
                    </form>
                </div>
                
                <div class="card-footer bg-transparent text-center py-3">
                    <p class="mb-0 text-muted">
                        <small>
                            <i class="fas fa-info-circle me-1"></i> 
                            Em caso de dúvidas, entre em contato com a Secretaria de Saúde.
                        </small>
                    </p>
                </div>
            </div>
            
            <div class="footer text-center mt-4">
                <p class="text-white small mb-0">
                    &copy; <?= date('Y') ?> Prefeitura Municipal de Piracicaba - Secretaria de Saúde
                </p>
            </div>
        </div>
    </div>
</div>
</div>

<!-- Adiciona o CSS específico para a página inicial -->
<link href="<?= $base ?>/assets/css/home.css" rel="stylesheet">

<!-- Adiciona o JavaScript da página inicial -->
<script src="<?= $base ?>/assets/js/home.js"></script>
