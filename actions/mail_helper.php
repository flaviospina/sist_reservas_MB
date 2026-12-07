<?php
/**
 * mail_helper.php — Templates modernos de e-mail
 * Sistema de Reservas MB — CECAPE
 */

define('MAIL_CECAPE', 'suporte.cecape@scseduca.com.br');   // suporte/LGPD (Reply-To)
define('MAIL_TI',     'ti.cecape@scseduca.com.br');        // TI — recebe aviso de TODA ação do sistema
define('MAIL_MB',     'estudiombmidia@gmail.com');         // Empresa MB — recebe TODAS as solicitações de reserva
define('MAIL_FROM',   'no-reply.cecape@scseduca.com.br');
define('MAIL_NAME',   'Sistema de Reservas MB — CECAPE');

// ── Envio ─────────────────────────────────────────────────────
function enviarEmail(array $para, string $assunto, string $html): bool {
    $fromName = '=?UTF-8?B?' . base64_encode(MAIL_NAME) . '?=';
    $headers  = "MIME-Version: 1.0\r\n"
              . "Content-Type: text/html; charset=UTF-8\r\n"
              . "From: {$fromName} <" . MAIL_FROM . ">\r\n"
              . "Reply-To: " . MAIL_CECAPE . "\r\n"
              . "X-Mailer: PHP/" . phpversion() . "\r\n";
    $ok = true;
    foreach ($para as $email) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) continue;
        $sub = '=?UTF-8?B?' . base64_encode($assunto) . '?=';
        if (!mail($email, $sub, $html, $headers)) {
            error_log("[ReservasMB] Falha ao enviar para: $email");
            $ok = false;
        }
    }
    return $ok;
}

// ── Base do e-mail ────────────────────────────────────────────
function emailBase(
    string $heroTitulo,
    string $heroSubtitulo,
    string $heroCor,
    string $corpo
): string {
    $ano        = date('Y');
    $logoSeeduc = 'https://cecapescs.com.br/proj/cecape-palavras/assets/img/Logo-Prefeitura---SEEDUC.png';
    $logoCecape = 'https://cecapescs.com.br/proj/cecape-palavras/assets/img/Logo-Colorido-fundo-transparente-texto-branco.png';
    $endereco   = 'Rua Nossa Senhora de Fátima, 89 - Santa Paula - São Caetano do Sul';
    $mapsUrl    = 'https://maps.google.com/?q=' . rawurlencode($endereco);

    return <<<HTML
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>{$heroTitulo}</title>
<!--[if mso]><style>td{font-family:Arial,sans-serif!important}</style><![endif]-->
</head>
<body style="margin:0;padding:0;background:#21d2ed;-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%">

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0"
       style="background:#21d2ed;padding:40px 16px">
<tr><td align="center">
<table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0"
       style="max-width:600px;width:100%;font-family:'Segoe UI',Arial,Helvetica,sans-serif">

  <!-- CARD PRINCIPAL -->
  <tr>
    <td style="border-radius:16px;overflow:hidden;
               box-shadow:0 20px 60px rgba(0,80,100,0.35),0 6px 20px rgba(0,0,0,0.2)">

      <!-- HERO BANNER com logos -->
      <table width="100%" cellpadding="0" cellspacing="0"
             style="background:linear-gradient(135deg,#0b4560 0%,#0d7490 50%,#0d9488 100%)">
        <tr>
          <td style="padding:36px 40px 34px;text-align:center">
            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:28px">
              <tr>
                <td align="left" valign="middle" width="50%">
                  <img src="{$logoSeeduc}" alt="Prefeitura SCS" height="104"
                       style="height:104px;width:auto;display:block;
                              filter:drop-shadow(0 2px 6px rgba(0,0,0,0.3))">
                </td>
                <td align="right" valign="middle" width="50%">
                  <img src="{$logoCecape}" alt="CECAPE" height="80"
                       style="height:80px;width:auto;display:block;margin-left:auto;
                              filter:drop-shadow(0 2px 6px rgba(0,0,0,0.3))">
                </td>
              </tr>
            </table>
            <hr style="border:none;border-top:1px solid rgba(255,255,255,0.18);margin:0 0 28px">
            <h1 style="margin:0 0 8px;font-size:26px;font-weight:800;color:#ffffff;
                       letter-spacing:-0.02em;line-height:1.2">
              {$heroTitulo}
            </h1>
            <p style="margin:0;font-size:14px;color:rgba(255,255,255,0.72);font-weight:400">
              {$heroSubtitulo}
            </p>
            <p style="margin:24px 0 0;font-size:16px;color:rgba(255,255,255,0.35)">✦</p>
          </td>
        </tr>
      </table>

      <!-- CORPO -->
      <table width="100%" cellpadding="0" cellspacing="0" style="background:#ffffff">
        <tr>
          <td style="padding:36px 40px 28px">
            {$corpo}
          </td>
        </tr>
      </table>

      <!-- AVISO AUTOMÁTICO -->
      <table width="100%" cellpadding="0" cellspacing="0" style="background:#f8fffe">
        <tr>
          <td style="padding:0 40px 28px">
            <table width="100%" cellpadding="0" cellspacing="0"
                   style="background:#ecfdf5;border-radius:10px;border:1px solid #a7f3d0">
              <tr>
                <td style="padding:14px 18px">
                  <p style="margin:0;font-size:12px;color:#065f46;line-height:1.7">
                    ⚠️ &nbsp;<strong>Esta é uma mensagem automática</strong> enviada pelo
                    Sistema de Reservas MB — CECAPE.<br>
                    Por favor, não responda este e-mail, pois esta caixa de entrada não é monitorada.
                  </p>
                </td>
              </tr>
            </table>
          </td>
        </tr>
      </table>

      <!-- RODAPÉ -->
      <table width="100%" cellpadding="0" cellspacing="0"
             style="background:linear-gradient(135deg,#0b4560,#0d9488)">
        <tr>
          <td style="padding:24px 40px;text-align:center">
            <p style="margin:0 0 4px;font-size:13px;font-weight:700;
                      color:rgba(255,255,255,0.95);letter-spacing:0.04em">
              CECAPE — Centro de Capacitação dos Profissionais da Educação
            </p>
            <p style="margin:0;font-size:11px;color:rgba(255,255,255,0.65)">
              Secretaria Municipal de Educação de São Caetano do Sul &nbsp;·&nbsp; {$ano}
            </p>
          </td>
        </tr>
      </table>

    </td>
  </tr>

  <!-- LINK ABAIXO DO CARD -->
  <tr>
    <td style="text-align:center;padding:18px 0 0">
      <p style="margin:0;font-size:11px;color:rgba(255,255,255,0.6)">
        Sistema de Reservas MB — cecapescs.com.br
      </p>
    </td>
  </tr>

</table>
</td></tr>
</table>
</body>
</html>
HTML;
}

