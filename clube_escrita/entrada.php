<!DOCTYPE html>
<html>
<head>
    <title>Login - Clube de Escrita</title>
</head>
<body>
    <h2>Entrada</h2>
    <form action="busca_usuario.php" method="POST">
        E-mail ou Usuário: <input type="text" name="login" required><br>
        Senha: <input type="password" name="senha" required><br>
        <button type="submit">Entrar</button>
    </form>
    <a href="cadastro_usuario.php">Cadastrar</a>
</body>
</html>