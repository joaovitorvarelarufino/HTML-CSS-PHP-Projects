<?php
    include "conecta.php";

    $nome = $_POST["nome"];
    $celular =$_POST["celular"];
    $email = $_POST["email"];
    $cpf = $_POST["cpf"];
    $rg = $_POST["rg"];
    $descricao = $_POST["descricao"];
    $cep = $_POST["cep"]; 
    $numero = $_POST["numero"]; 
    $complemento = $_POST["complemento"];

    echo $nome."<br>";
    echo $celular."<br>";
    echo $email."<br>";
    echo $cpf."<br>";
    echo $rg."<br>";
    echo $descricao."<br>";
    echo $cep."<br>";
    echo $numero."<br>";
    echo $complemento."<br>";

    $query = mysqli_query($conexao,"update gestao_de_clientes set nome = '$nome'
    ,celular = '$celular', email = '$email',
    cpf = '$cpf', rg = '$rg', descricao = '$descricao', cep = '$cep', numero = '$numero', complemento = '$complemento'
    where id_cliente = $id") or die ("ERRO 1000!");

    echo "<h1> Alterado!!</h1>";
    header('location:consulta_gestao_de_clientes');
?>