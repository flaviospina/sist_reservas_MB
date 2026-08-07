<?php
// Captura erros fatais para não gerar HTTP 500 silencioso
error_reporting(E_ALL);
ini_set('display_errors', '0');

require_once __DIR__ . '/../helpers.php';
initSession();
requireLogin();

$pageTitle = 'Estúdio MB';

$estudios = array(
  array(
    'id'          => 1,
    'nome'        => 'Estúdio 01 – Podcast',
    'cor'         => 'teal',
    'prefAmbiente'=> 'Estúdios da Empresa MB',
    'prefSala'    => 'Estúdio 1 - PodCast',
    'desc'  => 'Estúdio de podcast moderno e profissional, ideal para gravações com até 4 participantes. Três câmeras, quatro microfones Shure, quatro luzes LED ajustáveis e TV 55" com HDMI/USB-C.',
    'specs' => array(
      'Câmeras: 3 (plano geral + 2 laterais)',
      'Microfones: 4 condensadores Shure',
      'Iluminação: 4 luzes LED ajustáveis',
      'Monitor: TV 55" com HDMI e USB-C',
      'Gravação: 1080p Full HD (mp4/mp3)',
      'Capacidade: até 4 participantes',
    ),
    'fotos' => array(
      'Podcast_1.jpg','Podcast_2.jpg','Podcast_3.jpg',
      'Podcast_4.jpg','Podcast_5.jpg','Podcast_6.jpg',
      'Podcast_7.jpg','Podcast_8.jpg','Podcast_9.jpg',
      'Podcast_10.jpg','Podcast_11.jpg','Podcast_12.jpg',
    ),
  ),
  array(
    'id'          => 2,
    'nome'        => 'Estúdio 02 – EAD',
    'cor'         => 'blue',
    'prefAmbiente'=> 'Estúdios da Empresa MB',
    'prefSala'    => 'Estúdio 2 - EAD',
    'desc'  => 'Estúdio para videoaulas EAD com duas câmeras, entrada HDMI/USB-C para slides em tempo real, microfone de lapela e iluminação configurável.',
    'specs' => array(
      'Câmeras: 2 + 1 entrada HDMI/USB-C',
      'Áudio: Microfone de lapela',
      'Iluminação: 3 LEDs principais + 2 coloridas',
      'Compatível com slides em tempo real',
      'Ar-condicionado e filtro de ar',
    ),
    'fotos' => array(
      'EAD 1.jpg','EAD 2.jpg','EAD 3.jpg',
      'EAD 4.jpg','EAD 5.jpg','EAD 6.jpg',
    ),
  ),
  array(
    'id'          => 3,
    'nome'        => 'Estúdio 03 – Chroma Key',
    'cor'         => 'purple',
    'prefAmbiente'=> 'Estúdios da Empresa MB',
    'prefSala'    => 'Estúdio 3 - Chroma Key',
    'desc'  => 'Estúdio chroma key para produções com cenários virtuais. Fundo infinito com iluminação dedicada, entrada HDMI/USB-C e microfone de lapela.',
    'specs' => array(
      'Câmeras: 1 ou 2 conforme necessidade',
      'Áudio: Microfone de lapela',
      'Iluminação: 2 LEDs principais + 3 fundo infinito',
      'Entrada HDMI/USB-C',
      'Fundo chroma key verde',
    ),
    'fotos' => array(
      'Chroma-1.jpg','Chroma-2.jpg','Chroma-3.jpg',
      'Chroma-4.jpg','Chroma-5.jpg','Chroma-6.jpg',
    ),
  ),
  array(
    'id'          => 4,
    'nome'        => 'Café MB',
    'cor'         => 'orange',
    'prefAmbiente'=> 'Área Interna',
    'prefSala'    => '',
    'desc'  => 'Espaço de convivência e descanso da Mídias e Bibliotecas, ideal para pausas criativas entre as gravações. Um ambiente acolhedor para que formadores e equipes possam relaxar e trocar experiências.',
    'specs' => array(
      'Espaço de convivência',
      'Ambiente climatizado',
      'Área de descanso entre gravações',
    ),
    'fotos' => array(
      'Cafe -1.jpg','Cafe -2.jpg','Cafe -3.jpg','Cafe -4.jpg',
    ),
  ),
  array(
    'id'          => 5,
    'nome'        => 'Switcher / Controle',
    'cor'         => 'cyan',
    'prefAmbiente'=> 'Área Interna',
    'prefSala'    => '',
    'desc'  => 'Sala de controle e operação do switcher de vídeo, responsável pela direção e comutação das câmeras durante as gravações. Equipada com hardware profissional para produção audiovisual de alta qualidade.',
    'specs' => array(
      'Switcher de vídeo profissional',
      'Controle de múltiplas câmeras',
      'Monitoramento em tempo real',
      'Direção e comutação de cenas',
    ),
    'fotos' => array(
      'Switcher - 1.jpg','Switcher - 2.jpg','Switcher - 3.jpg',
    ),
  ),
);

