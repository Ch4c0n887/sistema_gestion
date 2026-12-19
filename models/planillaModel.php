<?php
if (!class_exists('mainModel')) {
    if (file_exists("./models/mainModel.php")) require_once "./models/mainModel.php";
    elseif (file_exists("../models/mainModel.php")) require_once "../models/mainModel.php";
    elseif (file_exists(__DIR__ . "/mainModel.php")) require_once __DIR__ . "/mainModel.php";
}

class planillaModel extends mainModel {

    public function limpiar_cadena_planilla($cadena) {
        $cadena = trim((string)$cadena);
        if (method_exists($this, 'clean_string')) {
            return self::clean_string($cadena);
        }
        if (method_exists($this, 'clean_string')) {
            return self::clean_string($cadena);
        }
        $cadena = stripslashes($cadena);
        $cadena = strip_tags($cadena);
        return trim($cadena);
    }

    public function asegurar_estructura_planilla() {
        try {
            $pdo = self::conectar();

            // Asegurar columnas de la tabla planilla
            $stmtPl = $pdo->query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'planilla'");
            $cols = $stmtPl ? $stmtPl->fetchAll(PDO::FETCH_COLUMN) : [];

            if (!in_array('codigo_planilla', $cols)) {
                $pdo->exec("ALTER TABLE planilla ADD COLUMN codigo_planilla VARCHAR(30) DEFAULT NULL AFTER cod_planilla");
            }
            if (!in_array('cod_curso_2', $cols)) {
                $pdo->exec("ALTER TABLE planilla ADD COLUMN cod_curso_2 INT DEFAULT NULL AFTER cod_curso");
            }
            if (!in_array('turno_2', $cols)) {
                $pdo->exec("ALTER TABLE planilla ADD COLUMN turno_2 VARCHAR(50) DEFAULT NULL AFTER turno");
            }
            if (!in_array('codigo_lapso', $cols)) {
                $pdo->exec("ALTER TABLE planilla ADD COLUMN codigo_lapso INT DEFAULT NULL AFTER cod_estudiante");
            }
            if (!in_array('estado', $cols)) {
                $pdo->exec("ALTER TABLE planilla ADD COLUMN estado VARCHAR(20) NOT NULL DEFAULT 'Activo'");
            }

            // Asegurar columnas de la tabla lapso
            $stmtLp = $pdo->query("SELECT COLUMN_NAME FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'lapso'");
            $colsLp = $stmtLp ? $stmtLp->fetchAll(PDO::FETCH_COLUMN) : [];

            if (!in_array('codigo', $colsLp)) {
                $pdo->exec("ALTER TABLE lapso ADD COLUMN codigo VARCHAR(30) DEFAULT NULL AFTER codigo_lapso");
            }
            if (!in_array('estado', $colsLp)) {
                $pdo->exec("ALTER TABLE lapso ADD COLUMN estado VARCHAR(20) NOT NULL DEFAULT 'Activo'");
            }
        } catch (Throwable $e) {}
    }

