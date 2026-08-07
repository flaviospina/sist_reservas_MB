<?php
/**
 * LGPD — Partial autossuficiente (SweetAlert2)
 * Inclua antes de </body>: include __DIR__ . '/partials/lgpd_modal.php';
 */
$base = defined('BASE_URL') ? BASE_URL : '';
?>

<!-- ── Botão flutuante LGPD ───────────────────────────── -->
<button class="lgpd-fab" id="lgpd-fab" onclick="lgpdOpen()" title="Política de Privacidade — LGPD">
  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="flex-shrink:0">
    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
  </svg>
  <span>LGPD</span>
</button>

<script>
/* ── LGPD via SweetAlert2 ─────────────────────────────────────
   Completamente autossuficiente — não depende de CSS externo    */

var LGPD_ACCEPTED_KEY = 'cecape_lgpd_v1';

var LGPD_HTML = `
<div style="text-align:left;font-family:'Inter',system-ui,sans-serif">

  <!-- Cabeçalho do conteúdo -->
  <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid rgba(34,211,238,.15)">
    <div style="width:40px;height:40px;background:rgba(34,211,238,.1);border:1px solid rgba(34,211,238,.3);border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#22d3ee" stroke-width="2">
        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
      </svg>
    </div>
    <div>
      <div style="font-size:13px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:#22d3ee">Lei nº 13.709/2018</div>
      <div style="font-size:12px;color:#8baac8;margin-top:2px">CECAPE Dra. Zilda Arns — São Caetano do Sul</div>
    </div>
  </div>

  <!-- Seções -->
  <div style="display:flex;flex-direction:column;gap:0">

    <div style="padding:14px 0;border-bottom:1px solid rgba(30,80,160,.2)">
      <div style="font-size:11px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#22d3ee;margin-bottom:8px">1. Sobre este sistema</div>
      <p style="font-size:13px;line-height:1.75;color:#8baac8;margin:0">O <strong style="color:#e8edf5">Sistema de Reservas — Estúdio MB</strong> é uma plataforma desenvolvida pelo <strong style="color:#e8edf5">CECAPE - Centro de Capacitação dos Profissionais da Educação Dra. Zilda Arns</strong>, da Secretaria de Educação de São Caetano do Sul — SP, para gerenciar reservas dos estúdios de gravação na empresa MB Estúdio.</p>
    </div>

    <div style="padding:14px 0;border-bottom:1px solid rgba(30,80,160,.2)">
      <div style="font-size:11px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#22d3ee;margin-bottom:8px">2. Dados coletados</div>
      <p style="font-size:13px;line-height:1.75;color:#8baac8;margin:0 0 6px">Coletamos apenas os dados estritamente necessários:</p>
      <ul style="padding:0;list-style:none;margin:0;display:flex;flex-direction:column;gap:4px">
        <li style="font-size:13px;color:#8baac8;padding-left:16px;position:relative"><span style="position:absolute;left:0;color:#22d3ee;font-size:10px">▸</span><strong style="color:#e8edf5">Identificação:</strong> nome, e-mail e nome de usuário.</li>
        <li style="font-size:13px;color:#8baac8;padding-left:16px;position:relative"><span style="position:absolute;left:0;color:#22d3ee;font-size:10px">▸</span><strong style="color:#e8edf5">Acesso:</strong> data, hora e IP nos logs do servidor.</li>
        <li style="font-size:13px;color:#8baac8;padding-left:16px;position:relative"><span style="position:absolute;left:0;color:#22d3ee;font-size:10px">▸</span><strong style="color:#e8edf5">Reservas:</strong> sala, data, hora, curso e briefing informado.</li>
      </ul>
    </div>

    <div style="padding:14px 0;border-bottom:1px solid rgba(30,80,160,.2)">
      <div style="font-size:11px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#22d3ee;margin-bottom:8px">3. Finalidade e base legal</div>
      <p style="font-size:13px;line-height:1.75;color:#8baac8;margin:0 0 6px">Tratamento baseado no <strong style="color:#e8edf5">Art. 7º, II e VI da LGPD</strong> (obrigação legal e exercício de direitos da administração pública). Os dados são usados exclusivamente para autenticação, gestão de reservas e relatórios internos.</p>
    </div>

    <div style="padding:14px 0;border-bottom:1px solid rgba(30,80,160,.2)">
      <div style="font-size:11px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#22d3ee;margin-bottom:8px">4. Segurança e compartilhamento</div>
      <ul style="padding:0;list-style:none;margin:0;display:flex;flex-direction:column;gap:4px">
        <li style="font-size:13px;color:#8baac8;padding-left:16px;position:relative"><span style="position:absolute;left:0;color:#22d3ee;font-size:10px">▸</span>Senhas com criptografia <strong style="color:#e8edf5">bcrypt</strong>. Comunicação via <strong style="color:#e8edf5">HTTPS</strong>.</li>
        <li style="font-size:13px;color:#8baac8;padding-left:16px;position:relative"><span style="position:absolute;left:0;color:#22d3ee;font-size:10px">▸</span>Proteção <strong style="color:#e8edf5">CSRF</strong> em todos os formulários.</li>
        <li style="font-size:13px;color:#8baac8;padding-left:16px;position:relative"><span style="position:absolute;left:0;color:#22d3ee;font-size:10px">▸</span>Dados <strong style="color:#e8edf5">não compartilhados</strong> com terceiros ou para fins comerciais.</li>
      </ul>
    </div>

    <div style="padding:14px 0;border-bottom:1px solid rgba(30,80,160,.2)">
      <div style="font-size:11px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#22d3ee;margin-bottom:8px">5. Seus direitos</div>
      <p style="font-size:13px;line-height:1.75;color:#8baac8;margin:0 0 6px">Você pode confirmar, acessar, corrigir ou solicitar exclusão dos seus dados, através do Contato: <a href="mailto:suporte.cecape@scseduca.com.br" style="color:#22d3ee">suporte.cecape@scseduca.com.br</a></p>
    </div>

    <div style="padding:14px 0">
      <div style="font-size:11px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#22d3ee;margin-bottom:8px">6. Controlador dos dados</div>
      <p style="font-size:13px;line-height:1.75;color:#8baac8;margin:0"><strong style="color:#e8edf5">CECAPE - Centro de Capacitação dos Profissionais da Educação Dra. Zilda Arns</strong> <br> Secretaria de Educação de São Caetano do Sul — SP</p>
    </div>

  </div>

  <div style="margin-top:16px;padding-top:12px;border-top:1px solid rgba(30,80,160,.15);text-align:center">
    <span style="font-size:11px;color:#3d6080">Última atualização: <?= date('d/m/Y') ?> &nbsp;·&nbsp; Versão 1.0</span>
  </div>
</div>
`;

