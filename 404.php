<?php
declare(strict_types=1);

require_once __DIR__ . '/layout.php';

http_response_code(404);

renderHead('Página não encontrada', 'A página que você tentou acessar não foi encontrada.');
renderNavbar();
?>
<main class="auth-page">
  <div class="container section-space">
    <div class="empty-state">
      <i class="bi bi-exclamation-octagon-fill"></i>
      <h1>Erro 404</h1>
      <p class="text-secondary-custom">A página que você procurou não existe ou foi movida.</p>
      <a href="./index.php" class="btn btn-primary btn-modern mt-3">Voltar para o início</a>
    </div>
  </div>
</main>
<?php renderFooterScripts(); ?>