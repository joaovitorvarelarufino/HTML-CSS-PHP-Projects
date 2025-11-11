<?php

include "conecta.php";

$nome = $_GET["nome"];
$celular = $_GET["celular"];
$email = $_GET["email"];
$cpf = $_GET["cpf"];
$rg = $_GET["rg"];
$descricao = $_GET["descricao"];
$cep = $_GET["cep"];
$numero = $_GET["numero"];
$complemento = $_GET["complemento"];

$query = mysqli_query($conexao, "insert into gestao_de_clientes ( nome, celular, email, cpf, rg, descricao, cep, numero, complemento)
 values ( '$nome', '$celular','$email','$cpf','$rg','$descricao','$cep','$numero','$complemento');");

mysqli_close($conexao);
header("Location: Clientes.php");


?>