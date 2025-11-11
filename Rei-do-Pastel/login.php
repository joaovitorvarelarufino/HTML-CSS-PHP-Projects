<!DOCTYPE html>
<html lang="english">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/login.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap-icon.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="website icon" href="image/Rei.png">
    <title>Login</title>
</head>
<body>
    <section>
        
    <div class="right">
       <img src="image/pessoa.png" width="150px"height="150px" class="borda">
    <form action="login2.php" method="get">
           <div class="f-section">
               <p id="nome">Usuário:</p>
               <input type="text" id="nome" name="nome" maxlength="50" placeholder="Digite o seu nome">
           </div>
           <div class="f-section">
               <p id="nome">Senha:</p>
               <input type="password" id="senha" name="senha" maxlength="50" placeholder="Digite a sua senha">
               <div id="icon" onclick="showHide()"></div>
           </div>
           <button type="submit" name="login" class="btnlogin">Login</button>
         
        </div>
    </form>
    <form action="teste.php" method="post">
        <button type = "submit" class="btnadm">ADM</button>
    </form>
    <script src="login.js">


    </script>
  
    <div class="left">
       <img src="image/Rei.png">
       <br><br>
       <h1>REI DO PASTEL</h2>
       <h1>LOGIN</h1>
          
       <h2>Faça login ou CADASTRE-SE e leve <br>
           o melhor pastel de todos para sua casa</h2>
           <br>
           <a href="cadastrohtml.php">CADASTRAR</a>
                 <br><br>

   </div>
    </section>
   
</body>
</html>