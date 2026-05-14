<?php

$cpf = $_POST["cpf"];
$nome = $_POST["nome"];
$sobrenome = $_POST["sobrenome"];
$idade = $_POST["idade"];
$altura = $_POST["altura"];
$peso = $_POST["peso"];
$parto = $_POST["parto"];
$crm_medico = $_POST["crm_medico"];

$conexao = mysqli_connect("127.0.0.1","root","");
mysqli_select_db($conexao,"maternidade");


$inserir = "INSERT INTO pacientes(cpf,nome,sobrenome,idade,altura,peso,parto,crm_medico)
 values ('$cpf','$nome','$sobrenome','$idade','$altura','$peso','$parto','$crm_medico')";
$resultado =  mysqli_query($conexao, $inserir);

if($resultado){
    echo "
<script>

alert('Paciente cadastrado com sucesso!');

window.location.href = 'paginaPrincipalMaternidade.html';

</script>

    ";
}

?>