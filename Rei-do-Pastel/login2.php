<?php
session_start();
include('conecta.php');
if(empty($_GET) or (empty($_GET["nome"]) or (empty($_GET["senha"])))){
    header("Location:login.php");
}


$nome = $_GET["nome"];
$senha = $_GET['senha'];

$sql = "SELECT * FROM  cadastro WHERE nome = '{$nome}' AND senha = '{$senha}'";

$res = $conexao->query($sql) or die($conexao->error);

$row = $res->fetch_object();

$qtd = $res->num_rows;

if($qtd > 0 ){
  $_SESSION["nome"] = $nome;
  $_SESSION["nome"] = $row->nome;
  header("Location:splash.php");
}else{

    
    header("Location:login.php?e=100");
} 
?>