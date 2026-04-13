<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Guia Inteligente</title>
    
    <style>
        :root {
            --primary: #f3a673;
            --primary-dark: #e68d52;
            --bg-grad: #fdfaf7;
            --text-main: #4a3728;
            --text-light: #8e7d70;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Roboto, sans-serif;

            /* 🔥 IMAGEM DO CANVA NO FUNDO */
            background-image:
                   linear-gradient(rgba(255, 255, 255, 0.31), rgba(255, 255, 255, 0.2)),
                url('fundo login3.png');

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;

            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .wrapper {
            width: 100%;
            max-width: 400px;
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

        .login-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 20px 40px rgba(74, 55, 40, 0.05);
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            color: var(--text-main);
            font-weight: 700;
            margin-bottom: 8px;
            font-size: 14px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 15px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            font-family: inherit;
            font-size: 15px;
            color: var(--text-main);
            transition: all 0.3s;
            outline: none;
        }

        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus {
            -webkit-text-fill-color: var(--text-main);
            -webkit-box-shadow: 0 0 0px 1000px #ffffff inset;
            transition: background-color 5000s ease-in-out 0s;
        }

        input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(243, 166, 115, 0.1);
        }

        input[type="submit"] {
            width: 100%;
            padding: 16px;
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 15px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }

        input[type="submit"]:hover {
            background-color: var(--primary-dark);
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
        <h2>Bem-vindo</h2>
        <p style="color: var(--text-light); font-size: 14px;">
            Acesse sua conta para continuar
        </p>
    </div>

    <main class="login-card">
        <form action="validar_login.php" method="post" autocomplete="off">
            
            <div class="form-group">
                <label for="nome">Nome de Usuário</label>
                <input type="text" name="nome" id="nome" placeholder="Digite seu nome..." required>
            </div>

            <div class="form-group">
                <label for="senha">Senha</label>
                <input type="password" name="senha" id="senha" placeholder="Sua senha..." required>
            </div>

            <input type="submit" value="Entrar no Painel">
        </form>
    </main>

</div>

</body>
</html>