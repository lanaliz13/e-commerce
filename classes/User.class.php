<?php
require_once __DIR__ . "/../conexao.php";


session_start();

class User {
    private $id;
    private $name;
    private $email;
    private $password;

    public function __construct($name, $email, $password) {
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
    }

    public function salvar() {
        $pdo = Conexao::getConexao();
        $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute([$this->name, $this->email, password_hash($this->password, PASSWORD_DEFAULT)]);
    }

    public static function login($email, $password) {
        $pdo = Conexao::getConexao();
        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user;
            return true;
        }
        return false;
    }

    public static function getProfile() {
        if (isset($_SESSION['user'])) {
            $u = $_SESSION['user'];
            return "Usuário: {$u['name']} ({$u['email']})";
        }
        return "Nenhum usuário logado";
    }
}
