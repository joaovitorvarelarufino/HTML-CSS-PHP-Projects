    <?php

include "conecta.php";

$nome = $_GET["nome"];
$cpf = $_GET["cpf"];
$rg = $_GET["rg"];
$senha = $_GET["senha"];
$celular = $_GET["telefone"];
$email = $_GET["email"];
$cep = $_GET["cep"];
$numero_da_casa = $_GET["numcasa"];
echo $nome;
$query = mysqli_query($conexao, "insert into cadastro ( nome, cpf, rg, senha, celular, email, cep, numero_da_casa ) 
values ( '$nome', '$cpf','$rg','$senha','$celular','$email','$cep','$numero_da_casa');");
mysqli_close($conexao);

header("Location: login.php");
?>