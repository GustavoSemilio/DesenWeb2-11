<?php
session_start();
include 'conexao.php';
$id_atividade = $_GET['id'];
$ativ = $conn->query("SELECT * FROM atividades WHERE id=$id_atividade")->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<body>
    <h2>Discussão: <?php echo $ativ['titulo']; ?></h2>
    <p><strong>Descrição:</strong> <?php echo $ativ['comentario']; ?></p>
    <hr>
    <h3>Respostas:</h3>
    <?php
    $sql_part = "SELECT p.*, u.usuario FROM participacoes p 
                 JOIN usuarios u ON p.usuario_id = u.id 
                 WHERE p.atividade_id = $id_atividade";
    $resp = $conn->query($sql_part);
    while($r = $resp->fetch_assoc()) {
        echo "<p><strong>".$r['usuario'].":</strong> ".$r['comentario']."</p>";
    }
    ?>
    <hr>
    <h3>Sua Participação:</h3>
    <form action="salva_participacao.php" method="POST">
        <input type="hidden" name="atividade_id" value="<?php echo $id_atividade; ?>">
        <textarea name="comentario" required></textarea><br>
        <button type="submit">Responder</button>
    </form>
    <br><a href="atividades.php">Voltar</a>
</body>
</html>