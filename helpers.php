<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

/* ── Detecção de HTTPS (inclusive atrás de proxy/CDN) ──── */
function isHttps(): bool {
    if (!empty($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off') return true;
    if (strtolower($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')     return true;
    if (($_SERVER['SERVER_PORT'] ?? '') == 443)                               return true;
    return false;
}

/* ── Sessão segura ─────────────────────────────────────── */
function initSession(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'secure'   => isHttps(),
            'httponly' => true,
            'samesite' => 'Strict',
        ]);
        session_name('reservas_mb');
        session_start();
    }
}

/* ── CSRF ──────────────────────────────────────────────── */
function csrfToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfField(): void {
    echo '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrfToken()) . '">';
}

function verifyCsrf(): void {
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals(csrfToken(), $token)) {
        http_response_code(403);
        die(json_encode(['erro' => 'Token de segurança inválido. Recarregue a página.']));
    }
}

/* ── Autenticação ──────────────────────────────────────── */
function requireLogin(): void {
    if (empty($_SESSION['user'])) {
        header('Location: ' . BASE_URL . '/index.php?page=login');
        exit;
    }
}

function requireNivel(int ...$niveis): void {
    requireLogin();
    $nivel = (int)($_SESSION['user']['nivel_acesso_id'] ?? 0);
    if (!in_array($nivel, $niveis, true)) {
        header('Location: ' . BASE_URL . '/index.php?page=' . homePage($nivel));
        exit;
    }
}

/* ── Página inicial por nível de acesso ────────────────── */
function homePage(?int $nivel = null): string {
    $nivel = $nivel ?? userNivel();
    if ($nivel === NIVEL_ADMIN)    return 'dashboard';
    if ($nivel === NIVEL_FORMADOR) return 'reserva';
    if ($nivel === NIVEL_ESTUDIO)  return 'dashboard';
    // Nível desconhecido (ex.: nível criado na tela Admin): usuário LOGADO
    // vai para uma página que qualquer nível pode abrir. Nunca devolver um
    // usuário logado para o login — isso causava loop infinito de
    // redirecionamento (ERR_TOO_MANY_REDIRECTS) no navegador.
    return !empty($_SESSION['user']) ? 'reservas' : 'login';
}

function userNivel(): int {
    return (int)($_SESSION['user']['nivel_acesso_id'] ?? 0);
}

function userName(): string {
    return htmlspecialchars($_SESSION['user']['nome'] ?? '', ENT_QUOTES, 'UTF-8');
}

/* ── Sanitização ───────────────────────────────────────── */
function sanitize(string $val): string {
    return trim(htmlspecialchars($val, ENT_QUOTES, 'UTF-8'));
}

function sanitizePost(string $key, string $default = ''): string {
    return sanitize($_POST[$key] ?? $default);
}

function sanitizeGet(string $key, string $default = ''): string {
    return sanitize($_GET[$key] ?? $default);
}

/* ── JSON response ─────────────────────────────────────── */
function jsonResponse(array $data, int $code = 200): never {
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

/* ── Redirect ──────────────────────────────────────────── */
function redirect(string $page, string $extra = ''): never {
    header('Location: ' . BASE_URL . "/index.php?page={$page}{$extra}");
    exit;
}

/* ── Flash messages ────────────────────────────────────── */
function flashSet(string $msg, string $type = 'success'): void {
    $_SESSION['flash_msg']  = $msg;
    $_SESSION['flash_type'] = $type;
}

function flashGet(): ?array {
    if (!empty($_SESSION['flash_msg'])) {
        $f = ['msg' => $_SESSION['flash_msg'], 'type' => $_SESSION['flash_type'] ?? 'success'];
        unset($_SESSION['flash_msg'], $_SESSION['flash_type']);
        return $f;
    }
    return null;
}

/* ── Formatar data BR ──────────────────────────────────── */
function dataBR(string $date): string {
    if (!$date) return '—';
    return date('d/m/Y', strtotime($date));
}
