<?php
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/mail_helper.php';
initSession();
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['erro' => 'Método inválido.'], 405);
}
verifyCsrf();

$usuario_id = (int)$_SESSION['user']['id'];
$ambiente   = sanitizePost('ambiente');
$data       = sanitizePost('data');
$hora       = sanitizePost('hora');
$data_op    = sanitizePost('data_operacao');
$material   = sanitizePost('material');
$outros     = sanitizePost('briefing_outros');
$modulos    = sanitizePost('briefing_modulos');
$atividades = sanitizePost('briefing_atividades');
$escola_id  = (int)($_POST['escola_id'] ?? 0);
$curso_final= sanitizePost('curso_final');
$curso_raw  = sanitizePost('curso');
$curso      = $curso_final ?: $curso_raw;
$sala       = sanitizePost('sala');
$publico    = sanitizePost('briefing_publico');

// Preserva os dados digitados para repopular o formulário em caso de erro
function erroFormulario(string $msg): never {
    $_SESSION['old_reserva'] = $_POST;
    flashSet($msg, 'error');
    redirect('reserva');
}

if (!$ambiente)   { erroFormulario('Selecione o ambiente.'); }
if (!$data||!$hora){ erroFormulario('Data e hora são obrigatórios.'); }
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $data)) { erroFormulario('Data inválida.'); }
if ($ambiente === 'Estúdios da Empresa MB' && !$sala) { erroFormulario('Selecione a sala.'); }
if (in_array($ambiente, ['Área Interna','Área Externa']) && !$escola_id) { erroFormulario('Selecione a Unidade Escolar.'); }

$sala_gravar = $sala;
$pdo = getConnection();

// ── Admin pode abrir a solicitação EM NOME de um formador ────
// A reserva é gravada no usuário do formador: listagem, análise da MB
// e e-mails seguem o fluxo normal, como se ele mesmo tivesse aberto.
$abertaPorAdmin = false;
if (userNivel() === NIVEL_ADMIN) {
    $formadorId = (int)($_POST['formador_id'] ?? 0);
    if ($formadorId > 0 && $formadorId !== $usuario_id) {
        $st = $pdo->prepare('SELECT id FROM usuarios WHERE id = ? AND nivel_acesso_id = ?');
        $st->execute([$formadorId, NIVEL_FORMADOR]);
        if (!$st->fetch()) { erroFormulario('Formador selecionado inválido.'); }
        $usuario_id     = $formadorId;
        $abertaPorAdmin = true;
    }
}

if ($escola_id && in_array($ambiente, ['Área Interna','Área Externa'])) {
    try {
        $st = $pdo->prepare("SELECT nome FROM escolas WHERE id=? AND ativo=1");
        $st->execute([$escola_id]);
        $esc = $st->fetch();
        if ($esc) $sala_gravar = $esc['nome'];
    } catch (PDOException $e) {}
}

try {
    $cols = array_column($pdo->query("SHOW COLUMNS FROM reservas")->fetchAll(), 'Field');
    $campos = []; $vals = [];
    $campos[] = 'usuario_id'; $vals[] = $usuario_id;
    $campos[] = 'sala';       $vals[] = $sala_gravar;
    $campos[] = 'data';       $vals[] = $data;
    $campos[] = 'hora';       $vals[] = $hora;
    if ($curso) { $campos[] = 'curso'; $vals[] = $curso; }
    if (in_array('ambiente', $cols))          { $campos[] = 'ambiente';            $vals[] = $ambiente; }
    if (in_array('escola_id', $cols) && $escola_id) { $campos[] = 'escola_id';    $vals[] = $escola_id; }
    if (in_array('data_operacao', $cols) && $data_op)  { $campos[] = 'data_operacao'; $vals[] = $data_op; }
    if (in_array('material', $cols) && $material)      { $campos[] = 'material';       $vals[] = $material; }
    if (in_array('briefing_modulos', $cols) && $modulos)    { $campos[] = 'briefing_modulos';    $vals[] = $modulos; }
    if (in_array('briefing_atividades', $cols) && $atividades){ $campos[] = 'briefing_atividades'; $vals[] = $atividades; }
    if (in_array('briefing_publico', $cols) && $publico)    { $campos[] = 'briefing_publico';    $vals[] = $publico; }
    if (in_array('briefing_outros', $cols) && $outros)      { $campos[] = 'briefing_outros';     $vals[] = $outros; }

    $placeholders = implode(',', array_fill(0, count($campos), '?'));
    $pdo->prepare("INSERT INTO reservas (" . implode(',', $campos) . ") VALUES ($placeholders)")->execute($vals);
    $novaId = (int)$pdo->lastInsertId();

    // ── Buscar dados completos para o e-mail ──────────────────
    $stInfo = $pdo->prepare(
        "SELECT r.*, u.nome AS professor, u.email AS email_prof
           FROM reservas r JOIN usuarios u ON u.id=r.usuario_id
          WHERE r.id=?"
    );
    $stInfo->execute([$novaId]);
    $info = $stInfo->fetch();

    if ($info) {
        $professor = $info['professor'] ?? '';
        $dataBr    = date('d/m/Y', strtotime($info['data']));
        $curso     = $info['curso'] ?? 'sem curso';
        $emailProf = $info['email_prof'] ?? '';

        // Observação nos e-mails quando o admin abriu em nome do formador
        if ($abertaPorAdmin) { $info['nota_admin'] = 1; }
        $quemCriou = $abertaPorAdmin
            ? "O <strong>administrador</strong> abriu a solicitação de reserva #{$novaId} <strong>em nome do Prof. " . htmlspecialchars($professor) . "</strong> (conta do formador temporariamente com problemas de acesso)."
            : "O <strong>Prof. " . htmlspecialchars($professor) . "</strong> criou a solicitação de reserva #{$novaId} no sistema.";

        // Professor — confirmação personalizada da solicitação
        if ($emailProf) {
            enviarEmail([$emailProf],
                '[Reserva MB] 📋 Recebemos sua solicitação — ' . $curso . ' — ' . $dataBr,
                emailSolicitacaoProfessor($info));
        }

        // Empresa MB — recebe todas as solicitações de reserva
        enviarEmail([MAIL_MB],
            '[Reserva MB] Nova solicitação — Prof. ' . $professor . ' — ' . $dataBr,
            emailSolicitacaoMB($info));

        // TI — aviso de toda ação do sistema
        enviarEmail([MAIL_TI],
            '[Reserva MB] Nova solicitação criada — ' . $curso . ' — ' . $dataBr,
            emailAcaoTI($info, '📋 Nova Solicitação Criada',
                $quemCriou . ' E-mails enviados ao professor e à empresa MB.'));
    }

    unset($_SESSION['old_reserva']);
    flashSet('✅ Reserva solicitada com sucesso! Aguarde a confirmação.', 'success');
} catch (Throwable $e) {
    error_log('Erro ao salvar reserva: ' . $e->getMessage());
    $_SESSION['old_reserva'] = $_POST;
    flashSet('Erro ao salvar reserva: ' . $e->getMessage(), 'error');
    redirect('reserva');
}
redirect('reservas');