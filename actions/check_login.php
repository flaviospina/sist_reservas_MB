<?php
require_once __DIR__ . '/../helpers.php';
initSession();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('login');
}

$username = sanitizePost('username');
$password = $_POST['password'] ?? '';  // não sanitizar antes de verificar hash

if (!$username || !$password) {
    redirect('login', '&error=' . urlencode('Preencha usuário e senha.'));
}

$pdo  = getConnection();
$stmt = $pdo->prepare('SELECT * FROM usuarios WHERE username = ? LIMIT 1');
$stmt->execute([$username]);
$user = $stmt->fetch();

if (!$user) {
    redirect('login', '&error=' . urlencode('Credenciais inválidas.'));
}

// Suporte a senha legada MD5 + migração automática para bcrypt
$valid = false;
if (password_verify($password, $user['password'])) {
    $valid = true;
} elseif ($user['password'] === md5($password)) {
    // Migra hash legado → bcrypt
    $newHash = password_hash($password, PASSWORD_BCRYPT);
    $upd = $pdo->prepare('UPDATE usuarios SET password = ? WHERE id = ?');
    $upd->execute([$newHash, $user['id']]);
    $user['password'] = $newHash;
    $valid = true;
}

if (!$valid) {
    redirect('login', '&error=' . urlencode('Credenciais inválidas.'));
}

// Primeiro acesso — força troca de senha
if ((int)$user['pri_acesso'] === 0) {
    $_SESSION['first_login_id'] = $user['id'];
    redirect('alterar-senha', '&first=1');
}

// Sessão segura
session_regenerate_id(true);
$_SESSION['user'] = [
    'id'             => $user['id'],
    'nome'           => $user['nome'],
    'email'          => $user['email'],
    'username'       => $user['username'],
    'nivel_acesso_id'=> (int)$user['nivel_acesso_id'],
];

$nivel = (int)$user['nivel_acesso_id'];
if ($nivel === NIVEL_ADMIN)    redirect('dashboard');
if ($nivel === NIVEL_FORMADOR) redirect('reserva');
if ($nivel === NIVEL_ESTUDIO)  redirect('dashboard');
redirect('login', '&error=' . urlencode('Nível de acesso inválido.'));
