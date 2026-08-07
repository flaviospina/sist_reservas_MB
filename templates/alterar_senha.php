<?php
require_once __DIR__ . '/../helpers.php';
initSession();
$firstLogin = !empty($_SESSION['first_login_id']);
if (!$firstLogin) requireLogin();
$error   = sanitizeGet('error');
$success = sanitizeGet('success');
include __DIR__ . '/header.php';
?>
<div class="page-container">
  <div class="form-card" style="max-width:500px">
    <h1 class="page-title"><?= $firstLogin ? '🔑 Defina sua senha' : 'Alterar Senha' ?></h1>
    <?php if ($firstLogin): ?>
    <div class="alert-info">Este é seu primeiro acesso. Defina uma senha segura para continuar.</div>
    <?php endif; ?>
    <form action="<?= BASE_URL ?>/index.php?page=processa-senha" method="POST">
      <?php csrfField() ?>
      <?php if (!$firstLogin): ?>
      <div class="form-group">
        <label class="form-label">Senha Atual</label>
        <input type="password" name="senha_atual" class="form-control" required autocomplete="current-password">
      </div>
      <?php endif; ?>
      <div class="form-group">
        <label class="form-label">Nova Senha</label>
        <input type="password" name="nova_senha" class="form-control" required minlength="6" autocomplete="new-password">
      </div>
      <div class="form-group">
        <label class="form-label">Confirmar Nova Senha</label>
        <input type="password" name="confirma" class="form-control" required minlength="6" autocomplete="new-password">
      </div>
      <div class="form-actions">
        <button type="submit" class="btn-primary btn-lg">Salvar Senha</button>
        <?php if (!$firstLogin): ?>
        <a href="<?= BASE_URL ?>/index.php?page=usuario" class="btn-ghost">Cancelar</a>
        <?php endif; ?>
      </div>
    </form>
  </div>
</div>
<?php if ($error): ?>
<script>
Swal.fire({ icon:'error', title:<?= json_encode($error) ?>, confirmButtonColor:'#ef4444' });
</script>
<?php endif; ?>
<?php if ($success): ?>
<script>
Swal.fire({ icon:'success', title:'Senha alterada!', timer:2500, showConfirmButton:false })
  .then(()=> window.location.href='<?= BASE_URL ?>/index.php?page=dashboard');
</script>
<?php endif; ?>
<?php include __DIR__ . '/footer.php'; ?>
