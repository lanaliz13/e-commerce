<?php
require_once "classes/User.class.php";

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (User::login($_POST['email'], $_POST['password'])) {
        header("Location: produtos.php");
        exit;
    } else {
        $msg = "❌ Email ou senha inválidos.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Login</h2>
        <form method="POST">
            Email: <input type="email" name="email" required><br>
            Senha: <input type="password" name="password" required><br>
            <button type="submit" class="btn">Entrar</button>
        </form>
        <p class="msg"><?= $msg ?></p>
        <a href="index.php" class="btn">Voltar</a>
    </div>
</body>
</html>
