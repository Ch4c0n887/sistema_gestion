ALTER TABLE `cursos`
  ADD COLUMN `seccion` varchar(50) NOT NULL DEFAULT 'Única' AFTER `nombre_curso`,
  DROP INDEX `uk_curso_programa_nombre`,
  ADD UNIQUE KEY `uk_curso_programa_nombre_seccion` (`codigo_programa`, `nombre_curso`, `seccion`);
