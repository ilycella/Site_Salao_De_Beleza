<?php
session_start();

if (!isset($_SESSION['admin_logado'])) {
    header("Location: admin_login.php");
    exit;
}

$conexao = new mysqli("localhost", "root", "", "lotus_salao");
if ($conexao->connect_error) { die("Erro de conexão."); }

$sql = "SELECT * FROM agendamentos ORDER BY Data ASC";
$resultado = $conexao->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel Administrativo - Lotus</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #faf7f5; margin: 0; padding: 40px; color: #333; }
        .container { max-width: 1000px; margin: auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .header-painel { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn-sair { background: #333; color: white; padding: 8px 15px; text-decoration: none; border-radius: 5px; font-size: 14px; }
        
     
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #eee; }
        th { background-color: #fcf9f8; color: #c69c8a; font-weight: 600; }
        tr:hover { background-color: #faf7f5; }
        
        .btn-editar { background: #c69c8a; color: white; border: none; padding: 6px 12px; border-radius: 5px; cursor: pointer; transition: 0.3s; }
        .btn-editar:hover { background: #b78b77; }

       
        .modal { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1000; justify-content: center; align-items: center; }
        .modal-content { background: white; width: 400px; padding: 30px; border-radius: 15px; position: relative; }
        .modal-content input, .modal-content select { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        .modal-content button { width: 100%; padding: 12px; background: #c69c8a; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .close { position: absolute; right: 20px; top: 15px; cursor: pointer; font-size: 24px; color: #888; }

        .btn-excluir { background: #e74c3c; color: white; border: none; padding: 6px 12px; border-radius: 5px; cursor: pointer; transition: 0.3s; text-decoration: none; display: inline-block; margin-left: 5px; }
        .btn-excluir:hover { background: #c0392b; }
    </style>
</head>
<body>

<div class="container">
    <div class="header-painel">
        <h2>Agendamentos do Salão</h2>
        <a href="admin_logout.php" class="btn-sair">Sair do Painel</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Telefone</th>
                <th>Data</th>
                <th>Serviço</th>
                <th>Ação</th>
            </tr>
        </thead>
        <tbody>
            <?php while($linha = $resultado->fetch_assoc()): ?>
            <tr>
                <td><?= $linha['ID'] ?></td>
                <td><?= $linha['Nome'] ?></td>
                <td><?= $linha['Telefone'] ?></td>
                <td><?= date('d/m/Y', strtotime($linha['Data'])) ?></td>
                <td><?= $linha['Servico'] ?></td>
                <td>
                    <button class="btn-editar" onclick="abrirEdicao(
                        '<?= $linha['ID'] ?>', 
                        '<?= $linha['Nome'] ?>', 
                        '<?= $linha['Telefone'] ?>', 
                        '<?= $linha['Data'] ?>', 
                        '<?= $linha['Servico'] ?>'
                    )">Editar</button>

                    <a href="admin_excluir.php?id=<?= $linha['ID'] ?>" class="btn-excluir" onclick="return confirm('Tem certeza que deseja excluir este agendamento? Esta ação não pode ser desfeita.')">Excluir</a>
                    </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<div class="modal" id="modal-editar">
    <div class="modal-content">
        <span class="close" onclick="fecharEdicao()">&times;</span>
        <h3>Editar Agendamento</h3>
        <form action="admin_editar.php" method="POST">
            <input type="hidden" name="id" id="edit_id">
            
            <label>Nome:</label>
            <input type="text" name="nome" id="edit_nome" required>
            
            <label>Telefone:</label>
            <input type="text" name="telefone" id="edit_telefone" required>
            
            <label>Data:</label>
            <input type="date" name="data" id="edit_data" required>
            
            <label>Serviço Atual (Digite o novo se desejar):</label>
            <input type="text" name="servico" id="edit_servico" required>
            
            <button type="submit">Salvar Alterações</button>
        </form>
    </div>
</div>

<script>

function abrirEdicao(id, nome, telefone, data, servico) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_nome').value = nome;
    document.getElementById('edit_telefone').value = telefone;
    document.getElementById('edit_data').value = data;
    document.getElementById('edit_servico').value = servico;
    
    document.getElementById('modal-editar').style.display = 'flex';
}

function fecharEdicao() {
    document.getElementById('modal-editar').style.display = 'none';
}
</script>

</body>
</html>
<?php $conexao->close(); ?>