    public function verificar_curso_activo_model($cod_curso) {
        $sql = self::conectar()->prepare("
            SELECT c.codigo_curso, c.codigo, c.nombre_curso, c.turno, c.modalidad, c.cupo_maximo, c.estado,
                   p.nombre_programa, m.nombre AS nombre_motor
            FROM cursos c
            LEFT JOIN programa p ON c.codigo_programa = p.codigo_programa
            LEFT JOIN motor_asociado m ON p.codigo_motor_asociado = m.codigo_motor
            WHERE c.codigo_curso = :CursoID
        ");
        $sql->bindValue(":CursoID", (int)$cod_curso, PDO::PARAM_INT);
        $sql->execute();
        return $sql;
    }

    public function add_planilla_model($datos) {
        $this->asegurar_estructura_planilla();
        $pdo = self::conectar();

        $sql = $pdo->prepare("
            INSERT INTO planilla (
                codigo_planilla, fecha_inscripcion, turno, turno_2,
                cancelacion_ficha, cod_curso, cod_curso_2, cod_estudiante, codigo_lapso, estado
            ) VALUES (
                :CodigoPlanilla, :Fecha, :Turno1, :Turno2,
                :Ficha, :Curso1, :Curso2, :Estudiante, :Lapso, :Estado
            )
        ");

        $sql->bindValue(":CodigoPlanilla", '', PDO::PARAM_STR);
        $sql->bindValue(":Fecha", $datos['Fecha'], PDO::PARAM_STR);
        $sql->bindValue(":Turno1", $datos['Turno1'], PDO::PARAM_STR);

        if (!empty($datos['Turno2'])) {
            $sql->bindValue(":Turno2", $datos['Turno2'], PDO::PARAM_STR);
        } else {
            $sql->bindValue(":Turno2", null, PDO::PARAM_NULL);
        }

        $sql->bindValue(":Ficha", (int)$datos['Ficha'], PDO::PARAM_INT);
        $sql->bindValue(":Curso1", (int)$datos['Curso1'], PDO::PARAM_INT);

        if (!empty($datos['Curso2'])) {
            $sql->bindValue(":Curso2", (int)$datos['Curso2'], PDO::PARAM_INT);
        } else {
            $sql->bindValue(":Curso2", null, PDO::PARAM_NULL);
        }

        $sql->bindValue(":Estudiante", $datos['Estudiante'], PDO::PARAM_STR);
        $sql->bindValue(":Lapso", (int)$datos['Lapso'], PDO::PARAM_INT);
        $sql->bindValue(":Estado", $datos['Estado'], PDO::PARAM_STR);

        $sql->execute();
        self::guardar_codigo_autoincremental($pdo, "planilla", "codigo_planilla", "cod_planilla", $pdo->lastInsertId());
        return $sql;
    }

    public function update_planilla_model($datos) {
        $this->asegurar_estructura_planilla();
        $sql = self::conectar()->prepare("
            UPDATE planilla
            SET turno = :Turno1,
                turno_2 = :Turno2,
                cancelacion_ficha = :Ficha,
                cod_curso = :Curso1,
                cod_curso_2 = :Curso2,
                codigo_lapso = :Lapso,
                estado = :Estado
            WHERE cod_planilla = :ID
        ");

        $sql->bindValue(":Turno1", $datos['Turno1'], PDO::PARAM_STR);
        if (!empty($datos['Turno2'])) {
            $sql->bindValue(":Turno2", $datos['Turno2'], PDO::PARAM_STR);
        } else {
            $sql->bindValue(":Turno2", null, PDO::PARAM_NULL);
        }

        $sql->bindValue(":Ficha", (int)$datos['Ficha'], PDO::PARAM_INT);
        $sql->bindValue(":Curso1", (int)$datos['Curso1'], PDO::PARAM_INT);

        if (!empty($datos['Curso2'])) {
            $sql->bindValue(":Curso2", (int)$datos['Curso2'], PDO::PARAM_INT);
        } else {
            $sql->bindValue(":Curso2", null, PDO::PARAM_NULL);
        }

        $sql->bindValue(":Lapso", (int)$datos['Lapso'], PDO::PARAM_INT);
        $sql->bindValue(":Estado", $datos['Estado'], PDO::PARAM_STR);
        $sql->bindValue(":ID", (int)$datos['ID'], PDO::PARAM_INT);
        $sql->execute();
        return $sql;
    }

    public static function listar_datos_vista_inscritos_model() {
        $pdo = self::conectar();
        $datos = [
            'lapsos'          => [],
            'motores'         => [],
            'programas'       => [],
            'cursos'          => [],
            'planillas_lista' => []
        ];

        $datos['lapsos']    = $pdo->query("SELECT * FROM lapso ORDER BY codigo_lapso DESC")->fetchAll(PDO::FETCH_ASSOC);
        $datos['motores']   = $pdo->query("SELECT * FROM motor_asociado WHERE estado = 'Activo' ORDER BY nombre ASC")->fetchAll(PDO::FETCH_ASSOC);
        $datos['programas'] = $pdo->query("SELECT * FROM programa WHERE estado = 'Activo' ORDER BY nombre_programa ASC")->fetchAll(PDO::FETCH_ASSOC);
        $datos['cursos']    = $pdo->query("SELECT * FROM cursos WHERE estado = 'Activo' ORDER BY nombre_curso ASC")->fetchAll(PDO::FETCH_ASSOC);

        $planillas_raw = $pdo->query("
            SELECT p.*,
                   e.cedula, e.nombres, e.apellidos, e.fecha_nacimiento, e.sexo,
                   e.lugar_nacimiento, e.telefono, e.direccion_habitacion, e.correo,
                   e.profesion_oficio, e.trabaja, e.lugar_trabajo, e.carga_familiar,
                   e.religion, e.estudia, e.institucion, e.grado_instruccion,
                   c1.codigo_curso AS cod_curso_1, c1.nombre_curso AS nombre_curso_1, c1.seccion AS seccion_curso_1, c1.modalidad AS modalidad_1,
                   pr1.codigo_programa AS cod_programa_1, pr1.nombre_programa AS nombre_programa_1,
                   m1.codigo_motor AS cod_motor_1, m1.nombre AS nombre_motor_1,
                   c2.codigo_curso AS cod_curso_2_id, c2.nombre_curso AS nombre_curso_2, c2.seccion AS seccion_curso_2, c2.modalidad AS modalidad_2,
                   pr2.codigo_programa AS cod_programa_2, pr2.nombre_programa AS nombre_programa_2,
                   m2.codigo_motor AS cod_motor_2, m2.nombre AS nombre_motor_2,
                   l.codigo AS codigo_lapso_str, l.descripcion_lapso
            FROM planilla p
            INNER JOIN estudiante e ON p.cod_estudiante = e.cedula
            INNER JOIN cursos c1 ON p.cod_curso = c1.codigo_curso
            LEFT JOIN programa pr1 ON c1.codigo_programa = pr1.codigo_programa
            LEFT JOIN motor_asociado m1 ON pr1.codigo_motor_asociado = m1.codigo_motor
            LEFT JOIN cursos c2 ON p.cod_curso_2 = c2.codigo_curso
            LEFT JOIN programa pr2 ON c2.codigo_programa = pr2.codigo_programa
            LEFT JOIN motor_asociado m2 ON pr2.codigo_motor_asociado = m2.codigo_motor
            LEFT JOIN lapso l ON p.codigo_lapso = l.codigo_lapso
            WHERE COALESCE(p.archivado, 0) = 0 AND COALESCE(e.archivado, 0) = 0
            ORDER BY p.cod_planilla DESC
        ")->fetchAll(PDO::FETCH_ASSOC);

        foreach ($planillas_raw as $row) {
            $item1 = $row;
            $item1['num_curso']       = 1;
            $item1['codigo_curso']    = $row['cod_curso_1'];
            $item1['nombre_curso']    = $row['nombre_curso_1'];
            $item1['seccion_curso']   = $row['seccion_curso_1'];
            $item1['turno_actual']    = $row['turno'] ?: 'Mañana';
            $item1['codigo_programa'] = $row['cod_programa_1'];
            $item1['nombre_programa'] = $row['nombre_programa_1'];
            $item1['codigo_motor']    = $row['cod_motor_1'];
            $item1['nombre_motor']    = $row['nombre_motor_1'];
            $datos['planillas_lista'][] = $item1;

            if (!empty($row['cod_curso_2']) && !empty($row['cod_curso_2_id'])) {
                $item2 = $row;
                $item2['num_curso']       = 2;
                $item2['codigo_curso']    = $row['cod_curso_2_id'];
                $item2['nombre_curso']    = $row['nombre_curso_2'];
                $item2['seccion_curso']   = $row['seccion_curso_2'];
                $item2['turno_actual']    = $row['turno_2'] ?: 'Tarde';
                $item2['codigo_programa'] = $row['cod_programa_2'];
                $item2['nombre_programa'] = $row['nombre_programa_2'];
                $item2['codigo_motor']    = $row['cod_motor_2'];
                $item2['nombre_motor']    = $row['nombre_motor_2'];
                $datos['planillas_lista'][] = $item2;
            }
        }

        return $datos;
    }

    public static function listar_datos_vista_planilla_model() {
        $inst = new self();
        $inst->asegurar_estructura_planilla();
        $pdo = self::conectar();

        $datos = [
            'estudiantes' => [],
            'motores'     => [],
            'programas'   => [],
            'cursos'      => [],
            'lapsos'      => [],
            'planillas'   => []
        ];

        try {
            $datos['estudiantes'] = $pdo->query("SELECT cedula, nombres, apellidos, telefono FROM estudiante WHERE estado = 'Activo' AND COALESCE(archivado, 0) = 0")->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {}
        try {
            $datos['motores'] = $pdo->query("SELECT codigo_motor, codigo, nombre, descripcion FROM motor_asociado WHERE estado = 'Activo' ORDER BY nombre ASC")->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {}
        try {
            $datos['programas'] = $pdo->query("SELECT codigo_programa, nombre_programa, codigo_motor_asociado FROM programa WHERE estado = 'Activo' ORDER BY nombre_programa ASC")->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {}
        try {
            $datos['cursos'] = $pdo->query("SELECT codigo_curso, codigo, nombre_curso, seccion, codigo_programa, duracion, turno, modalidad, cupo_maximo FROM cursos WHERE estado = 'Activo' ORDER BY nombre_curso ASC, seccion ASC")->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {}
        try {
            $datos['lapsos'] = $pdo->query("SELECT * FROM lapso WHERE estado = 'Activo' ORDER BY codigo_lapso DESC")->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            try {
                $datos['lapsos'] = $pdo->query("SELECT * FROM lapso ORDER BY codigo_lapso DESC")->fetchAll(PDO::FETCH_ASSOC);
            } catch (Throwable $e2) {}
        }
        try {
            $datos['planillas'] = $pdo->query("
                SELECT pl.*,
                       e.nombres, e.apellidos,
                       c1.nombre_curso AS nombre_curso_1, c1.seccion AS seccion_curso_1,
                       c2.nombre_curso AS nombre_curso_2, c2.seccion AS seccion_curso_2,
                       l.codigo AS cod_lapso_txt, l.descripcion_lapso
                FROM planilla pl
                LEFT JOIN estudiante e ON pl.cod_estudiante = e.cedula
                LEFT JOIN cursos c1 ON pl.cod_curso = c1.codigo_curso
                LEFT JOIN cursos c2 ON pl.cod_curso_2 = c2.codigo_curso
                LEFT JOIN lapso l ON pl.codigo_lapso = l.codigo_lapso
                WHERE COALESCE(pl.archivado, 0) = 0 AND COALESCE(e.archivado, 0) = 0
                ORDER BY pl.cod_planilla DESC
            ")->fetchAll(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {}

        return $datos;
    }

    public function change_status_planilla_model($id, $nuevo) {
        $this->asegurar_estructura_planilla();
        $sql = self::conectar()->prepare("UPDATE planilla SET estado = :Estado WHERE cod_planilla = :ID");
        $sql->bindValue(":Estado", $nuevo, PDO::PARAM_STR);
        $sql->bindValue(":ID", (int)$id, PDO::PARAM_INT);
        $sql->execute();
        return $sql;
    }
}