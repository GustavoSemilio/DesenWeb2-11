<?php
session_start();
include 'conexao.php';
if(!isset($_SESSION['id'])) header("Location: entrada.php");
?>
<!DOCTYPE html>
<html>
<head><title>Painel do Usuário</title></head>
<body>
    <p align="right">Usuário: <?php echo $_SESSION['usuario']; ?></p>
    <h1>Minhas Submissões</h1>
    <a href="envia_submissao.php">Enviar Novo Texto</a> | 
    <a href="submissoes.php">Avaliar Outros</a> | 
    <a href="atividades.php">Atividades</a> |
    <a href="minhas_atividades.php">Minhas Atividades</a>
    <hr>
    
    <table border="1">
        <tr><th>Título</th><th>Data</th><th>Situação</th></tr>
        <?php
        $sql = "SELECT * FROM submissoes WHERE usuario_id = ".$_SESSION['id'];
        $result = $conn->query($sql);

        while($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".$row['titulo']."</td>";
            echo "<td>".$row['data_submissao']."</td>";
            echo "<td><a href='visualiza_submissao.php?id=".$row['id']."'>Ver Avaliações</a></td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>