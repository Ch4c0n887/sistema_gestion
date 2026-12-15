UPDATE `cursos`
SET `duracion` = 'Anual'
WHERE `duracion` IS NULL OR TRIM(`duracion`) <> 'Anual';
