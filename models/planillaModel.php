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

        $nextId = (int)$pdo->query("SELECT COALESCE(MAX(cod_planilla), 0) + 1 FROM planilla")->fetchColumn();

        $sql = $pdo->prepare("
            INSERT INTO planilla (
                cod_planilla, codigo_planilla, fecha_inscripcion, turno, turno_2,
                cancelacion_ficha, cod_curso, cod_curso_2, cod_estudiante, codigo_lapso, estado
            ) VALUES (
                :Id, :CodigoPlanilla, :Fecha, :Turno1, :Turno2,
                :Ficha, :Curso1, :Curso2, :Estudiante, :Lapso, :Estado
            )
        ");

        $sql->bindValue(":Id", $nextId, PDO::PARAM_INT);
        $sql->bindValue(":CodigoPlanilla", $datos['CodigoPlanilla'], PDO::PARAM_STR);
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

    public function change_status_planilla_model($id, $nuevo) {
        $this->asegurar_estructura_planilla();
        $sql = self::conectar()->prepare("UPDATE planilla SET estado = :Estado WHERE cod_planilla = :ID");
        $sql->bindValue(":Estado", $nuevo, PDO::PARAM_STR);
        $sql->bindValue(":ID", (int)$id, PDO::PARAM_INT);
        $sql->execute();
        return $sql;
    }
}