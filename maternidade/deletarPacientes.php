<?php

$cpf = $_POST["cpf"];


$conexao = mysqli_connect("127.0.0.1","root","");
mysqli_select_db($conexao,"maternidade");

$deletar = "DELETE FROM recem WHERE cpf_mae='$cpf'";
$resultado =  mysqli_query($conexao, $deletar);


$deletar = "DELETE FROM pacientes WHERE cpf='$cpf'";
$resultado =  mysqli_query($conexao, $deletar);

if($resultado){
    echo "
<script>

alert('Paciente excluido com sucesso!');

window.location.href = 'formularioMedicos.html';

</script>

    ";
}

?>