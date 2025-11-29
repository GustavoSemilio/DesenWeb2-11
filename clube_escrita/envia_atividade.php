<?php
session_start();
if(!isset($_SESSION['id'])) header("Location: entrada.php");
?>
<!DOCTYPE html>
<html>
<body>
    <h2>Criar Nova Atividade</h2>
    <form action="salva_atividade.php" method="POST">
        Título: <input type="text" name="titulo" required><br>
        Comentário/Descrição:<br>
        <textarea name="comentario" rows="5" required></textarea><br>
        <button type="submit">Criar Atividade</button>
    </form>
    <a href="atividades.php">Voltar</a>
</body>
</html>