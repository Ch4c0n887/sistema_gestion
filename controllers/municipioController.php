<?php
if (isset($peticionAjax) && $peticionAjax) {
    require_once "../models/municipioModel.php";
} else {
    require_once "./models/municipioModel.php";
}

class municipioController extends municipioModel {

    public function add_municipio_controller() {
        try {
            $nombre    = trim(self::clean_string($_POST['nombre_municipio'] ?? ''));
            $id_estado = trim(self::clean_string($_POST['id_estado'] ?? ''));
            $estado    = trim(self::clean_string($_POST['estado'] ?? 'Activo'));
            $codigo    = trim(self::clean_string($_POST['codigo_municipio'] ?? ''));

            if ($nombre === "" || $id_estado === "") {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Campos vacíos",
                    "Texto"  => "Por favor, seleccione el Estado y escriba el nombre del Municipio.",
                    "Tipo"   => "warning"
                ]);
            }

            if (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u', $nombre)) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Formato inválido",
                    "Texto"  => "El nombre del municipio solo puede contener letras (no se permiten números).",
                    "Tipo"   => "error"
                ]);
            }

            $checkNom = self::conectar()->prepare("SELECT id_municipio FROM municipio WHERE nombre_municipio = :Nombre AND id_estado = :IdEstado LIMIT 1");
            $checkNom->execute([":Nombre" => $nombre, ":IdEstado" => (int)$id_estado]);
            if ($checkNom->rowCount() > 0) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Municipio duplicado",
                    "Texto"  => "Este municipio ya se encuentra registrado en el Estado seleccionado.",
                    "Tipo"   => "warning"
                ]);
            }

            $guardar = self::add_municipio_model([
                "Codigo"   => $codigo,
                "Nombre"   => $nombre,
                "IdEstado" => (int)$id_estado,
                "Estado"   => $estado ?: 'Activo'
            ]);

            if ($guardar->rowCount() == 1) {
                return json_encode([
                    "Alerta" => "recargar",
                    "Titulo" => "Municipio registrado",
                    "Texto"  => "El Municipio se registró exitosamente.",
                    "Tipo"   => "success"
                ]);
            }

            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error",
                "Texto"  => "No se pudo registrar el Municipio.",
                "Tipo"   => "error"
            ]);
        } catch (Throwable $e) {
            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error de servidor",
                "Texto"  => "Detalle: " . $e->getMessage(),
                "Tipo"   => "error"
            ]);
        }
    }

    public function update_municipio_controller() {
        try {
            $id        = trim(self::clean_string($_POST['id_municipio_up'] ?? ''));
            $codigo    = '';
            $nombre    = trim(self::clean_string($_POST['nombre_municipio_up'] ?? ''));
            $id_estado = trim(self::clean_string($_POST['id_estado_up'] ?? ''));
            $estado    = trim(self::clean_string($_POST['estado_up'] ?? 'Activo'));

            if ($id === "" || $nombre === "" || $id_estado === "") {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Campos vacíos",
                    "Texto"  => "Complete todos los campos obligatorios para actualizar.",
                    "Tipo"   => "warning"
                ]);
            }

            if (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u', $nombre)) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Formato inválido",
                    "Texto"  => "El nombre del municipio solo puede contener letras.",
                    "Tipo"   => "error"
                ]);
            }

            $chkDupMun = self::conectar()->prepare("SELECT id_municipio FROM municipio WHERE LOWER(TRIM(nombre_municipio)) = LOWER(TRIM(:Nombre)) AND id_estado = :IdEstado AND id_municipio <> :ID LIMIT 1");
            $chkDupMun->execute([":Nombre" => $nombre, ":IdEstado" => (int)$id_estado, ":ID" => (int)$id]);
            if ($chkDupMun->fetchColumn()) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Municipio duplicado",
                    "Texto"  => "Ya existe otro municipio con ese nombre en el Estado seleccionado.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }

            self::update_municipio_model([
                "ID"       => (int)$id,
                "Codigo"   => $codigo,
                "Nombre"   => $nombre,
                "IdEstado" => (int)$id_estado,
                "Estado"   => $estado
            ]);

            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "Actualizado",
                "Texto"  => "Datos del Municipio actualizados correctamente.",
                "Tipo"   => "success"
            ]);
        } catch (Throwable $e) {
            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error",
                "Texto"  => "No se pudo actualizar: " . $e->getMessage(),
                "Tipo"   => "error"
            ]);
        }
    }

    public function change_status_municipio_controller() {
        try {
            $id     = trim(self::clean_string($_POST['id_municipio_status'] ?? ''));
            $actual = trim(self::clean_string($_POST['estado_actual'] ?? 'Activo'));
            $nuevo  = ($actual === 'Activo') ? 'Inactivo' : 'Activo';

            self::change_status_municipio_model((int)$id, $nuevo);
            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "Estado actualizado",
                "Texto"  => "El municipio ahora está " . $nuevo . ".",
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