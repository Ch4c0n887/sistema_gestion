<?php
if (isset($peticionAjax) && $peticionAjax) {
    require_once "../models/lugarTrabajoModel.php";
} else {
    require_once "./models/lugarTrabajoModel.php";
}

class lugarTrabajoController extends lugarTrabajoModel {

    public function add_lugar_trabajo_controller() {
        try {
            $nombre = trim(self::clean_string($_POST['nombre_lugar_trabajo'] ?? ''));
            $sector = trim(self::clean_string($_POST['sector'] ?? ''));
            $estado = self::clean_string($_POST['estado'] ?? 'Activo');

            if ($nombre === "" || $sector === "") {
                return $this->respuesta("simple", "Campos obligatorios", "Indique el nombre del lugar de trabajo y su sector.", "warning");
            }
            if (mb_strlen($nombre, 'UTF-8') > 150 || mb_strlen($sector, 'UTF-8') > 50) {
                return $this->respuesta("simple", "Texto demasiado largo", "El nombre admite hasta 150 caracteres y el sector hasta 50.", "warning");
            }
            if (!in_array($estado, ["Activo", "Inactivo"], true)) {
                return $this->respuesta("simple", "Estado inválido", "Seleccione un estado válido.", "warning");
            }
            if (self::existe_nombre_lugar_trabajo_model($nombre)) {
                return $this->respuesta("simple", "Lugar ya registrado", "Ya existe un lugar de trabajo con ese nombre.", "warning");
            }

            self::add_lugar_trabajo_model([
                "Nombre" => $nombre,
                "Sector" => $sector,
                "Estado" => $estado
            ]);
            return $this->respuesta("recargar", "Lugar de trabajo registrado", "El lugar de trabajo se guardó correctamente.", "success");
        } catch (Throwable $e) {
            return $this->respuesta("simple", "Error al registrar", $e->getMessage(), "error");
        }
    }

    public function update_lugar_trabajo_controller() {
        try {
            $id = (int)($_POST['id_lugar_trabajo_up'] ?? 0);
            $nombre = trim(self::clean_string($_POST['nombre_lugar_trabajo_up'] ?? ''));
            $sector = trim(self::clean_string($_POST['sector_up'] ?? ''));
            $estado = self::clean_string($_POST['estado_up'] ?? '');

            if ($id <= 0 || $nombre === "" || $sector === "") {
                return $this->respuesta("simple", "Campos obligatorios", "Complete el nombre y el sector del lugar de trabajo.", "warning");
            }
            if (mb_strlen($nombre, 'UTF-8') > 150 || mb_strlen($sector, 'UTF-8') > 50) {
                return $this->respuesta("simple", "Texto demasiado largo", "El nombre admite hasta 150 caracteres y el sector hasta 50.", "warning");
            }
            if (!in_array($estado, ["Activo", "Inactivo"], true)) {
                return $this->respuesta("simple", "Estado inválido", "Seleccione un estado válido.", "warning");
            }
            if (self::existe_nombre_lugar_trabajo_model($nombre, $id)) {
                return $this->respuesta("simple", "Lugar ya registrado", "Ya existe otro lugar de trabajo con ese nombre.", "warning");
            }

            self::update_lugar_trabajo_model([
                "ID" => $id,
                "Nombre" => $nombre,
                "Sector" => $sector,
                "Estado" => $estado
            ]);
            return $this->respuesta("recargar", "Lugar actualizado", "Los datos del lugar de trabajo se actualizaron.", "success");
        } catch (Throwable $e) {
            return $this->respuesta("simple", "Error al actualizar", $e->getMessage(), "error");
        }
    }

    public function change_status_lugar_trabajo_controller() {
        try {
            $id = (int)($_POST['id_lugar_trabajo_status'] ?? 0);
            $actual = self::clean_string($_POST['estado_actual'] ?? '');
            if ($id <= 0 || !in_array($actual, ["Activo", "Inactivo"], true)) {
                return $this->respuesta("simple", "Datos inválidos", "No se pudo identificar el lugar de trabajo.", "warning");
            }

            $nuevo = $actual === "Activo" ? "Inactivo" : "Activo";
            self::change_status_lugar_trabajo_model($id, $nuevo);
            return $this->respuesta("recargar", "Estado actualizado", "El lugar de trabajo ahora está " . $nuevo . ".", "success");
        } catch (Throwable $e) {
            return $this->respuesta("simple", "Error al actualizar", $e->getMessage(), "error");
        }
    }

    private function respuesta($tipoAlerta, $titulo, $texto, $tipo) {
        return json_encode([
            "Alerta" => $tipoAlerta,
            "Titulo" => $titulo,
            "Texto" => $texto,
            "Tipo" => $tipo
        ], JSON_UNESCAPED_UNICODE);
    }
}
