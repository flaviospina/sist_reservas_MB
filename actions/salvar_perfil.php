<?php
require_once __DIR__ . '/../helpers.php';
initSession();
requireLogin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { jsonResponse(['erro'=>'Método inválido.'],405); }
verifyCsrf();
$nome  = sanitizePost('nome');
$email = sanitizePost('email');
$id    = (int)$_SESSION['user']['id'];
if (!$nome) jsonResponse(['erro'=>'Nome obrigatório.'],422);
$pdo = getConnection();
$pdo->prepare("UPDATE usuarios SET nome=?, email=? WHERE id=?")->execute([$nome,$email,$id]);
$_SESSION['user']['nome']  = $nome;
$_SESSION['user']['email'] = $email;
jsonResponse(['sucesso'=>true,'mensagem'=>'Perfil atualizado!']);
