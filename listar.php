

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
    <title>Minhas Redações | Guia Inteligente</title>
    <style>
        :root {
            --primary: #f3a673;
            --primary-dark: #e68d52;
            --bg-grad: #fdfaf7;
            --text-main: #4a3728;
            --text-light: #8e7d70;
            --error: #ef4444;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
    font-family: 'Inter', 'Segoe UI', sans-serif;

    /* SOMENTE A IMAGEM */
    background: url('fundo principal.png');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;

    color: var(--text-main);
    line-height: 1.6;
    padding: 0,5px;

    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
}

        .wrapper { width: 100%; max-width: 900px; animation: fadeIn 0.8s ease-out; }

        .main-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 20px 40px rgba(74, 55, 40, 0.05);
        }

        table { width: 100%; border-collapse: separate; border-spacing: 0 10px; }
        th { text-align: left; padding: 10px 20px; color: var(--text-light); font-size: 13px; text-transform: uppercase; }
        td { background: #ffffff; padding: 15px 20px; color: var(--text-main); font-size: 15px; }
        td:first-child { border-radius: 15px 0 0 15px; }
        td:last-child { border-radius: 0 15px 15px 0; text-align: right; }

        .btn-ver {
            background: #fff5ed;
            color: var(--primary-dark);
            padding: 8px 15px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 700;
            font-size: 13px;
            transition: 0.3s;
            border: 1px solid var(--primary);
            cursor: pointer;
        }

        .btn-ver:hover { background: var(--primary); color: white; }

        /* MODAL - JANELA FLUTUANTE */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0; top: 0; width: 100%; height: 100%;
            background-color: rgba(74, 55, 40, 0.5);
            backdrop-filter: blur(5px);
            align-items: center; justify-content: center;
        }

        .modal-content {
            background: white;
            padding: 40px;
            border-radius: 24px;
            width: 90%; max-width: 650px;
            max-height: 80vh;
            overflow-y: auto;
            position: relative;
            box-shadow: 0 25px 50px rgba(0,0,0,0.1);
        }

        .close-modal {
            position: absolute;
            top: 20px; right: 20px;
            font-size: 24px; cursor: pointer; color: var(--text-light);
        }

        #modal-texto {
            line-height: 1.8;
            color: var(--text-main);
            white-space: pre-wrap; /* Mantém as quebras de linha */
            margin-top: 20px;
        }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

<div class="wrapper">
    <div class="main-card">
        <h2 style="margin-bottom: 25px; color: var(--text-main);">Minhas Redações</h2>
        <table>
            <thead>
                <tr>
                    <th>Tema</th>
                    <th>Data</th>
                    <th>Ação</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT r.id_redacao, t.titulo, r.texto, r.data 
                        FROM redacoes r 
                        INNER JOIN temas t ON r.id_tema = t.id_tema 
                        ORDER BY r.data DESC";
                $res = mysqli_query($conn, $sql);

                while($linha = mysqli_fetch_array($res)): 
                    $data = date("d/m/Y", strtotime($linha["data"]));
                    // Escapa o texto para não quebrar o Javascript
                    $texto_js = htmlspecialchars($linha["texto"], ENT_QUOTES, 'UTF-8');
                ?>
                <tr>
                    <td><strong><?php echo $linha["titulo"]; ?></strong></td>
                    <td style="color: var(--text-light);"><?php echo $data; ?></td>
                    <td>
                        <button class="btn-ver" onclick="abrirRedacao('<?php echo $linha['titulo']; ?>', `<?php echo $texto_js; ?>`)">Ler Redação</button>
                        <a href="excluir.php?id=<?php echo $linha['id_redacao']; ?>" style="margin-left:10px; text-decoration:none;" onclick="return confirm('Excluir?')">🗑️</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <a href="index.php" style="display:inline-block; margin-top:20px; text-decoration:none; color:var(--text-light); font-weight:600;">← Voltar</a>
    </div>
</div>

<div id="modalRedacao" class="modal">
    <div class="modal-content">
        <span class="close-modal" onclick="fecharModal()">&times;</span>
        <h3 id="modal-titulo" style="color: var(--primary-dark);"></h3>
        <hr style="margin: 15px 0; border: 0; border-top: 1px solid #eee;">
        <div id="modal-texto"></div>
    </div>
</div>

<script>
    function abrirRedacao(titulo, texto) {
        document.getElementById('modal-titulo').innerText = titulo;
        document.getElementById('modal-texto').innerText = texto;
        document.getElementById('modalRedacao').style.display = 'flex';
    }

    function fecharModal() {
        document.getElementById('modalRedacao').style.display = 'none';
    }

    // Fechar se clicar fora do card branco
    window.onclick = function(event) {
        let modal = document.getElementById('modalRedacao');
        if (event.target == modal) fecharModal();
    }
</script>

</body>
</html>

