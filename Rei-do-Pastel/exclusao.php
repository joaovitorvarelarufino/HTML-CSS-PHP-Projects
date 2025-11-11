<?php

    $id = $_GET["id"];

    echo $id;

    include "conecta.php";

    $query = mysqli_query($conexao,"delete from gestao_de_clientes where id_cliente = ".$id);
    mysqli_close($conexao);
    header('location:consulta_gestao_de_clientes');
?>