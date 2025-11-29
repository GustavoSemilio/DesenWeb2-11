<?php
session_start();
include 'conexao.php';
$id = $_GET['id'];

// Confere se pertence ao usuário
$check = $conn->query("SELECT * FROM submissoes WHERE id=$id AND usuario_id=".$_SESSION['id']);
if($check->num_rows == 0) die("Texto não encontrado ou acesso negado.");
$texto = $check->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<body>
    <h2>Relatório do Texto: <?php echo $texto['titulo']; ?></h2>
    <h3>Comentários recebidos:</h3>
    <ul>
    <?php
    $sql_av = "SELECT a.*, u.usuario FROM avaliacoes a 
               JOIN usuarios u ON a.usuario_id = u.id 
               WHERE a.submissao_id = $id";
    $result = $conn->query($sql_av);

    while($av = $result->fetch_assoc()) {
        $status = $av['aprovado'] ? "APROVADO" : "REPROVADO";
        echo "<li><strong>$status</strong> por ".$av['usuario'].": <br> <em>".$av['comentario']."</em></li><br>";
    }
    ?>
    </ul>
    <a href="minhas_submissoes.php">Voltar</a>
</body>
</html>