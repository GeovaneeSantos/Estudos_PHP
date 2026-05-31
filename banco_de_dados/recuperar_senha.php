<?php
include "conexao.php";

$recebeEmail = $_POST['email'];
    $filtraEmail = filter_var($recebeEmail, FILTER_SANITIZE_SPECIAL_CHARS);
    //$filtraEmail = filter_var($filtraEmail, FILTER_SANITIZE_MAGIC_QUOTES);

$sql_pesq = mysqli_query($conecta, "SELECT * FROM tblusuario WHERE email_tblusuario = '$filtraEmail'") or die(mysqli_error($conecta));
$verifica = mysqli_num_rows($sql_pesq);

?>
<!DOCTYPE HTML>
<html lang="br" class="no-js">

<head>
    <meta charset="utf-8">
    <title>Sistema de Login e Senha Criptografados</title>
    <link href="css/style.css" rel="stylesheet" />
</head>

<body>
    <div id="conteudo">

        <?php
         if ($verifica == 0) { ?>

            <H2>E-mail inválido!</H2>
            <p>Desculpe, mas o e-mail solicitado não está cadastrado.</p>
            <p>Entre em contato com o administrador do sistema.<br>
                Se quiser tentar novamente, <a href="../">clique aqui</a>.
            <p>
            <p>Obrigado.</p>

        <?php } else {
            $result = mysqli_fetch_array($sql_pesq); // pega os dados do usuário e armazena em um array
        
            // Pega os dados por meio do array associativo, e armazena em uma variável
            $id_usuario = $result['id_tblusuario']; 
            $nome = $result['nome_tblusuario'];
            $email = $result['email_tblusuario'];

            // Gerar nova senha
            function geraSenha($tamanho = 8, $maiusculas = true, $numeros = true, $simbolos = false)
            {
                $lmin = 'abcdefghijklmnopqrstuvwxyz';
                $lmai = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
                $num = '1234567890';
                $simb = '!@#$%*-';
                $retorno = ''; // Variável para armazenar a senha
                $caracteres = ''; // Variável para armazenar os caracteres que serão usados na senha
                $caracteres .= $lmin;
                if ($maiusculas) // Verifica se a opção de letras maiúsculas foi selecionada (parâmetro da função)
                    $caracteres .= $lmai;
                if ($numeros) // Verifica se a opção de numeros foi selecionada (parâmetro da função)
                    $caracteres .= $num;
                if ($simbolos) // Verifica se a opção de símbolos foi selecionada (parâmetro da função)
                    $caracteres .= $simb;

                $len = strlen($caracteres); // Calcula a quantidade de caracteres que serão usados na senha

                // Pega aleatoriamente os caracteres da variável $caracteres para formar a senha com o tamanho definido no parâmetro $tamanho da função
                for ($n = 1; $n <= $tamanho; $n++) {
                    $rand = mt_rand(1, $len); // Gera um número aleatório entre 1 e a quantidade de caracteres inseridos na variável $len
                    $retorno .= $caracteres[$rand - 1]; // Concatenando os caracteres retornados da mt_rand para formar a senha
                }
                return $retorno; // Retorna a senha gerada
            }

            $novasenha = geraSenha(9, true, false);
            $senhamd5 = md5($novasenha); // Criptografa a nova senha gerada utilizando o algoritmo MD5

            $query = "UPDATE tblusuario SET senha_tblusuario = '$senhamd5' where id_tblusuario = " . $id_usuario; // Atualiza a senha do usuário no banco de dados, utilizando o id do usuário para localizar o registro correto

            $rs = mysqli_query($conecta, $query); // Executa a query para atualizar a senha do usuário no banco de dados

            $formato = "\nContent-type: text/html";
            $msg = "Olá, $nome. Recebemos uma solicitação para renovar sua senha.<br><br>";
            $msg .= "Seu usuario: <strong>$nome</strong><br>";
            $msg .= "Sua <strong>nova</strong> senha: <strong>$novasenha</strong><br><br>";
            $msg .= "Caso não tenha solicitado esta ação. Acesse a sua conta e altere sua senha novamente.<br>";
            $msg .= "<br>";
            $msg .= "Obrigado.<br>";

            mail("$email", "Nova Senha", "$msg", "From: Sistema <sistema@sistema.com> " . $formato);
            ?> 

            <!--Envia um e-mail para o usuário com a nova senha gerada, utilizando a função mail() do PHP. O e-mail inclui o nome do usuário, o nome de usuário e a nova senha, além de uma mensagem informando que a senha foi renovada e instruções para o caso de não ter sido o próprio usuário que solicitou a ação.-->

            <H2>Senha enviada!</H2>
            <p>Parabéns. Sua senha foi enviada para o e-mail solicitado.</p>
            <p>Após verificar seu e-mail, retorne à página de login.</p>
            <p>Se preferir, <a href="index.php">clique aqui</a>.</p>
            <p>Obrigado!</p>

        <?php } ?>
</body>

</html>