<?php
include"mysqlpoke.php";

$nome = $_POST['nome'];
$celular = $_POST['celular'];
$email = $_POST['email'];
$cpf = $_POST['cpf'];
$rg = $_POST['rg'];
$descricao = $_POST['descricao'];
$cep = $_POST['cep'];
$numero = $_POST['numero'];
$complemento = $_POST['complemento'];


$query = mysqli_query($conexao, "update gestao_de_clientes set nome = \"$nome\", celular = \"$celular\", email = \"$email\", cpf = \"$cpf\", rg = \"$rg\", descricao=\"$descricao\", cep=\"$cep\", numero=\"$numero\", complemento=\"$complemento\"
where id_cliente = '$codigo'"); 

header('location:');
?>