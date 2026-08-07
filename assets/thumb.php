<?php
// PHP 7.1+ compatível — sem match, sem never, sem arrow functions

$GIF1X1 = "\x47\x49\x46\x38\x39\x61\x01\x00\x01\x00\x80\x00\x00"
         . "\xff\xff\xff\x00\x00\x00\x21\xf9\x04\x00\x00\x00\x00"
         . "\x00\x2c\x00\x00\x00\x00\x01\x00\x01\x00\x00\x02\x02"
         . "\x44\x01\x00\x3b";

function fallback_gif($gif) {
    header('Content-Type: image/gif');
    header('Cache-Control: no-store');
    echo $gif;
    exit;
}

$filename = isset($_GET['f']) ? basename(trim($_GET['f'])) : '';
$maxW     = isset($_GET['w']) ? min((int)$_GET['w'], 1200) : 420;
$maxH     = isset($_GET['h']) ? min((int)$_GET['h'],  800) : 260;
$quality  = isset($_GET['q']) ? min(max((int)$_GET['q'], 30), 95) : 78;

$allowed = array('jpg','jpeg','png','webp');
$ext     = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

if (!$filename || !in_array($ext, $allowed)) {
    fallback_gif($GIF1X1);
}

$imgDir   = __DIR__ . '/images/estudiomb/';
$cacheDir = __DIR__ . '/images/estudiomb/thumbs/';
$orig     = $imgDir . $filename;
$cacheKey = md5($filename . $maxW . $maxH . $quality);
$cached   = $cacheDir . $cacheKey . '.jpg';

if (!file_exists($orig)) {
    fallback_gif($GIF1X1);
}

// Cache válido → servir direto
if (file_exists($cached) && filemtime($cached) >= filemtime($orig)) {
    servir_arquivo($cached, 'image/jpeg');
}

// Sem GD → servir original
if (!extension_loaded('gd')) {
    $mime = ($ext === 'jpg') ? 'image/jpeg' : 'image/' . $ext;
    servir_arquivo($orig, $mime);
}

// Carregar imagem
$src = null;
if ($ext === 'png') {
    $src = @imagecreatefrompng($orig);
} elseif ($ext === 'webp' && function_exists('imagecreatefromwebp')) {
    $src = @imagecreatefromwebp($orig);
} else {
    $src = @imagecreatefromjpeg($orig);
}

if (!$src) {
    $mime = ($ext === 'jpg') ? 'image/jpeg' : 'image/' . $ext;
    servir_arquivo($orig, $mime);
}

// Redimensionar mantendo proporção
$origW = imagesx($src);
$origH = imagesy($src);
$ratio = min($maxW / $origW, $maxH / $origH, 1.0);
$newW  = (int) round($origW * $ratio);
$newH  = (int) round($origH * $ratio);

$dst = imagecreatetruecolor($newW, $newH);
$bg  = imagecolorallocate($dst, 15, 32, 59);
imagefill($dst, 0, 0, $bg);
imagecopyresampled($dst, $src, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
imagedestroy($src);

// Gravar cache
if (!is_dir($cacheDir)) {
    @mkdir($cacheDir, 0755, true);
}
@imagejpeg($dst, $cached, $quality);
imagedestroy($dst);

if (file_exists($cached)) {
    servir_arquivo($cached, 'image/jpeg');
} else {
    fallback_gif($GIF1X1);
}

function servir_arquivo($path, $mime) {
    $expires = 60 * 60 * 24 * 30;
    $mtime   = filemtime($path);
    $etag    = '"' . md5($path . $mtime) . '"';
    if (
        (isset($_SERVER['HTTP_IF_NONE_MATCH']) && $_SERVER['HTTP_IF_NONE_MATCH'] === $etag) ||
        (isset($_SERVER['HTTP_IF_MODIFIED_SINCE']) && strtotime($_SERVER['HTTP_IF_MODIFIED_SINCE']) >= $mtime)
    ) {
        http_response_code(304);
        exit;
    }
    header('Content-Type: ' . $mime);
    header('Content-Length: ' . filesize($path));
    header('ETag: ' . $etag);
    header('Last-Modified: ' . gmdate('D, d M Y H:i:s', $mtime) . ' GMT');
    header('Cache-Control: public, max-age=' . $expires . ', immutable');
    readfile($path);
    exit;
}