$ativo = (int)(sanitizeGet('tab') ?: 1);

// Caminhos — usa constantes definidas em config.php via helpers.php
$imgDir    = realpath(__DIR__ . '/../assets/images/estudiomb') . '/';
$imgBase   = defined('BASE_URL')  ? BASE_URL  . '/assets/images/estudiomb/' : '/assets/images/estudiomb/';
$thumbBase = defined('BASE_URL')  ? BASE_URL  . '/assets/thumb.php?f='      : '/assets/thumb.php?f=';

// Estúdio ativo
$estAtual = $estudios[0];
foreach ($estudios as $e) {
    if ((int)$e['id'] === $ativo) {
        $estAtual = $e;
        break;
    }
}

// Fotos que existem no disco
$fotosOk = array();
foreach ($estAtual['fotos'] as $f) {
    if (file_exists($imgDir . $f)) {
        $fotosOk[] = $f;
    }
}

include __DIR__ . '/header.php';
?>

<div class="page-container">
  <div class="page-header">
    <h1 class="page-title">Estúdio MB</h1>
    <p class="page-sub">Conheça nossos espaços de gravação profissional</p>
  </div>

  <!-- Abas -->
  <div class="tab-bar">
    <?php foreach ($estudios as $e): ?>
    <?php $base_url = defined('BASE_URL') ? BASE_URL : ''; ?>
    <a href="<?= $base_url ?>/index.php?page=estudio&tab=<?= (int)$e['id'] ?>"
       class="tab-btn <?= ($ativo === (int)$e['id']) ? 'active' : '' ?> tab-<?= htmlspecialchars($e['cor']) ?>">
      <?= htmlspecialchars($e['nome']) ?>
    </a>
    <?php endforeach; ?>
  </div>

  <div class="estudio-layout">

    <!-- Info -->
    <div class="estudio-info panel-card">
      <h2 class="estudio-title estudio-<?= htmlspecialchars($estAtual['cor']) ?>">
        <?= htmlspecialchars($estAtual['nome']) ?>
      </h2>
      <p class="estudio-desc"><?= htmlspecialchars($estAtual['desc']) ?></p>
      <ul class="estudio-specs">
        <?php foreach ($estAtual['specs'] as $spec): ?>
        <li><?= htmlspecialchars($spec) ?></li>
        <?php endforeach; ?>
      </ul>
      <?php $bu = defined('BASE_URL') ? BASE_URL : ''; ?>
      <?php
        $reservaUrl = $bu . '/index.php?page=reserva'
          . '&amb=' . rawurlencode($estAtual['prefAmbiente'])
          . '&sala=' . rawurlencode($estAtual['prefSala']);
      ?>
      <?php if ($estAtual['prefSala'] !== '' || $estAtual['prefAmbiente'] === 'Estúdios da Empresa MB'): ?>
      <a href="<?= $reservaUrl ?>" class="btn-primary mt-3">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <rect x="3" y="4" width="18" height="18" rx="2"/>
          <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/>
          <line x1="3" y1="10" x2="21" y2="10"/>
        </svg>
        Reservar este Estúdio
      </a>
      <?php endif; ?>
    </div>

    <!-- Galeria -->
    <div class="gallery panel-card">
      <h3 class="gallery-heading">
        Fotos — <?= htmlspecialchars($estAtual['nome']) ?>
        <?php if (!empty($fotosOk)): ?>
        <span class="gallery-count"><?= count($fotosOk) ?> foto<?= count($fotosOk) > 1 ? 's' : '' ?></span>
        <?php endif; ?>
      </h3>

      <?php if (empty($fotosOk)): ?>
      <div class="gallery-empty">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" opacity=".3">
          <rect x="3" y="3" width="18" height="18" rx="2"/>
          <circle cx="8.5" cy="8.5" r="1.5"/>
          <polyline points="21 15 16 10 5 21"/>
        </svg>
        <p>Nenhuma foto encontrada.</p>
        <small>Envie as imagens para: <code><?= htmlspecialchars($imgDir) ?></code></small>
      </div>
      <?php else: ?>

      <div class="gallery-grid">
        <?php foreach ($fotosOk as $idx => $foto): ?>
        <?php
          $thumbSrc = $thumbBase . rawurlencode($foto) . '&w=420&h=260&q=78';
          $fullSrc  = $imgBase   . rawurlencode($foto);
        ?>
        <div class="gallery-item"
             onclick="abrirFoto(<?= (int)$idx ?>)"
             title="Clique para ampliar">
          <div class="gallery-skeleton"></div>
          <img src="<?= htmlspecialchars($thumbSrc) ?>"
               alt="<?= htmlspecialchars($estAtual['nome']) ?>"
               class="gallery-image"
               loading="lazy"
               decoding="async"
               width="420" height="260"
               onload="this.previousElementSibling.style.display='none'; this.style.opacity='1'"
               onerror="this.closest('.gallery-item').style.display='none'">
        </div>
        <?php endforeach; ?>
      </div>

      <?php endif; ?>
    </div>

  </div>
