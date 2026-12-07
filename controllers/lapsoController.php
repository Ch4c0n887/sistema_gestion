<?php
if (isset($peticionAjax) && $peticionAjax) {
    require_once "../models/lapsoModel.php";
} else {
    require_once "./models/lapsoModel.php";
}

class lapsoController extends lapsoModel {

    public function add_lapso_controller() {
        try {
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
                ]);
            }

            if ($fin < $inicio) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Fechas inválidas",
                    "Texto"  => "La fecha de fin debe ser posterior a la fecha de inicio.",
                    "Tipo"   => "error"
                ]);
            }

            if ($codigo === "") {
                $codigo = "LAP-" . date('Y', strtotime($inicio)) . "-" . rand(100, 999);
            }

            $check = self::ejecutar_consulta_simple("SELECT codigo_lapso FROM lapso WHERE codigo = '$codigo'");
            if ($check->rowCount() > 0) {
                $codigo = $codigo . "-" . rand(10, 99);
            }

            self::add_lapso_model([
                "Codigo"      => $codigo,
                "Descripcion" => $desc,
                "Inicio"      => $inicio,
                "Fin"         => $fin,
                "Estado"      => $estado
            ]);

            $texto = ($estado === 'Activo')
                ? "El lapso académico se creó como Activo y el lapso anterior fue desactivado automáticamente."
                : "El lapso académico se creó correctamente.";

            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "Lapso registrado",
                "Texto"  => $texto,
                "Tipo"   => "success"
            ]);
        } catch (Throwable $e) {
            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error",
                "Texto"  => $e->getMessage(),
                "Tipo"   => "error"
            ]);
        }
    }

    public function update_lapso_controller() {
        try {
            $id     = (int)($_POST['codigo_lapso_up'] ?? 0);
            $codigo = substr(trim(self::clean_string($_POST['codigo_up'] ?? '')), 0, 20);
            $desc   = substr(trim(self::clean_string($_POST['descripcion_lapso_up'] ?? '')), 0, 90);
            $inicio = trim(self::clean_string($_POST['fecha_inicio_up'] ?? ''));
            $fin    = trim(self::clean_string($_POST['fecha_fin_up'] ?? ''));
            $estado = trim(self::clean_string($_POST['estado_up'] ?? 'Activo'));

            if ($id <= 0 || $codigo === "" || $desc === "" || $inicio === "" || $fin === "") {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Campos vacíos",
                    "Texto"  => "No puede dejar campos vacíos al modificar el lapso.",
                    "Tipo"   => "warning"
                ]);
            }

            if ($fin < $inicio) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Fechas inválidas",
                    "Texto"  => "La fecha de fin debe ser posterior a la fecha de inicio.",
                    "Tipo"   => "error"
                ]);
            }

            self::update_lapso_model([
                "ID"          => $id,
                "Codigo"      => $codigo,
                "Descripcion" => $desc,
                "Inicio"      => $inicio,
                "Fin"         => $fin,
                "Estado"      => $estado
            ]);

            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "Lapso actualizado",
                "Texto"  => ($estado === 'Activo')
                    ? "Este lapso quedó Activo y los demás fueron desactivados."
                    : "Datos del lapso actualizados exitosamente.",
                "Tipo"   => "success"
            ]);
        } catch (Throwable $e) {
            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error",
                "Texto"  => $e->getMessage(),
                "Tipo"   => "error"
            ]);
        }
    }

    public function change_status_lapso_controller() {
        try {
            $id     = (int)($_POST['codigo_lapso_status'] ?? 0);
            $actual = trim(self::clean_string($_POST['estado_actual'] ?? 'Activo'));
            $nuevo  = ($actual === 'Activo') ? 'Inactivo' : 'Activo';

            self::change_status_lapso_model($id, $nuevo);

            $msg = ($nuevo === 'Activo')
                ? "El lapso fue Habilitado (Activo) y el que estaba activo anteriormente se desactivó."
                : "El lapso fue marcado como Inactivo.";

            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "Estado actualizado",
                "Texto"  => $msg,
                "Tipo"   => "success"
            ]);
        } catch (Throwable $e) {
            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error",
                "Texto"  => "No se pudo cambiar el estado.",
                "Tipo"   => "error"
            ]);
        }
    }

    public function migrar_estudiantes_controller() {
        try {
            $origen  = (int)($_POST['lapso_origen'] ?? 0);
            $destino = (int)($_POST['lapso_destino'] ?? 0);

            if (!$origen || !$destino || $origen === $destino) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Lapsos inválidos",
                    "Texto"  => "Seleccione un lapso de origen y un lapso de destino distintos.",
                    "Tipo"   => "warning"
                ]);
            }

            $q = self::migrar_lapso_planillas_model($origen, $destino);
            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "Migración completada",
                "Texto"  => "Se transfirieron " . $q->rowCount() . " planillas al nuevo lapso.",
                "Tipo"   => "success"
            ]);
        } catch (Throwable $e) {
            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error",
                "Texto"  => $e->getMessage(),
                "Tipo"   => "error"
            ]);
        }
    }
}