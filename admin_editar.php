<?php
session_start();
if (!isset($_SESSION['admin_logado'])) { exit; }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conexao = new mysqli("localhost", "root", "", "lotus_salao");

    $id = $_POST['id'];
    $nome = htmlspecialchars($_POST['nome']);
    $telefone = htmlspecialchars($_POST['telefone']);
    $data = $_POST['data'];
    $servico = htmlspecialchars($_POST['servico']);

    $sql = "UPDATE agendamentos SET Nome = ?, Telefone = ?, Data = ?, Servico = ? WHERE ID = ?";
    $stmt = $conexao->prepare($sql);
    
    $stmt->bind_param("ssssi", $nome, $telefone, $data, $servico, $id);

    if ($stmt->execute()) {
        echo "<script>alert('Agendamento atualizado!'); window.location.href='admin_painel.php';</script>";
    } else {
        echo "<script>alert('Erro ao atualizar.'); window.location.href='admin_painel.php';</script>";
    }

    $stmt->close();
    $conexao->close();
}
?>