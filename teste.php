<?php

session_start();
session_destroy();
header('Location: login.php?msg=logout');
exit;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    seja bem vindo ao meu site
</body>
</html>