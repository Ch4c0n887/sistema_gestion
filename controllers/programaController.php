<?php
if (isset($peticionAjax) && $peticionAjax) {
    require_once "../models/programaModel.php";
    require_once "../models/motorModel.php";
} else {
    require_once "./models/programaModel.php";
    require_once "./models/motorModel.php";
}

class programaController extends programaModel {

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
                "Texto"  => "La contraseña de usuario ingresada no es válida. No se realizaron cambios en Programas.",
                "Tipo"   => "error"
            ]);
        }
    }

    /*== Controlador para agregar programa ==*/
    public function add_programa_controller() {
        try {
            $this->validar_password_operacion();

            $nombre_programa       = trim(mainModel::clean_string($_POST['nombre_programa'] ?? ''));
            $codigo_motor_asociado = (int)mainModel::clean_string($_POST['codigo_motor_asociado'] ?? '0');
            $estado                = trim(mainModel::clean_string($_POST['estado'] ?? 'Activo'));

            if ($nombre_programa === "" || $codigo_motor_asociado <= 0) {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Ocurrió un error inesperado",
                    "Texto"  => "No has llenado todos los campos obligatorios (Nombre del Programa y Motor Asociado).",
                    "Tipo"   => "error"
                ]);
            }

            if (!in_array($estado, ['Activo', 'Inactivo'], true)) {
                $estado = 'Activo';
            }

            $pdo = mainModel::conectar();

            // Verificar que el motor seleccionado exista y esté Activo
            $check_motor = $pdo->prepare("
                SELECT codigo_motor, nombre
                FROM motor_asociado
                WHERE codigo_motor = :Motor AND estado = 'Activo'
                LIMIT 1
            ");
            $check_motor->execute([":Motor" => $codigo_motor_asociado]);
            $motor_info = $check_motor->fetch(PDO::FETCH_ASSOC);

            if (!$motor_info) {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Ocurrió un error inesperado",
                    "Texto"  => "El motor seleccionado no es válido o se encuentra inactivo.",
                    "Tipo"   => "error"
                ]);
            }

            $check_programa = $pdo->prepare("
                SELECT codigo_programa
                FROM programa
                WHERE codigo_motor_asociado = :Motor
                  AND TRIM(nombre_programa) = TRIM(:Nombre)
                LIMIT 1
            ");
            $check_programa->execute([
                ":Motor"  => $codigo_motor_asociado,
                ":Nombre" => $nombre_programa
            ]);
            if ($check_programa->fetchColumn()) {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Programa duplicado",
                    "Texto"  => "Ya existe un programa con ese nombre dentro del motor seleccionado.",
                    "Tipo"   => "error"
                ]);
            }

            $data = [
                "NombrePrograma"      => $nombre_programa,
                "CodigoMotorAsociado" => $codigo_motor_asociado,
                "Estado"              => $estado
            ];

            $add_programa = $this->add_programa_model($data);

            if ($add_programa) {
                self::registrar_movimiento_model(
                    'Programas',
                    'Registrar',
                    "Se registró el programa '$nombre_programa' (motor '" . $motor_info['nombre'] . "', estado: $estado).",
                    $nombre_programa
                );
                $this->responder_json([
                    "Alerta" => "recargar",
                    "Titulo" => "Programa registrado",
                    "Texto"  => "El programa de formación se ha registrado y enlazado con éxito.",
                    "Tipo"   => "success"
                ]);
            } else {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Ocurrió un error inesperado",
                    "Texto"  => "No se ha podido registrar el programa en la base de datos.",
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

    /*== Controlador para listar programas en la tabla ==*/
    public function lista_programa_controller() {

        $consulta = $this->data_programa_model("All", 0);
        $datos = $consulta->fetchAll();
        $tabla = "";

        if ($consulta->rowCount() > 0) {
            foreach ($datos as $rows) {
                $badge_class = (isset($rows['estado']) && $rows['estado'] == 'Activo') ? 'bg-success' : 'bg-secondary';
                $estado_actual = isset($rows['estado']) ? $rows['estado'] : 'Activo';
                $nuevo_estado = ($estado_actual == 'Activo') ? 'Inactivo' : 'Activo';
                $btn_estado_class = ($estado_actual == 'Activo') ? 'btn-accion-activo' : 'btn-accion-inactivo';
                $btn_estado_icon = ($estado_actual == 'Activo') ? 'mdi-eye-off' : 'mdi-check';
                $btn_estado_title = ($estado_actual == 'Activo') ? 'Deshabilitar' : 'Activar';

                $nombre_motor = $rows['nombre_motor'] ? $rows['nombre_motor'] : 'Sin motor enlazado';
                $codigo_motor = $rows['codigo_motor_asociado'] ? $rows['codigo_motor_asociado'] : '';

                // Limpieza segura para atributos HTML
                $safe_nombre = htmlspecialchars($rows['nombre_programa'], ENT_QUOTES, 'UTF-8');
                $safe_motor_nombre = htmlspecialchars($nombre_motor, ENT_QUOTES, 'UTF-8');

                $tabla .= '
                <tr>
                    <td class="font-weight-bold text-dark align-middle">' . $safe_nombre . '</td>
                    <td class="align-middle text-muted">' . $safe_motor_nombre . '</td>
                    <td class="align-middle text-center">
                        <span class="badge ' . $badge_class . ' text-white px-2 py-1">' . $estado_actual . '</span>
                    </td>
                    <td class="text-center align-middle">
                        <div class="acciones-grupo">
                        <!-- Botón Consulta -->
                        <button type="button" class="btn btn-accion-ver" data-toggle="modal" data-target="#ModalConsultaPrograma"
                            data-codigo="' . $rows['codigo_programa'] . '"
                            data-nombre="' . $safe_nombre . '"
                            data-motornombre="' . $safe_motor_nombre . '"
                            data-estado="' . $estado_actual . '"
                            onclick="cargarDatosConsultaPrograma(this)" title="Consultar">
                            <i class="mdi mdi-eye"></i>
                        </button>
                        <!-- Botón Modificar -->
                        <button type="button" class="btn btn-accion-editar" data-toggle="modal" data-target="#ModalModificarPrograma"
                            data-codigo="' . $rows['codigo_programa'] . '"
                            data-nombre="' . $safe_nombre . '"
                            data-motorid="' . $codigo_motor . '"
                            data-estado="' . $estado_actual . '"
                            onclick="cargarDatosUpdatePrograma(this)" title="Modificar">
                            <i class="mdi mdi-pencil"></i>
                        </button>
                        <!-- Botón Deshabilitar / Cambiar Estado (Sin eliminar) -->
                        <form class="FormularioAjax d-inline" action="' . APP_URL . 'router/requestPrograma.php" method="POST" data-form="update" autocomplete="off">
                            <input type="hidden" name="deshabilitarPrograma" value="1">
                            <input type="hidden" name="codigo_programa_desh" value="' . $rows['codigo_programa'] . '">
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
            $tabla .= '<tr><td colspan="4" class="text-center">No hay programas de formación registrados en el sistema</td></tr>';
        }
        return $tabla;
    }

    /*== Controlador para deshabilitar / cambiar estado del programa ==*/
    public function deshabilitar_programa_controller() {
        try {
            $this->validar_password_operacion();

            $codigo_programa = (int)mainModel::clean_string($_POST['codigo_programa_desh'] ?? '0');
            $estado_nuevo    = trim(mainModel::clean_string($_POST['estado_nuevo'] ?? ''));

            if ($codigo_programa <= 0 || !in_array($estado_nuevo, ['Activo', 'Inactivo'], true)) {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Datos inválidos",
                    "Texto"  => "No se pudo identificar el programa o el nuevo estado.",
                    "Tipo"   => "error"
                ]);
            }

            $check_programa = $this->data_programa_model("Only", $codigo_programa);
            if ($check_programa->rowCount() <= 0) {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Ocurrió un error inesperado",
                    "Texto"  => "El programa que intenta modificar no existe en el sistema.",
                    "Tipo"   => "error"
                ]);
            }

            $datos = $check_programa->fetch(PDO::FETCH_ASSOC);
            $pdo = mainModel::conectar();

            // Si se intenta activar el programa, verificar que su motor esté Activo
            if ($estado_nuevo === 'Activo') {
                $check_motor = $pdo->prepare("SELECT estado FROM motor_asociado WHERE codigo_motor = :Motor LIMIT 1");
                $check_motor->execute([":Motor" => (int)$datos['codigo_motor_asociado']]);
                $m_info = $check_motor->fetch(PDO::FETCH_ASSOC);

                if (!$m_info || ($m_info['estado'] ?? '') !== 'Activo') {
                    $this->responder_json([
                        "Alerta" => "simple",
                        "Titulo" => "Motor Inactivo",
                        "Texto"  => "No se puede activar el programa porque el Motor Productivo asociado se encuentra Inactivo.",
                        "Tipo"   => "error"
                    ]);
                }
            }

            $data = [
                "CodigoPrograma"      => $codigo_programa,
                "NombrePrograma"      => $datos['nombre_programa'],
                "CodigoMotorAsociado" => (int)$datos['codigo_motor_asociado'],
                "Estado"              => $estado_nuevo
            ];

            $deshabilitar = $this->deshabilitar_programa_model($data);

            if ($deshabilitar) {
                // Si el programa pasa a Inactivo, todos sus cursos en la tabla 'cursos' quedan Inactivos automáticamente
                if ($estado_nuevo !== 'Activo') {
                    $stmtCur = $pdo->prepare("UPDATE cursos SET estado = 'Inactivo' WHERE codigo_programa = :Programa");
                    $stmtCur->execute([":Programa" => $codigo_programa]);
                }

                self::registrar_movimiento_model(
                    'Programas',
                    $estado_nuevo === 'Activo' ? 'Habilitar' : 'Deshabilitar',
                    "Se cambió el estado del programa '" . $datos['nombre_programa'] . "' (#$codigo_programa) de " . $datos['estado'] . " a $estado_nuevo.",
                    (string)$codigo_programa
                );

                $this->responder_json([
                    "Alerta" => "recargar",
                    "Titulo" => "Estado actualizado",
                    "Texto"  => ($estado_nuevo !== 'Activo')
                        ? "El programa y todos sus cursos asociados han pasado a estado Inactivo."
                        : "El estado del programa ha sido actualizado exitosamente.",
                    "Tipo"   => "success"
                ]);
            } else {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Ocurrió un error inesperado",
                    "Texto"  => "No se pudo actualizar el estado del programa, intente nuevamente.",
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

    /*== Controlador para modificar programa ==*/
    public function update_programa_controller() {
        try {
            $this->validar_password_operacion();

            $codigo_programa = (int)mainModel::clean_string($_POST['codigo_programa_up'] ?? '0');

            $check_programa = $this->data_programa_model("Only", $codigo_programa);
            if ($check_programa->rowCount() <= 0) {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Error",
                    "Texto"  => "No hemos encontrado el programa en el sistema.",
                    "Tipo"   => "error"
                ]);
            }
            $programaAnterior = $check_programa->fetch(PDO::FETCH_ASSOC);

            $nombre_programa       = trim(mainModel::clean_string($_POST['nombre_programa_up'] ?? ''));
            $codigo_motor_asociado = (int)mainModel::clean_string($_POST['codigo_motor_asociado_up'] ?? '0');
            $estado                = trim(mainModel::clean_string($_POST['estado_up'] ?? 'Activo'));

            if ($nombre_programa === "" || $codigo_motor_asociado <= 0) {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Ocurrió un error inesperado",
                    "Texto"  => "Hay campos obligatorios vacíos.",
                    "Tipo"   => "error"
                ]);
            }

            if (!in_array($estado, ['Activo', 'Inactivo'], true)) {
                $estado = 'Activo';
            }

            $pdo = mainModel::conectar();

            // Verificar que el motor seleccionado exista y esté Activo
            $check_motor = $pdo->prepare("
                SELECT codigo_motor, nombre
                FROM motor_asociado
                WHERE codigo_motor = :Motor AND estado = 'Activo'
                LIMIT 1
            ");
            $check_motor->execute([":Motor" => $codigo_motor_asociado]);
            $motor_info = $check_motor->fetch(PDO::FETCH_ASSOC);

            if (!$motor_info) {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Ocurrió un error inesperado",
                    "Texto"  => "El motor seleccionado no es válido o se encuentra inactivo.",
                    "Tipo"   => "error"
                ]);
            }

            $check_duplicate = $pdo->prepare("
                SELECT codigo_programa
                FROM programa
                WHERE codigo_motor_asociado = :Motor
                  AND TRIM(nombre_programa) = TRIM(:Nombre)
                  AND codigo_programa <> :Programa
                LIMIT 1
            ");
            $check_duplicate->execute([
                ":Motor"    => $codigo_motor_asociado,
                ":Nombre"   => $nombre_programa,
                ":Programa" => $codigo_programa
            ]);
            if ($check_duplicate->fetchColumn()) {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Programa duplicado",
                    "Texto"  => "Ya existe otro programa con ese nombre dentro del motor seleccionado.",
                    "Tipo"   => "error"
                ]);
            }

            $data = [
                "CodigoPrograma"      => $codigo_programa,
                "NombrePrograma"      => $nombre_programa,
                "CodigoMotorAsociado" => $codigo_motor_asociado,
                "Estado"              => $estado
            ];

            $update_programa = $this->update_programa_model($data);

            if ($update_programa) {
                // Si el programa fue actualizado a Inactivo, desactivar sus cursos asociados en 'cursos'
                if ($estado !== 'Activo') {
                    $stmtCur = $pdo->prepare("UPDATE cursos SET estado = 'Inactivo' WHERE codigo_programa = :Programa");
                    $stmtCur->execute([":Programa" => $codigo_programa]);
                }

                self::registrar_movimiento_model(
                    'Programas',
                    'Modificar',
                    "Se modificó el programa #$codigo_programa (antes: '" . $programaAnterior['nombre_programa'] . "' / " . $programaAnterior['estado'] . "; ahora: '$nombre_programa' / $estado).",
                    (string)$codigo_programa
                );

                $this->responder_json([
                    "Alerta" => "recargar",
                    "Titulo" => "Programa actualizado",
                    "Texto"  => "Los datos del programa se actualizaron con éxito.",
                    "Tipo"   => "success"
                ]);
            } else {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Ocurrió un error inesperado",
                    "Texto"  => "No se ha podido actualizar el programa en la base de datos.",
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