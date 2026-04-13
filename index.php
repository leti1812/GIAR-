<?php
session_start();
if(!isset($_SESSION["usuario"])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Painel | Guia de Redação</title>

<style>
:root {
    --primary: #f3a673;
    --primary-dark: #e68d52;
    --text-main: #4a3728;
    --text-light: #8e7d70;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Segoe UI', Roboto, sans-serif;

    /* 🔥 FUNDO COM IMAGEM */
    background:
        linear-gradient(rgba(255, 255, 255, 0.43), rgba(255, 255, 255, 0.28)),
        url('fundo index.png');

    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;

    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:20px;
}

.wrapper{
    width:100%;
    max-width:500px;
    animation:fadeIn 0.8s ease-out;
}

/* TÍTULO */
.header-externo{
    margin-bottom:30px;
    text-align:center;
}

.header-externo h2{
    color:var(--text-main);
    font-size:32px;
    font-weight:800;
}

.header-externo p{
    color:var(--text-light);
    font-size:14px;
    margin-top:5px;
}

/* CARD */
.main-card{
    background: rgba(255,255,255,0.85);
    backdrop-filter: blur(12px);
    padding:30px;
    border-radius:24px;
    box-shadow:0 20px 40px rgba(0,0,0,0.08);
}

/* MENU */
.menu-grid{
    display:flex;
    flex-direction:column;
    gap:15px;
}

/* BOTÕES */
.item-menu{
    display:flex;
    align-items:center;
    padding:18px;
    background:#ffffff;
    border-radius:16px;
    text-decoration:none;
    transition:0.3s;
}

.item-menu:hover{
    transform:scale(1.03);
    box-shadow:0 10px 20px rgba(243,166,115,0.2);
}

/* ÍCONES */
.icon-box{
    width:50px;
    height:50px;
    background:#fff5ed;
    border-radius:12px;
    display:flex;
    align-items:center;
    justify-content:center;
    margin-right:15px;
    font-size:22px;
}

.item-menu:hover .icon-box{
    background:var(--primary);
    color:white;
}

/* TEXTOS */
.textos h3{
    color:var(--text-main);
    font-size:16px;
}

.textos p{
    color:var(--text-light);
    font-size:13px;
}

/* BOTÃO SAIR */
.btn-sair{
    margin-top:25px;
    display:block;
    text-align:center;
    font-size:14px;
    font-weight:600;
    text-decoration:none;
    padding:10px;
    border-radius:10px;
    background:#f3a673; 
    color:white;
    transition:0.3s;
}

.btn-sair:hover{
    background:#fabf8e;
}

/* ANIMAÇÃO */
@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}
</style>
</head>

<body>

<div class="wrapper">
    
    <div class="header-externo">
        <h2>Guia Inteligente</h2>
        <p>Olá, <strong><?php echo htmlspecialchars($_SESSION["usuario"]); ?></strong>! O que vamos fazer hoje?</p>
    </div>

    <main class="main-card">

        <div class="menu-grid">

            <a href="novo.php" class="item-menu">
                <div class="icon-box">✍️</div>
                <div class="textos">
                    <h3>Nova Redação</h3>
                    <p>Começar um texto do zero</p>
                </div>
            </a>

            <a href="listar.php" class="item-menu">
                <div class="icon-box">📚</div>
                <div class="textos">
                    <h3>Minhas Redações</h3>
                    <p>Ver histórico e correções</p>
                </div>
            </a>

            <a href="dicas.php" class="item-menu">
                <div class="icon-box">💡</div>
                <div class="textos">
                    <h3>Dicas</h3>
                    <p>Ideias para sua redação</p>
                </div>
            </a>

        </div>

        <a href="logout.php" class="btn-sair">Encerrar Sessão</a>

    </main>

</div>

</body>
</html>