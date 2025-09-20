<?php
session_start(); 
require_once 'conexao.php';

$email = isset($_POST['email']) ? $_POST['email'] : '';
$senha = isset($_POST['senha']) ? $_POST['senha'] : '';

if ($email && $senha) {
    $stmt = $pdo->prepare('SELECT * FROM usuarios WHERE email = ?');
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();
    if ($usuario && password_verify($senha, $usuario['senha_hash'])) {
        $_SESSION['logado'] = true;
        $_SESSION['nome_usuario'] = $usuario['nome'];
        header('Location: painel.php');
        exit();
    } else {
        $_SESSION['erro_login'] = 'E-mail ou senha incorretos!';
        header('Location: form_login.php');
        exit();
    }
} else {
    $_SESSION['erro_login'] = 'Preencha todos os campos!';
    header('Location: form_login.php');
    exit();
}