function lgpdOpen() {
  Swal.fire({
    title: 'Política de Privacidade',
    html:  LGPD_HTML,
    width: '720px',
    padding: '0',
    background: '#0f2044',
    color: '#e8edf5',
    showCloseButton: true,
    showConfirmButton: true,
    confirmButtonText: '✓ &nbsp;Entendi',
    confirmButtonColor: '#1d4ed8',
    customClass: {
      popup:          'lgpd-swal-popup',
      title:          'lgpd-swal-title',
      htmlContainer:  'lgpd-swal-body',
      confirmButton:  'lgpd-swal-confirm',
      closeButton:    'lgpd-swal-close',
    },
    didOpen: function(popup) {
      /* Estilos inline no popup para garantir renderização */
      popup.style.borderRadius   = '14px';
      popup.style.border         = '1px solid rgba(34,211,238,.25)';
      popup.style.boxShadow      = '0 24px 80px rgba(0,0,0,.7), 0 0 0 1px rgba(34,211,238,.08)';
      popup.style.padding        = '0';
      popup.style.overflow       = 'hidden';
      popup.style.maxHeight      = '85vh';
      popup.style.display        = 'flex';
      popup.style.flexDirection  = 'column';

      var title = popup.querySelector('.lgpd-swal-title');
      if (title) {
        title.style.background    = 'linear-gradient(90deg, rgba(29,78,216,.25) 0%, rgba(34,211,238,.08) 100%)';
        title.style.padding       = '20px 28px';
        title.style.margin        = '0';
        title.style.fontSize      = '18px';
        title.style.fontWeight    = '800';
        title.style.color         = '#ffffff';
        title.style.borderBottom  = '1px solid rgba(34,211,238,.15)';
        title.style.textAlign     = 'left';
        title.style.letterSpacing = '-.01em';
      }

      var body = popup.querySelector('.lgpd-swal-body');
      if (body) {
        body.style.padding    = '24px 28px';
        body.style.overflowY  = 'auto';
        body.style.flex       = '1';
        body.style.textAlign  = 'left';
        body.style.maxHeight  = 'calc(85vh - 130px)';
      }

      var actions = popup.querySelector('.swal2-actions');
      if (actions) {
        actions.style.padding       = '14px 28px 20px';
        actions.style.borderTop     = '1px solid rgba(30,80,160,.2)';
        actions.style.background    = 'rgba(15,32,68,.6)';
        actions.style.margin        = '0';
        actions.style.justifyContent= 'flex-end';
        actions.style.flexShrink    = '0';
      }

      var confirm = popup.querySelector('.lgpd-swal-confirm');
      if (confirm) {
        confirm.style.borderRadius  = '8px';
        confirm.style.padding       = '10px 28px';
        confirm.style.fontWeight    = '700';
        confirm.style.fontSize      = '14px';
        confirm.style.letterSpacing = '.02em';
        confirm.style.background    = 'linear-gradient(135deg,#1d4ed8,#06b6d4)';
        confirm.style.border        = 'none';
      }

      var close = popup.querySelector('.lgpd-swal-close');
      if (close) {
        close.style.color    = '#8baac8';
        close.style.fontSize = '22px';
        close.style.top      = '14px';
        close.style.right    = '18px';
      }

      /* Scrollbar customizada */
      if (body) {
        body.style.scrollbarWidth     = 'thin';
        body.style.scrollbarColor     = '#1e4080 transparent';
      }
    }
  });
}

