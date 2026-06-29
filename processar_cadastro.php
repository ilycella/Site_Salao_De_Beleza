<?php
session_start();

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $conexao = new mysqli("localhost", "root", "", "lotus_salao");

    if ($conexao->connect_error) { die("Erro de conexão."); }

    $nome = htmlspecialchars($_POST['nome']);
    $email = htmlspecialchars($_POST['email']);
    
    
    $senha_criptografada = password_hash($_POST['senha'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("sss", $nome, $email, $senha_criptografada);

    if ($stmt->execute()) {
        
        echo "<script>alert('Cadastro realizado com sucesso! Agora você pode fazer Login.'); window.location.href='home.php';</script>";
    } else {
        echo "<script>alert('Erro: Esse e-mail já está cadastrado!'); window.location.href='home.php';</script>";
    }

    $stmt->close();
    $conexao->close();
}
?>