<?php
require_once __DIR__ . '/../helpers.php';
initSession();
requireNivel(NIVEL_ADMIN, NIVEL_FORMADOR);

$pageTitle = 'Nova Reserva';
$pageDesc  = 'Solicite uma reserva no Estúdio MB — CECAPE';

$pdo = getConnection();

// ── Tabelas opcionais — não quebra se não existirem ──────────
$cursos  = [];
$tipos   = [];
$escolas = [];

try {
    $cursos = $pdo->query(
        "SELECT id, nome FROM cursos WHERE ativo=1 ORDER BY nome"
    )->fetchAll();
} catch (PDOException $e) { /* tabela ainda não criada */ }

try {
    $tipos = $pdo->query(
        "SELECT id, descricao FROM tipos_ensino ORDER BY descricao"
    )->fetchAll();
} catch (PDOException $e) { /* tabela ainda não criada */ }

try {
    $escolas = $pdo->query(
        "SELECT id, nome FROM escolas WHERE ativo=1 ORDER BY nome"
    )->fetchAll();
} catch (PDOException $e) { /* tabela ainda não criada */ }

// Agrupar escolas por tipo (rede_ensino) se precisar filtrar depois
// Por ora listamos todas em ordem alfabética

// Pré-preenchimento vindo da página do Estúdio
$prefAmbiente = sanitizeGet('amb');
$prefSala     = sanitizeGet('sala');

include __DIR__ . '/header.php';
?>

