<!DOCTYPE html>
<html lang="br">


<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/Clientes.css">
    <link rel="website icon" href="image/Rei.png">
    <title>Cadastro Fornecedor</title>
</head>
<body>

<table border="0" class="navbar-main" width="100%">
        <tr>
            <td width="20%"><img src="image/Rei.png" class="logo"></td>
            <th width="20%">
                <a href="consulta_gestao_de_clientes.php"><button class="nav-btn" >Tabelas</button></a>
            </th>
            <th width="20%">
                <a href="splash.php"><img src="image/Sair.png" width="40px" height="40px"></a>
            </th>
        </tr>
    </table>

    <form action="grava_gestao_de_clientes.php" method="GET">
    <div class="Cadastro">
    <div class="f-section">
               <p id="nome">Nome:</p>
               <input type="text" id="nome" name="nome" maxlength="50" onkeypress="letras_js(this.value)" required>
           </div>
           <div class="f-section">
               <p id="tipo">Celular:</p>
               <input type="text" id="celular" name="celular" maxlength="14" onkeypress="telefone_js(this.value)" required>
           </div>
           <div class="f-section">
               <p id="tipo">E-mail:</p>
               <input type="text" id="email" name="email" maxlength="12">
           </div>
           <div class="f-section">
               <p id="tipo">CPF:</p>
               <input type="text" id="cpf" name="cpf" maxlength="14" onkeypress="cpf_js(this.value)"required>
           </div>
           <div class="f-section">
               <p id="tipo">RG:</p>
               <input type="text" id="rg" name="rg" maxlength="10"  onkeypress="rg_js(this.value)" required>
           </div>
           <div class="f-section">
               <p id="tipo">Descrição:</p>
               <input type="text" id="descricao" name="descricao" required>
           </div>
           <div class="f-section" >
               <p id="tipo">CEP:</p>
               <input type="text" id="cep" name="cep" maxlength="9" onkeypress="cep_js(this.value)" required>
           </div>
           <div class="f-section">
               <p id="tipo">Numero:</p>
               <input type="text" id="numero" name="numero" maxlength="50"onkeypress="num_js(this.value)"required>
           </div>
           <div class="f-section">
               <p id="tipo">Complemento</p>
               <input type="text" id="complemento" name="complemento">
           </div>
             
      
    </div>
    <h1>Cadastro de Fornecedor</h1>
    <button type="submit" name="cadastrar" class="btnCadastrar">CADASTRAR</button>

    </form>
    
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
    document.getElementById('celular').value = formatado;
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