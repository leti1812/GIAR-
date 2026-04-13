<?php
session_start();

if(!isset($_SESSION["usuario"])){
    header("Location: login.php");
    exit();
}

include "config.php";
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova Redação | Guia Inteligente</title>
    
    <style>
        :root {
            --primary: #f3a673;
            --primary-dark: #e68d52;
            --bg-grad: #fdfaf7;
            --text-main: #4a3728;
            --text-light: #8e7d70;
            --input-bg: #ffffff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
    font-family: 'Inter', 'Segoe UI', sans-serif;

    /* SOMENTE A IMAGEM */
    background: url('fundo principal.png');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;

    color: var(--text-main);
    line-height: 1.6;
    padding: 20px;

    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}
        .wrapper {
            width: 100%;
            max-width: 700px; /* Um pouco mais largo para a área de texto */
            animation: fadeIn 0.8s ease-out;
        }

        .header-externo {
            margin-bottom: 30px;
            text-align: center;
        }

        .header-externo h2 {
            color: var(--text-main);
            font-size: 32px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .header-externo p {
            color: var(--text-light);
            font-size: 14px;
            margin-top: 5px;
        }

        /* CARD PRINCIPAL */
        .main-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 20px 40px rgba(74, 55, 40, 0.05);
        }

        label {
            display: block;
            color: var(--text-main);
            font-weight: 700;
            margin-bottom: 8px;
            font-size: 15px;
        }

        /* INPUTS E TEXTAREA */
        .campo-tema, .campo-redacao {
            width: 100%;
            padding: 15px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            background: var(--input-bg);
            font-family: inherit;
            font-size: 15px;
            color: var(--text-main);
            transition: all 0.3s;
            outline: none;
        }

        .campo-tema:focus, .campo-redacao:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(243, 166, 115, 0.1);
        }

        .campo-redacao {
            min-height: 300px;
            resize: vertical;
            line-height: 1.6;
        }

        /* BOTÃO PRINCIPAL */
        .botao-salvar {
            width: 100%;
            padding: 18px;
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 15px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            margin-top: 10px;
        }

        .botao-salvar:hover {
            background-color: var(--primary-dark);
            transform: scale(1.02);
            box-shadow: 0 10px 20px rgba(243, 166, 115, 0.2);
        }

        /* LINKS */
        .link-voltar {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: var(--text-light);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: 0.3s;
        }

        .link-voltar:hover {
            color: var(--primary-dark);
        }

        .tema-link {
            color: var(--primary-dark);
            text-decoration: none;
        }

        .tema-link:hover {
            text-decoration: underline;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<div class="wrapper">
    
    <div class="header-externo">
        <h2>Nova Redação</h2>
        <p>Usuário: <strong><?php echo htmlspecialchars($_SESSION["usuario"]); ?></strong></p>
    </div>

    <main class="main-card">
        <form action="salvar.php" method="post">
            
            <div style="margin-bottom: 25px;">
                <label for="tema">
                    <a href="temas.php" class="tema-link">Tema sugerido</a> ou digite o seu:
                </label>
                <input class="campo-tema" list="temas" name="tema" id="tema" placeholder="Ex: Impactos da Tecnologia..." required>
                
                <datalist id="temas">
                    <?php
                    $lista = mysqli_query($conn,"SELECT * FROM temas ORDER BY titulo");
                    while($t = mysqli_fetch_array($lista)){
                        echo "<option value='".$t["titulo"]."'>";
                    }
                    ?>
                </datalist>
            </div>

            <div style="margin-bottom: 25px;">
                <label for="texto">Sua Redação:</label>
                <textarea class="campo-redacao" name="texto" id="texto" placeholder="Comece seu texto aqui..." required></textarea>
            </div>

            <button type="submit" class="botao-salvar">Salvar e Analisar</button>
        </form>

        <a class="link-voltar" href="index.php">← Voltar ao Início</a>
    </main>

</div>

</body>
</html>