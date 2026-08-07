<?php
require_once __DIR__ . '/../helpers.php';
initSession();
requireNivel(NIVEL_ADMIN);
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { jsonResponse(['erro'=>'Método inválido.'],405); }
verifyCsrf();
$acao     = sanitizePost('acao');
$id       = (int)($_POST['id'] ?? 0);
$nome     = sanitizePost('nome');
$username = sanitizePost('username');
$email    = sanitizePost('email');
$nivelId  = (int)($_POST['nivel_id'] ?? 0);
$senha    = $_POST['senha'] ?? '';
$pdo      = getConnection();

if ($acao === 'salvar') {
    if (!$nome || !$username) jsonResponse(['erro'=>'Nome e Username são obrigatórios.'],422);
    if ($id > 0) {
        $sql = "UPDATE usuarios SET nome=?, username=?, email=?, nivel_acesso_id=? WHERE id=?";
        $params = [$nome, $username, $email, $nivelId, $id];
        if ($senha) {
            $sql = "UPDATE usuarios SET nome=?, username=?, email=?, nivel_acesso_id=?, password=? WHERE id=?";
            $params = [$nome, $username, $email, $nivelId, password_hash($senha, PASSWORD_BCRYPT), $id];
        }
        $pdo->prepare($sql)->execute($params);
        jsonResponse(['sucesso'=>true,'mensagem'=>'Usuário atualizado!']);
    } else {
        if (!$senha) jsonResponse(['erro'=>'Informe uma senha.'],422);
        $hash = password_hash($senha, PASSWORD_BCRYPT);
        $pdo->prepare("INSERT INTO usuarios (nome,username,email,password,nivel_acesso_id,pri_acesso) VALUES (?,?,?,?,?,0)")
            ->execute([$nome,$username,$email,$hash,$nivelId]);
        jsonResponse(['sucesso'=>true,'mensagem'=>'Usuário criado! Primeiro acesso pendente.']);
    }
} elseif ($acao === 'excluir') {
    if ($id === (int)$_SESSION['user']['id']) jsonResponse(['erro'=>'Não pode excluir seu próprio usuário.'],422);
    $pdo->prepare("DELETE FROM usuarios WHERE id=?")->execute([$id]);
    jsonResponse(['sucesso'=>true,'mensagem'=>'Usuário excluído.']);
}
jsonResponse(['erro'=>'Ação inválida.'],422);
