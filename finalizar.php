<?php
require_once "classes/Cart.class.php";
require_once "classes/User.class.php";

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Finalizar Pedido</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Resumo do Pedido</h2>
        <?php
        if (isset($_SESSION['cart'])) {
            $cart = $_SESSION['cart'];
            $cart->listCart();
            echo "<br><b>Total: R$" . number_format($cart->getTotal(),2,',','.') . "</b>";
            unset($_SESSION['cart']);
            echo "<br>✅ Pedido finalizado com sucesso!";
        } else {
            echo "⚠️ Carrinho vazio!";
        }
        ?>
        <br><br>
        <a href="produtos.php" class="btn">Voltar aos produtos</a>
    </div>
</body>
</html>
