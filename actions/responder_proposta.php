<?php
/**
 * responder_proposta.php — Resposta do professor à proposta de novo horário
 * Acessado pelos botões do e-mail (link público com token, sem exigir login).
 *   r=aceitar → confirma a reserva no horário proposto
 *   r=novo    → encerra a solicitação; professor preencherá novo formulário
 */
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/mail_helper.php';
initSession();

$id    = (int)($_GET['id'] ?? 0);
$token = sanitizeGet('token');
$resp  = sanitizeGet('r');

function paginaResposta(string $titulo, string $texto, string $icone, string $cor, string $btnTexto = '', string $btnUrl = ''): never {
    $btn = '';
    if ($btnTexto && $btnUrl) {
        $btn = "<a href=\"{$btnUrl}\" style=\"display:inline-block;margin-top:18px;padding:13px 30px;
                background:{$cor};color:#fff;font-weight:700;border-radius:10px;text-decoration:none\">{$btnTexto}</a>";
    }
    $appName = APP_NAME;
    echo <<<HTML
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>{$titulo} — {$appName}</title>
</head>
<body style="margin:0;background:#0b1a33;font-family:'Segoe UI',Arial,Helvetica,sans-serif;
             display:flex;align-items:center;justify-content:center;min-height:100vh;padding:20px">
  <div style="max-width:480px;width:100%;background:#0f2044;border:1px solid rgba(255,255,255,.08);
              border-radius:16px;padding:40px 36px;text-align:center;color:#e8edf5">
    <div style="font-size:52px;margin-bottom:14px">{$icone}</div>
    <h1 style="margin:0 0 12px;font-size:22px;color:#fff">{$titulo}</h1>
    <p style="margin:0;font-size:15px;line-height:1.7;color:#b6c2d9">{$texto}</p>
    {$btn}
    <p style="margin:28px 0 0;font-size:12px;color:#64748b">{$appName} — CECAPE</p>
  </div>
</body>
</html>
HTML;
    exit;
}

if (!$id || !$token || !in_array($resp, ['aceitar', 'novo'], true)) {
    paginaResposta('Link inválido', 'Este link está incompleto ou expirou. Solicite um novo e-mail ou acesse o sistema.', '⚠️', '#2563eb', 'Ir para o sistema', BASE_URL . '/index.php?page=login');
}

$pdo = getConnection();
$st  = $pdo->prepare(
    "SELECT r.*, u.nome AS professor, u.email AS email_prof
       FROM reservas r JOIN usuarios u ON u.id=r.usuario_id
      WHERE r.id=?"
);
$st->execute([$id]);
$info = $st->fetch();

if (!$info || empty($info['token_proposta']) || !hash_equals($info['token_proposta'], $token)) {
    paginaResposta('Link inválido ou já utilizado', 'Esta proposta não está mais disponível — ela pode já ter sido respondida. Consulte suas reservas no sistema.', '⚠️', '#2563eb', 'Ir para o sistema', BASE_URL . '/index.php?page=login');
}
if (($info['estado'] ?? '') !== 'Horario Proposto') {
    paginaResposta('Proposta já respondida', 'Esta proposta de horário já foi processada anteriormente. Consulte suas reservas no sistema.', 'ℹ️', '#2563eb', 'Ir para o sistema', BASE_URL . '/index.php?page=login');
}

$professor    = htmlspecialchars($info['professor']);
$dataBr       = $info['data'] ? date('d/m/Y', strtotime($info['data'])) : '';
$horaProposta = emailFmtHora($info['hora_proposta'] ?? '');

if ($resp === 'aceitar') {
    // Confirma a reserva no horário proposto
    $pdo->prepare("UPDATE reservas SET hora=hora_proposta, estado='Aceita', motivo='', token_proposta=NULL WHERE id=?")
        ->execute([$id]);

    $st->execute([$id]);
    $info = $st->fetch();

    if (!empty($info['email_prof'])) {
        enviarEmail([$info['email_prof']],
            '[Reserva MB] ✅ Reserva confirmada no novo horário — ' . $dataBr,
            emailAceita($info));
    }
    $avisoAceite = emailAcaoTI($info, '✅ Horário Proposto Aceito',
        "O <strong>Prof. {$professor}</strong> aceitou o horário proposto de <strong>{$horaProposta}</strong> para o dia {$dataBr}. A reserva #{$id} foi confirmada automaticamente.");
    enviarEmail([MAIL_TI],
        '[Reserva MB] Professor aceitou o horário proposto — reserva #' . $id, $avisoAceite);
    enviarEmail([MAIL_MB],
        '[Reserva MB] Prof. ' . $info['professor'] . ' aceitou o horário proposto — ' . $dataBr, $avisoAceite);

    paginaResposta(
        'Horário aceito!',
        "Sua reserva do dia <strong>{$dataBr}</strong> foi confirmada para as <strong>{$horaProposta}</strong>. Você receberá um e-mail com os dados confirmados.",
        '✅', '#059669', 'Ver minhas reservas', BASE_URL . '/index.php?page=reservas'
    );
}

// resp === 'novo' — encerra esta solicitação; professor fará outra
$pdo->prepare("UPDATE reservas SET estado='Recusada', motivo='Horário indisponível — professor optou por solicitar novo agendamento.', token_proposta=NULL WHERE id=?")
    ->execute([$id]);

$avisoNovo = emailAcaoTI($info, '📝 Novo Agendamento Solicitado',
    "O <strong>Prof. {$professor}</strong> não aceitou o horário proposto de <strong>{$horaProposta}</strong> para a reserva #{$id} e irá preencher um novo formulário de reserva.");
enviarEmail([MAIL_TI],
    '[Reserva MB] Professor optou por novo agendamento — reserva #' . $id, $avisoNovo);
enviarEmail([MAIL_MB],
    '[Reserva MB] Prof. ' . $info['professor'] . ' optou por novo agendamento — ' . $dataBr, $avisoNovo);

paginaResposta(
    'Vamos agendar um novo horário',
    "Esta solicitação foi encerrada. Clique no botão abaixo para preencher um novo formulário de reserva — os dados da solicitação anterior virão preenchidos para facilitar (será solicitado o login).",
    '📝', '#2563eb', 'Preencher novo formulário', BASE_URL . '/index.php?page=reserva&ref=' . $id
);
