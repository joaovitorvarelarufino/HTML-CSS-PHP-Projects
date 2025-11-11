<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css.css" >
    <title>Document</title>
</head>
<body>
    <form method="POST" action="altera_cliente2.php">
    <center> 
        <h1>ALTERAR</h1>
        <table>
            <tr bgcolor = "#EBEAD8"></tr>
            <table> 
            <tr bgcolor = "#EBEAD8"></tr>
                <td> <h2>Nome</b></font></td>
                <td> <h2>Celular</b></font></td>
                <td> <h2>Email</b></font></td>
                <td> <h2>>CPF</b></font></td>
                <td> <h2><b>RG</b></font></td>
                <td> <h2><b>Descrição</b></font></td>
                <td> <h2><b>CEP</b></font></td>
                <td> <h2><b>Numero</b></font></td>
                <td> <h2><b>Complemento</b></font></td>
        <?php
            include "conecta.php";

            $id = $_GET["id"];

            $query = mysqli_query($conexao, "SELECT  nome, celular, email, cpf, rg, descricao, cep, numero, complemento
                                                    from gestao_de_clientes
                                                    where id_cliente = '$id'") or die ("ERRO 1000");
            
            while($saida = mysqli_fetch_array($query))
            {

                $nome = $saida[0];
                $celular = $saida[1];
                $email = $saida[2];
                $cpf = $saida[3];
                $rg = $saida[4];
                $descricao = $saida[5];
                $cep = $saida[6];
                $numero = $saida[7];
                $complemento = $saida[8];


                echo ("<tr> <tr bgcolor=#EBEAD8>    ");
                echo ("<td><h3><INPUT TYPE = Text NAME =\"nome\" value = ".$nome.">"); echo ("</INPUT></td>");
                echo ("<td><h3><INPUT TYPE = Text NAME =\"celular\" value = ".$celular.">"); echo ("</INPUT></td>");
                echo ("<td><h3><INPUT TYPE = Text NAME =\"email\" value = ".$email.">"); echo ("</INPUT></td>");
                echo ("<td><h3><INPUT TYPE = Text NAME =\"cpf\" value = ".$cpf.">"); echo ("</INPUT></td>");
                echo ("<td><h3><INPUT TYPE = Text NAME =\"rg\" value = ".$rg.">"); echo ("</INPUT></td>");
                echo ("<td><h3><INPUT TYPE = Text NAME =\"descricao\" value = ".$descricao.">"); echo ("</INPUT></td>");
                echo ("<td><h3><INPUT TYPE = Text NAME =\"cep\" value = ".$cep.">"); echo ("</INPUT></td>");
                echo ("<td><h3><INPUT TYPE = Text NAME =\"numero\" value = ".$numero.">"); echo ("</INPUT></td>");
                echo ("<td><h3><INPUT TYPE = Text NAME =\"complemento\" value = ".$complemento.">"); echo ("</INPUT></td>");

                echo"<td><h3><INPUT TYPE=SUBMIT VALUE=OK></font></td>";
                echo ("</tr>");
            }

            echo ("<tr> <tr bgcolor=#EBEAD8>");
            echo ("</tr>");  
         ?>


            </table>
        </form> 
</body>
</html>