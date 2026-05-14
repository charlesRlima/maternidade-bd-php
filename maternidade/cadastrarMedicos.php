<?php

$crm = $_POST["crm"];
$nome = $_POST["nome"];
$sobrenome = $_POST["sobrenome"];
$formacao = $_POST["formacao"];
$especialidade = $_POST["especialidade"];

$conexao = mysqli_connect("127.0.0.1","root","");
mysqli_select_db($conexao,"maternidade");


$inserir = "INSERT INTO medicos(crm,nome,sobrenome,formacao,especialidade)
 values ('$crm','$nome','$sobrenome','$formacao','$especialidade')";
$resultado =  mysqli_query($conexao, $inserir);

if($resultado){
    echo "
<script>

alert('Médico cadastrado com sucesso!');

window.location.href = 'formularioMedicos.html';

</script>

    ";
}

?>