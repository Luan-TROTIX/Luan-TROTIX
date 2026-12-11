<?php
declare(strict_types=1);

require_once __DIR__ . '/layout.php';

renderHead('Sobre', 'Conheça a proposta da TROTIX e os objetivos da plataforma.');
renderNavbar('sobre');
renderFlash();
?>
<main>
  <section class="page-hero section-space">
    <div class="container text-center">
      <span class="eyebrow">Conheça a TROTIX</span>
      <h1 class="fw-bold mt-3">Uma plataforma pensada para ensinar de verdade</h1>
      <p class="text-secondary-custom page-hero-text mx-auto">
        A TROTIX nasceu para tornar o aprendizado de informática mais claro, moderno e profissional, aproximando pessoas da tecnologia de forma prática.
      </p>
    </div>
  </section>

  <section class="section-space pt-0">
    <div class="container">
      <div class="row g-4">
        <div class="col-md-4">
          <div class="feature-card h-100">
            <div class="feature-icon"><i class="bi bi-bullseye"></i></div>
            <h3>Missão</h3>
            <p>Simplificar o ensino de informática com uma experiência acessível, bonita e organizada.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="feature-card h-100">
            <div class="feature-icon"><i class="bi bi-people-fill"></i></div>
            <h3>Para quem é</h3>
            <p>Para iniciantes, estudantes e pessoas que querem crescer na área de tecnologia.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="feature-card h-100">
            <div class="feature-icon"><i class="bi bi-stars"></i></div>
            <h3>Proposta</h3>
            <p>Ensinar com objetividade, boa organização visual e foco em prática.</p>
          </div>
        </div>
      </div>

      <div class="content-panel mt-5">
        <div class="row g-4 align-items-center">
          <div class="col-lg-6">
            <h2 class="fw-bold mb-3">O que evoluiu nesta nova versão?</h2>
            <p class="text-secondary-custom">
              Agora a plataforma tem páginas públicas e privadas bem separadas, autenticação mais robusta,
              edição de perfil, cursos dinâmicos vindos do banco e painel administrativo.
            </p>
            <p class="text-secondary-custom mb-0">
              O foco é deixar o projeto com cara de sistema real, e não apenas de site estático.
            </p>
          </div>

          <div class="col-lg-6">
            <div class="row g-3">
              <div class="col-sm-6"><div class="stat-card"><h3>Clareza</h3><p class="mb-0">Estrutura de arquivos melhor organizada.</p></div></div>
              <div class="col-sm-6"><div class="stat-card"><h3>Segurança</h3><p class="mb-0">Formulários com CSRF e sessão endurecida.</p></div></div>
              <div class="col-sm-6"><div class="stat-card"><h3>Gestão</h3><p class="mb-0">Cursos podem ser gerenciados pelo admin.</p></div></div>
              <div class="col-sm-6"><div class="stat-card"><h3>Experiência</h3><p class="mb-0">Mensagens e fluxos mais claros para o usuário.</p></div></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>
<?php renderFooterScripts(); ?>