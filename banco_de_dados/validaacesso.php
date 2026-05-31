<?php
session_start();
include 'conexao.php';
?>
<!DOCTYPE HTML>
<html lang="pt-br" class="no-js">

<head>    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Login e Senha Criptografados</title>
    <link href="css/style.css" rel="stylesheet" />
</head>

<body>
    <div id="conteudo">
        <h1>Sistema de login e senha criptografados - Verificando Informações</h1>
        <div class="borda"></div>
        <?php
        $recebeEmail = $_POST['email'];
        $filtraEmail = filter_var($recebeEmail, FILTER_SANITIZE_SPECIAL_CHARS);
        //$filtraEmail = filter_var($filtraEmail, FILTER_SANITIZE_MAGIC_QUOTES);

        $recebeSenha = $_POST['senha'];
        $filtraSenha = filter_var($recebeSenha, FILTER_SANITIZE_SPECIAL_CHARS);
        //$filtraSenha = filter_var($filtraSenha, FILTER_SANITIZE_MAGIC_QUOTES);
        function criptoSenha($criptoSenha)
        {
            return md5($criptoSenha);
        }
        $criptoSenha = criptoSenha($filtraSenha);

        $consultaInformacoes = mysqli_query($conecta, "SELECT * FROM tblusuario WHERE email_tblusuario = '$filtraEmail' AND senha_tblusuario = '$criptoSenha'") or die(mysqli_error($conecta));
        
        $verificaInformacoes = mysqli_num_rows($consultaInformacoes);
        if ($verificaInformacoes == 1) {
            while ($result = mysqli_fetch_array($consultaInformacoes)) {
                $_SESSION['login'] = true;
                $_SESSION['nome_usuario'] = $result['nome_tblusuario'];
                header("Location: conteudoExclusivo.php");
            }
        } else {
            echo "<p>Nome de Usuário ou Senha informada não confere. Por favor, <a href='javascript:history.back();'>volte</a> e tente novamente!</p>";
        }
        ?>
    </div>
</body>

</html>