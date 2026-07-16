<!DOCTYPE html>
<html lang="pt-Br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela de login</title>
    
    <link rel="stylesheet" href=".././css/wlogin.css">
   


</head>
<body>  
    <main>
            <div class="div">
                <h1>Login Administrador "APIs Site"</h1>
                <form action="./checkouteloging.php" method="POST">
                <!-- <form action=".././testloging.php" method="POST"> -->
                <label for="login" class="labelInput">Login de usuário:</label></BR>
                <input type="text" name="login" placeholder="Login" maxlength="16"  required >
                    
                    <br><br>
                    <label for="login" class="labelInput">Informe sua senha:</label></BR>
                    <input type="password" name="senha" placeholder="Senha" maxlength="12" required >
                
                    <br><br>
                    <input class="inputSubmit" id="piscando"  type="submit" name="submit" value="Entrar">                                                                      
                  
            <br><br>
            <b>Contato: 1197198-2968</b><br>
            <i><u>projetos@wmfconsultoria.com.br</u></i></><br>
            <b>Desenvolvido por: WMF Consultoiria</b>      

            </form>                    
        </div>
    </main>    
   
 
</body>
</html>