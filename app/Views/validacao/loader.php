<?php
use App\Config\Config;
$base = rtrim(Config::BASE_URL, '/');
?>
<div class="loader-container">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8 text-center">
                <div class="loader-card">
                    <div class="card-body">
                        <!-- Ícone de carregamento animado -->
                        <div class="mb-4">
                            <div class="loader-spinner spinner-grow text-primary" role="status">
                                <span class="visually-hidden">Carregando...</span>
                            </div>
                        </div>
                        
                        <!-- Título e mensagem -->
                        <h3 class="h4 mb-3">Validando Carteirinha</h3>
                        <p class="text-muted mb-4">Estamos verificando as informações no nosso sistema. Por favor, aguarde um momento.</p>
                        
                        <!-- Barra de progresso -->
                        <div class="loader-progress progress">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" 
                                 role="progressbar" 
                                 aria-valuenow="0" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                            </div>
                        </div>
                        
                        <!-- Dicas úteis -->
                        <div class="loader-tip">
                            <div class="d-flex">
                                <i class="fas fa-lightbulb"></i>
                                <div class="loader-tip-content">
                                    <small>Dica:</small>
                                    <p class="mb-0" id="dica-carregamento">Verificando os dados informados...</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Adiciona o CSS específico para o loader -->
<link href="<?= $base ?>/assets/css/loader.css" rel="stylesheet">

<!-- Adiciona o JavaScript do loader -->
<script src="<?= $base ?>/assets/js/loader.js"></script>

<script src="<?= $base ?>/assets/js/loader-script.js"></script>
    }, 200);
    
    // Redireciona para a página de resultado após 3-5 segundos
    const tempoCarregamento = 3000 + Math.floor(Math.random() * 2000); // Entre 3 e 5 segundos
    
    setTimeout(() => {
        // Completa a barra de progresso
        progresso = 100;
        progressBar.style.width = progresso + '%';
        progressBar.setAttribute('aria-valuenow', progresso);
        elementoDica.textContent = 'Validação concluída! Redirecionando...';
        
        // Limpa o intervalo
        clearInterval(intervalo);
        
        // Redireciona após um breve atraso
        setTimeout(() => {
            window.location.href = '<?= $base ?>/validacao/resultado';
        }, 500);
    }, tempoCarregamento);
</script>
