<?php

$crm = $_POST["crm"];


$conexao = mysqli_connect("127.0.0.1","root","");
mysqli_select_db($conexao,"maternidade");

$deletar = "DELETE FROM pagamentos WHERE crm_medico='$crm'";
$resultado =  mysqli_query($conexao, $deletar);


$deletar = "DELETE FROM medicos WHERE crm='$crm'";
$resultado =  mysqli_query($conexao, $deletar);

if($resultado){
    echo "
<script>

alert('CRM excluido com sucesso!');

window.location.href = 'formularioMedicos.html';

</script>

    ";
}

?>