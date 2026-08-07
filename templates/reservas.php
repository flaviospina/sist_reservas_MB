<?php
require_once __DIR__ . '/../helpers.php';
initSession();
requireLogin();

$pdo    = getConnection();
$nivel  = userNivel();
$erro   = null;

// ── Detectar colunas reais da tabela reservas ─────────────────
$colunas = [];
try {
    $cols = $pdo->query("SHOW COLUMNS FROM reservas")->fetchAll();
    foreach ($cols as $c) $colunas[] = $c['Field'];
} catch (PDOException $e) {
    $erro = "A tabela <strong>reservas</strong> não existe no banco de dados.<br>
             Execute o arquivo <code>database_tabelas_faltantes.sql</code> no phpMyAdmin.<br><br>
             <small>" . htmlspecialchars($e->getMessage()) . "</small>";
}

// ── Verificar colunas opcionais ───────────────────────────────
$temEstado     = in_array('estado',      $colunas);
$temMotivo     = in_array('motivo',      $colunas);
$temBriefing   = in_array('briefing_atividades', $colunas);
$temDataOp     = in_array('data_operacao', $colunas);
$temGravacao   = in_array('gravacao_concluida', $colunas);
$temProposta   = in_array('hora_proposta', $colunas);

// ── Filtros ───────────────────────────────────────────────────
$filtroEstado = sanitizeGet('estado');
$filtroSala   = sanitizeGet('sala');

$where  = ['1=1'];
$params = [];

if ($nivel === NIVEL_FORMADOR) {
    $where[] = 'r.usuario_id = ?';
    $params[] = (int)$_SESSION['user']['id'];
}
if ($filtroEstado && $temEstado) {
    $where[] = 'r.estado = ?';
    $params[] = $filtroEstado;
}
if ($filtroSala) {
    $where[] = 'r.sala = ?';
    $params[] = $filtroSala;
}

// ── Monta SELECT seguro com as colunas que existem ────────────
$selectExtras = '';
if ($temEstado)  $selectExtras .= ', r.estado';
if ($temMotivo)  $selectExtras .= ', r.motivo';
if ($temDataOp)  $selectExtras .= ', r.data_operacao';
if ($temBriefing) $selectExtras .= ', r.briefing_atividades, r.briefing_publico, r.briefing_modulos, r.briefing_outros';
if (in_array('material', $colunas)) $selectExtras .= ', r.material';
if (in_array('ambiente', $colunas)) $selectExtras .= ', r.ambiente';
if ($temGravacao) $selectExtras .= ', r.gravacao_concluida';
if ($temProposta) $selectExtras .= ', r.hora_proposta';

$reservas = [];
if (!$erro) {
    try {
        $sql = "SELECT r.id, r.usuario_id, r.sala, r.data, r.hora, r.curso
                       {$selectExtras},
                       u.nome AS professor, u.email AS email_prof
                  FROM reservas r
                  JOIN usuarios u ON u.id = r.usuario_id
                 WHERE " . implode(' AND ', $where) . "
                 ORDER BY r.data DESC, r.hora DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $reservas = $stmt->fetchAll();
    } catch (PDOException $e) {
        $erro = "Erro ao consultar reservas: <code>" . htmlspecialchars($e->getMessage()) . "</code>";
    }
}

// ── Salas disponíveis agrupadas por ambiente (para o filtro) ──
$salasPorAmbiente = [];
try {
    $temAmbiente = in_array('ambiente', $colunas);
    if ($temAmbiente) {
        $rows = $pdo->query(
            "SELECT DISTINCT sala, ambiente
               FROM reservas
              WHERE sala IS NOT NULL AND sala <> ''
              ORDER BY ambiente, sala"
        )->fetchAll();
    } else {
        $rows = $pdo->query(
            "SELECT DISTINCT sala FROM reservas
              WHERE sala IS NOT NULL AND sala <> ''
              ORDER BY sala"
        )->fetchAll();
    }
    foreach ($rows as $row) {
        $amb = isset($row['ambiente']) && $row['ambiente'] ? $row['ambiente'] : 'Outros';
        $salasPorAmbiente[$amb][] = $row['sala'];
    }
} catch (PDOException $e) {
    $salasPorAmbiente = [];
}

