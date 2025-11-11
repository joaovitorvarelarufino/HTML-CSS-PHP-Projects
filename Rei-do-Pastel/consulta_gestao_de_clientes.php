<html>
    
<table border="4">
<?php

include "conecta.php";

if(isset($_POST['search'])){
    $searchValue = $_POST['search'];
    $query = mysqli_query($conexao, "SELECT * FROM gestao_de_clientes WHERE id_cliente LIKE '%$searchValue%' GROUP BY 1;");

} else {

$query = mysqli_query($conexao, "SELECT * FROM gestao_de_clientes group by 1;");
}
while($saida = mysqli_fetch_array($query))
{
$id_cliente = $saida[0];
$nome = $saida[1];
$celular = $saida[2];
$email = $saida[3];
$cpf = $saida[4];
$rg = $saida[5];
$descricao = $saida[6];
$cep = $saida[7];
$numero = $saida[8];
$complemento = $saida[9];

echo("<tr bgcolor =#FFFFFF></tr>");

echo("<td font align = center face=\"verdana, arial, helvetica\"size=1>".$nome);echo("</td>");
echo("<td font align = center face=\"verdana, arial, helvetica\"size=1>".$celular);echo("</td>");
echo("<td font align = center face=\"verdana, arial, helvetica\"size=1>".$email);echo("</td>");
echo("<td font align = center face=\"verdana, arial, helvetica\"size=1>".$cpf);echo("</td>");
echo("<td font align = center face=\"verdana, arial, helvetica\"size=1>".$rg);echo("</td>");
echo("<td font align = center face=\"verdana, arial, helvetica\"size=1>".$descricao);echo("</td>");
echo("<td font align = center face=\"verdana, arial, helvetica\"size=1>".$cep);echo("</td>");
echo("<td font align = center face=\"verdana, arial, helvetica\"size=1>".$numero);echo("</td>");
echo("<td font align = center face=\"verdana, arial, helvetica\"size=1>".$complemento);echo("</td>");
echo("<td><h3><font size=1><A HREF=altera_cliente.php?id=".$id_cliente.">alterar");echo("</font></td>");
echo("<td align= center><font align= center face=\"verdana, arial, heletica\"size=1>
<A HREF = exclusao.php?id=".$id_cliente.">excluir");echo("</td>");
}
echo("</tr>");
mysqli_close($conexao);

?>

</table>

</html>
