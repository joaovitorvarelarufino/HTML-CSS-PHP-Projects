<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/castro.css">
    <link rel="website icon" href="image/Rei.png">
    <title>Cadastro</title>
</head>
<body>

<section>
     
   <div class="right">
       <form action="grava.php" method="get">
           <div class="f-section">
               <p id="nome">Nome:</p>
               <input type="text" id="nome" name="nome" maxlength="50" onkeypress="letras_js(this.value)" required>
           </div>
           <div class="f-section">
               <p id="tipo">CPF:</p>
               <input type="text" id="cpf" name="cpf" maxlength="14" onkeypress="cpf_js(this.value)" required>
           </div>
           <div class="f-section">
               <p id="tipo">RG:</p>
               <input type="text" id="rg" name="rg" maxlength="12" onkeypress="rg_js(this.value)" required>
           </div>
           <div class="f-section">
               <p id="tipo">Senha:</p>
               <input type="text" id="senha" name="senha" required>
           </div>
           <div class="f-section">
               <p id="tipo">Telefone:</p>
               <input type="text" id="telefone" name="telefone" maxlength="14" onkeypress="telefone_js(this.value)" required>
           </div>
           <div class="f-section">
               <p id="tipo">Email:</p>
               <input type="text" id="email" name="email" required>
           </div>
           <div class="f-section">
               <p id="tipo">CEP:</p>
               <input type="text" id="cep" name="cep" maxlength="14" onkeypress="cep_js(this.value)" required>
           </div>
           <div class="f-section">
               <p id="tipo">Numero da casa:</p>
               <input type="text" id="numcasa" name="numcasa" onkeypress="num_js(this.value)"required>
           </div>
           <button type="submit" name="cadastrar" class="btnCadastrar">CADASTRAR</button>
       </form>
   </div>
   <div class="left">
       <img src="image/Rei.png">
       <br><br><br><br>
       <h1>REI DO PASTEL</h2>
       <h1>CADASTRO</h1>
           <br><br>
       <h2>Se cadastre e leve <br>
           o melhor pastel de todos para sua casa</h2>
           <br><br><br><br>
           <a href="login.php">Voltar</a>
   </div>

   </section>

        <script>

function maskJs(value, pattern) {
    let i = 0;
    let v = value.toString();
    v = v.replace(/\D/g, '');
    return pattern.replace(/#/g, () => v[i++] || '');
 };
//função Mascara do CPF
 function cpf_js(value) {
    const formatado= maskJs(value, '###.###.###-##');
    document.getElementById('cpf').value = formatado;
  }
//função Mascara do Telefone
 function telefone_js(value) {
    const formatado= maskJs(value, '(##)#####-####');
    document.getElementById('telefone').value = formatado;
  }
//função Mascara do CEP
  function cep_js(value) {
    const formatado= maskJs(value, '#####-###');
    document.getElementById('cep').value = formatado;
  }

  function rg_js(value) {
    const formatado= maskJs(value, '##.###.###-#');
    document.getElementById('rg').value = formatado;
  }

 
 
  //função Mascara somente numero
 function num_js(value) {
 var theEvent = value || window.event;
 var key = theEvent.keyCode || theEvent.which;
 key = String.fromCharCode( key );
 var regex = /[^0-9.]+$/;
 if( !regex.test(key) ) {
    theEvent.returnValue = false;
    if(theEvent.preventDefault) theEvent.preventDefault();
 }
 }

 //função Mascara somente letras
 function letras_js(value) {
 var theEvent = value || window.event;
 var key = theEvent.keyCode || theEvent.which;
 key = String.fromCharCode( key );
 var regex = /^[Aa, Bb, Cc, Dd, Ee, Ff, Gg, Hh, Ii, Jj, Ll, Mm, Nn, Oo, Pp, Qq, Rr, Ss, Tt, Uu, Vv, Xx, Zz, Ww, Yy, Kk.]+$/;
 if( !regex.test(key) ) {
    theEvent.returnValue = false;
    if(theEvent.preventDefault) theEvent.preventDefault();
 }
}


        </script>
    
</body>
</html>