<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lotus Salão de Beleza</title>

    <link rel="stylesheet" href="style.css">

    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body>

<header>
    <div class="logo">
        <a href="index.php">
            <img src="img/logosalao.png" alt="Logo Lotus Salão de Beleza">
        </a>
    </div>
    
    <nav>
        <a href="#inicio">Início</a>
        <a href="#sobre">Sobre</a>
        <a href="#servicos">Serviços</a>
        <a href="#promocoes">Promoções</a>
        <a href="#contato">Contato</a>
    </nav>

    <div class="header-botoes">
        <?php if(isset($_SESSION['usuario_id'])): ?>
            <button class="btn-topo" onclick="abrirModal()">
                Agendar
            </button>
            <a href="logout.php" class="btn-sair">Sair</a>
            
        <?php else: ?>
            <button class="btn-login" onclick="abrirModalLogin()">Login</button>
            <button class="btn-cadastro" onclick="abrirModalCadastro()">Cadastre-se</button>
        <?php endif; ?>
    </div>
</header>

<section class="hero" id="inicio">

    <div class="hero-text">
        <p class="subtitulo">REALCE SUA MELHOR VERSÃO</p>

        <h2>
            Beleza que<br>
            inspira <span>confiança.</span>
        </h2>

        <p>
            No Lotus, cuidamos de você com profissionalismo,
            carinho e as melhores técnicas para realçar sua
            beleza natural.
        </p>

        <div class="hero-buttons">
            <?php if(isset($_SESSION['usuario_id'])): ?>
        <button onclick="abrirModal()">
            Agendar Horário
        </button>
    <?php else: ?>
        <button onclick="abrirModalLogin()">
            Agendar Horário
        </button>
    <?php endif; ?>

    <a href="#servicos">
        Nossos Serviços
    </a>
        </div>
    </div>

    <div class="hero-image">
        <img src="img/cabelo4.jpg" alt="">
    </div>

</section>

<section class="servicos" id="servicos">

    <h2>Nossos Serviços</h2>

    <div class="cards">

        <div class="card">
            ✂️
            <h3>Cabelos</h3>
            <p>Cortes, coloração e hidratação.</p>
        </div>

        <div class="card">
            💅
            <h3>Unhas</h3>
            <p>Manicure, pedicure e esmaltação.</p>
        </div>

        <div class="card">
            ✨
            <h3>Estética Facial</h3>
            <p>Limpeza de pele e hidratação.</p>
        </div>

        <div class="card">
            👁
            <h3>Sobrancelhas</h3>
            <p>Design e henna.</p>
        </div>

        <div class="card">
            💄
            <h3>Maquiagem</h3>
            <p>Social, festas e noivas.</p>
        </div>

    </div>

</section>

<section class="sobre" id="sobre">

    <div class="sobre-texto">
        <h2>Sobre o Lotus</h2>

        <p>
            Somos apaixonadas por realçar a beleza
            e promover bem-estar. Cada detalhe foi
            pensado para que você se sinta especial do início ao fim.
        </p>
    </div>

    <img src="https://images.unsplash.com/photo-1560066984-138dadb4c035" alt="Salão">

</section>

<section class="promo" id="promocoes">

    <div class="promo-texto">
        <h4>PROMOÇÃO DA SEMANA</h4>

        <h2>
            Brilhe ainda mais
            por um preço especial!
        </h2>

        <p>
            Escova + Hidratação
        </p>

        <h3>R$ 89,90</h3>

        <button onclick="abrirModal()">
            Aproveitar
        </button>
    </div>

</section>

<footer id="contato">

    <div>
        <h3>Lotus</h3>
        <p>Salão de Beleza</p>
    </div>

    <div>
        <h4>Horário</h4>
        <p>Seg - Sex: 09h às 19h</p>
        <p>Sábado: 09h às 17h</p>
    </div>

    <div>
        <h4>Contato</h4>
        <p>(21) 99999-9999</p>
        <p>contato@lotus.com.br</p>
    </div>

</footer>

<div class="modal" id="modal">

    <div class="modal-content">

        <span class="close" onclick="fecharModal()">
            &times;
        </span>

        <h2>Agendar Horário</h2>

        <form action="processar_agendamento.php" method="POST">

            <input
                type="text"
                name="nome"
                placeholder="Nome"
                required
            >

            <input
                type="tel"
                name="telefone"
                placeholder="Telefone"
                required
            >

            <input
                type="date"
                name="data"
                required
            >

            <select id="categoria" name="categoria" required onchange="atualizarServicos()">
                <option value="">Selecione uma categoria</option>
                <option value="cabelos">Cabelos</option>
                <option value="unhas">Unhas</option>
                <option value="estetica_facial">Estética Facial</option>
                <option value="sobrancelhas">Sobrancelhas</option>
                <option value="maquiagem">Maquiagem</option>
            </select>

            <select id="servico" name="servico" required disabled>
                <option value="">Selecione primeiro a categoria</option>
            </select>

            <button type="submit">
                Agendar
            </button>

        </form>

    </div>

</div>

<div class="modal" id="modal-login">
    <div class="modal-content">
        <span class="close" onclick="fecharModalLogin()">&times;</span>
        <h2>Login</h2>
        <form action="processar_login.php" method="POST">
            <input type="email" name="email" placeholder="E-mail" required>
            <input type="password" name="senha" placeholder="Senha" required>
            <button type="submit">Entrar</button>
        </form>
    </div>
</div>

<div class="modal" id="modal-cadastro">
    <div class="modal-content">
        <span class="close" onclick="fecharModalCadastro()">&times;</span>
        <h2>Cadastre-se</h2>
        <form action="processar_cadastro.php" method="POST">
            <input type="text" name="nome" placeholder="Seu Nome Completo" required>
            <input type="email" name="email" placeholder="E-mail" required>
            <input type="password" name="senha" placeholder="Crie uma Senha" required>
            <button type="submit">Cadastrar</button>
        </form>
    </div>
</div>

<script src="script.js"></script>

</body>
</html>