<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
iniciarSessaoSegura();

if (!empty($_SESSION['usuario_id'])) {
    header('Location: area.php');
    exit;
}

$erro = $_SESSION['erro_login'] ?? null;
unset($_SESSION['erro_login']);
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GIAR - Login</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f2f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .card {
            width: 100%;
            max-width: 380px;
            background: #fff;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        }

        h1 {
            margin-top: 0;
            margin-bottom: 8px;
            color: #1c2b3a;
            font-size: 24px;
        }

        p.sub {
            margin-top: 0;
            margin-bottom: 20px;
            color: #5a6a78;
            font-size: 14px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
            font-weight: bold;
            color: #2a3b4c;
        }

        input {
            width: 100%;
            padding: 10px 12px;
            margin-bottom: 14px;
            border: 1px solid #d3dce6;
            border-radius: 8px;
            font-size: 14px;
            box-sizing: border-box;
        }

        input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 15px;
            font-weight: bold;
            color: #fff;
            background: #2563eb;
            cursor: pointer;
        }

        button:hover {
            background: #1e4fc0;
        }

        .erro {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
            border-radius: 8px;
            padding: 10px;
            margin-bottom: 14px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <main class="card">
        <h1>Entrar no GIAR</h1>
        <p class="sub">Use seu e-mail e sua senha para acessar.</p>

        <?php if ($erro): ?>
            <div class="erro"><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form action="validar_login.php" method="post" novalidate>
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" required maxlength="150" autocomplete="email">

            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" required minlength="8" autocomplete="current-password">

            <button type="submit">Entrar</button>
        </form>
    </main>
</body>
</html>
