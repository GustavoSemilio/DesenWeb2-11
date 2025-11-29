<?php
session_start();
include 'conexao.php';

$submissao_id = $_POST['submissao_id'];
$usuario_id = $_SESSION['id'];
$aprovado = $_POST['aprovado'];
$comentario = $_POST['comentario'];

$sql = "INSERT INTO avaliacoes (submissao_id, usuario_id, aprovado, comentario) 
        VALUES ('$submissao_id', '$usuario_id', '$aprovado', '$comentario')";

if ($conn->query($sql) === TRUE) {
    header("Location: submissoes.php");
} else {
    echo "Erro: " . $conn->error;
}
?>