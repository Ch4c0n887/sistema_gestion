<?php
if (isset($peticionAjax) && $peticionAjax) {
    require_once "../models/motorModel.php";
} else {
    require_once "./models/motorModel.php";
}

class motorController extends motorModel {

    private function responder_json($alert) {
        if (ob_get_length()) {
            ob_clean();
        }
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($alert, JSON_UNESCAPED_UNICODE);
        exit();
    }

    private function validar_password_operacion() {
        $password = $_POST['password_confirmacion'] ?? '';
        if (!self::verificar_password_usuario_sesion($password)) {
            $this->responder_json([
                "Alerta" => "simple",
                "Titulo" => "Contraseña incorrecta",
                "Texto"  => "La contraseña de usuario ingresada no es válida. No se realizaron cambios en Motores.",
                "Tipo"   => "error"
            ]);
        }
    }

    /*== Controlador para agregar motor ==*/
    public function add_motor_controller() {
        try {
            $this->validar_password_operacion();

            $codigo      = "";
            $nombre      = trim(mainModel::clean_string($_POST['nombre'] ?? ''));
            $descripcion = trim(mainModel::clean_string($_POST['descripcion'] ?? ''));
            $estado      = trim(mainModel::clean_string($_POST['estado'] ?? 'Activo'));

            if ($nombre === "") {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Campos vacíos",
                    "Texto"  => "Indique el nombre del motor.",
                    "Tipo"   => "warning"
                ]);
            }

            if (!in_array($estado, ['Activo', 'Inactivo'], true)) {
                $estado = 'Activo';
            }