</div>

<!-- Lightbox -->
<div id="lightbox" class="lightbox-overlay" style="display:none"
     onclick="if(event.target===this) fecharLightbox()">
  <button class="lightbox-close-btn" onclick="fecharLightbox()">✕</button>
  <div class="lightbox-inner">
    <div class="lb-spinner" id="lb-spinner"><div class="lb-spin"></div></div>
    <img id="lb-img" src="" alt="" class="lightbox-img" style="opacity:0"
         onload="document.getElementById('lb-spinner').style.display='none'; this.style.opacity='1'">
    <div id="lb-caption" class="lightbox-caption"></div>
  </div>
  <button class="lightbox-nav lightbox-prev" onclick="navFoto(-1)">&#8249;</button>
  <button class="lightbox-nav lightbox-next" onclick="navFoto(1)">&#8250;</button>
</div>

<style>
.gallery-count{font-size:11px;font-weight:600;color:var(--text-dim);margin-left:8px;background:rgba(255,255,255,.06);padding:2px 8px;border-radius:10px}
.gallery-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:10px}
.gallery-item{position:relative;border-radius:8px;overflow:hidden;cursor:zoom-in;background:rgba(255,255,255,.03);border:1px solid var(--border);transition:transform .2s,border-color .2s,box-shadow .2s;aspect-ratio:16/10}
.gallery-item:hover{transform:scale(1.04);border-color:rgba(34,211,238,.4);box-shadow:0 6px 24px rgba(0,0,0,.5)}
.gallery-skeleton{position:absolute;inset:0;background:linear-gradient(90deg,rgba(255,255,255,.04) 25%,rgba(255,255,255,.09) 50%,rgba(255,255,255,.04) 75%);background-size:200% 100%;animation:shimmer 1.4s infinite}
@keyframes shimmer{0%{background-position:-200% 0}100%{background-position:200% 0}}
.gallery-image{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:0;transition:opacity .3s}
.gallery-empty{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px;padding:48px 20px;text-align:center;color:var(--text-dim)}
.gallery-empty p{font-size:14px}.gallery-empty small{font-size:11px;line-height:1.75}
.gallery-empty code{background:rgba(255,255,255,.06);padding:2px 6px;border-radius:4px;font-size:10px;word-break:break-all}
/* Cores das abas extras */
.tab-orange.active,.tab-orange:hover{background:rgba(249,115,22,.15);color:#f97316;border-color:rgba(249,115,22,.35)}
.tab-cyan.active,.tab-cyan:hover  {background:rgba(34,211,238,.12);color:#22d3ee;border-color:rgba(34,211,238,.35)}
.estudio-orange{color:#f97316}
.estudio-cyan  {color:#22d3ee}
/* Lightbox */
.lightbox-overlay{position:fixed;inset:0;z-index:9900;background:rgba(5,10,22,.97);backdrop-filter:blur(8px);display:flex;align-items:center;justify-content:center}
.lightbox-inner{position:relative;display:flex;align-items:center;justify-content:center;max-width:90vw;max-height:85vh}
.lightbox-img{max-width:90vw;max-height:82vh;object-fit:contain;border-radius:8px;box-shadow:0 20px 80px rgba(0,0,0,.8);transition:opacity .3s}
.lightbox-close-btn{position:fixed;top:18px;right:22px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.2);border-radius:50%;width:38px;height:38px;font-size:18px;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;z-index:9901;transition:background .2s}
.lightbox-close-btn:hover{background:rgba(239,68,68,.35)}
.lightbox-caption{position:fixed;bottom:18px;left:50%;transform:translateX(-50%);font-size:12px;color:rgba(255,255,255,.45);background:rgba(0,0,0,.5);padding:5px 14px;border-radius:20px;white-space:nowrap}
.lightbox-nav{position:fixed;top:50%;transform:translateY(-50%);background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);border-radius:50%;width:46px;height:46px;font-size:28px;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;z-index:9901;transition:background .2s;line-height:1}
.lightbox-nav:hover{background:rgba(34,211,238,.2)}
.lightbox-prev{left:18px}.lightbox-next{right:18px}
.lb-spinner{display:flex;align-items:center;justify-content:center;position:absolute;top:50%;left:50%;transform:translate(-50%,-50%)}
.lb-spin{width:36px;height:36px;border:3px solid rgba(255,255,255,.15);border-top-color:#22d3ee;border-radius:50%;animation:spin .7s linear infinite}
@keyframes spin{to{transform:rotate(360deg)}}
@media(max-width:600px){.gallery-grid{grid-template-columns:repeat(2,1fr)}.lightbox-nav{display:none}}
</style>

<script>
var FOTOS = <?php
$arr = array();
foreach ($fotosOk as $f) {
    $arr[] = array(
        'full' => $imgBase  . rawurlencode($f),
        'nome' => $f,
        'idx'  => count($arr),
    );
}
echo json_encode($arr);
?>;

var _idx = 0;

function abrirFoto(idx) {
  _idx = idx;
  mostrarFoto(idx);
  document.getElementById('lightbox').style.display = 'flex';
  document.body.style.overflow = 'hidden';
}

function mostrarFoto(idx) {
  var p   = FOTOS[idx];
  var img = document.getElementById('lb-img');
  var spn = document.getElementById('lb-spinner');
  img.style.opacity = '0';
  spn.style.display = 'flex';
  img.src = '';
  setTimeout(function() { img.src = p.full; }, 20);
  document.getElementById('lb-caption').textContent = (idx + 1) + ' / ' + FOTOS.length + '  —  ' + p.nome;
  document.querySelector('.lightbox-prev').style.opacity = (idx === 0)               ? '0.3' : '1';
  document.querySelector('.lightbox-next').style.opacity = (idx === FOTOS.length-1)  ? '0.3' : '1';
}

function navFoto(dir) {
  _idx = Math.max(0, Math.min(FOTOS.length - 1, _idx + dir));
  mostrarFoto(_idx);
}

function fecharLightbox() {
  document.getElementById('lightbox').style.display = 'none';
  document.body.style.overflow = '';
}

document.addEventListener('keydown', function(e) {
  if (document.getElementById('lightbox').style.display === 'none') return;
  if (e.key === 'Escape')     fecharLightbox();
  if (e.key === 'ArrowRight') navFoto(1);
  if (e.key === 'ArrowLeft')  navFoto(-1);
});
</script>

<?php include __DIR__ . '/footer.php'; ?>