<?php
require_once __DIR__ . '/../helpers.php';
initSession();
if (empty($_SESSION['user'])) { jsonResponse(['ok'=>false]); }
$senha = $_POST['senha'] ?? '';
$pdo   = getConnection();
$stmt  = $pdo->prepare("SELECT password FROM usuarios WHERE id=?");
$stmt->execute([(int)$_SESSION['user']['id']]);
$u = $stmt->fetch();
if (!$u) { jsonResponse(['ok'=>false]); }
$ok = password_verify($senha, $u['password']) || $u['password'] === md5($senha);
jsonResponse(['ok' => $ok]);