/* ── Banner de consentimento (criado via JS puro) ─────────────── */
(function () {
  var KEY = 'cecape_lgpd_v1';
  var accepted;
  try { accepted = localStorage.getItem(KEY); } catch(e) { accepted = true; }

  if (accepted) return;

  /* Cria o banner */
  var banner = document.createElement('div');
  banner.id = 'lgpd-banner';
  banner.style.cssText = [
    'position:fixed','bottom:0','left:0','right:0','z-index:9700',
    'background:#0f2044','border-top:1px solid rgba(34,211,238,.25)',
    'padding:14px 24px','box-shadow:0 -4px 24px rgba(0,0,0,.55)',
    'font-family:Inter,system-ui,sans-serif',
    'animation:lgpdSlide .35s ease',
  ].join(';');

  /* Injetar keyframes */
  if (!document.getElementById('lgpd-kf')) {
    var st = document.createElement('style');
    st.id = 'lgpd-kf';
    st.textContent = '@keyframes lgpdSlide{from{transform:translateY(100%);opacity:0}to{transform:translateY(0);opacity:1}}';
    document.head.appendChild(st);
  }

  banner.innerHTML = [
    '<div style="display:flex;align-items:center;gap:14px;max-width:1200px;margin:0 auto;flex-wrap:wrap">',
    '  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#22d3ee" stroke-width="2" style="flex-shrink:0;opacity:.85"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
    '  <p style="flex:1;font-size:12px;line-height:1.65;color:#8baac8;margin:0;min-width:200px">',
    '    Este sistema coleta apenas os dados necessários ao seu funcionamento, em conformidade com a',
    '    <strong style="color:#e8edf5">LGPD — Lei nº 13.709/2018</strong>.',
    '    <button onclick="lgpdOpen()" style="background:none;border:none;color:#22d3ee;font-size:12px;font-weight:700;cursor:pointer;text-decoration:underline;padding:0 4px;font-family:inherit">Ver Política</button>',
    '  </p>',
    '  <div style="display:flex;gap:8px;flex-shrink:0">',
    '    <button onclick="lgpdOpen()" style="background:transparent;border:1px solid rgba(34,211,238,.35);color:#22d3ee;font-family:inherit;font-size:12px;font-weight:700;border-radius:8px;padding:8px 16px;cursor:pointer;transition:all .18s" onmouseover="this.style.background=\'rgba(34,211,238,.1)\'" onmouseout="this.style.background=\'transparent\'">Ver Política</button>',
    '    <button id="lgpd-accept-btn" onclick="lgpdAccept()" style="background:linear-gradient(135deg,#1d4ed8,#06b6d4);border:none;color:#fff;font-family:inherit;font-size:12px;font-weight:700;border-radius:8px;padding:8px 18px;cursor:pointer;transition:all .18s;display:flex;align-items:center;gap:6px">',
    '      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>',
    '      Aceitar',
    '    </button>',
    '  </div>',
    '</div>',
  ].join('');

  document.body.appendChild(banner);

  window.lgpdAccept = function () {
    try { localStorage.setItem(KEY, '1'); } catch(e) {}
    var b = document.getElementById('lgpd-banner');
    if (b) { b.style.animation = 'none'; b.style.transition = 'transform .3s,opacity .3s'; b.style.transform = 'translateY(100%)'; b.style.opacity = '0'; setTimeout(function(){ b.remove(); }, 320); }
  };
})();
</script>
