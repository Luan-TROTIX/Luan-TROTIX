<?php
declare(strict_types=1);

/**
 * Conexão PDO com tratamento seguro.
 */

require_once __DIR__ . '/config.php';

$host = 'localhost';
$dbname = 'trotix';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    error_log('Erro de conexão TROTIX: ' . $e->getMessage());
    http_response_code(500);
    die('Erro interno ao conectar ao banco de dados. Verifique a configuração local.');
}
?>