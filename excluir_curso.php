<?php
declare(strict_types=1);

require_once __DIR__ . '/conexao.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/helpers.php';

exigirAdmin();

$id = (int) ($_GET['id'] ?? 0);

if ($id <= 0) {
    definirFlash('danger', 'Curso inválido.');
    header('Location: admin.php');
    exit;
}

$stmt = $pdo->prepare('DELETE FROM cursos WHERE id = ?');
$stmt->execute([$id]);

definirFlash('success', 'Curso excluído com sucesso.');
header('Location: admin.php');
exit;
?>