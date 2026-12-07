<?php
if (isset($peticionAjax) && $peticionAjax) {
    require_once "../models/areaConocimientoModel.php";
} else {
    require_once "./models/areaConocimientoModel.php";
}

class areaConocimientoController extends areaConocimientoModel {

    public function add_area_conocimiento_controller() {
        try {
            $codigo = substr(self::clean_string($_POST['codigo_area_conocimiento'] ?? ''), 0, 20);
            $nombre = substr(self::clean_string($_POST['nombre_area_conocimiento'] ?? ''), 0, 80);
            $desc   = substr(self::clean_string($_POST['descripcion'] ?? ''), 0, 180);
            $estado = self::clean_string($_POST['estado'] ?? 'Activo');

            if ($codigo === "" || $nombre === "") {
                return json_encode(["Alerta" => "simple", "Titulo" => "Campos vacíos", "Texto" => "Complete el código y nombre del área.", "Tipo" => "warning"]);
            }

            $check = self::ejecutar_consulta_simple("SELECT id_area_conocimiento FROM area_conocimiento WHERE codigo_area_conocimiento = '$codigo'");
            if ($check->rowCount() > 0) {
                return json_encode(["Alerta" => "simple", "Titulo" => "Código duplicado", "Texto" => "Ese código ya está registrado.", "Tipo" => "error"]);
            }

            self::add_area_conocimiento_model([
                "Codigo"      => $codigo,
                "Nombre"      => $nombre,
                "Descripcion" => $desc,
                "Estado"      => $estado
            ]);

            return json_encode(["Alerta" => "recargar", "Titulo" => "Registrada", "Texto" => "Área de Conocimiento registrada con éxito.", "Tipo" => "success"]);
        } catch (Throwable $e) {
            return json_encode(["Alerta" => "simple", "Titulo" => "Error", "Texto" => $e->getMessage(), "Tipo" => "error"]);
        }
    }

    public function update_area_conocimiento_controller() {
        try {
            $id     = (int)($_POST['id_area_conocimiento_up'] ?? 0);
            $codigo = substr(self::clean_string($_POST['codigo_area_conocimiento_up'] ?? ''), 0, 20);
            $nombre = substr(self::clean_string($_POST['nombre_area_conocimiento_up'] ?? ''), 0, 80);
            $desc   = substr(self::clean_string($_POST['descripcion_up'] ?? ''), 0, 180);
            $estado = self::clean_string($_POST['estado_up'] ?? 'Activo');

            self::update_area_conocimiento_model([
                "ID"          => $id,
                "Codigo"      => $codigo,
                "Nombre"      => $nombre,
                "Descripcion" => $desc,
                "Estado"      => $estado
            ]);

            return json_encode(["Alerta" => "recargar", "Titulo" => "Actualizada", "Texto" => "Área de Conocimiento actualizada.", "Tipo" => "success"]);
        } catch (Throwable $e) {
            return json_encode(["Alerta" => "simple", "Titulo" => "Error", "Texto" => $e->getMessage(), "Tipo" => "error"]);
        }
    }

    public function change_status_area_conocimiento_controller() {
        try {
            $id     = (int)($_POST['id_area_conocimiento_status'] ?? 0);
            $actual = self::clean_string($_POST['estado_actual'] ?? 'Activo');
            $nuevo  = ($actual === 'Activo') ? 'Inactivo' : 'Activo';

            self::change_status_area_conocimiento_model($id, $nuevo);
            return json_encode(["Alerta" => "recargar", "Titulo" => "Estado actualizado", "Texto" => "Ahora se encuentra " . $nuevo . ".", "Tipo" => "success"]);
        } catch (Throwable $e) {
            return json_encode(["Alerta" => "simple", "Titulo" => "Error", "Texto" => "No se pudo cambiar el estado.", "Tipo" => "error"]);
        }
    }
}