<div class="page-container">
  <div class="page-header">
    <h1 class="page-title">Nova Reserva</h1>
    <p class="page-sub">Solicite um horário — preencha conforme o tipo de ambiente</p>
  </div>

  <div class="form-card" style="max-width:860px">
    <form action="<?= BASE_URL ?>/index.php?page=salvar-reserva"
          method="POST" id="form-reserva">
      <?php csrfField() ?>

      <!-- ═══════════════════════════════════════════════════
           SEÇÃO 1 — Informações Básicas (sempre visível)
      ═══════════════════════════════════════════════════ -->
      <div class="form-section">
        <div class="form-section-title">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          Informações Básicas
        </div>

        <!-- Formador (readonly) -->
        <div class="form-group">
          <label class="form-label">Formador</label>
          <input type="text" class="form-control" value="<?= userName() ?>" readonly>
        </div>

        <!-- ── AMBIENTE ── sempre visível ─────────────────── -->
        <div class="form-group">
          <label class="form-label">Ambiente <span class="req">*</span></label>
          <select name="ambiente" id="sel-ambiente" class="form-control form-select"
                  required onchange="onAmbienteChange()">
            <option value="">— Selecione o ambiente —</option>
            <option value="Estúdios da Empresa MB" <?= $prefAmbiente === 'Estúdios da Empresa MB' ? 'selected' : '' ?>>🎬 Estúdios da Empresa MB</option>
            <option value="Área Interna"           <?= $prefAmbiente === 'Área Interna'           ? 'selected' : '' ?>>🏢 Área Interna</option>
            <option value="Área Externa"           <?= $prefAmbiente === 'Área Externa'           ? 'selected' : '' ?>>🌐 Área Externa</option>
          </select>
        </div>

        <!-- ── SALA (apenas Estúdio MB) ──────────────────── -->
        <div class="form-group campo-mb" id="wrap-sala" style="display:none">
          <label class="form-label">Sala <span class="req">*</span></label>
          <select name="sala" id="sel-sala" class="form-control form-select" disabled>
            <option value="">— Selecione a sala —</option>
            <option value="Estúdio 1 - PodCast"  <?= $prefSala === 'Estúdio 1 - PodCast'  ? 'selected' : '' ?>>🎙 Estúdio 1 – PodCast</option>
            <option value="Estúdio 2 - EAD"       <?= $prefSala === 'Estúdio 2 - EAD'       ? 'selected' : '' ?>>🎓 Estúdio 2 – EAD</option>
            <option value="Estúdio 3 - Chroma Key"<?= $prefSala === 'Estúdio 3 - Chroma Key'? 'selected' : '' ?>>🟩 Estúdio 3 – Chroma Key</option>
          </select>
          <p class="field-hint">Estúdio Podcast • Videoaulas EAD • Chroma Key</p>
        </div>

        <!-- ── UNIDADE ESCOLAR (Área Interna / Externa) ──── -->
        <div class="form-group campo-escola" id="wrap-escola" style="display:none">
          <label class="form-label">Unidade Escolar <span class="req">*</span></label>
          <select name="escola_id" id="sel-escola" class="form-control form-select" disabled>
            <option value="">— Selecione uma escola —</option>
            <?php foreach ($escolas as $e): ?>
            <option value="<?= $e['id'] ?>"><?= htmlspecialchars($e['nome']) ?></option>
            <?php endforeach; ?>
            <?php if (empty($escolas)): ?>
            <option value="" disabled>Nenhuma escola cadastrada</option>
            <?php endif; ?>
          </select>
          <?php if (empty($escolas)): ?>
          <p class="field-hint field-hint-warn">⚠ A tabela <code>escolas</code> está vazia ou não existe.</p>
          <?php endif; ?>
        </div>

        <!-- ── DATA e HORA (sempre visíveis) ─────────────── -->
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Data <span class="req">*</span></label>
            <input type="date" name="data" id="inp-data" class="form-control"
                   required min="<?= date('Y-m-d') ?>">
          </div>
          <div class="form-group">
            <label class="form-label">Hora <span class="req">*</span></label>
            <input type="time" name="hora" class="form-control" required>
          </div>
        </div>
      </div><!-- /seção 1 -->

      <!-- ═══════════════════════════════════════════════════
           SEÇÃO 2 — Curso (sempre visível)
      ═══════════════════════════════════════════════════ -->
      <div class="form-section">
        <div class="form-section-title">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
          Curso
        </div>

        <div class="form-row">
          <div class="form-group" style="flex:3">
            <label class="form-label">Nome do Curso <span class="req">*</span></label>
            <?php if (!empty($cursos)): ?>
            <select name="curso" id="sel-curso" class="form-control form-select" required
                    onchange="toggleCursoLivre()">
              <option value="">— Selecione um curso —</option>
              <option value="__livre__">✏️ Digitar manualmente</option>
              <?php foreach ($cursos as $c): ?>
              <option value="<?= htmlspecialchars($c['nome']) ?>"><?= htmlspecialchars($c['nome']) ?></option>
              <?php endforeach; ?>
            </select>
            <?php else: ?>
            <input type="text" name="curso" class="form-control" required
                   placeholder="Nome do curso">
            <?php endif; ?>
          </div>

          <?php if (!empty($cursos)): ?>
          <div class="form-group" style="flex:3" id="wrap-curso-livre" hidden>
            <label class="form-label">Nome do curso (manual)</label>
            <input type="text" id="inp-curso-livre" class="form-control"
                   placeholder="Digite o nome do curso">
          </div>
          <input type="hidden" name="curso_final" id="curso-final">
          <?php endif; ?>

          <div class="form-group">
            <label class="form-label">Entrada na AutoriaSCS</label>
            <input type="date" name="data_operacao" class="form-control">
          </div>
        </div>
      </div><!-- /seção 2 -->

      <!-- ═══════════════════════════════════════════════════
           SEÇÃO 3 — Briefing (sempre visível)
      ═══════════════════════════════════════════════════ -->
      <div class="form-section" id="wrap-secao-mb">
        <div class="form-section-title">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="3"/></svg>
          Briefing — O que será feito durante a gravação
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Quantidade de Módulos</label>
            <input type="number" name="briefing_modulos" id="inp-modulos"
                   class="form-control" min="1" placeholder="0" required>
          </div>
          <div class="form-group">
            <label class="form-label">Tipo / Público-Alvo</label>
            <?php if (!empty($tipos)): ?>
            <select name="briefing_publico" id="sel-tipo"
                    class="form-control form-select" required>
              <option value="">— Selecione —</option>
              <?php foreach ($tipos as $t): ?>
              <option value="<?= htmlspecialchars($t['descricao']) ?>">
                <?= htmlspecialchars($t['descricao']) ?>
              </option>
              <?php endforeach; ?>
            </select>
            <?php else: ?>
            <input type="text" name="briefing_publico" id="inp-publico"
                   class="form-control" placeholder="Ex: Professores do EF" >
            <?php endif; ?>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Descrição das Atividades</label>
          <textarea name="briefing_atividades" id="ta-atividades"
                    class="form-control textarea" rows="4"
                    placeholder="Descreva as atividades previstas na gravação…" required></textarea>
        </div>
      </div><!-- /seção 3 (briefing) -->

      <!-- ═══════════════════════════════════════════════════
           SEÇÃO 4 — Material e Observações (sempre visível)
      ═══════════════════════════════════════════════════ -->
      <div class="form-section">
        <div class="form-section-title">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
          Material e Observações
        </div>

        <div class="form-group">
          <label class="form-label">Material Extra Necessário</label>
          <textarea name="material" class="form-control textarea" rows="3"
                    placeholder="Equipamentos, materiais ou recursos adicionais…" required></textarea>
        </div>
        <div class="form-group">
          <label class="form-label">Observações Adicionais</label>
          <textarea name="briefing_outros" class="form-control textarea" rows="3"
                    placeholder="Qualquer outra informação relevante…" required></textarea>
        </div>
      </div><!-- /seção 4 -->

      <!-- ── Ações ─────────────────────────────────────── -->
      <div class="form-actions">
        <button type="submit" class="btn-action btn-lg" id="btn-reservar">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
               stroke="currentColor" stroke-width="2">
            <rect x="3" y="4" width="18" height="18" rx="2"/>
            <line x1="16" y1="2" x2="16" y2="6"/>
            <line x1="8"  y1="2" x2="8"  y2="6"/>
            <line x1="3"  y1="10" x2="21" y2="10"/>
          </svg>
          Solicitar Reserva
        </button>
        <a href="<?= BASE_URL ?>/index.php?page=reservas" class="btn-ghost">
          Ver minhas reservas
        </a>
      </div>

    </form>
  </div><!-- /.form-card -->
