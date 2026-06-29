<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $servidor = "localhost";
    $usuario = "root";
    $senha = "";
    
    $banco = "lotus_salao"; 
    $tabela = "agendamentos"; 

    $conexao = new mysqli($servidor, $usuario, $senha, $banco);

    if ($conexao->connect_error) {
        die("Falha na conexão com o banco de dados: " . $conexao->connect_error);
    }

    $nome = htmlspecialchars($_POST['nome']);
    $telefone = htmlspecialchars($_POST['telefone']);
    $data = htmlspecialchars($_POST['data']);
    $servico = htmlspecialchars($_POST['servico']);

    $sql = "INSERT INTO $tabela (Nome, Telefone, Data, Servico) VALUES (?, ?, ?, ?)";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("ssss", $nome, $telefone, $data, $servico);

    if ($stmt->execute()) {
        
        echo "
        <!DOCTYPE html>
        <html lang='pt-br'>
        <head>
            <meta charset='UTF-8'>
            <title>Agendamento Realizado</title>
            <style>
                body{
                    font-family:Arial;
                    text-align:center;
                    margin-top:100px;
                    background:#faf7f5;
                }
                .box{
                    background:white;
                    max-width:500px;
                    margin:auto;
                    padding:40px;
                    border-radius:15px;
                    box-shadow:0 0 15px rgba(0,0,0,.1);
                }
                a{
                    display:inline-block;
                    margin-top:20px;
                    background:#c69c8a;
                    color:white;
                    padding:12px 20px;
                    text-decoration:none;
                    border-radius:8px;
                }
            </style>
        </head>
        <body>
            <div class='box'>
                <h1>Agendamento realizado!</h1>
                <p><strong>Nome:</strong> $nome</p>
                <p><strong>Telefone:</strong> $telefone</p>
                <p><strong>Data:</strong> $data</p>
                <p><strong>Serviço:</strong> $servico</p>
                <a href='home.php'>
                    Voltar ao site
                </a>
            </div>
        </body>
        </html>";

    } else {

        echo "Erro ao salvar o agendamento: " . $stmt->error;
    }

    $stmt->close();
    $conexao->close();
}
?>