// ── Campo de dados ────────────────────────────────────────────
function emailCampo(string $label, string $valor): string {
    if (!trim($valor)) return '';
    $valorEsc = nl2br(htmlspecialchars($valor, ENT_QUOTES, 'UTF-8'));
    return <<<HTML
<table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:12px">
  <tr>
    <td style="padding:13px 16px 13px 20px;background:#f8fffe;
               border-radius:10px;border-left:4px solid #22d3ee;
               border:1px solid #e0f7fa;border-left:4px solid #22d3ee">
      <p style="margin:0 0 4px;font-size:9px;font-weight:700;letter-spacing:0.12em;
                text-transform:uppercase;color:#0d9488">{$label}</p>
      <p style="margin:0;font-size:14px;color:#0f2044;font-weight:600;
                line-height:1.5">{$valorEsc}</p>
    </td>
  </tr>
</table>
HTML;
}

// ── Separador com título de seção ─────────────────────────────
function emailSecao(string $titulo): string {
    return <<<HTML
<table width="100%" cellpadding="0" cellspacing="0" style="margin:20px 0 14px">
  <tr>
    <td>
      <p style="margin:0 0 10px;font-size:10px;font-weight:800;letter-spacing:0.12em;
                text-transform:uppercase;color:#0d9488">&nbsp;{$titulo}</p>
      <hr style="border:none;border-top:2px solid #e0f7fa;margin:0">
    </td>
  </tr>
</table>
HTML;
}

// ── Badge de estado ───────────────────────────────────────────
function emailBadge(string $estado): string {
    $mapa = array(
        'Aceita'           => array('#d1fae5','#059669','#065f46','✅ Reserva Aceita'),
        'Recusada'         => array('#fee2e2','#dc2626','#7f1d1d','❌ Reserva Recusada'),
        'Pendente'         => array('#fef3c7','#d97706','#78350f','⏳ Aguardando Análise'),
        'Horario Proposto' => array('#dbeafe','#2563eb','#1e3a8a','🕒 Novo Horário Proposto'),
    );
    $c = isset($mapa[$estado]) ? $mapa[$estado] : $mapa['Pendente'];
    return <<<HTML
<table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:24px">
  <tr>
    <td align="center">
      <table cellpadding="0" cellspacing="0">
        <tr>
          <td style="padding:12px 32px;background:{$c[0]};border:2px solid {$c[1]};
                     border-radius:30px;font-size:15px;font-weight:800;color:{$c[2]};
                     letter-spacing:0.02em;text-align:center">
            {$c[3]}
          </td>
        </tr>
      </table>
    </td>
  </tr>
</table>
HTML;
}

