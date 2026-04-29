<?php
include("conexao.php");

$sql = "SELECT * FROM contatos";
$resultado = mysqli_query($conexao,$sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Agenda de Contatos</title>

<link rel="stylesheet" href="styles.css">

</head>
<body>

<div class="header">

    <div class="logo">
        <img src="assets\logo.png" alt="Logo">
        <div>
            <h1>AGENDA</h1>
            <span>CONTATOS</span>
        </div>
    </div>

    <div class="menu">
        <a href="index.php">Início</a>
        <a href="criar.php">Cadastrar</a>
        <a href="ler.php">Listar</a>
    </div>

</div>

<div class="container">

<div class="card">
    <h2>Bem-vindo à sua Agenda!</h2>
    <p>Gerencie seus contatos de forma simples e eficiente.</p>

    <a href="criar.php" class="btn btn-primary">Cadastrar Novo Contato</a>
    <a href="ler.php" class="btn btn-secondary">Ver Contatos</a>
</div>

<div class="table-container">

    <h2>Contatos Cadastrados</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Telefone</th>
        <th>Ações</th>
    </tr>

    <?php while($dados = mysqli_fetch_assoc($resultado)){ ?>

        <tr>
            <td><?php echo $dados['id']; ?></td>
            <td><?php echo $dados['nome']; ?></td>
            <td><?php echo $dados['telefone']; ?></td>

            <td>
                <a class="editar" href="atualizar.php?id=<?php echo $dados['id']; ?>">Editar</a>
                <a class="excluir" href="excluir.php?id=<?php echo $dados['id']; ?>" onclick="return confirm('Deseja excluir este contato?')">Excluir</a>
            </td>

        </tr>

    <?php } ?>

</table>

</div>

</div>

</body>
</html>
