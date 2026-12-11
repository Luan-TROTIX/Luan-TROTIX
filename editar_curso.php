<?php
declare(strict_types=1);

require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/conexao.php';

exigirAdmin();

$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT * FROM cursos WHERE id = ? LIMIT 1');
$stmt->execute([$id]);
$curso = $stmt->fetch();

if (!$curso) {
    definirFlash('warning', 'Curso não encontrado.');
    header('Location: admin.php');
    exit;
}

renderHead('Editar curso', 'Atualize um curso do catálogo.');
renderNavbar('admin');
renderFlash();
?>
<main class="auth-page">
  <div class="container section-space">
    <div class="row justify-content-center">
      <div class="col-lg-7">
        <div class="auth-card">
          <div class="text-center mb-4">
            <span class="eyebrow">Administrador</span>
            <h1 class="fw-bold mt-3 mb-2">Editar curso</h1>
            <p class="text-secondary-custom mb-0">Atualize os dados abaixo e salve as alterações.</p>
          </div>

          <form action="processa_curso.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo e(gerarTokenCsrf()); ?>">
            <input type="hidden" name="acao" value="editar">
            <input type="hidden" name="id" value="<?php echo (int) $curso['id']; ?>">

            <div class="mb-3">
              <label for="titulo" class="form-label">Título</label>
              <input type="text" class="form-control custom-input" id="titulo" name="titulo" value="<?php echo e($curso['titulo']); ?>" maxlength="120" required />
            </div>

            <div class="mb-3">
              <label for="nivel" class="form-label">Nível</label>
              <input type="text" class="form-control custom-input" id="nivel" name="nivel" value="<?php echo e($curso['nivel']); ?>" maxlength="50" required />
            </div>

            <div class="mb-3">
              <label for="carga" class="form-label">Carga horária</label>
              <input type="number" class="form-control custom-input" id="carga" name="carga_horaria" min="1" max="500" value="<?php echo (int) $curso['carga_horaria']; ?>" required />
            </div>

            <div class="mb-3">
              <label for="ordem" class="form-label">Ordem de exibição</label>
              <input type="number" class="form-control custom-input" id="ordem" name="ordem_exibicao" min="0" max="999" value="<?php echo (int) $curso['ordem_exibicao']; ?>" required />
            </div>

            <div class="mb-3">
              <label for="resumo" class="form-label">Resumo</label>
              <textarea class="form-control custom-input custom-textarea" id="resumo" name="resumo" rows="4" maxlength="255" required><?php echo e($curso['resumo']); ?></textarea>
            </div>

            <div class="form-check mb-4">
              <input class="form-check-input" type="checkbox" id="ativo" name="ativo" value="1" <?php echo (int) $curso['ativo'] === 1 ? 'checked' : ''; ?>>
              <label class="form-check-label" for="ativo">Curso ativo</label>
            </div>

            <div class="d-grid gap-3">
              <button type="submit" class="btn btn-primary btn-modern">Salvar alterações</button>
              <a href="./admin.php" class="btn btn-outline-light btn-modern-outline">Voltar ao painel</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</main>
<?php renderFooterScripts(); ?>