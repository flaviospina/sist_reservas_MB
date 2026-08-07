<?php
/**
 * DIAGNÓSTICO DE E-MAIL — Sistema de Reservas MB
 * !! APAGUE após uso !!
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/config/mail_config.php';
require_once __DIR__ . '/actions/smtp_mailer.php';

$testes  = [];
$destino = $_GET['para'] ?? MAIL_TI;

// ── 1. Função mail() ──────────────────────────────────────────
$testes[] = [
    'titulo' => 'Função mail() disponível',
    'ok'     => function_exists('mail'),
    'detalhe'=> function_exists('mail') ? 'Disponível' : 'Desabilitada no servidor',
];

// ── 2. sendmail_path ─────────────────────────────────────────
$sendmail = ini_get('sendmail_path');
$testes[] = [
    'titulo' => 'sendmail_path',
    'ok'     => !empty($sendmail),
    'detalhe'=> $sendmail ?: 'Não configurado',
];

// ── 3. Conexão SMTP na porta configurada ─────────────────────
$errno = $errstr = '';
$sock = @fsockopen(SMTP_HOST, SMTP_PORT, $errno, $errstr, 5);
$smtpOk = $sock !== false;
if ($sock) fclose($sock);
$testes[] = [
    'titulo' => 'Conexão SMTP (' . SMTP_HOST . ':' . SMTP_PORT . ')',
    'ok'     => $smtpOk,
    'detalhe'=> $smtpOk ? 'Porta acessível ✔' : "Falhou: {$errstr} ({$errno})",
];

// ── 4. Envio SMTP real ────────────────────────────────────────
$resultadoSMTP = '';
if (isset($_GET['teste'])) {
    try {
        $html = '<html><body style="font-family:Arial;padding:20px">
            <h2 style="color:#0d9488">✅ Teste de E-mail — CECAPE</h2>
            <p>Este é um e-mail de teste enviado pelo Sistema de Reservas MB.</p>
            <p><strong>Servidor:</strong> ' . SMTP_HOST . ':' . SMTP_PORT . '</strong></p>
            <p><strong>Data:</strong> ' . date('d/m/Y H:i:s') . '</p>
        </body></html>';
        $mailer = new SmtpMailer(true);
        $ok = $mailer->enviar([$destino], '[Teste] Sistema de Reservas MB', $html);
        $resultadoSMTP = $ok
            ? "<div class='ok'>✅ E-mail enviado para <strong>{$destino}</strong>! Verifique a caixa de entrada (e spam).</div>"
            : "<div class='fail'>❌ Falha ao enviar. Verifique o error_log do servidor e as credenciais em <code>config/mail_config.php</code>.</div>";
    } catch (Exception $e) {
        $resultadoSMTP = "<div class='fail'>❌ Exceção: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
}

$ok_count   = count(array_filter($testes, fn($t) => $t['ok']));
$fail_count = count($testes) - $ok_count;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Diagnóstico E-mail — MB</title>
<style>
body{font-family:'Segoe UI',sans-serif;background:#0b1628;color:#e8edf5;padding:24px}
.wrap{max-width:700px;margin:0 auto}
h1{font-size:20px;color:#22d3ee;margin-bottom:4px}
p{color:#8baac8;font-size:13px;margin-bottom:20px}
.card{background:#0f2044;border:1px solid rgba(34,211,238,.2);border-radius:10px;padding:16px 20px;margin-bottom:12px;display:flex;align-items:flex-start;gap:14px}
.icon{font-size:18px;flex-shrink:0;margin-top:1px}
.title{font-size:13px;font-weight:700;color:#e8edf5}
.detail{font-size:12px;color:#8baac8;margin-top:3px}
.ok .icon::before{content:'✅'}
.fail .icon::before{content:'❌'}
.ok{border-left:3px solid #10b981}
.fail{border-left:3px solid #ef4444}
form{background:#0f2044;border:1px solid rgba(34,211,238,.2);border-radius:10px;padding:20px;margin-bottom:14px}
label{font-size:12px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:#22d3ee;display:block;margin-bottom:6px}
input[type=email]{width:100%;padding:10px 14px;background:#0b1e3d;border:1px solid rgba(34,211,238,.3);border-radius:8px;color:#e8edf5;font-size:14px;box-sizing:border-box;margin-bottom:12px}
button{background:linear-gradient(135deg,#1d4ed8,#06b6d4);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:14px;font-weight:700;cursor:pointer}
div.ok{background:#0f3a1f;border:1px solid #16a34a;border-radius:8px;padding:14px 18px;font-size:14px;color:#4ade80;margin-bottom:14px}
div.fail{background:#3a0f0f;border:1px solid #dc2626;border-radius:8px;padding:14px 18px;font-size:14px;color:#f87171;margin-bottom:14px}
code{background:rgba(255,255,255,.08);padding:2px 6px;border-radius:4px;font-size:11px}
.danger{background:#1a0a00;border:1px solid #92400e;border-radius:10px;padding:14px 18px;text-align:center;font-size:13px;font-weight:700;color:#fbbf24;margin-top:20px}
</style>
</head>
<body>
<div class="wrap">
<h1>📧 Diagnóstico de E-mail</h1>
<p>Sistema de Reservas MB — <?= date('d/m/Y H:i') ?></p>

<?= $resultadoSMTP ?>

<?php foreach ($testes as $t): ?>
<div class="card <?= $t['ok'] ? 'ok' : 'fail' ?>">
  <div class="icon"></div>
  <div>
    <div class="title"><?= htmlspecialchars($t['titulo']) ?></div>
    <div class="detail"><?= htmlspecialchars($t['detalhe']) ?></div>
  </div>
</div>
<?php endforeach; ?>

<form method="GET">
  <label>Enviar e-mail de teste para:</label>
  <input type="email" name="para" value="<?= htmlspecialchars($destino) ?>" required>
  <input type="hidden" name="teste" value="1">
  <button type="submit">🚀 Enviar e-mail de teste via SMTP</button>
</form>

<p style="font-size:12px;color:#3d6080">
  Configurações SMTP em <code>config/mail_config.php</code><br>
  Host: <strong style="color:#22d3ee"><?= SMTP_HOST ?></strong> |
  Porta: <strong style="color:#22d3ee"><?= SMTP_PORT ?></strong> |
  Usuário: <strong style="color:#22d3ee"><?= SMTP_USER ?></strong>
</p>

<div class="danger">⚠️ APAGUE o <strong>diagnostico_email.php</strong> após os testes!</div>
</div>
</body>
</html>