CREATE TABLE IF NOT EXISTS profesor_curso (
    id_asignacion INT NOT NULL AUTO_INCREMENT,
    cedula_profesor VARCHAR(20) NOT NULL,
    codigo_curso INT NOT NULL,
    fecha_registro DATE NOT NULL,
    observacion VARCHAR(255) DEFAULT NULL,
    estado VARCHAR(20) NOT NULL DEFAULT 'Activo',
    PRIMARY KEY (id_asignacion),
    KEY idx_profesor_curso_profesor (cedula_profesor),
    KEY idx_profesor_curso_curso (codigo_curso)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

SET @legacy_asignaciones_exists = (
    SELECT COUNT(*)
    FROM information_schema.tables
    WHERE table_schema = DATABASE()
      AND table_name = 'profesor_area_formacion'
);

SET @copy_legacy_asignaciones_sql = IF(
    @legacy_asignaciones_exists > 0,
    'INSERT INTO profesor_curso (cedula_profesor, codigo_curso, fecha_registro, observacion, estado)
     SELECT pa.cedula_profesor, a.codigo_curso, COALESCE(pa.fecha_asignacion, CURDATE()), pa.observacion, COALESCE(pa.estado, ''Activo'')
     FROM profesor_area_formacion pa
     INNER JOIN area_de_formacion a ON a.codigo_area_formacion = pa.codigo_area_formacion
     INNER JOIN cursos c ON c.codigo_curso = a.codigo_curso
     WHERE NOT EXISTS (
         SELECT 1
         FROM profesor_curso pc
         WHERE pc.cedula_profesor = pa.cedula_profesor
           AND pc.codigo_curso = a.codigo_curso
           AND pc.fecha_registro = COALESCE(pa.fecha_asignacion, CURDATE())
           AND pc.observacion <=> pa.observacion
           AND pc.estado = COALESCE(pa.estado, ''Activo'')
     )',
    'SELECT 1'
);
PREPARE copy_legacy_asignaciones_stmt FROM @copy_legacy_asignaciones_sql;
EXECUTE copy_legacy_asignaciones_stmt;
DEALLOCATE PREPARE copy_legacy_asignaciones_stmt;

SET @legacy_profesor_area_exists = (
    SELECT COUNT(*)
    FROM information_schema.columns
    WHERE table_schema = DATABASE()
      AND table_name = 'profesor'
      AND column_name = 'codigo_area_formacion'
);

SET @profesor_estado_exists = (
    SELECT COUNT(*)
    FROM information_schema.columns
    WHERE table_schema = DATABASE()
      AND table_name = 'profesor'
      AND column_name = 'estado'
);
SET @profesor_estado_expr = IF(
    @profesor_estado_exists > 0,
    'COALESCE(p.estado, ''Activo'')',
    '''Activo'''
);

SET @copy_legacy_profesor_area_sql = IF(
    @legacy_profesor_area_exists > 0,
    CONCAT(
        'INSERT INTO profesor_curso (cedula_profesor, codigo_curso, fecha_registro, observacion, estado)
         SELECT p.cedula, a.codigo_curso, CURDATE(), NULL, ',
        @profesor_estado_expr,
        ' FROM profesor p
         INNER JOIN area_de_formacion a ON a.codigo_area_formacion = p.codigo_area_formacion
         INNER JOIN cursos c ON c.codigo_curso = a.codigo_curso
         WHERE NOT EXISTS (
             SELECT 1 FROM profesor_curso pc
             WHERE pc.cedula_profesor = p.cedula AND pc.codigo_curso = a.codigo_curso
         )'
    ),
    'SELECT 1'
);
PREPARE copy_legacy_profesor_area_stmt FROM @copy_legacy_profesor_area_sql;
EXECUTE copy_legacy_profesor_area_stmt;
DEALLOCATE PREPARE copy_legacy_profesor_area_stmt;

SET @legacy_area_fk = (
    SELECT constraint_name
    FROM information_schema.key_column_usage
    WHERE table_schema = DATABASE()
      AND table_name = 'profesor'
      AND column_name = 'codigo_area_formacion'
      AND referenced_table_name IS NOT NULL
    LIMIT 1
);
SET @drop_legacy_area_fk_sql = IF(
    @legacy_area_fk IS NULL,
    'SELECT 1',
    CONCAT('ALTER TABLE profesor DROP FOREIGN KEY `', REPLACE(@legacy_area_fk, '`', '``'), '`')
);
PREPARE drop_legacy_area_fk_stmt FROM @drop_legacy_area_fk_sql;
EXECUTE drop_legacy_area_fk_stmt;
DEALLOCATE PREPARE drop_legacy_area_fk_stmt;

SET @drop_legacy_area_column_sql = IF(
    @legacy_profesor_area_exists > 0,
    'ALTER TABLE profesor DROP COLUMN codigo_area_formacion',
    'SELECT 1'
);
PREPARE drop_legacy_area_column_stmt FROM @drop_legacy_area_column_sql;
EXECUTE drop_legacy_area_column_stmt;
DEALLOCATE PREPARE drop_legacy_area_column_stmt;

SET @legacy_assignment_archive_exists = (
    SELECT COUNT(*)
    FROM information_schema.tables
    WHERE table_schema = DATABASE()
      AND table_name = 'profesor_area_formacion_legacy'
);
SET @archive_legacy_assignments_sql = IF(
    @legacy_asignaciones_exists > 0 AND @legacy_assignment_archive_exists = 0,
    'RENAME TABLE profesor_area_formacion TO profesor_area_formacion_legacy',
    'SELECT 1'
);
PREPARE archive_legacy_assignments_stmt FROM @archive_legacy_assignments_sql;
EXECUTE archive_legacy_assignments_stmt;
DEALLOCATE PREPARE archive_legacy_assignments_stmt;

SET @profesor_course_fk_exists = (
    SELECT COUNT(*)
    FROM information_schema.key_column_usage
    WHERE table_schema = DATABASE()
      AND table_name = 'profesor_curso'
      AND constraint_name = 'fk_profesor_curso_profesor'
);
SET @add_profesor_course_fk_sql = IF(
    @profesor_course_fk_exists = 0,
    'ALTER TABLE profesor_curso
     ADD CONSTRAINT fk_profesor_curso_profesor
     FOREIGN KEY (cedula_profesor) REFERENCES profesor (cedula) ON DELETE CASCADE',
    'SELECT 1'
);
PREPARE add_profesor_course_fk_stmt FROM @add_profesor_course_fk_sql;
EXECUTE add_profesor_course_fk_stmt;
DEALLOCATE PREPARE add_profesor_course_fk_stmt;

SET @curso_profesor_fk_exists = (
    SELECT COUNT(*)
    FROM information_schema.key_column_usage
    WHERE table_schema = DATABASE()
      AND table_name = 'profesor_curso'
      AND constraint_name = 'fk_profesor_curso_curso'
);
SET @add_curso_profesor_fk_sql = IF(
    @curso_profesor_fk_exists = 0,
    'ALTER TABLE profesor_curso
     ADD CONSTRAINT fk_profesor_curso_curso
     FOREIGN KEY (codigo_curso) REFERENCES cursos (codigo_curso) ON DELETE RESTRICT',
    'SELECT 1'
);
PREPARE add_curso_profesor_fk_stmt FROM @add_curso_profesor_fk_sql;
EXECUTE add_curso_profesor_fk_stmt;
DEALLOCATE PREPARE add_curso_profesor_fk_stmt;