// ── Texto parágrafo ───────────────────────────────────────────
function emailParagrafo(string $texto, string $cor = '#475569'): string {
    return "<p style='margin:0 0 20px;font-size:14px;color:{$cor};line-height:1.75'>{$texto}</p>";
}

// ── Bloco de endereço no corpo (inline) ──────────────────────
function emailEndereco(): string {
    $endereco = 'Rua Nossa Senhora de Fátima, 89 - Santa Paula - São Caetano do Sul';
    $mapsUrl  = 'https://maps.google.com/?q=' . rawurlencode($endereco);
    return <<<HTML
<table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:20px;margin-top:4px">
  <tr>
    <td style="padding:13px 16px 13px 20px;background:#f0fdfa;
               border-radius:10px;border:1px solid #99f6e4;border-left:4px solid #0d9488">
      <p style="margin:0 0 5px;font-size:9px;font-weight:700;letter-spacing:0.12em;
                text-transform:uppercase;color:#0d9488">📍 Localização do Estúdio MB</p>
      <a href="{$mapsUrl}" target="_blank"
         style="font-size:14px;color:#0f2044;font-weight:600;
                line-height:1.5;text-decoration:none;display:block">
        {$endereco}
      </a>
      <p style="margin:5px 0 0;font-size:11px;color:#0d9488">
        ↗ Clique para abrir no Google Maps
      </p>
    </td>
  </tr>
</table>
HTML;
}

// ── Botão de ação (link) ─────────────────────────────────────
function emailBotao(string $url, string $texto, string $cor): string {
    return <<<HTML
<table cellpadding="0" cellspacing="0" style="margin:0 auto 12px">
  <tr>
    <td style="border-radius:10px;background:{$cor}">
      <a href="{$url}" target="_blank"
         style="display:inline-block;padding:14px 34px;font-size:15px;font-weight:700;
                color:#ffffff;text-decoration:none;border-radius:10px;
                font-family:'Segoe UI',Arial,Helvetica,sans-serif">
        {$texto}
      </a>
    </td>
  </tr>
</table>
HTML;
}

// ── Formatação de data/hora ──────────────────────────────────
function emailFmtData(?string $d): string {
    return $d ? date('d/m/Y', strtotime($d)) : '—';
}
function emailFmtHora(?string $h): string {
    return $h ? str_replace(':', 'h', substr($h, 0, 5)) : '—';
}

// ── Bloco de dados da reserva (reutilizado nos templates) ────
function emailDadosReserva(array $r, bool $completo = true): string {
    $professor = htmlspecialchars($r['professor'] ?? '');
    $data      = emailFmtData($r['data'] ?? '');
    $hora      = emailFmtHora($r['hora'] ?? '');
    $sala      = htmlspecialchars($r['sala']     ?? '—');
    $ambiente  = htmlspecialchars($r['ambiente'] ?? '—');
    $curso     = htmlspecialchars($r['curso']    ?? '—');
    $material  = $r['material']            ?? '';
    $briefing  = $r['briefing_atividades'] ?? '';
    $modulos   = $r['briefing_modulos']    ?? '';
    $publico   = $r['briefing_publico']    ?? '';
    $obs       = $r['briefing_outros']     ?? '';

    $corpo  = emailSecao('Identificação');
    $corpo .= emailCampo('Formador / Professor', $professor);
    $corpo .= emailCampo('Curso', $curso);
    $corpo .= emailSecao('Agendamento');
    $corpo .= emailCampo('Data da Gravação', $data . ' às ' . $hora);
    $corpo .= emailCampo('Ambiente', $ambiente);
    $corpo .= emailCampo('Sala / Local', $sala);
    if ($completo) {
        if ($modulos || $publico || $briefing) {
            $corpo .= emailSecao('Briefing');
            if ($modulos)  $corpo .= emailCampo('Qtd. de Módulos', $modulos);
            if ($publico)  $corpo .= emailCampo('Público-Alvo',    $publico);
            if ($briefing) $corpo .= emailCampo('Atividades',      $briefing);
        }
        if ($material || $obs) {
            $corpo .= emailSecao('Informações Extras');
            if ($material) $corpo .= emailCampo('Material Extra', $material);
            if ($obs)      $corpo .= emailCampo('Observações',    $obs);
        }
    }
    return $corpo;
}