$token = csrfToken();
include __DIR__ . '/header.php';
?>
<div class="page-container">

  <div class="page-header-row">
    <div>
      <h1 class="page-title">Reservas de Estúdio</h1>
      <p class="page-sub"><?= $erro ? 'Erro ao carregar' : count($reservas) . ' registro(s) encontrado(s)' ?></p>
    </div>
    <?php if ($nivel !== NIVEL_ESTUDIO): ?>
    <a href="<?= BASE_URL ?>/index.php?page=reserva" class="btn-primary">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      Nova Reserva
    </a>
    <?php endif; ?>
  </div>

  <?php if ($erro): ?>
  <div class="alert-error">
    <strong>⚠️ Não foi possível carregar as reservas</strong><br>
    <?= $erro ?>
    <br><br>
    <a href="<?= BASE_URL ?>/diagnostico.php" class="btn-outline" target="_blank">🔍 Abrir Diagnóstico</a>
  </div>

  <?php else: ?>

  <!-- Filtros -->
  <form method="GET" action="<?= BASE_URL ?>/index.php" class="filter-bar">
    <input type="hidden" name="page" value="reservas">
    <div class="filter-row">
      <?php if ($temEstado): ?>
      <div class="filter-group">
        <label>Estado</label>
        <select name="estado" class="form-control form-select form-sm">
          <option value="">Todos</option>
          <option value="Pendente"  <?= $filtroEstado==='Pendente'?'selected':'' ?>>⏳ Pendente</option>
          <option value="Aceita"    <?= $filtroEstado==='Aceita'  ?'selected':'' ?>>✅ Aceita</option>
          <option value="Recusada"  <?= $filtroEstado==='Recusada'?'selected':'' ?>>❌ Recusada</option>
          <option value="Horario Proposto" <?= $filtroEstado==='Horario Proposto'?'selected':'' ?>>🕒 Horário Proposto</option>
        </select>
      </div>
      <?php endif; ?>
      <div class="filter-group">
        <label>Sala</label>
        <select name="sala" class="form-control form-select form-sm">
          <option value="">Todas</option>
          <?php if (!empty($salasPorAmbiente)): ?>
            <?php foreach ($salasPorAmbiente as $amb => $salas): ?>
            <optgroup label="<?= htmlspecialchars($amb) ?>">
              <?php foreach ($salas as $s): ?>
              <option value="<?= htmlspecialchars($s) ?>"
                      <?= $filtroSala === $s ? 'selected' : '' ?>>
                <?= htmlspecialchars($s) ?>
              </option>
              <?php endforeach; ?>
            </optgroup>
            <?php endforeach; ?>
          <?php else: ?>
            <option value="PodCast"     <?= str_contains($filtroSala,'PodCast')  ?'selected':'' ?>>Estúdio 1 – PodCast</option>
            <option value="EAD"         <?= str_contains($filtroSala,'EAD')      ?'selected':'' ?>>Estúdio 2 – EAD</option>
            <option value="Chroma Key"  <?= str_contains($filtroSala,'Chroma')   ?'selected':'' ?>>Estúdio 3 – Chroma Key</option>
          <?php endif; ?>
        </select>
      </div>
      <button type="submit" class="btn-outline">🔍 Filtrar</button>
      <a href="<?= BASE_URL ?>/index.php?page=reservas" class="btn-ghost">Limpar</a>
    </div>
  </form>

  <!-- Tabela -->
  <?php
    $colspan = 7 + ($temEstado ? 1 : 0) + ($temGravacao ? 1 : 0)
             + (in_array($nivel, [NIVEL_ADMIN, NIVEL_ESTUDIO]) ? 1 : 0);
  ?>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th></th>
          <th>ID</th>
          <th>Professor</th>
          <th>Data</th>
          <th>Hora</th>
          <th>Sala</th>
          <th>Curso</th>
          <?php if ($temEstado): ?><th>Estado</th><?php endif; ?>
          <?php if ($temGravacao): ?><th>Gravação</th><?php endif; ?>
          <?php if (in_array($nivel, [NIVEL_ADMIN, NIVEL_ESTUDIO])): ?><th>Ações</th><?php endif; ?>
        </tr>
      </thead>
      <tbody>
      <?php if (empty($reservas)): ?>
        <tr><td colspan="<?= $colspan ?>" class="empty-row">
          Nenhuma reserva encontrada.
          <?php if ($nivel === NIVEL_FORMADOR): ?>
          <br><small>Clique em "Nova Reserva" para fazer sua primeira solicitação.</small>
          <?php endif; ?>
        </td></tr>
      <?php else: ?>
      <?php foreach ($reservas as $r):
        $estado = $r['estado'] ?? 'Pendente';
        $estadoCls = match(strtolower($estado)) {
          'aceita'           => 'badge-green',
          'recusada'         => 'badge-red',
          'horario proposto' => 'badge-blue',
          default            => 'badge-yellow',
        };
        $estadoIcon = match(strtolower($estado)) {
          'aceita'           => '✅',
          'recusada'         => '❌',
          'horario proposto' => '🕒',
          default            => '⏳',
        };
        $horaProposta = $temProposta ? ($r['hora_proposta'] ?? null) : null;
        $gravacao     = $temGravacao ? $r['gravacao_concluida'] : null;
      ?>
        <tr>
          <td>
            <button class="btn-expand" onclick="toggleDetail(<?= $r['id'] ?>)">+</button>
          </td>
          <td class="text-muted" style="font-size:12px">#<?= $r['id'] ?></td>
          <td class="cell-school"><?= htmlspecialchars($r['professor']) ?></td>
          <td><?= dataBR($r['data']) ?></td>
          <td>
            <?= htmlspecialchars(substr($r['hora'], 0, 5)) ?>
            <?php if ($horaProposta && strtolower($estado) === 'horario proposto'): ?>
            <br><small style="color:#60a5fa" title="Horário proposto pela MB">→ <?= htmlspecialchars(substr($horaProposta, 0, 5)) ?></small>
            <?php endif; ?>
          </td>
          <td><span class="sala-tag"><?= htmlspecialchars($r['sala']) ?></span></td>
          <td class="curso-cell" title="<?= htmlspecialchars($r['curso'] ?? '') ?>"><?= htmlspecialchars($r['curso'] ?? '—') ?></td>
          <?php if ($temEstado): ?>
          <td><span class="badge <?= $estadoCls ?>"><?= $estadoIcon ?> <?= htmlspecialchars($estado === 'Horario Proposto' ? 'Horário Proposto' : $estado) ?></span></td>
          <?php endif; ?>
          <?php if ($temGravacao): ?>
          <td>
            <?php if ($gravacao === null || $gravacao === ''): ?>
            <span class="text-muted">—</span>
            <?php elseif ((int)$gravacao === 1): ?>
            <span class="badge badge-green">🎥 Concluída</span>
            <?php else: ?>
            <span class="badge badge-red">🎥 Não concluída</span>
            <?php endif; ?>
          </td>
          <?php endif; ?>
          <?php if (in_array($nivel, [NIVEL_ADMIN, NIVEL_ESTUDIO])): ?>
          <td class="action-cell">
            <button class="btn-icon" title="Aceitar" onclick="atualizarReserva(<?= $r['id'] ?>, 'aceitar')">✅</button>
            <button class="btn-icon" title="Recusar" onclick="pedirMotivo(<?= $r['id'] ?>)">❌</button>
            <button class="btn-icon" title="Propor outro horário" onclick="proporHorario(<?= $r['id'] ?>, '<?= htmlspecialchars(substr($r['hora'], 0, 5)) ?>')">🕒</button>
            <button class="btn-icon" title="Gravação concluída?" onclick="marcarGravacao(<?= $r['id'] ?>)">🎥</button>
            <?php if ($nivel === NIVEL_ADMIN): ?>
            <button class="btn-icon" title="Excluir" onclick="excluirReserva(<?= $r['id'] ?>)">🗑</button>
            <?php endif; ?>
          </td>
          <?php endif; ?>
        </tr>

        <!-- Linha de detalhe expandido -->
        <tr id="detail-<?= $r['id'] ?>" style="display:none;">
          <td colspan="<?= $colspan ?>">
            <div class="detail-box">
              <div class="detail-grid">
                <div><strong>E-mail:</strong> <?= htmlspecialchars($r['email_prof'] ?? '—') ?></div>
                <?php if ($temDataOp && !empty($r['data_operacao'])): ?>
                <div><strong>Entrada AutoriaSCS:</strong> <?= dataBR($r['data_operacao']) ?></div>
                <?php endif; ?>
                <?php if (!empty($r['ambiente'])): ?>
                <div><strong>Ambiente:</strong> <?= htmlspecialchars($r['ambiente']) ?></div>
                <?php endif; ?>
                <?php if ($temBriefing && !empty($r['briefing_modulos'])): ?>
                <div><strong>Módulos:</strong> <?= htmlspecialchars($r['briefing_modulos']) ?></div>
                <?php endif; ?>
                <?php if ($temBriefing && !empty($r['briefing_publico'])): ?>
                <div><strong>Público:</strong> <?= htmlspecialchars($r['briefing_publico']) ?></div>
                <?php endif; ?>
              </div>
              <?php if ($temBriefing && !empty($r['briefing_atividades'])): ?>
              <p><strong>Atividades:</strong> <?= nl2br(htmlspecialchars($r['briefing_atividades'])) ?></p>
              <?php endif; ?>
              <?php if (!empty($r['material'])): ?>
              <p><strong>Material Extra:</strong> <?= nl2br(htmlspecialchars($r['material'])) ?></p>
              <?php endif; ?>
              <?php if ($temBriefing && !empty($r['briefing_outros'])): ?>
              <p><strong>Obs.:</strong> <?= nl2br(htmlspecialchars($r['briefing_outros'])) ?></p>
              <?php endif; ?>
              <?php if ($temMotivo && !empty($r['motivo'])): ?>
              <p class="text-danger"><strong>Motivo da recusa:</strong> <?= nl2br(htmlspecialchars($r['motivo'])) ?></p>
              <?php endif; ?>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php endif; ?>
      </tbody>
    </table>
  </div>

  <?php endif; // fim erro ?>
