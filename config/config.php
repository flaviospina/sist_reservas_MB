<?php
// ── Caminho base detectado automaticamente ─────────────────────
// O sistema descobre sozinho em que pasta está em relação à raiz
// do (sub)domínio. Funciona em:
//   cecapescs.com.br/sist_reserv/reservas-estudio  → '/sist_reserv/reservas-estudio'
//   sist.cecapescs.com.br (raiz do subdomínio)     → ''
//   sist.cecapescs.com.br/reservas-estudio         → '/reservas-estudio'
// Nunca mais gera redirecionamento para caminho inexistente (loop).
$__root = str_replace('\\', '/', dirname(__DIR__));               // pasta do sistema
$__doc  = str_replace('\\', '/', rtrim((string)($_SERVER['DOCUMENT_ROOT'] ?? ''), '/'));
$__base = '/sist_reserv/reservas-estudio';                        // fallback (CLI/casos raros)
if ($__doc !== '') {
    $__rootReal = str_replace('\\', '/', (realpath($__root) ?: $__root));
    $__docReal  = str_replace('\\', '/', (realpath($__doc)  ?: $__doc));
    if ($__docReal !== '' && strpos($__rootReal, $__docReal) === 0) {
        $__base = substr($__rootReal, strlen($__docReal));
    }
}
define('BASE_URL', rtrim($__base, '/')); // '' quando o sistema é a raiz do (sub)domínio

// ── URL absoluta (links/botões dos e-mails) ────────────────────
// Usa o endereço pelo qual o usuário acessou, validado contra a
// lista de domínios conhecidos (evita injeção de cabeçalho Host).
$__hostsPermitidos = ['cecapescs.com.br', 'www.cecapescs.com.br', 'sist.cecapescs.com.br'];
$__host = strtolower((string)($_SERVER['HTTP_HOST'] ?? ''));
if (!in_array($__host, $__hostsPermitidos, true)) {
    $__host = 'cecapescs.com.br';
    define('SITE_URL', 'https://cecapescs.com.br/sist_reserv/reservas-estudio');
} else {
    define('SITE_URL', 'https://' . $__host . BASE_URL);
}
define('APP_NAME', 'Sistema de Reservas - Estúdio MB');

// Níveis de acesso
define('NIVEL_ADMIN',    1);
define('NIVEL_FORMADOR', 2);
define('NIVEL_ESTUDIO',  3);

date_default_timezone_set('America/Sao_Paulo');

// Em produção mude para false
define('DEBUG_MODE', false);
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}
