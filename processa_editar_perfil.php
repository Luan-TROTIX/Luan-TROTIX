<?php
declare(strict_types=1);

require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/helpers.php';

exigirLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: editar_perfil.php');
    exit;
}

if (!validarTokenCsrf($_POST['csrf_token'] ?? null)) {
    definirFlash('danger', 'Falha de segurança. Atualize a página e tente novamente.');
    header('Location: editar_perfil.php');
    exit;
}

$nome = trim((string) ($_POST['nome'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$senhaAtual = (string) ($_POST['senha_atual'] ?? '');
$novaSenha = (string) ($_POST['nova_senha'] ?? '');
$confirmarSenha = (string) ($_POST['confirmar_senha'] ?? '');

if ($nome === '' || $email === '' || $senhaAtual === '') {
    definirFlash('danger', 'Preencha nome, e-mail e senha atual.');
    header('Location: editar_perfil.php');
    exit;
}

if (mb_strlen($nome) < 3) {
    definirFlash('danger', 'Informe um nome válido.');
    header('Location: editar_perfil.php');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    definirFlash('danger', 'Informe um e-mail válido.');
    header('Location: editar_perfil.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id, senha FROM clientes WHERE id = ? LIMIT 1');
$stmt->execute([clienteIdLogado()]);
$usuario = $stmt->fetch();

if (!$usuario || !password_verify($senhaAtual, (string) $usuario['senha'])) {
    definirFlash('danger', 'Senha atual incorreta.');
    header('Location: editar_perfil.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id FROM clientes WHERE email = ? AND id <> ? LIMIT 1');
$stmt->execute([$email, clienteIdLogado()]);
if ($stmt->fetch()) {
    definirFlash('warning', 'Este e-mail já está em uso por outra conta.');
    header('Location: editar_perfil.php');
    exit;
}

if ($novaSenha !== '' || $confirmarSenha !== '') {
    if ($novaSenha !== $confirmarSenha) {
        definirFlash('danger', 'A confirmação da nova senha não confere.');
        header('Location: editar_perfil.php');
        exit;
    }

    if (strlen($novaSenha) < 6) {
        definirFlash('danger', 'A nova senha deve ter pelo menos 6 caracteres.');
        header('Location: editar_perfil.php');
        exit;
    }

    $senhaHash = password_hash($novaSenha, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('UPDATE clientes SET nome = ?, email = ?, senha = ? WHERE id = ?');
    $stmt->execute([$nome, $email, $senhaHash, clienteIdLogado()]);
} else {
    $stmt = $pdo->prepare('UPDATE clientes SET nome = ?, email = ? WHERE id = ?');
    $stmt->execute([$nome, $email, clienteIdLogado()]);
}

$_SESSION['cliente_nome'] = $nome;
$_SESSION['cliente_email'] = $email;

definirFlash('success', 'Perfil atualizado com sucesso.');
header('Location: editar_perfil.php');
exit;
?>