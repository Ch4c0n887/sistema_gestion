<?php
require_once __DIR__ . '/../models/planillaModel.php';

class planillaController extends planillaModel {

    private function normalizar_turno_planilla($turno) {
        return strtolower(str_replace('Ñ', 'ñ', trim((string)$turno)));
    }

    public function add_planilla_controller() {
        try {
            $this->asegurar_estructura_planilla();

            $estudiante  = substr(self::clean_string($_POST['cod_estudiante'] ?? ''), 0, 20);
            $fecha       = self::clean_string($_POST['fecha_inscripcion'] ?? date('Y-m-d'));
            $turno1      = self::clean_string($_POST['turno'] ?? '');
            $ficha       = (int)($_POST['cancelacion_ficha'] ?? 0);
            $curso1      = !empty($_POST['cod_curso']) ? (int)$_POST['cod_curso'] : 0;
            $modo_cursos = (int)($_POST['desea_segundo_curso'] ?? 0);
            $curso2      = ($modo_cursos !== 0 && !empty($_POST['cod_curso_2'])) ? (int)$_POST['cod_curso_2'] : null;
            $turno2      = ($modo_cursos !== 0 && !empty($_POST['turno_2'])) ? self::clean_string($_POST['turno_2']) : null;
            $lapso       = !empty($_POST['codigo_lapso']) ? (int)$_POST['codigo_lapso'] : 0;

            if (!in_array($modo_cursos, [0, 1, 2], true)) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Modalidad inválida",
                    "Texto"  => "Seleccione una modalidad de inscripción válida.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }

            if ($estudiante === "") {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Falta seleccionar el estudiante",
                    "Texto"  => "Ingrese el número de cédula y presione el botón 'Buscar' para cargar al estudiante.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }

            $pdo = self::conectar();
            $checkEst = $pdo->prepare("SELECT cedula, nombres, apellidos, estado, COALESCE(archivado, 0) AS archivado FROM estudiante WHERE cedula = :Cedula LIMIT 1");
            $checkEst->execute([":Cedula" => $estudiante]);
            $datosEst = $checkEst->fetch(PDO::FETCH_ASSOC);

            if (!$datosEst) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Estudiante no registrado",
                    "Texto"  => "No existe ningún estudiante con la cédula '$estudiante'. Regístrelo primero en el módulo de Estudiantes.",
                    "Tipo"   => "error"
                ], JSON_UNESCAPED_UNICODE);
            }
            if ((int)($datosEst['archivado'] ?? 0) === 1) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Estudiante archivado",
                    "Texto"  => "Este estudiante se encuentra en Estudiantes Archivados. Quítalo del archivo primero para habilitar su registro.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }
            if (($datosEst['estado'] ?? 'Activo') !== 'Activo') {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Estudiante inactivo",
                    "Texto"  => "El expediente del estudiante seleccionado se encuentra Inactivo o Archivado.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }

            if (!$lapso) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Seleccione un Lapso",
                    "Texto"  => "Debe seleccionar un Lapso Académico habilitado para registrar la planilla.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }

            $chkLapso = $pdo->prepare("SELECT codigo_lapso, descripcion_lapso, estado FROM lapso WHERE codigo_lapso = :Lapso LIMIT 1");
            $chkLapso->execute([":Lapso" => $lapso]);
            $infoLapso = $chkLapso->fetch(PDO::FETCH_ASSOC);
            if (!$infoLapso || ($infoLapso['estado'] ?? '') !== 'Activo') {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Lapso no disponible",
                    "Texto"  => "El Lapso Académico seleccionado no existe o no se encuentra Activo.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }

            if (!$curso1) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Falta el Curso Principal",
                    "Texto"  => "Seleccione el Motor, Programa y el Curso Principal (Curso 1) que desea inscribir.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }

            $qCurso1 = $this->verificar_curso_activo_model($curso1);
            if ($qCurso1->rowCount() == 0) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Curso 1 no válido",
                    "Texto"  => "El Curso Principal seleccionado no existe en la base de datos.",
                    "Tipo"   => "error"
                ], JSON_UNESCAPED_UNICODE);
            }
            $infoCurso1 = $qCurso1->fetch(PDO::FETCH_ASSOC);
            if (($infoCurso1['estado'] ?? 'Activo') !== 'Activo') {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Curso 1 Inactivo",
                    "Texto"  => "El curso '" . $infoCurso1['nombre_curso'] . "' no se encuentra activo.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }
            if ($modo_cursos === 2) {
                if ($this->normalizar_turno_planilla($infoCurso1['turno'] ?? '') !== 'mañana') {
                    return json_encode([
                        "Alerta" => "simple",
                        "Titulo" => "Curso principal fuera del turno",
                        "Texto"  => "Para inscribir dos cursos en la mañana, el Curso 1 debe estar registrado en el turno Mañana.",
                        "Tipo"   => "warning"
                    ], JSON_UNESCAPED_UNICODE);
                }
                $turno1 = 'Mañana';
            }
            if ($turno1 === "") {
                $turno1 = $infoCurso1['turno'] ?: 'Mañana';
            }

            $infoCurso2 = null;
            if ($modo_cursos !== 0) {
                if (!$curso2) {
                    return json_encode([
                        "Alerta" => "simple",
                        "Titulo" => "Falta seleccionar el Segundo Curso",
                        "Texto"  => "Activó la opción de inscribir un segundo curso, pero no ha seleccionado el Curso 2.",
                        "Tipo"   => "warning"
                    ], JSON_UNESCAPED_UNICODE);
                }

                if ($curso1 === $curso2) {
                    return json_encode([
                        "Alerta" => "simple",
                        "Titulo" => "Cursos repetidos",
                        "Texto"  => "El Segundo Curso no puede ser el mismo que el Curso Principal.",
                        "Tipo"   => "error"
                    ], JSON_UNESCAPED_UNICODE);
                }

                $qCurso2 = $this->verificar_curso_activo_model($curso2);
                if ($qCurso2->rowCount() == 0) {
                    return json_encode([
                        "Alerta" => "simple",
                        "Titulo" => "Curso 2 no válido",
                        "Texto"  => "El Segundo Curso seleccionado no existe en la base de datos.",
                        "Tipo"   => "error"
                    ], JSON_UNESCAPED_UNICODE);
                }
                $infoCurso2 = $qCurso2->fetch(PDO::FETCH_ASSOC);
                if (($infoCurso2['estado'] ?? 'Activo') !== 'Activo') {
                    return json_encode([
                        "Alerta" => "simple",
                        "Titulo" => "Curso 2 Inactivo",
                        "Texto"  => "El segundo curso '" . $infoCurso2['nombre_curso'] . "' se encuentra inactivo.",
                        "Tipo"   => "warning"
                    ], JSON_UNESCAPED_UNICODE);
                }
                if ($modo_cursos === 2) {
                    if ($this->normalizar_turno_planilla($infoCurso2['turno'] ?? '') !== 'mañana') {
                        return json_encode([
                            "Alerta" => "simple",
                            "Titulo" => "Segundo curso fuera del turno",
                            "Texto"  => "El Curso 2 también debe estar registrado en el turno Mañana para esta modalidad.",
                            "Tipo"   => "warning"
                        ], JSON_UNESCAPED_UNICODE);
                    }
                    $turno2 = 'Mañana';
                } elseif (!$turno2 || $turno2 === "") {
                    $turno2 = $infoCurso2['turno'] ?: 'Tarde';
                }

                if ($modo_cursos === 1 && strcasecmp(trim($turno1), trim($turno2)) === 0) {
                    return json_encode([
                        "Alerta" => "simple",
                        "Titulo" => "¡Choque de Horario entre los 2 Cursos!",
                        "Texto"  => "El Curso 1 (" . $infoCurso1['nombre_curso'] . ") y el Curso 2 (" . $infoCurso2['nombre_curso'] . ") están en el mismo turno (" . $turno1 . "). Debe elegir un turno distinto para el segundo curso porque el horario choca.",
                        "Tipo"   => "error"
                    ], JSON_UNESCAPED_UNICODE);
                }
            } else {
                $curso2 = null;
                $turno2 = null;
            }

            $qPrev = $pdo->prepare("
                SELECT cod_planilla, cod_curso, cod_curso_2, turno, turno_2
                FROM planilla
                WHERE cod_estudiante = :Estudiante
                  AND codigo_lapso = :Lapso
                  AND estado = 'Activo'
                  AND COALESCE(archivado, 0) = 0
            ");
            $qPrev->execute([
                ":Estudiante" => $estudiante,
                ":Lapso"      => $lapso
            ]);

            $totalCursosPrevios = 0;
            $cursosPreviosIds   = [];
            $turnosPrevios      = [];

            foreach ($qPrev->fetchAll(PDO::FETCH_ASSOC) as $plPrev) {
                if (!empty($plPrev['cod_curso'])) {
                    $totalCursosPrevios++;
                    $cursosPreviosIds[] = (int)$plPrev['cod_curso'];
                    if (!empty($plPrev['turno'])) $turnosPrevios[] = $this->normalizar_turno_planilla($plPrev['turno']);
                }
                if (!empty($plPrev['cod_curso_2'])) {
                    $totalCursosPrevios++;
                    $cursosPreviosIds[] = (int)$plPrev['cod_curso_2'];
                    if (!empty($plPrev['turno_2'])) $turnosPrevios[] = $this->normalizar_turno_planilla($plPrev['turno_2']);
                }
            }

            $cantidadNuevos = ($curso2 !== null) ? 2 : 1;
            if (($totalCursosPrevios + $cantidadNuevos) > 2) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Límite de 2 cursos alcanzado",
                    "Texto"  => "El estudiante ya tiene $totalCursosPrevios curso(s) inscrito(s) en este lapso. Un estudiante solo puede cursar hasta 2 cursos por lapso.",
                    "Tipo"   => "error"
                ], JSON_UNESCAPED_UNICODE);
            }

            if (in_array($curso1, $cursosPreviosIds, true)) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Curso 1 ya inscrito",
                    "Texto"  => "El estudiante ya tiene inscrito el curso '" . $infoCurso1['nombre_curso'] . "' en este lapso.",
                    "Tipo"   => "error"
                ], JSON_UNESCAPED_UNICODE);
            }

            if ($curso2 !== null && in_array($curso2, $cursosPreviosIds, true)) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Curso 2 ya inscrito",
                    "Texto"  => "El estudiante ya tiene inscrito el curso '" . $infoCurso2['nombre_curso'] . "' en este lapso.",
                    "Tipo"   => "error"
                ], JSON_UNESCAPED_UNICODE);
            }

            if ($modo_cursos !== 2 && in_array($this->normalizar_turno_planilla($turno1), $turnosPrevios, true)) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "¡Choque de Horario con otra Planilla!",
                    "Texto"  => "El estudiante ya cursa otra formación en el turno '$turno1' durante este lapso. Seleccione otro turno.",
                    "Tipo"   => "error"
                ], JSON_UNESCAPED_UNICODE);
            }

            if ($modo_cursos !== 2 && $turno2 !== null && in_array($this->normalizar_turno_planilla($turno2), $turnosPrevios, true)) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "¡Choque de Horario en Segundo Curso!",
                    "Texto"  => "El estudiante ya tiene ocupado el turno '$turno2' en este lapso.",
                    "Tipo"   => "error"
                ], JSON_UNESCAPED_UNICODE);
            }

            $codigo_pl = 'PLN-' . date('Ymd') . '-' . rand(100, 999);
            $guardar = $this->add_planilla_model([
                "CodigoPlanilla" => $codigo_pl,
                "Fecha"          => $fecha,
                "Turno1"         => $turno1,
                "Turno2"         => $turno2,
                "Ficha"          => $ficha,
                "Curso1"         => $curso1,
                "Curso2"         => $curso2,
                "Estudiante"     => $estudiante,
                "Lapso"          => $lapso,
                "Estado"         => "Activo"
            ]);

            if ($guardar->rowCount() >= 1) {
                $resumenCursos = $infoCurso1['nombre_curso'] . " ($turno1)";
                if ($infoCurso2) {
                    $resumenCursos .= " y " . $infoCurso2['nombre_curso'] . " ($turno2)";
                }
                self::registrar_movimiento_model(
                    'Planillas',
                    'Registrar',
                    "Se registró planilla para " . $datosEst['nombres'] . " " . $datosEst['apellidos'] . " (C.I: $estudiante) en: $resumenCursos.",
                    $estudiante
                );
                return json_encode([
                    "Alerta" => "recargar",
                    "Titulo" => "¡Planilla Guardada con Éxito!",
                    "Texto"  => "Planilla registrada para " . $datosEst['nombres'] . " " . $datosEst['apellidos'] . " en: $resumenCursos.",
                    "Tipo"   => "success"
                ], JSON_UNESCAPED_UNICODE);
            }

            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error al guardar",
                "Texto"  => "No se pudo insertar el registro en la tabla planilla.",
                "Tipo"   => "error"
            ], JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error de Servidor / BD",
                "Texto"  => "Detalle: " . $e->getMessage(),
                "Tipo"   => "error"
            ], JSON_UNESCAPED_UNICODE);
        }
    }

    public function update_planilla_controller() {
        try {
            $id          = (int)($_POST['cod_planilla_up'] ?? 0);
            $turno1      = self::clean_string($_POST['turno_up'] ?? 'Mañana');
            $turno2      = !empty($_POST['turno_2_up']) ? self::clean_string($_POST['turno_2_up']) : null;
            $ficha       = (int)($_POST['cancelacion_ficha_up'] ?? 0);
            $curso1      = (int)($_POST['cod_curso_up'] ?? 0);
            $curso2      = !empty($_POST['cod_curso_2_up']) ? (int)$_POST['cod_curso_2_up'] : null;
            $modo_cursos = (int)($_POST['modo_cursos_up'] ?? ($curso2 ? 1 : 0));
            $lapso       = (int)($_POST['codigo_lapso_up'] ?? 0);
            $estado      = self::clean_string($_POST['estado_up'] ?? 'Activo');

            if (!$id || !$curso1 || !$lapso || !in_array($modo_cursos, [0, 1, 2], true)) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Datos incompletos",
                    "Texto"  => "El Curso Principal y el Lapso son obligatorios.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }
            if ($modo_cursos !== 0 && !$curso2) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Falta el segundo curso",
                    "Texto"  => "Seleccione un Curso 2 o cambie la modalidad a un solo curso.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }

            $qCurso1 = $this->verificar_curso_activo_model($curso1);
            if ($qCurso1->rowCount() === 0) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Curso principal no válido",
                    "Texto"  => "El Curso 1 seleccionado no existe.",
                    "Tipo"   => "error"
                ], JSON_UNESCAPED_UNICODE);
            }
            $infoCurso1 = $qCurso1->fetch(PDO::FETCH_ASSOC);
            if (($infoCurso1['estado'] ?? 'Activo') !== 'Activo') {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Curso principal inactivo",
                    "Texto"  => "El Curso 1 seleccionado no está activo.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }
            $turnoCatalogo1 = $infoCurso1['turno'] ?? 'Mañana';

            if ($curso2 !== null) {
                if ($curso1 === $curso2) {
                    return json_encode([
                        "Alerta" => "simple",
                        "Titulo" => "Cursos repetidos",
                        "Texto"  => "El Curso 2 no puede ser igual al Curso 1.",
                        "Tipo"   => "error"
                    ], JSON_UNESCAPED_UNICODE);
                }
                if ($modo_cursos === 0) {
                    $curso2 = null;
                    $turno2 = null;
                }
            }

            if ($curso2 !== null) {
                $qCurso2 = $this->verificar_curso_activo_model($curso2);
                if ($qCurso2->rowCount() === 0) {
                    return json_encode([
                        "Alerta" => "simple",
                        "Titulo" => "Segundo curso no válido",
                        "Texto"  => "El Curso 2 seleccionado no existe.",
                        "Tipo"   => "error"
                    ], JSON_UNESCAPED_UNICODE);
                }
                $infoCurso2 = $qCurso2->fetch(PDO::FETCH_ASSOC);
                if (($infoCurso2['estado'] ?? 'Activo') !== 'Activo') {
                    return json_encode([
                        "Alerta" => "simple",
                        "Titulo" => "Segundo curso inactivo",
                        "Texto"  => "El Curso 2 seleccionado no está activo.",
                        "Tipo"   => "warning"
                    ], JSON_UNESCAPED_UNICODE);
                }
                $turnoCatalogo2 = $infoCurso2['turno'] ?? 'Tarde';

                if ($modo_cursos === 2 &&
                    ($this->normalizar_turno_planilla($turnoCatalogo1) !== 'mañana' ||
                     $this->normalizar_turno_planilla($turnoCatalogo2) !== 'mañana')) {
                    return json_encode([
                        "Alerta" => "simple",
                        "Titulo" => "Turno no válido",
                        "Texto"  => "Los dos cursos deben estar registrados en el turno Mañana para esta modalidad.",
                        "Tipo"   => "warning"
                    ], JSON_UNESCAPED_UNICODE);
                }

                $turno1 = $turnoCatalogo1;
                $turno2 = $turnoCatalogo2;
                if ($modo_cursos === 1 &&
                    $this->normalizar_turno_planilla($turno1) === $this->normalizar_turno_planilla($turno2)) {
                    return json_encode([
                        "Alerta" => "simple",
                        "Titulo" => "¡Choque de Horario!",
                        "Texto"  => "Para esta modalidad, los cursos deben pertenecer a turnos opuestos.",
                        "Tipo"   => "error"
                    ], JSON_UNESCAPED_UNICODE);
                }
            } else {
                $turno1 = $turnoCatalogo1;
                $turno2 = null;
            }

            if (!in_array($estado, ['Activo', 'Inactivo'], true)) {
                $estado = 'Activo';
            }

            $pdoUp = self::conectar();
            $chkPlActual = $pdoUp->prepare("
                SELECT p.cod_planilla, p.cod_estudiante, p.codigo_lapso, COALESCE(p.archivado, 0) AS archivado,
                       e.estado AS estado_estudiante, COALESCE(e.archivado, 0) AS estudiante_archivado
                FROM planilla p
                INNER JOIN estudiante e ON e.cedula = p.cod_estudiante
                WHERE p.cod_planilla = :ID
                LIMIT 1
            ");
            $chkPlActual->execute([":ID" => $id]);
            $plActual = $chkPlActual->fetch(PDO::FETCH_ASSOC);
            if (!$plActual) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Planilla no encontrada",
                    "Texto"  => "No se encontró la planilla que intenta modificar.",
                    "Tipo"   => "error"
                ], JSON_UNESCAPED_UNICODE);
            }

            if ($estado === 'Activo') {
                if ((int)$plActual['archivado'] === 1 || (int)$plActual['estudiante_archivado'] === 1 || ($plActual['estado_estudiante'] ?? 'Activo') !== 'Activo') {
                    return json_encode([
                        "Alerta" => "simple",
                        "Titulo" => "Estudiante no activo",
                        "Texto"  => "No se puede mantener o activar esta planilla porque el estudiante está inactivo o archivado.",
                        "Tipo"   => "warning"
                    ], JSON_UNESCAPED_UNICODE);
                }

                $chkLapsoUp = $pdoUp->prepare("SELECT codigo_lapso, estado FROM lapso WHERE codigo_lapso = :Lapso LIMIT 1");
                $chkLapsoUp->execute([":Lapso" => $lapso]);
                $infoLapsoUp = $chkLapsoUp->fetch(PDO::FETCH_ASSOC);
                if (!$infoLapsoUp || ($infoLapsoUp['estado'] ?? '') !== 'Activo') {
                    return json_encode([
                        "Alerta" => "simple",
                        "Titulo" => "Lapso no disponible",
                        "Texto"  => "El Lapso Académico seleccionado no existe o no se encuentra Activo.",
                        "Tipo"   => "warning"
                    ], JSON_UNESCAPED_UNICODE);
                }

                $qOtras = $pdoUp->prepare("
                    SELECT cod_planilla, cod_curso, cod_curso_2, turno, turno_2
                    FROM planilla
                    WHERE cod_estudiante = :Estudiante
                      AND codigo_lapso = :Lapso
                      AND estado = 'Activo'
                      AND COALESCE(archivado, 0) = 0
                      AND cod_planilla <> :IdActual
                ");
                $qOtras->execute([
                    ":Estudiante" => $plActual['cod_estudiante'],
                    ":Lapso"      => $lapso,
                    ":IdActual"   => $id
                ]);

                $totalOtrosCursos = 0;
                $otrosCursosIds   = [];
                $otrosTurnos      = [];
                foreach ($qOtras->fetchAll(PDO::FETCH_ASSOC) as $plOtra) {
                    if (!empty($plOtra['cod_curso'])) {
                        $totalOtrosCursos++;
                        $otrosCursosIds[] = (int)$plOtra['cod_curso'];
                        if (!empty($plOtra['turno'])) $otrosTurnos[] = $this->normalizar_turno_planilla($plOtra['turno']);
                    }
                    if (!empty($plOtra['cod_curso_2'])) {
                        $totalOtrosCursos++;
                        $otrosCursosIds[] = (int)$plOtra['cod_curso_2'];
                        if (!empty($plOtra['turno_2'])) $otrosTurnos[] = $this->normalizar_turno_planilla($plOtra['turno_2']);
                    }
                }

                $cantidadActual = ($curso2 !== null) ? 2 : 1;
                if (($totalOtrosCursos + $cantidadActual) > 2) {
                    return json_encode([
                        "Alerta" => "simple",
                        "Titulo" => "Límite de 2 cursos alcanzado",
                        "Texto"  => "El estudiante ya tiene $totalOtrosCursos curso(s) activo(s) en otra planilla de este lapso. El máximo permitido es de 2 cursos por lapso.",
                        "Tipo"   => "error"
                    ], JSON_UNESCAPED_UNICODE);
                }

                if (in_array($curso1, $otrosCursosIds, true)) {
                    return json_encode([
                        "Alerta" => "simple",
                        "Titulo" => "Curso 1 ya inscrito",
                        "Texto"  => "El estudiante ya tiene inscrito el curso '" . $infoCurso1['nombre_curso'] . "' en otra planilla de este lapso.",
                        "Tipo"   => "error"
                    ], JSON_UNESCAPED_UNICODE);
                }

                if ($curso2 !== null && in_array($curso2, $otrosCursosIds, true)) {
                    return json_encode([
                        "Alerta" => "simple",
                        "Titulo" => "Curso 2 ya inscrito",
                        "Texto"  => "El estudiante ya tiene inscrito el curso '" . $infoCurso2['nombre_curso'] . "' en otra planilla de este lapso.",
                        "Tipo"   => "error"
                    ], JSON_UNESCAPED_UNICODE);
                }

                if ($modo_cursos !== 2 && in_array($this->normalizar_turno_planilla($turno1), $otrosTurnos, true)) {
                    return json_encode([
                        "Alerta" => "simple",
                        "Titulo" => "¡Choque de Horario con otra Planilla!",
                        "Texto"  => "El estudiante ya cursa otra formación en el turno '$turno1' durante este lapso.",
                        "Tipo"   => "error"
                    ], JSON_UNESCAPED_UNICODE);
                }

                if ($modo_cursos !== 2 && $turno2 !== null && in_array($this->normalizar_turno_planilla($turno2), $otrosTurnos, true)) {
                    return json_encode([
                        "Alerta" => "simple",
                        "Titulo" => "¡Choque de Horario en Segundo Curso!",
                        "Texto"  => "El estudiante ya tiene ocupado el turno '$turno2' en otra planilla de este lapso.",
                        "Tipo"   => "error"
                    ], JSON_UNESCAPED_UNICODE);
                }
            }

            $this->update_planilla_model([
                "ID"     => $id,
                "Turno1" => $turno1,
                "Turno2" => $turno2,
                "Ficha"  => $ficha,
                "Curso1" => $curso1,
                "Curso2" => $curso2,
                "Lapso"  => $lapso,
                "Estado" => $estado
            ]);

            self::registrar_movimiento_model(
                'Planillas',
                'Modificar',
                "Se actualizó la planilla #$id (curso1 #$curso1, curso2 #" . ($curso2 ?: 'N/A') . ", lapso #$lapso, estado: $estado).",
                (string)$id
            );

            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "Planilla Actualizada",
                "Texto"  => "Los cambios de la planilla y sus cursos fueron guardados correctamente.",
                "Tipo"   => "success"
            ], JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error al actualizar",
                "Texto"  => $e->getMessage(),
                "Tipo"   => "error"
            ], JSON_UNESCAPED_UNICODE);
        }
    }

    public function change_status_planilla_controller() {
        try {
            $id     = (int)($_POST['cod_planilla_status'] ?? 0);
            $actual = self::clean_string($_POST['estado_actual'] ?? 'Activo');
            $nuevo  = ($actual === 'Activo') ? 'Inactivo' : 'Activo';

            if ($id <= 0) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Datos inválidos",
                    "Texto"  => "No se pudo identificar la planilla.",
                    "Tipo"   => "error"
                ], JSON_UNESCAPED_UNICODE);
            }

                        if ($nuevo === 'Activo') {
                $pdo = self::conectar();
                $chkEst = $pdo->prepare("
                    SELECT e.cedula, e.nombres, e.apellidos, e.estado, COALESCE(e.archivado, 0) AS archivado
                    FROM planilla p
                    INNER JOIN estudiante e ON e.cedula = p.cod_estudiante
                    WHERE p.cod_planilla = :ID
                    LIMIT 1
                ");
                $chkEst->execute([":ID" => $id]);
                $estInfo = $chkEst->fetch(PDO::FETCH_ASSOC);
                if ($estInfo && ((int)$estInfo['archivado'] === 1 || ($estInfo['estado'] ?? 'Activo') !== 'Activo')) {
                    $motivo = ((int)$estInfo['archivado'] === 1)
                        ? 'está en Estudiantes Archivados. Quítalo del archivo primero.'
                        : 'se encuentra Inactivo. Habilita primero al estudiante.';
                    return json_encode([
                        "Alerta" => "simple",
                        "Titulo" => "Estudiante no activo",
                        "Texto"  => "No se puede activar esta planilla porque el estudiante " . trim(($estInfo['nombres'] ?? '') . ' ' . ($estInfo['apellidos'] ?? '')) . " (C.I: " . $estInfo['cedula'] . ") " . $motivo,
                        "Tipo"   => "warning"
                    ], JSON_UNESCAPED_UNICODE);
                }
            }

            $this->change_status_planilla_model($id, $nuevo);

            self::registrar_movimiento_model(
                'Planillas',
                $nuevo === 'Activo' ? 'Habilitar' : 'Deshabilitar',
                "Se cambió el estado de la planilla #$id de $actual a $nuevo.",
                (string)$id
            );

            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "Estado actualizado",
                "Texto"  => "La planilla ahora está " . $nuevo . ".",
                "Tipo"   => "success"
            ], JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error",
                "Texto"  => "No se pudo cambiar el estado: " . $e->getMessage(),
                "Tipo"   => "error"
            ], JSON_UNESCAPED_UNICODE);
        }
    }
}