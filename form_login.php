<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema LA - Página de Login</title>
</head>
<body>
    <h2>Login</h2>
    <?php
    session_start();
    if (isset($_SESSION['erro_login'])) {
        echo '<p style="color:red;">' . $_SESSION['erro_login'] . '</p>';
        unset($_SESSION['erro_login']);
    }
    ?>
    <form method="POST" action="autenticar.php">
        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" required><br><br>
        <label for="senha">Senha:</label><br>
        <input type="password" id="senha" name="senha" required><br><br>
        <button type="submit">Entrar</button>
    </form>
    <p>Não tem uma conta? <a href="form_registro.php">Registre-se</a></p>
</body>
</html>
