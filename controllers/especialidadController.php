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
            $desc    = trim(substr(self::clean_string($_POST['descripcion'] ?? ''), 0, 80));
            $id_area = !empty($_POST['id_area_conocimiento']) ? (int)$_POST['id_area_conocimiento'] : null;
            $estado  = self::clean_string($_POST['estado'] ?? 'Activo');

            if ($desc === "" || !$id_area) {
                return json_encode(["Alerta" => "simple", "Titulo" => "Campos vacíos", "Texto" => "Complete la descripción y seleccione el Área de Conocimiento.", "Tipo" => "warning"], JSON_UNESCAPED_UNICODE);
            }
            if (!in_array($estado, ['Activo', 'Inactivo'], true)) {
                $estado = 'Activo';
            }

            $chk = self::conectar()->prepare("SELECT codigo_especialidad FROM especialidad WHERE id_area_conocimiento = :Area AND LOWER(TRIM(descripcion)) = LOWER(TRIM(:Desc)) LIMIT 1");
            $chk->execute([":Area" => $id_area, ":Desc" => $desc]);
            if ($chk->fetchColumn()) {
                return json_encode(["Alerta" => "simple", "Titulo" => "Especialidad duplicada", "Texto" => "Ya existe esa especialidad dentro del Área de Conocimiento seleccionada.", "Tipo" => "warning"], JSON_UNESCAPED_UNICODE);
            }

            self::add_especialidad_model([
                "Codigo"             => $codigo,
                "Descripcion"        => $desc,
                "IdAreaConocimiento" => $id_area,
                "Estado"             => $estado
            ]);

            return json_encode(["Alerta" => "recargar", "Titulo" => "Especialidad registrada", "Texto" => "La especialidad se guardó en la base de datos.", "Tipo" => "success"], JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            return json_encode(["Alerta" => "simple", "Titulo" => "Error", "Texto" => $e->getMessage(), "Tipo" => "error"], JSON_UNESCAPED_UNICODE);
        }
    }

    public function update_especialidad_controller() {
        try {
            $id      = (int)($_POST['codigo_especialidad_up'] ?? 0);
            $codigo  = '';
            $desc    = trim(substr(self::clean_string($_POST['descripcion_up'] ?? ''), 0, 80));
            $id_area = !empty($_POST['id_area_conocimiento_up']) ? (int)$_POST['id_area_conocimiento_up'] : null;
            $estado  = self::clean_string($_POST['estado_up'] ?? 'Activo');

            if ($id <= 0 || $desc === "" || !$id_area) {
                return json_encode(["Alerta" => "simple", "Titulo" => "Campos vacíos", "Texto" => "Complete la descripción y seleccione el Área de Conocimiento.", "Tipo" => "warning"], JSON_UNESCAPED_UNICODE);
            }
            if (!in_array($estado, ['Activo', 'Inactivo'], true)) {
                $estado = 'Activo';
            }

            $chk = self::conectar()->prepare("SELECT codigo_especialidad FROM especialidad WHERE id_area_conocimiento = :Area AND LOWER(TRIM(descripcion)) = LOWER(TRIM(:Desc)) AND codigo_especialidad <> :ID LIMIT 1");
            $chk->execute([":Area" => $id_area, ":Desc" => $desc, ":ID" => $id]);
            if ($chk->fetchColumn()) {
                return json_encode(["Alerta" => "simple", "Titulo" => "Especialidad duplicada", "Texto" => "Ya existe otra especialidad igual dentro del Área de Conocimiento seleccionada.", "Tipo" => "warning"], JSON_UNESCAPED_UNICODE);
            }

            self::update_especialidad_model([
                "ID"                 => $id,
                "Codigo"             => $codigo,
                "Descripcion"        => $desc,
                "IdAreaConocimiento" => $id_area,
                "Estado"             => $estado
            ]);

            return json_encode(["Alerta" => "recargar", "Titulo" => "Actualizada", "Texto" => "Especialidad actualizada exitosamente.", "Tipo" => "success"], JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            return json_encode(["Alerta" => "simple", "Titulo" => "Error", "Texto" => $e->getMessage(), "Tipo" => "error"], JSON_UNESCAPED_UNICODE);
        }
    }

    public function change_status_especialidad_controller() {
        try {
            $id     = (int)($_POST['codigo_especialidad_status'] ?? 0);
            $actual = self::clean_string($_POST['estado_actual'] ?? 'Activo');
            if ($id <= 0) {
                return json_encode(["Alerta" => "simple", "Titulo" => "Datos inválidos", "Texto" => "No se pudo identificar la especialidad.", "Tipo" => "error"], JSON_UNESCAPED_UNICODE);
            }
            $nuevo  = ($actual === 'Activo') ? 'Inactivo' : 'Activo';

            self::change_status_especialidad_model($id, $nuevo);
            return json_encode(["Alerta" => "recargar", "Titulo" => "Estado cambiado", "Texto" => "La especialidad ahora está " . $nuevo . ".", "Tipo" => "success"], JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            return json_encode(["Alerta" => "simple", "Titulo" => "Error", "Texto" => "No se pudo cambiar el estado.", "Tipo" => "error"], JSON_UNESCAPED_UNICODE);
        }
    }
}