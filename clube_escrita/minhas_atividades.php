<?php
session_start();
include 'conexao.php';
if(!isset($_SESSION['id'])) header("Location: entrada.php");
?>
<!DOCTYPE html>
<html>
<head><title>Minhas Atividades</title></head>
<body>
    <h2>Atividades que eu criei</h2>
    <a href="minhas_submissoes.php">Voltar ao Início</a>
    <hr>
    <table border="1">
        <tr><th>Título</th><th>Data</th><th>Ação</th></tr>
        <?php
        $sql = "SELECT * FROM atividades WHERE usuario_id = ".$_SESSION['id'];
        $result = $conn->query($sql);

        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".$row['titulo']."</td>";
            echo "<td>".$row['data_criacao']."</td>";
            echo "<td><a href='participa_atividade.php?id=".$row['id']."'>Ver Respostas</a></td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>