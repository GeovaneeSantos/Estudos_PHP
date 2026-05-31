<?php
// A função htmlspecialchars() converte caracteres especiais em entidades HTML, prevenindo ataques de Cross-Site Scripting (XSS).
// A função strip_tags() remove todas as tags HTML e PHP de uma string, prevenindo a execução de código malicioso.
$nome = htmlspecialchars(strip_tags($_POST['nome']));
$texto = htmlspecialchars(strip_tags($_POST['texto']));
$email = htmlspecialchars(strip_tags($_POST['email']));

//A variável $refresh é usada para redirecionar o usuário de volta para o formulário após a exibição do alerta, garantindo que ele possa corrigir o e-mail e tentar novamente.
$refresh = '<meta http-equiv="refresh" content="1; url=form.html" />';

// A função filter_var() é usada para validar e sanitizar o e-mail. O filtro FILTER_VALIDATE_EMAIL verifica se o e-mail é válido, enquanto o filtro FILTER_SANITIZE_EMAIL remove caracteres indesejados.

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo '<script type="text/javascript">alert("E-mail inválido!.")</script>';
    exit($refresh);
} elseif (!filter_var($email, FILTER_SANITIZE_EMAIL)) {
    echo '<script type="text/javascript">alert("E-mail inválido!. Contém caracteres não permitidos.")</script>';
    exit($refresh);
}

// A variável $msg é construída como uma string HTML, contendo as informações do formulário. O cabeçalho do e-mail é configurado para indicar que o conteúdo é HTML e inclui informações adicionais, como o remetente, prioridade e destinatários em cópia (cc) e cópia oculta (bcc). A função mail() é usada para enviar o e-mail, e o resultado é verificado para informar o usuário sobre o sucesso ou falha no envio da mensagem.
$msg = "<strong>Nome:</strong> $nome<br>"; // Nome do remetente
$msg .= "<strong>E-mail:</strong> $email<br>"; // E-mail do remetente
$msg .= "<strong>Mensagem:</strong> $texto<br>"; // Corpo da mensagem, contendo o texto enviado pelo usuário
$recipient = "geovane.geors@gmail.com"; // Endereço de e-mail do destinatário, onde a mensagem será enviada
$subject = "Contato Website"; // Assunto do e-mail, indicando que é um contato proveniente do website
$header = "MIME-Version: 1.0\r\n"; // Especifica a versão do MIME (Multipurpose Internet Mail Extensions) usada para formatar o e-mail, permitindo o envio de conteúdo em HTML.
$header .= "Content-Type: text/html; charset=iso-8859-1\r\n"; // Define o tipo de conteúdo do e-mail como HTML e especifica a codificação de caracteres (charset) como ISO-8859-1, garantindo que os caracteres acentuados sejam exibidos corretamente.
$header .= "From: $email\r\n"; // Define o remetente do e-mail como o endereço de e-mail fornecido pelo usuário no formulário, permitindo que o destinatário saiba quem enviou a mensagem.
$header .= "X-Priority: 1\r\n"; // Define a prioridade do e-mail como alta (1), indicando que a mensagem é importante e deve ser tratada com urgência pelo destinatário.
$header .= "cc: alguem2@algumlugar.com.br\r\n";
$header .= "Bcc: alguem3@algumlugar.com.br\r\n";
$header .= "Reply-To: $email\r\n"; // Define o endereço de e-mail para o qual as respostas devem ser enviadas, permitindo que o destinatário responda diretamente ao remetente original.

if (mail($recipient, $subject, $msg, $header)) {
    echo "E-mail enviado com sucesso!";
} else {
    echo "Problema no envio da mensagem. Por favor tente mais tarde.";
}

// O código acima é um exemplo de como enviar um e-mail usando PHP, com validação e sanitização dos dados de entrada para garantir a segurança e a integridade do processo de envio. Ele inclui medidas para prevenir ataques de XSS e garantir que o e-mail seja formatado corretamente para ser enviado como HTML.
?>