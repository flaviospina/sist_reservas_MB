<?php
require_once __DIR__ . '/../helpers.php';
initSession();
requireNivel(NIVEL_ADMIN, NIVEL_ESTUDIO);

$pdo = getConnection();

// ── Totais gerais ─────────────────────────────────────────────
$total  = (int)$pdo->query("SELECT COUNT(*) FROM reservas")->fetchColumn();
$noMes  = (int)$pdo->query(
    "SELECT COUNT(*) FROM reservas WHERE MONTH(data)=MONTH(NOW()) AND YEAR(data)=YEAR(NOW())"
)->fetchColumn();

// ── Por estado ────────────────────────────────────────────────
$estados = array('Pendente' => 0, 'Aceita' => 0, 'Recusada' => 0);
try {
    $rows = $pdo->query(
        "SELECT
           CASE
             WHEN estado = 'Aceita'   THEN 'Aceita'
             WHEN estado = 'Recusada' THEN 'Recusada'
             ELSE 'Pendente'
           END AS estado_efetivo,
           COUNT(*) AS t
         FROM reservas
         GROUP BY estado_efetivo"
    )->fetchAll();
    foreach ($rows as $row) {
        $k = $row['estado_efetivo'];
        if (isset($estados[$k])) {
            $estados[$k] = (int)$row['t'];
        }
    }
} catch (PDOException $e) { /* coluna pode não existir */ }

// ── Por ambiente ──────────────────────────────────────────────
// Salas fixas dos estúdios MB (para classificar registros sem campo ambiente)
$salasMB = array('Estúdio 1 - PodCast', 'Estúdio 2 - EAD', 'Estúdio 3 - Chroma Key');
$inMB    = implode(',', array_fill(0, count($salasMB), '?'));

$porAmbiente = array('Estúdios da Empresa MB' => 0, 'Área Interna' => 0, 'Área Externa' => 0);
try {
    // Estúdios MB: campo ambiente preenchido OU sala é um dos estúdios conhecidos
    $stMB = $pdo->prepare(
        "SELECT COUNT(*) FROM reservas
          WHERE ambiente = 'Estúdios da Empresa MB' OR sala IN ($inMB)"
    );
    $stMB->execute($salasMB);
    $porAmbiente['Estúdios da Empresa MB'] = (int)$stMB->fetchColumn();

    // Área Interna com campo preenchido
    $porAmbiente['Área Interna'] = (int)$pdo->query(
        "SELECT COUNT(*) FROM reservas WHERE ambiente = 'Área Interna'"
    )->fetchColumn();

    // Área Externa com campo preenchido
    $porAmbiente['Área Externa'] = (int)$pdo->query(
        "SELECT COUNT(*) FROM reservas WHERE ambiente = 'Área Externa'"
    )->fetchColumn();

    // Registros sem ambiente E sala desconhecida → adiciona a Área Interna (fallback)
    $stFallback = $pdo->prepare(
        "SELECT COUNT(*) FROM reservas
          WHERE (ambiente IS NULL OR ambiente = '') AND sala NOT IN ($inMB)"
    );
    $stFallback->execute($salasMB);
    $porAmbiente['Área Interna'] += (int)$stFallback->fetchColumn();

} catch (PDOException $e) { /* silencioso */ }

// ── Por sala (para o gráfico de barras) ──────────────────────
$porSala = array();
try {
    $porSala = $pdo->query(
        "SELECT sala, COUNT(*) AS t FROM reservas
          WHERE sala IS NOT NULL AND sala <> ''
          GROUP BY sala ORDER BY t DESC"
    )->fetchAll();
} catch (PDOException $e) {}

// ── Top usuários ──────────────────────────────────────────────
$topUsers = array();
try {
    $topUsers = $pdo->query(
        "SELECT u.nome, COUNT(r.id) AS t
           FROM reservas r JOIN usuarios u ON u.id = r.usuario_id
          GROUP BY u.id ORDER BY t DESC LIMIT 5"
    )->fetchAll();
} catch (PDOException $e) {}

include __DIR__ . '/header.php';
?>

