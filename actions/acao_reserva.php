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

// ── Busca dados completos (professor + reserva) para os e-mails ──
function buscarReserva(PDO $pdo, int $id): ?array {
    $st = $pdo->prepare(
        "SELECT r.*, u.nome AS professor, u.email AS email_prof
           FROM reservas r JOIN usuarios u ON u.id=r.usuario_id
          WHERE r.id=?"
    );
    $st->execute([$id]);
    $info = $st->fetch();
    return $info ?: null;
}

// Excluir (só admin)
if ($acao === 'excluir') {
    if ($nivel !== NIVEL_ADMIN) { jsonResponse(['erro' => 'Sem permissão.'], 403); }
    try {
        $info = buscarReserva($pdo, $id);
        $pdo->prepare('DELETE FROM reservas WHERE id=?')->execute([$id]);
        if ($info) {
            enviarEmail([MAIL_TI],
                '[Reserva MB] Reserva #' . $id . ' excluída',
                emailAcaoTI($info, '🗑 Reserva Excluída',
                    "A reserva #{$id} do <strong>Prof. " . htmlspecialchars($info['professor']) . "</strong> foi excluída do sistema pelo administrador."));
        }
        jsonResponse(['sucesso' => true, 'mensagem' => 'Reserva excluída!']);
    } catch (Throwable $e) {
        error_log('Erro ao excluir: ' . $e->getMessage());
        jsonResponse(['erro' => 'Erro ao excluir: ' . $e->getMessage()], 500);
    }
}

// Apenas admin e estudio podem mudar estado / gravação / propor horário
if (!in_array($nivel, [NIVEL_ADMIN, NIVEL_ESTUDIO])) {
    jsonResponse(['erro' => 'Sem permissão para alterar estado.'], 403);
}
if (!in_array($acao, ['aceitar', 'recusar', 'pendente', 'propor', 'gravacao'], true)) {
    jsonResponse(['erro' => 'Ação inválida.'], 422);
}

// ── Verificar/criar colunas necessárias ───────────────────────
try {
    $colInfo   = $pdo->query("SHOW COLUMNS FROM reservas")->fetchAll();
    $cols      = array_column($colInfo, 'Field');
    $temEstado = in_array('estado', $cols);
    $temMotivo = in_array('motivo', $cols);
} catch (PDOException $e) {
    jsonResponse(['erro' => 'Tabela reservas não encontrada.'], 500);
}

if (!$temEstado) {
    try {
        $pdo->exec("ALTER TABLE reservas ADD COLUMN estado ENUM('Pendente','Aceita','Recusada','Horario Proposto') NOT NULL DEFAULT 'Pendente', ADD COLUMN motivo TEXT NULL");
        $temEstado = $temMotivo = true;
        $cols[] = 'estado'; $cols[] = 'motivo';
    } catch (PDOException $e) {
        jsonResponse(['erro' => 'Não foi possível adicionar coluna estado.'], 500);
    }
}

// Migração automática: estado 'Horario Proposto' no ENUM + colunas novas
try {
    foreach ($colInfo as $c) {
        if ($c['Field'] === 'estado' && stripos($c['Type'], 'Horario Proposto') === false) {
            $pdo->exec("ALTER TABLE reservas MODIFY COLUMN estado ENUM('Pendente','Aceita','Recusada','Horario Proposto') NOT NULL DEFAULT 'Pendente'");
        }
    }
    if (!in_array('gravacao_concluida', $cols)) $pdo->exec("ALTER TABLE reservas ADD COLUMN gravacao_concluida TINYINT(1) DEFAULT NULL");
    if (!in_array('hora_proposta', $cols))      $pdo->exec("ALTER TABLE reservas ADD COLUMN hora_proposta TIME DEFAULT NULL");
    if (!in_array('token_proposta', $cols))     $pdo->exec("ALTER TABLE reservas ADD COLUMN token_proposta VARCHAR(64) DEFAULT NULL");
} catch (PDOException $e) {
    error_log('Erro na migração automática de reservas: ' . $e->getMessage());
}

