<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';
iniciarSessaoSegura();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$email = trim((string) ($_POST['email'] ?? ''));
$senha = (string) ($_POST['senha'] ?? '');

if ($email === '' || $senha === '') {
    $_SESSION['erro_login'] = 'Preencha e-mail e senha.';
    header('Location: login.php');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['erro_login'] = 'E-mail inválido.';
    header('Location: login.php');
    exit;
}

try {
    $pdo = conectarBanco();

    $sql = 'SELECT id, nome, email, senha FROM usuarios WHERE email = :email LIMIT 1';
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':email', $email, PDO::PARAM_STR);
    $stmt->execute();

    $usuario = $stmt->fetch();

    if (!$usuario || !password_verify($senha, $usuario['senha'])) {
        $_SESSION['erro_login'] = 'E-mail ou senha inválidos.';
        header('Location: login.php');
        exit;
    }

    session_regenerate_id(true);

    $_SESSION['usuario_id'] = (int) $usuario['id'];
    $_SESSION['usuario_nome'] = $usuario['nome'];
    $_SESSION['usuario_email'] = $usuario['email'];

    header('Location: area.php');
    exit;
} catch (PDOException $e) {
    $_SESSION['erro_login'] = 'Erro interno ao tentar logar. Tente novamente.';
    header('Location: login.php');
    exit;
}
