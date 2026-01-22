<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitizar os dados do formulário
    $name = htmlspecialchars(strip_tags($_POST['name']));
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    $subject = htmlspecialchars(strip_tags($_POST['subject']));
    $message = htmlspecialchars(strip_tags($_POST['message']));

    // Validação básica dos campos
    if (!$name || !$email || !$subject || !$message) {
        echo "<script>alert('Por favor, preencha todos os campos obrigatórios.'); window.history.back();</script>";
        exit;
    }

    // Configurar o destinatário e cabeçalhos do e-mail
    $to = "igomarcos@gmail.com"; // Substitua pelo endereço de e-mail de destino
    $email_subject = "Nova mensagem: $subject";
    $headers = "From: $name <$email>\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    // Corpo do e-mail
    $email_body = "Você recebeu uma nova mensagem através do formulário de contato:\n\n";
    $email_body .= "Nome: $name\n";
    $email_body .= "E-mail: $email\n";
    $email_body .= "Assunto: $subject\n";
    $email_body .= "Mensagem:\n$message\n";

    // Tenta enviar o e-mail
    if (mail($to, $email_subject, $email_body, $headers)) {
        echo "<script>alert('Mensagem enviada com sucesso!'); window.location.href = './index.html';</script>";
    } else {
        echo "<script>alert('Houve um erro ao enviar sua mensagem. Tente novamente mais tarde.'); window.history.back();</script>";
    }
} else {
    echo "<script>alert('Método de requisição inválido.'); window.history.back();</script>";
}
?>
