<?php
require_once "classes/User.class.php";

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>E-Commerce</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <img src="img/banner.png" alt="Banner da Loja" class="banner">
        <h2>Bem-vindo à Loja</h2>
        <a href="cadastro_usuario.php" class="btn">Cadastrar Usuário</a>
        <a href="cadastro_produto.php" class="btn">Cadastrar Produto</a>
        <a href="login.php" class="btn">Login</a>
        <a href="produtos.php" class="btn">Ver Produtos</a>
    </div>
</body>
</html>
