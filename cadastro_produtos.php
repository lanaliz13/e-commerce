<?php
require_once "classes/Product.class.php";

$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product = new Product($_POST['name'], $_POST['price'], $_POST['stock']);
    if ($product->salvar()) {
        $msg = "✅ Produto cadastrado com sucesso!";
        $msg_class = "success";
    } else {
        $msg = "❌ Erro ao cadastrar produto.";
        $msg_class = "error";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Produto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Cadastro de Produto</h2>
    <form method="POST">
        Nome: <input type="text" name="name" required><br>
        Preço: <input type="number" step="0.01" name="price" required><br>
        Estoque: <input type="number" name="stock" required><br>
        <button type="submit">Cadastrar</button>
    </form>
    <?php if($msg) echo "<p class='$msg_class'>$msg</p>"; ?>
    <a href="index.php" class="button">Voltar</a>
</div>
</body>
</html>
