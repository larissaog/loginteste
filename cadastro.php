<?php
require __DIR__ . '/includes/db.php';
session_start();

$erro = '';
$ok = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $senha = trim($_POST['senha'] ?? '');

    // Validação simples
    if ($nome === '' || mb_strlen($nome) < 3) {
        $erro = 'Nome é obrigatório (mín. 3 caracteres).';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'E-mail inválido.';
    } elseif ($telefone === '' || mb_strlen(preg_replace('/\D+/', '', $telefone)) < 8) {
        $erro = 'Telefone inválido.';
    } elseif ($senha === '' || mb_strlen($senha) < 4) {
        $erro = 'Senha inválida (mín. 4 caracteres).';
    }

    // Se não houver erro, salva no banco
    if ($erro === '') {
        try {
            $hash = password_hash($senha, PASSWORD_DEFAULT);

            $sql = 'INSERT INTO usuarios1 (nome, email, telefone, senha) 
                    VALUES (:nome, :email, :telefone, :senha)';
            $stmt = db()->prepare($sql);
            $stmt->execute([
                ':nome' => $nome,
                ':email' => $email,
                ':telefone' => $telefone,
                ':senha' => $hash
            ]);

            $ok = true;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $erro = 'Este e-mail já está cadastrado.';
            } else {
                $erro = 'Erro ao salvar: ' . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
    <link rel="stylesheet" href="styleC.css?v=2">
<head>
<meta charset="UTF-8">
<title>Cadastro</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<section class="cadastro">


<h2 class="p-cadastro">Cadastro</h2>

<?php if ($erro): ?>
<p style="color:red;"><?= htmlspecialchars($erro) ?></p>
<?php endif; ?>

<?php if ($ok): ?>
<p style="color:green;">Cadastro realizado com sucesso! <a href="login.php">Faça login</a></p>
<?php endif; ?>

<form method="post" class="formulario">
    <p>
        <label>Nome:<br>
            <input type="text" name="nome" required>
        </label>
    </p>
    <p>
        <label>E-mail:<br>
            <input type="email" name="email" required>
        </label>
    </p>
    <p>
        <label>Telefone:<br>
            <input type="text" name="telefone" required>
        </label>
    </p>
    <p>
        <label>Senha:<br>
            <input type="password" name="senha" required>
        </label>
    </p>
    <div class="buttondiv"><button type="submit" class="btCadastro">Cadastrar</button></div>

    <p><a href="login.php" class="login">Já tem conta? Faça login</a></p>
    <div class="redessociais">
        <img src="./img/facebook (1).png" alt="teste" >
        <img src="./img/google (1).png" alt="teste">
        <img src="./img/instagram.png" alt="teste">
    </div>


</form>



</section>
</body>
</html>