</div>

<script>
const CSRF = <?= json_encode($token) ?>;
const BASE = '<?= BASE_URL ?>';

function toggleDetail(id) {
  const row = document.getElementById('detail-' + id);
  if (!row) return;
  const open = row.style.display !== 'none';
  row.style.display = open ? 'none' : 'table-row';
  // Troca o sinal do botão
  const btn = row.previousElementSibling?.querySelector('.btn-expand');
  if (btn) btn.textContent = open ? '+' : '−';
}

async function atualizarReserva(id, acao, motivo = '') {
  const icons = { aceitar:'✅', recusar:'❌' };
  const titles = { aceitar:'Aceitar reserva?', recusar:'Recusar reserva?' };
  const colors = { aceitar:'#10b981', recusar:'#ef4444' };

  const c = await Swal.fire({
    icon: acao === 'aceitar' ? 'question' : 'warning',
    title: titles[acao] || 'Confirmar?',
    showCancelButton: true,
    confirmButtonText: 'Confirmar',
    cancelButtonText: 'Cancelar',
    confirmButtonColor: colors[acao] || '#3b82f6',
    cancelButtonColor: '#374151',
    input: acao === 'recusar' ? 'textarea' : undefined,
    inputPlaceholder: 'Descreva o motivo da recusa…',
  });
  if (!c.isConfirmed) return;
  if (acao === 'recusar') motivo = c.value || '';

  Swal.fire({ title: 'Aguarde…', didOpen: () => Swal.showLoading(), allowOutsideClick: false });

  const fd = new FormData();
  fd.append('csrf_token', CSRF);
  fd.append('id', id);
  fd.append('acao', acao);
  fd.append('motivo', motivo);

  try {
    const res  = await fetch(BASE + '/index.php?page=acao-reserva', { method: 'POST', body: fd });
    const json = await res.json();
    Swal.fire({
      icon: json.sucesso ? 'success' : 'error',
      title: json.mensagem ?? 'Erro inesperado.',
      toast: true, position: 'top-end',
      timer: 3000, timerProgressBar: true, showConfirmButton: false
    }).then(() => json.sucesso && location.reload());
  } catch (e) {
    Swal.fire({ icon: 'error', title: 'Erro de conexão', text: e.message });
  }
}

