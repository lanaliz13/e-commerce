<?php
require_once __DIR__ . "/../conexao.php";



class Product {
    private $id;
    private $name;
    private $price;
    private $stock;

    public function __construct($name, $price, $stock) {
        $this->name = $name;
        $this->price = $price;
        $this->stock = $stock;
    }

    public function salvar() {
        $pdo = Conexao::getConexao();
        $sql = "INSERT INTO products (name, price, stock) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$this->name, $this->price, $this->stock]);
    }

    public static function listar() {
        $pdo = Conexao::getConexao();
        $sql = "SELECT * FROM products";
        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPrice() {
        return $this->price;
    }

    public function getInfo() {
        return "{$this->name} - R$" . number_format($this->price, 2, ',', '.');
    }
}
