<?php
session_start();

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $conexao = new mysqli("localhost", "root", "", "lotus_salao");

    $email = htmlspecialchars($_POST['email']);
    $senha_digitada = $_POST['senha'];

    $sql = "SELECT id, senha FROM usuarios WHERE email = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

  
    if($linha = $resultado->fetch_assoc()){
      
        if(password_verify($senha_digitada, $linha['senha'])){
           
            $_SESSION['usuario_id'] = $linha['id'];
            header("Location: home.php"); 
            exit;
        } else {
            echo "<script>alert('Senha incorreta!'); window.location.href='home.php';</script>";
        }
    } else {
        echo "<script>alert('E-mail não encontrado!'); window.location.href='home.php';</script>";
    }

    $stmt->close();
    $conexao->close();
}
?>