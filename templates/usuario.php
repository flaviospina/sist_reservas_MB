<?php
require_once __DIR__ . '/../helpers.php';
initSession();
requireLogin();
$user = $_SESSION['user'];
$token = csrfToken();
include __DIR__ . '/header.php';
?>
<div class="page-container">
  <div class="page-header">
    <h1 class="page-title">Configurações do Usuário</h1>
  </div>
  <div class="form-card">
    <form id="form-usuario">
      <?php csrfField() ?>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Nome</label>
          <input type="text" id="u-nome" class="form-control" value="<?= htmlspecialchars($user['nome']) ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">E-mail</label>
          <input type="email" id="u-email" class="form-control" value="<?= htmlspecialchars($user['email'] ?? '') ?>">
        </div>
      </div>
      <div class="form-actions">
        <button type="button" class="btn-primary" onclick="salvarPerfil()">💾 Salvar Alterações</button>
      </div>
    </form>
    <hr class="divider">
    <h3 class="section-sub">Alterar Senha</h3>
    <a href="<?= BASE_URL ?>/index.php?page=alterar-senha" class="btn-outline">🔑 Alterar senha</a>
  </div>
</div>
<script>
async function salvarPerfil() {
  const fd = new FormData();
  fd.append('csrf_token', <?= json_encode($token) ?>);
  fd.append('nome', document.getElementById('u-nome').value);
  fd.append('email', document.getElementById('u-email').value);
  const res = await fetch('<?= BASE_URL ?>/actions/salvar_perfil.php', {method:'POST',body:fd});
  const json = await res.json().catch(()=>null);
  Swal.fire({ icon:json?.sucesso?'success':'error', title:json?.mensagem??'Erro.',
    toast:true, position:'top-end', timer:3000, timerProgressBar:true, showConfirmButton:false });
}
</script>
<?php include __DIR__ . '/footer.php'; ?>
