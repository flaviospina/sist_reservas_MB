<?php
require_once __DIR__ . '/../helpers.php';
initSession();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('alterar-senha');
}
verifyCsrf();

$senhaAtual = $_POST['senha_atual'] ?? '';
$novaSenha  = $_POST['nova_senha']  ?? '';
$confirma   = $_POST['confirma']    ?? '';

// Primeiro acesso (sem sessão completa)
$firstLogin = !empty($_SESSION['first_login_id']);
$userId = $firstLogin
    ? (int)$_SESSION['first_login_id']
    : (int)($_SESSION['user']['id'] ?? 0);

if (!$userId) {
    redirect('login');
}

if (strlen($novaSenha) < 6) {
    redirect('alterar-senha', '&error=' . urlencode('A senha deve ter no mínimo 6 caracteres.'));
}
if ($novaSenha !== $confirma) {
    redirect('alterar-senha', '&error=' . urlencode('As senhas não coincidem.'));
}

$pdo  = getConnection();
$stmt = $pdo->prepare('SELECT * FROM usuarios WHERE id = ? LIMIT 1');
$stmt->execute([$userId]);
$user = $stmt->fetch();

if (!$user) {
    redirect('login');
}

// Verificar senha atual (exceto primeiro acesso)
if (!$firstLogin) {
    $ok = password_verify($senhaAtual, $user['password'])
       || $user['password'] === md5($senhaAtual);
    if (!$ok) {
        redirect('alterar-senha', '&error=' . urlencode('Senha atual incorreta.'));
    }
}

$hash = password_hash($novaSenha, PASSWORD_BCRYPT);
$upd  = $pdo->prepare('UPDATE usuarios SET password = ?, pri_acesso = 1 WHERE id = ?');
$upd->execute([$hash, $userId]);

if ($firstLogin) {
    unset($_SESSION['first_login_id']);
    session_regenerate_id(true);
    $stmt = $pdo->prepare('SELECT * FROM usuarios WHERE id = ?');
    $stmt->execute([$userId]);
    $u = $stmt->fetch();
    $_SESSION['user'] = [
        'id' => $u['id'], 'nome' => $u['nome'], 'email' => $u['email'],
        'username' => $u['username'], 'nivel_acesso_id' => (int)$u['nivel_acesso_id'],
    ];
}

flashSet('Senha alterada com sucesso!');
redirect(homePage());