// ══════════════════════════════════════════════════════════════
//  TEMPLATES
// ══════════════════════════════════════════════════════════════

// ── Observação: solicitação aberta pelo administrador ────────
function emailNotaAdmin(string $professor = ''): string {
    $quem = $professor !== '' ? "em nome do <strong>Prof. {$professor}</strong>" : 'em seu nome';
    return <<<HTML
<table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom:20px">
  <tr>
    <td style="padding:13px 16px 13px 20px;background:#fffbeb;
               border-radius:10px;border:1px solid #fde68a;border-left:4px solid #d97706">
      <p style="margin:0;font-size:13px;color:#78350f;line-height:1.7">
        ⚠️ <strong>Observação:</strong> esta solicitação foi aberta pelo
        <strong>administrador do sistema</strong> {$quem}, pois a conta do
        formador encontra-se temporariamente com problemas de acesso.
        Estamos trabalhando para resolver o mais breve possível.
      </p>
    </td>
  </tr>
</table>
HTML;
}

// ── Nova solicitação → Professor (confirmação de envio) ──────
function emailSolicitacaoProfessor(array $r): string {
    $professor = htmlspecialchars($r['professor'] ?? '');

    $corpo  = emailParagrafo("Olá, <strong>Prof. {$professor}</strong>!", '#0f2044');
    $corpo .= emailParagrafo("Recebemos sua solicitação de reserva no Estúdio MB. Ela já foi encaminhada para análise da equipe e você receberá um novo e-mail assim que for <strong>aprovada, recusada ou houver proposta de outro horário</strong>.", '#475569');
    if (!empty($r['nota_admin'])) $corpo .= emailNotaAdmin();
    $corpo .= emailBadge('Pendente');
    $corpo .= emailDadosReserva($r);
    $corpo .= emailParagrafo('Em caso de dúvidas, entre em contato com a equipe de TI AutoriaSCS - CECAPE (ti.cecape@scseduca.com.br).', '#94a3b8');

    return emailBase(
        '📋 Solicitação Recebida!',
        'Sua reserva foi enviada para análise',
        '#0d9488', $corpo
    );
}

// ── Nova solicitação → Empresa MB ────────────────────────────
function emailSolicitacaoMB(array $r): string {
    $professor = htmlspecialchars($r['professor'] ?? '');
    $sistema   = SITE_URL . '/index.php?page=reservas';

    $corpo  = emailParagrafo("Olá, <strong>Equipe do Estúdio MB</strong>!", '#0f2044');
    $corpo .= emailParagrafo("O <strong>Prof. {$professor}</strong> fez a solicitação de reserva abaixo. Acesse o sistema para <strong>aceitar, recusar ou propor um novo horário</strong>.", '#475569');
    if (!empty($r['nota_admin'])) $corpo .= emailNotaAdmin($professor);
    $corpo .= emailDadosReserva($r);
    $corpo .= emailBotao($sistema, '🗂 Abrir o Sistema de Reservas', '#0d9488');

    return emailBase(
        '📋 Nova Solicitação de Reserva',
        "Prof. {$professor} solicitou uma reserva",
        '#0d9488', $corpo
    );
}

// ── Aviso para a TI (qualquer ação do sistema) ───────────────
function emailAcaoTI(array $r, string $titulo, string $texto): string {
    $corpo  = emailParagrafo("Olá, <strong>Equipe de TI</strong>!", '#0f2044');
    $corpo .= emailParagrafo($texto, '#475569');
    $corpo .= emailDadosReserva($r, false);

    return emailBase(
        $titulo,
        'Aviso automático — Sistema de Reservas MB',
        '#0d7490', $corpo
    );
}

