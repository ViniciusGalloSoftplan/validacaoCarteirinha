// Validação do formulário no lado do cliente
document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    // Seleciona todos os formulários que precisam de validação
    const forms = document.querySelectorAll('.needs-validation');

    // Adiciona a validação a cada formulário
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }

            form.classList.add('was-validated');
        }, false);
    });

    // Formatação do CPF
    const cpfInput = document.getElementById('cpf');
    if (cpfInput) {
        cpfInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            
            if (value.length > 11) {
                value = value.substring(0, 11);
            }
            
            // Formata o CPF (XXX.XXX.XXX-XX)
            if (value.length > 3 && value.length <= 6) {
                value = value.replace(/(\d{3})(\d{1,3})/, '$1.$2');
            } else if (value.length > 6 && value.length <= 9) {
                value = value.replace(/(\d{3})(\d{3})(\d{1,3})/, '$1.$2.$3');
            } else if (value.length > 9) {
                value = value.replace(/(\d{3})(\d{3})(\d{3})(\d{1,2})/, '$1.$2.$3-$4');
            }
            
            e.target.value = value;
        });
    }

    // Formatação do número da carteirinha
    const numeroInput = document.getElementById('numero');
    if (numeroInput) {
        numeroInput.addEventListener('input', function(e) {
            // Remove tudo que não for número
            e.target.value = e.target.value.replace(/\D/g, '');
        });
    }
});
