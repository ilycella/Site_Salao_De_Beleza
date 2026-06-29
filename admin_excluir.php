<?php
session_start();

if (!isset($_SESSION['admin_logado'])) {
    header("Location: admin_login.php");
    exit;
}

if (isset($_GET['id'])) {
    $conexao = new mysqli("localhost", "root", "", "lotus_salao");
    
    if ($conexao->connect_error) { die("Erro de conexão."); }

    $id = $_GET['id'];


    $sql = "DELETE FROM agendamentos WHERE ID = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("i", $id); 

    if ($stmt->execute()) {
        echo "<script>alert('Agendamento excluído com sucesso!'); window.location.href='admin_painel.php';</script>";
    } else {
        echo "<script>alert('Erro ao excluir o agendamento.'); window.location.href='admin_painel.php';</script>";
    }

    $stmt->close();
    $conexao->close();
} else {
    header("Location: admin_painel.php");
}
?>