<?php
declare(strict_types=1);

require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/helpers.php';

exigirLogin();

$cursoId = (int) ($_GET['curso_id'] ?? 0);

if ($cursoId <= 0) {
    definirFlash('danger', 'Curso inválido.');
    header('Location: produto.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id FROM cursos WHERE id = ? AND ativo = 1 LIMIT 1');
$stmt->execute([$cursoId]);
if (!$stmt->fetch()) {
    definirFlash('warning', 'Curso não encontrado ou inativo.');
    header('Location: produto.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id FROM matriculas WHERE cliente_id = ? AND curso_id = ? LIMIT 1');
$stmt->execute([clienteIdLogado(), $cursoId]);
if ($stmt->fetch()) {
    definirFlash('info', 'Você já está matriculado(a) neste curso.');
    header('Location: area_aluno.php');
    exit;
}

$stmt = $pdo->prepare('INSERT INTO matriculas (cliente_id, curso_id) VALUES (?, ?)');
$stmt->execute([clienteIdLogado(), $cursoId]);

definirFlash('success', 'Matrícula realizada com sucesso!');
header('Location: area_aluno.php');
exit;
?>