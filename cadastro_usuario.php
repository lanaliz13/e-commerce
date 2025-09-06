<?php
require_once "classes/User.class.php";

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$msg = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = new User($_POST['name'], $_POST['email'], $_POST['password']);
    if ($user->salvar()) {
        $msg = "✅ Usuário cadastrado com sucesso!";
        $msg_class = "success";
    } else {
        $msg = "❌ Erro ao cadastrar usuário.";
        $msg_class = "error";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Usuário</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Cadastro de Usuário</h2>
    <form method="POST">
        Nome: <input type="text" name="name" required><br>
        Email: <input type="email" name="email" required><br>
        Senha: <input type="password" name="password" required><br>
        <button type="submit">Cadastrar</button>
    </form>
    <?php if($msg) echo "<p class='$msg_class'>$msg</p>"; ?>
    <a href="index.php" class="button">Voltar</a>
</div>
</body>
</html>
