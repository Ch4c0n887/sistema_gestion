<?php
if (isset($peticionAjax) && $peticionAjax) {
    require_once "../models/areaModel.php";
} else {
    require_once "./models/areaModel.php";
}

class areaController extends areaModel {

    public function add_area_controller() {
        try {
            $codigo      = trim(self::clean_string($_POST['codigo'] ?? ''));
            $nombre      = trim(self::clean_string($_POST['nombre_area'] ?? ''));
            $descripcion = trim(self::clean_string($_POST['descripcion'] ?? ''));
            $motor       = (int)($_POST['codigo_motor'] ?? 0);
            $programa    = (int)($_POST['codigo_programa'] ?? 0);
            $curso       = (int)($_POST['codigo_curso'] ?? 0);
            $fecha       = trim(self::clean_string($_POST['fecha_registro'] ?? date('Y-m-d')));
            $estado      = trim(self::clean_string($_POST['estado'] ?? 'Activo'));

            if ($nombre === "" || $descripcion === "" || $motor <= 0 || $programa <= 0 || $curso <= 0) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Campos vacíos",
                    "Texto"  => "Seleccione Motor, Programa y Curso, e indique el nombre y la descripción del área.",
                    "Tipo"   => "warning"
                ]);
            }

            if (!self::validar_seleccion_formacion_model($motor, $programa, $curso)) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Selección académica inválida",
                    "Texto"  => "El Programa debe pertenecer al Motor y el Curso debe pertenecer al Programa seleccionado.",
                    "Tipo"   => "warning"
                ]);
            }

            if (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s.,()\/-]+$/u', $nombre)) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Formato inválido",
                    "Texto"  => "El nombre del área de formación solo puede contener letras.",
                    "Tipo"   => "error"
                ]);
            }

            if ($codigo === "") {
                $limpio = preg_replace('/[^A-Za-z]/', '', iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $nombre));
                $pref   = strtoupper(substr($limpio ?: 'AREA', 0, 4));
                $codigo = "AR-" . $pref . "-" . rand(100, 999);
            }

            self::add_area_model([
                "Codigo"      => $codigo,
                "Nombre"      => $nombre,
                "Descripcion" => $descripcion,
                "Curso"       => $curso,
                "Fecha"       => $fecha ?: date('Y-m-d'),
                "Estado"      => $estado ?: 'Activo'
            ]);

            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "Área registrada",
                "Texto"  => "El Área de Formación se registró correctamente con el código " . $codigo . ".",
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

    public function update_area_controller() {
        try {
            $id          = (int)($_POST['codigo_area_formacion_up'] ?? 0);
            $codigo      = trim(self::clean_string($_POST['codigo_up'] ?? ''));
            $nombre      = trim(self::clean_string($_POST['nombre_area_up'] ?? ''));
            $descripcion = trim(self::clean_string($_POST['descripcion_up'] ?? ''));
            $motor       = (int)($_POST['codigo_motor_up'] ?? 0);
            $programa    = (int)($_POST['codigo_programa_up'] ?? 0);
            $curso       = (int)($_POST['codigo_curso_up'] ?? 0);
            $estado      = trim(self::clean_string($_POST['estado_up'] ?? 'Activo'));

            if ($id <= 0 || $nombre === "" || $descripcion === "" || $motor <= 0 || $programa <= 0 || $curso <= 0) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Campos vacíos",
                    "Texto"  => "Seleccione Motor, Programa y Curso, e indique el nombre y la descripción del área.",
                    "Tipo"   => "warning"
                ]);
            }

            if (!self::validar_seleccion_formacion_model($motor, $programa, $curso)) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Selección académica inválida",
                    "Texto"  => "El Programa debe pertenecer al Motor y el Curso debe pertenecer al Programa seleccionado.",
                    "Tipo"   => "warning"
                ]);
            }

            if (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s.,()\/-]+$/u', $nombre)) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Formato inválido",
                    "Texto"  => "El nombre del área solo permite letras.",
                    "Tipo"   => "error"
                ]);
            }

            self::update_area_model([
                "ID"          => $id,
                "Codigo"      => $codigo,
                "Nombre"      => $nombre,
                "Descripcion" => $descripcion,
                "Curso"       => $curso,
                "Estado"      => $estado
            ]);

            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "Área actualizada",
                "Texto"  => "Los datos del Área de Formación fueron actualizados.",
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

    public function change_status_area_controller() {
        try {
            $id     = (int)($_POST['codigo_area_status'] ?? 0);
            $actual = trim(self::clean_string($_POST['estado_actual'] ?? 'Activo'));
            $nuevo  = ($actual === 'Activo') ? 'Inactivo' : 'Activo';

            self::change_status_area_model($id, $nuevo);
            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "Estado actualizado",
                "Texto"  => "El estado del Área de Formación cambió a " . $nuevo . ".",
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
}