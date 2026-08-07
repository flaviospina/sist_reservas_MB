-- ============================================================
--  UPDATE — Reservas: gravação concluída + proposta de horário
--  Execute no phpMyAdmin (o sistema também cria as colunas
--  automaticamente na primeira ação, mas rodar aqui é mais seguro)
-- ============================================================
USE itthri79_cecape;

-- Novo estado "Horario Proposto" (empresa MB propõe outro horário)
ALTER TABLE `reservas`
    MODIFY COLUMN `estado` ENUM('Pendente','Aceita','Recusada','Horario Proposto')
    NOT NULL DEFAULT 'Pendente';

-- Coluna para a empresa MB informar se a gravação foi concluída
-- NULL = não informado | 1 = concluída | 0 = não concluída
ALTER TABLE `reservas`
    ADD COLUMN IF NOT EXISTS `gravacao_concluida` TINYINT(1) DEFAULT NULL;

-- Horário alternativo proposto pela empresa MB
ALTER TABLE `reservas`
    ADD COLUMN IF NOT EXISTS `hora_proposta` TIME DEFAULT NULL;

-- Token usado nos botões do e-mail (aceitar / novo agendamento)
ALTER TABLE `reservas`
    ADD COLUMN IF NOT EXISTS `token_proposta` VARCHAR(64) DEFAULT NULL;

-- Resultado final
SELECT COLUMN_NAME, COLUMN_TYPE
FROM INFORMATION_SCHEMA.COLUMNS
WHERE TABLE_SCHEMA = 'itthri79_cecape' AND TABLE_NAME = 'reservas'
ORDER BY ORDINAL_POSITION;
