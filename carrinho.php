<?php
require_once "classes/Cart.class.php";
require_once "classes/Product.class.php";

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = new Cart();
}

$cart = $_SESSION['cart'];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Carrinho</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Seu Carrinho</h2>
        <?php
        $cart->listCart();
        echo "<br><b>Total: R$" . number_format($cart->getTotal(),2,',','.') . "</b>";
        ?>
        <br><br>
        <a href="finalizar.php" class="btn">Finalizar Pedido</a>
        <br><br>
        <a href="produtos.php" class="btn">Voltar aos produtos</a>
    </div>
</body>
</html>
