<?php
// serve para colocar nas paginas em que eu quero que o usuario faça login para acessar

session_start(); // inicia (ou retoma) a sessão para poder ler $_SESSION

// se não existir usuario logado na sessao...
if (!isset($_SESSION['login'])) {
    // manda o navegador para a tela de login com um aviso na URL
    header('Location: login.php?msg=login');
    exit; 
}
?>

<?php
// mostra o nome do usuario logado e o link de sair (se houver sessão ativa)
$u = $_SESSION['login'] ?? null;
if ($u): ?>

<p>Logado como: <b><?= htmlspecialchars($u['nome']) ?></b> | <a href="logout.php">sair</a></p>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=h1, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Bem vindo, voce esta logado!</h1>
</body>
</html>

<?php endif; ?> 