try {
    // ── Gravação concluída / não concluída (empresa MB) ───────
    if ($acao === 'gravacao') {
        $valor = ($_POST['valor'] ?? '') === '1' ? 1 : 0;
        $pdo->prepare("UPDATE reservas SET gravacao_concluida=? WHERE id=?")->execute([$valor, $id]);

        $info = buscarReserva($pdo, $id);
        if ($info) {
            $rotulo = $valor ? 'CONCLUÍDA' : 'NÃO CONCLUÍDA';
            enviarEmail([MAIL_TI],
                '[Reserva MB] Gravação ' . strtolower($rotulo) . ' — reserva #' . $id,
                emailAcaoTI($info, '🎥 Status da Gravação Atualizado',
                    "A empresa MB informou que a gravação da reserva #{$id} do <strong>Prof. " . htmlspecialchars($info['professor']) . "</strong> foi marcada como <strong>{$rotulo}</strong>."));
        }
        jsonResponse(['sucesso' => true, 'mensagem' => $valor ? 'Gravação marcada como concluída!' : 'Gravação marcada como não concluída.']);
    }

    // ── Propor novo horário (empresa MB) ──────────────────────
    if ($acao === 'propor') {
        $horaProposta = sanitizePost('hora_proposta');
        if (!preg_match('/^\d{2}:\d{2}$/', $horaProposta)) {
            jsonResponse(['erro' => 'Informe um horário válido (HH:MM).'], 422);
        }
        $token = bin2hex(random_bytes(32));
        $pdo->prepare("UPDATE reservas SET estado='Horario Proposto', hora_proposta=?, token_proposta=? WHERE id=?")
            ->execute([$horaProposta, $token, $id]);

        $info = buscarReserva($pdo, $id);
        if ($info) {
            $emailProf  = $info['email_prof'] ?? '';
            $dataBr     = $info['data'] ? date('d/m/Y', strtotime($info['data'])) : '';
            $aceitarUrl = SITE_URL . '/index.php?page=responder-proposta&id=' . $id . '&token=' . $token . '&r=aceitar';
            $novoUrl    = SITE_URL . '/index.php?page=responder-proposta&id=' . $id . '&token=' . $token . '&r=novo';

            if ($emailProf) {
                enviarEmail([$emailProf],
                    '[Reserva MB] 🕒 Proposta de novo horário — ' . $dataBr,
                    emailPropostaHorario($info, $aceitarUrl, $novoUrl));
            }
            enviarEmail([MAIL_TI],
                '[Reserva MB] Novo horário proposto — reserva #' . $id,
                emailAcaoTI($info, '🕒 Novo Horário Proposto',
                    "A empresa MB propôs o horário de <strong>" . emailFmtHora($horaProposta) . "</strong> (no lugar de " . emailFmtHora($info['hora']) . ") para a reserva #{$id} do <strong>Prof. " . htmlspecialchars($info['professor']) . "</strong>. O professor foi notificado por e-mail com as opções de aceitar ou solicitar novo agendamento."));
        }
        jsonResponse(['sucesso' => true, 'mensagem' => 'Horário proposto! O professor foi notificado por e-mail.']);
    }

    // ── Aceitar / Recusar / Pendente ──────────────────────────
    if ($acao === 'aceitar') {
        $sql = $temMotivo ? "UPDATE reservas SET estado='Aceita', motivo='' WHERE id=?" : "UPDATE reservas SET estado='Aceita' WHERE id=?";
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

    // ── E-mails ───────────────────────────────────────────────
    $info = buscarReserva($pdo, $id);
    if ($info) {
        $emailProf = $info['email_prof'] ?? '';
        $professor = htmlspecialchars($info['professor']);
        $dataBr    = $info['data'] ? date('d/m/Y', strtotime($info['data'])) : '';
        $cursoNome = $info['curso'] ?? 'sem curso';

        if ($novoEstado === 'Aceita') {
            if ($emailProf) {
                enviarEmail([$emailProf],
                    '[Reserva MB] ✅ Reserva aprovada — ' . $cursoNome . ' — ' . $dataBr,
                    emailAceita($info));
            }
            enviarEmail([MAIL_TI],
                '[Reserva MB] Reserva #' . $id . ' aprovada — ' . $dataBr,
                emailAcaoTI($info, '✅ Reserva Aprovada',
                    "A reserva #{$id} do <strong>Prof. {$professor}</strong> foi <strong>aprovada</strong> pela empresa MB. O professor foi notificado por e-mail."));
        } elseif ($novoEstado === 'Recusada') {
            $info['motivo'] = $motivo; // garante o motivo atual
            if ($emailProf) {
                enviarEmail([$emailProf],
                    '[Reserva MB] ❌ Reserva recusada — ' . $cursoNome . ' — ' . $dataBr,
                    emailRecusada($info));
            }
            enviarEmail([MAIL_TI],
                '[Reserva MB] Reserva #' . $id . ' recusada — ' . $dataBr,
                emailAcaoTI($info, '❌ Reserva Recusada',
                    "A reserva #{$id} do <strong>Prof. {$professor}</strong> foi <strong>recusada</strong> pela empresa MB. Motivo informado: <em>" . htmlspecialchars($motivo) . "</em>. O professor foi notificado por e-mail."));
        } else { // Pendente
            enviarEmail([MAIL_TI],
                '[Reserva MB] Reserva #' . $id . ' voltou para pendente',
                emailAcaoTI($info, '⏳ Reserva Retornou para Análise',
                    "A reserva #{$id} do <strong>Prof. {$professor}</strong> voltou para o estado <strong>Pendente</strong>."));
        }
    }

    jsonResponse(['sucesso' => true, 'mensagem' => 'Reserva atualizada com sucesso!']);

} catch (Throwable $e) {
    // Captura qualquer erro (inclusive fatais) e devolve JSON legível ao front
    error_log('Erro acao_reserva: ' . $e->getMessage());
    jsonResponse(['erro' => 'Erro ao atualizar: ' . $e->getMessage()], 500);
}
