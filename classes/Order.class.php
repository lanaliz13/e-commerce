<?php
require_once __DIR__ . "/Cart.class.php";
require_once __DIR__ . "/User.class.php";

class Order extends Cart {
    public function checkout(User $user) {
        echo "<h3>Resumo do Pedido</h3>";
        echo User::getProfile() . "<br>";
        $this->listCart();
        echo "Total: R$" . number_format($this->getTotal(), 2);
    }

    public function __destruct() {
        echo "<br><em>Pedido finalizado.</em>";
    }
}