<div class="page-container">

  <div class="page-header">
    <h1 class="page-title">Painel de Indicadores</h1>
    <p class="page-sub">Visão geral das reservas do Estúdio MB</p>
  </div>

  <!-- ── KPI Linha 1: totais e estados ─────────────────────── -->
  <div class="kpi-row">
    <div class="kpi-card kpi-cyan">
      <div class="kpi-icon">📋</div>
      <div class="kpi-value"><?= $total ?></div>
      <div class="kpi-label">Total de Reservas</div>
    </div>
    <div class="kpi-card kpi-green">
      <div class="kpi-icon">📅</div>
      <div class="kpi-value"><?= $noMes ?></div>
      <div class="kpi-label">Reservas neste mês</div>
    </div>
    <div class="kpi-card kpi-orange">
      <div class="kpi-icon">⏳</div>
      <div class="kpi-value"><?= $estados['Pendente'] ?></div>
      <div class="kpi-label">Pendentes</div>
    </div>
    <div class="kpi-card kpi-purple">
      <div class="kpi-icon">✅</div>
      <div class="kpi-value"><?= $estados['Aceita'] ?></div>
      <div class="kpi-label">Aceitas</div>
    </div>
    <div class="kpi-card kpi-red">
      <div class="kpi-icon">❌</div>
      <div class="kpi-value"><?= $estados['Recusada'] ?></div>
      <div class="kpi-label">Recusadas</div>
    </div>
  </div>

  <!-- ── KPI Linha 2: por ambiente ─────────────────────────── -->
  <div class="kpi-row kpi-row-3" style="grid-template-columns:repeat(3,1fr);margin-bottom:20px">
    <div class="kpi-card kpi-teal">
      <div class="kpi-icon">🎬</div>
      <div class="kpi-value"><?= $porAmbiente['Estúdios da Empresa MB'] ?></div>
      <div class="kpi-label">Estúdios MB</div>
    </div>
    <div class="kpi-card kpi-blue">
      <div class="kpi-icon">🏢</div>
      <div class="kpi-value"><?= $porAmbiente['Área Interna'] ?></div>
      <div class="kpi-label">Área Interna</div>
    </div>
    <div class="kpi-card kpi-yellow">
      <div class="kpi-icon">🌐</div>
      <div class="kpi-value"><?= $porAmbiente['Área Externa'] ?></div>
      <div class="kpi-label">Área Externa</div>
    </div>
  </div>

  <!-- ── Gráficos ───────────────────────────────────────────── -->
  <div class="dash-grid">

    <div class="dash-card">
      <div class="dash-card-title">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="3"/></svg>
        Reservas por Sala / Local
      </div>
      <?php if (empty($porSala)): ?>
        <p class="dash-empty">Nenhuma reserva ainda.</p>
      <?php else: ?>
        <?php foreach ($porSala as $s):
          $pct = $total > 0 ? round($s['t'] / $total * 100) : 0;
        ?>
        <div class="dash-bar-row">
          <span class="dash-bar-label" title="<?= htmlspecialchars($s['sala']) ?>">
            <?= htmlspecialchars($s['sala']) ?>
          </span>
          <div class="dash-bar-track">
            <div class="dash-bar-fill" style="width:<?= $pct ?>%"></div>
          </div>
          <span class="dash-bar-val"><?= $s['t'] ?></span>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <div class="dash-card">
      <div class="dash-card-title">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
        Top Usuários
      </div>
      <?php if (empty($topUsers)): ?>
        <p class="dash-empty">Nenhuma reserva ainda.</p>
      <?php else: ?>
      <ol class="top-list">
        <?php foreach ($topUsers as $i => $u): ?>
        <li class="top-item">
          <span class="top-pos"><?= $i + 1 ?></span>
          <span class="top-nome"><?= htmlspecialchars($u['nome']) ?></span>
          <span class="badge badge-blue"><?= $u['t'] ?> res.</span>
        </li>
        <?php endforeach; ?>
      </ol>
      <?php endif; ?>
    </div>

  </div>

  <div class="dash-cta-row">
    <a href="<?= BASE_URL ?>/index.php?page=reservas" class="btn-primary">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/>
        <line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/>
        <line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/>
      </svg>
      Ver todas as reservas
    </a>
  </div>

</div>

<?php include __DIR__ . '/footer.php'; ?>