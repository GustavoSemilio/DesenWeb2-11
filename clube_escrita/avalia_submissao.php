<?php
session_start();
include 'conexao.php';
$id_submissao = $_GET['id'];
$sql = "SELECT * FROM submissoes WHERE id = $id_submissao";
$row = $conn->query($sql)->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<body>
    <h2>Avaliar: <?php echo $row['titulo']; ?></h2>
    <p>Arquivo: <a href="<?php echo $row['arquivo']; ?>" target="_blank">Baixar/Ler</a></p>
    <p>Obs: <?php echo $row['observacoes']; ?></p>
    
    <form action="salva_avaliacao.php" method="POST">
        <input type="hidden" name="submissao_id" value="<?php echo $id_submissao; ?>">
        Aprovado? 
        <select name="aprovado">
            <option value="1">Sim</option>
            <option value="0">Não</option>
        </select><br><br>
        Comentário:<br>
        <textarea name="comentario" rows="4" cols="50"></textarea><br>
        <button type="submit">Salvar Avaliação</button>
    </form>
</body>
</html>