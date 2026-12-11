<?php
declare(strict_types=1);

/**
 * Autenticação e autorização.
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/conexao.php';

function usuarioLogado(): bool
{
    return isset($_SESSION['cliente_id']);
}

function clienteIdLogado(): int
{
    return (int) ($_SESSION['cliente_id'] ?? 0);
}

function nomeUsuarioLogado(): string
{
    return htmlspecialchars((string) ($_SESSION['cliente_nome'] ?? 'Conta'), ENT_QUOTES, 'UTF-8');
}

function papelUsuarioLogado(): string
{
    return (string) ($_SESSION['cliente_papel'] ?? 'aluno');
}

function usuarioEhAdmin(): bool
{
    return papelUsuarioLogado() === 'admin';
}

function exigirLogin(): void
{
    if (!usuarioLogado()) {
        header('Location: login.php?erro=' . urlencode('Faça login para acessar essa área.'));
        exit;
    }
}

function exigirAdmin(): void
{
    exigirLogin();

    if (!usuarioEhAdmin()) {
        header('Location: area_aluno.php?erro=' . urlencode('Acesso restrito ao administrador.'));
        exit;
    }
}

function buscarUsuarioAtual(PDO $pdo): ?array
{
    if (!usuarioLogado()) {
        return null;
    }

    $stmt = $pdo->prepare('SELECT id, nome, email, papel, criado_em FROM clientes WHERE id = ? LIMIT 1');
    $stmt->execute([clienteIdLogado()]);
    $usuario = $stmt->fetch();

    return $usuario ?: null;
}

function registrarTentativaLogin(PDO $pdo, string $email, string $ip, bool $sucesso): void
{
    $stmt = $pdo->prepare('INSERT INTO login_tentativas (email, ip, sucesso) VALUES (?, ?, ?)');
    $stmt->execute([$email, $ip, $sucesso ? 1 : 0]);
}

function loginBloqueado(PDO $pdo, string $email): bool
{
    $stmt = $pdo->prepare(
        'SELECT COUNT(*) AS total
         FROM login_tentativas
         WHERE email = ?
           AND sucesso = 0
           AND criado_em >= (NOW() - INTERVAL ? MINUTE)'
    );
    $stmt->execute([$email, LOGIN_BLOQUEIO_MINUTOS]);
    $total = (int) ($stmt->fetch()['total'] ?? 0);

    return $total >= LOGIN_MAX_TENTATIVAS;
}

function totalCursosMatriculados(PDO $pdo, int $clienteId): int
{
    $stmt = $pdo->prepare('SELECT COUNT(*) AS total FROM matriculas WHERE cliente_id = ?');
    $stmt->execute([$clienteId]);

    return (int) ($stmt->fetch()['total'] ?? 0);
}
?>