async function pedirMotivo(id) {
  atualizarReserva(id, 'recusar');
}

// ── Propor outro horário (empresa MB) ─────────────────────────
async function proporHorario(id, horaAtual) {
  const c = await Swal.fire({
    icon: 'question',
    title: 'Propor outro horário',
    html: 'Horário solicitado pelo professor: <strong>' + horaAtual + '</strong><br><br>' +
          '<label style="font-size:14px">Novo horário proposto:</label><br>' +
          '<input type="time" id="swal-hora-proposta" class="swal2-input" style="width:auto">',
    showCancelButton: true,
    confirmButtonText: 'Enviar proposta',
    cancelButtonText: 'Cancelar',
    confirmButtonColor: '#2563eb',
    cancelButtonColor: '#374151',
    preConfirm: () => {
      const v = document.getElementById('swal-hora-proposta').value;
      if (!v) { Swal.showValidationMessage('Informe o horário proposto.'); return false; }
      return v;
    }
  });
  if (!c.isConfirmed) return;

  Swal.fire({ title: 'Enviando…', didOpen: () => Swal.showLoading(), allowOutsideClick: false });

  const fd = new FormData();
  fd.append('csrf_token', CSRF);
  fd.append('id', id);
  fd.append('acao', 'propor');
  fd.append('hora_proposta', c.value);

  try {
    const res  = await fetch(BASE + '/index.php?page=acao-reserva', { method: 'POST', body: fd });
    const json = await res.json();
    Swal.fire({
      icon: json.sucesso ? 'success' : 'error',
      title: json.mensagem ?? 'Erro inesperado.',
      toast: true, position: 'top-end',
      timer: 3000, timerProgressBar: true, showConfirmButton: false
    }).then(() => json.sucesso && location.reload());
  } catch (e) {
    Swal.fire({ icon: 'error', title: 'Erro de conexão', text: e.message });
  }
}

