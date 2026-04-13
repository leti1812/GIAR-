<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Redação | Guia Inteligente</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #f3a673;
            --primary-dark: #e68d52;
            --secondary: #6d5d50;
            --bg-grad: #fdfaf7;
            --text-main: #4a3728;
            --text-light: #8e7d70;
            --white: rgba(255, 255, 255, 0.95);
            --accent: #e68d52;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background-image: url('fundo principal.png');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            color: var(--text-main);
            line-height: 1.6;
            padding: 20px;
        }

        .wrapper { width: 100%; max-width: 900px; margin: 0 auto; animation: fadeIn 0.8s ease-out; }

        header { text-align: center; margin-bottom: 40px; padding: 20px; }
        header h1 { font-size: clamp(2rem, 5vw, 3rem); font-weight: 900; color: var(--text-main); }

        /* CARDS */
        .card {
            background: var(--white);
            padding: 30px;
            margin-bottom: 25px;
            border-radius: 20px;
            border: 1px solid rgba(243, 166, 115, 0.2);
            box-shadow: 0 10px 30px rgba(74, 55, 40, 0.05);
        }

        h2 { color: var(--primary-dark); font-size: 24px; margin-bottom: 20px; display: flex; align-items: center; gap: 15px; }

        /* GRID DE TEMAS */
        .temas-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .tema-item {
            background: #fff;
            padding: 15px;
            border-radius: 12px;
            border-left: 5px solid var(--primary);
            box-shadow: 0 4px 6px rgba(0,0,0,0.02);
            cursor: pointer;
            transition: 0.3s;
        }

        .tema-item:hover { transform: translateY(-3px); background: #fff5ee; border-left-width: 10px; }
        .tema-year { font-weight: 900; color: var(--primary-dark); font-size: 0.9rem; }
        .tema-title { font-weight: 600; display: block; margin: 5px 0; }

        /* MODAL */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: white;
            width: 90%;
            max-width: 600px;
            padding: 30px;
            border-radius: 20px;
            position: relative;
            box-shadow: 0 20px 50px rgba(0,0,0,0.2);
            animation: popIn 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .btn-fechar-modal {
            position: absolute;
            top: 15px; right: 20px;
            font-size: 1.8rem;
            cursor: pointer;
            color: var(--text-light);
        }

        .exemplo-box {
            background: #fdf2e9;
            padding: 15px;
            border-left: 5px solid var(--primary);
            font-style: italic;
            margin: 15px 0;
            border-radius: 4px;
        }

        /* GERADOR DE INSIGHTS */
        #insight-box {
            background: var(--accent);
            color: white;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 30px;
        }

        .btn-action {
            background: white; color: var(--accent);
            border: none; padding: 12px 25px;
            border-radius: 50px; font-weight: 700; cursor: pointer;
            margin-top: 15px; transition: 0.3s;
        }
        .btn-action:hover { transform: scale(1.05); background: #fff5ee; }

        /* CHECKLIST */
        .checklist-item { display: flex; align-items: center; gap: 12px; margin-bottom: 15px; }
        input[type="checkbox"] { width: 20px; height: 20px; accent-color: var(--accent); cursor: pointer; }

        /* SEÇÃO DE DICAS (MANDAMENTOS) */
        .dicas-container { display: flex; flex-direction: column; gap: 12px; }
        .dica-item {
            display: flex; align-items: flex-start; gap: 15px;
            padding: 15px; background: #fff; border-radius: 12px;
            border: 1px solid #eee; transition: 0.3s;
        }
        .dica-item:hover { border-color: var(--primary); box-shadow: 0 5px 15px rgba(243, 166, 115, 0.1); }
        .dica-number {
            background: var(--primary); color: white; font-weight: 900;
            padding: 4px 10px; border-radius: 8px; font-size: 0.8rem;
        }

        .highlight { color: var(--primary-dark); font-weight: 700; }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes popIn { from { transform: scale(0.8); opacity: 0; } to { transform: scale(1); opacity: 1; } }
    </style>
</head>
<body>

<div class="modal-overlay" id="modalOverlay">
    <div class="modal-content">
        <span class="btn-fechar-modal" onclick="fecharModal()">&times;</span>
        <h2 id="modalTitulo" style="color: var(--primary-dark); margin-bottom: 15px;"></h2>
        <div id="modalCorpo"></div>
    </div>
</div>

<div class="wrapper">
    <header>
        <h1><i class="fas fa-pen-nib" style="color: var(--primary);"></i> Guia de Redação</h1>
        <p>Tudo o que você precisa para sair do zero e chegar aos 1000.</p>
    </header>

    <section id="insight-box">
        <h3> <i class="fas fa-lightbulb"></i> Bloqueio Criativo?</h3>
        <p id="frase-inicio" style="margin-top: 10px;">Clique no botão para gerar uma estrutura inicial para o seu texto!</p>
        <button class="btn-action" onclick="gerarInsight()">Gerar Ponto de Partida</button>
    </section>

    <section class="card">
        <h2><i class="fas fa-history"></i> Temas dos Últimos 5 Anos (ENEM)</h2>
        <p>Clique em um ano para abrir a aba flutuante de análise:</p>
        <div class="temas-grid">
            <div class="tema-item" onclick="abrirModal(2024)">
                <span class="tema-year">2024</span>
                <span class="tema-title">Desafios para a valorização da herança africana no Brasil</span>
            </div>
            <div class="tema-item" onclick="abrirModal(2023)">
                <span class="tema-year">2023</span>
                <span class="tema-title">Invisibilidade e registro civil: acesso à cidadania</span>
            </div>
            <div class="tema-item" onclick="abrirModal(2022)">
                <span class="tema-year">2022</span>
                <span class="tema-title">Valorização de comunidades e povos tradicionais</span>
            </div>
            <div class="tema-item" onclick="abrirModal(2021)">
                <span class="tema-year">2021</span>
                <span class="tema-title">Invisibilidade e trabalho de cuidado da mulher</span>
            </div>
            <div class="tema-item" onclick="abrirModal(2020)">
                <span class="tema-year">2020</span>
                <span class="tema-title">O estigma associado às doenças mentais no Brasil</span>
            </div>
        </div>
    </section>

    <section class="card">
        <h2><i class="fas fa-layer-group"></i> O Esqueleto da Nota 1000</h2>
        <p style="margin-bottom: 10px;"><b class="highlight">1. Introdução:</b> Apresente o tema com um repertório e cite 2 teses (causas do problema).</p>
        <p style="margin-bottom: 10px;"><b class="highlight">2. Desenvolvimento:</b> Argumente sobre cada tese usando conectivos e dados.</p>
        <p><b class="highlight">3. Conclusão:</b> Aplique a proposta de intervenção com os 5 elementos obrigatórios.</p>
    </section>

    <section class="card">
        <h2><i class="fas fa-check-double"></i> Checklist de Revisão Rápida</h2>
        <label class="checklist-item"><input type="checkbox"> <span>Tese clara no 1º parágrafo?</span></label>
        <label class="checklist-item"><input type="checkbox"> <span>Usei conectivos entre os parágrafos?</span></label>
        <label class="checklist-item"><input type="checkbox"> <span>Intervenção tem os 5 elementos?</span></label>
    </section>

    <section class="card">
        <h2><i class="fas fa-star"></i> 10 Mandamentos para a Nota 1000</h2>
        <div class="dicas-container">
            <div class="dica-item">
                <span class="dica-number">01</span>
                <p><strong>Compreensão:</strong> Leia o tema 2x e destaque as palavras-chave. Não fuja do assunto central.</p>
            </div>
            <div class="dica-item">
                <span class="dica-number">02</span>
                <p><strong>Planejamento:</strong> Defina sua tese e seus dois argumentos principais antes de escrever qualquer linha.</p>
            </div>
            <div class="dica-item">
                <span class="dica-number">03</span>
                <p><strong>Estrutura:</strong> Respeite a divisão: 1 parágrafo de Introdução, 2 de Desenvolvimento e 1 de Conclusão.</p>
            </div>
            <div class="dica-item">
                <span class="dica-number">04</span>
                <p><strong>Sinônimos:</strong> Use variações para palavras repetitivas (ex: Problema → Óbice, Questão, Imbróglio).</p>
            </div>
            <div class="dica-item">
                <span class="dica-number">05</span>
                <p><strong>Conectivos:</strong> Use "Além disso", "Ademais" ou "Portanto" para ligar ideias. Texto sem conectivo perde ponto.</p>
            </div>
            <div class="dica-item">
                <span class="dica-number">06</span>
                <p><strong>Clareza:</strong> Evite frases muito longas. O simples bem explicado vale mais que o difícil confuso.</p>
            </div>
            <div class="dica-item">
                <span class="dica-number">07</span>
                <p><strong>Originalidade:</strong> Use os textos de apoio apenas para inspiração, nunca copie trechos deles.</p>
            </div>
            <div class="dica-item">
                <span class="dica-number">08</span>
                <p><strong>Proposta:</strong> Garanta os 5 elementos: Agente, Ação, Meio/Modo, Efeito e Detalhamento.</p>
            </div>
            <div class="dica-item">
                <span class="dica-number">09</span>
                <p><strong>Repertório:</strong> Traga um filme, livro ou fato histórico que se relacione legitimamente com o tema.</p>
            </div>
            <div class="dica-item">
                <span class="dica-number">10</span>
                <p><strong>Revisão:</strong> Releia buscando erros de vírgula e concordância. O cansaço faz o cérebro "pular" erros.</p>
            </div>
        </div>
    </section>

    <div style="text-align: center; margin-top: 20px; margin-bottom: 40px;">
        <a href="index.php" style="text-decoration:none; font-weight:700; color: var(--text-light);"><i class="fas fa-arrow-left"></i> Voltar ao Painel</a>
    </div>
</div>

<script>
    const analises = {
        2024: { t: "Análise 2024", d: "Foco na desconstrução do racismo estrutural e valorização cultural.", ex: "O apagamento histórico das matrizes africanas reflete..." },
        2023: { t: "Análise 2023", d: "Relação direta entre documento oficial e exercício da cidadania plena.", ex: "A invisibilidade civil retira a voz do indivíduo perante o Estado..." },
        2022: { t: "Análise 2022", d: "Povos tradicionais como guardiões da biodiversidade e cultura.", ex: "É preciso valorizar quem mantém viva a essência ancestral do Brasil..." },
        2021: { t: "Análise 2021", d: "A carga histórica e a invisibilidade do trabalho doméstico feminino.", ex: "O cuidado, embora vital para a economia, é socialmente ignorado..." },
        2020: { t: "Análise 2020", d: "O preconceito (estigma) que impede o tratamento de doenças mentais.", ex: "O estigma impede o tratamento adequado e a plena inclusão social..." }
    };

    function abrirModal(ano) {
        const info = analises[ano];
        document.getElementById('modalTitulo').innerText = info.t;
        document.getElementById('modalCorpo').innerHTML = `
            <p><strong>Destaque da Nota 1000:</strong><br>${info.d}</p>
            <div class="exemplo-box"><strong>Trecho Inspirador:</strong><br>"${info.ex}"</div>
        `;
        document.getElementById('modalOverlay').style.display = 'flex';
    }

    function fecharModal() { document.getElementById('modalOverlay').style.display = 'none'; }

    window.onclick = function(event) {
        if (event.target == document.getElementById('modalOverlay')) fecharModal();
    }

    function gerarInsight() {
        const frases = [
            "Inicie com a 'Constituição Federal de 1988' para contrastar o direito no papel com a realidade.",
            "Use 'Zygmunt Bauman' e o conceito de 'Instituições Zumbis' para falar de órgãos que não funcionam.",
            "Cite 'Gilberto Dimenstein' em 'O Cidadão de Papel' para abordar a falta de direitos na prática.",
            "Aponte o 'Contrato Social' de John Locke: o Estado deve garantir segurança, mas falha no tema proposto.",
            "Use 'Aristóteles' para dizer que a política deve visar o bem comum, o que não ocorre hoje.",
            "Mencione a 'Revolução Industrial' como marco inicial da desestruturação deste cenário.",
            "Atribua o problema à 'Negligência Estatal' e à falta de investimentos públicos direcionados.",
            "Aponte a 'Inércia Governamental' como principal pilar de manutenção deste imbróglio.",
            "Argumente sobre a 'Lacuna Educacional' como raiz da desinformação coletiva.",
            "Cite a 'Cultura do Silenciamento' (Michel Foucault) para explicar por que o tema ainda é um tabu.",
            "Use a tese do 'Legado Histórico' para temas de preconceito ou desigualdade estrutural.",
            "Mencione a 'Individualidade Contemporânea' como causa da falta de empatia social hoje."
        ];

        const fraseAleatoria = frases[Math.floor(Math.random() * frases.length)];
        const elemento = document.getElementById('frase-inicio');
        
        // Pequeno efeito visual ao mudar a frase
        elemento.style.opacity = 0;
        setTimeout(() => {
            elemento.innerText = fraseAleatoria;
            elemento.style.opacity = 1;
            elemento.style.transition = '0.5s';
        }, 200);
    }
</script>

</body>
</html>