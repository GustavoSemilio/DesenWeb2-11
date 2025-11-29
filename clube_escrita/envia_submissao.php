<?php
session_start();
if(!isset($_SESSION['id'])) header("Location: entrada.php");
?>
<!DOCTYPE html>
<html>
<head><title>Enviar Texto</title></head>
<body>
    <p align="right">Usuário: <?php echo $_SESSION['usuario']; ?> | <a href="entrada.php">Sair</a></p>
    <h2>Nova Submissão</h2>
    <form action="salva_submissao.php" method="POST" enctype="multipart/form-data">
        Título: <input type="text" name="titulo" required><br>
        Observações: <textarea name="observacoes"></textarea><br>
        Arquivo (PDF ou TXT): <input type="file" name="arquivo" accept=".pdf, .txt" required><br>
        <button type="submit">Enviar</button>
    </form>
    <a href="minhas_submissoes.php">Voltar</a>
</body>
</html>