</div><!-- /.page-container -->

<script>
/* ══════════════════════════════════════════════════════════════
   Lógica de campos dinâmicos por ambiente
══════════════════════════════════════════════════════════════ */

// Mapeia quais grupos de campos pertencem a cada ambiente
var CAMPOS = {
  MB:     ['wrap-sala'],
  ESCOLA: ['wrap-escola'],
};

// Inputs/selects dentro das seções controladas
var INPUTS_MB     = ['sel-sala'];
var INPUTS_ESCOLA = ['sel-escola'];

function onAmbienteChange() {
  var val = document.getElementById('sel-ambiente').value;

  var isMB     = (val === 'Estúdios da Empresa MB');
  var isEscola = (val === 'Área Interna' || val === 'Área Externa');

  // ── Mostrar/ocultar blocos ──────────────────────────────
  toggleBloco('wrap-sala',   isMB);
  toggleBloco('wrap-escola', isEscola);

  // ── Habilitar/desabilitar inputs (required + acessibilidade)
  setInputsActive(INPUTS_MB,     isMB);
  setInputsActive(INPUTS_ESCOLA, isEscola);

  // Required condicional
  setRequired('sel-sala',   isMB);
  setRequired('sel-escola', isEscola);
}

function toggleBloco(id, show) {
  var el = document.getElementById(id);
  if (!el) return;
  el.style.display     = show ? '' : 'none';
  el.style.opacity     = show ? '1' : '0';
  el.style.transition  = 'opacity .25s';
  if (show) setTimeout(function(){ if(el) el.style.opacity='1'; }, 10);
}

