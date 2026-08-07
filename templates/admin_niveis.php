<?php
require_once __DIR__ . '/../helpers.php';
initSession();
requireNivel(NIVEL_ADMIN);

$pdo    = getConnection();
$niveis = $pdo->query("SELECT * FROM niveis_acesso ORDER BY id")->fetchAll();
$users  = $pdo->query("SELECT u.*, n.descricao AS nivel_nome FROM usuarios u LEFT JOIN niveis_acesso n ON n.id=u.nivel_acesso_id ORDER BY u.nome")->fetchAll();
$token  = csrfToken();

include __DIR__ . '/header.php';
?>
<div class="page-container">
  <div class="page-header">
    <h1 class="page-title">Administração</h1>
    <p class="page-sub">Gerencie níveis de acesso e usuários</p>
  </div>

  <!-- Níveis -->
  <div class="panel-card mb-4">
    <div class="panel-title">Níveis de Acesso</div>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>ID</th><th>Descrição</th><th>Ações</th></tr></thead>
        <tbody>
          <?php foreach ($niveis as $n): ?>
          <tr>
            <td><?= $n['id'] ?></td>
            <td>
              <input type="text" class="form-control form-inline" id="nivel-<?= $n['id'] ?>"
                     value="<?= htmlspecialchars($n['descricao']) ?>">
            </td>
            <td class="action-cell">
              <button class="btn-sm btn-info" onclick="salvarNivel(<?= $n['id'] ?>)">Salvar</button>
              <button class="btn-sm btn-danger" onclick="excluirNivel(<?= $n['id'] ?>)">Excluir</button>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div class="add-section">
      <div class="add-row">
        <input type="text" id="novo-nivel" class="form-control" placeholder="Novo nível de acesso…">
        <button class="btn-success" onclick="adicionarNivel()">+ Adicionar</button>
      </div>
    </div>
  </div>

  <!-- Usuários -->
  <div class="panel-card">
    <div class="panel-header-row">
      <div class="panel-title">Usuários</div>
      <button class="btn-primary" onclick="abrirModalUsuario()">+ Novo Usuário</button>
    </div>
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>ID</th><th>Nome</th><th>Username</th><th>E-mail</th><th>Nível</th><th>Status</th><th>Ações</th></tr></thead>
        <tbody>
          <?php foreach ($users as $u): ?>
          <tr>
            <td><?= $u['id'] ?></td>
            <td><?= htmlspecialchars($u['nome']) ?></td>
            <td><?= htmlspecialchars($u['username']) ?></td>
            <td><?= htmlspecialchars($u['email'] ?? '—') ?></td>
            <td><span class="badge badge-blue"><?= htmlspecialchars($u['nivel_nome'] ?? '?') ?></span></td>
            <td>
              <span class="badge <?= $u['pri_acesso']?'badge-green':'badge-yellow' ?>">
                <?= $u['pri_acesso'] ? 'Ativo' : '1º Acesso' ?>
              </span>
            </td>
            <td class="action-cell">
              <button class="btn-sm btn-info" onclick="editarUsuario(<?= htmlspecialchars(json_encode($u), ENT_QUOTES) ?>)">Editar</button>
              <button class="btn-sm btn-danger" onclick="excluirUsuario(<?= $u['id'] ?>)">Excluir</button>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal Usuário -->
