<?php
    session_start();
     print_r($_REQUEST);
    if(isset($_POST['submit']) && !empty($_POST['login']) && !empty($_POST['senha'])
    )
    {
        //include_once('../config.php');
        include_once('../config.php');
        header('Content-Type: text/html; charset=utf-8');
        $conexao->set_charset("utf8mb4");
        
        
        $login = $_POST['login'];
        $senha = $_POST['senha'];
        
        $sql = "SELECT * FROM controlemaster WHERE login = '$login' and senha = '$senha' and statusdomaster=true ";          
        
        $result = $conexao->query($sql);

        if(mysqli_num_rows($result) < 1)
        {
            unset($_SESSION['login']);
            unset($_SESSION['senha']);
            header('Location: ./wlogin.php');
            
        }
        else
        {
            $_SESSION['login'] = $login;
            $_SESSION['senha'] = $senha;
            header('Location: ./gsistema.php');           
        }
    }
    else
    {
        // Não é administrador ir para home
        header('Location: ./paginahome/home.php');
        
    }
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
</head>
<body>
                <div class="sair">
                 <!-- a href="../paginahome/home.php">voltar p/ Inicio</ -->
                 <a href="https://WMFCONSULTORIA.COM.BR">voltar p/ Inicio</a>
               </div>

 

</body>
</html>