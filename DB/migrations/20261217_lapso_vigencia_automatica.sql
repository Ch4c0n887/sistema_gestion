ALTER TABLE lapso
    MODIFY COLUMN fecha_inicio DATE DEFAULT NULL,
    MODIFY COLUMN fecha_fin DATE DEFAULT NULL,
    MODIFY COLUMN fecha_lapso DATE DEFAULT NULL;

SET @col_desact_manual = (
    SELECT COUNT(*)
    FROM information_schema.columns
    WHERE table_schema = DATABASE()
      AND table_name = 'lapso'
      AND column_name = 'desactivado_manual'
);
SET @sql_desact_manual = IF(
    @col_desact_manual = 0,
    'ALTER TABLE lapso ADD COLUMN desactivado_manual TINYINT(1) NOT NULL DEFAULT 0 AFTER estado',
    'SELECT 1'
);
PREPARE stmt_desact_manual FROM @sql_desact_manual;
EXECUTE stmt_desact_manual;
DEALLOCATE PREPARE stmt_desact_manual;