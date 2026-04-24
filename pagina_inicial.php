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
<div class="inicio">
<p>Logado como: <b><?= htmlspecialchars($u['nome']) ?></b> | <a href="logout.php" class="sair">sair</a></p></div>

<!DOCTYPE html>
<html lang="en">
<link rel="stylesheet" href="pag.css?v=2">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=h1, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="caixa">
        <h3 class="title">Seja Bem Vindo(a) ao meu programa em PhP com MySQL</h3>
        <div class="curriculo">
            <div class="foto-texto">
                <div class="lado-esquerdo">
                   <a href=""> <img src="img/IMG_8791.jpg" alt="teste" class="img"></a>
                   <div class="redessociais">
                   <a href=""> <img src="img/github.png" alt="" class="links-rede"></a>
                    <a href=""><img src="img/linkedin.png" alt="" class="links-rede"></a>
                    <a href=""><img src="img/google (1).png" alt="" class="links-rede"></a>
                   <a href=""><img src="img/instagram.png" alt="" class="links-rede"></a> </div>
                </div>
                <div class="lado-direito">
                <p class="sobremim">Meu nome é Larissa, tenho 19 anos e moro em São Paulo. Atualmente eu curso Análise <br>e Desenvolvimento de Sistemas, pela instituição Senacsp no segundo semestre.
            <br>Esatava focando no meu desenvolvimento como dev, mas especificamente em habilidades full-stack.<br>Porém, recente descobri minha paixão por dados, e futuramento pretendo cursar Ciências de dados.</p>
                
                </div>
            </div>
        </div>

    </div>
</body>
</html>

<?php endif; ?> 
