<?php
session_start();
include 'conexao.php';
if(!isset($_SESSION['id'])) header("Location: entrada.php");
?>
<!DOCTYPE html>
<html>
<head><title>Avaliar Textos</title></head>
<body>
    <p align="right">Usuário: <?php echo $_SESSION['usuario']; ?></p>
    <h2>Textos para Avaliar</h2>
    <table border="1">
        <tr><th>Título</th><th>Autor</th><th>Ação</th></tr>
        <?php
        // Mostra submissões que NÃO são do usuário logado
        $sql = "SELECT s.*, u.usuario FROM submissoes s 
                JOIN usuarios u ON s.usuario_id = u.id 
                WHERE s.usuario_id != ".$_SESSION['id'];
        $result = $conn->query($sql);
        
        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".$row['titulo']."</td>";
            echo "<td>".$row['usuario']."</td>";
            echo "<td><a href='avalia_submissao.php?id=".$row['id']."'>Avaliar</a></td>";
            echo "</tr>";
        }
        ?>
    </table>
    <br>
    <a href="minhas_submissoes.php">Minhas Submissões</a> | <a href="atividades.php">Atividades</a>
</body>
</html>