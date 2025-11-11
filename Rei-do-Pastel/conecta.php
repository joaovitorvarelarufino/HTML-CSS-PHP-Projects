<?php
$servidor="127.0.0.1";
$usuario="root";
$senha="";
$bancoDados="pastelaria";

$conexao = mysqli_connect($servidor, $usuario,$senha,$bancoDados) or die("ouve problemas ao acessar o banco de dados!!!");
?>