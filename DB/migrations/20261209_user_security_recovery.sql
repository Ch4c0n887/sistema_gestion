ALTER TABLE usuario
    ADD COLUMN usuario_intentos_fallidos TINYINT UNSIGNED NOT NULL DEFAULT 0,
    ADD COLUMN usuario_bloqueado TINYINT(1) NOT NULL DEFAULT 0;

CREATE TABLE usuario_preguntas_seguridad (
    usuario_id INT NOT NULL,
    pregunta_1 TINYINT UNSIGNED NOT NULL,
    respuesta_1_hash VARCHAR(255) NOT NULL,
    pregunta_2 TINYINT UNSIGNED NOT NULL,
    respuesta_2_hash VARCHAR(255) NOT NULL,
    pregunta_3 TINYINT UNSIGNED NOT NULL,
    respuesta_3_hash VARCHAR(255) NOT NULL,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (usuario_id),
    CONSTRAINT fk_usuario_preguntas_seguridad_usuario
        FOREIGN KEY (usuario_id) REFERENCES usuario (usuario_id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
