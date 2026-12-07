<?php
    if(isset($peticionAjax) && $peticionAjax){
        require_once "../models/programaModel.php";
        require_once "../models/motorModel.php";
    }else{
        require_once "./models/programaModel.php";
        require_once "./models/motorModel.php";
    }

    class programaController extends programaModel {
        
        /*== Controlador para agregar programa ==*/
        public function add_programa_controller(){
            try {
                $nombre_programa = trim(mainModel::clean_string($_POST['nombre_programa']));
                $codigo_motor_asociado = mainModel::clean_string($_POST['codigo_motor_asociado']);
                $estado = mainModel::clean_string($_POST['estado']);

                if($nombre_programa == "" || $codigo_motor_asociado == ""){
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Ocurrió un error inesperado",
                        "Texto" => "No has llenado todos los campos obligatorios (Nombre del Programa y Motor Asociado)",
                        "Tipo" => "error"
                    ];
                    echo json_encode($alert);
                    exit();
                }

                // Verificar que el motor seleccionado exista y esté Activo
                $check_motor = mainModel::ejecutar_consulta_simple("SELECT codigo_motor FROM motor_asociado WHERE codigo_motor='$codigo_motor_asociado' AND estado='Activo'");
                if($check_motor->rowCount() <= 0){
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Ocurrió un error inesperado",
                        "Texto" => "El motor seleccionado no es válido o se encuentra inactivo.",
                        "Tipo" => "error"
                    ];
                    echo json_encode($alert);
                    exit();
                }

                $check_programa = mainModel::conectar()->prepare("
                    SELECT codigo_programa
                    FROM programa
                    WHERE codigo_motor_asociado = :Motor
                      AND TRIM(nombre_programa) = TRIM(:Nombre)
                    LIMIT 1
                ");
                $check_programa->execute([
                    ":Motor" => $codigo_motor_asociado,
                    ":Nombre" => $nombre_programa
                ]);
                if($check_programa->fetchColumn()){
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Programa duplicado",
                        "Texto" => "Ya existe un programa con ese nombre dentro del motor seleccionado.",
                        "Tipo" => "error"
                    ];
                    echo json_encode($alert);
                    exit();
                }

                $data = [
                    "NombrePrograma" => $nombre_programa,
                    "CodigoMotorAsociado" => $codigo_motor_asociado,
                    "Estado" => $estado
                ];

                $add_programa = $this->add_programa_model($data);

                if($add_programa){
                    $alert = [
                        "Alerta" => "recargar",
                        "Titulo" => "Programa registrado",
                        "Texto" => "El programa de formación se ha registrado y enlazado con éxito",
                        "Tipo" => "success"
                    ];
                } else {
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Ocurrió un error inesperado",
                        "Texto" => "No se ha podido registrar el programa en la base de datos",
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

        /*== Controlador para listar programas en la tabla ==*/
        public function lista_programa_controller(){
            // Sincronización preventiva: si el motor asociado está inactivo, el programa pasa a inactivo
            mainModel::ejecutar_consulta_simple("UPDATE programa SET estado='Inactivo' WHERE codigo_motor_asociado IN (SELECT codigo_motor FROM motor_asociado WHERE estado != 'Activo')");

            $consulta = $this->data_programa_model("All", 0);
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

                    $nombre_motor = $rows['nombre_motor'] ? $rows['nombre_motor'] : 'Sin motor enlazado';
                    $codigo_motor = $rows['codigo_motor_asociado'] ? $rows['codigo_motor_asociado'] : '';

                    // Limpieza segura para atributos HTML
                    $safe_nombre = htmlspecialchars($rows['nombre_programa'], ENT_QUOTES, 'UTF-8');
                    $safe_motor_nombre = htmlspecialchars($nombre_motor, ENT_QUOTES, 'UTF-8');
                    
                    $tabla .= '
                    <tr>
                        <td class="align-middle">'.$rows['codigo_programa'].'</td>
                        <td class="font-weight-bold text-dark align-middle">'.$safe_nombre.'</td>
                        <td class="align-middle text-muted">'.$safe_motor_nombre.'</td>
                        <td class="align-middle text-center">
                            <span class="badge '.$badge_class.' text-white px-2 py-1">'.$estado_actual.'</span>
                        </td>
                        <td class="text-center align-middle">
                            <div class="acciones-grupo">
                            <!-- Botón Consulta -->
                            <button type="button" class="btn btn-accion-ver" data-toggle="modal" data-target="#ModalConsultaPrograma"
                                data-codigo="'.$rows['codigo_programa'].'" 
                                data-nombre="'.$safe_nombre.'" 
                                data-motornombre="'.$safe_motor_nombre.'" 
                                data-estado="'.$estado_actual.'" 
                                onclick="cargarDatosConsultaPrograma(this)" title="Consultar">
                                <i class="mdi mdi-eye"></i>
                            </button>
                            <!-- Botón Modificar -->
                            <button type="button" class="btn btn-accion-editar" data-toggle="modal" data-target="#ModalModificarPrograma"
                                data-codigo="'.$rows['codigo_programa'].'" 
                                data-nombre="'.$safe_nombre.'" 
                                data-motorid="'.$codigo_motor.'" 
                                data-estado="'.$estado_actual.'" 
                                onclick="cargarDatosUpdatePrograma(this)" title="Modificar">
                                <i class="mdi mdi-pencil"></i>
                            </button>
                            <!-- Botón Deshabilitar / Cambiar Estado (Sin eliminar) -->
                            <form class="FormularioAjax d-inline" action="'.APP_URL.'router/requestPrograma.php" method="POST" data-form="update" autocomplete="off">
                                <input type="hidden" name="deshabilitarPrograma" value="1">
                                <input type="hidden" name="codigo_programa_desh" value="'.$rows['codigo_programa'].'">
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
                $tabla .= '<tr><td colspan="5" class="text-center">No hay programas de formación registrados en el sistema</td></tr>';
            }
            return $tabla;
        }

        /*== Controlador para deshabilitar / cambiar estado del programa ==*/
        public function deshabilitar_programa_controller(){
            try {
                $codigo_programa = mainModel::clean_string($_POST['codigo_programa_desh']);
                $estado_nuevo = mainModel::clean_string($_POST['estado_nuevo']);

                $check_programa = $this->data_programa_model("Only", $codigo_programa);
                if($check_programa->rowCount() <= 0){
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Ocurrió un error inesperado",
                        "Texto" => "El programa que intenta modificar no existe en el sistema.",
                        "Tipo" => "error"
                    ];
                    echo json_encode($alert);
                    exit();
                }

                $datos = $check_programa->fetch();

                // Si se intenta activar el programa, verificar que su motor esté Activo
                if($estado_nuevo == 'Activo'){
                    $check_motor = mainModel::ejecutar_consulta_simple("SELECT estado FROM motor_asociado WHERE codigo_motor='".$datos['codigo_motor_asociado']."'");
                    if($check_motor->rowCount() > 0){
                        $m_info = $check_motor->fetch();
                        if($m_info['estado'] != 'Activo'){
                            $alert = [
                                "Alerta" => "simple",
                                "Titulo" => "Motor Inactivo",
                                "Texto" => "No se puede activar el programa porque el Motor Productivo asociado se encuentra Inactivo.",
                                "Tipo" => "error"
                            ];
                            echo json_encode($alert);
                            exit();
                        }
                    }
                }

                $data = [
                    "CodigoPrograma" => $codigo_programa,
                    "NombrePrograma" => $datos['nombre_programa'],
                    "CodigoMotorAsociado" => $datos['codigo_motor_asociado'],
                    "Estado" => $estado_nuevo
                ];

                $deshabilitar = $this->deshabilitar_programa_model($data);

                if($deshabilitar){
                    // Si el programa pasa a Inactivo, todos sus cursos en la tabla 'cursos' quedan Inactivos automáticamente
                    if($estado_nuevo != 'Activo'){
                        mainModel::ejecutar_consulta_simple("UPDATE cursos SET estado='Inactivo' WHERE codigo_programa='$codigo_programa'");
                    }

                    $alert = [
                        "Alerta" => "recargar",
                        "Titulo" => "Estado actualizado",
                        "Texto" => ($estado_nuevo != 'Activo') 
                            ? "El programa y todos sus cursos asociados han pasado a estado Inactivo." 
                            : "El estado del programa ha sido actualizado exitosamente.",
                        "Tipo" => "success"
                    ];
                } else {
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Ocurrió un error inesperado",
                        "Texto" => "No se pudo actualizar el estado del programa, intente nuevamente.",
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

        /*== Controlador para modificar programa ==*/
        public function update_programa_controller(){
            try {
                $codigo_programa = mainModel::clean_string($_POST['codigo_programa_up']);

                $check_programa = $this->data_programa_model("Only", $codigo_programa);
                if($check_programa->rowCount() <= 0){
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Error",
                        "Texto" => "No hemos encontrado el programa en el sistema.",
                        "Tipo" => "error"
                    ];
                    echo json_encode($alert);
                    exit();
                }

                $nombre_programa = trim(mainModel::clean_string($_POST['nombre_programa_up']));
                $codigo_motor_asociado = mainModel::clean_string($_POST['codigo_motor_asociado_up']);
                $estado = mainModel::clean_string($_POST['estado_up']);

                if($nombre_programa == "" || $codigo_motor_asociado == ""){
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Ocurrió un error inesperado",
                        "Texto" => "Hay campos obligatorios vacíos",
                        "Tipo" => "error"
                    ];
                    echo json_encode($alert);
                    exit();
                }

                // Verificar que el motor seleccionado exista y esté Activo
                $check_motor = mainModel::ejecutar_consulta_simple("SELECT codigo_motor FROM motor_asociado WHERE codigo_motor='$codigo_motor_asociado' AND estado='Activo'");
                if($check_motor->rowCount() <= 0){
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Ocurrió un error inesperado",
                        "Texto" => "El motor seleccionado no es válido o se encuentra inactivo.",
                        "Tipo" => "error"
                    ];
                    echo json_encode($alert);
                    exit();
                }

                $check_duplicate = mainModel::conectar()->prepare("
                    SELECT codigo_programa
                    FROM programa
                    WHERE codigo_motor_asociado = :Motor
                      AND TRIM(nombre_programa) = TRIM(:Nombre)
                      AND codigo_programa <> :Programa
                    LIMIT 1
                ");
                $check_duplicate->execute([
                    ":Motor" => $codigo_motor_asociado,
                    ":Nombre" => $nombre_programa,
                    ":Programa" => $codigo_programa
                ]);
                if($check_duplicate->fetchColumn()){
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Programa duplicado",
                        "Texto" => "Ya existe otro programa con ese nombre dentro del motor seleccionado.",
                        "Tipo" => "error"
                    ];
                    echo json_encode($alert);
                    exit();
                }

                $data = [
                    "CodigoPrograma" => $codigo_programa,
                    "NombrePrograma" => $nombre_programa,
                    "CodigoMotorAsociado" => $codigo_motor_asociado,
                    "Estado" => $estado
                ];

                $update_programa = $this->update_programa_model($data);

                if($update_programa){
                    // Si el programa fue actualizado a Inactivo, desactivar sus cursos asociados en 'cursos'
                    if($estado != 'Activo'){
                        mainModel::ejecutar_consulta_simple("UPDATE cursos SET estado='Inactivo' WHERE codigo_programa='$codigo_programa'");
                    }

                    $alert = [
                        "Alerta" => "recargar",
                        "Titulo" => "Programa actualizado",
                        "Texto" => "Los datos del programa se actualizaron con éxito",
                        "Tipo" => "success"
                    ];
                } else {
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Ocurrió un error inesperado",
                        "Texto" => "No se ha podido actualizar el programa en la base de datos",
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