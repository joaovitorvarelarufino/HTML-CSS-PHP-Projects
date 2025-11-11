<form action="alterar1.php" method="post">
<html>

    <table>
        <tr  bgcolor="#EBEAD8" >
            <td><h3><font align= center face= "verdana, arial,helvetica" size=1><b>NOME</b></font></h3></td>
            <td><h3><font align= center face= "verdana, arial,helvetica" size=1><b>CELULAR</b></font></h3></td>
            <td><h3><font align= center face= "verdana, arial,helvetica" size=1><b>E-MAIL</b></font></h3></td>
            <td><h3><font align= center face= "verdana, arial,helvetica" size=1><b>CPF</b></font></h3></td>
            <td><h3><font align= center face= "verdana, arial,helvetica" size=1><b>RG</b></font></h3></td>
            td><h3><font align= center face= "verdana, arial,helvetica" size=1><b>DESCRIÇÃO</b></font></h3></td>
            td><h3><font align= center face= "verdana, arial,helvetica" size=1><b>CEP</b></font></h3></td>
            td><h3><font align= center face= "verdana, arial,helvetica" size=1><b>NUMERO</b></font></h3></td>
            td><h3><font align= center face= "verdana, arial,helvetica" size=1><b>COMPLEMENTO</b></font></h3></td>

        <?php
        include "conecta.php";

        $id_cliente = $_GET["id_cliente"];
        $query = mysqli_query($conexao,"SELECT nome, celular, email, cpf, rg, descricao, cep, numero, complemento from gestao_de_clientes where id_cliente = '$id_cliente'") or die("erro1000");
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

            echo ("<tr><tr bgcolor=#EBEAD8>");
            echo ("<td><h3><INPUT TYPE = Text NAME = \"nome\" value = ".$nome.">"); echo("</INPUT></td>");
            echo ("<td><h3><INPUT TYPE = Text NAME = \"celular\" value = ".$celular.">"); echo("</INPUT></td>");
            echo ("<td><h3><INPUT TYPE = Text NAME = \"email\" value = ".$email.">"); echo("</INPUT></td>");
            echo ("<td><h3><INPUT TYPE = Text NAME = \"cpf\" value = ".$cpf.">"); echo("</INPUT></td>");
            echo ("<td><h3><INPUT TYPE = Text NAME = \"rg\" value = ".$rg.">"); echo("</INPUT></td>");
            echo ("<td><h3><INPUT TYPE = hidden NAME = \"descricao\" value = ".$descricao.">"); echo("</INPUT></td>");
            echo ("<td><h3><INPUT TYPE = hidden NAME = \"cep\" value = ".$cep.">"); echo("</INPUT></td>");
            echo ("<td><h3><INPUT TYPE = hidden NAME = \"numero\" value = ".$numero.">"); echo("</INPUT></td>");
            echo ("<td><h3><INPUT TYPE = hidden NAME = \"complemento\" value = ".$complemento.">"); echo("</INPUT></td>");
        }

        echo("<tr><tr bgcolor=#EBEAD8>");
        echo("</tr>");
        ?>

        </tr>
    </table>

        
            <input type="submit">
        </form>

</html>