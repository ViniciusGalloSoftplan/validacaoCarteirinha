<?php
use App\Config\Config;
$base = rtrim(Config::BASE_URL, '/');
?>

<div class="admin-container">
    <div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="admin-card">
                <div class="card-header">
                    <h4 class="mb-0">
                        <i class="fas fa-upload me-2"></i> Upload de Carteirinha
                    </h4>
                </div>
                <div class="card-body">
                    <!-- Mensagens de feedback -->
                    <?php if (isset($success)): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i> <?= htmlspecialchars($success) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i> <?= htmlspecialchars($error) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
                        </div>
                    <?php endif; ?>
                    
                    <form action="<?= $base ?>/admin/upload/processar" method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label for="tipo" class="form-label">Tipo de Carteirinha *</label>
                            <select name="tipo" id="tipo" class="form-select" required>
                                <option value="" <?= empty($old['tipo']) ? 'selected' : '' ?> disabled>Selecione...</option>
                                <option value="TEA" <?= ($old['tipo'] ?? '') === 'TEA' ? 'selected' : '' ?>>TEA - Transtorno do Espectro Autista</option>
                                <option value="FIBRO" <?= ($old['tipo'] ?? '') === 'FIBRO' ? 'selected' : '' ?>>FIBRO - Fibromialgia</option>
                            </select>
                            <div class="invalid-feedback">Por favor, selecione o tipo da carteirinha.</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="numero" class="form-label">Número da Carteirinha *</label>
                            <input type="text" 
                                   class="form-control" 
                                   id="numero" 
                                   name="numero" 
                                   value="<?= htmlspecialchars($old['numero'] ?? '') ?>" 
                                   placeholder="Ex: 00001" 
                                   required>
                            <div class="invalid-feedback">Por favor, informe o número da carteirinha.</div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="foto" class="form-label">Foto (Opcional)</label>
                            <div class="file-upload-area" id="file-upload-area">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <p class="mb-1">Arraste e solte uma imagem aqui ou clique para selecionar</p>
                                <small class="d-block">Formatos aceitos: JPG, PNG (máx. 2MB)</small>
                                <input type="file" class="d-none" id="foto" name="foto" accept="image/jpeg, image/png">
                            </div>
                            <div class="text-center">
                                <img id="foto-preview" src="" alt="Pré-visualização" class="img-preview img-thumbnail mt-2">
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="arquivo" class="form-label">Arquivo PDF *</label>
                            <input class="form-control" 
                                   type="file" 
                                   id="arquivo" 
                                   name="arquivo" 
                                   accept=".pdf" 
                                   required>
                            <div class="form-text">Apenas arquivos PDF são permitidos (tamanho máximo: 5MB)</div>
                            <div class="invalid-feedback">Por favor, selecione um arquivo PDF válido.</div>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-upload btn-admin">
                                <i class="fas fa-upload me-2"></i> Enviar Dados
                            </button>
                            <a href="<?= $base ?>" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i> Voltar
                            </a>
                        </div>
                    </form>
                </div>
                <div class="card-footer text-muted small">
                    <i class="fas fa-info-circle me-1"></i> Certifique-se de que o número da carteirinha está correto antes de enviar.
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Adiciona o CSS específico para o painel administrativo -->
<link href="<?= $base ?>/assets/css/admin.css" rel="stylesheet">

<!-- Adiciona o JavaScript do painel administrativo -->
<script src="<?= $base ?>/assets/js/admin.js"></script>

<!-- Script para o upload de arquivo -->
<script>
// Ativa o clique na área de upload para abrir o seletor de arquivo
document.addEventListener('DOMContentLoaded', function() {
    const fileUploadArea = document.getElementById('file-upload-area');
    const fileInput = document.getElementById('foto');
    
    if (fileUploadArea && fileInput) {
        fileUploadArea.addEventListener('click', function() {
            fileInput.click();
        });
        
        // Feedback visual ao arrastar arquivo sobre a área
        fileUploadArea.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.style.borderColor = '#0D6DFA';
            this.style.backgroundColor = '#f1f7ff';
        });
        
        fileUploadArea.addEventListener('dragleave', function() {
            this.style.borderColor = '#dee2e6';
            this.style.backgroundColor = '#f8f9fa';
        });
        
        fileUploadArea.addEventListener('drop', function(e) {
            e.preventDefault();
            this.style.borderColor = '#dee2e6';
            this.style.backgroundColor = '#f8f9fa';
            
            if (e.dataTransfer.files.length) {
                fileInput.files = e.dataTransfer.files;
                // Dispara o evento change manualmente
                const event = new Event('change');
                fileInput.dispatchEvent(event);
            }
        });
    }
});
</script>

<script>
// Validação do formulário com Bootstrap
(function () {
    'use strict'
    
    // Busca todos os formulários que precisam de validação
    var forms = document.querySelectorAll('.needs-validation')
    
    // Adiciona validação a cada formulário
    Array.prototype.slice.call(forms).forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault()
                event.stopPropagation()
            }
            
            form.classList.add('was-validated')
        }, false)
    })
})()

// Validação do tipo de arquivo
const fileInput = document.getElementById('arquivo');
if (fileInput) {
    fileInput.addEventListener('change', function(e) {
        const file = this.files[0];
        if (file) {
            const fileType = file.type;
            const fileSize = file.size; // em bytes
            const maxSize = 5 * 1024 * 1024; // 5MB
            
            if (fileType !== 'application/pdf') {
                this.setCustomValidity('Apenas arquivos PDF são permitidos');
                this.value = '';
            } else if (fileSize > maxSize) {
                this.setCustomValidity('O arquivo é muito grande (máx. 5MB)');
                this.value = '';
            } else {
                this.setCustomValidity('');
            }
        }
    });
}
</script>
