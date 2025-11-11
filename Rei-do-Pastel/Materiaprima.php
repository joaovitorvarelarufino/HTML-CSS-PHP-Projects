<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/Materia.css">
    <link rel="website icon" href="image/Rei.png">
    <title>Matéria Prima</title>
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
               <p id="tipo">Data de Vencimento:</p>
               <input type="date" id="vencimento" name="vencimento" onkeypress="vencimento_js(this.value)" required>
           </div>
           <div class="f-section">
               <p id="tipo">Valor de Custo:</p>
               <input type="text" id="valor" name="valor" maxlength="100" onkeypress="valor_js(this.value)"required>
           </div>
            <div class="f-section">
               <p id="tipo">Unidade de Medida:</p>
               <input type="text" id="medida" name="medida">
           </div>

           <div class="f-section">
               <p id="tipo">Descrição:</p>
               <input type="text" id="descricao" name="descricao" required>
           </div>
           <div class="f-section" >
               <p id="tipo">Quantidade:</p>
               <input type="number" id="qnt" name="qnt" maxlength="9" onkeypress="qnt_js(this.value)" required>
           </div>
           <div class="f-section">
     
       
             
      
    </div>
    <h1>Cadastro de Matérias</h1>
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
 function valor_js(value) {
    const formatado= maskJs(value, 'R$ ###,#');
    document.getElementById('valor').value = formatado;
  }
//função Mascara do CEP
  function qnt_js(value) {
    const formatado= maskJs(value, '#######');
    document.getElementById('qnt').value = formatado;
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