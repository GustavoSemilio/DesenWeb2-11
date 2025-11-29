<?php
session_start();
include 'conexao.php';

if(!isset($_SESSION['id'])) die("Acesso negado");

$titulo = $_POST['titulo'];
$obs = $_POST['observacoes'];
$usuario_id = $_SESSION['id'];

// Upload do arquivo
$target_dir = "uploads/";
$nome_arquivo = basename($_FILES["arquivo"]["name"]);
$target_file = $target_dir . time() . "_" . $nome_arquivo;
$tipo_arquivo = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

if($tipo_arquivo != "pdf" && $tipo_arquivo != "txt") {
    die("Apenas PDF e TXT são permitidos. <a href='envia_submissao.php'>Voltar</a>");
}

if (move_uploaded_file($_FILES["arquivo"]["tmp_name"], $target_file)) {
    $sql = "INSERT INTO submissoes (usuario_id, titulo, observacoes, arquivo) 
            VALUES ('$usuario_id', '$titulo', '$obs', '$target_file')";
    
    if ($conn->query($sql) === TRUE) {
        echo "Submissão enviada! <a href='minhas_submissoes.php'>Ver minhas submissões</a>";
    } else {
        echo "Erro no banco: " . $conn->error;
    }
} else {
    echo "Erro ao fazer upload.";
}
$conn->close();
?>