<div id="modal-usuario" class="modal-overlay" style="display:none;">
  <div class="modal-box">
    <div class="modal-header">
      <h3 id="modal-titulo">Novo Usuário</h3>
      <button class="modal-close" onclick="fecharModal()">✕</button>
    </div>
    <input type="hidden" id="u-id">
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Nome</label>
        <input type="text" id="u-nome" class="form-control" placeholder="Nome completo">
      </div>
      <div class="form-group">
        <label class="form-label">Username</label>
        <input type="text" id="u-username" class="form-control" placeholder="usuario.login">
      </div>
    </div>
    <div class="form-group">
      <label class="form-label">E-mail</label>
      <input type="email" id="u-email" class="form-control" placeholder="email@exemplo.com">
    </div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Nível</label>
        <select id="u-nivel" class="form-control form-select">
          <?php foreach ($niveis as $n): ?>
          <option value="<?= $n['id'] ?>"><?= htmlspecialchars($n['descricao']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Senha <small>(deixe em branco para manter)</small></label>
        <input type="password" id="u-senha" class="form-control" placeholder="Nova senha" oninput="atualizarForcarTroca()">
      </div>
    </div>
    <div class="form-group" id="grupo-forcar-troca" style="display:none;">
      <label class="form-label" style="display:flex;align-items:center;gap:8px;font-weight:normal;cursor:pointer;">
        <input type="checkbox" id="u-forcar-troca" checked>
        Exigir troca de senha no próximo acesso (o usuário será redirecionado para a página de alteração de senha)
      </label>
    </div>
    <div class="modal-footer">
      <button class="btn-ghost" onclick="fecharModal()">Cancelar</button>
      <button class="btn-primary" onclick="salvarUsuario()">Salvar</button>
    </div>
  </div>
</div>

<script>
const CSRF = <?= json_encode($token) ?>;
const BASE = '<?= BASE_URL ?>';

async function post(url, data) {
  data.csrf_token = CSRF;
  const fd = new FormData();
  Object.entries(data).forEach(([k,v]) => fd.append(k, v));
  const res = await fetch(BASE + url, { method:'POST', body:fd });
  return res.json().catch(()=>null);
}

// Níveis
async function salvarNivel(id) {
  const desc = document.getElementById('nivel-'+id).value.trim();
  if (!desc) return;
  const r = await post('/actions/admin_nivel.php', {acao:'editar', id, descricao:desc});
  toast(r);
}
async function adicionarNivel() {
  const desc = document.getElementById('novo-nivel').value.trim();
  if (!desc) return;
  const r = await post('/actions/admin_nivel.php', {acao:'criar', descricao:desc});
  toast(r, true);
}
async function excluirNivel(id) {
  const c = await Swal.fire({ icon:'warning', title:'Excluir nível?', showCancelButton:true,
    confirmButtonText:'Excluir', confirmButtonColor:'#ef4444', cancelButtonColor:'#374151' });
  if (!c.isConfirmed) return;
  const r = await post('/actions/admin_nivel.php', {acao:'excluir', id});
  toast(r, true);
}

// Usuários
function abrirModalUsuario(u=null) {
  document.getElementById('u-id').value    = u?.id    ?? '';
  document.getElementById('u-nome').value  = u?.nome  ?? '';
  document.getElementById('u-username').value = u?.username ?? '';
  document.getElementById('u-email').value = u?.email ?? '';
  document.getElementById('u-nivel').value = u?.nivel_acesso_id ?? '';
  document.getElementById('u-senha').value = '';
  document.getElementById('u-forcar-troca').checked = true;
  document.getElementById('modal-titulo').textContent = u ? 'Editar Usuário' : 'Novo Usuário';
  document.getElementById('modal-usuario').style.display = 'flex';
  atualizarForcarTroca();
}
function atualizarForcarTroca() {
  const editando = !!document.getElementById('u-id').value;
  const temSenha = document.getElementById('u-senha').value.trim() !== '';
  document.getElementById('grupo-forcar-troca').style.display = (editando && temSenha) ? 'block' : 'none';
}
function editarUsuario(u) { abrirModalUsuario(u); }
function fecharModal() { document.getElementById('modal-usuario').style.display='none'; }

async function salvarUsuario() {
  const r = await post('/actions/admin_usuario.php', {
    acao:'salvar',
    id:       document.getElementById('u-id').value,
    nome:     document.getElementById('u-nome').value,
    username: document.getElementById('u-username').value,
    email:    document.getElementById('u-email').value,
    nivel_id: document.getElementById('u-nivel').value,
    senha:    document.getElementById('u-senha').value,
    forcar_troca: document.getElementById('u-forcar-troca').checked ? '1' : '0',
  });
  fecharModal();
  toast(r, true);
}
async function excluirUsuario(id) {
  const c = await Swal.fire({ icon:'warning', title:'Excluir usuário?', showCancelButton:true,
    confirmButtonText:'Excluir', confirmButtonColor:'#ef4444', cancelButtonColor:'#374151' });
  if (!c.isConfirmed) return;
  const r = await post('/actions/admin_usuario.php', {acao:'excluir', id});
  toast(r, true);
}

function toast(r, reload=false) {
  Swal.fire({ icon:r?.sucesso?'success':'error', title:r?.mensagem??'Erro.',
    toast:true, position:'top-end', timer:3000, timerProgressBar:true, showConfirmButton:false
  }).then(()=> reload && r?.sucesso && location.reload());
}
</script>

<?php include __DIR__ . '/footer.php'; ?>
