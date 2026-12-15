SET @grado_nivel_orden_exists = (
    SELECT COUNT(*)
    FROM information_schema.columns
    WHERE table_schema = DATABASE()
      AND table_name = 'grado_instruccion'
      AND column_name = 'nivel_orden'
);

SET @grado_nivel_orden_drop_sql = IF(
    @grado_nivel_orden_exists > 0,
    'ALTER TABLE grado_instruccion DROP COLUMN nivel_orden',
    'SELECT 1'
);
PREPARE grado_nivel_orden_drop_stmt FROM @grado_nivel_orden_drop_sql;
EXECUTE grado_nivel_orden_drop_stmt;
DEALLOCATE PREPARE grado_nivel_orden_drop_stmt;
