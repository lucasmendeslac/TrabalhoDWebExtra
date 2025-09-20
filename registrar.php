<?php
require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = isset($_POST['nome']) ? trim($_POST['nome']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $senha = isset($_POST['senha']) ? $_POST['senha'] : ''; 

    if ($nome && $email && $senha) {
        $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
        try {
            $stmt = $pdo->prepare('INSERT INTO usuarios (nome, email, senha_hash) VALUES (?, ?, ?)');
            $stmt->execute([$nome, $email, $senha_hash]);
            header('Location: form_login.php');
            exit();
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $erro = 'E-mail já cadastrado!';
            } else {
                $erro = 'Erro ao registrar: ' . $e->getMessage();
            }
        }
    } else {
        $erro = 'Preencha todos os campos!';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Registro</title>
</head>
<body>
    <?php if (isset($erro)) { echo '<p style="color:red;">' . htmlspecialchars($erro) . '</p>'; } ?>
    <a href="form_registro.php">Voltar ao registro</a> |
    <a href="form_login.php">Ir para login</a>
</body>
</html>

