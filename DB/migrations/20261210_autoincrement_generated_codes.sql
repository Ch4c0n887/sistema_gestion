START TRANSACTION;

UPDATE area_conocimiento
SET codigo_area_conocimiento = CAST(id_area_conocimiento AS CHAR);

UPDATE area_de_formacion
SET codigo = CAST(codigo_area_formacion AS CHAR);

UPDATE cursos
SET codigo = CAST(codigo_curso AS CHAR);

UPDATE especialidad
SET codigo = CAST(codigo_especialidad AS CHAR);

UPDATE estado
SET codigo_estado = CAST(id_estado AS CHAR);

UPDATE grado_instruccion
SET codigo_grado = CAST(id_grado AS CHAR);

UPDATE institucion_educativa
SET codigo_institucion = CAST(id_institucion AS CHAR);

UPDATE lapso
SET codigo = CAST(codigo_lapso AS CHAR);

UPDATE motor_asociado
SET codigo = CAST(codigo_motor AS CHAR);

UPDATE municipio
SET codigo_municipio = CAST(id_municipio AS CHAR);

UPDATE parroquia
SET codigo_parroquia = CAST(id_parroquia AS CHAR);

UPDATE planilla
SET codigo_planilla = CAST(cod_planilla AS CHAR);

COMMIT;
