<?php
// config.php

// ── Banco de dados ──────────────────────────────────────────────
define('DB_HOST',    'localhost');
define('DB_NAME',    'giar');        // nome do seu banco
define('DB_USER',    'root');        // seu usuário MySQL
define('DB_PASS',    '');            // sua senha MySQL
define('DB_CHARSET', 'utf8mb4');

// ── Sessão ──────────────────────────────────────────────────────
define('SESSION_LIFETIME', 1800);   // 30 minutos de inatividade

// ── Rate limiting ───────────────────────────────────────────────
define('LOGIN_MAX_ATTEMPTS', 5);    // tentativas antes de bloquear
define('LOGIN_LOCKOUT_TIME',  900); // 15 minutos de bloqueio (em segundos)

// ── Conexão PDO (Singleton simples) ─────────────────────────────
function getDB(): PDO {
    static $pdo = null;

    if ($pdo === null) {
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', DB_HOST, DB_NAME, DB_CHARSET);

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,  // prepared statements reais
            ]);
        } catch (PDOException $e) {
            error_log('[DB] Falha na conexão: ' . $e->getMessage());
            http_response_code(500);
            exit('Erro interno. Tente novamente mais tarde.');
        }
    }

    return $pdo;
}

// ── Compatibilidade temporária com mysqli (remover depois) ───────
// Se outros arquivos ainda usam $conn (mysqli), mantemos aqui por enquanto
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if (!$conn) {
    error_log('[mysqli] Falha na conexão: ' . mysqli_connect_error());
    exit('Erro interno.');
}
mysqli_set_charset($conn, 'utf8mb4');