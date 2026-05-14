<?php

// $inscricao = $_POST["inscricao"];
$crm_medico = $_POST["crm_medico"];
$salario = $_POST["salario"];


$conexao = mysqli_connect("127.0.0.1","root","");
mysqli_select_db($conexao,"maternidade");


$inserir = "INSERT INTO pagamentos(crm_medico,salario)
 values ('$crm_medico','$salario')";
$resultado =  mysqli_query($conexao, $inserir);

if($resultado){
    echo "
<script>

alert('Pagamento cadastrado com sucesso!');

window.location.href = 'paginaPrincipalMaternidade.html';

</script>

    ";
}

?>