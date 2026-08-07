<?php
require_once __DIR__ . '/../helpers.php';
initSession();
requireNivel(NIVEL_ADMIN);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { jsonResponse(['erro'=>'Método inválido.'],405); }
verifyCsrf();
$acao = sanitizePost('acao');
$id   = (int)($_POST['id'] ?? 0);
$desc = sanitizePost('descricao');
$pdo  = getConnection();
if ($acao === 'criar') {
    if (!$desc) jsonResponse(['erro'=>'Descrição obrigatória.'],422);
    $pdo->prepare("INSERT INTO niveis_acesso (descricao) VALUES (?)")->execute([$desc]);
    jsonResponse(['sucesso'=>true,'mensagem'=>'Nível criado!']);
} elseif ($acao === 'editar') {
    if (!$id||!$desc) jsonResponse(['erro'=>'Dados inválidos.'],422);
    $pdo->prepare("UPDATE niveis_acesso SET descricao=? WHERE id=?")->execute([$desc,$id]);
    jsonResponse(['sucesso'=>true,'mensagem'=>'Nível atualizado!']);
} elseif ($acao === 'excluir') {
    $count = (int)$pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE nivel_acesso_id=?")->execute([$id]);
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE nivel_acesso_id=?");
    $stmt->execute([$id]);
    if ((int)$stmt->fetchColumn() > 0) jsonResponse(['erro'=>'Existem usuários neste nível.'],422);
    $pdo->prepare("DELETE FROM niveis_acesso WHERE id=?")->execute([$id]);
    jsonResponse(['sucesso'=>true,'mensagem'=>'Nível excluído!']);
}
jsonResponse(['erro'=>'Ação inválida.'],422);
