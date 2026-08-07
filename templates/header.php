<?php
require_once __DIR__ . '/../helpers.php';
initSession();
$base  = BASE_URL;
$nivel = userNivel();
$nome  = userName();
$page  = sanitizeGet('page', '');
$flash = flashGet();

// URLs públicas das logos oficiais CECAPE
$logoCecape = 'https://cecapescs.com.br/proj/cecape-palavras/assets/img/Logo-CECAPE.png';
$logoSeeduc = 'https://cecapescs.com.br/proj/cecape-palavras/assets/img/Logo-Prefeitura---SEEDUC.png';
// Fallback local (caso sem internet)
$logoLocalC = $base . '/assets/images/logo-cecape.png';
$logoLocalS = $base . '/assets/images/logo-seeduc.png';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<?php include __DIR__ . '/partials/head.php'; ?>
</head>
<body>

<nav class="navbar">

  <!-- ── Brand ─── -->
  <div class="navbar-brand">
    <div class="brand-logos">
      <img src="<?= $logoCecape ?>"
           onerror="this.src='<?= $logoLocalC ?>'"
           alt="CECAPE" class="brand-img">
      <div class="brand-divider"></div>
      <img src="<?= $logoSeeduc ?>"
           onerror="this.src='<?= $logoLocalS ?>'"
           alt="Prefeitura SCS" class="brand-img-sm">
    </div>
    <span class="brand-title">Estúdio MB</span>
  </div>

  <!-- ── Menu ─── -->
  <div class="navbar-menu">
    <?php if ($nivel === NIVEL_ADMIN || $nivel === NIVEL_ESTUDIO): ?>
    <a href="<?= $base ?>/index.php?page=dashboard" class="nav-link <?= $page==='dashboard'?'active':'' ?>">
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
      Painel
    </a>
    <?php endif; ?>

    <?php if (in_array($nivel, [NIVEL_ADMIN, NIVEL_FORMADOR])): ?>
    <a href="<?= $base ?>/index.php?page=reserva" class="nav-link <?= $page==='reserva'?'active':'' ?>">
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
      Nova Reserva
    </a>
    <?php endif; ?>

    <a href="<?= $base ?>/index.php?page=estudio" class="nav-link <?= $page==='estudio'?'active':'' ?>">
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="3"/></svg>
      Estúdio MB
    </a>

    <a href="<?= $base ?>/index.php?page=reservas" class="nav-link <?= $page==='reservas'?'active':'' ?>">
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
      Reservas
    </a>

    <?php if ($nivel === NIVEL_ADMIN): ?>
    <a href="<?= $base ?>/index.php?page=admin" class="nav-link <?= $page==='admin'?'active':'' ?>">
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      Admin
    </a>
    <?php endif; ?>
  </div>

  <!-- ── Actions ─── -->
  <div class="navbar-actions">
    <div class="user-badge">
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
      <?= $nome ?>
    </div>
    <a href="<?= $base ?>/index.php?page=usuario" class="btn btn-config" title="Configurações">
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
      Config.
    </a>
    <button class="btn btn-lock" onclick="lockScreen()">
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
      Bloquear
    </button>
    <a href="<?= $base ?>/index.php?page=logout" class="btn btn-exit" onclick="return confirmLogout(event)">
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
      Sair
    </a>
  </div>
</nav>

<main class="main-content">

<?php if ($flash): ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
  Swal.fire({
    icon: '<?= $flash['type'] === 'error' ? 'error' : 'success' ?>',
    title: <?= json_encode($flash['msg']) ?>,
    timer: 3500, timerProgressBar: true, showConfirmButton: false,
    toast: true, position: 'top-end'
  });
});
</script>
<?php endif; ?>
