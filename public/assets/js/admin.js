// Validação do formulário no painel administrativo
document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    // Validação do formulário
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });

    // Validação do CPF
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

    // Validação do número da carteirinha (apenas números)
    const numeroInput = document.getElementById('numero');
    if (numeroInput) {
        numeroInput.addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/\D/g, '');
        });
    }

    // Preview da imagem selecionada
    const fileInput = document.getElementById('foto');
    const filePreview = document.getElementById('foto-preview');
    
    if (fileInput && filePreview) {
        fileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    filePreview.src = e.target.result;
                    filePreview.style.display = 'block';
                }
                
                reader.readAsDataURL(file);
            }
        });
    }

    // Validação de data
    const dataNascimentoInput = document.getElementById('data_nascimento');
    if (dataNascimentoInput) {
        dataNascimentoInput.addEventListener('input', function(e) {
            // Formata a data (DD/MM/AAAA)
            let value = e.target.value.replace(/\D/g, '');
            
            if (value.length > 2 && value.length <= 4) {
                value = value.replace(/(\d{2})(\d{1,2})/, '$1/$2');
            } else if (value.length > 4) {
                value = value.replace(/(\d{2})(\d{2})(\d{1,4})/, '$1/$2/$3');
            }
            
            e.target.value = value;
        });
    }
});
