<?php
    if(isset($peticionAjax) && $peticionAjax){
        require_once "../models/cursoModel.php";
        require_once "../models/programaModel.php";
        require_once "../models/motorModel.php";
    }else{
        require_once "./models/cursoModel.php";
        require_once "./models/programaModel.php";
        require_once "./models/motorModel.php";
    }

    class cursoController extends cursoModel {
        
        /*== Controlador para agregar curso ==*/
        public function add_curso_controller(){
            try {
                $codigo = "";
                $nombre_curso = isset($_POST['nombre_curso']) ? trim(mainModel::clean_string($_POST['nombre_curso'])) : "";
                $seccion = isset($_POST['seccion']) ? trim(mainModel::clean_string($_POST['seccion'])) : "";
                $codigo_programa = isset($_POST['codigo_programa_asociado']) ? mainModel::clean_string($_POST['codigo_programa_asociado']) : "";
                $duracion = "Anual";
                $modalidad = isset($_POST['modalidad']) ? mainModel::clean_string($_POST['modalidad']) : "Presencial";
                $turno = isset($_POST['turno']) ? mainModel::clean_string($_POST['turno']) : "";
                $cupo_maximo = (isset($_POST['cupo_maximo']) && $_POST['cupo_maximo'] !== "") ? mainModel::clean_string($_POST['cupo_maximo']) : 25;
                $estado = isset($_POST['estado']) ? mainModel::clean_string($_POST['estado']) : "Activo";

                if($nombre_curso == "" || $seccion == "" || $codigo_programa == ""){
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Ocurrió un error inesperado",
                        "Texto" => "No has llenado todos los campos obligatorios (Motor, Programa, Nombre y Sección)",
                        "Tipo" => "error"
                    ];
                    echo json_encode($alert);
                    exit();
                }
                if(!in_array($turno, ["Mañana", "Tarde"], true)){
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Turno inválido",
                        "Texto" => "Seleccione Mañana o Tarde para el curso.",
                        "Tipo" => "warning"
                    ];
                    echo json_encode($alert);
                    exit();
                }
                if(mb_strlen($seccion, 'UTF-8') > 50){
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Sección demasiado larga",
                        "Texto" => "La sección no puede superar los 50 caracteres.",
                        "Tipo" => "warning"
                    ];
                    echo json_encode($alert);
                    exit();
                }

                // Verificar que el programa seleccionado exista, esté Activo y pertenezca a un motor Activo
                $check_programa = mainModel::ejecutar_consulta_simple("SELECT p.codigo_programa, p.estado as estado_prog, m.estado as estado_motor FROM programa p INNER JOIN motor_asociado m ON p.codigo_motor_asociado = m.codigo_motor WHERE p.codigo_programa='$codigo_programa'");
                if($check_programa->rowCount() <= 0){
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Ocurrió un error inesperado",
                        "Texto" => "El programa seleccionado no existe o no tiene un motor válido enlazado.",
                        "Tipo" => "error"
                    ];
                    echo json_encode($alert);
                    exit();
                }

                $datos_prog = $check_programa->fetch();
                if($datos_prog['estado_prog'] != 'Activo'){
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Programa Inactivo",
                        "Texto" => "El programa seleccionado se encuentra inactivo. No puede seleccionarse para crear un curso.",
                        "Tipo" => "error"
                    ];
                    echo json_encode($alert);
                    exit();
                }

                if($datos_prog['estado_motor'] != 'Activo'){
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Motor Inactivo",
                        "Texto" => "El motor asociado a este programa se encuentra inactivo. No se puede crear el curso.",
                        "Tipo" => "error"
                    ];
                    echo json_encode($alert);
                    exit();
                }

                $check_nombre = mainModel::conectar()->prepare("
                    SELECT codigo_curso
                    FROM cursos
                    WHERE codigo_programa = :Programa
                      AND TRIM(nombre_curso) = TRIM(:Nombre)
                      AND TRIM(seccion) = TRIM(:Seccion)
                    LIMIT 1
                ");
                $check_nombre->execute([
                    ":Programa" => $codigo_programa,
                    ":Nombre" => $nombre_curso,
                    ":Seccion" => $seccion
                ]);
                if($check_nombre->fetchColumn()){
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Curso duplicado",
                        "Texto" => "Ya existe un curso con ese nombre y sección dentro del programa seleccionado.",
                        "Tipo" => "error"
                    ];
                    echo json_encode($alert);
                    exit();
                }

                $data = [
                    "Codigo" => $codigo,
                    "CodigoPrograma" => $codigo_programa,
                    "NombreCurso" => $nombre_curso,
                    "Seccion" => $seccion,
                    "Duracion" => $duracion,
                    "Modalidad" => $modalidad,
                    "Turno" => $turno,
                    "CupoMaximo" => $cupo_maximo,
                    "Estado" => $estado
                ];

                $add_curso = $this->add_curso_model($data);

                if($add_curso){
                    $alert = [
                        "Alerta" => "recargar",
                        "Titulo" => "Curso registrado",
                        "Texto" => "El curso / perfil de egreso se ha registrado con éxito",
                        "Tipo" => "success"
                    ];
                } else {
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Ocurrió un error inesperado",
                        "Texto" => "No se ha podido registrar el curso en la base de datos",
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

        /*== Controlador para listar cursos en la tabla ==*/
        public function lista_curso_controller(){
            $tabla = "";
            try {
                // Sincronización automática: si un programa o su motor está inactivo, el curso queda inactivo
                mainModel::ejecutar_consulta_simple("UPDATE cursos SET estado='Inactivo' WHERE codigo_programa IN (SELECT codigo_programa FROM programa WHERE estado != 'Activo')");
                mainModel::ejecutar_consulta_simple("UPDATE cursos SET estado='Inactivo' WHERE codigo_programa IN (SELECT p.codigo_programa FROM programa p INNER JOIN motor_asociado m ON p.codigo_motor_asociado = m.codigo_motor WHERE m.estado != 'Activo')");

                $consulta = $this->data_curso_model("All", 0);
                $datos = $consulta->fetchAll();

                if($consulta->rowCount() > 0){
                    foreach($datos as $rows){
                        $id_curso = $rows['codigo_curso']; // PK de la tabla cursos
                        $duracion = !empty($rows['duracion']) ? $rows['duracion'] : 'N/A';
                        $modalidad = !empty($rows['modalidad']) ? $rows['modalidad'] : 'Presencial';
                        $turno = !empty($rows['turno']) ? $rows['turno'] : 'Mañana';
                        $cupo = isset($rows['cupo_maximo']) ? $rows['cupo_maximo'] : '0';

                        $estado_actual = isset($rows['estado']) ? $rows['estado'] : 'Activo';
                        $badge_class = ($estado_actual == 'Activo') ? 'bg-success' : 'bg-secondary';
                        $nuevo_estado = ($estado_actual == 'Activo') ? 'Inactivo' : 'Activo';
                        $btn_estado_class = ($estado_actual == 'Activo') ? 'btn-accion-activo' : 'btn-accion-inactivo';
                        $btn_estado_icon = ($estado_actual == 'Activo') ? 'mdi-eye-off' : 'mdi-check';
                        $btn_estado_title = ($estado_actual == 'Activo') ? 'Deshabilitar' : 'Activar';

                        $nombre_programa = $rows['nombre_programa'] ? $rows['nombre_programa'] : 'Sin programa enlazado';
                        $nombre_motor = $rows['nombre_motor'] ? $rows['nombre_motor'] : 'Sin motor enlazado';
                        $codigo_programa = $rows['codigo_programa'] ? $rows['codigo_programa'] : '';
                        $codigo_motor = isset($rows['codigo_motor']) ? $rows['codigo_motor'] : '';

                        // Limpieza segura para atributos HTML
                        $safe_nombre = htmlspecialchars($rows['nombre_curso'], ENT_QUOTES, 'UTF-8');
                        $safe_seccion = htmlspecialchars($rows['seccion'] ?? 'Única', ENT_QUOTES, 'UTF-8');
                        $safe_programa = htmlspecialchars($nombre_programa, ENT_QUOTES, 'UTF-8');
                        $safe_motor = htmlspecialchars($nombre_motor, ENT_QUOTES, 'UTF-8');
                        $safe_duracion = htmlspecialchars($duracion, ENT_QUOTES, 'UTF-8');
                        $safe_modalidad = htmlspecialchars($modalidad, ENT_QUOTES, 'UTF-8');
                        $safe_turno = htmlspecialchars($turno, ENT_QUOTES, 'UTF-8');
                        $safe_cupo = htmlspecialchars($cupo, ENT_QUOTES, 'UTF-8');
                        
                        $tabla .= '
                        <tr>
                            <td class="font-weight-bold text-dark align-middle">'.$safe_nombre.'</td>
                            <td class="align-middle text-center">'.$safe_seccion.'</td>
                            <td class="align-middle text-muted">'.$safe_programa.'<br><small class="text-secondary">Motor: '.$safe_motor.'</small></td>
                            <td class="align-middle text-center"><span class="badge bg-light text-dark border">'.$safe_duracion.'</span></td>
                            <td class="align-middle">
                                <span class="d-block text-dark font-weight-medium">'.$safe_modalidad.'</span>
                                <small class="text-muted">'.$safe_turno.'</small>
                            </td>
                            <td class="text-center font-weight-bold text-dark align-middle">'.$safe_cupo.'</td>
                            <td class="align-middle text-center">
                                <span class="badge '.$badge_class.' text-white px-2 py-1">'.$estado_actual.'</span>
                            </td>
                            <td class="text-center align-middle">
                                <div class="acciones-grupo">
                                <!-- Botón Visualizar -->
                                <button type="button" class="btn btn-accion-ver" data-toggle="modal" data-target="#ModalConsultaCurso"
                                    data-id="'.$id_curso.'" 
                                    data-nombre="'.$safe_nombre.'" 
                                    data-seccion="'.$safe_seccion.'"
                                    data-programa="'.$safe_programa.'" 
                                    data-motor="'.$safe_motor.'" 
                                    data-duracion="'.$safe_duracion.'" 
                                    data-modalidad="'.$safe_modalidad.'" 
                                    data-turno="'.$safe_turno.'" 
                                    data-cupo="'.$safe_cupo.'" 
                                    data-estado="'.$estado_actual.'" 
                                    onclick="cargarDatosConsultaCurso(this)" title="Visualizar">
                                    <i class="mdi mdi-eye"></i>
                                </button>
                                <!-- Botón Modificar -->
                                <button type="button" class="btn btn-accion-editar" data-toggle="modal" data-target="#ModalModificarCurso"
                                    data-id="'.$id_curso.'" 
                                    data-nombre="'.$safe_nombre.'" 
                                    data-seccion="'.$safe_seccion.'"
                                    data-motorid="'.$codigo_motor.'"
                                    data-programaid="'.$codigo_programa.'" 
                                    data-duracion="'.$safe_duracion.'" 
                                    data-modalidad="'.$safe_modalidad.'" 
                                    data-turno="'.$safe_turno.'" 
                                    data-cupo="'.$safe_cupo.'" 
                                    data-estado="'.$estado_actual.'" 
                                    onclick="cargarDatosUpdateCurso(this)" title="Modificar">
                                    <i class="mdi mdi-pencil"></i>
                                </button>
                                <!-- Botón Deshabilitar / Cambiar Estado -->
                                <form class="FormularioAjax d-inline" action="'.APP_URL.'router/requestCurso.php" method="POST" data-form="update" autocomplete="off">
                                    <input type="hidden" name="deshabilitarCurso" value="1">
                                    <input type="hidden" name="id_curso_desh" value="'.$id_curso.'">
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
                    $tabla .= '<tr><td colspan="8" class="text-center">No hay cursos registrados en el sistema</td></tr>';
                }
            } catch (Exception $e) {
                $tabla .= '<tr><td colspan="8" class="text-center text-danger">Error al cargar los cursos. Verifique la conexión y la estructura de la base de datos.</td></tr>';
            }
            return $tabla;
        }

        /*== Controlador para deshabilitar / cambiar estado del curso ==*/
        public function deshabilitar_curso_controller(){
            try {
                $id_curso = isset($_POST['id_curso_desh']) ? mainModel::clean_string($_POST['id_curso_desh']) : "";
                $estado_nuevo = isset($_POST['estado_nuevo']) ? mainModel::clean_string($_POST['estado_nuevo']) : "";

                $check_curso = $this->data_curso_model("Only", $id_curso);
                if($check_curso->rowCount() <= 0){
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Ocurrió un error inesperado",
                        "Texto" => "El curso que intenta modificar no existe en el sistema.",
                        "Tipo" => "error"
                    ];
                    echo json_encode($alert);
                    exit();
                }

                $datos = $check_curso->fetch();

                // Si se intenta activar el curso, validar que el programa y el motor estén Activos
                if($estado_nuevo == 'Activo'){
                    $check_padres = mainModel::ejecutar_consulta_simple("SELECT p.estado as estado_prog, m.estado as estado_motor FROM programa p LEFT JOIN motor_asociado m ON p.codigo_motor_asociado = m.codigo_motor WHERE p.codigo_programa='".$datos['codigo_programa']."'");
                    if($check_padres->rowCount() <= 0){
                        $alert = [
                            "Alerta" => "simple",
                            "Titulo" => "Acción no permitida",
                            "Texto" => "No se puede activar el curso porque no tiene un Programa de Formación válido asociado.",
                            "Tipo" => "error"
                        ];
                        echo json_encode($alert);
                        exit();
                    }
                    $p_info = $check_padres->fetch();
                    if($p_info['estado_prog'] != 'Activo'){
                        $alert = [
                            "Alerta" => "simple",
                            "Titulo" => "Programa Inactivo",
                            "Texto" => "No se puede activar el curso porque su Programa de Formación asociado se encuentra Inactivo.",
                            "Tipo" => "error"
                        ];
                        echo json_encode($alert);
                        exit();
                    }
                    if($p_info['estado_motor'] != 'Activo'){
                        $alert = [
                            "Alerta" => "simple",
                            "Titulo" => "Motor Inactivo",
                            "Texto" => "No se puede activar el curso porque el Motor Productivo asociado se encuentra Inactivo.",
                            "Tipo" => "error"
                        ];
                        echo json_encode($alert);
                        exit();
                    }
                }

                $data = [
                    "IdCurso" => $id_curso,
                    "Estado" => $estado_nuevo
                ];

                $deshabilitar = $this->deshabilitar_curso_model($data);

                if($deshabilitar){
                    $alert = [
                        "Alerta" => "recargar",
                        "Titulo" => "Estado actualizado",
                        "Texto" => "El estado del curso ha sido actualizado exitosamente.",
                        "Tipo" => "success"
                    ];
                } else {
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Ocurrió un error inesperado",
                        "Texto" => "No se pudo actualizar el estado del curso, intente nuevamente.",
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

        /*== Controlador para modificar curso ==*/
        public function update_curso_controller(){
            try {
                $id_curso = isset($_POST['id_curso_up']) ? mainModel::clean_string($_POST['id_curso_up']) : "";
                $codigo = "";
                $nombre_curso = isset($_POST['nombre_curso_up']) ? trim(mainModel::clean_string($_POST['nombre_curso_up'])) : "";
                $seccion = isset($_POST['seccion_up']) ? trim(mainModel::clean_string($_POST['seccion_up'])) : "";
                $codigo_programa = isset($_POST['codigo_programa_asociado_up']) ? mainModel::clean_string($_POST['codigo_programa_asociado_up']) : "";
                $duracion = "Anual";
                $modalidad = isset($_POST['modalidad_up']) ? mainModel::clean_string($_POST['modalidad_up']) : "Presencial";
                $turno = isset($_POST['turno_up']) ? mainModel::clean_string($_POST['turno_up']) : "Mañana";
                $cupo_maximo = (isset($_POST['cupo_maximo_up']) && $_POST['cupo_maximo_up'] !== "") ? mainModel::clean_string($_POST['cupo_maximo_up']) : 25;
                $estado = isset($_POST['estado_up']) ? mainModel::clean_string($_POST['estado_up']) : "Activo";

                $check_curso = $this->data_curso_model("Only", $id_curso);
                if($check_curso->rowCount() <= 0){
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Error",
                        "Texto" => "No hemos encontrado el curso en el sistema.",
                        "Tipo" => "error"
                    ];
                    echo json_encode($alert);
                    exit();
                }

                if($nombre_curso == "" || $seccion == "" || $codigo_programa == ""){
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Ocurrió un error inesperado",
                        "Texto" => "Hay campos obligatorios vacíos (Motor, Programa, Nombre y Sección)",
                        "Tipo" => "error"
                    ];
                    echo json_encode($alert);
                    exit();
                }
                if(!in_array($turno, ["Mañana", "Tarde"], true)){
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Turno inválido",
                        "Texto" => "Solo se permite el turno Mañana o Tarde.",
                        "Tipo" => "warning"
                    ];
                    echo json_encode($alert);
                    exit();
                }
                if(mb_strlen($seccion, 'UTF-8') > 50){
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Sección demasiado larga",
                        "Texto" => "La sección no puede superar los 50 caracteres.",
                        "Tipo" => "warning"
                    ];
                    echo json_encode($alert);
                    exit();
                }

                $check_programa = mainModel::ejecutar_consulta_simple("SELECT p.codigo_programa, p.estado as estado_prog, m.estado as estado_motor FROM programa p LEFT JOIN motor_asociado m ON p.codigo_motor_asociado = m.codigo_motor WHERE p.codigo_programa='$codigo_programa'");
                if($check_programa->rowCount() <= 0){
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Ocurrió un error inesperado",
                        "Texto" => "El programa seleccionado no existe en el sistema.",
                        "Tipo" => "error"
                    ];
                    echo json_encode($alert);
                    exit();
                }

                $datos_prog = $check_programa->fetch();
                if($datos_prog['estado_prog'] != 'Activo'){
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Programa Inactivo",
                        "Texto" => "El programa seleccionado está inactivo. No puede vincular ni activar un curso en un programa inactivo.",
                        "Tipo" => "error"
                    ];
                    echo json_encode($alert);
                    exit();
                }

                if($datos_prog['estado_motor'] != 'Activo'){
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Motor Inactivo",
                        "Texto" => "El motor asociado a este programa se encuentra inactivo. No se puede actualizar el curso con este programa.",
                        "Tipo" => "error"
                    ];
                    echo json_encode($alert);
                    exit();
                }

                $check_nombre = mainModel::conectar()->prepare("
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
                    ":Nombre" => $nombre_curso,
                    ":Seccion" => $seccion,
                    ":Curso" => $id_curso
                ]);
                if($check_nombre->fetchColumn()){
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Curso duplicado",
                        "Texto" => "Ya existe otro curso con ese nombre y sección dentro del programa seleccionado.",
                        "Tipo" => "error"
                    ];
                    echo json_encode($alert);
                    exit();
                }

                $data = [
                    "IdCurso" => $id_curso,
                    "Codigo" => $codigo,
                    "CodigoPrograma" => $codigo_programa,
                    "NombreCurso" => $nombre_curso,
                    "Seccion" => $seccion,
                    "Duracion" => $duracion,
                    "Modalidad" => $modalidad,
                    "Turno" => $turno,
                    "CupoMaximo" => $cupo_maximo,
                    "Estado" => $estado
                ];

                $update_curso = $this->update_curso_model($data);

                if($update_curso){
                    $alert = [
                        "Alerta" => "recargar",
                        "Titulo" => "Curso actualizado",
                        "Texto" => "Los datos del curso se actualizaron con éxito",
                        "Tipo" => "success"
                    ];
                } else {
                    $alert = [
                        "Alerta" => "simple",
                        "Titulo" => "Ocurrió un error inesperado",
                        "Texto" => "No se ha podido actualizar el curso en la base de datos",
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