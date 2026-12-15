UPDATE `cursos`
SET `turno` = IF(RAND() < 0.5, 'Mañana', 'Tarde');

ALTER TABLE `cursos`
  MODIFY COLUMN `turno` enum('Mañana','Tarde') NOT NULL DEFAULT 'Mañana';
