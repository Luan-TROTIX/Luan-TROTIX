<?php
declare(strict_types=1);

require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: esqueci_senha.php');
    exit;
}

if (!validarTokenCsrf($_POST['csrf_token'] ?? null)) {
    definirFlash('danger', 'Falha de segurança. Atualize a página e tente novamente.');
    header('Location: esqueci_senha.php');
    exit;
}

$email = trim((string) ($_POST['email'] ?? ''));
$senha = (string) ($_POST['senha'] ?? '');
$confirmar = (string) ($_POST['confirmar'] ?? '');

if ($email === '' || $senha === '' || $confirmar === '') {
    definirFlash('danger', 'Preencha todos os campos.');
    header('Location: esqueci_senha.php');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    definirFlash('danger', 'Informe um e-mail válido.');
    header('Location: esqueci_senha.php');
    exit;
}

if ($senha !== $confirmar) {
    definirFlash('danger', 'As senhas não coincidem.');
    header('Location: esqueci_senha.php');
    exit;
}

if (strlen($senha) < 6) {
    definirFlash('danger', 'A senha deve ter pelo menos 6 caracteres.');
    header('Location: esqueci_senha.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id FROM clientes WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
$cliente = $stmt->fetch();

if (!$cliente) {
    definirFlash('warning', 'Nenhuma conta encontrada com esse e-mail.');
    header('Location: esqueci_senha.php');
    exit;
}

$hash = password_hash($senha, PASSWORD_DEFAULT);
$stmt = $pdo->prepare('UPDATE clientes SET senha = ? WHERE email = ?');
$stmt->execute([$hash, $email]);

definirFlash('success', 'Senha alterada com sucesso. Agora faça login.');
header('Location: login.php');
exit;
?>