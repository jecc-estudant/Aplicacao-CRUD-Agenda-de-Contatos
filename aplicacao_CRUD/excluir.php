<?php
include("conexao.php");

$id = $_GET['id'];

$sql = "DELETE FROM contatos WHERE id=$id";

if(mysqli_query($conexao,$sql)){
   echo "Contato excluído com sucesso!";
}else{
   echo "Erro ao excluir.";
}

?>
<br><br>
<a href="ler.php">Voltar</a>