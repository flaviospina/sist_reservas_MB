<?php
/**
 * Partial: head.php — Meta tags padrão CECAPE
 *
 * Variáveis opcionais antes do include:
 *   $pageTitle     — título da aba (default: APP_NAME)
 *   $pageDesc      — descrição OG/meta
 *   $pageImage     — URL absoluta da imagem OG (default: og-image.png)
 *   $pageCanonical — URL canônica (default: raiz do sistema)
 *   $pageKeywords  — palavras-chave adicionais
 *   $pageType      — og:type (default: "website")
 */
$_base     = defined('BASE_URL') ? BASE_URL : '';
$_absBase  = defined('SITE_URL') ? SITE_URL : 'https://cecapescs.com.br/sist_reserv/reservas-estudio';

// ── Valores com fallback ───────────────────────────────────────
$_appName  = defined('APP_NAME') ? APP_NAME : 'Reservas Estúdio MB';
$_siteName = 'CECAPE — Estúdio MB';
$_title    = isset($pageTitle)    ? htmlspecialchars($pageTitle)    : $_appName;
$_desc     = isset($pageDesc)     ? htmlspecialchars($pageDesc)     : 'Sistema de Reservas do Estúdio MB — CECAPE Dra. Zilda Arns, São Caetano do Sul. Gestão de reservas para Podcast, EAD e Chroma Key.';
$_image    = isset($pageImage)    ? $pageImage                      : $_absBase . '/assets/images/og-image.png';
$_canon    = isset($pageCanonical)? $pageCanonical                  : $_absBase . '/';
$_type     = isset($pageType)     ? $pageType                       : 'website';
$_keywords = 'CECAPE, Estúdio MB, Reservas, Podcast, EAD, Chroma Key, São Caetano do Sul, Mídias e Bibliotecas'
           . (isset($pageKeywords) ? ', ' . $pageKeywords : '');
$_themeColor = '#0b1628';
?>
  <!-- ═══════════════════════════════════════════════════
       Charset, Viewport & Compatibilidade
  ═══════════════════════════════════════════════════ -->
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta http-equiv="Content-Language" content="pt-BR">

  <!-- ═══════════════════════════════════════════════════
       Título da página
  ═══════════════════════════════════════════════════ -->
  <title><?= $_title ?> | <?= $_siteName ?></title>

  <!-- ═══════════════════════════════════════════════════
       SEO Básico
  ═══════════════════════════════════════════════════ -->
  <meta name="description"      content="<?= $_desc ?>">
  <meta name="keywords"         content="<?= htmlspecialchars($_keywords) ?>">
  <meta name="author"           content="CECAPE Dra. Zilda Arns — Secretaria de Educação de São Caetano do Sul">
  <meta name="robots"           content="noindex, nofollow">
  <meta name="rating"           content="general">
  <meta name="language"         content="Portuguese">
  <meta name="revisit-after"    content="30 days">
  <meta name="generator"        content="Sistema de Reservas MB v2 — CECAPE">
  <meta name="application-name" content="<?= $_siteName ?>">

  <!-- ═══════════════════════════════════════════════════
       Open Graph — WhatsApp, Facebook, LinkedIn
  ═══════════════════════════════════════════════════ -->
  <meta property="og:type"              content="<?= $_type ?>">
  <meta property="og:site_name"         content="<?= $_siteName ?>">
  <meta property="og:title"             content="<?= $_title ?> | <?= $_siteName ?>">
  <meta property="og:description"       content="<?= $_desc ?>">
  <meta property="og:url"               content="<?= htmlspecialchars($_canon) ?>">
  <meta property="og:image"             content="<?= htmlspecialchars($_image) ?>">
  <meta property="og:image:secure_url"  content="<?= htmlspecialchars($_image) ?>">
  <meta property="og:image:type"        content="image/png">
  <meta property="og:image:width"       content="1200">
  <meta property="og:image:height"      content="630">
  <meta property="og:image:alt"         content="Sistema de Reservas Estúdio MB — CECAPE">
  <meta property="og:locale"            content="pt_BR">

  <!-- ═══════════════════════════════════════════════════
       Twitter / X Card
  ═══════════════════════════════════════════════════ -->
  <meta name="twitter:card"        content="summary_large_image">
  <meta name="twitter:title"       content="<?= $_title ?> | <?= $_siteName ?>">
  <meta name="twitter:description" content="<?= $_desc ?>">
  <meta name="twitter:image"       content="<?= htmlspecialchars($_image) ?>">
  <meta name="twitter:image:alt"   content="Sistema de Reservas Estúdio MB — CECAPE">

  <!-- ═══════════════════════════════════════════════════
       Favicons — múltiplos formatos e tamanhos
  ═══════════════════════════════════════════════════ -->
  <!-- ICO — navegadores antigos -->
  <link rel="shortcut icon" href="<?= $_base ?>/assets/images/favicon.ico">
  <link rel="icon" type="image/x-icon" href="<?= $_base ?>/assets/images/favicon.ico">
  <!-- PNG — navegadores modernos -->
  <link rel="icon" type="image/png" sizes="16x16"  href="<?= $_base ?>/assets/images/favicon-16.png">
  <link rel="icon" type="image/png" sizes="32x32"  href="<?= $_base ?>/assets/images/favicon-32.png">
  <link rel="icon" type="image/png" sizes="192x192"href="<?= $_base ?>/assets/images/favicon-192.png">
  <link rel="icon" type="image/png" sizes="512x512"href="<?= $_base ?>/assets/images/favicon-512.png">
  <!-- Apple Touch Icon — iOS / macOS Safari -->
  <link rel="apple-touch-icon" sizes="180x180" href="<?= $_base ?>/assets/images/apple-touch-icon.png">
  <!-- Safari Pinned Tab -->
  <link rel="mask-icon" href="<?= $_base ?>/assets/images/safari-pinned-tab.svg" color="<?= $_themeColor ?>">
  <!-- PWA Manifest -->
  <link rel="manifest" href="<?= $_base ?>/assets/site.webmanifest">

  <!-- ═══════════════════════════════════════════════════
       Cores do tema — browser UI
  ═══════════════════════════════════════════════════ -->
  <meta name="theme-color"              content="<?= $_themeColor ?>">
  <meta name="color-scheme"             content="dark">
  <meta name="msapplication-TileColor" content="<?= $_themeColor ?>">
  <meta name="msapplication-TileImage" content="<?= $_base ?>/assets/images/favicon-144.png">
  <meta name="msapplication-config"    content="<?= $_base ?>/assets/browserconfig.xml">

  <!-- ═══════════════════════════════════════════════════
       URL Canônica
  ═══════════════════════════════════════════════════ -->
  <link rel="canonical" href="<?= htmlspecialchars($_canon) ?>">

  <!-- ═══════════════════════════════════════════════════
       Fonte — Inter (mesma do Word Cloud CECAPE)
  ═══════════════════════════════════════════════════ -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="preload"    href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" as="style">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

  <!-- ═══════════════════════════════════════════════════
       CSS
  ═══════════════════════════════════════════════════ -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
  <link rel="stylesheet" href="<?= $_base ?>/assets/css/style.css">