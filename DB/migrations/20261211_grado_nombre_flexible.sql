SET @grado_nombre_check_exists = (
    SELECT COUNT(*)
    FROM information_schema.table_constraints
    WHERE constraint_schema = DATABASE()
      AND table_name = 'grado_instruccion'
      AND constraint_name = 'chk_grado_nombre'
      AND constraint_type = 'CHECK'
);

SET @grado_nombre_drop_sql = IF(
    @grado_nombre_check_exists > 0,
    'ALTER TABLE grado_instruccion DROP CHECK chk_grado_nombre',
    'SELECT 1'
);
PREPARE grado_nombre_drop_stmt FROM @grado_nombre_drop_sql;
EXECUTE grado_nombre_drop_stmt;
DEALLOCATE PREPARE grado_nombre_drop_stmt;

ALTER TABLE grado_instruccion
    ADD CONSTRAINT chk_grado_nombre
    CHECK (CHAR_LENGTH(TRIM(nombre_grado)) > 0);
