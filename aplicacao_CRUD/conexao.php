<?php
$servidor = "127.0.0.1";
$usuario = "root";
$senha = "";
$banco = "agenda";


$conexao = mysqli_connect($servidor, $usuario, $senha, $banco);

 if(!$conexao) {
    die("Erro de conexão com o banco de dados!" . mysqli_connect_error());
 } 

?>