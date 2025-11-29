<?php
session_start();
include 'conexao.php';
if(!isset($_SESSION['id'])) header("Location: entrada.php");
?>
<!DOCTYPE html>
<html>
<head><title>Mural de Atividades</title></head>
<body>
    <p align="right">Usuário: <?php echo $_SESSION['usuario']; ?></p>
    <h2>Atividades e Discussões</h2>
    <a href="envia_atividade.php">Criar Nova Atividade</a> | <a href="minhas_submissoes.php">Home</a>
    <hr>
    <?php
    $sql = "SELECT a.*, u.usuario FROM atividades a JOIN usuarios u ON a.usuario_id = u.id ORDER BY a.data_criacao DESC";
    $result = $conn->query($sql);

    while($row = $result->fetch_assoc()) {
        echo "<div style='border:1px solid #ccc; padding:10px; margin-bottom:10px;'>";
        echo "<h3>".$row['titulo']." (Autor: ".$row['usuario'].")</h3>";
        echo "<p>".$row['comentario']."</p>";
        echo "<a href='participa_atividade.php?id=".$row['id']."'>Ver Discussão / Participar</a>";
        echo "</div>";
    }
    ?>
</body>
</html>