function setInputsActive(ids, active) {
  ids.forEach(function(id) {
    var el = document.getElementById(id);
    if (!el) return;
    el.disabled = !active;
    if (!active) el.value = (el.tagName === 'SELECT') ? '' : '';
  });
}

function setRequired(id, required) {
  var el = document.getElementById(id);
  if (!el) return;
  if (required) el.setAttribute('required', '');
  else          el.removeAttribute('required');
}

/* ── Curso manual ──────────────────────────────────────────── */
function toggleCursoLivre() {
  var sel  = document.getElementById('sel-curso');
  var wrap = document.getElementById('wrap-curso-livre');
  if (wrap) wrap.hidden = (sel.value !== '__livre__');
}

/* ── Submit ────────────────────────────────────────────────── */
document.getElementById('form-reserva').addEventListener('submit', function(e) {

  function alerta(titulo, texto, foco) {
    e.preventDefault();
    Swal.fire({ icon:'warning', title: titulo, text: texto,
      background:'#0f2044', color:'#e8edf5', confirmButtonColor:'#1d4ed8' });
    if (foco) { var el = document.getElementById(foco); if (el) { el.focus(); el.style.borderColor='#f97316'; setTimeout(function(){ el.style.borderColor=''; }, 2000); } }
  }

  // 1. Ambiente
  var amb = document.getElementById('sel-ambiente').value;
  if (!amb) { alerta('Selecione o Ambiente', 'Escolha o tipo de ambiente antes de continuar.', 'sel-ambiente'); return; }

  // 2. Sala (MB) ou Escola (Interna/Externa)
  if (amb === 'Estúdios da Empresa MB') {
    if (!document.getElementById('sel-sala').value) { alerta('Selecione a Sala', 'Escolha qual estúdio deseja reservar.', 'sel-sala'); return; }
  }
  if (amb === 'Área Interna' || amb === 'Área Externa') {
    if (!document.getElementById('sel-escola').value) { alerta('Selecione a Unidade Escolar', 'Informe a escola para esta reserva.', 'sel-escola'); return; }
  }

  // 3. Data
  var data = document.getElementById('inp-data').value;
  if (!data) { alerta('Data obrigatória', 'Informe a data da gravação.', 'inp-data'); return; }

  // 4. Hora
  var hora = document.querySelector('[name="hora"]').value;
  if (!hora) { alerta('Hora obrigatória', 'Informe o horário da gravação.', null); return; }

  // 5. Curso
  var selCurso  = document.getElementById('sel-curso');
  var inpCurso  = document.querySelector('[name="curso"]');
  var finalEl   = document.getElementById('curso-final');
  var livreinp  = document.getElementById('inp-curso-livre');

  if (selCurso && finalEl) {
    // modo select
    if (selCurso.value === '__livre__') {
      if (!livreinp || !livreinp.value.trim()) { alerta('Informe o nome do curso', 'Digite o nome do curso no campo manual.', null); return; }
      finalEl.value = livreinp.value.trim();
    } else {
      if (!selCurso.value) { alerta('Selecione um curso', 'Escolha o curso na lista ou selecione "Digitar manualmente".', 'sel-curso'); return; }
      finalEl.value = selCurso.value;
    }
    selCurso.removeAttribute('name');
  } else if (inpCurso) {
    // modo input livre direto
    if (!inpCurso.value.trim()) { alerta('Nome do curso obrigatório', 'Informe o nome do curso.', null); return; }
  }

  // Feedback visual de envio
  var btn = document.getElementById('btn-reservar');
  if (btn) { btn.disabled = true; btn.innerHTML = '<span class="spin"></span> Enviando…'; }
});

/* Estado inicial: dispara lógica de campos conforme ambiente já selecionado */
onAmbienteChange();
</script>

<?php include __DIR__ . '/footer.php'; ?>