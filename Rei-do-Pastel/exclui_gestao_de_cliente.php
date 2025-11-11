<?php
$id_cliente = $_GET["id_cliente"];
 include "conecta.php";
 $query = mysqli_query($conexao, "delete from gestao_de_clientes where id_cliente = ".$id_cliente);
 header('location:gestao_de_clientes');
 mysqli_close($conexao);

?>