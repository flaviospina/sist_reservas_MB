<?php
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/mail_helper.php';
initSession();
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { jsonResponse(['erro' => 'Método inválido.'], 405); }
verifyCsrf();

$id     = (int)($_POST['id']  ?? 0);
$acao   = sanitizePost('acao');
$motivo = sanitizePost('motivo');

if (!$id) { jsonResponse(['erro' => 'ID inválido.'], 422); }

$nivel = userNivel();
$pdo   = getConnection();

// Formador só pode ver/mexer na própria
if ($nivel === NIVEL_FORMADOR) {
    $st = $pdo->prepare('SELECT usuario_id FROM reservas WHERE id=?');
    $st->execute([$id]);
    $r = $st->fetch();
    if (!$r || (int)$r['usuario_id'] !== (int)$_SESSION['user']['id']) {
        jsonResponse(['erro' => 'Acesso negado.'], 403);
    }
}

// Excluir (só admin)
if ($acao === 'excluir') {
    if ($nivel !== NIVEL_ADMIN) { jsonResponse(['erro' => 'Sem permissão.'], 403); }
    try {
        $pdo->prepare('DELETE FROM reservas WHERE id=?')->execute([$id]);
        jsonResponse(['sucesso' => true, 'mensagem' => 'Reserva excluída!']);
    } catch (PDOException $e) {
        error_log('Erro ao excluir: ' . $e->getMessage());
        jsonResponse(['erro' => 'Erro ao excluir.'], 500);
    }
}

// Apenas admin e estudio podem mudar estado
if (!in_array($nivel, [NIVEL_ADMIN, NIVEL_ESTUDIO])) {
    jsonResponse(['erro' => 'Sem permissão para alterar estado.'], 403);
}
if (!in_array($acao, ['aceitar', 'recusar', 'pendente'], true)) {
    jsonResponse(['erro' => 'Ação inválida.'], 422);
}

// Verificar colunas
try {
    $cols      = array_column($pdo->query("SHOW COLUMNS FROM reservas")->fetchAll(), 'Field');
    $temEstado = in_array('estado', $cols);
    $temMotivo = in_array('motivo', $cols);
} catch (PDOException $e) {
    jsonResponse(['erro' => 'Tabela reservas não encontrada.'], 500);
}

// Adiciona colunas se necessário
if (!$temEstado) {
    try {
        $pdo->exec("ALTER TABLE reservas ADD COLUMN estado ENUM('Pendente','Aceita','Recusada') NOT NULL DEFAULT 'Pendente', ADD COLUMN motivo TEXT NULL");
        $temEstado = $temMotivo = true;
    } catch (PDOException $e) {
        jsonResponse(['erro' => 'Não foi possível adicionar coluna estado.'], 500);
    }
}

try {
    // Atualizar estado
    if ($acao === 'aceitar') {
        $sql    = $temMotivo ? "UPDATE reservas SET estado='Aceita', motivo='' WHERE id=?" : "UPDATE reservas SET estado='Aceita' WHERE id=?";
        $pdo->prepare($sql)->execute([$id]);
        $novoEstado = 'Aceita';
    } elseif ($acao === 'recusar') {
        if (!$motivo) { jsonResponse(['erro' => 'Informe o motivo da recusa.'], 422); }
        $sql    = $temMotivo ? "UPDATE reservas SET estado='Recusada', motivo=? WHERE id=?" : "UPDATE reservas SET estado='Recusada' WHERE id=?";
        $params = $temMotivo ? [$motivo, $id] : [$id];
        $pdo->prepare($sql)->execute($params);
        $novoEstado = 'Recusada';
    } else {
        $sql = $temMotivo ? "UPDATE reservas SET estado='Pendente', motivo='' WHERE id=?" : "UPDATE reservas SET estado='Pendente' WHERE id=?";
        $pdo->prepare($sql)->execute([$id]);
        $novoEstado = 'Pendente';
    }

    // ── Buscar dados para e-mail ──────────────────────────────
    $stInfo = $pdo->prepare(
        "SELECT r.*, u.nome AS professor, u.email AS email_prof
           FROM reservas r JOIN usuarios u ON u.id=r.usuario_id
          WHERE r.id=?"
    );
    $stInfo->execute([$id]);
    $info = $stInfo->fetch();

    if ($info && in_array($novoEstado, ['Aceita', 'Recusada'])) {
        $emailProf  = $info['email_prof'] ?? '';
        $dataBr     = $info['data'] ? date('d/m/Y', strtotime($info['data'])) : '';
        $cursoNome  = $info['curso'] ?? 'sem curso';

        if ($novoEstado === 'Aceita') {
            $html    = emailAceita($info);
            $assunto = '[Reserva MB] ✅ Reserva aprovada — ' . $cursoNome . ' — ' . $dataBr;
            $para    = array_filter([$emailProf, MAIL_TI]);
        } else {
            $info['motivo'] = $motivo; // garante o motivo atual
            $html    = emailRecusada($info);
            $assunto = '[Reserva MB] ❌ Reserva recusada — ' . $cursoNome . ' — ' . $dataBr;
            $para    = array_filter([$emailProf, MAIL_TI]);
        }

        if (!empty($para)) {
            enviarEmail(array_values($para), $assunto, $html);
        }
    }

    jsonResponse(['sucesso' => true, 'mensagem' => 'Reserva atualizada com sucesso!']);

} catch (PDOException $e) {
    error_log('Erro acao_reserva: ' . $e->getMessage());
    jsonResponse(['erro' => 'Erro ao atualizar: ' . $e->getMessage()], 500);
}