            $check_motor = mainModel::conectar()->prepare("
                SELECT codigo_motor
                FROM motor_asociado
                WHERE TRIM(nombre) = TRIM(:Nombre)
                LIMIT 1
            ");
            $check_motor->execute([":Nombre" => $nombre]);
            if ($check_motor->fetchColumn()) {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Motor duplicado",
                    "Texto"  => "Ya existe un motor con ese nombre.",
                    "Tipo"   => "error"
                ]);
            }

            $data = [
                "Codigo"      => $codigo,
                "Nombre"      => $nombre,
                "Descripcion" => $descripcion,
                "Estado"      => $estado
            ];

            $add_motor = $this->add_motor_model($data);

            if ($add_motor) {
                self::registrar_movimiento_model(
                    'Motores',
                    'Registrar',
                    "Se registró el motor productivo '$nombre' (estado: $estado).",
                    $nombre
                );
                $this->responder_json([
                    "Alerta" => "recargar",
                    "Titulo" => "Motor registrado",
                    "Texto"  => "El motor productivo se ha registrado con éxito.",
                    "Tipo"   => "success"
                ]);
            } else {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Ocurrió un error inesperado",
                    "Texto"  => "No se ha podido registrar el motor en la base de datos.",
                    "Tipo"   => "error"
                ]);
            }
        } catch (Throwable $e) {
            $this->responder_json([
                "Alerta" => "simple",
                "Titulo" => "Error del sistema",
                "Texto"  => $e->getMessage(),
                "Tipo"   => "error"
            ]);
        }
    }

    /*== Controlador para listar motores en la tabla ==*/
    public function lista_motor_controller() {
        $consulta = $this->data_motor_model("All", 0);
        $datos = $consulta->fetchAll();
        $tabla = "";

        if ($consulta->rowCount() > 0) {
            foreach ($datos as $rows) {
                $estado_actual    = isset($rows['estado']) ? $rows['estado'] : 'Activo';
                $badge_class      = ($estado_actual == 'Activo') ? 'bg-success' : 'bg-secondary';
                $nuevo_estado     = ($estado_actual == 'Activo') ? 'Inactivo' : 'Activo';
                $btn_estado_class = ($estado_actual == 'Activo') ? 'btn-accion-activo' : 'btn-accion-inactivo';
                $btn_estado_icon  = ($estado_actual == 'Activo') ? 'mdi-eye-off' : 'mdi-check';
                $btn_estado_title = ($estado_actual == 'Activo') ? 'Deshabilitar' : 'Activar';

                $safe_nombre      = htmlspecialchars($rows['nombre'], ENT_QUOTES, 'UTF-8');
                $safe_descripcion = htmlspecialchars($rows['descripcion'], ENT_QUOTES, 'UTF-8');
                $motor_data       = htmlspecialchars(json_encode([
                    'codigo_motor' => $rows['codigo_motor'],
                    'nombre'       => $rows['nombre'],
                    'descripcion'  => $rows['descripcion'],
                    'estado'       => $estado_actual
                ], JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');

                $tabla .= '
                <tr>
                    <td class="font-weight-bold text-dark align-middle">' . $safe_nombre . '</td>
                    <td class="align-middle" style="max-width: 300px; white-space: normal;">' . $safe_descripcion . '</td>
                    <td class="align-middle text-center">
                        <span class="badge ' . $badge_class . ' text-white px-2 py-1">' . $estado_actual . '</span>
                    </td>
                    <td class="text-center align-middle">
                        <div class="acciones-grupo">
                        <button type="button" class="btn btn-accion-ver" data-toggle="modal" data-target="#ModalConsultaMotor"
                            data-motor="' . $motor_data . '"
                            onclick="cargarDatosConsultaMotor(this)" title="Visualizar">
                            <i class="mdi mdi-eye"></i>
                        </button>
                        <button type="button" class="btn btn-accion-editar" data-toggle="modal" data-target="#ModalModificarMotor"
                            data-motor="' . $motor_data . '"
                            onclick="cargarDatosUpdateMotor(this)" title="Modificar">
                            <i class="mdi mdi-pencil"></i>
                        </button>
                        <form class="FormularioAjax d-inline" action="' . APP_URL . 'router/requestMotor.php" method="POST" data-form="update" autocomplete="off">
                            <input type="hidden" name="deshabilitarMotor" value="1">
                            <input type="hidden" name="codigo_motor_desh" value="' . (int)$rows['codigo_motor'] . '">
                            <input type="hidden" name="estado_nuevo" value="' . $nuevo_estado . '">
                            <button type="submit" class="btn btn-accion-estado ' . $btn_estado_class . '" title="' . $btn_estado_title . '">
                                <i class="mdi ' . $btn_estado_icon . '"></i>
                            </button>
                        </form>
                        </div>
                    </td>
                </tr>';
            }
        } else {
            $tabla .= '<tr><td colspan="4" class="text-center">No hay motores productivos registrados en el sistema</td></tr>';
        }
        return $tabla;
    }

    /*== Controlador para deshabilitar / cambiar estado del motor ==*/
    public function deshabilitar_motor_controller() {
        try {
            $this->validar_password_operacion();

            $codigo_motor = (int)mainModel::clean_string($_POST['codigo_motor_desh'] ?? '0');
            $estado_nuevo = mainModel::clean_string($_POST['estado_nuevo'] ?? '');

            if ($codigo_motor <= 0 || !in_array($estado_nuevo, ['Activo', 'Inactivo'], true)) {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Datos inválidos",
                    "Texto"  => "No se pudo identificar el motor o el nuevo estado.",
                    "Tipo"   => "error"
                ]);
            }

            $check_motor = $this->data_motor_model("Only", $codigo_motor);
            if ($check_motor->rowCount() <= 0) {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Ocurrió un error inesperado",
                    "Texto"  => "El motor que intenta modificar no existe en el sistema.",
                    "Tipo"   => "error"
                ]);
            }

            $datos = $check_motor->fetch(PDO::FETCH_ASSOC);
            $data = [
                "CodigoMotor" => $codigo_motor,
                "Codigo"      => $datos['codigo'],
                "Nombre"      => $datos['nombre'],
                "Descripcion" => $datos['descripcion'],
                "Estado"      => $estado_nuevo
            ];

            $deshabilitar = $this->deshabilitar_motor_model($data);

            if ($deshabilitar) {
                $pdo = mainModel::conectar();
                $stmtProg = $pdo->prepare("UPDATE programa SET estado = :Estado WHERE codigo_motor_asociado = :Motor");
                $stmtProg->execute([":Estado" => $estado_nuevo, ":Motor" => $codigo_motor]);

                if ($estado_nuevo === 'Inactivo') {
                    $stmtCur = $pdo->prepare("
                        UPDATE cursos
                        SET estado = 'Inactivo'
                        WHERE codigo_programa IN (
                            SELECT codigo_programa FROM programa WHERE codigo_motor_asociado = :Motor
                        )
                    ");
                    $stmtCur->execute([":Motor" => $codigo_motor]);
                }

                self::registrar_movimiento_model(
                    'Motores',
                    $estado_nuevo === 'Activo' ? 'Habilitar' : 'Deshabilitar',
                    "Se cambió el estado del motor '" . $datos['nombre'] . "' (#$codigo_motor) de " . $datos['estado'] . " a $estado_nuevo.",
                    (string)$codigo_motor
                );

                $this->responder_json([
                    "Alerta" => "recargar",
                    "Titulo" => "Estado actualizado",
                    "Texto"  => "El estado del motor ha sido actualizado a $estado_nuevo exitosamente.",
                    "Tipo"   => "success"
                ]);
            } else {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Ocurrió un error inesperado",
                    "Texto"  => "No se pudo actualizar el estado del motor, intente nuevamente.",
                    "Tipo"   => "error"
                ]);
            }
        } catch (Throwable $e) {
            $this->responder_json([
                "Alerta" => "simple",
                "Titulo" => "Error del sistema",
                "Texto"  => $e->getMessage(),
                "Tipo"   => "error"
            ]);
        }
    }

    /*== Controlador para modificar motor ==*/
    public function update_motor_controller() {
        try {
            $this->validar_password_operacion();

            $codigo_motor = (int)mainModel::clean_string($_POST['codigo_motor_up'] ?? '0');

            $check_motor = $this->data_motor_model("Only", $codigo_motor);
            if ($check_motor->rowCount() <= 0) {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Error",
                    "Texto"  => "No hemos encontrado el motor en el sistema.",
                    "Tipo"   => "error"
                ]);
            }
            $motorAnterior = $check_motor->fetch(PDO::FETCH_ASSOC);

            $nombre      = trim(mainModel::clean_string($_POST['nombre_up'] ?? ''));
            $descripcion = trim(mainModel::clean_string($_POST['descripcion_up'] ?? ''));
            $estado      = trim(mainModel::clean_string($_POST['estado_up'] ?? 'Activo'));

            if ($nombre === "") {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Campos vacíos",
                    "Texto"  => "El nombre del motor es obligatorio.",
                    "Tipo"   => "warning"
                ]);
            }

            if (!in_array($estado, ['Activo', 'Inactivo'], true)) {
                $estado = 'Activo';
            }

            $check_dup = mainModel::conectar()->prepare("
                SELECT codigo_motor
                FROM motor_asociado
                WHERE TRIM(nombre) = TRIM(:Nombre)
                  AND codigo_motor <> :CodigoMotor
                LIMIT 1
            ");
            $check_dup->execute([
                ":Nombre"      => $nombre,
                ":CodigoMotor" => $codigo_motor
            ]);
            if ($check_dup->fetchColumn()) {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Motor duplicado",
                    "Texto"  => "Ya existe otro motor con ese nombre.",
                    "Tipo"   => "error"
                ]);
            }

            $data = [
                "CodigoMotor" => $codigo_motor,
                "Codigo"      => "",
                "Nombre"      => $nombre,
                "Descripcion" => $descripcion,
                "Estado"      => $estado
            ];

            $update_motor = $this->update_motor_model($data);

            if ($update_motor) {
                $pdo = mainModel::conectar();
                $stmtProg = $pdo->prepare("UPDATE programa SET estado = :Estado WHERE codigo_motor_asociado = :Motor");
                $stmtProg->execute([":Estado" => $estado, ":Motor" => $codigo_motor]);

                if ($estado === 'Inactivo') {
                    $stmtCur = $pdo->prepare("
                        UPDATE cursos
                        SET estado = 'Inactivo'
                        WHERE codigo_programa IN (
                            SELECT codigo_programa FROM programa WHERE codigo_motor_asociado = :Motor
                        )
                    ");
                    $stmtCur->execute([":Motor" => $codigo_motor]);
                }

                self::registrar_movimiento_model(
                    'Motores',
                    'Modificar',
                    "Se modificó el motor #$codigo_motor (antes: '" . $motorAnterior['nombre'] . "' / " . $motorAnterior['estado'] . "; ahora: '$nombre' / $estado).",
                    (string)$codigo_motor
                );

                $this->responder_json([
                    "Alerta" => "recargar",
                    "Titulo" => "Motor actualizado",
                    "Texto"  => "Los datos del motor se actualizaron con éxito.",
                    "Tipo"   => "success"
                ]);
            } else {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Ocurrió un error inesperado",
                    "Texto"  => "No se ha podido actualizar el motor en la base de datos.",
                    "Tipo"   => "error"
                ]);
            }
        } catch (Throwable $e) {
            $this->responder_json([
                "Alerta" => "simple",
                "Titulo" => "Error del sistema",
                "Texto"  => $e->getMessage(),
                "Tipo"   => "error"
            ]);
        }
    }
}