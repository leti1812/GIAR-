<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
iniciarSessaoSegura();

if (empty($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GIAR - Área do usuário</title>
</head>
<body>
    <h1>Olá, <?= htmlspecialchars((string) $_SESSION['usuario_nome'], ENT_QUOTES, 'UTF-8') ?>!</h1>
    <p>Seu e-mail logado: <?= htmlspecialchars((string) $_SESSION['usuario_email'], ENT_QUOTES, 'UTF-8') ?></p>
    <p>Você está em uma área protegida por sessão.</p>
    <p><a href="logout.php">Sair</a></p>
</body>
</html>
