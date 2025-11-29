<?php
include 'conexao.php';

$nome = $_POST['nome_completo'];
$usuario = $_POST['usuario'];
$email = $_POST['email'];
$nasc = $_POST['data_nascimento'];
$cpf = $_POST['cpf'];
$senha = password_hash($_POST['senha'], PASSWORD_DEFAULT); // Segurança básica

$sql = "INSERT INTO usuarios (nome_completo, usuario, email, data_nascimento, cpf, senha) 
        VALUES ('$nome', '$usuario', '$email', '$nasc', '$cpf', '$senha')";

if ($conn->query($sql) === TRUE) {
    echo "Usuário cadastrado com sucesso! <a href='entrada.php'>Fazer Login</a>";
} else {
    echo "Erro: " . $conn->error;
}
$conn->close();
?>