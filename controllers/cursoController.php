<?php
if (isset($peticionAjax) && $peticionAjax) {
    require_once "../models/cursoModel.php";
    require_once "../models/programaModel.php";
    require_once "../models/motorModel.php";
} else {
    require_once "./models/cursoModel.php";
    require_once "./models/programaModel.php";
    require_once "./models/motorModel.php";
}

class cursoController extends cursoModel {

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
                "Texto"  => "La contraseña de usuario ingresada no es válida. No se realizaron cambios en Cursos.",
                "Tipo"   => "error"
            ]);
        }
    }

    /*== Controlador para agregar curso ==*/
    public function add_curso_controller() {
        try {
            $this->validar_password_operacion();

            $codigo          = "";
            $nombre_curso    = isset($_POST['nombre_curso']) ? trim(mainModel::clean_string($_POST['nombre_curso'])) : "";
            $seccion         = isset($_POST['seccion']) ? trim(mainModel::clean_string($_POST['seccion'])) : "";
            $codigo_programa = isset($_POST['codigo_programa_asociado']) ? (int)mainModel::clean_string($_POST['codigo_programa_asociado']) : 0;
            $duracion        = "Anual";
            $modalidad       = isset($_POST['modalidad']) ? mainModel::clean_string($_POST['modalidad']) : "Presencial";
            $turno           = isset($_POST['turno']) ? mainModel::clean_string($_POST['turno']) : "";
            $cupo_maximo     = (isset($_POST['cupo_maximo']) && $_POST['cupo_maximo'] !== "") ? (int)mainModel::clean_string($_POST['cupo_maximo']) : 25;
            $estado          = isset($_POST['estado']) ? mainModel::clean_string($_POST['estado']) : "Activo";

            if ($nombre_curso === "" || $seccion === "" || $codigo_programa <= 0) {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Campos obligatorios",
                    "Texto"  => "No has llenado todos los campos obligatorios (Motor, Programa, Nombre y Sección).",
                    "Tipo"   => "warning"
                ]);
            }
            if (!in_array($turno, ["Mañana", "Tarde"], true)) {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Turno inválido",
                    "Texto"  => "Seleccione Mañana o Tarde para el curso.",
                    "Tipo"   => "warning"
                ]);
            }
            if (mb_strlen($seccion, 'UTF-8') > 50) {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Sección demasiado larga",
                    "Texto"  => "La sección no puede superar los 50 caracteres.",
                    "Tipo"   => "warning"
                ]);
            }
            if (!in_array($estado, ['Activo', 'Inactivo'], true)) {
                $estado = 'Activo';
            }

            $pdo = mainModel::conectar();
            $check_programa = $pdo->prepare("
                SELECT p.codigo_programa, p.nombre_programa, p.estado AS estado_prog, m.estado AS estado_motor
                FROM programa p
                INNER JOIN motor_asociado m ON p.codigo_motor_asociado = m.codigo_motor
                WHERE p.codigo_programa = :Programa
                LIMIT 1
            ");
            $check_programa->execute([":Programa" => $codigo_programa]);
            $datos_prog = $check_programa->fetch(PDO::FETCH_ASSOC);

            if (!$datos_prog) {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Programa no válido",
                    "Texto"  => "El programa seleccionado no existe o no tiene un motor válido enlazado.",
                    "Tipo"   => "error"
                ]);
            }
            if ($datos_prog['estado_prog'] != 'Activo') {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Programa Inactivo",
                    "Texto"  => "El programa seleccionado se encuentra inactivo. No puede seleccionarse para crear un curso.",
                    "Tipo"   => "error"
                ]);
            }
            if ($datos_prog['estado_motor'] != 'Activo') {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Motor Inactivo",
                    "Texto"  => "El motor asociado a este programa se encuentra inactivo. No se puede crear el curso.",
                    "Tipo"   => "error"
                ]);
            }

            $check_nombre = $pdo->prepare("
                SELECT codigo_curso
                FROM cursos
                WHERE codigo_programa = :Programa
                  AND TRIM(nombre_curso) = TRIM(:Nombre)
                  AND TRIM(seccion) = TRIM(:Seccion)
                LIMIT 1
            ");
            $check_nombre->execute([
                ":Programa" => $codigo_programa,
                ":Nombre"   => $nombre_curso,
                ":Seccion"  => $seccion
            ]);
            if ($check_nombre->fetchColumn()) {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Curso duplicado",
                    "Texto"  => "Ya existe un curso con ese nombre y sección dentro del programa seleccionado.",
                    "Tipo"   => "error"
                ]);
            }

            $data = [
                "Codigo"         => $codigo,
                "CodigoPrograma" => $codigo_programa,
                "NombreCurso"    => $nombre_curso,
                "Seccion"        => $seccion,
                "Duracion"       => $duracion,
                "Modalidad"      => $modalidad,
                "Turno"          => $turno,
                "CupoMaximo"     => $cupo_maximo > 0 ? $cupo_maximo : 25,
                "Estado"         => $estado
            ];

            $add_curso = $this->add_curso_model($data);

            if ($add_curso) {
                self::registrar_movimiento_model(
                    'Cursos',
                    'Registrar',
                    "Se registró el curso '$nombre_curso' (Sección $seccion, turno $turno, programa '" . $datos_prog['nombre_programa'] . "', estado: $estado).",
                    $nombre_curso
                );
                $this->responder_json([
                    "Alerta" => "recargar",
                    "Titulo" => "Curso registrado",
                    "Texto"  => "El curso / perfil de egreso se ha registrado con éxito.",
                    "Tipo"   => "success"
                ]);
            } else {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Ocurrió un error inesperado",
                    "Texto"  => "No se ha podido registrar el curso en la base de datos.",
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

    /*== Controlador para listar cursos en la tabla ==*/
    public function lista_curso_controller() {
        $tabla = "";
        try {
            mainModel::ejecutar_consulta_simple("UPDATE cursos SET estado='Inactivo' WHERE codigo_programa IN (SELECT codigo_programa FROM programa WHERE estado != 'Activo')");
            mainModel::ejecutar_consulta_simple("UPDATE cursos SET estado='Inactivo' WHERE codigo_programa IN (SELECT p.codigo_programa FROM programa p INNER JOIN motor_asociado m ON p.codigo_motor_asociado = m.codigo_motor WHERE m.estado != 'Activo')");

            $consulta = $this->data_curso_model("All", 0);
            $datos = $consulta->fetchAll();

            if ($consulta->rowCount() > 0) {
                foreach ($datos as $rows) {
                    $id_curso  = (int)$rows['codigo_curso'];
                    $duracion  = !empty($rows['duracion']) ? $rows['duracion'] : 'Anual';
                    $modalidad = !empty($rows['modalidad']) ? $rows['modalidad'] : 'Presencial';
                    $turno     = !empty($rows['turno']) ? $rows['turno'] : 'Mañana';
                    $cupo      = isset($rows['cupo_maximo']) ? $rows['cupo_maximo'] : '25';

                    $estado_actual    = isset($rows['estado']) ? $rows['estado'] : 'Activo';
                    $badge_class      = ($estado_actual == 'Activo') ? 'bg-success' : 'bg-secondary';
                    $nuevo_estado     = ($estado_actual == 'Activo') ? 'Inactivo' : 'Activo';
                    $btn_estado_class = ($estado_actual == 'Activo') ? 'btn-accion-activo' : 'btn-accion-inactivo';
                    $btn_estado_icon  = ($estado_actual == 'Activo') ? 'mdi-eye-off' : 'mdi-check';
                    $btn_estado_title = ($estado_actual == 'Activo') ? 'Deshabilitar' : 'Activar';

                    $nombre_programa = $rows['nombre_programa'] ? $rows['nombre_programa'] : 'Sin programa enlazado';
                    $nombre_motor    = $rows['nombre_motor'] ? $rows['nombre_motor'] : 'Sin motor enlazado';
                    $codigo_programa = $rows['codigo_programa'] ? $rows['codigo_programa'] : '';
                    $codigo_motor    = isset($rows['codigo_motor']) ? $rows['codigo_motor'] : '';

                    $safe_nombre    = htmlspecialchars($rows['nombre_curso'], ENT_QUOTES, 'UTF-8');
                    $safe_seccion   = htmlspecialchars($rows['seccion'] ?? 'Única', ENT_QUOTES, 'UTF-8');
                    $safe_programa  = htmlspecialchars($nombre_programa, ENT_QUOTES, 'UTF-8');
                    $safe_motor     = htmlspecialchars($nombre_motor, ENT_QUOTES, 'UTF-8');
                    $safe_duracion  = htmlspecialchars($duracion, ENT_QUOTES, 'UTF-8');
                    $safe_modalidad = htmlspecialchars($modalidad, ENT_QUOTES, 'UTF-8');
                    $safe_turno     = htmlspecialchars($turno, ENT_QUOTES, 'UTF-8');
                    $safe_cupo      = htmlspecialchars((string)$cupo, ENT_QUOTES, 'UTF-8');

                    $tabla .= '
                    <tr>
                        <td class="font-weight-bold text-dark align-middle">' . $safe_nombre . '</td>
                        <td class="align-middle text-center">' . $safe_seccion . '</td>
                        <td class="align-middle text-muted">' . $safe_programa . '<br><small class="text-secondary">Motor: ' . $safe_motor . '</small></td>
                        <td class="align-middle text-center"><span class="badge bg-light text-dark border">' . $safe_duracion . '</span></td>
                        <td class="align-middle">
                            <span class="d-block text-dark font-weight-medium">' . $safe_modalidad . '</span>
                            <small class="text-muted">' . $safe_turno . '</small>
                        </td>
                        <td class="text-center font-weight-bold text-dark align-middle">' . $safe_cupo . '</td>
                        <td class="align-middle text-center">
                            <span class="badge ' . $badge_class . ' text-white px-2 py-1">' . $estado_actual . '</span>
                        </td>
                        <td class="text-center align-middle">
                            <div class="acciones-grupo">
                            <button type="button" class="btn btn-accion-ver" data-toggle="modal" data-target="#ModalConsultaCurso"
                                data-id="' . $id_curso . '"
                                data-nombre="' . $safe_nombre . '"
                                data-seccion="' . $safe_seccion . '"
                                data-programa="' . $safe_programa . '"
                                data-motor="' . $safe_motor . '"
                                data-duracion="' . $safe_duracion . '"
                                data-modalidad="' . $safe_modalidad . '"
                                data-turno="' . $safe_turno . '"
                                data-cupo="' . $safe_cupo . '"
                                data-estado="' . $estado_actual . '"
                                onclick="cargarDatosConsultaCurso(this)" title="Visualizar">
                                <i class="mdi mdi-eye"></i>
                            </button>
                            <button type="button" class="btn btn-accion-editar" data-toggle="modal" data-target="#ModalModificarCurso"
                                data-id="' . $id_curso . '"
                                data-nombre="' . $safe_nombre . '"
                                data-seccion="' . $safe_seccion . '"
                                data-motorid="' . $codigo_motor . '"
                                data-programaid="' . $codigo_programa . '"
                                data-duracion="' . $safe_duracion . '"
                                data-modalidad="' . $safe_modalidad . '"
                                data-turno="' . $safe_turno . '"
                                data-cupo="' . $safe_cupo . '"
                                data-estado="' . $estado_actual . '"
                                onclick="cargarDatosUpdateCurso(this)" title="Modificar">
                                <i class="mdi mdi-pencil"></i>
                            </button>
                            <form class="FormularioAjax d-inline" action="' . APP_URL . 'router/requestCurso.php" method="POST" data-form="update" autocomplete="off">
                                <input type="hidden" name="deshabilitarCurso" value="1">
                                <input type="hidden" name="id_curso_desh" value="' . $id_curso . '">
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
                $tabla .= '<tr><td colspan="8" class="text-center">No hay cursos registrados en el sistema</td></tr>';
            }
        } catch (Throwable $e) {
            $tabla .= '<tr><td colspan="8" class="text-center text-danger">Error al cargar los cursos. Verifique la conexión y la estructura de la base de datos.</td></tr>';
        }
        return $tabla;
    }

    /*== Controlador para deshabilitar / cambiar estado del curso ==*/
    public function deshabilitar_curso_controller() {
        try {
            $this->validar_password_operacion();

            $id_curso     = (int)mainModel::clean_string($_POST['id_curso_desh'] ?? '0');
            $estado_nuevo = mainModel::clean_string($_POST['estado_nuevo'] ?? '');

            if ($id_curso <= 0 || !in_array($estado_nuevo, ['Activo', 'Inactivo'], true)) {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Datos inválidos",
                    "Texto"  => "No se pudo identificar el curso o el nuevo estado.",
                    "Tipo"   => "error"
                ]);
            }

            $check_curso = $this->data_curso_model("Only", $id_curso);
            if ($check_curso->rowCount() <= 0) {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Ocurrió un error inesperado",
                    "Texto"  => "El curso que intenta modificar no existe en el sistema.",
                    "Tipo"   => "error"
                ]);
            }

            $datos = $check_curso->fetch(PDO::FETCH_ASSOC);

            if ($estado_nuevo == 'Activo') {
                $pdo = mainModel::conectar();
                $check_padres = $pdo->prepare("
                    SELECT p.estado AS estado_prog, m.estado AS estado_motor
                    FROM programa p
                    LEFT JOIN motor_asociado m ON p.codigo_motor_asociado = m.codigo_motor
                    WHERE p.codigo_programa = :Programa
                    LIMIT 1
                ");
                $check_padres->execute([":Programa" => (int)$datos['codigo_programa']]);
                $p_info = $check_padres->fetch(PDO::FETCH_ASSOC);

                if (!$p_info) {
                    $this->responder_json([
                        "Alerta" => "simple",
                        "Titulo" => "Acción no permitida",
                        "Texto"  => "No se puede activar el curso porque no tiene un Programa de Formación válido asociado.",
                        "Tipo"   => "error"
                    ]);
                }
                if ($p_info['estado_prog'] != 'Activo') {
                    $this->responder_json([
                        "Alerta" => "simple",
                        "Titulo" => "Programa Inactivo",
                        "Texto"  => "No se puede activar el curso porque su Programa de Formación asociado se encuentra Inactivo.",
                        "Tipo"   => "error"
                    ]);
                }
                if ($p_info['estado_motor'] != 'Activo') {
                    $this->responder_json([
                        "Alerta" => "simple",
                        "Titulo" => "Motor Inactivo",
                        "Texto"  => "No se puede activar el curso porque el Motor Productivo asociado se encuentra Inactivo.",
                        "Tipo"   => "error"
                    ]);
                }
            }

            $data = [
                "IdCurso" => $id_curso,
                "Estado"  => $estado_nuevo
            ];

            $deshabilitar = $this->deshabilitar_curso_model($data);

            if ($deshabilitar) {
                self::registrar_movimiento_model(
                    'Cursos',
                    $estado_nuevo === 'Activo' ? 'Habilitar' : 'Deshabilitar',
                    "Se cambió el estado del curso '" . $datos['nombre_curso'] . "' (Sección " . ($datos['seccion'] ?? 'Única') . ", #$id_curso) de " . $datos['estado'] . " a $estado_nuevo.",
                    (string)$id_curso
                );
                $this->responder_json([
                    "Alerta" => "recargar",
                    "Titulo" => "Estado actualizado",
                    "Texto"  => "El estado del curso ha sido actualizado exitosamente.",
                    "Tipo"   => "success"
                ]);
            } else {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Ocurrió un error inesperado",
                    "Texto"  => "No se pudo actualizar el estado del curso, intente nuevamente.",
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

    /*== Controlador para modificar curso ==*/
    public function update_curso_controller() {
        try {
            $this->validar_password_operacion();

            $id_curso        = (int)mainModel::clean_string($_POST['id_curso_up'] ?? '0');
            $codigo          = "";
            $nombre_curso    = isset($_POST['nombre_curso_up']) ? trim(mainModel::clean_string($_POST['nombre_curso_up'])) : "";
            $seccion         = isset($_POST['seccion_up']) ? trim(mainModel::clean_string($_POST['seccion_up'])) : "";
            $codigo_programa = isset($_POST['codigo_programa_asociado_up']) ? (int)mainModel::clean_string($_POST['codigo_programa_asociado_up']) : 0;
            $duracion        = "Anual";
            $modalidad       = isset($_POST['modalidad_up']) ? mainModel::clean_string($_POST['modalidad_up']) : "Presencial";
            $turno           = isset($_POST['turno_up']) ? mainModel::clean_string($_POST['turno_up']) : "Mañana";
            $cupo_maximo     = (isset($_POST['cupo_maximo_up']) && $_POST['cupo_maximo_up'] !== "") ? (int)mainModel::clean_string($_POST['cupo_maximo_up']) : 25;
            $estado          = isset($_POST['estado_up']) ? mainModel::clean_string($_POST['estado_up']) : "Activo";

            $check_curso = $this->data_curso_model("Only", $id_curso);
            if ($check_curso->rowCount() <= 0) {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Error",
                    "Texto"  => "No hemos encontrado el curso en el sistema.",
                    "Tipo"   => "error"
                ]);
            }
            $cursoAnterior = $check_curso->fetch(PDO::FETCH_ASSOC);

            if ($nombre_curso === "" || $seccion === "" || $codigo_programa <= 0) {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Campos vacíos",
                    "Texto"  => "Hay campos obligatorios vacíos (Motor, Programa, Nombre y Sección).",
                    "Tipo"   => "warning"
                ]);
            }
            if (!in_array($turno, ["Mañana", "Tarde"], true)) {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Turno inválido",
                    "Texto"  => "Solo se permite el turno Mañana o Tarde.",
                    "Tipo"   => "warning"
                ]);
            }
            if (mb_strlen($seccion, 'UTF-8') > 50) {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Sección demasiado larga",
                    "Texto"  => "La sección no puede superar los 50 caracteres.",
                    "Tipo"   => "warning"
                ]);
            }
            if (!in_array($estado, ['Activo', 'Inactivo'], true)) {
                $estado = 'Activo';
            }

            $pdo = mainModel::conectar();
            $check_programa = $pdo->prepare("
                SELECT p.codigo_programa, p.nombre_programa, p.estado AS estado_prog, m.estado AS estado_motor
                FROM programa p
                LEFT JOIN motor_asociado m ON p.codigo_motor_asociado = m.codigo_motor
                WHERE p.codigo_programa = :Programa
                LIMIT 1
            ");
            $check_programa->execute([":Programa" => $codigo_programa]);
            $datos_prog = $check_programa->fetch(PDO::FETCH_ASSOC);

            if (!$datos_prog) {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Programa no válido",
                    "Texto"  => "El programa seleccionado no existe en el sistema.",
                    "Tipo"   => "error"
                ]);
            }
            if ($datos_prog['estado_prog'] != 'Activo') {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Programa Inactivo",
                    "Texto"  => "El programa seleccionado está inactivo. No puede vincular ni activar un curso en un programa inactivo.",
                    "Tipo"   => "error"
                ]);
            }
            if ($datos_prog['estado_motor'] != 'Activo') {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Motor Inactivo",
                    "Texto"  => "El motor asociado a este programa se encuentra inactivo. No se puede actualizar el curso con este programa.",
                    "Tipo"   => "error"
                ]);
            }

            $check_nombre = $pdo->prepare("
                SELECT codigo_curso
                FROM cursos
                WHERE codigo_programa = :Programa
                  AND TRIM(nombre_curso) = TRIM(:Nombre)
                  AND TRIM(seccion) = TRIM(:Seccion)
                  AND codigo_curso <> :Curso
                LIMIT 1
            ");
            $check_nombre->execute([
                ":Programa" => $codigo_programa,
                ":Nombre"   => $nombre_curso,
                ":Seccion"  => $seccion,
                ":Curso"    => $id_curso
            ]);
            if ($check_nombre->fetchColumn()) {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Curso duplicado",
                    "Texto"  => "Ya existe otro curso con ese nombre y sección dentro del programa seleccionado.",
                    "Tipo"   => "error"
                ]);
            }

            $data = [
                "IdCurso"        => $id_curso,
                "Codigo"         => $codigo,
                "CodigoPrograma" => $codigo_programa,
                "NombreCurso"    => $nombre_curso,
                "Seccion"        => $seccion,
                "Duracion"       => $duracion,
                "Modalidad"      => $modalidad,
                "Turno"          => $turno,
                "CupoMaximo"     => $cupo_maximo > 0 ? $cupo_maximo : 25,
                "Estado"         => $estado
            ];

            $update_curso = $this->update_curso_model($data);

            if ($update_curso) {
                self::registrar_movimiento_model(
                    'Cursos',
                    'Modificar',
                    "Se actualizó el curso #$id_curso (antes: '" . $cursoAnterior['nombre_curso'] . "' Sec. " . ($cursoAnterior['seccion'] ?? 'Única') . "; ahora: '$nombre_curso' Sec. $seccion, turno $turno, estado: $estado).",
                    (string)$id_curso
                );
                $this->responder_json([
                    "Alerta" => "recargar",
                    "Titulo" => "Curso actualizado",
                    "Texto"  => "Los datos del curso se actualizaron con éxito.",
                    "Tipo"   => "success"
                ]);
            } else {
                $this->responder_json([
                    "Alerta" => "simple",
                    "Titulo" => "Ocurrió un error inesperado",
                    "Texto"  => "No se ha podido actualizar el curso en la base de datos.",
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