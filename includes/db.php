<?php
// Inicia o código PHP

function db() {
// Cria uma função chamada "db"
// Sempre que você quiser acessar o banco, vai chamar: db()

try {
// O bloco "try" tenta executar o código
// Se algo der errado, o "catch" vai capturar o erro

// 🔍 Verifica onde o código está rodando
// $_SERVER é uma variável global do PHP com informações do servidor
// SERVER_NAME retorna o nome do servidor (ex: localhost ou domínio online)
if ($_SERVER['SERVER_NAME'] === 'localhost') {

// ============================
// 🔵 CONFIGURAÇÃO LOCAL (SEU PC)
// ============================

// DSN = Data Source Name (informações de conexão)
$dsn = 'mysql:host=127.0.0.1;dbname=usuariosteste;charset=utf8mb4';
// mysql → tipo do banco
// host=127.0.0.1 → servidor local (seu PC)
// dbname=usuariosteste → nome do banco local
// charset=utf8mb4 → suporta acentos e emojis

$user = 'root';
// Usuário padrão do MySQL no XAMPP

$pass = '';
// Senha do banco local (geralmente vazia no XAMPP)

} else {

// ============================
// 🌐 CONFIGURAÇÃO ONLINE
// ============================

$dsn = 'mysql:host=sql301.infinityfree.com;dbname=if0_41632609_userslar;charset=utf8mb4';
// host → servidor do InfinityFree
// dbname → nome do banco online (com prefixo)

$user = 'if0_41632609';
// Usuário do banco online

$pass = 'tPa9yE9WJQzS';
// Senha do banco online

}

// Aqui acontece a conexão de verdade
return new PDO($dsn, $user, $pass);
// PDO = classe que cria conexão com banco
// return → devolve essa conexão pra quem chamou a função

} catch (PDOException $e) {
// Se der erro na conexão, entra aqui

die("Erro ao conectar: " . $e->getMessage());
// die() encerra o programa imediatamente
// $e->getMessage() mostra o erro específico (ex: senha errada, banco inexistente, etc)
}
}
