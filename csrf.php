<?php
declare(strict_types=1);

/**
 * Proteção CSRF.
 */

require_once __DIR__ . '/config.php';

function gerarTokenCsrf(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return (string) $_SESSION['csrf_token'];
}

function validarTokenCsrf(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }

    return hash_equals((string) $_SESSION['csrf_token'], $token);
}
?>