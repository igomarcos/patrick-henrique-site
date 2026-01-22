$(document).ready(function() {
    // Seleciona o formulário
    var form = $('#contactForm'); // contact form
    var submitButton = $('.button-contactForm'); // submit button
    var alertDiv = $('.alert-msg'); // alert div for showing alert messages

    // Evento de envio do formulário
    form.on('submit', function(e) {
        e.preventDefault(); // impede o envio padrão do formulário

        $.ajax({
            url: 'message.php', // URL para onde os dados serão enviados
            type: 'POST', // método de envio
            dataType: 'html', // tipo de dados esperados na resposta
            data: form.serialize(), // serializa os dados do formulário
            beforeSend: function() {
                alertDiv.fadeOut(); // oculta qualquer mensagem de alerta anterior
                submitButton.html('Enviando...'); // muda o texto do botão
            },
            success: function(data) {
                alertDiv.html(data).fadeIn(); // exibe a resposta do servidor
                form.trigger('reset'); // reseta o formulário após o envio
                submitButton.html('Enviar mensagem'); // restaura o texto do botão
            },
            error: function(e) {
                console.log(e); // registra erros no console
                alertDiv.html("Ocorreu um erro ao enviar sua mensagem.").fadeIn(); // exibe mensagem de erro
            }
        });
    });
});