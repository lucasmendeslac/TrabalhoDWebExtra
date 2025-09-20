<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema LA - Página de Registro</title>
</head>
<body>
    <h2>Registro de Usuário</h2>
    <form method="POST" action="registrar.php">
        <label for="nome">Nome:</label><br>
        <input type="text" id="nome" name="nome" required><br><br>
        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" required><br><br>
        <label for="senha">Senha:</label><br>
        <input type="password" id="senha" name="senha" required><br><br>
        <button type="submit">Registrar</button>
    </form>
    <p>Já tem uma conta? <a href="form_login.php">Faça login</a></p>
</body>
</html>

