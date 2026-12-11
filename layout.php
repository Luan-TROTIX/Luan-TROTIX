<?php
declare(strict_types=1);

/**
 * Componentes reutilizáveis de layout.
 */

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/csrf.php';

function renderHead(string $titulo, string $descricao = ''): void
{
    $descricaoFinal = $descricao !== '' ? $descricao : 'Plataforma de tecnologia, cursos e evolução profissional.';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="<?php echo e($descricaoFinal); ?>" />
  <title><?php echo e($titulo); ?> | <?php echo e(APP_NAME); ?></title>
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect rx='14' width='64' height='64' fill='%236d7cff'/%3E%3Ctext x='50%25' y='54%25' text-anchor='middle' fill='white' font-size='34' font-family='Arial' font-weight='700'%3ET%3C/text%3E%3C/svg%3E">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  <link rel="stylesheet" href="style.css" />
</head>
<body>
<?php
}

function renderNavbar(string $paginaAtual = ''): void
{
    $logado = usuarioLogado();
    $admin = usuarioEhAdmin();
?>
<nav class="navbar navbar-expand-lg navbar-dark site-navbar sticky-top">
  <div class="container">
    <a class="navbar-brand brand-logo" href="./index.php">
      <span class="brand-mark">T</span>
      <span><?php echo e(APP_NAME); ?></span>
    </a>

    <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Alternar navegação">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNavbar">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
        <li class="nav-item"><a class="nav-link<?php echo $paginaAtual === 'inicio' ? ' active' : ''; ?>" href="./index.php">Início</a></li>
        <li class="nav-item"><a class="nav-link<?php echo $paginaAtual === 'sobre' ? ' active' : ''; ?>" href="./sobre.php">Sobre</a></li>
        <li class="nav-item"><a class="nav-link<?php echo $paginaAtual === 'cursos' ? ' active' : ''; ?>" href="./produto.php">Cursos</a></li>

        <?php if ($logado): ?>
          <?php if ($admin): ?>
            <li class="nav-item"><a class="nav-link<?php echo $paginaAtual === 'admin' ? ' active' : ''; ?>" href="./admin.php">Admin</a></li>
          <?php endif; ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle<?php echo in_array($paginaAtual, ['area', 'perfil'], true) ? ' active' : ''; ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <?php echo nomeUsuarioLogado(); ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-dark dropdown-custom">
              <li><a class="dropdown-item<?php echo $paginaAtual === 'area' ? ' active' : ''; ?>" href="./area_aluno.php">Área do aluno</a></li>
              <li><a class="dropdown-item<?php echo $paginaAtual === 'perfil' ? ' active' : ''; ?>" href="./editar_perfil.php">Editar perfil</a></li>
              <li><a class="dropdown-item" href="./logout.php">Sair</a></li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle<?php echo in_array($paginaAtual, ['login', 'cadastro'], true) ? ' active' : ''; ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Conta
            </a>
            <ul class="dropdown-menu dropdown-menu-dark dropdown-custom">
              <li><a class="dropdown-item<?php echo $paginaAtual === 'login' ? ' active' : ''; ?>" href="./login.php">Entrar</a></li>
              <li><a class="dropdown-item<?php echo $paginaAtual === 'cadastro' ? ' active' : ''; ?>" href="./cadastro.php">Cadastrar</a></li>
            </ul>
          </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<?php
}

function renderFlash(): void
{
    $flash = flashMensagem();
    if (!$flash) {
        return;
    }
?>
<div class="container pt-4">
  <div class="alert <?php echo e(classeMensagem((string) $flash['tipo'])); ?> alert-dismissible fade show" role="alert">
    <?php echo e((string) $flash['mensagem']); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
  </div>
</div>
<?php
}

function renderFooterScripts(): void
{
?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="script.js"></script>
</body>
</html>
<?php
}
?>