// ── Proposta de novo horário → Professor (com botões) ────────
function emailPropostaHorario(array $r, string $aceitarUrl, string $novoUrl): string {
    $professor    = htmlspecialchars($r['professor'] ?? '');
    $data         = emailFmtData($r['data'] ?? '');
    $horaPedida   = emailFmtHora($r['hora'] ?? '');
    $horaProposta = emailFmtHora($r['hora_proposta'] ?? '');
    $sala         = htmlspecialchars($r['sala']  ?? '—');
    $curso        = htmlspecialchars($r['curso'] ?? '—');

    $corpo  = emailParagrafo("Olá, <strong>Prof. {$professor}</strong>!", '#0f2044');
    $corpo .= emailParagrafo("O horário solicitado (<strong>{$horaPedida}</strong>) para o dia <strong>{$data}</strong> não está disponível no Estúdio MB. A equipe propõe o horário de <strong style='color:#2563eb'>{$horaProposta}</strong> no mesmo dia.", '#475569');
    $corpo .= emailBadge('Horario Proposto');
    $corpo .= emailSecao('Dados da Solicitação');
    $corpo .= emailCampo('Data',              $data);
    $corpo .= emailCampo('Horário Solicitado', $horaPedida);
    $corpo .= emailCampo('Horário Proposto',   $horaProposta);
    $corpo .= emailCampo('Sala / Local',       $sala);
    $corpo .= emailCampo('Curso',              $curso);
    $corpo .= emailParagrafo('Escolha uma das opções abaixo:', '#334155');
    $corpo .= emailBotao($aceitarUrl, '✅ Aceitar o horário proposto', '#059669');
    $corpo .= emailBotao($novoUrl,    '📝 Solicitar novo agendamento', '#2563eb');
    $corpo .= emailParagrafo('Ao aceitar, sua reserva é confirmada automaticamente no novo horário. Ao solicitar novo agendamento, esta solicitação será encerrada e você poderá preencher um novo formulário.', '#94a3b8');

    return emailBase(
        '🕒 Proposta de Novo Horário',
        'O Estúdio MB sugeriu outro horário para sua gravação',
        '#2563eb', $corpo
    );
}

function emailAceita(array $r): string {
    $professor = htmlspecialchars($r['professor'] ?? '');
    $data      = !empty($r['data']) ? date('d/m/Y', strtotime($r['data'])) : '—';
    $hora      = !empty($r['hora']) ? str_replace(':', 'h', substr($r['hora'], 0, 5)) : '—';
    $sala      = htmlspecialchars($r['sala']      ?? '—');
    $curso     = htmlspecialchars($r['curso']     ?? '—');
    $ambiente  = htmlspecialchars($r['ambiente']  ?? '—');

    $corpo  = emailParagrafo("Olá, <strong>Prof. {$professor}</strong>!", '#0f2044');
    $corpo .= emailParagrafo("Ótima notícia! Sua solicitação de reserva foi <strong style='color:#059669'>aprovada</strong> pela equipe do Estúdio MB. Confirme os detalhes abaixo e compareça no dia agendado.", '#475569');
    $corpo .= emailBadge('Aceita');
    $corpo .= emailSecao('Dados Confirmados');
    $corpo .= emailCampo('Data da Gravação', $data . ' às ' . $hora);
    $corpo .= emailCampo('Ambiente',         $ambiente);
    $corpo .= emailCampo('Sala / Local',     $sala);
    $corpo .= emailCampo('Curso',            $curso);
    $corpo .= emailEndereco();
    $corpo .= emailParagrafo('Em caso de dúvidas ou necessidade de cancelamento, entre em contato com a equipe de TI AutoriaSCS - CECAPE (ti.cecape@scseduca.com.br).', '#94a3b8');

    return emailBase(
        '✅ Reserva Aprovada!',
        'Sua reserva está confirmada',
        '#059669', $corpo
    );
}

function emailRecusada(array $r): string {
    $professor = htmlspecialchars($r['professor'] ?? '');
    $data      = !empty($r['data']) ? date('d/m/Y', strtotime($r['data'])) : '—';
    $hora      = !empty($r['hora']) ? str_replace(':', 'h', substr($r['hora'], 0, 5)) : '—';
    $sala      = htmlspecialchars($r['sala']      ?? '—');
    $curso     = htmlspecialchars($r['curso']     ?? '—');
    $motivo    = htmlspecialchars($r['motivo']    ?? 'Não informado');

    $corpo  = emailParagrafo("Olá, <strong>Prof. {$professor}</strong>!", '#0f2044');
    $corpo .= emailParagrafo("Infelizmente sua solicitação de reserva <strong style='color:#dc2626'>não pôde ser aprovada</strong> desta vez. Confira o motivo abaixo e entre em contato para reagendar.", '#475569');
    $corpo .= emailBadge('Recusada');
    $corpo .= emailSecao('Dados da Solicitação');
    $corpo .= emailCampo('Data Solicitada', $data . ' às ' . $hora);
    $corpo .= emailCampo('Sala / Local',    $sala);
    $corpo .= emailCampo('Curso',           $curso);
    $corpo .= emailSecao('Motivo da Recusa');
    $corpo .= emailCampo('Informação', $motivo);
    $corpo .= emailParagrafo('Para reagendar ou obter mais informações, entre em contato com a equipe de TI AutoriaSCS - CECAPE (ti.cecape@scseduca.com.br).', '#94a3b8');

    return emailBase(
        '❌ Reserva Não Aprovada',
        'Solicitação recusada pelo Estúdio MB',
        '#dc2626', $corpo
    );
}