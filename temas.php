<?php
session_start();

if(!isset($_SESSION["usuario"])){
    header("Location: login.php");
    exit();
}

include "config.php";

/* adicionar tema */
if(isset($_POST["tema"])){
    $tema = mysqli_real_escape_string($conn, $_POST["tema"]);
    mysqli_query($conn,"INSERT INTO temas(titulo) VALUES('$tema')");
    header("Location: temas.php");
    exit();
}

/* excluir */
if(isset($_GET["excluir"])){
    $id = mysqli_real_escape_string($conn, $_GET["excluir"]);
    mysqli_query($conn,"DELETE FROM temas WHERE id_tema='$id'");
    header("Location: temas.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Temas | Guia Inteligente</title>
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
            
            background-color: var(--bg-grad);
            background-image: 
                radial-gradient(at 0% 0%, rgba(243, 166, 115, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(230, 141, 82, 0.1) 0px, transparent 50%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            
            font-family: 'Inter', 'Segoe UI', sans-serif;

           
            background-image: url('fundo principal.png');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;

            color: var(--text-main);
            line-height: 0,3;
            padding: 0,5px;
        }
        

        .wrapper {
            width: 100%;
            max-width: 550px;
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

        .main-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            padding: 35px;
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 20px 40px rgba(74, 55, 40, 0.05);
        }

        /* FORMULÁRIO DE ADIÇÃO */
        .form-adicionar {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
        }

        input[type="text"] {
            flex: 1;
            padding: 15px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            font-family: inherit;
            outline: none;
            transition: 0.3s;
        }

        input[type="text"]:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(243, 166, 115, 0.1);
        }

        .btn-add {
            padding: 0 20px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-add:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        /* LISTA DE TEMAS */
        .lista-temas {
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-height: 400px;
            overflow-y: auto;
            padding-right: 5px;
        }

        .tema-item {
            background: white;
            padding: 15px 20px;
            border-radius: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid transparent;
            transition: 0.3s;
        }

        .tema-item:hover {
            border-color: var(--primary);
            transform: translateX(5px);
        }

        .tema-titulo {
            color: var(--text-main);
            font-weight: 600;
            font-size: 15px;
        }

        .btn-excluir {
            text-decoration: none;
            font-size: 14px;
            opacity: 0.3;
            transition: 0.3s;
        }

        .tema-item:hover .btn-excluir {
            opacity: 1;
        }

        .btn-excluir:hover {
            transform: scale(1.2);
        }

        .link-voltar {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: var(--text-light);
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .link-voltar:hover { color: var(--primary-dark); }

        /* Scrollbar bonitinha */
        .lista-temas::-webkit-scrollbar { width: 5px; }
        .lista-temas::-webkit-scrollbar-thumb { background: var(--primary); border-radius: 10px; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    
  

<div class="wrapper">
    <div class="header-externo">
        <h2>Gerenciar Temas</h2>
    </div>

    <main class="main-card">
        <form class="form-adicionar" method="post">
            <input type="text" name="tema" placeholder="Digite um novo tema..." required>
            <button type="submit" class="btn-add">Adicionar</button>
        </form>

        <div class="lista-temas">
            <?php
            $temas = mysqli_query($conn,"SELECT * FROM temas ORDER BY id_tema DESC");
            if(mysqli_num_rows($temas) == 0) {
                echo "<p style='text-align:center; color:var(--text-light)'>Nenhum tema cadastrado.</p>";
            }
            while($linha = mysqli_fetch_array($temas)){
                echo "<div class='tema-item'>";
                echo "<span class='tema-titulo'>".$linha["titulo"]."</span>";
                echo "<a href='?excluir=".$linha["id_tema"]."' class='btn-excluir' title='Excluir'>❌</a>";
                echo "</div>";
            }
            ?>
        </div>

        <a href="novo.php" class="link-voltar">← Voltar para Nova Redação</a>
    </main>
</div>

</body>
</html>