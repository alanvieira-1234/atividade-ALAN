$(document).ready(function() {

    // Validação simples de formulário
    $('form').on('submit', function(e) {
        let valid = true;
        $(this).find('input, select').each(function() {
            if ($(this).prop('required')) {
                if ($(this).val() === '') {
                    alert('Por favor, preencha o campo: ' + $(this).prev('label').text());
                    $(this).focus();
                    valid = false;
                    return false; // sai do loop
                }
            }
        });

        if(!valid) e.preventDefault();
    });

    // Confirmação de exclusão (caso queira reforçar)
    $('a[href*="del="]').on('click', function(e) {
        if(!confirm('Tem certeza que deseja excluir este registro?')) {
            e.preventDefault();
        }
    });

});
