<?php
if (isset($peticionAjax) && $peticionAjax) {
    require_once "../models/lapsoModel.php";
} else {
    require_once "./models/lapsoModel.php";
}

class lapsoController extends lapsoModel {

    private function verificar_password_o_error() {
        $password = $_POST['password_confirmacion'] ?? '';
        if (!self::verificar_password_usuario_sesion($password)) {
            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Contraseña incorrecta",
                "Texto"  => "La contraseña de usuario ingresada no es válida. No se realizaron cambios en Lapsos.",
                "Tipo"   => "error"
            ], JSON_UNESCAPED_UNICODE);
        }
        return null;
    }

    private function validar_fechas_lapso($inicio, $fin) {
        if ($inicio === "" && $fin === "") {
            return ["ok" => true, "inicio" => null, "fin" => null];
        }
        if ($inicio === "" || $fin === "") {
            return [
                "ok"      => false,
                "titulo"  => "Fechas incompletas",
                "mensaje" => "Indique tanto la fecha de inicio como la fecha de fin, o deje ambas vacías si todavía no desea configurarlas."
            ];
        }

        $dtIni = DateTime::createFromFormat('!Y-m-d', $inicio);
        $dtFin = DateTime::createFromFormat('!Y-m-d', $fin);
        if (!$dtIni || $dtIni->format('Y-m-d') !== $inicio || !$dtFin || $dtFin->format('Y-m-d') !== $fin) {
            return [
                "ok"      => false,
                "titulo"  => "Formato de fecha inválido",
                "mensaje" => "Verifique que las fechas ingresadas sean válidas."
            ];
        }

        if ($fin < $inicio) {
            return [
                "ok"      => false,
                "titulo"  => "Fechas inválidas",
                "mensaje" => "La fecha de fin debe ser igual o posterior a la fecha de inicio."
            ];
        }

        return ["ok" => true, "inicio" => $inicio, "fin" => $fin];
    }

    public function add_lapso_controller() {
        try {
            if (($errorPwd = $this->verificar_password_o_error()) !== null) {
                return $errorPwd;
            }

            $codigo = substr(trim(self::clean_string($_POST['codigo'] ?? '')), 0, 20);
            $desc   = substr(trim(self::clean_string($_POST['descripcion_lapso'] ?? '')), 0, 90);
            $inicio = trim(self::clean_string($_POST['fecha_inicio'] ?? ''));
            $fin    = trim(self::clean_string($_POST['fecha_fin'] ?? ''));
            $estado = trim(self::clean_string($_POST['estado'] ?? 'Activo'));

            if ($desc === "") {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Campos vacíos",
                    "Texto"  => "Complete la descripción del lapso académico.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }

            $valFechas = $this->validar_fechas_lapso($inicio, $fin);
            if (!$valFechas['ok']) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => $valFechas['titulo'],
                    "Texto"  => $valFechas['mensaje'],
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }

            if (!in_array($estado, ['Activo', 'Inactivo'], true)) {
                $estado = 'Activo';
            }

            $idNuevo = self::add_lapso_model([
                "Codigo"            => $codigo,
                "Descripcion"       => $desc,
                "Inicio"            => $valFechas['inicio'],
                "Fin"               => $valFechas['fin'],
                "Estado"            => $estado,
                "DesactivadoManual" => 0
            ]);

            $rangoTxt = ($valFechas['inicio'] && $valFechas['fin'])
                ? ("del " . $valFechas['inicio'] . " al " . $valFechas['fin'])
                : "sin fechas configuradas";

            self::registrar_movimiento_model(
                'Lapsos',
                'Registrar',
                "Se creó el lapso '$desc' (#$idNuevo, $rangoTxt, estado inicial: $estado).",
                (string)$idNuevo
            );

            $sync = self::sincronizar_lapsos_por_fecha_model(true);

            $texto = ($estado === 'Activo')
                ? "El lapso académico se creó como Activo y el lapso anterior fue desactivado."
                : "El lapso académico se creó correctamente.";

            if ($valFechas['inicio'] === null) {
                $texto .= " Al no tener fechas configuradas, no participará en la activación automática.";
            } elseif (!empty($sync['desactivados'])) {
                $texto = "El lapso se registró, pero su fecha límite ya venció y se desactivó automáticamente.";
                if (!empty($sync['activado'])) {
                    $texto .= " Se activó automáticamente: " . $sync['activado']['descripcion_lapso'] . ".";
                }
            } elseif (!empty($sync['activado']) && (int)$sync['activado']['codigo_lapso'] === $idNuevo) {
                $texto = "El lapso se creó con fechas vigentes hoy y se activó automáticamente.";
            }

            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "Lapso registrado",
                "Texto"  => $texto,
                "Tipo"   => "success"
            ], JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error",
                "Texto"  => $e->getMessage(),
                "Tipo"   => "error"
            ], JSON_UNESCAPED_UNICODE);
        }
    }

    public function update_lapso_controller() {
        try {
            if (($errorPwd = $this->verificar_password_o_error()) !== null) {
                return $errorPwd;
            }

            $id     = (int)($_POST['codigo_lapso_up'] ?? 0);
            $codigo = '';
            $desc   = substr(trim(self::clean_string($_POST['descripcion_lapso_up'] ?? '')), 0, 90);
            $inicio = trim(self::clean_string($_POST['fecha_inicio_up'] ?? ''));
            $fin    = trim(self::clean_string($_POST['fecha_fin_up'] ?? ''));
            $estado = trim(self::clean_string($_POST['estado_up'] ?? 'Activo'));

            if ($id <= 0 || $desc === "") {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Campos vacíos",
                    "Texto"  => "La descripción del lapso es obligatoria.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }

            $valFechas = $this->validar_fechas_lapso($inicio, $fin);
            if (!$valFechas['ok']) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => $valFechas['titulo'],
                    "Texto"  => $valFechas['mensaje'],
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }

            if (!in_array($estado, ['Activo', 'Inactivo'], true)) {
                $estado = 'Activo';
            }

            $lapsoAnterior = self::obtener_lapso_por_id_model($id);
            if (!$lapsoAnterior) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Lapso no encontrado",
                    "Texto"  => "No se encontró el lapso que intentas modificar.",
                    "Tipo"   => "error"
                ], JSON_UNESCAPED_UNICODE);
            }

            $estadoPrevio = $lapsoAnterior['estado'] ?? 'Activo';
            $desactManual = 0;
            if ($estado === 'Inactivo') {
                if ($estadoPrevio === 'Activo') {
                    $desactManual = 1;
                } else {
                    $fechasCambiaron = (($lapsoAnterior['fecha_inicio'] ?? null) !== $valFechas['inicio'])
                        || (($lapsoAnterior['fecha_fin'] ?? null) !== $valFechas['fin']);
                    $desactManual = ($fechasCambiaron && $valFechas['inicio'] !== null)
                        ? 0
                        : (int)($lapsoAnterior['desactivado_manual'] ?? 0);
                }
            }

            self::update_lapso_model([
                "ID"                => $id,
                "Codigo"            => $codigo,
                "Descripcion"       => $desc,
                "Inicio"            => $valFechas['inicio'],
                "Fin"               => $valFechas['fin'],
                "Estado"            => $estado,
                "DesactivadoManual" => $desactManual
            ]);

            $rangoTxt = ($valFechas['inicio'] && $valFechas['fin'])
                ? ("del " . $valFechas['inicio'] . " al " . $valFechas['fin'])
                : "sin fechas configuradas";

            self::registrar_movimiento_model(
                'Lapsos',
                'Modificar',
                "Se modificó el lapso #$id (antes: '" . $lapsoAnterior['descripcion_lapso'] . "' / " . $lapsoAnterior['estado'] . "; ahora: '$desc', $rangoTxt, estado: $estado).",
                (string)$id
            );

            $sync = self::sincronizar_lapsos_por_fecha_model(true);

            $msg = ($estado === 'Activo')
                ? "Este lapso quedó Activo y los demás fueron desactivados."
                : "Datos del lapso actualizados exitosamente.";

            if (!empty($sync['desactivados'])) {
                $msg = "El lapso se actualizó, pero su fecha límite ya venció y se desactivó automáticamente.";
                if (!empty($sync['activado'])) {
                    $msg .= " Se activó automáticamente el lapso: " . $sync['activado']['descripcion_lapso'] . ".";
                }
            } elseif (!empty($sync['activado'])) {
                $msg .= " Se activó automáticamente el lapso vigente: " . $sync['activado']['descripcion_lapso'] . ".";
            }

            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "Lapso actualizado",
                "Texto"  => $msg,
                "Tipo"   => "success"
            ], JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error",
                "Texto"  => $e->getMessage(),
                "Tipo"   => "error"
            ], JSON_UNESCAPED_UNICODE);
        }
    }

    public function change_status_lapso_controller() {
        try {
            if (($errorPwd = $this->verificar_password_o_error()) !== null) {
                return $errorPwd;
            }

            $id = (int)($_POST['codigo_lapso_status'] ?? 0);
            $lapso = self::obtener_lapso_por_id_model($id);
            if (!$lapso) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Lapso no encontrado",
                    "Texto"  => "No se pudo encontrar el lapso seleccionado.",
                    "Tipo"   => "error"
                ], JSON_UNESCAPED_UNICODE);
            }

            $actual = $lapso['estado'] ?? 'Activo';
            $nuevo  = ($actual === 'Activo') ? 'Inactivo' : 'Activo';

            if ($nuevo === 'Activo' && !empty($lapso['fecha_fin']) && $lapso['fecha_fin'] < date('Y-m-d')) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Lapso vencido",
                    "Texto"  => "No se puede habilitar este lapso porque su fecha límite (" . $lapso['fecha_fin'] . ") ya pasó. Modifica primero sus fechas.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }

            self::change_status_lapso_model($id, $nuevo);

            self::registrar_movimiento_model(
                'Lapsos',
                $nuevo === 'Activo' ? 'Habilitar' : 'Deshabilitar',
                "Se cambió el estado del lapso '" . $lapso['descripcion_lapso'] . "' (#$id) de $actual a $nuevo.",
                (string)$id
            );

            $msg = ($nuevo === 'Activo')
                ? "El lapso fue Habilitado (Activo) y el que estaba activo anteriormente se desactivó."
                : "El lapso fue marcado como Inactivo.";

            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "Estado actualizado",
                "Texto"  => $msg,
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

    public function migrar_estudiantes_controller() {
        try {
            if (($errorPwd = $this->verificar_password_o_error()) !== null) {
                return $errorPwd;
            }

            self::sincronizar_lapsos_por_fecha_model(true);

            $origen  = (int)($_POST['lapso_origen'] ?? 0);
            $destino = (int)($_POST['lapso_destino'] ?? 0);

            if (!$origen || !$destino || $origen === $destino) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Lapsos inválidos",
                    "Texto"  => "Seleccione un lapso de origen y un lapso de destino distintos.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }

            $lapsoOrigen  = self::obtener_lapso_por_id_model($origen);
            $lapsoDestino = self::obtener_lapso_por_id_model($destino);
            if (!$lapsoOrigen || !$lapsoDestino) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Lapsos no encontrados",
                    "Texto"  => "Verifique que el lapso de origen y el de destino existan.",
                    "Tipo"   => "error"
                ], JSON_UNESCAPED_UNICODE);
            }
            if (($lapsoDestino['estado'] ?? '') !== 'Activo') {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Lapso destino inactivo",
                    "Texto"  => "El lapso de destino debe estar Habilitado (Activo) para recibir estudiantes.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }

            $res = self::migrar_lapso_planillas_model($origen, $destino);

            self::registrar_movimiento_model(
                'Lapsos',
                'Migrar estudiantes',
                "Migración de '" . $lapsoOrigen['descripcion_lapso'] . "' (#$origen) hacia '" . $lapsoDestino['descripcion_lapso'] . "' (#$destino): "
                    . $res['migrados'] . " planilla(s) activa(s) transferidas y "
                    . $res['archivados_estudiantes'] . " estudiante(s) inactivo(s) (" . $res['archivados_planillas'] . " planilla(s)) enviados a Archivados.",
                $origen . '->' . $destino
            );

            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "Migración completada",
                "Texto"  => "Planillas activas migradas al siguiente lapso: " . $res['migrados']
                    . ". Estudiantes inactivos enviados a la lista de Archivados (con su planilla): " . $res['archivados_estudiantes']
                    . " (" . $res['archivados_planillas'] . " planillas).",
                "Tipo"   => "success"
            ], JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error en migración",
                "Texto"  => $e->getMessage(),
                "Tipo"   => "error"
            ], JSON_UNESCAPED_UNICODE);
        }
    }

    public function reactivar_archivado_controller() {
        try {
            if (($errorPwd = $this->verificar_password_o_error()) !== null) {
                return $errorPwd;
            }

            self::sincronizar_lapsos_por_fecha_model(true);

            $cedula       = self::clean_string($_POST['cedula_arch'] ?? '');
            $codPlanilla  = (int)($_POST['cod_planilla_arch'] ?? 0);
            $lapsoDestino = (int)($_POST['codigo_lapso_actual'] ?? 0);
            $incluirOtra  = !empty($_POST['incluir_otra_planilla']) && (string)$_POST['incluir_otra_planilla'] === '1';
            $modoCursos   = trim(self::clean_string($_POST['modo_cursos_reactivar'] ?? 'ambos'));

            if ($cedula === "") {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Datos incompletos",
                    "Texto"  => "No se identificó la cédula del estudiante a habilitar.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }

            if ($lapsoDestino <= 0) {
                $lapsoActivo = self::obtener_lapso_activo_actual_model();
                $lapsoDestino = $lapsoActivo ? (int)$lapsoActivo['codigo_lapso'] : 0;
            }

            if ($lapsoDestino <= 0) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Sin lapso activo",
                    "Texto"  => "Primero debe habilitar un Lapso Académico activo para poder reincorporar al estudiante.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }

            $lapsoObj = self::obtener_lapso_por_id_model($lapsoDestino);
            if (!$lapsoObj || ($lapsoObj['estado'] ?? '') !== 'Activo') {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Lapso inválido",
                    "Texto"  => "Debe seleccionar un lapso académico que se encuentre actualmente Activo.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }

            $res = self::reactivar_archivado_model($cedula, $codPlanilla, $lapsoDestino, $incluirOtra, $modoCursos);

            $detalleAlcance = $incluirOtra
                ? 'todas sus planillas archivadas'
                : ('planilla #' . ($codPlanilla ?: 'todas') . ($modoCursos !== 'ambos' ? " ($modoCursos)" : ''));

            self::registrar_movimiento_model(
                'Archivados',
                'Reactivar estudiante',
                "Se habilitó desde Archivados al estudiante C.I: $cedula ($detalleAlcance, reactivadas: " . $res['planillas_reactivadas'] . ") asignándolo al lapso actual '" . $lapsoObj['descripcion_lapso'] . "' (#$lapsoDestino).",
                $cedula
            );

            $textoResp = $incluirOtra
                ? "Se habilitaron todas las planillas archivadas del estudiante (C.I: $cedula) en el lapso actual '" . $lapsoObj['descripcion_lapso'] . "'."
                : ("Se habilitó la inscripción seleccionada del estudiante (C.I: $cedula) en el lapso actual '" . $lapsoObj['descripcion_lapso'] . "'."
                    . (!empty($res['archivadas_restantes']) ? " La otra inscripción permanece en Archivados." : ""));

            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "Inscripción habilitada",
                "Texto"  => $textoResp,
                "Tipo"   => "success"
            ], JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "No se pudo habilitar",
                "Texto"  => $e->getMessage(),
                "Tipo"   => "warning"
            ], JSON_UNESCAPED_UNICODE);
        }
    }

    public function archivar_inscrito_controller() {
        try {
            if (($errorPwd = $this->verificar_password_o_error()) !== null) {
                return $errorPwd;
            }

            $cedula      = trim(self::clean_string($_POST['cedula_arch'] ?? ''));
            $codPlanilla = (int)($_POST['cod_planilla_arch'] ?? 0);
            $numCurso    = ((int)($_POST['num_curso_arch'] ?? 1) === 2) ? 2 : 1;
            $lapsoOrigen = (int)($_POST['lapso_origen_arch'] ?? 0);
            $incluirOtra = !empty($_POST['incluir_otra_planilla']) && (string)$_POST['incluir_otra_planilla'] === '1';

            if ($cedula === '' && $codPlanilla <= 0) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Datos incompletos",
                    "Texto"  => "No se pudo identificar ni la cédula ni la planilla del estudiante a archivar.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }

            $res = self::archivar_estudiante_planilla_model($cedula, $codPlanilla, $lapsoOrigen, $numCurso, $incluirOtra);
            $cedFinal = $res['cedula'] ?? $cedula;

            $alcanceLog = $incluirOtra
                ? 'todas sus inscripciones'
                : ('solo la inscripción seleccionada (planilla #' . $codPlanilla . ', curso ' . $numCurso . ')');

            self::registrar_movimiento_model(
                'Archivados',
                'Archivar inscripción',
                "Se archivó desde Inscritos por Lapso a " . $res['estudiante'] . " (C.I: $cedFinal, $alcanceLog, archivadas: " . $res['planillas_archivadas'] . ", restantes activas: " . $res['planillas_restantes'] . ").",
                $cedFinal
            );

            if (!empty($res['estudiante_archivado'])) {
                $tituloResp = $incluirOtra ? "Inscripciones archivadas" : "Estudiante archivado";
                $textoResp  = $res['estudiante'] . " (C.I: $cedFinal) y "
                    . ($incluirOtra ? "ambas inscripciones fueron enviadas" : "su inscripción fueron enviados")
                    . " a Estudiantes Archivados.";
            } else {
                $tituloResp = "Planilla archivada";
                $textoResp  = "Se archivó únicamente la inscripción seleccionada de " . $res['estudiante']
                    . " (C.I: $cedFinal). Su otra inscripción y su expediente permanecen activos.";
            }

            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => $tituloResp,
                "Texto"  => $textoResp,
                "Tipo"   => "success"
            ], JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error al archivar",
                "Texto"  => $e->getMessage(),
                "Tipo"   => "error"
            ], JSON_UNESCAPED_UNICODE);
        }
    }
}