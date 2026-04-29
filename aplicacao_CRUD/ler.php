<?php
include("conexao.php");

$sql = "SELECT * FROM contatos";

$resultado = mysqli_query($conexao,$sql);

echo "<h1>Lista de Contatos</h1>";

while($coluna = mysqli_fetch_assoc($resultado)){
    
    echo "ID: ".$coluna['id']."<br>";
    echo "Nome: ".$coluna['nome']."<br>";
    echo "Telefone: ".$coluna['telefone']."<br>";

    echo "
    <a href='atualizar.php?id=".$coluna['id']."'>Editar</a>
    |
    <a href='excluir.php?id=".$coluna['id']."'>Excluir</a>
    ";

    echo "<hr>";
}
?>