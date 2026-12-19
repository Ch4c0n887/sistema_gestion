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
            $nombre = trim(substr(self::clean_string($_POST['nombre_area_conocimiento'] ?? ''), 0, 80));
            $desc   = substr(self::clean_string($_POST['descripcion'] ?? ''), 0, 180);
            $estado = self::clean_string($_POST['estado'] ?? 'Activo');

            if ($nombre === "") {
                return json_encode(["Alerta" => "simple", "Titulo" => "Campos vacíos", "Texto" => "Complete el nombre del área.", "Tipo" => "warning"], JSON_UNESCAPED_UNICODE);
            }
            if (!in_array($estado, ['Activo', 'Inactivo'], true)) {
                $estado = 'Activo';
            }

            $chk = self::conectar()->prepare("SELECT id_area_conocimiento FROM area_conocimiento WHERE LOWER(TRIM(nombre_area_conocimiento)) = LOWER(TRIM(:Nombre)) LIMIT 1");
            $chk->execute([":Nombre" => $nombre]);
            if ($chk->fetchColumn()) {
                return json_encode(["Alerta" => "simple", "Titulo" => "Área duplicada", "Texto" => "Ya existe un Área de Conocimiento con ese nombre.", "Tipo" => "warning"], JSON_UNESCAPED_UNICODE);
            }

            self::add_area_conocimiento_model([
                "Codigo"      => $codigo,
                "Nombre"      => $nombre,
                "Descripcion" => $desc,
                "Estado"      => $estado
            ]);

            return json_encode(["Alerta" => "recargar", "Titulo" => "Registrada", "Texto" => "Área de Conocimiento registrada con éxito.", "Tipo" => "success"], JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            return json_encode(["Alerta" => "simple", "Titulo" => "Error", "Texto" => $e->getMessage(), "Tipo" => "error"], JSON_UNESCAPED_UNICODE);
        }
    }

    public function update_area_conocimiento_controller() {
        try {
            $id     = (int)($_POST['id_area_conocimiento_up'] ?? 0);
            $codigo = '';
            $nombre = trim(substr(self::clean_string($_POST['nombre_area_conocimiento_up'] ?? ''), 0, 80));
            $desc   = substr(self::clean_string($_POST['descripcion_up'] ?? ''), 0, 180);
            $estado = self::clean_string($_POST['estado_up'] ?? 'Activo');

            if ($id <= 0 || $nombre === "") {
                return json_encode(["Alerta" => "simple", "Titulo" => "Campos vacíos", "Texto" => "Complete el nombre del área.", "Tipo" => "warning"], JSON_UNESCAPED_UNICODE);
            }
            if (!in_array($estado, ['Activo', 'Inactivo'], true)) {
                $estado = 'Activo';
            }

            $chk = self::conectar()->prepare("SELECT id_area_conocimiento FROM area_conocimiento WHERE LOWER(TRIM(nombre_area_conocimiento)) = LOWER(TRIM(:Nombre)) AND id_area_conocimiento <> :ID LIMIT 1");
            $chk->execute([":Nombre" => $nombre, ":ID" => $id]);
            if ($chk->fetchColumn()) {
                return json_encode(["Alerta" => "simple", "Titulo" => "Área duplicada", "Texto" => "Ya existe otra Área de Conocimiento con ese nombre.", "Tipo" => "warning"], JSON_UNESCAPED_UNICODE);
            }

            self::update_area_conocimiento_model([
                "ID"          => $id,
                "Codigo"      => $codigo,
                "Nombre"      => $nombre,
                "Descripcion" => $desc,
                "Estado"      => $estado
            ]);

            return json_encode(["Alerta" => "recargar", "Titulo" => "Actualizada", "Texto" => "Área de Conocimiento actualizada.", "Tipo" => "success"], JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            return json_encode(["Alerta" => "simple", "Titulo" => "Error", "Texto" => $e->getMessage(), "Tipo" => "error"], JSON_UNESCAPED_UNICODE);
        }
    }

    public function change_status_area_conocimiento_controller() {
        try {
            $id     = (int)($_POST['id_area_conocimiento_status'] ?? 0);
            $actual = self::clean_string($_POST['estado_actual'] ?? 'Activo');
            if ($id <= 0) {
                return json_encode(["Alerta" => "simple", "Titulo" => "Datos inválidos", "Texto" => "No se pudo identificar el área.", "Tipo" => "error"], JSON_UNESCAPED_UNICODE);
            }
            $nuevo  = ($actual === 'Activo') ? 'Inactivo' : 'Activo';

            self::change_status_area_conocimiento_model($id, $nuevo);
            return json_encode(["Alerta" => "recargar", "Titulo" => "Estado actualizado", "Texto" => "Ahora se encuentra " . $nuevo . ".", "Tipo" => "success"], JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            return json_encode(["Alerta" => "simple", "Titulo" => "Error", "Texto" => "No se pudo cambiar el estado.", "Tipo" => "error"], JSON_UNESCAPED_UNICODE);
        }
    }
}