-- ============================================================
--  FIX — Normaliza defaults da tabela `reservas`
--  Para o servidor novo (sist.cecapescs.com.br), que roda o
--  MySQL/MariaDB em modo estrito: colunas opcionais sem DEFAULT
--  geravam o erro 1364 "Field 'motivo' doesn't have a default value".
--
--  COMO EXECUTAR: no phpMyAdmin do servidor novo, selecione o banco
--  de dados do sistema de reservas e rode este script na aba SQL.
--  (Não há "USE banco;" aqui de propósito — o nome do banco pode
--  ser diferente do antigo da HostGator.)
-- ============================================================

ALTER TABLE `reservas`
    MODIFY COLUMN `curso`               VARCHAR(250) NULL DEFAULT NULL,
    MODIFY COLUMN `ambiente`            VARCHAR(100) NULL DEFAULT 'Estúdios da Empresa MB',
    MODIFY COLUMN `escola_id`           INT          NULL DEFAULT NULL,
    MODIFY COLUMN `data_operacao`       DATE         NULL DEFAULT NULL,
    MODIFY COLUMN `material`            TEXT         NULL,
    MODIFY COLUMN `briefing_modulos`    VARCHAR(50)  NULL DEFAULT NULL,
    MODIFY COLUMN `briefing_atividades` TEXT         NULL,
    MODIFY COLUMN `briefing_publico`    VARCHAR(150) NULL DEFAULT NULL,
    MODIFY COLUMN `briefing_outros`     TEXT         NULL,
    MODIFY COLUMN `estado`              ENUM('Pendente','Aceita','Recusada','Horario Proposto') NOT NULL DEFAULT 'Pendente',
    MODIFY COLUMN `motivo`              TEXT         NULL,
    MODIFY COLUMN `gravacao_concluida`  TINYINT(1)   NULL DEFAULT NULL,
    MODIFY COLUMN `hora_proposta`       TIME         NULL DEFAULT NULL,
    MODIFY COLUMN `token_proposta`      VARCHAR(64)  NULL DEFAULT NULL;

-- Conferência: todas as colunas opcionais devem aparecer com
-- IS_NULLABLE = YES (exceto `estado`, que tem DEFAULT 'Pendente')
SELECT COLUMN_NAME, IS_NULLABLE, COLUMN_DEFAULT, COLUMN_TYPE
FROM INFORMATION_SCHEMA.COLUMNS
WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'reservas'
ORDER BY ORDINAL_POSITION;