// ── Marcar gravação concluída / não concluída (empresa MB) ────
async function marcarGravacao(id) {
  const c = await Swal.fire({
    icon: 'question',
    title: 'A gravação foi concluída?',
    input: 'radio',
    inputOptions: { '1': '✔ Concluída', '0': '✖ Não concluída' },
    inputValidator: v => !v && 'Selecione uma opção.',
    showCancelButton: true,
    confirmButtonText: 'Salvar',
    cancelButtonText: 'Cancelar',
    confirmButtonColor: '#10b981',
    cancelButtonColor: '#374151',
  });
  if (!c.isConfirmed) return;

  Swal.fire({ title: 'Salvando…', didOpen: () => Swal.showLoading(), allowOutsideClick: false });

  const fd = new FormData();
  fd.append('csrf_token', CSRF);
  fd.append('id', id);
  fd.append('acao', 'gravacao');
  fd.append('valor', c.value);

  try {
    const res  = await fetch(BASE + '/index.php?page=acao-reserva', { method: 'POST', body: fd });
    const json = await res.json();
    Swal.fire({
      icon: json.sucesso ? 'success' : 'error',
      title: json.mensagem ?? 'Erro inesperado.',
      toast: true, position: 'top-end',
      timer: 3000, timerProgressBar: true, showConfirmButton: false
    }).then(() => json.sucesso && location.reload());
  } catch (e) {
    Swal.fire({ icon: 'error', title: 'Erro de conexão', text: e.message });
  }
}

async function excluirReserva(id) {
  const c = await Swal.fire({
    icon: 'warning',
    title: 'Excluir reserva #' + id + '?',
    text: 'Esta ação não pode ser desfeita.',
    showCancelButton: true,
    confirmButtonText: 'Excluir',
    cancelButtonText: 'Cancelar',
    confirmButtonColor: '#ef4444',
    cancelButtonColor: '#374151',
  });
  if (!c.isConfirmed) return;

  Swal.fire({ title: 'Excluindo…', didOpen: () => Swal.showLoading(), allowOutsideClick: false });
  const fd = new FormData();
  fd.append('csrf_token', CSRF);
  fd.append('id', id);
  fd.append('acao', 'excluir');

  try {
    const res  = await fetch(BASE + '/index.php?page=acao-reserva', { method: 'POST', body: fd });
    const json = await res.json();
    Swal.fire({
      icon: json.sucesso ? 'success' : 'error',
      title: json.mensagem ?? 'Erro.',
      toast: true, position: 'top-end',
      timer: 3000, timerProgressBar: true, showConfirmButton: false
    }).then(() => json.sucesso && location.reload());
  } catch(e) {
    Swal.fire({ icon: 'error', title: 'Erro de conexão' });
  }
}
</script>

<?php include __DIR__ . '/footer.php'; ?>