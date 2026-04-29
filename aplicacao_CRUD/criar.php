<?php
include("conexao.php");

if(isset($_POST['nome']) && isset($_POST['telefone'])){

    $nome = $_POST['nome'];
    $telefone = $_POST['telefone'];

    $sql = "INSERT INTO contatos(nome, telefone)
            VALUES('$nome','$telefone')";

    if(mysqli_query($conexao, $sql)){
        echo "Contato cadastrado com sucesso!";
    } else{
        echo "Erro ao cadastrar: " . mysqli_error($conexao);
    }

}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cadastrar Contato</title>
</head>
<body>

<h2>Novo Contato</h2>

<form method="POST">
    Nome:
    <input type="text" name="nome" required>
    <br><br>

    Telefone:
    <input type="text" name="telefone" required>
    <br><br>

    <button type="submit">Salvar</button>
</form>

</body>
</html>