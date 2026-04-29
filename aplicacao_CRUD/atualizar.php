<?php
include("conexao.php");

$id = $_GET['id'];

if(isset($_POST['atualizar'])){

    $nome = $_POST['nome'];
    $telefone = $_POST['telefone'];

    $sql = "UPDATE contatos
            SET nome='$nome',
                telefone='$telefone'
            WHERE id=$id";

    if(mysqli_query($conexao,$sql)){
        echo "Contato atualizado com sucesso!";
    }else{
        echo "Erro ao atualizar.";
    }
}

$sql = "SELECT * FROM contatos WHERE id=$id";
$resultado = mysqli_query($conexao,$sql);
$dados = mysqli_fetch_assoc($resultado);

?>

<!DOCTYPE html>
<html>
<head>
<title>Atualizar Contato</title>
</head>
<body>

<h2>Editar Contato</h2>

<form method="POST">

Nome:
<input type="text"
name="nome"
value="<?php echo $dados['nome']; ?>">

<br><br>

Telefone:
<input type="text"
name="telefone"
value="<?php echo $dados['telefone']; ?>">

<br><br>

<button name="atualizar">
Atualizar
</button>

</form>

</body>
</html>