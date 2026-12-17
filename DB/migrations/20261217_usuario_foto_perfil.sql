SET @col_usuario_foto = (
    SELECT COUNT(*)
    FROM information_schema.columns
    WHERE table_schema = DATABASE()
      AND table_name = 'usuario'
      AND column_name = 'usuario_foto'
);
SET @sql_usuario_foto = IF(
    @col_usuario_foto = 0,
    'ALTER TABLE usuario ADD COLUMN usuario_foto VARCHAR(255) DEFAULT NULL AFTER usuario_bloqueado',
    'SELECT 1'
);
PREPARE stmt_usuario_foto FROM @sql_usuario_foto;
EXECUTE stmt_usuario_foto;
DEALLOCATE PREPARE stmt_usuario_foto;