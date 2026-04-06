<?php
// session_start();

// if (!isset($_SESSION['dados'])) {
//     header("Location: index.php");
//     exit;
// }

// $dados = $_SESSION['dados'];
// ?>

<!DOCTYPE html>
<html>

<head>
    <title>Sucesso</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h2>Cadastro realizado com sucesso!</h2>

    <ul>
        <li>Nome:<?= htmlspecialchars($dados['nome']) ?></li>
        <li>Email:<?= htmlspecialchars($dados['email']) ?></li>
        <li>Idade:<?= htmlspecialchars($dados['idade']) ?></li>
        <li>Cidade:<?= htmlspecialchars($dados['cidade']) ?></li>
        <li>Telefone:<?= htmlspecialchars($dados['telefone']) ?></li>
    </ul>

    <a href="index.php">Novo cadastro</a>

</body>

</html>