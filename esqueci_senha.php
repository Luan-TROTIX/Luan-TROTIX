<?php
declare(strict_types=1);

require_once __DIR__ . '/layout.php';

$tokenCsrf = gerarTokenCsrf();

renderHead('Redefinir senha', 'Redefina sua senha usando o e-mail cadastrado.');
renderNavbar('login');
renderFlash();
?>
<main class="auth-page">
  <div class="container section-space">
    <div class="row justify-content-center">
      <div class="col-lg-5">
        <div class="auth-card">
          <div class="text-center mb-4">
            <span class="eyebrow">Recuperação local</span>
            <h1 class="fw-bold mt-3 mb-2">Redefinir senha</h1>
            <p class="text-secondary-custom mb-0">
              Nesta versão local, a redefinição é feita pelo e-mail cadastrado, sem envio externo.
            </p>
          </div>

          <form action="processa_redefinicao.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo e($tokenCsrf); ?>">

            <div class="mb-3">
              <label for="email" class="form-label">E-mail</label>
              <input type="email" class="form-control custom-input" id="email" name="email" maxlength="150" required />
            </div>

            <div class="mb-3">
              <label for="senha" class="form-label">Nova senha</label>
              <div class="input-group password-group">
                <input type="password" class="form-control custom-input" id="senha" name="senha" minlength="6" required />
                <button type="button" class="btn btn-password-toggle" data-toggle-password="#senha" aria-label="Mostrar senha">
                  <i class="bi bi-eye"></i>
                </button>
              </div>
            </div>

            <div class="mb-3">
              <label for="confirmar" class="form-label">Confirmar nova senha</label>
              <div class="input-group password-group">
                <input type="password" class="form-control custom-input" id="confirmar" name="confirmar" minlength="6" required />
                <button type="button" class="btn btn-password-toggle" data-toggle-password="#confirmar" aria-label="Mostrar senha">
                  <i class="bi bi-eye"></i>
                </button>
              </div>
            </div>

            <div class="d-grid gap-3">
              <button type="submit" class="btn btn-primary btn-modern">Alterar senha</button>
              <a href="./login.php" class="btn btn-outline-light btn-modern-outline">Voltar ao login</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</main>
<?php renderFooterScripts(); ?>