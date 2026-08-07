<?php
require_once __DIR__ . '/../helpers.php';
initSession();
if (!empty($_SESSION['user'])) redirect('dashboard');
$pageTitle = 'Acesso Restrito';
$pageDesc  = 'Login no Sistema de Reservas de Estúdio MB — CECAPE Dra. Zilda Arns';
$error = sanitizeGet('error');
$base  = BASE_URL;
$logoCecape = 'https://cecapescs.com.br/proj/cecape-palavras/assets/img/Logo-CECAPE.png';
$logoSeeduc = 'https://cecapescs.com.br/proj/cecape-palavras/assets/img/Logo-Prefeitura---SEEDUC.png';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<?php include __DIR__ . '/partials/head.php'; ?>
</head>
<body class="login-page">

  <div class="login-bg"><div class="login-bg-overlay"></div></div>

  <nav class="navbar login-navbar">
    <div class="navbar-brand">
      <div class="brand-logos">
        <img src="<?= $logoCecape ?>" onerror="this.src='<?= $base ?>/assets/images/logo-cecape.png'" alt="CECAPE" class="brand-img">
        <div class="brand-divider"></div>
        <img src="<?= $logoSeeduc ?>" onerror="this.src='<?= $base ?>/assets/images/logo-seeduc.png'" alt="Prefeitura SCS" class="brand-img-sm">
      </div>
    </div>
    <div style="font-size:11px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:rgba(255,255,255,.35)">
      SISTEMA DE RESERVAS
    </div>
  </nav>

  <div class="login-center">
    <div class="login-card">

      <div class="login-logo-row">
        <img src="<?= $logoCecape ?>" onerror="this.src='<?= $base ?>/assets/images/logo-cecape.png'" alt="CECAPE" class="login-logo">
        <div class="login-logo-divider"></div>
        <img src="<?= $logoSeeduc ?>" onerror="this.src='<?= $base ?>/assets/images/logo-seeduc.png'" alt="Prefeitura SCS" class="login-logo">
      </div>

      <h2 class="login-title">Acesso ao Sistema<br>Reservas Estúdio MB</h2>
      <p class="login-subtitle">Entre com suas credenciais para continuar.</p>

      <form action="<?= $base ?>/index.php?page=check-login" method="POST" id="login-form">
        <?php csrfField() ?>

        <div class="form-group">
          <label class="form-label">Usuário</label>
          <input type="text" name="username" class="form-control" placeholder="seu.usuario" autocomplete="username" required autofocus>
        </div>

        <div class="form-group">
          <label class="form-label">Senha</label>
          <div class="input-pw-wrap">
            <input type="password" name="password" id="pw" class="form-control" placeholder="••••••••" autocomplete="current-password" required>
            <button type="button" class="pw-toggle" onclick="togglePw()" title="Mostrar/ocultar senha">👁</button>
          </div>
        </div>

        <!-- Aceite LGPD -->
        <label class="lgpd-check-wrap" for="aceite-lgpd">
          <input type="checkbox" id="aceite-lgpd" class="lgpd-checkbox" required>
          <span class="lgpd-check-label">
            Li e concordo com a
            <button type="button" class="lgpd-link-inline" onclick="lgpdOpen(); event.stopPropagation()">Política de Privacidade</button>
            deste sistema, conforme a <strong>LGPD — Lei nº 13.709/2018</strong>.
          </span>
        </label>

        <button type="submit" class="btn-login" id="btn-login" disabled>
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
          Entrar
        </button>
      </form>
    </div>
  </div>

  <footer class="login-footer">
    <div class="login-footer-inner">
      <span>CECAPE © <?= date('Y') ?> — SISTEMA DE RESERVAS DE ESTÚDIO</span>
      <span class="sep">|</span>
      <a href="mailto:suporte.cecape@scseduca.com.br">suporte.cecape@scseduca.com.br</a>
      <span class="sep">|</span>
      <button onclick="lgpdOpen()" class="lgpd-footer-link">Política de Privacidade</button>
    </div>
  </footer>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php include __DIR__ . '/partials/lgpd_modal.php'; ?>
<script>
// No login, remover o banner (não faz sentido antes de logar)
document.addEventListener('DOMContentLoaded', function() {
  var b = document.getElementById('lgpd-banner');
  if (b) b.remove();
});

// Habilita botão apenas com checkbox marcado
var chk = document.getElementById('aceite-lgpd');
var btn = document.getElementById('btn-login');
function syncBtn() {
  btn.disabled      = !chk.checked;
  btn.style.opacity = chk.checked ? '1' : '0.4';
}
chk.addEventListener('change', syncBtn);
syncBtn();

function togglePw() {
  var el = document.getElementById('pw');
  el.type = el.type === 'password' ? 'text' : 'password';
}

document.getElementById('login-form').addEventListener('submit', function(e) {
  if (!chk.checked) {
    e.preventDefault();
    Swal.fire({
      icon: 'warning',
      title: 'Aceite necessário',
      text: 'Você precisa aceitar a Política de Privacidade para acessar o sistema.',
      background: '#0f2044',
      color: '#e8edf5',
      confirmButtonColor: '#1d4ed8',
      confirmButtonText: 'Entendi',
      borderRadius: '14px',
    });
    return;
  }
  btn.disabled = true;
  btn.innerHTML = '<span class="spin"></span> Verificando…';
});

<?php if ($error): ?>
document.addEventListener('DOMContentLoaded', function() {
  Swal.fire({
    icon: 'error', title: 'Acesso negado',
    text: <?= json_encode($error) ?>,
    background: '#0f2044', color: '#e8edf5',
    confirmButtonColor: '#ef4444',
  });
});
<?php endif; ?>
</script>
</body>
</html>
