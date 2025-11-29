<?php
session_start();
include 'conexao.php';

$atividade_id = $_POST['atividade_id'];
$usuario_id = $_SESSION['id'];
$comentario = $_POST['comentario'];

$sql = "INSERT INTO participacoes (atividade_id, usuario_id, comentario) 
        VALUES ('$atividade_id', '$usuario_id', '$comentario')";

if ($conn->query($sql) === TRUE) {
    header("Location: participa_atividade.php?id=$atividade_id");
} else {
    echo "Erro: " . $conn->error;
}
?>