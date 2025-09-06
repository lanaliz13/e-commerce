<?php
require_once "classes/Cart.class.php";
require_once "classes/Product.class.php";

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Inicializa o carrinho
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = new Cart();
}

$cart = $_SESSION['cart'];
$products = Product::listar();
$msg = "";

// Adiciona produto ao carrinho
if (isset($_GET['add'])) {
    foreach ($products as $p) {
        if ($p['id'] == $_GET['add']) {
            $productObj = new Product($p['name'], $p['price'], $p['stock']);
            $cart->addProduct($productObj, 1);
            $msg = "✅ Produto adicionado ao carrinho!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Produtos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Produtos disponíveis</h2>
        <p class="msg"><?= $msg ?></p>
        <?php foreach ($products as $p): ?>
            <div class="product">
                <strong><?= $p['name'] ?></strong><br>
                R$<?= number_format($p['price'],2,',','.') ?><br>
                <a href="produtos.php?add=<?= $p['id'] ?>" class="btn">Adicionar ao carrinho</a>
            </div>
        <?php endforeach; ?>
        <br>
        <a href="carrinho.php" class="btn">Ver Carrinho</a>
    </div>
</body>
</html>
