<?php
    if(isset($peticionAjax) && $peticionAjax){
        require_once "../models/motorModel.php";
    }else{
        require_once "./models/motorModel.php";
    }

    class motorController extends motorModel {
        
        /*== Controlador para agregar motor ==*/
        public function add_motor_controller(){
            try {
                $codigo = trim(mainModel::clean_string($_POST['codigo']));
                $nombre = trim(mainModel::clean_string($_POST['nombre']));
                $descripcion = mainModel::clean_string($_POST['descripcion']);
                $estado = mainModel::clean_string($_POST['estado']);

                if($codigo == "" || $nombre == ""){
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Ocurrió un error inesperado",
                        "Texto" => "No has llenado todos los campos obligatorios (Código y Nombre)",
                        "Tipo" => "error"
                    ];
                    echo json_encode($alert);
                    exit();
                }

                $check_motor = mainModel::conectar()->prepare("
                    SELECT codigo_motor
                    FROM motor_asociado
                    WHERE codigo = :Codigo OR TRIM(nombre) = TRIM(:Nombre)
                    LIMIT 1
                ");
                $check_motor->execute([":Codigo" => $codigo, ":Nombre" => $nombre]);
                if($check_motor->fetchColumn()){
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Ocurrió un error inesperado",
                        "Texto" => "Ya existe un motor con ese código o nombre.",
                        "Tipo" => "error"
                    ];
                    echo json_encode($alert);
                    exit();
                }

                $data = [
                    "Codigo" => $codigo,
                    "Nombre" => $nombre,
                    "Descripcion" => $descripcion,
                    "Estado" => $estado
                ];

                $add_motor = $this->add_motor_model($data);

                if($add_motor){
                    $alert = [
                        "Alerta" => "limpiar",
                        "Titulo" => "Motor registrado",
                        "Texto" => "El motor productivo se ha registrado con éxito",
                        "Tipo" => "success"
                    ];
                } else {
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Ocurrió un error inesperado",
                        "Texto" => "No se ha podido registrar el motor en la base de datos",
                        "Tipo" => "error"
                    ];
                }
            } catch (Exception $e) {
                $alert = [
                    "Alerta" => "simple",
                    "Titulo" => "Error del sistema",
                    "Texto" => $e->getMessage(),
                    "Tipo" => "error"
                ];
            }
            echo json_encode($alert);
            exit();
        }

        /*== Controlador para listar motores en la tabla ==*/
        public function lista_motor_controller(){
            $consulta = $this->data_motor_model("All", 0);
            $datos = $consulta->fetchAll();
            $tabla = "";

            if($consulta->rowCount() > 0){
                foreach($datos as $rows){
                    $badge_class = (isset($rows['estado']) && $rows['estado'] == 'Activo') ? 'bg-success' : 'bg-secondary';
                    $estado_actual = isset($rows['estado']) ? $rows['estado'] : 'Activo';
                    $nuevo_estado = ($estado_actual == 'Activo') ? 'Inactivo' : 'Activo';
                    $btn_estado_class = ($estado_actual == 'Activo') ? 'btn-accion-activo' : 'btn-accion-inactivo';
                    $btn_estado_icon = ($estado_actual == 'Activo') ? 'mdi-eye-off' : 'mdi-check';
                    $btn_estado_title = ($estado_actual == 'Activo') ? 'Deshabilitar' : 'Activar';

                    // Limpieza segura para atributos HTML
                    $safe_codigo = htmlspecialchars($rows['codigo'], ENT_QUOTES, 'UTF-8');
                    $safe_nombre = htmlspecialchars($rows['nombre'], ENT_QUOTES, 'UTF-8');
                    $safe_descripcion = htmlspecialchars($rows['descripcion'], ENT_QUOTES, 'UTF-8');
                    $motor_data = htmlspecialchars(json_encode([
                        'codigo_motor' => $rows['codigo_motor'],
                        'codigo' => $rows['codigo'],
                        'nombre' => $rows['nombre'],
                        'descripcion' => $rows['descripcion'],
                        'estado' => $estado_actual
                    ], JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
                    
                    $tabla .= '
                    <tr>
                        <td class="align-middle">'.$rows['codigo_motor'].'</td>
                        <td class="align-middle"><span class="badge badge-light border text-dark font-weight-bold">'.$safe_codigo.'</span></td>
                        <td class="font-weight-bold text-dark align-middle">'.$safe_nombre.'</td>
                        <td class="align-middle" style="max-width: 300px; white-space: normal;">'.$safe_descripcion.'</td>
                        <td class="align-middle text-center">
                            <span class="badge '.$badge_class.' text-white px-2 py-1">'.$estado_actual.'</span>
                        </td>
                        <td class="text-center align-middle">
                            <div class="acciones-grupo">
                            <!-- Botón Visualizar -->
                            <button type="button" class="btn btn-accion-ver" data-toggle="modal" data-target="#ModalConsultaMotor"
                                data-motor="'.$motor_data.'"
                                onclick="cargarDatosConsultaMotor(this)" title="Visualizar">
                                <i class="mdi mdi-eye"></i>
                            </button>
                            <!-- Botón Modificar -->
                            <button type="button" class="btn btn-accion-editar" data-toggle="modal" data-target="#ModalModificarMotor"
                                data-motor="'.$motor_data.'"
                                onclick="cargarDatosUpdateMotor(this)" title="Modificar">
                                <i class="mdi mdi-pencil"></i>
                            </button>
                            <!-- Botón Deshabilitar / Cambiar Estado (Sin eliminar) -->
                            <form class="FormularioAjax d-inline" action="'.APP_URL.'router/requestMotor.php" method="POST" data-form="update" autocomplete="off">
                                <input type="hidden" name="deshabilitarMotor" value="1">
                                <input type="hidden" name="codigo_motor_desh" value="'.$rows['codigo_motor'].'">
                                <input type="hidden" name="estado_nuevo" value="'.$nuevo_estado.'">
                                <button type="submit" class="btn btn-accion-estado '.$btn_estado_class.'" title="'.$btn_estado_title.'">
                                    <i class="mdi '.$btn_estado_icon.'"></i>
                                </button>
                            </form>
                            </div>
                        </td>
                    </tr>';
                }
            } else {
                $tabla .= '<tr><td colspan="6" class="text-center">No hay motores productivos registrados en el sistema</td></tr>';
            }
            return $tabla;
        }

        /*== Controlador para deshabilitar / cambiar estado del motor ==*/
        public function deshabilitar_motor_controller(){
            try {
                $codigo_motor = mainModel::clean_string($_POST['codigo_motor_desh']);
                $estado_nuevo = mainModel::clean_string($_POST['estado_nuevo']);

                $check_motor = $this->data_motor_model("Only", $codigo_motor);
                if($check_motor->rowCount() <= 0){
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Ocurrió un error inesperado",
                        "Texto" => "El motor que intenta modificar no existe en el sistema.",
                        "Tipo" => "error"
                    ];
                    echo json_encode($alert);
                    exit();
                }

                $datos = $check_motor->fetch();
                $data = [
                    "CodigoMotor" => $codigo_motor,
                    "Codigo" => $datos['codigo'],
                    "Nombre" => $datos['nombre'],
                    "Descripcion" => $datos['descripcion'],
                    "Estado" => $estado_nuevo
                ];

                $deshabilitar = $this->deshabilitar_motor_model($data);

                if($deshabilitar){
                    // Sincronizar estado de los programas asociados según el nuevo estado del motor
                    if($estado_nuevo == 'Inactivo'){
                        mainModel::ejecutar_consulta_simple("UPDATE programa SET estado='Inactivo' WHERE codigo_motor_asociado='$codigo_motor'");
                    } elseif($estado_nuevo == 'Activo'){
                        mainModel::ejecutar_consulta_simple("UPDATE programa SET estado='Activo' WHERE codigo_motor_asociado='$codigo_motor'");
                    }

                    $alert = [
                        "Alerta" => "recargar",
                        "Titulo" => "Estado actualizado",
                        "Texto" => "El estado del motor ha sido actualizado exitosamente.",
                        "Tipo" => "success"
                    ];
                } else {
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Ocurrió un error inesperado",
                        "Texto" => "No se pudo actualizar el estado del motor, intente nuevamente.",
                        "Tipo" => "error"
                    ];
                }
            } catch (Exception $e) {
                $alert = [
                    "Alerta" => "simple",
                    "Titulo" => "Error del sistema",
                    "Texto" => $e->getMessage(),
                    "Tipo" => "error"
                ];
            }
            echo json_encode($alert);
            exit();
        }

        /*== Controlador para modificar motor ==*/
        public function update_motor_controller(){
            try {
                $codigo_motor = mainModel::clean_string($_POST['codigo_motor_up']);

                $check_motor = $this->data_motor_model("Only", $codigo_motor);
                if($check_motor->rowCount() <= 0){
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Error",
                        "Texto" => "No hemos encontrado el motor en el sistema.",
                        "Tipo" => "error"
                    ];
                    echo json_encode($alert);
                    exit();
                }

                $codigo = trim(mainModel::clean_string($_POST['codigo_up']));
                $nombre = trim(mainModel::clean_string($_POST['nombre_up']));
                $descripcion = mainModel::clean_string($_POST['descripcion_up']);
                $estado = mainModel::clean_string($_POST['estado_up']);

                if($codigo == "" || $nombre == ""){
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Ocurrió un error inesperado",
                        "Texto" => "Hay campos obligatorios vacíos",
                        "Tipo" => "error"
                    ];
                    echo json_encode($alert);
                    exit();
                }

                $check_motor = mainModel::conectar()->prepare("
                    SELECT codigo_motor
                    FROM motor_asociado
                    WHERE (codigo = :Codigo OR TRIM(nombre) = TRIM(:Nombre))
                      AND codigo_motor <> :CodigoMotor
                    LIMIT 1
                ");
                $check_motor->execute([
                    ":Codigo" => $codigo,
                    ":Nombre" => $nombre,
                    ":CodigoMotor" => $codigo_motor
                ]);
                if($check_motor->fetchColumn()){
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Motor duplicado",
                        "Texto" => "Ya existe otro motor con ese código o nombre.",
                        "Tipo" => "error"
                    ];
                    echo json_encode($alert);
                    exit();
                }

                $data = [
                    "CodigoMotor" => $codigo_motor,
                    "Codigo" => $codigo,
                    "Nombre" => $nombre,
                    "Descripcion" => $descripcion,
                    "Estado" => $estado
                ];

                $update_motor = $this->update_motor_model($data);

                if($update_motor){
                    // Sincronizar estado de los programas asociados al actualizar desde el modal
                    if($estado == 'Inactivo'){
                        mainModel::ejecutar_consulta_simple("UPDATE programa SET estado='Inactivo' WHERE codigo_motor_asociado='$codigo_motor'");
                    } elseif($estado == 'Activo'){
                        mainModel::ejecutar_consulta_simple("UPDATE programa SET estado='Activo' WHERE codigo_motor_asociado='$codigo_motor'");
                    }

                    $alert = [
                        "Alerta" => "recargar",
                        "Titulo" => "Motor actualizado",
                        "Texto" => "Los datos del motor se actualizaron con éxito",
                        "Tipo" => "success"
                    ];
                } else {
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Ocurrió un error inesperado",
                        "Texto" => "No se ha podido actualizar el motor en la base de datos",
                        "Tipo" => "error"
                    ];
                }
            } catch (Exception $e) {
                $alert = [
                    "Alerta" => "simple",
                    "Titulo" => "Error del sistema",
                    "Texto" => $e->getMessage(),
                    "Tipo" => "error"
                ];
            }
            echo json_encode($alert);
            exit();
        }
    }