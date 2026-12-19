<?php
if (!class_exists('mainModel')) {
    if (file_exists("./models/mainModel.php")) require_once "./models/mainModel.php";
    elseif (file_exists("../models/mainModel.php")) require_once "../models/mainModel.php";
    elseif (file_exists(__DIR__ . "/mainModel.php")) require_once __DIR__ . "/mainModel.php";
}

class profesorModel extends mainModel {

    public static function validar_ubicacion_profesor_model($estado, $municipio, $parroquia) {
        $sql = self::conectar()->prepare("
            SELECT COUNT(*)
            FROM estado e
            INNER JOIN municipio m ON m.id_estado = e.id_estado
            INNER JOIN parroquia p ON p.id_municipio = m.id_municipio
            WHERE e.id_estado = :Estado
              AND m.id_municipio = :Municipio
              AND p.id_parroquia = :Parroquia
              AND e.estado = 'Activo'
              AND m.estado = 'Activo'
              AND p.estado = 'Activo'
        ");
        $sql->bindValue(":Estado", (int)$estado, PDO::PARAM_INT);
        $sql->bindValue(":Municipio", (int)$municipio, PDO::PARAM_INT);
        $sql->bindValue(":Parroquia", (int)$parroquia, PDO::PARAM_INT);
        $sql->execute();
        return (int)$sql->fetchColumn() === 1;
    }

    public static function asegurar_estructura_profesor() {
        $pdo = self::conectar();
        $cols = $pdo->query("SHOW COLUMNS FROM profesor")->fetchAll(PDO::FETCH_COLUMN);

        if (!in_array('edad', $cols)) {
            $pdo->exec("ALTER TABLE profesor ADD COLUMN edad INT DEFAULT NULL AFTER fecha_nacimiento");
        }
        if (!in_array('id_estado', $cols)) {
            $pdo->exec("ALTER TABLE profesor ADD COLUMN id_estado INT DEFAULT NULL AFTER correo_electronico");
        }
        if (!in_array('id_municipio', $cols)) {
            $pdo->exec("ALTER TABLE profesor ADD COLUMN id_municipio INT DEFAULT NULL AFTER id_estado");
        }
        if (!in_array('id_parroquia', $cols)) {
            $pdo->exec("ALTER TABLE profesor ADD COLUMN id_parroquia INT DEFAULT NULL AFTER id_municipio");
        }
        if (!in_array('codigo_especialidad', $cols)) {
            $pdo->exec("ALTER TABLE profesor ADD COLUMN codigo_especialidad INT DEFAULT NULL AFTER id_parroquia");
        }
        if (!in_array('cargo', $cols)) {
            $pdo->exec("ALTER TABLE profesor ADD COLUMN cargo ENUM('Docente','Administrativo','Director') NOT NULL DEFAULT 'Docente' AFTER codigo_especialidad");
        }
        if (!in_array('estado', $cols)) {
            $pdo->exec("ALTER TABLE profesor ADD COLUMN estado VARCHAR(20) NOT NULL DEFAULT 'Activo'");
        }
        if (!in_array('director_activo_unico', $cols)) {
            try {
                $pdo->exec("ALTER TABLE profesor ADD COLUMN director_activo_unico TINYINT GENERATED ALWAYS AS (IF(cargo = 'Director' AND estado = 'Activo', 1, NULL)) STORED AFTER cargo");
            } catch (Throwable $e) {}
        }
        try {
            $idx = $pdo->query("SHOW INDEX FROM profesor WHERE Key_name = 'uk_profesor_director_unico'")->fetchAll(PDO::FETCH_ASSOC);
            if (empty($idx)) {
                $pdo->exec("ALTER TABLE profesor ADD UNIQUE KEY uk_profesor_director_unico (director_activo_unico)");
            }
        } catch (Throwable $e) {}

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS profesor_curso (
              id_asignacion INT NOT NULL AUTO_INCREMENT,
              cedula_profesor VARCHAR(20) NOT NULL,
              codigo_curso INT NOT NULL,
              fecha_registro DATE NOT NULL,
              observacion VARCHAR(255) DEFAULT NULL,
              estado VARCHAR(20) NOT NULL DEFAULT 'Activo',
              PRIMARY KEY (id_asignacion),
              KEY idx_profesor_curso_profesor (cedula_profesor),
              KEY idx_profesor_curso_curso (codigo_curso),
              CONSTRAINT fk_profesor_curso_profesor
                FOREIGN KEY (cedula_profesor) REFERENCES profesor (cedula) ON DELETE CASCADE,
              CONSTRAINT fk_profesor_curso_curso
                FOREIGN KEY (codigo_curso) REFERENCES cursos (codigo_curso) ON DELETE RESTRICT
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci
        ");
    }

    public static function existe_director_activo_model($cedulaExcluir = '') {
        self::asegurar_estructura_profesor();
        $sql = self::conectar()->prepare("
            SELECT cedula, nombre_profesor, apellidos
            FROM profesor
            WHERE cargo = 'Director'
              AND estado = 'Activo'
              AND cedula <> :CedulaExcluir
            LIMIT 1
        ");
        $sql->bindValue(":CedulaExcluir", (string)$cedulaExcluir, PDO::PARAM_STR);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_ASSOC);
    }

    public static function obtener_profesor_por_cedula_model($cedula) {
        self::asegurar_estructura_profesor();
        $sql = self::conectar()->prepare("
            SELECT cedula, nombre_profesor, apellidos, cargo, estado
            FROM profesor
            WHERE cedula = :Cedula
            LIMIT 1
        ");
        $sql->bindValue(":Cedula", (string)$cedula, PDO::PARAM_STR);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_ASSOC);
    }

    // INTERFAZ 1: Guardar Profesor con Estado, Municipio, Parroquia, Especialidad y Cargo
    public static function add_profesor_con_especialidad_model($datos) {
        self::asegurar_estructura_profesor();
        $pdo = self::conectar();

        $sql = $pdo->prepare("
            INSERT INTO profesor (
                cedula, nombre_profesor, apellidos, fecha_nacimiento, edad, sexo,
                lugar_nacimiento, telefono, direccion_habitacion, correo_electronico,
                id_estado, id_municipio, id_parroquia,
                codigo_especialidad, cargo, estado
            ) VALUES (
                :Cedula, :Nombres, :Apellidos, :FechaNac, :Edad, :Sexo,
                :LugarNac, :Telefono, :Direccion, :Correo,
                :IdEstado, :IdMunicipio, :IdParroquia,
                :Especialidad, :Cargo, :Estado
            )
        ");
        $sql->bindValue(":Cedula", $datos['Cedula'], PDO::PARAM_STR);
        $sql->bindValue(":Nombres", $datos['Nombres'], PDO::PARAM_STR);
        $sql->bindValue(":Apellidos", $datos['Apellidos'], PDO::PARAM_STR);
        $sql->bindValue(":FechaNac", $datos['FechaNac'], $datos['FechaNac'] ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $sql->bindValue(":Edad", $datos['Edad'], $datos['Edad'] !== null ? PDO::PARAM_INT : PDO::PARAM_NULL);
        $sql->bindValue(":Sexo", $datos['Sexo'], PDO::PARAM_STR);
        $sql->bindValue(":LugarNac", $datos['LugarNac'], PDO::PARAM_STR);
        $sql->bindValue(":Telefono", $datos['Telefono'], PDO::PARAM_STR);
        $sql->bindValue(":Direccion", $datos['Direccion'], PDO::PARAM_STR);
        $sql->bindValue(":Correo", $datos['Correo'], PDO::PARAM_STR);
        $sql->bindValue(":IdEstado", !empty($datos['IdEstado']) ? (int)$datos['IdEstado'] : null, !empty($datos['IdEstado']) ? PDO::PARAM_INT : PDO::PARAM_NULL);
        $sql->bindValue(":IdMunicipio", !empty($datos['IdMunicipio']) ? (int)$datos['IdMunicipio'] : null, !empty($datos['IdMunicipio']) ? PDO::PARAM_INT : PDO::PARAM_NULL);
        $sql->bindValue(":IdParroquia", !empty($datos['IdParroquia']) ? (int)$datos['IdParroquia'] : null, !empty($datos['IdParroquia']) ? PDO::PARAM_INT : PDO::PARAM_NULL);
        $sql->bindValue(":Especialidad", (int)$datos['Especialidad'], PDO::PARAM_INT);
        $sql->bindValue(":Cargo", $datos['Cargo'], PDO::PARAM_STR);
        $sql->bindValue(":Estado", $datos['Estado'], PDO::PARAM_STR);
        $sql->execute();

        // Guardar también en la tabla relacional profesor_especialidad si existe
        try {
            $rel = $pdo->prepare("INSERT INTO profesor_especialidad (codigo_especialidad, cod_profesor) VALUES (:Esp, :Ced)");
            $rel->bindValue(":Esp", (int)$datos['Especialidad'], PDO::PARAM_INT);
            $rel->bindValue(":Ced", $datos['Cedula'], PDO::PARAM_STR);
            $rel->execute();
        } catch (Throwable $e) {}

        return $sql;
    }

    public static function obtener_profesor_para_curso_model($cedula) {
        self::asegurar_estructura_profesor();
        $sql = self::conectar()->prepare("
            SELECT p.cedula, p.nombre_profesor, p.apellidos, p.codigo_especialidad, p.cargo, p.estado,
                   e.descripcion AS nombre_especialidad
            FROM profesor p
            LEFT JOIN especialidad e ON p.codigo_especialidad = e.codigo_especialidad
            WHERE p.cedula = :Cedula
            LIMIT 1
        ");
        $sql->execute([":Cedula" => $cedula]);
        return $sql->fetch(PDO::FETCH_ASSOC);
    }

    public static function listar_motores_para_curso_model() {
        return self::conectar()->query("
            SELECT codigo_motor, nombre, estado
            FROM motor_asociado
            ORDER BY nombre
        ")->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function listar_programas_para_curso_model() {
        return self::conectar()->query("
            SELECT p.codigo_programa, p.nombre_programa, p.codigo_motor_asociado, p.estado
            FROM programa p
            INNER JOIN motor_asociado m ON m.codigo_motor = p.codigo_motor_asociado
            ORDER BY p.nombre_programa
        ")->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function listar_cursos_para_asignacion_model() {
        return self::conectar()->query("
            SELECT c.codigo_curso, c.nombre_curso, c.seccion, c.codigo_programa, c.estado,
                   p.codigo_motor_asociado, p.estado AS estado_programa, m.estado AS estado_motor
            FROM cursos c
            INNER JOIN programa p ON p.codigo_programa = c.codigo_programa
            INNER JOIN motor_asociado m ON m.codigo_motor = p.codigo_motor_asociado
            ORDER BY m.nombre, p.nombre_programa, c.nombre_curso, c.seccion
        ")->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function validar_curso_para_asignacion_model($idCurso, $idPrograma, $idMotor, $soloActivos = true) {
        $sql = self::conectar()->prepare("
            SELECT COUNT(*)
            FROM cursos c
            INNER JOIN programa p ON p.codigo_programa = c.codigo_programa
            INNER JOIN motor_asociado m ON m.codigo_motor = p.codigo_motor_asociado
            WHERE c.codigo_curso = :Curso
              AND p.codigo_programa = :Programa
              AND m.codigo_motor = :Motor
              AND (:SoloActivos = 0 OR (c.estado = 'Activo' AND p.estado = 'Activo' AND m.estado = 'Activo'))
        ");
        $sql->execute([
            ":Curso" => (int)$idCurso,
            ":Programa" => (int)$idPrograma,
            ":Motor" => (int)$idMotor,
            ":SoloActivos" => $soloActivos ? 1 : 0
        ]);
        return (int)$sql->fetchColumn() === 1;
    }

    public static function existe_asignacion_curso_model($cedula, $idCurso, $idExcluir = 0) {
        $sql = self::conectar()->prepare("
            SELECT COUNT(*)
            FROM profesor_curso
            WHERE cedula_profesor = :Cedula
              AND codigo_curso = :Curso
              AND estado = 'Activo'
              AND id_asignacion <> :ID
        ");
        $sql->bindValue(":Cedula", $cedula, PDO::PARAM_STR);
        $sql->bindValue(":Curso", (int)$idCurso, PDO::PARAM_INT);
        $sql->bindValue(":ID", (int)$idExcluir, PDO::PARAM_INT);
        $sql->execute();
        return (int)$sql->fetchColumn() > 0;
    }

    public static function guardar_asignacion_curso_model($datos) {
        $sql = self::conectar()->prepare("
            INSERT INTO profesor_curso (cedula_profesor, codigo_curso, fecha_registro, observacion, estado)
            VALUES (:Cedula, :Curso, :Fecha, :Observacion, 'Activo')
        ");
        $sql->execute([
            ":Cedula" => $datos['Cedula'],
            ":Curso" => (int)$datos['Curso'],
            ":Fecha" => $datos['Fecha'],
            ":Observacion" => $datos['Observacion']
        ]);
        return $sql;
    }

    public static function obtener_asignacion_curso_model($id) {
        $sql = self::conectar()->prepare("
            SELECT pc.id_asignacion, pc.cedula_profesor, pc.codigo_curso, pc.fecha_registro,
                   pc.observacion, pc.estado, c.codigo_programa, p.codigo_motor_asociado
            FROM profesor_curso pc
            INNER JOIN cursos c ON c.codigo_curso = pc.codigo_curso
            INNER JOIN programa p ON p.codigo_programa = c.codigo_programa
            WHERE pc.id_asignacion = :ID
            LIMIT 1
        ");
        $sql->bindValue(":ID", (int)$id, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_ASSOC);
    }

    public static function listar_profesores_para_curso_model() {
        self::asegurar_estructura_profesor();
        return self::conectar()->query("
            SELECT p.cedula, p.nombre_profesor, p.apellidos, p.cargo, e.descripcion AS nombre_especialidad
            FROM profesor p
            INNER JOIN especialidad e ON p.codigo_especialidad = e.codigo_especialidad
            WHERE p.estado = 'Activo' AND e.estado = 'Activo'
            ORDER BY FIELD(p.cargo, 'Docente', 'Director', 'Administrativo'), p.apellidos, p.nombre_profesor
        ")->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function listar_asignaciones_curso_model() {
        self::asegurar_estructura_profesor();
        return self::conectar()->query("
            SELECT pc.id_asignacion, pc.cedula_profesor, pc.codigo_curso,
                   pc.fecha_registro, pc.observacion, pc.estado,
                   p.nombre_profesor, p.apellidos, p.cargo,
                   e.descripcion AS nombre_especialidad,
                   c.nombre_curso, c.seccion, c.estado AS estado_curso,
                   pr.codigo_programa, pr.nombre_programa, pr.codigo_motor_asociado,
                   pr.estado AS estado_programa,
                   m.codigo_motor, m.nombre AS nombre_motor, m.estado AS estado_motor
            FROM profesor_curso pc
            INNER JOIN profesor p ON pc.cedula_profesor = p.cedula
            LEFT JOIN especialidad e ON p.codigo_especialidad = e.codigo_especialidad
            INNER JOIN cursos c ON pc.codigo_curso = c.codigo_curso
            INNER JOIN programa pr ON c.codigo_programa = pr.codigo_programa
            INNER JOIN motor_asociado m ON pr.codigo_motor_asociado = m.codigo_motor
            ORDER BY pc.id_asignacion DESC
        ")->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function update_profesor_model($datos) {
        self::asegurar_estructura_profesor();
        $sql = self::conectar()->prepare("
            UPDATE profesor
            SET nombre_profesor = :Nombres,
                apellidos = :Apellidos,
                telefono = :Telefono,
                direccion_habitacion = :Direccion,
                lugar_nacimiento = :LugarNac,
                correo_electronico = :Correo,
                id_estado = :IdEstado,
                id_municipio = :IdMunicipio,
                id_parroquia = :IdParroquia,
                codigo_especialidad = :Especialidad,
                cargo = :Cargo,
                estado = :Estado
            WHERE cedula = :Cedula
        ");
        $sql->bindValue(":Nombres", $datos['Nombres'], PDO::PARAM_STR);
        $sql->bindValue(":Apellidos", $datos['Apellidos'], PDO::PARAM_STR);
        $sql->bindValue(":Telefono", $datos['Telefono'], PDO::PARAM_STR);
        $sql->bindValue(":Direccion", $datos['Direccion'], PDO::PARAM_STR);
        $sql->bindValue(":LugarNac", $datos['LugarNac'], PDO::PARAM_STR);
        $sql->bindValue(":Correo", $datos['Correo'], PDO::PARAM_STR);
        $sql->bindValue(":IdEstado", !empty($datos['IdEstado']) ? (int)$datos['IdEstado'] : null, !empty($datos['IdEstado']) ? PDO::PARAM_INT : PDO::PARAM_NULL);
        $sql->bindValue(":IdMunicipio", !empty($datos['IdMunicipio']) ? (int)$datos['IdMunicipio'] : null, !empty($datos['IdMunicipio']) ? PDO::PARAM_INT : PDO::PARAM_NULL);
        $sql->bindValue(":IdParroquia", !empty($datos['IdParroquia']) ? (int)$datos['IdParroquia'] : null, !empty($datos['IdParroquia']) ? PDO::PARAM_INT : PDO::PARAM_NULL);
        $sql->bindValue(":Especialidad", (int)$datos['Especialidad'], PDO::PARAM_INT);
        $sql->bindValue(":Cargo", $datos['Cargo'], PDO::PARAM_STR);
        $sql->bindValue(":Estado", $datos['Estado'], PDO::PARAM_STR);
        $sql->bindValue(":Cedula", $datos['Cedula'], PDO::PARAM_STR);
        $sql->execute();
        return $sql;
    }

    public static function change_status_profesor_model($cedula, $nuevo) {
        self::asegurar_estructura_profesor();
        $sql = self::conectar()->prepare("UPDATE profesor SET estado = :Estado WHERE cedula = :Cedula");
        $sql->bindValue(":Estado", $nuevo, PDO::PARAM_STR);
        $sql->bindValue(":Cedula", $cedula, PDO::PARAM_STR);
        $sql->execute();
        return $sql;
    }

    public static function update_asignacion_curso_model($datos) {
        $sql = self::conectar()->prepare("
            UPDATE profesor_curso
            SET codigo_curso = :Curso,
                fecha_registro = :Fecha,
                observacion = :Observacion,
                estado = :Estado
            WHERE id_asignacion = :ID
        ");
        $sql->execute([
            ":Curso" => (int)$datos['Curso'],
            ":Fecha" => $datos['Fecha'],
            ":Observacion" => $datos['Observacion'],
            ":Estado" => $datos['Estado'],
            ":ID" => (int)$datos['ID']
        ]);
        return $sql;
    }

    public static function listar_datos_vista_profesor_model() {
        self::asegurar_estructura_profesor();
        $pdo = self::conectar();
        $datos = [
            'director_activo' => null,
            'estados'         => [],
            'municipios'      => [],
            'parroquias'      => [],
            'especialidades'  => [],
            'profesores'      => []
        ];

        try { $datos['director_activo'] = self::existe_director_activo_model(); } catch (Throwable $e) {}
        try {
            $datos['estados'] = $pdo->query("SELECT id_estado, codigo_estado, nombre_estado FROM estado WHERE estado = 'Activo' ORDER BY nombre_estado ASC")->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {}
        try {
            $datos['municipios'] = $pdo->query("SELECT id_municipio, codigo_municipio, nombre_municipio, id_estado FROM municipio WHERE estado = 'Activo' ORDER BY nombre_municipio ASC")->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {}
        try {
            $datos['parroquias'] = $pdo->query("SELECT id_parroquia, codigo_parroquia, nombre_parroquia, id_municipio FROM parroquia WHERE estado = 'Activo' ORDER BY nombre_parroquia ASC")->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {}
        try {
            $datos['especialidades'] = $pdo->query("
                SELECT e.*, ac.nombre_area_conocimiento
                FROM especialidad e
                LEFT JOIN area_conocimiento ac ON e.id_area_conocimiento = ac.id_area_conocimiento
                WHERE e.estado = 'Activo'
                ORDER BY e.descripcion ASC
            ")->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {}
        try {
            $datos['profesores'] = $pdo->query("
                SELECT p.*,
                       est.nombre_estado,
                       mun.nombre_municipio,
                       par.nombre_parroquia,
                       e.codigo AS cod_esp_txt, e.descripcion AS nombre_especialidad,
                       ac.nombre_area_conocimiento
                FROM profesor p
                LEFT JOIN estado est ON p.id_estado = est.id_estado
                LEFT JOIN municipio mun ON p.id_municipio = mun.id_municipio
                LEFT JOIN parroquia par ON p.id_parroquia = par.id_parroquia
                LEFT JOIN especialidad e ON p.codigo_especialidad = e.codigo_especialidad
                LEFT JOIN area_conocimiento ac ON e.id_area_conocimiento = ac.id_area_conocimiento
                ORDER BY FIELD(p.cargo, 'Director', 'Administrativo', 'Docente'), p.apellidos ASC
            ")->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {}

        return $datos;
    }

    public static function listar_profesores_activos_directorio_model() {
        self::asegurar_estructura_profesor();
        $sql = self::conectar()->prepare("
            SELECT p.cedula, p.nombre_profesor, p.apellidos, p.lugar_nacimiento,
                   p.direccion_habitacion, p.telefono, p.correo_electronico,
                   e.descripcion AS nombre_especialidad,
                   asignaciones.cursos_asignados
            FROM profesor p
            LEFT JOIN especialidad e ON e.codigo_especialidad = p.codigo_especialidad
            LEFT JOIN (
                SELECT pc.cedula_profesor,
                       GROUP_CONCAT(
                           DISTINCT CONCAT(m.nombre, ' / ', pr.nombre_programa, ' / ', c.nombre_curso, ' (Sección ', c.seccion, ')')
                           ORDER BY m.nombre, pr.nombre_programa, c.nombre_curso, c.seccion
                           SEPARATOR ' | '
                       ) AS cursos_asignados
                FROM profesor_curso pc
                INNER JOIN cursos c ON c.codigo_curso = pc.codigo_curso
                INNER JOIN programa pr ON pr.codigo_programa = c.codigo_programa
                INNER JOIN motor_asociado m ON m.codigo_motor = pr.codigo_motor_asociado
                WHERE pc.estado = 'Activo'
                GROUP BY pc.cedula_profesor
            ) asignaciones ON asignaciones.cedula_profesor = p.cedula
            WHERE p.estado = 'Activo'
            ORDER BY p.apellidos ASC, p.nombre_profesor ASC
        ");
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function change_status_asignacion_curso_model($id, $nuevo) {
        $sql = self::conectar()->prepare("
            UPDATE profesor_curso
            SET estado = :Estado
            WHERE id_asignacion = :ID
        ");
        $sql->execute([":Estado" => $nuevo, ":ID" => (int)$id]);
        return $sql;
    }
}