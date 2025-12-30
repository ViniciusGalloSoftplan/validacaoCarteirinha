// Array com dicas úteis para exibição durante o carregamento
const dicas = [
    'Verificando os dados informados...',
    'Conectando ao banco de dados...',
    'Validando informações da carteirinha...',
    'Verificando a validade do documento...',
    'Processando sua solicitação...',
    'Quase lá! Estamos finalizando...'
];

// Função para atualizar a dica exibida
function atualizarDica() {
    const elementoDica = document.getElementById('dica-carregamento');
    let indice = 0;
    
    // Exibe uma nova dica a cada 3 segundos
    setInterval(() => {
        elementoDica.style.opacity = 0;
        
        // Atualiza o texto após a transição de fade out
        setTimeout(() => {
            elementoDica.textContent = dicas[indice];
            elementoDica.style.opacity = 1;
            
            // Avança para a próxima dica ou volta ao início
            indice = (indice + 1) % dicas.length;
        }, 300);
    }, 3000);
}

// Função para animar a barra de progresso
function animarBarraProgresso() {
    const barra = document.querySelector('.progress-bar');
    let progresso = 0;
    const duracao = 8000; // 8 segundos para completar 100%
    const intervalo = 50; // Atualiza a cada 50ms
    const incremento = (intervalo / duracao) * 100;
    
    const timer = setInterval(() => {
        progresso += incremento;
        
        // Limita o progresso a 95% para manter a animação ativa
        if (progresso >= 95) {
            progresso = 95;
            clearInterval(timer);
        }
        
        barra.style.width = `${progresso}%`;
        barra.setAttribute('aria-valuenow', Math.round(progresso));
    }, intervalo);
}

// Inicializa as animações quando o documento estiver pronto
document.addEventListener('DOMContentLoaded', () => {
    atualizarDica();
    animarBarraProgresso();
});
