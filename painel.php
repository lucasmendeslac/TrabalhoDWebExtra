<?php
session_start();
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header('Location: form_login.php');
    exit();
} 
$nome = isset($_SESSION['nome_usuario']) ? $_SESSION['nome_usuario'] : 'Usuário';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema LA - Painel</title>
</head>
<body>
    <h2>Bem-vindo ao Painel, <?php echo htmlspecialchars($nome); ?>!</h2>
    <a href="logout.php">Sair</a>
</body>
</html>

