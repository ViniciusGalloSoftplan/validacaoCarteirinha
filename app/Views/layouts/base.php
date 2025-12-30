<?php
use App\Config\Config;
$base = rtrim(Config::BASE_URL, '/');
$title = $title ?? 'Validação de Carteirinhas';
?>
<!doctype html>
<html lang="pt-br" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Sistema de validação de carteirinhas da Prefeitura de Piracicaba">
    <meta name="author" content="Prefeitura de Piracicaba">
    
    <title><?= htmlspecialchars($title) ?> - Prefeitura de Piracicaba</title>
    
    <!-- Favicon -->
    <link rel="icon" href="<?= $base ?>/assets/img/favicon.ico">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- CSS Personalizado -->
    <link href="<?= $base ?>/assets/css/custom.css" rel="stylesheet">
    <link href="<?= $base ?>/assets/css/header-gradient.css" rel="stylesheet">
</head>
<body>
    <!-- Barra de navegação -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="<?= $base ?>/">
                <img src="<?= $base ?>/assets/img/logo-piracicaba.png" alt="Prefeitura de Piracicaba" height="40" class="d-inline-block align-text-top me-2">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $base ?>/" aria-current="page">
                            <i class="fas fa-home me-1"></i> Início
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#ajudaModal">
                            <i class="fas fa-question-circle me-1"></i> Ajuda
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Conteúdo principal -->
    <main class="container py-4">
        <?= $content ?>
    </main>

    <!-- Rodapé -->
    <footer class="footer-custom text-white py-4">
        <div class="container">
            <div>
                <p class="text-center mb-0 small ">
                    &copy; <?= date('Y') ?> Prefeitura Municipal de Piracicaba - Secretaria de Saúde
                </p>
            </div>
        </div>
    </footer>

    <!-- Modal de Ajuda -->
    <div class="modal fade" id="ajudaModal" tabindex="-1" aria-labelledby="ajudaModalLabel" aria-hidden="true">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="ajudaModalLabel"><i class="fas fa-question-circle me-2"></i> Ajuda</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>
                <div class="modal-body">
                    <div class="accordion" id="accordionAjuda">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    Como validar minha carteirinha?
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionAjuda">
                                <div class="accordion-body">
                                    <p>Para validar sua carteirinha, siga estes passos simples:</p>
                                    <ol>
                                        <li>Selecione o tipo de carteirinha (TEA ou Fibromialgia)</li>
                                        <li>Informe o número da carteirinha</li>
                                        <li>Digite o código de validação que está no verso do seu documento</li>
                                        <li>Clique em "Validar Carteirinha"</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                    Onde encontro o código de validação?
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionAjuda">
                                <div class="accordion-body">
                                    <p>O código de validação está localizado no verso da sua carteirinha, próximo ao código de barras. É um código alfanumérico de 8 caracteres.</p>
                                    <p class="text-muted">Exemplo: <code>7s5ORyCz</code></p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    O que fazer em caso de problemas com a validação?
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionAjuda">
                                <div class="accordion-body">
                                    <p>Se estiver enfrentando problemas para validar sua carteirinha, por favor:</p>
                                    <ul>
                                        <li>Verifique se todos os dados foram preenchidos corretamente</li>
                                        <li>Confira se o código de validação foi digitado exatamente como consta no documento</li>
                                        <li>Se o problema persistir, entre em contato com a Secretaria de Saúde pelo telefone (19) 3403-9000</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS e dependências -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- JavaScript Personalizado -->
    <script src="<?= $base ?>/assets/js/base.js"></script>
</body>
</html>
