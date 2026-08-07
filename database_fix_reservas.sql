-- ============================================================
--  FIX — Reservas: adiciona colunas de ambiente e escola_id
--  Execute se ainda não existirem essas colunas
-- ============================================================
USE itthri79_cecape;

-- Criação completa (se não existir)
CREATE TABLE IF NOT EXISTS `reservas` (
    `id`                  INT           NOT NULL AUTO_INCREMENT,
    `usuario_id`          INT           NOT NULL,
    `sala`                VARCHAR(150)  NOT NULL,
    `data`                DATE          NOT NULL,
    `hora`                TIME          NOT NULL,
    `curso`               VARCHAR(250),
    `ambiente`            VARCHAR(100)  DEFAULT 'Estúdios da Empresa MB',
    `escola_id`           INT           DEFAULT NULL,
    `data_operacao`       DATE,
    `material`            TEXT,
    `briefing_modulos`    VARCHAR(50),
    `briefing_atividades` TEXT,
    `briefing_publico`    VARCHAR(150),
    `briefing_outros`     TEXT,
    `estado`              ENUM('Pendente','Aceita','Recusada') NOT NULL DEFAULT 'Pendente',
    `motivo`              TEXT,
    `created_at`          TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_usuario` (`usuario_id`),
    KEY `idx_data`    (`data`),
    KEY `idx_estado`  (`estado`),
    KEY `idx_escola`  (`escola_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Adiciona colunas se a tabela já existia sem elas
ALTER TABLE `reservas`
    ADD COLUMN IF NOT EXISTS `estado`    ENUM('Pendente','Aceita','Recusada') NOT NULL DEFAULT 'Pendente',
    ADD COLUMN IF NOT EXISTS `motivo`    TEXT,
    ADD COLUMN IF NOT EXISTS `ambiente`  VARCHAR(100) DEFAULT 'Estúdios da Empresa MB',
    ADD COLUMN IF NOT EXISTS `escola_id` INT DEFAULT NULL;

-- Resultado final
SELECT COLUMN_NAME, COLUMN_TYPE
FROM INFORMATION_SCHEMA.COLUMNS
WHERE TABLE_SCHEMA = 'itthri79_cecape' AND TABLE_NAME = 'reservas'
ORDER BY ORDINAL_POSITION;
