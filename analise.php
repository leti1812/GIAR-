<?php
session_start();

if(!isset($_SESSION["usuario"])){
    header("Location: login.php");
    exit();
}

include "config.php";

$tema = mysqli_real_escape_string($conn, $_POST["tema"]);
$redacao = mysqli_real_escape_string($conn, $_POST["texto"]); // Ajustado para 'texto' conforme seu form anterior

/* ANALISE ESTRUTURAL */
$palavras = str_word_count($redacao);
$frases = substr_count($redacao, '.') + substr_count($redacao, '!') + substr_count($redacao, '?');
$paragrafos = substr_count($redacao, "\n") + 1;
$mediaFrase = ($frases > 0) ? ($palavras / $frases) : 0;

/* ANALISE DE PALAVRAS */
$texto_limpo = strtolower($redacao);
$listaPalavras = str_word_count($texto_limpo, 1);
$frequencia = array_count_values($listaPalavras);
arsort($frequencia);

/* CONECTIVOS */
$conectivos = array("portanto", "porém", "além disso", "assim", "entretanto", "logo", "dessa forma", "ou seja", "por isso");
$totalConectivos = 0;
foreach($conectivos as $c){
    $totalConectivos += substr_count($texto_limpo, $c);
}

/* SALVAR NO BANCO (Ajuste os nomes das colunas conforme seu banco) */
$id_usuario = $_SESSION["id_usuario"] ?? 0; // Se você salvou o ID na session
$data = date("Y-m-d H:i:s");
$sql = "INSERT INTO redacoes (id_usuario, texto, data, palavras, frases, paragrafos) 
        VALUES ('$id_usuario', '$redacao', '$data', '$palavras', '$frases', '$paragrafos')";
mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Análise da Redação | Guia Inteligente</title>
    <style>
        :root {
            --primary: #f3a673;
            --primary-dark: #e68d52;
            --bg-grad: #fdfaf7;
            --text-main: #4a3728;
            --text-light: #8e7d70;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Segoe UI', Roboto, sans-serif;
            background-color: var(--bg-grad);
            background-image: 
                radial-gradient(at 0% 0%, rgba(243, 166, 115, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(230, 141, 82, 0.1) 0px, transparent 50%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .wrapper {
            width: 100%;
            max-width: 800px;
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
        }

        .main-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 20px 40px rgba(74, 55, 40, 0.05);
        }

        /* GRID DE MÉTRICAS */
        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }

        .metric-item {
            background: white;
            padding: 20px;
            border-radius: 18px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0,0,0,0.02);
        }

        .metric-value {
            display: block;
            font-size: 24px;
            font-weight: 800;
            color: var(--primary-dark);
        }

        .metric-label {
            font-size: 12px;
            color: var(--text-light);
            text-transform: uppercase;
            font-weight: 700;
        }

        h3 {
            color: var(--text-main);
            margin-bottom: 15px;
            font-size: 18px;
        }

        /* PALAVRAS REPETIDAS */
        .word-cloud {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 30px;
        }

        .word-badge {
            background: #fff;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 14px;
            color: var(--text-main);
            border: 1px solid #eee;
        }

        .word-badge b { color: var(--primary-dark); }

        .btn-voltar {
            display: block;
            width: 100%;
            padding: 18px;
            background: var(--primary);
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 15px;
            font-weight: 700;
            transition: 0.3s;
        }

        .btn-voltar:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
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
        <h2>Análise Concluída</h2>
        <p style="color:var(--text-light)">Confira o desempenho do seu texto</p>
    </div>

    <main class="main-card">
        <div style="margin-bottom: 25px; border-bottom: 1px solid #eee; padding-bottom: 15px;">
            <p style="font-size: 14px; color: var(--text-light);">Tema selecionado:</p>
            <h3 style="margin-bottom: 0; color: var(--primary-dark);"><?php echo $tema; ?></h3>
        </div>

        <div class="metrics-grid">
            <div class="metric-item">
                <span class="metric-value"><?php echo $palavras; ?></span>
                <span class="metric-label">Palavras</span>
            </div>
            <div class="metric-item">
                <span class="metric-value"><?php echo $frases; ?></span>
                <span class="metric-label">Frases</span>
            </div>
            <div class="metric-item">
                <span class="metric-value"><?php echo $paragrafos; ?></span>
                <span class="metric-label">Parágrafos</span>
            </div>
            <div class="metric-item">
                <span class="metric-value"><?php echo $totalConectivos; ?></span>
                <span class="metric-label">Conectivos</span>
            </div>
        </div>

        <h3>Palavras mais frequentes:</h3>
        <div class="word-cloud">
            <?php 
            $count = 0;
            foreach($frequencia as $palavra => $qtd){
                if(strlen($palavra) > 3){ // Filtra palavras muito pequenas (e, o, a...)
                    echo "<span class='word-badge'>$palavra: <b>$qtd</b></span>";
                    $count++;
                }
                if($count == 10) break;
            }
            ?>
        </div>

        <a href="index.php" class="btn-voltar">Finalizar e Voltar</a>
    </main>
</div>

</body>
</html>