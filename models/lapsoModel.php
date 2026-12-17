<?php
if (!class_exists('mainModel')) {
    if (isset($peticionAjax) && $peticionAjax) {
        require_once "../models/mainModel.php";
    } else {
        require_once "./models/mainModel.php";
    }
}

class lapsoModel extends mainModel {

    public static function asegurar_estructura_archivados($conexion = null) {
        try {
            $pdo = $conexion ?: self::conectar();

            $colsEst = $pdo->query("SHOW COLUMNS FROM estudiante")->fetchAll(PDO::FETCH_COLUMN);
            if (!in_array('archivado', $colsEst, true)) {
                $pdo->exec("ALTER TABLE estudiante ADD COLUMN archivado TINYINT(1) NOT NULL DEFAULT 0 AFTER estado");
            }
            if (!in_array('fecha_archivado', $colsEst, true)) {
                $pdo->exec("ALTER TABLE estudiante ADD COLUMN fecha_archivado DATETIME DEFAULT NULL AFTER archivado");
            }
            if (!in_array('lapso_archivado', $colsEst, true)) {
                $pdo->exec("ALTER TABLE estudiante ADD COLUMN lapso_archivado INT DEFAULT NULL AFTER fecha_archivado");
            }

            $colsPl = $pdo->query("SHOW COLUMNS FROM planilla")->fetchAll(PDO::FETCH_COLUMN);
            if (!in_array('archivado', $colsPl, true)) {
                $pdo->exec("ALTER TABLE planilla ADD COLUMN archivado TINYINT(1) NOT NULL DEFAULT 0 AFTER estado");
            }
            if (!in_array('fecha_archivado', $colsPl, true)) {
                $pdo->exec("ALTER TABLE planilla ADD COLUMN fecha_archivado DATETIME DEFAULT NULL AFTER archivado");
            }
            if (!in_array('lapso_origen_archivo', $colsPl, true)) {
                $pdo->exec("ALTER TABLE planilla ADD COLUMN lapso_origen_archivo INT DEFAULT NULL AFTER fecha_archivado");
            }
        } catch (Throwable $e) {
            error_log('No se pudo asegurar estructura de archivados: ' . $e->getMessage());
        }
    }

    public static function obtener_lapso_por_id_model($id) {
        $sql = self::conectar()->prepare("SELECT * FROM lapso WHERE codigo_lapso = :ID LIMIT 1");
        $sql->bindValue(":ID", (int)$id, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_ASSOC);
    }

    public static function obtener_lapso_activo_actual_model() {
        $sql = self::conectar()->prepare("SELECT * FROM lapso WHERE estado = 'Activo' ORDER BY codigo_lapso DESC LIMIT 1");
        $sql->execute();
        return $sql->fetch(PDO::FETCH_ASSOC);
    }

