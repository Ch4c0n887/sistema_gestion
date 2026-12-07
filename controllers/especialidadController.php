<?php
if (isset($peticionAjax) && $peticionAjax) {
    require_once "../models/especialidadModel.php";
} else {
    require_once "./models/especialidadModel.php";
}

class especialidadController extends especialidadModel {

    public function add_especialidad_controller() {
        try {
            $codigo  = substr(self::clean_string($_POST['codigo'] ?? ''), 0, 20);
            $desc    = substr(self::clean_string($_POST['descripcion'] ?? ''), 0, 80);
            $id_area = !empty($_POST['id_area_conocimiento']) ? (int)$_POST['id_area_conocimiento'] : null;
            $estado  = self::clean_string($_POST['estado'] ?? 'Activo');

            if ($codigo === "" || $desc === "" || !$id_area) {
                return json_encode(["Alerta" => "simple", "Titulo" => "Campos vacíos", "Texto" => "Complete el código, la descripción y seleccione el Área de Conocimiento.", "Tipo" => "warning"]);
            }

            $check = self::ejecutar_consulta_simple("SELECT codigo_especialidad FROM especialidad WHERE codigo = '$codigo'");
            if ($check->rowCount() > 0) {
                return json_encode(["Alerta" => "simple", "Titulo" => "Código duplicado", "Texto" => "Ya existe una especialidad con ese código.", "Tipo" => "error"]);
            }

            self::add_especialidad_model([
                "Codigo"             => $codigo,
                "Descripcion"        => $desc,
                "IdAreaConocimiento" => $id_area,
                "Estado"             => $estado
            ]);

            return json_encode(["Alerta" => "recargar", "Titulo" => "Especialidad registrada", "Texto" => "La especialidad se guardó en la base de datos.", "Tipo" => "success"]);
        } catch (Throwable $e) {
            return json_encode(["Alerta" => "simple", "Titulo" => "Error", "Texto" => $e->getMessage(), "Tipo" => "error"]);
        }
    }

    public function update_especialidad_controller() {
        try {
            $id      = (int)($_POST['codigo_especialidad_up'] ?? 0);
            $codigo  = substr(self::clean_string($_POST['codigo_up'] ?? ''), 0, 20);
            $desc    = substr(self::clean_string($_POST['descripcion_up'] ?? ''), 0, 80);
            $id_area = !empty($_POST['id_area_conocimiento_up']) ? (int)$_POST['id_area_conocimiento_up'] : null;
            $estado  = self::clean_string($_POST['estado_up'] ?? 'Activo');

            self::update_especialidad_model([
                "ID"                 => $id,
                "Codigo"             => $codigo,
                "Descripcion"        => $desc,
                "IdAreaConocimiento" => $id_area,
                "Estado"             => $estado
            ]);

            return json_encode(["Alerta" => "recargar", "Titulo" => "Actualizada", "Texto" => "Especialidad actualizada exitosamente.", "Tipo" => "success"]);
        } catch (Throwable $e) {
            return json_encode(["Alerta" => "simple", "Titulo" => "Error", "Texto" => $e->getMessage(), "Tipo" => "error"]);
        }
    }

    public function change_status_especialidad_controller() {
        try {
            $id     = (int)($_POST['codigo_especialidad_status'] ?? 0);
            $actual = self::clean_string($_POST['estado_actual'] ?? 'Activo');
            $nuevo  = ($actual === 'Activo') ? 'Inactivo' : 'Activo';

            self::change_status_especialidad_model($id, $nuevo);
            return json_encode(["Alerta" => "recargar", "Titulo" => "Estado cambiado", "Texto" => "La especialidad ahora está " . $nuevo . ".", "Tipo" => "success"]);
        } catch (Throwable $e) {
            return json_encode(["Alerta" => "simple", "Titulo" => "Error", "Texto" => "No se pudo cambiar el estado.", "Tipo" => "error"]);
        }
    }
}