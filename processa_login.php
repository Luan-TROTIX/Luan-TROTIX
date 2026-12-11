<?php
declare(strict_types=1);

require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

if (!validarTokenCsrf($_POST['csrf_token'] ?? null)) {
    definirFlash('danger', 'Falha de segurança. Atualize a página e tente novamente.');
    header('Location: login.php');
    exit;
}

$email = trim((string) ($_POST['email'] ?? ''));
$senha = (string) ($_POST['senha'] ?? '');
$ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');

if ($email === '' || $senha === '') {
    definirFlash('danger', 'Preencha e-mail e senha.');
    header('Location: login.php');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    definirFlash('danger', 'Informe um e-mail válido.');
    header('Location: login.php');
    exit;
}

if (loginBloqueado($pdo, $email)) {
    definirFlash('warning', 'Muitas tentativas de login. Aguarde alguns minutos e tente novamente.');
    header('Location: login.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id, nome, email, senha, papel FROM clientes WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
$cliente = $stmt->fetch();

if ($cliente && password_verify($senha, (string) $cliente['senha'])) {
    session_regenerate_id(true);

    $_SESSION['cliente_id'] = (int) $cliente['id'];
    $_SESSION['cliente_nome'] = (string) $cliente['nome'];
    $_SESSION['cliente_email'] = (string) $cliente['email'];
    $_SESSION['cliente_papel'] = (string) $cliente['papel'];

    registrarTentativaLogin($pdo, $email, $ip, true);

    definirFlash('success', 'Login realizado com sucesso. Bem-vindo(a) de volta!');
    header('Location: area_aluno.php');
    exit;
}

registrarTentativaLogin($pdo, $email, $ip, false);
definirFlash('danger', 'E-mail ou senha inválidos.');
header('Location: login.php');
exit;
?>