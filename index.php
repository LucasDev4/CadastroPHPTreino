<?php
// session_start();

$erros = [];
$nome = $email = $idade = $cidade = $telefone = "";
$sucesso = false;
// $active = true ? '' : 'containerClose';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';
    $confirmacao = $_POST['confirmacao'] ?? '';
    $idade = $_POST['idade'] ?? '';
    $cidade = $_POST['cidade'] ?? '';
    $telefone = $_POST['telefone'] ?? '';
    $nomeLimpo = preg_replace('/[^\p{L}\s]/u', '', $nome);

    // NOME
    if (empty($nome)) {
        $erros['nome'] = "Nome obrigatório";
    } else if (strlen($nome) < 3) {
        $erros['nome'] = "Mínimo 3 caracteres";
    } else if (preg_match('/\d/', $nome)) {
        $erros['nome'] = "O nome não pode haver numero.";
    } else if ($nomeLimpo !== $nome) {
        $erros['nome'] = "O nome não pode haver caracter especial.";
    }

    // EMAIL
    if (empty($email)) {
        $erros['email'] = "Email obrigatório";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros['email'] = "Email inválido";
    }

    // SENHA
    if (empty($senha)) {
        $erros['senha'] = "Senha obrigatória";
    } else if (strlen($senha) < 6) {
        $erros['senha'] = "Mínimo 6 caracteres";
    }

    // CONFIRMAÇÃO
    if ($senha !== $confirmacao) {
        $erros['confirmacao'] = "Senhas não coincidem";
    }

    // IDADE
    if (empty($idade)) {
        $erros['idade'] = "Idade obrigatória";
    } else if (!filter_var($idade, FILTER_VALIDATE_INT)) {
        $erros['idade'] = "Idade inválida";
    } else if ($idade < 18 || $idade > 120) {
        $erros['idade'] = "Entre 18 e 120 anos";
    }

    //TELEFONE
    if (empty($telefone)) {
        $erros['telefone'] = "Telefone obrigatório";
    } elseif (preg_match('/^\d+$/', $telefone)) {
        $erros['telefone'] = "Telefone deve conter apenas numeros.";
    } else if (strlen($telefone) < 10 || strlen($telefone) > 11) {
        $erros['telefone'] = "O telefone deve ter entre 10 e 11 numeros.";
    }

    // CIDADE
    if (empty($cidade)) {
        $erros['cidade'] = "Cidade obrigatória";
    } else if (strlen($cidade) < 2) {
        $erros['cidade'] = "Mínimo 2 caracteres";
    }

    // TERMOS
    if (!isset($_POST['termos'])) {
        $erros['termos'] = "Aceite os termos";
    }

    if (count($erros) === 0) {
        $sucesso = true;
    }

    // // SUCESSO
    // if (count($erros) === 0) {
    //     $_SESSION['dados'] = [
    //         'nome' => $nome,
    //         'email' => $email,
    //         'idade' => $idade,
    //         'cidade' => $cidade,
    //         'telefone' => $telefone
    //     ];
    //     header("Location: sucesso.php")
    //     exit;
    // }

}

?>

<!DOCTYPE html>
<html>

<head>
    <title>Cadastro</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <section class="container">
        <h2 class="erroTitle">
            <?php if (!empty($erros)) {
                echo "Tem erros no formulario <br>";
                echo "------ Quantidade: " . count($erros) . " ------";
            } ?>
        </h2>
        <form method="POST" class="<?= $sucesso ? 'containerClose' : ''; ?>">

            <h2>Cadastro</h2>

            <!-- NOME -->
            <input type="text" name="nome" placeholder="Nome" class="<?= isset($erros['nome']) ? 'input-erro' : '' ?>"
                value="<?= htmlspecialchars($nome) ?>">
            <div class="erro"><?= $erros['nome'] ?? '' ?></div>

            <!-- EMAIL -->
            <input type="text" name="email" placeholder="Email"
                class="<?= isset($erros['email']) ? 'input-erro' : '' ?>" value="<?= htmlspecialchars($email) ?>">
            <div class="erro"><?= $erros['email'] ?? '' ?></div>

            <!-- SENHA -->
            <input type="password" name="senha" placeholder="Senha"
                class="<?= isset($erros['senha']) ? 'input-erro' : '' ?>">
            <div class="erro"><?= $erros['senha'] ?? '' ?></div>

            <!-- CONFIRMA -->
            <input type="password" name="confirmacao" placeholder="Confirmar senha"
                class="<?= isset($erros['confirmacao']) ? 'input-erro' : '' ?>">
            <div class="erro"><?= $erros['confirmacao'] ?? '' ?></div>

            <!-- IDADE -->
            <input type="number" name="idade" placeholder="Idade" value="<?= htmlspecialchars($idade) ?>"
                class="<?= isset($erros['idade']) ? 'input-erro' : '' ?>">
            <div class="erro"><?= $erros['idade'] ?? '' ?></div>

            <!-- TELEFONE -->
            <input type="tel" name="telefone" placeholder="(11) 99999-9999" value="<?= htmlspecialchars($telefone) ?>"
                class="<?= isset($erros['telefone']) ? 'input-erro' : '' ?>">
            <div class="erro"><?= $erros['telefone'] ?? '' ?></div>

            <!-- CIDADE -->
            <input type="text" name="cidade" placeholder="Cidade" value="<?= htmlspecialchars($cidade) ?>"
                class="<?= isset($erros['cidade']) ? 'input-erro' : '' ?>">
            <div class="erro"><?= $erros['cidade'] ?? '' ?></div>

            <!-- TERMOS -->
            <label>
                <input type="checkbox" name="termos">
                Aceito os termos
            </label>
            <div class="erro"><?= $erros['termos'] ?? '' ?></div>


            <button type="submit">Cadastrar</button>

        </form>

        <div class="sucess">
            <?php if ($sucesso): ?>
                <h2 class="sucess">Cadastro realizado com sucesso!</h2>
                <a href="index.php">
                    <button type="submit">Cadastrar novamente</button>
                </a>
            <?php endif ?>

        </div>
    </section>
</body>

</html>