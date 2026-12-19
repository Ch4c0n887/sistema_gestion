<?php
if (!class_exists('mainModel')) {
    if (isset($peticionAjax) && $peticionAjax) {
        require_once "../models/mainModel.php";
    } else {
        require_once "./models/mainModel.php";
    }
}

class lapsoModel extends mainModel {

    private static $lapsosSincronizados = false;
    private static $ultimoResultadoSync = [
        'desactivados' => [],
        'activado'     => null
    ];

    public static function asegurar_estructura_lapso($conexion = null) {
        try {
            $pdo = $conexion ?: self::conectar();

            $stCol = $pdo->prepare("
                SELECT COUNT(*)
                FROM information_schema.columns
                WHERE table_schema = DATABASE()
                  AND table_name = 'lapso'
                  AND column_name = 'desactivado_manual'
            ");
            $stCol->execute();
            if ((int)$stCol->fetchColumn() === 0) {
                $pdo->exec("ALTER TABLE lapso ADD COLUMN desactivado_manual TINYINT(1) NOT NULL DEFAULT 0 AFTER estado");
            }

            $stNull = $pdo->prepare("
                SELECT COUNT(*)
                FROM information_schema.columns
                WHERE table_schema = DATABASE()
                  AND table_name = 'lapso'
                  AND column_name IN ('fecha_inicio', 'fecha_fin', 'fecha_lapso')
                  AND is_nullable = 'NO'
            ");
            $stNull->execute();
            if ((int)$stNull->fetchColumn() > 0) {
                $pdo->exec("
                    ALTER TABLE lapso
                        MODIFY COLUMN fecha_inicio DATE DEFAULT NULL,
                        MODIFY COLUMN fecha_fin DATE DEFAULT NULL,
                        MODIFY COLUMN fecha_lapso DATE DEFAULT NULL
                ");
            }
        } catch (Throwable $e) {
            error_log('No se pudo asegurar estructura de lapso: ' . $e->getMessage());
        }
    }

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

    /**
     * Sincroniza la vigencia de los lapsos según la fecha actual:
     * 1) Si un lapso activo superó su fecha_fin, se desactiva automáticamente.
     * 2) Si no queda ningún lapso activo, activa el siguiente lapso SOLO si tiene
     *    fecha_inicio y fecha_fin configuradas, está vigente hoy y no fue desactivado manualmente.
     */
    public static function sincronizar_lapsos_por_fecha_model($forzar = false) {
        if (self::$lapsosSincronizados && !$forzar) {
            return self::$ultimoResultadoSync;
        }
        self::$lapsosSincronizados = true;

        $resultado = [
            'desactivados' => [],
            'activado'     => null
        ];

        try {
            $pdo = self::conectar();
            self::asegurar_estructura_lapso($pdo);
            $hoy = date('Y-m-d');

            // 1. Buscar y desactivar lapsos activos vencidos (fecha_fin < hoy)
            $stmtVencidos = $pdo->prepare("
                SELECT codigo_lapso, descripcion_lapso, fecha_fin
                FROM lapso
                WHERE estado = 'Activo'
                  AND fecha_fin IS NOT NULL
                  AND YEAR(fecha_fin) > 0
                  AND fecha_fin < :Hoy
            ");
            $stmtVencidos->execute([':Hoy' => $hoy]);
            $vencidos = $stmtVencidos->fetchAll(PDO::FETCH_ASSOC);

            if (!empty($vencidos)) {
                $stmtDesactivar = $pdo->prepare("
                    UPDATE lapso
                    SET estado = 'Inactivo'
                    WHERE codigo_lapso = :ID
                ");
                foreach ($vencidos as $v) {
                    $stmtDesactivar->execute([':ID' => (int)$v['codigo_lapso']]);
                    $resultado['desactivados'][] = $v;
                    self::registrar_movimiento_model(
                        'Lapsos',
                        'Desactivación automática',
                        "El lapso '" . ($v['descripcion_lapso'] ?? '') . "' (#" . (int)$v['codigo_lapso'] . ") superó su fecha límite (" . ($v['fecha_fin'] ?? '') . ") y se desactivó automáticamente.",
                        (string)$v['codigo_lapso'],
                        [
                            'usuario_id'       => null,
                            'usuario_username' => 'Sistema',
                            'usuario_nombre'   => 'Control automático de lapsos'
                        ]
                    );
                }
            }

            // 2. Si no hay ningún lapso activo, activar uno programado SOLO si tiene fechas configuradas y vigentes hoy
            $activosActuales = (int)$pdo->query("SELECT COUNT(*) FROM lapso WHERE estado = 'Activo'")->fetchColumn();
            if ($activosActuales === 0) {
                $stmtSiguiente = $pdo->prepare("
                    SELECT codigo_lapso, descripcion_lapso, fecha_inicio, fecha_fin
                    FROM lapso
                    WHERE estado = 'Inactivo'
                      AND COALESCE(desactivado_manual, 0) = 0
                      AND fecha_inicio IS NOT NULL
                      AND fecha_fin IS NOT NULL
                      AND YEAR(fecha_inicio) > 0
                      AND YEAR(fecha_fin) > 0
                      AND fecha_inicio <= :HoyInicio
                      AND fecha_fin >= :HoyFin
                    ORDER BY fecha_inicio ASC, codigo_lapso ASC
                    LIMIT 1
                ");
                $stmtSiguiente->execute([
                    ':HoyInicio' => $hoy,
                    ':HoyFin'    => $hoy
                ]);
                $siguiente = $stmtSiguiente->fetch(PDO::FETCH_ASSOC);

                if ($siguiente) {
                    $stmtActivar = $pdo->prepare("
                        UPDATE lapso
                        SET estado = 'Activo',
                            desactivado_manual = 0
                        WHERE codigo_lapso = :ID
                    ");
                    $stmtActivar->execute([':ID' => (int)$siguiente['codigo_lapso']]);
                    $resultado['activado'] = $siguiente;

                    self::registrar_movimiento_model(
                        'Lapsos',
                        'Activación automática',
                        "Se activó automáticamente el lapso '" . ($siguiente['descripcion_lapso'] ?? '') . "' (#" . (int)$siguiente['codigo_lapso'] . ", vigente del " . ($siguiente['fecha_inicio'] ?? '') . " al " . ($siguiente['fecha_fin'] ?? '') . ").",
                        (string)$siguiente['codigo_lapso'],
                        [
                            'usuario_id'       => null,
                            'usuario_username' => 'Sistema',
                            'usuario_nombre'   => 'Control automático de lapsos'
                        ]
                    );
                }
            }
        } catch (Throwable $e) {
            error_log('Error al sincronizar lapsos por fecha: ' . $e->getMessage());
        }

        self::$ultimoResultadoSync = $resultado;
        return $resultado;
    }

    public static function obtener_lapso_por_id_model($id) {
        self::asegurar_estructura_lapso();
        $sql = self::conectar()->prepare("SELECT * FROM lapso WHERE codigo_lapso = :ID LIMIT 1");
        $sql->bindValue(":ID", (int)$id, PDO::PARAM_INT);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_ASSOC);
    }

    public static function obtener_lapso_activo_actual_model() {
        self::sincronizar_lapsos_por_fecha_model();
        $sql = self::conectar()->prepare("SELECT * FROM lapso WHERE estado = 'Activo' ORDER BY codigo_lapso DESC LIMIT 1");
        $sql->execute();
        return $sql->fetch(PDO::FETCH_ASSOC);
    }

    public static function listar_lapsos_con_inscritos_model() {
        $pdo = self::conectar();
        self::asegurar_estructura_lapso($pdo);
        self::asegurar_estructura_archivados($pdo);
        $sql = $pdo->prepare("
            SELECT l.*,
                   (SELECT COUNT(*) FROM planilla pl WHERE pl.codigo_lapso = l.codigo_lapso AND COALESCE(pl.archivado, 0) = 0) AS total_inscritos
            FROM lapso l
            ORDER BY l.codigo_lapso DESC
        ");
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function listar_lapsos_activos_model() {
        self::sincronizar_lapsos_por_fecha_model();
        $sql = self::conectar()->prepare("SELECT * FROM lapso WHERE estado = 'Activo' ORDER BY codigo_lapso DESC");
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function add_lapso_model($datos) {
        $pdo = self::conectar();
        self::asegurar_estructura_lapso($pdo);

        if (($datos['Estado'] ?? 'Activo') === 'Activo') {
            $pdo->exec("UPDATE lapso SET estado = 'Inactivo' WHERE estado = 'Activo'");
        }

        $inicio = !empty($datos['Inicio']) ? $datos['Inicio'] : null;
        $fin    = !empty($datos['Fin']) ? $datos['Fin'] : null;
        $desactManual = isset($datos['DesactivadoManual']) ? (int)$datos['DesactivadoManual'] : 0;

        $sql = $pdo->prepare("
            INSERT INTO lapso (codigo, descripcion_lapso, fecha_inicio, fecha_fin, fecha_lapso, estado, desactivado_manual)
            VALUES (:Codigo, :Descripcion, :Inicio, :Fin, :FechaLapso, :Estado, :DesactManual)
        ");
        $sql->bindValue(":Codigo", $datos['Codigo'], PDO::PARAM_STR);
        $sql->bindValue(":Descripcion", $datos['Descripcion'], PDO::PARAM_STR);
        $sql->bindValue(":Inicio", $inicio, $inicio !== null ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $sql->bindValue(":Fin", $fin, $fin !== null ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $sql->bindValue(":FechaLapso", $inicio, $inicio !== null ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $sql->bindValue(":Estado", $datos['Estado'], PDO::PARAM_STR);
        $sql->bindValue(":DesactManual", $desactManual, PDO::PARAM_INT);
        $sql->execute();
        $id = (int)$pdo->lastInsertId();
        self::guardar_codigo_autoincremental($pdo, "lapso", "codigo", "codigo_lapso", $id);
        return $id;
    }

    public static function update_lapso_model($datos) {
        $pdo = self::conectar();
        self::asegurar_estructura_lapso($pdo);

        if (($datos['Estado'] ?? 'Activo') === 'Activo') {
            $desactivar = $pdo->prepare("UPDATE lapso SET estado = 'Inactivo' WHERE codigo_lapso != :ID");
            $desactivar->bindValue(":ID", (int)$datos['ID'], PDO::PARAM_INT);
            $desactivar->execute();
        }

        $inicio = !empty($datos['Inicio']) ? $datos['Inicio'] : null;
        $fin    = !empty($datos['Fin']) ? $datos['Fin'] : null;
        $desactManual = isset($datos['DesactivadoManual']) ? (int)$datos['DesactivadoManual'] : 0;

        $sql = $pdo->prepare("
            UPDATE lapso
            SET descripcion_lapso = :Descripcion,
                fecha_inicio = :Inicio,
                fecha_fin = :Fin,
                fecha_lapso = :FechaLapso,
                estado = :Estado,
                desactivado_manual = :DesactManual
            WHERE codigo_lapso = :ID
        ");
        $sql->bindValue(":Descripcion", $datos['Descripcion'], PDO::PARAM_STR);
        $sql->bindValue(":Inicio", $inicio, $inicio !== null ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $sql->bindValue(":Fin", $fin, $fin !== null ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $sql->bindValue(":FechaLapso", $inicio, $inicio !== null ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $sql->bindValue(":Estado", $datos['Estado'], PDO::PARAM_STR);
        $sql->bindValue(":DesactManual", $desactManual, PDO::PARAM_INT);
        $sql->bindValue(":ID", (int)$datos['ID'], PDO::PARAM_INT);
        $sql->execute();
        return $sql;
    }

    public static function change_status_lapso_model($id, $nuevo) {
        $pdo = self::conectar();
        self::asegurar_estructura_lapso($pdo);

        if ($nuevo === 'Activo') {
            $desactivar = $pdo->prepare("UPDATE lapso SET estado = 'Inactivo' WHERE codigo_lapso != :ID");
            $desactivar->bindValue(":ID", (int)$id, PDO::PARAM_INT);
            $desactivar->execute();
        }

        $desactManual = ($nuevo === 'Inactivo') ? 1 : 0;
        $sql = $pdo->prepare("
            UPDATE lapso
            SET estado = :Estado,
                desactivado_manual = :DesactManual
            WHERE codigo_lapso = :ID
        ");
        $sql->bindValue(":Estado", $nuevo, PDO::PARAM_STR);
        $sql->bindValue(":DesactManual", $desactManual, PDO::PARAM_INT);
        $sql->bindValue(":ID", (int)$id, PDO::PARAM_INT);
        $sql->execute();
        return $sql;
    }

    public static function migrar_lapso_planillas_model($origen, $destino) {
        $pdo = self::conectar();
        self::asegurar_estructura_archivados($pdo);

        $pdo->beginTransaction();
        try {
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

                $stmtCheckRest = $pdo->prepare("
                    SELECT COUNT(*)
                    FROM planilla
                    WHERE TRIM(cod_estudiante) = :Cedula
                      AND COALESCE(archivado, 0) = 0
                ");
                $stmtArchEst = $pdo->prepare("
                    UPDATE estudiante
                    SET archivado = 1,
                        estado = 'Inactivo',
                        fecha_archivado = NOW(),
                        lapso_archivado = :Origen
                    WHERE cedula = :Cedula
                ");
                foreach ($cedulasArchivar as $ced) {
                    $stmtCheckRest->execute([":Cedula" => trim((string)$ced)]);
                    if ((int)$stmtCheckRest->fetchColumn() === 0) {
                        $stmtArchEst->execute([
                            ":Origen" => (int)$origen,
                            ":Cedula" => $ced
                        ]);
                        $archivadosEstudiantes++;
                    }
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
                   p.cod_curso, p.cod_curso_2,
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

    private static function insertar_planilla_dividida_model($pdo, $baseRow, $codCurso, $turno, $lapsoId, $archivado, $lapsoOrigenArchivo) {
        $estado = $archivado ? 'Inactivo' : 'Activo';
        $sql = $pdo->prepare("
            INSERT INTO planilla (
                codigo_planilla, fecha_inscripcion, turno, turno_2,
                cancelacion_ficha, cod_curso, cod_curso_2, cod_estudiante, codigo_lapso,
                estado, archivado, fecha_archivado, lapso_origen_archivo
            ) VALUES (
                '', :Fecha, :Turno, NULL,
                :Ficha, :Curso, NULL, :Estudiante, :Lapso,
                :Estado, :Archivado, " . ($archivado ? 'NOW()' : 'NULL') . ", :LapsoOrigen
            )
        ");
        $fecha = !empty($baseRow['fecha_inscripcion']) ? $baseRow['fecha_inscripcion'] : date('Y-m-d');
        $sql->bindValue(':Fecha', $fecha, PDO::PARAM_STR);
        $sql->bindValue(':Turno', (string)($turno ?: 'Mañana'), PDO::PARAM_STR);
        $sql->bindValue(':Ficha', (int)($baseRow['cancelacion_ficha'] ?? 0), PDO::PARAM_INT);
        $sql->bindValue(':Curso', (int)$codCurso, PDO::PARAM_INT);
        $sql->bindValue(':Estudiante', (string)$baseRow['cod_estudiante'], PDO::PARAM_STR);
        $sql->bindValue(':Lapso', (int)$lapsoId, PDO::PARAM_INT);
        $sql->bindValue(':Estado', $estado, PDO::PARAM_STR);
        $sql->bindValue(':Archivado', $archivado ? 1 : 0, PDO::PARAM_INT);
        if ($archivado && $lapsoOrigenArchivo !== null && (int)$lapsoOrigenArchivo > 0) {
            $sql->bindValue(':LapsoOrigen', (int)$lapsoOrigenArchivo, PDO::PARAM_INT);
        } else {
            $sql->bindValue(':LapsoOrigen', null, PDO::PARAM_NULL);
        }
        $sql->execute();
        $nuevoId = (int)$pdo->lastInsertId();
        self::guardar_codigo_autoincremental($pdo, 'planilla', 'codigo_planilla', 'cod_planilla', $nuevoId);
        return $nuevoId;
    }

    public static function reactivar_archivado_model($cedula, $codPlanilla, $lapsoDestino, $incluirOtra = false, $modoCursos = 'ambos') {
        $pdo = self::conectar();
        self::asegurar_estructura_archivados($pdo);

        $cedula       = trim((string)$cedula);
        $codPlanilla  = (int)$codPlanilla;
        $lapsoDestino = (int)$lapsoDestino;
        $incluirOtra  = (bool)$incluirOtra;
        $modoCursos   = in_array($modoCursos, ['ambos', 'solo_1', 'solo_2'], true) ? $modoCursos : 'ambos';

        $pdo->beginTransaction();
        try {
            $planillasAReactivar = [];
            if ($codPlanilla > 0 && !$incluirOtra) {
                $st = $pdo->prepare("
                    SELECT * FROM planilla
                    WHERE cod_planilla = :CodPlanilla
                      AND TRIM(cod_estudiante) = :Cedula
                      AND COALESCE(archivado, 0) = 1
                    LIMIT 1
                ");
                $st->execute([":CodPlanilla" => $codPlanilla, ":Cedula" => $cedula]);
                $r = $st->fetch(PDO::FETCH_ASSOC);
                if ($r) {
                    $planillasAReactivar[] = $r;
                }
            } else {
                $st = $pdo->prepare("
                    SELECT * FROM planilla
                    WHERE TRIM(cod_estudiante) = :Cedula
                      AND COALESCE(archivado, 0) = 1
                    ORDER BY cod_planilla ASC
                ");
                $st->execute([":Cedula" => $cedula]);
                $planillasAReactivar = $st->fetchAll(PDO::FETCH_ASSOC);
            }

            $stAct = $pdo->prepare("
                SELECT cod_curso, cod_curso_2
                FROM planilla
                WHERE TRIM(cod_estudiante) = :Cedula
                  AND codigo_lapso = :LapsoDestino
                  AND estado = 'Activo'
                  AND COALESCE(archivado, 0) = 0
            ");
            $stAct->execute([":Cedula" => $cedula, ":LapsoDestino" => $lapsoDestino]);
            $cursosActivosIds = [];
            foreach ($stAct->fetchAll(PDO::FETCH_ASSOC) as $aRow) {
                if (!empty($aRow['cod_curso']))   $cursosActivosIds[] = (int)$aRow['cod_curso'];
                if (!empty($aRow['cod_curso_2'])) $cursosActivosIds[] = (int)$aRow['cod_curso_2'];
            }

            $cursosEntrantes = [];
            foreach ($planillasAReactivar as $plR) {
                $tiene2 = !empty($plR['cod_curso_2']);
                if (!$incluirOtra && $tiene2 && $modoCursos === 'solo_1') {
                    if (!empty($plR['cod_curso'])) $cursosEntrantes[] = (int)$plR['cod_curso'];
                } elseif (!$incluirOtra && $tiene2 && $modoCursos === 'solo_2') {
                    if (!empty($plR['cod_curso_2'])) $cursosEntrantes[] = (int)$plR['cod_curso_2'];
                } else {
                    if (!empty($plR['cod_curso']))   $cursosEntrantes[] = (int)$plR['cod_curso'];
                    if (!empty($plR['cod_curso_2'])) $cursosEntrantes[] = (int)$plR['cod_curso_2'];
                }
            }

            foreach ($cursosEntrantes as $cEnt) {
                if (in_array($cEnt, $cursosActivosIds, true)) {
                    throw new RuntimeException("El estudiante ya tiene inscrito uno de estos cursos como Activo en el lapso seleccionado.");
                }
            }
            if ((count($cursosActivosIds) + count($cursosEntrantes)) > 2) {
                throw new RuntimeException(
                    "El estudiante ya tiene " . count($cursosActivosIds) . " curso(s) activo(s) en este lapso y se intentan habilitar "
                    . count($cursosEntrantes) . " más. El máximo permitido es de 2 cursos por lapso."
                );
            }

            $stmtEst = $pdo->prepare("
                UPDATE estudiante
                SET estado = 'Activo',
                    archivado = 0,
                    fecha_archivado = NULL,
                    lapso_archivado = NULL
                WHERE TRIM(cedula) = :Cedula
            ");
            $stmtEst->execute([":Cedula" => $cedula]);

            $planillasReactivadas = 0;
            $cursosReactivados    = 0;

            if ($codPlanilla > 0 && !$incluirOtra && count($planillasAReactivar) === 1) {
                $plTarget = $planillasAReactivar[0];
                $tiene2   = !empty($plTarget['cod_curso_2']);

                if ($tiene2 && ($modoCursos === 'solo_1' || $modoCursos === 'solo_2')) {
                    if ($modoCursos === 'solo_1') {
                        $stKeep = $pdo->prepare("
                            UPDATE planilla
                            SET cod_curso = :Curso2,
                                turno = :Turno2,
                                cod_curso_2 = NULL,
                                turno_2 = NULL
                            WHERE cod_planilla = :CodPlanilla
                        ");
                        $stKeep->execute([
                            ":Curso2"      => (int)$plTarget['cod_curso_2'],
                            ":Turno2"      => (string)($plTarget['turno_2'] ?: 'Tarde'),
                            ":CodPlanilla" => (int)$plTarget['cod_planilla']
                        ]);
                        self::insertar_planilla_dividida_model(
                            $pdo,
                            $plTarget,
                            (int)$plTarget['cod_curso'],
                            $plTarget['turno'] ?: 'Mañana',
                            $lapsoDestino,
                            false,
                            null
                        );
                    } else {
                        $stKeep = $pdo->prepare("
                            UPDATE planilla
                            SET cod_curso_2 = NULL,
                                turno_2 = NULL
                            WHERE cod_planilla = :CodPlanilla
                        ");
                        $stKeep->execute([":CodPlanilla" => (int)$plTarget['cod_planilla']]);
                        self::insertar_planilla_dividida_model(
                            $pdo,
                            $plTarget,
                            (int)$plTarget['cod_curso_2'],
                            $plTarget['turno_2'] ?: 'Tarde',
                            $lapsoDestino,
                            false,
                            null
                        );
                    }
                    $planillasReactivadas = 1;
                    $cursosReactivados    = 1;
                } else {
                    $stmtPl = $pdo->prepare("
                        UPDATE planilla
                        SET estado = 'Activo',
                            archivado = 0,
                            fecha_archivado = NULL,
                            lapso_origen_archivo = NULL,
                            codigo_lapso = :LapsoDestino
                        WHERE cod_planilla = :CodPlanilla
                          AND TRIM(cod_estudiante) = :Cedula
                    ");
                    $stmtPl->execute([
                        ":LapsoDestino" => $lapsoDestino,
                        ":CodPlanilla"  => $codPlanilla,
                        ":Cedula"       => $cedula
                    ]);
                    $planillasReactivadas = $stmtPl->rowCount();
                    $cursosReactivados    = count($cursosEntrantes);
                }
            } else {
                $stmtPlAll = $pdo->prepare("
                    UPDATE planilla
                    SET estado = 'Activo',
                        archivado = 0,
                        fecha_archivado = NULL,
                        lapso_origen_archivo = NULL,
                        codigo_lapso = :LapsoDestino
                    WHERE TRIM(cod_estudiante) = :Cedula
                      AND COALESCE(archivado, 0) = 1
                ");
                $stmtPlAll->execute([
                    ":LapsoDestino" => $lapsoDestino,
                    ":Cedula"       => $cedula
                ]);
                $planillasReactivadas = $stmtPlAll->rowCount();
                $cursosReactivados    = count($cursosEntrantes);
            }

            $stPend = $pdo->prepare("SELECT COUNT(*) FROM planilla WHERE TRIM(cod_estudiante) = :Cedula AND COALESCE(archivado, 0) = 1");
            $stPend->execute([":Cedula" => $cedula]);
            $archivadasRestantes = (int)$stPend->fetchColumn();

            $pdo->commit();
            return [
                "estudiante_actualizado" => $stmtEst->rowCount(),
                "planillas_reactivadas"  => $planillasReactivadas,
                "cursos_reactivados"     => $cursosReactivados,
                "archivadas_restantes"   => $archivadasRestantes
            ];
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public static function archivar_estudiante_planilla_model($cedula, $codPlanilla = 0, $lapsoOrigen = 0, $numCurso = 1, $incluirOtra = false) {
        $pdo = self::conectar();
        self::asegurar_estructura_archivados($pdo);

        $cedula      = trim((string)$cedula);
        $codPlanilla = (int)$codPlanilla;
        $lapsoOrigen = (int)$lapsoOrigen;
        $numCurso    = ((int)$numCurso === 2) ? 2 : 1;
        $incluirOtra = (bool)$incluirOtra;

        if ($cedula === '' && $codPlanilla > 0) {
            $stRes = $pdo->prepare("SELECT cod_estudiante, codigo_lapso FROM planilla WHERE cod_planilla = :CodPlanilla LIMIT 1");
            $stRes->execute([":CodPlanilla" => $codPlanilla]);
            $rowRes = $stRes->fetch(PDO::FETCH_ASSOC);
            if ($rowRes) {
                $cedula = trim((string)($rowRes['cod_estudiante'] ?? ''));
                if ($lapsoOrigen <= 0) {
                    $lapsoOrigen = (int)($rowRes['codigo_lapso'] ?? 0);
                }
            }
        }

        if ($cedula === '') {
            throw new RuntimeException("No se pudo identificar el estudiante a archivar.");
        }

        $pdo->beginTransaction();
        try {
            $stmtEstInfo = $pdo->prepare("SELECT cedula, nombres, apellidos FROM estudiante WHERE TRIM(cedula) = :Cedula LIMIT 1");
            $stmtEstInfo->execute([":Cedula" => $cedula]);
            $estRow = $stmtEstInfo->fetch(PDO::FETCH_ASSOC);
            if (!$estRow) {
                throw new RuntimeException("No se encontró el estudiante con cédula $cedula.");
            }
            $cedulaExacta = (string)$estRow['cedula'];

            $plRow = null;
            if ($codPlanilla > 0) {
                $stPl = $pdo->prepare("
                    SELECT *
                    FROM planilla
                    WHERE cod_planilla = :CodPlanilla
                      AND TRIM(cod_estudiante) = :Cedula
                      AND COALESCE(archivado, 0) = 0
                    LIMIT 1
                ");
                $stPl->execute([":CodPlanilla" => $codPlanilla, ":Cedula" => $cedula]);
                $plRow = $stPl->fetch(PDO::FETCH_ASSOC);
                if ($plRow && $lapsoOrigen <= 0) {
                    $lapsoOrigen = (int)($plRow['codigo_lapso'] ?? 0);
                }
            }

            if ($lapsoOrigen <= 0) {
                $stLap2 = $pdo->prepare("SELECT codigo_lapso FROM planilla WHERE TRIM(cod_estudiante) = :Cedula AND COALESCE(archivado, 0) = 0 ORDER BY cod_planilla DESC LIMIT 1");
                $stLap2->execute([":Cedula" => $cedula]);
                $lapsoOrigen = (int)$stLap2->fetchColumn();
            }

            $lapsoParam = $lapsoOrigen > 0 ? $lapsoOrigen : null;
            $planillasArchivadas = 0;

            if ($incluirOtra || $codPlanilla <= 0) {
                $stmtPl = $pdo->prepare("
                    UPDATE planilla
                    SET archivado = 1,
                        estado = 'Inactivo',
                        fecha_archivado = NOW(),
                        lapso_origen_archivo = COALESCE(codigo_lapso, :LapsoOrigen)
                    WHERE TRIM(cod_estudiante) = :Cedula
                      AND COALESCE(archivado, 0) = 0
                ");
                if ($lapsoParam !== null) {
                    $stmtPl->bindValue(":LapsoOrigen", $lapsoParam, PDO::PARAM_INT);
                } else {
                    $stmtPl->bindValue(":LapsoOrigen", null, PDO::PARAM_NULL);
                }
                $stmtPl->bindValue(":Cedula", $cedula, PDO::PARAM_STR);
                $stmtPl->execute();
                $planillasArchivadas = $stmtPl->rowCount();
            } else {
                if (!$plRow) {
                    throw new RuntimeException("La planilla seleccionada ya fue archivada o no se encontró.");
                }

                $tieneSegundoCurso = !empty($plRow['cod_curso_2']);

                if ($tieneSegundoCurso) {
                    if ($numCurso === 2) {
                        $cursoArch = (int)$plRow['cod_curso_2'];
                        $turnoArch = (string)($plRow['turno_2'] ?: 'Tarde');

                        $stUp = $pdo->prepare("
                            UPDATE planilla
                            SET cod_curso_2 = NULL,
                                turno_2 = NULL
                            WHERE cod_planilla = :ID
                        ");
                        $stUp->execute([":ID" => $codPlanilla]);
                    } else {
                        $cursoArch = (int)$plRow['cod_curso'];
                        $turnoArch = (string)($plRow['turno'] ?: 'Mañana');

                        $stUp = $pdo->prepare("
                            UPDATE planilla
                            SET cod_curso = :Curso2,
                                turno = :Turno2,
                                cod_curso_2 = NULL,
                                turno_2 = NULL
                            WHERE cod_planilla = :ID
                        ");
                        $stUp->execute([
                            ":Curso2" => (int)$plRow['cod_curso_2'],
                            ":Turno2" => (string)($plRow['turno_2'] ?: 'Tarde'),
                            ":ID"     => $codPlanilla
                        ]);
                    }

                    self::insertar_planilla_dividida_model(
                        $pdo,
                        $plRow,
                        $cursoArch,
                        $turnoArch,
                        (int)($plRow['codigo_lapso'] ?: $lapsoOrigen),
                        true,
                        $lapsoParam
                    );
                    $planillasArchivadas = 1;
                } else {
                    $stmtOne = $pdo->prepare("
                        UPDATE planilla
                        SET archivado = 1,
                            estado = 'Inactivo',
                            fecha_archivado = NOW(),
                            lapso_origen_archivo = COALESCE(codigo_lapso, :LapsoOrigen)
                        WHERE cod_planilla = :CodPlanilla
                          AND TRIM(cod_estudiante) = :Cedula
                          AND COALESCE(archivado, 0) = 0
                    ");
                    if ($lapsoParam !== null) {
                        $stmtOne->bindValue(":LapsoOrigen", $lapsoParam, PDO::PARAM_INT);
                    } else {
                        $stmtOne->bindValue(":LapsoOrigen", null, PDO::PARAM_NULL);
                    }
                    $stmtOne->bindValue(":CodPlanilla", $codPlanilla, PDO::PARAM_INT);
                    $stmtOne->bindValue(":Cedula", $cedula, PDO::PARAM_STR);
                    $stmtOne->execute();
                    $planillasArchivadas = $stmtOne->rowCount();
                }
            }

            $stRest = $pdo->prepare("
                SELECT COUNT(*)
                FROM planilla
                WHERE TRIM(cod_estudiante) = :Cedula
                  AND COALESCE(archivado, 0) = 0
            ");
            $stRest->execute([":Cedula" => $cedula]);
            $planillasRestantes = (int)$stRest->fetchColumn();

            $estudianteArchivado = false;
            if ($planillasRestantes === 0) {
                $stmtEst = $pdo->prepare("
                    UPDATE estudiante
                    SET archivado = 1,
                        estado = 'Inactivo',
                        fecha_archivado = NOW(),
                        lapso_archivado = :LapsoOrigen
                    WHERE cedula = :CedulaExacta
                ");
                if ($lapsoParam !== null) {
                    $stmtEst->bindValue(":LapsoOrigen", $lapsoParam, PDO::PARAM_INT);
                } else {
                    $stmtEst->bindValue(":LapsoOrigen", null, PDO::PARAM_NULL);
                }
                $stmtEst->bindValue(":CedulaExacta", $cedulaExacta, PDO::PARAM_STR);
                $stmtEst->execute();
                $estudianteArchivado = true;
            }

            $pdo->commit();
            return [
                "cedula"               => $cedulaExacta,
                "estudiante"           => trim(($estRow['nombres'] ?? '') . ' ' . ($estRow['apellidos'] ?? '')),
                "planillas_archivadas" => $planillasArchivadas,
                "planillas_restantes"  => $planillasRestantes,
                "estudiante_archivado" => $estudianteArchivado,
                "lapso_origen"         => $lapsoParam
            ];
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }
}