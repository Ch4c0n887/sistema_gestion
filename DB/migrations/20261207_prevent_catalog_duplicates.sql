-- Run once: unify duplicate programs under the same motor, preserving course assignments.
START TRANSACTION;

CREATE TEMPORARY TABLE tmp_programa_duplicates AS
SELECT
    codigo_motor_asociado,
    LOWER(TRIM(nombre_programa)) AS nombre_normalizado,
    MIN(codigo_programa) AS codigo_programa_conservar
FROM programa
GROUP BY codigo_motor_asociado, LOWER(TRIM(nombre_programa))
HAVING COUNT(*) > 1;

UPDATE cursos c
INNER JOIN programa p ON p.codigo_programa = c.codigo_programa
INNER JOIN tmp_programa_duplicates d
    ON d.codigo_motor_asociado = p.codigo_motor_asociado
   AND d.nombre_normalizado = LOWER(TRIM(p.nombre_programa))
SET c.codigo_programa = d.codigo_programa_conservar
WHERE p.codigo_programa <> d.codigo_programa_conservar;

DELETE p
FROM programa p
INNER JOIN tmp_programa_duplicates d
    ON d.codigo_motor_asociado = p.codigo_motor_asociado
   AND d.nombre_normalizado = LOWER(TRIM(p.nombre_programa))
WHERE p.codigo_programa <> d.codigo_programa_conservar;

DROP TEMPORARY TABLE tmp_programa_duplicates;
COMMIT;

ALTER TABLE motor_asociado
    ADD UNIQUE KEY uk_motor_nombre (nombre);

ALTER TABLE programa
    ADD UNIQUE KEY uk_programa_motor_nombre (codigo_motor_asociado, nombre_programa);

ALTER TABLE cursos
    ADD UNIQUE KEY uk_curso_programa_nombre (codigo_programa, nombre_curso);
