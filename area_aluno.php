<?php
declare(strict_types=1);

require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/conexao.php';

exigirLogin();

$usuario = buscarUsuarioAtual($pdo);

$stmt = $pdo->prepare(
    'SELECT c.id, c.titulo, c.nivel, c.resumo, c.carga_horaria, m.criado_em
     FROM matriculas m
     INNER JOIN cursos c ON c.id = m.curso_id
     WHERE m.cliente_id = ?
     ORDER BY m.criado_em DESC
     LIMIT 4'
);
$stmt->execute([clienteIdLogado()]);
$matriculas = $stmt->fetchAll();

$totalMatriculas = totalCursosMatriculados($pdo, clienteIdLogado());
$totalCursos = (int) ($pdo->query('SELECT COUNT(*) AS total FROM cursos WHERE ativo = 1')->fetch()['total'] ?? 0);

renderHead('Área do aluno', 'Painel privado do aluno na TROTIX.');
renderNavbar('area');
renderFlash();
?>
<main>
  <section class="hero-section">
    <div class="container">
      <div class="hero-card p-4 p-md-5">
        <div class="row g-4 align-items-center">
          <div class="col-lg-8">
            <span class="eyebrow mb-3 d-inline-block">Painel do aluno</span>
            <h1 class="fw-bold mb-3">Olá, <?php echo e($usuario['nome'] ?? 'Aluno'); ?> 👋</h1>
            <p class="text-secondary-custom mb-0">
              Aqui você acompanha seus dados, suas matrículas e acessa rapidamente as próximas etapas da plataforma.
            </p>
          </div>
          <div class="col-lg-4">
            <div class="dashboard-grid">
              <div class="dashboard-card"><strong><?php echo $totalMatriculas; ?></strong><span>matrículas</span></div>
              <div class="dashboard-card"><strong><?php echo $totalCursos; ?></strong><span>cursos ativos</span></div>
              <div class="dashboard-card"><strong><?php echo e($usuario['papel'] ?? 'aluno'); ?></strong><span>perfil</span></div>
              <div class="dashboard-card"><strong><?php echo e(substr((string) ($usuario['criado_em'] ?? ''), 0, 10)); ?></strong><span>cadastro</span></div>
            </div>
          </div>
        </div>

        <div class="d-flex gap-3 flex-wrap mt-4">
          <a href="./produto.php" class="btn btn-primary btn-modern">Explorar cursos</a>
          <a href="./editar_perfil.php" class="btn btn-outline-light btn-modern-outline">Editar perfil</a>
        </div>
      </div>
    </div>
  </section>

  <section class="section-space pt-0">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-4">
          <div class="feature-card h-100">
            <div class="feature-icon"><i class="bi bi-person-lines-fill"></i></div>
            <h3>Seus dados</h3>
            <p><strong>Nome:</strong> <?php echo e($usuario['nome'] ?? ''); ?></p>
            <p><strong>E-mail:</strong> <?php echo e($usuario['email'] ?? ''); ?></p>
            <p class="mb-0"><strong>Status:</strong> Conta ativa</p>
          </div>
        </div>

        <div class="col-lg-8">
          <div class="feature-card h-100">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
              <div>
                <h3 class="mb-1">Meus cursos</h3>
                <p class="text-secondary-custom mb-0">Últimas matrículas realizadas.</p>
              </div>
              <a href="./produto.php" class="btn btn-outline-light btn-modern-outline btn-sm">Ver todos</a>
            </div>

            <?php if (!$matriculas): ?>
              <div class="empty-state empty-state-small">
                <i class="bi bi-journal-x"></i>
                <h4>Nenhum curso matriculado ainda</h4>
                <p class="text-secondary-custom mb-0">Acesse o catálogo e faça sua primeira matrícula.</p>
              </div>
            <?php else: ?>
              <div class="row g-3">
                <?php foreach ($matriculas as $curso): ?>
                  <div class="col-md-6">
                    <div class="mini-course-card">
                      <span class="course-level"><?php echo e($curso['nivel']); ?></span>
                      <h4><?php echo e($curso['titulo']); ?></h4>
                      <p><?php echo e($curso['resumo']); ?></p>
                      <div class="course-meta">
                        <span><i class="bi bi-clock"></i> <?php echo (int) $curso['carga_horaria']; ?>h</span>
                        <span><i class="bi bi-calendar3"></i> matrícula recente</span>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>
<?php renderFooterScripts(); ?>