    public static function listar_lapsos_activos_model() {
        $sql = self::conectar()->prepare("SELECT * FROM lapso WHERE estado = 'Activo' ORDER BY codigo_lapso DESC");
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function add_lapso_model($datos) {
        $pdo = self::conectar();

        if (($datos['Estado'] ?? 'Activo') === 'Activo') {
            $pdo->exec("UPDATE lapso SET estado = 'Inactivo' WHERE estado = 'Activo'");
        }

        $sql = $pdo->prepare("
            INSERT INTO lapso (codigo, descripcion_lapso, fecha_inicio, fecha_fin, fecha_lapso, estado)
            VALUES (:Codigo, :Descripcion, :Inicio, :Fin, :Inicio, :Estado)
        ");
        $sql->bindParam(":Codigo", $datos['Codigo']);
        $sql->bindParam(":Descripcion", $datos['Descripcion']);
        $sql->bindParam(":Inicio", $datos['Inicio']);
        $sql->bindParam(":Fin", $datos['Fin']);
        $sql->bindParam(":Estado", $datos['Estado']);
        $sql->execute();
        $id = (int)$pdo->lastInsertId();
        self::guardar_codigo_autoincremental($pdo, "lapso", "codigo", "codigo_lapso", $id);
        return $id;
    }

    public static function update_lapso_model($datos) {
        $pdo = self::conectar();

        if (($datos['Estado'] ?? 'Activo') === 'Activo') {
            $desactivar = $pdo->prepare("UPDATE lapso SET estado = 'Inactivo' WHERE codigo_lapso != :ID");
            $desactivar->bindParam(":ID", $datos['ID'], PDO::PARAM_INT);
            $desactivar->execute();
        }

        $sql = $pdo->prepare("
            UPDATE lapso
            SET descripcion_lapso = :Descripcion,
                fecha_inicio = :Inicio,
                fecha_fin = :Fin,
                fecha_lapso = :Inicio,
                estado = :Estado
            WHERE codigo_lapso = :ID
        ");
        $sql->bindParam(":Descripcion", $datos['Descripcion']);
        $sql->bindParam(":Inicio", $datos['Inicio']);
        $sql->bindParam(":Fin", $datos['Fin']);
        $sql->bindParam(":Estado", $datos['Estado']);
        $sql->bindParam(":ID", $datos['ID'], PDO::PARAM_INT);
        $sql->execute();
        return $sql;
    }

    public static function change_status_lapso_model($id, $nuevo) {
        $pdo = self::conectar();

        if ($nuevo === 'Activo') {
            $desactivar = $pdo->prepare("UPDATE lapso SET estado = 'Inactivo' WHERE codigo_lapso != :ID");
            $desactivar->bindParam(":ID", $id, PDO::PARAM_INT);
            $desactivar->execute();
        }

        $sql = $pdo->prepare("UPDATE lapso SET estado = :Estado WHERE codigo_lapso = :ID");
        $sql->bindParam(":Estado", $nuevo);
        $sql->bindParam(":ID", $id, PDO::PARAM_INT);
        $sql->execute();
        return $sql;
    }

    /**
     * Migración de lapsos:
     * - Estudiantes ACTIVOS con planilla ACTIVA (no archivados) pasan al lapso destino.
     * - Estudiantes INACTIVOS (o con planilla inactiva en el lapso de origen) pasan a
     *   la lista de ARCHIVADOS junto con su registro de estudiante y su planilla.
     */
    public static function migrar_lapso_planillas_model($origen, $destino) {
        $pdo = self::conectar();
        self::asegurar_estructura_archivados($pdo);

        $pdo->beginTransaction();
        try {
            // 1. Transferir al siguiente lapso solo las planillas activas de estudiantes activos
            $stmtMigrar = $pdo->prepare("
                UPDATE planilla p
                INNER JOIN estudiante e ON e.cedula = p.cod_estudiante
                SET p.codigo_lapso = :Destino
                WHERE p.codigo_lapso = :Origen
                  AND p.estado = 'Activo'
                  AND e.estado = 'Activo'
                  AND COALESCE(p.archivado, 0) = 0
                  AND COALESCE(e.archivado, 0) = 0
            ");
            $stmtMigrar->execute([
                ":Destino" => (int)$destino,
                ":Origen"  => (int)$origen
            ]);
            $migrados = $stmtMigrar->rowCount();

            // 2. Identificar estudiantes inactivos (o con planilla inactiva) del lapso de origen
            $stmtInactivos = $pdo->prepare("
                SELECT DISTINCT p.cod_planilla, e.cedula
                FROM planilla p
                INNER JOIN estudiante e ON e.cedula = p.cod_estudiante
                WHERE p.codigo_lapso = :Origen
                  AND COALESCE(p.archivado, 0) = 0
                  AND (e.estado <> 'Activo' OR p.estado <> 'Activo')
            ");
            $stmtInactivos->execute([":Origen" => (int)$origen]);
            $inactivosRows = $stmtInactivos->fetchAll(PDO::FETCH_ASSOC);

            $archivadosPlanillas   = 0;
            $archivadosEstudiantes = 0;

            if (!empty($inactivosRows)) {
                $cedulasArchivar = array_values(array_unique(array_column($inactivosRows, 'cedula')));

                // Archivar sus planillas del lapso de origen
                $stmtArchPl = $pdo->prepare("
                    UPDATE planilla p
                    INNER JOIN estudiante e ON e.cedula = p.cod_estudiante
                    SET p.archivado = 1,
                        p.estado = 'Inactivo',
                        p.fecha_archivado = NOW(),
                        p.lapso_origen_archivo = :OrigenGuardar
                    WHERE p.codigo_lapso = :OrigenFiltro
                      AND COALESCE(p.archivado, 0) = 0
                      AND (e.estado <> 'Activo' OR p.estado <> 'Activo')
                ");
                $stmtArchPl->execute([
                    ":OrigenGuardar" => (int)$origen,
                    ":OrigenFiltro"  => (int)$origen
                ]);
                $archivadosPlanillas = $stmtArchPl->rowCount();

                // Archivar el registro de cada estudiante involucrado
                $stmtArchEst = $pdo->prepare("
                    UPDATE estudiante
                    SET archivado = 1,
                        estado = 'Inactivo',
                        fecha_archivado = NOW(),
                        lapso_archivado = :Origen
                    WHERE cedula = :Cedula
                ");
                foreach ($cedulasArchivar as $ced) {
                    $stmtArchEst->execute([
                        ":Origen" => (int)$origen,
                        ":Cedula" => $ced
                    ]);
                    $archivadosEstudiantes++;
                }
            }

            $pdo->commit();
            return [
                "migrados"               => $migrados,
                "archivados_planillas"   => $archivadosPlanillas,
                "archivados_estudiantes" => $archivadosEstudiantes
            ];
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public static function listar_archivados_model() {
        $pdo = self::conectar();
        self::asegurar_estructura_archivados($pdo);

        $sql = $pdo->prepare("
            SELECT e.cedula, e.nombres, e.apellidos, e.telefono, e.correo, e.sexo,
                   e.fecha_nacimiento, e.lugar_nacimiento, e.direccion_habitacion,
                   e.grado_instruccion, e.profesion_oficio, e.estado AS estado_estudiante,
                   e.archivado AS estudiante_archivado,
                   COALESCE(p.fecha_archivado, e.fecha_archivado) AS fecha_archivado,
                   p.cod_planilla, p.codigo_planilla, p.fecha_inscripcion,
                   p.turno, p.turno_2, p.cancelacion_ficha, p.estado AS estado_planilla,
                   COALESCE(p.lapso_origen_archivo, p.codigo_lapso, e.lapso_archivado) AS id_lapso_origen,
                   c1.nombre_curso AS nombre_curso_1, c1.seccion AS seccion_curso_1,
                   c2.nombre_curso AS nombre_curso_2, c2.seccion AS seccion_curso_2,
                   l.descripcion_lapso AS lapso_origen_nombre
            FROM estudiante e
            LEFT JOIN planilla p ON p.cod_estudiante = e.cedula AND COALESCE(p.archivado, 0) = 1
            LEFT JOIN cursos c1 ON c1.codigo_curso = p.cod_curso
            LEFT JOIN cursos c2 ON c2.codigo_curso = p.cod_curso_2
            LEFT JOIN lapso l ON l.codigo_lapso = COALESCE(p.lapso_origen_archivo, p.codigo_lapso, e.lapso_archivado)
            WHERE COALESCE(e.archivado, 0) = 1 OR COALESCE(p.archivado, 0) = 1
            ORDER BY COALESCE(p.fecha_archivado, e.fecha_archivado) DESC, e.apellidos ASC
        ");
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function reactivar_archivado_model($cedula, $codPlanilla, $lapsoDestino) {
        $pdo = self::conectar();
        self::asegurar_estructura_archivados($pdo);

        $pdo->beginTransaction();
        try {
            $stmtEst = $pdo->prepare("
                UPDATE estudiante
                SET estado = 'Activo',
                    archivado = 0,
                    fecha_archivado = NULL,
                    lapso_archivado = NULL
                WHERE cedula = :Cedula
            ");
            $stmtEst->execute([":Cedula" => $cedula]);

            $planillasReactivadas = 0;
            if ((int)$codPlanilla > 0) {
                $stmtPl = $pdo->prepare("
                    UPDATE planilla
                    SET estado = 'Activo',
                        archivado = 0,
                        fecha_archivado = NULL,
                        lapso_origen_archivo = NULL,
                        codigo_lapso = :LapsoDestino
                    WHERE cod_planilla = :CodPlanilla
                      AND cod_estudiante = :Cedula
                ");
                $stmtPl->execute([
                    ":LapsoDestino" => (int)$lapsoDestino,
                    ":CodPlanilla"  => (int)$codPlanilla,
                    ":Cedula"       => $cedula
                ]);
                $planillasReactivadas = $stmtPl->rowCount();
            } else {
                $stmtPlAll = $pdo->prepare("
                    UPDATE planilla
                    SET estado = 'Activo',
                        archivado = 0,
                        fecha_archivado = NULL,
                        lapso_origen_archivo = NULL,
                        codigo_lapso = :LapsoDestino
                    WHERE cod_estudiante = :Cedula
                      AND COALESCE(archivado, 0) = 1
                ");
                $stmtPlAll->execute([
                    ":LapsoDestino" => (int)$lapsoDestino,
                    ":Cedula"       => $cedula
                ]);
                $planillasReactivadas = $stmtPlAll->rowCount();
            }

            $pdo->commit();
            return [
                "estudiante_actualizado" => $stmtEst->rowCount(),
                "planillas_reactivadas"  => $planillasReactivadas
            ];
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }
}