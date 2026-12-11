<?php
declare(strict_types=1);

require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cadastro.php');
    exit;
}

if (!validarTokenCsrf($_POST['csrf_token'] ?? null)) {
    definirFlash('danger', 'Falha de segurança. Atualize a página e tente novamente.');
    header('Location: cadastro.php');
    exit;
}

$nome = trim((string) ($_POST['nome'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$senha = (string) ($_POST['senha'] ?? '');
$confirmarSenha = (string) ($_POST['confirmar_senha'] ?? '');
$termos = $_POST['termos'] ?? null;

if ($nome === '' || $email === '' || $senha === '' || $confirmarSenha === '') {
    definirFlash('danger', 'Preencha todos os campos.');
    header('Location: cadastro.php');
    exit;
}

if (mb_strlen($nome) < 3 || mb_strlen($nome) > 120) {
    definirFlash('danger', 'Informe um nome com pelo menos 3 caracteres.');
    header('Location: cadastro.php');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    definirFlash('danger', 'E-mail inválido.');
    header('Location: cadastro.php');
    exit;
}

if ($senha !== $confirmarSenha) {
    definirFlash('danger', 'As senhas não coincidem.');
    header('Location: cadastro.php');
    exit;
}

if (strlen($senha) < 6) {
    definirFlash('danger', 'A senha deve ter pelo menos 6 caracteres.');
    header('Location: cadastro.php');
    exit;
}

if (!$termos) {
    definirFlash('danger', 'Você precisa aceitar os termos para criar sua conta.');
    header('Location: cadastro.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id FROM clientes WHERE email = ? LIMIT 1');
$stmt->execute([$email]);

if ($stmt->fetch()) {
    definirFlash('warning', 'Este e-mail já está cadastrado.');
    header('Location: cadastro.php');
    exit;
}

$senhaHash = password_hash($senha, PASSWORD_DEFAULT);

$stmt = $pdo->prepare('INSERT INTO clientes (nome, email, senha, papel) VALUES (?, ?, ?, ?)');
$stmt->execute([$nome, $email, $senhaHash, 'aluno']);

definirFlash('success', 'Cadastro realizado com sucesso. Agora faça login.');
header('Location: login.php');
exit;
?>