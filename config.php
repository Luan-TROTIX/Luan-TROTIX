<?php
declare(strict_types=1);

/**
 * Configurações globais do projeto.
 */

$secureCookie = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $secureCookie,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

date_default_timezone_set('America/Sao_Paulo');

define('BASE_URL', 'http://localhost/trotix_v2_completa');
define('APP_NAME', 'TROTIX');
define('LOGIN_MAX_TENTATIVAS', 5);
define('LOGIN_BLOQUEIO_MINUTOS', 15);
?>