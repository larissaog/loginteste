<?php
require __DIR__ . '/includes/db.php';
session_start();

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = trim($_POST['senha'] ?? '');

    if ($email === '' || $senha === '') {
        $erro = 'Preencha e-mail e senha.';
    } else {
        // Busca usuário pelo e-mail
        $sql = 'SELECT id, nome, senha FROM usuarios1 WHERE email = :email';
        $stmt = db()->prepare($sql);
        $stmt->execute(['email' => $email]);
        $u = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($u && password_verify($senha, $u['senha'])) {
            $_SESSION['login'] = [
                'id' => (int)$u['id'],
                'nome' => $u['nome']
            ];

            header('Location: pagina_inicial.php?msg=logado');
            exit;
        } else {
            $erro = 'E-mail ou senha incorretos.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Login</title>
<link rel="stylesheet" href="styleL.css?v=2">
</head>
<body>

<section class="login">
<h2 class="p-login">Login</h2>

<?php if ($erro): ?>
<p style="color:red;"><?= htmlspecialchars($erro) ?></p>
<?php endif; ?>

<form method="post" class="formulario">
    <p>
        <label>E-mail:<br>
            <input type="email" name="email" required>
        </label>
    </p>
    <p>
        <label>Senha:<br>
            <input type="password" name="senha" required>
        </label>
    </p>
    <button type="submit" class="btLogin">Entrar</button>
    <p><a href="cadastro.php" class="login1">Não tem conta? Cadastre-se</a></p>
</form>


</section>
</body>
</html>
