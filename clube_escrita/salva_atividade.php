<?php
session_start();
include 'conexao.php';

$titulo = $_POST['titulo'];
$comentario = $_POST['comentario'];
$usuario_id = $_SESSION['id'];

$sql = "INSERT INTO atividades (usuario_id, titulo, comentario) VALUES ('$usuario_id', '$titulo', '$comentario')";

if ($conn->query($sql) === TRUE) {
    header("Location: atividades.php");
} else {
    echo "Erro: " . $conn->error;
}
?>