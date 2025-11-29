<!DOCTYPE html>
<html>
<head>
    <title>Cadastro de Usuário</title>
</head>
<body>
    <h2>Cadastro</h2>
    <form action="salva_usuario.php" method="POST">
        Nome Completo: <input type="text" name="nome_completo" required><br>
        Usuário: <input type="text" name="usuario" required><br>
        E-mail: <input type="email" name="email" required><br>
        Data de Nascimento: <input type="date" name="data_nascimento" required><br>
        CPF: <input type="text" name="cpf" required><br>
        Senha: <input type="password" name="senha" required><br>
        <button type="submit">Cadastrar</button>
    </form>
    <a href="entrada.php">Já tem conta? Login</a>
</body>
</html>