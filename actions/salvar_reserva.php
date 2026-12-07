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
    $colInfo = $pdo->query("SHOW COLUMNS FROM reservas")->fetchAll();
    $cols    = array_column($colInfo, 'Field');

    // Limite real (em caracteres) de cada coluna VARCHAR, para ajustar o
    // texto antes de gravar. Evita o erro 1406 "Data too long for column"
    // em servidores com sql_mode estrito, caso alguma coluna de texto
    // esteja menor do que o desenho original (ex.: tabela recriada na
    // migração de servidor).
    $maxLen = [];
    foreach ($colInfo as $c) {
        if (preg_match('/^varchar\((\d+)\)/i', (string)$c['Type'], $m)) {
            $maxLen[$c['Field']] = (int)$m[1];
        }
    }

    $campos = ['usuario_id', 'sala', 'data', 'hora'];
    $vals   = [$usuario_id, $sala_gravar, $data, $hora];

    // Campos opcionais: quando a coluna existe, SEMPRE enviamos um valor
    // ('' para textos, NULL para data/número vazios). Isso evita o erro
    // 1364 "Field 'x' doesn't have a default value" em servidores
    // MySQL/MariaDB com modo estrito (sql_mode STRICT_TRANS_TABLES),
    // caso alguma coluna esteja definida como NOT NULL sem default.
    $opcionais = [
        'curso'               => $curso,
        'ambiente'            => $ambiente,
        'escola_id'           => $escola_id > 0 ? $escola_id : null,
        'data_operacao'       => $data_op !== '' ? $data_op : null,
        'material'            => $material,
        'briefing_modulos'    => $modulos,
        'briefing_atividades' => $atividades,
        'briefing_publico'    => $publico,
        'briefing_outros'     => $outros,
        'estado'              => 'Pendente',
        'motivo'              => '',
    ];
    foreach ($opcionais as $col => $valor) {
        if (!in_array($col, $cols, true)) continue;
        if (is_string($valor) && isset($maxLen[$col]) && mb_strlen($valor) > $maxLen[$col]) {
            $valor = mb_substr($valor, 0, $maxLen[$col]);
        }
        $campos[] = $col;
        $vals[]   = $valor;
    }
    // Ajusta também a sala (campo base) ao limite da coluna
    if (isset($maxLen['sala']) && mb_strlen($vals[1]) > $maxLen['sala']) {
        $vals[1] = mb_substr($vals[1], 0, $maxLen['sala']);
    }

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