<?php
ob_start();
$peticionAjax = true;

if (file_exists("../config/APP.php")) {
    require_once "../config/APP.php";
} elseif (file_exists("../config/app.php")) {
    require_once "../config/app.php";
}
require_once "../config/session.php";
app_require_authenticated_session(true);

if (
    isset($_POST['guardarGrado']) ||
    isset($_POST['actualizarGrado']) ||
    isset($_POST['cambiarEstadoGrado'])
) {
    $respuesta = "";
    $ctrlPath = file_exists("../controllers/gradoInstruccionController.php")
        ? "../controllers/gradoInstruccionController.php"
        : (file_exists("../controllers/gradoIntruccionController.php") ? "../controllers/gradoIntruccionController.php" : "");

    if ($ctrlPath !== "" && file_exists("../models/gradoInstruccionModel.php")) {
        require_once $ctrlPath;
        $ins_grado = new gradoInstruccionController();

        if (isset($_POST['guardarGrado'])) {
            $respuesta = $ins_grado->add_grado_controller();
        } elseif (isset($_POST['actualizarGrado'])) {
            $respuesta = $ins_grado->update_grado_controller();
        } elseif (isset($_POST['cambiarEstadoGrado'])) {
            $respuesta = $ins_grado->change_status_grado_controller();
        }
    } else {
        require_once "../models/mainModel.php";
        class gradoDirectoHelper extends mainModel {
            public function procesar() {
                try {
                    $pdo = self::conectar();
                    if (isset($_POST['guardarGrado'])) {
                        $nombre = self::clean_string($_POST['nombre_grado'] ?? '');
                        $estado = self::clean_string($_POST['estado'] ?? 'Activo');

                        if ($nombre === "") {
                            return json_encode(["Alerta" => "simple", "Titulo" => "Campos vacíos", "Texto" => "Complete todos los campos obligatorios.", "Tipo" => "warning"]);
                        }
                        $codigo = 'TMP-' . bin2hex(random_bytes(8));
                        $stmt = $pdo->prepare("INSERT INTO grado_instruccion (codigo_grado, nombre_grado, estado) VALUES (?, ?, ?)");
                        $stmt->execute([$codigo, $nombre, $estado]);
                        self::guardar_codigo_autoincremental($pdo, "grado_instruccion", "codigo_grado", "id_grado", $pdo->lastInsertId());
                        return json_encode(["Alerta" => "recargar", "Titulo" => "Grado registrado", "Texto" => "El Grado de Instrucción se registró correctamente.", "Tipo" => "success"]);
                    } elseif (isset($_POST['actualizarGrado'])) {
                        $id     = (int)($_POST['id_grado_up'] ?? 0);
                        $nombre = self::clean_string($_POST['nombre_grado_up'] ?? '');
                        $estado = self::clean_string($_POST['estado_up'] ?? 'Activo');

                        $stmt = $pdo->prepare("UPDATE grado_instruccion SET nombre_grado = ?, estado = ? WHERE id_grado = ?");
                        $stmt->execute([$nombre, $estado, $id]);
                        return json_encode(["Alerta" => "recargar", "Titulo" => "Actualizado", "Texto" => "Grado de Instrucción actualizado exitosamente.", "Tipo" => "success"]);
                    } elseif (isset($_POST['cambiarEstadoGrado'])) {
                        $id     = (int)($_POST['id_grado_status'] ?? 0);
                        $actual = self::clean_string($_POST['estado_actual'] ?? 'Activo');
                        $nuevo  = ($actual === 'Activo') ? 'Inactivo' : 'Activo';

                        $stmt = $pdo->prepare("UPDATE grado_instruccion SET estado = ? WHERE id_grado = ?");
                        $stmt->execute([$nuevo, $id]);
                        return json_encode(["Alerta" => "recargar", "Titulo" => "Estado cambiado", "Texto" => "El grado ahora está " . $nuevo . ".", "Tipo" => "success"]);
                    }
                } catch (Throwable $e) {
                    return json_encode(["Alerta" => "simple", "Titulo" => "Error", "Texto" => $e->getMessage(), "Tipo" => "error"]);
                }
            }
        }
        $helper = new gradoDirectoHelper();
        $respuesta = $helper->procesar();
    }

    ob_clean();
    header('Content-Type: application/json; charset=utf-8');
    echo $respuesta;
    exit();
} else {
    ob_end_clean();
    $redirect = defined('APP_URL') ? APP_URL . "login/" : "../";
    header("Location: " . $redirect);
    exit();
}