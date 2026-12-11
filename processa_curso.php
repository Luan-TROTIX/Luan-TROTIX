<?php
declare(strict_types=1);

require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/helpers.php';

exigirAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin.php');
    exit;
}

if (!validarTokenCsrf($_POST['csrf_token'] ?? null)) {
    definirFlash('danger', 'Falha de segurança. Atualize a página e tente novamente.');
    header('Location: admin.php');
    exit;
}

$acao = (string) ($_POST['acao'] ?? '');
$id = (int) ($_POST['id'] ?? 0);
$titulo = trim((string) ($_POST['titulo'] ?? ''));
$nivel = trim((string) ($_POST['nivel'] ?? ''));
$carga = (int) ($_POST['carga_horaria'] ?? 0);
$ordem = (int) ($_POST['ordem_exibicao'] ?? 0);
$resumo = trim((string) ($_POST['resumo'] ?? ''));
$ativo = isset($_POST['ativo']) ? 1 : 0;

if ($titulo === '' || $nivel === '' || $carga <= 0 || $resumo === '') {
    definirFlash('danger', 'Preencha todos os campos obrigatórios do curso.');
    header('Location: ' . ($acao === 'editar' ? 'editar_curso.php?id=' . $id : 'admin.php'));
    exit;
}

if (mb_strlen($titulo) > 120 || mb_strlen($nivel) > 50 || mb_strlen($resumo) > 255) {
    definirFlash('danger', 'Algum campo excedeu o tamanho permitido.');
    header('Location: ' . ($acao === 'editar' ? 'editar_curso.php?id=' . $id : 'admin.php'));
    exit;
}

if ($acao === 'criar') {
    $stmt = $pdo->prepare('INSERT INTO cursos (titulo, nivel, resumo, carga_horaria, ativo, ordem_exibicao) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([$titulo, $nivel, $resumo, $carga, $ativo, $ordem]);
    definirFlash('success', 'Curso criado com sucesso.');
    header('Location: admin.php');
    exit;
}

if ($acao === 'editar' && $id > 0) {
    $stmt = $pdo->prepare('UPDATE cursos SET titulo = ?, nivel = ?, resumo = ?, carga_horaria = ?, ativo = ?, ordem_exibicao = ? WHERE id = ?');
    $stmt->execute([$titulo, $nivel, $resumo, $carga, $ativo, $ordem, $id]);
    definirFlash('success', 'Curso atualizado com sucesso.');
    header('Location: admin.php');
    exit;
}

definirFlash('danger', 'Ação inválida.');
header('Location: admin.php');
exit;
?>