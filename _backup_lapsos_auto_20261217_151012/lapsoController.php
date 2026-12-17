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

            if ($desc === "" || $inicio === "" || $fin === "") {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Campos vacíos",
                    "Texto"  => "Complete la descripción, fecha de inicio y fecha de fin.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }

            if ($fin < $inicio) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Fechas inválidas",
                    "Texto"  => "La fecha de fin debe ser posterior a la fecha de inicio.",
                    "Tipo"   => "error"
                ], JSON_UNESCAPED_UNICODE);
            }

            if (!in_array($estado, ['Activo', 'Inactivo'], true)) {
                $estado = 'Activo';
            }

            $idNuevo = self::add_lapso_model([
                "Codigo"      => $codigo,
                "Descripcion" => $desc,
                "Inicio"      => $inicio,
                "Fin"         => $fin,
                "Estado"      => $estado
            ]);

            self::registrar_movimiento_model(
                'Lapsos',
                'Registrar',
                "Se creó el lapso '$desc' (#$idNuevo, del $inicio al $fin, estado: $estado).",
                (string)$idNuevo
            );

            $texto = ($estado === 'Activo')
                ? "El lapso académico se creó como Activo y el lapso anterior fue desactivado automáticamente."
                : "El lapso académico se creó correctamente.";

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

            if ($id <= 0 || $desc === "" || $inicio === "" || $fin === "") {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Campos vacíos",
                    "Texto"  => "No puede dejar campos vacíos al modificar el lapso.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }

            if ($fin < $inicio) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Fechas inválidas",
                    "Texto"  => "La fecha de fin debe ser posterior a la fecha de inicio.",
                    "Tipo"   => "error"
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

            self::update_lapso_model([
                "ID"          => $id,
                "Codigo"      => $codigo,
                "Descripcion" => $desc,
                "Inicio"      => $inicio,
                "Fin"         => $fin,
                "Estado"      => $estado
            ]);

            self::registrar_movimiento_model(
                'Lapsos',
                'Modificar',
                "Se modificó el lapso #$id (antes: '" . $lapsoAnterior['descripcion_lapso'] . "' / " . $lapsoAnterior['estado'] . "; ahora: '$desc' del $inicio al $fin / $estado).",
                (string)$id
            );

            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "Lapso actualizado",
                "Texto"  => ($estado === 'Activo')
                    ? "Este lapso quedó Activo y los demás fueron desactivados."
                    : "Datos del lapso actualizados exitosamente.",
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

            $cedula       = self::clean_string($_POST['cedula_arch'] ?? '');
            $codPlanilla  = (int)($_POST['cod_planilla_arch'] ?? 0);
            $lapsoDestino = (int)($_POST['codigo_lapso_actual'] ?? 0);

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

            $res = self::reactivar_archivado_model($cedula, $codPlanilla, $lapsoDestino);

            self::registrar_movimiento_model(
                'Archivados',
                'Reactivar estudiante',
                "Se habilitó desde Archivados al estudiante C.I: $cedula (planilla #" . ($codPlanilla ?: 'todas') . ", reactivadas: " . $res['planillas_reactivadas'] . ") asignándolo al lapso actual '" . $lapsoObj['descripcion_lapso'] . "' (#$lapsoDestino).",
                $cedula
            );

            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "Estudiante habilitado",
                "Texto"  => "El estudiante (C.I: $cedula) y su planilla fueron habilitados nuevamente y asignados al lapso actual '" . $lapsoObj['descripcion_lapso'] . "'.",
                "Tipo"   => "success"
            ], JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error al reactivar",
                "Texto"  => $e->getMessage(),
                "Tipo"   => "error"
            ], JSON_UNESCAPED_UNICODE);
        }
    }
}