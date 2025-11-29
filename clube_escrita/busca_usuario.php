<?php
session_start();
include 'conexao.php';

$login = $_POST['login'];
$senha = $_POST['senha'];

// Busca por email ou usuário
$sql = "SELECT * FROM usuarios WHERE email = '$login' OR usuario = '$login'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    if (password_verify($senha, $row['senha'])) {
        $_SESSION['id'] = $row['id'];
        $_SESSION['usuario'] = $row['usuario'];
        $_SESSION['nome'] = $row['nome_completo'];
        header("Location: minhas_submissoes.php");
    } else {
        echo "Senha incorreta. <a href='entrada.php'>Voltar</a>";
    }
} else {
    echo "Usuário não encontrado. <a href='entrada.php'>Voltar</a>";
}
$conn->close();
?>