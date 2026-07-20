<?php
    if(isset($peticionAjax) && $peticionAjax){
        require_once "../models/estudianteModel.php";
    }else{
        require_once "./models/estudianteModel.php";
    }

    class estudianteController extends estudianteModel {
        
        /*== Controlador para agregar un estudiante (ORIGINAL INTACTO) ==*/
        public function add_estudiante_controller(){
            
            /*== Recibir campos vía POST y limpiarlos ==*/
            $cedula = mainModel::clean_string($_POST['cedula']);
            $nombres = mainModel::clean_string($_POST['nombres']);
            $apellidos = mainModel::clean_string($_POST['apellidos']);
            $fecha_nacimiento = mainModel::clean_string($_POST['fecha_nacimiento']);
            $edad = mainModel::clean_string($_POST['edad']);
            $sexo = mainModel::clean_string($_POST['sexo']);
            $lugar_nacimiento = mainModel::clean_string($_POST['lugar_nacimiento']);
            $telefono = mainModel::clean_string($_POST['telefono']);
            $correo = mainModel::clean_string($_POST['correo']);
            $direccion_habitacion = mainModel::clean_string($_POST['direccion_habitacion']);
            
            $profesion_oficio = mainModel::clean_string($_POST['profesion_oficio']);
            $trabaja = mainModel::clean_string($_POST['trabaja']);
            $lugar_trabajo = mainModel::clean_string($_POST['lugar_trabajo']);
            $carga_familiar = mainModel::clean_string($_POST['carga_familiar']);
            $religion = mainModel::clean_string($_POST['religion']);
            $estudia = mainModel::clean_string($_POST['estudia']);
            $institucion = mainModel::clean_string($_POST['institucion']);
            $grado_instruccion = mainModel::clean_string($_POST['grado_instruccion']);

            if($cedula=="" || $nombres=="" || $apellidos==""){
                $alert = [
                    "Alerta" => "simple",
                    "Titulo" => "Ocurrió un error inesperado",
                    "Texto" => "No has llenado todos los campos que son obligatorios (Cédula, Nombres y Apellidos)",
                    "Tipo" => "error"
                ];
                echo json_encode($alert);
                exit();
            }
            
            if(mainModel::verificar_datos("[a-zA-Z0-9-]{6,20}", $cedula)){
                $alert = ["Alerta" => "simple", "Titulo" => "Ocurrió un error inesperado", "Texto" => "La Cédula no coincide con el formato solicitado o excede los 20 caracteres", "Tipo" => "error"];
                echo json_encode($alert); exit();
            }

            if(mainModel::verificar_datos("[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{3,100}", $nombres)){
                $alert = ["Alerta" => "simple", "Titulo" => "Ocurrió un error inesperado", "Texto" => "El Campo Nombres no coincide con el formato solicitado", "Tipo" => "error"];
                echo json_encode($alert); exit();
            }

            if(mainModel::verificar_datos("[a-zA-ZáéíóúÁÉÍÓÚñÑ ]{3,100}", $apellidos)){
                $alert = ["Alerta" => "simple", "Titulo" => "Ocurrió un error inesperado", "Texto" => "El Campo Apellidos no coincide con el formato solicitado", "Tipo" => "error"];
                echo json_encode($alert); exit();
            }

            $check_cedula=mainModel::ejecutar_consulta_simple("SELECT cedula FROM estudiante WHERE cedula='$cedula'");
            if($check_cedula->rowCount()>0){
                $alert=["Alerta"=>"simple", "Titulo"=>"Ocurrió un error inesperado", "Texto"=>"La Cédula ingresada ya se encuentra registrada en el sistema", "Tipo"=>"error"];
                echo json_encode($alert); exit();
            }

            if($correo!=""){
                if(filter_var($correo,FILTER_VALIDATE_EMAIL)){
                    $check_email=mainModel::ejecutar_consulta_simple("SELECT correo FROM estudiante WHERE correo='$correo'");
                    if($check_email->rowCount()>0){
                        $alert=["Alerta"=>"simple", "Titulo"=>"Ocurrió un error inesperado", "Texto"=>"El Correo ingresado ya se encuentra registrado en el sistema", "Tipo"=>"error"];
                        echo json_encode($alert); exit();
                    }
                }else{
                    $alert=["Alerta"=>"simple", "Titulo"=>"Ocurrió un error inesperado", "Texto"=>"Ha ingresado un correo no valido", "Tipo"=>"error"];
                    echo json_encode($alert); exit();
                }
            }

            if($telefono!="" && mainModel::verificar_datos("[0-9+-]{10,20}", $telefono)){
                $alert=["Alerta"=>"simple", "Titulo"=>"Ocurrió un error inesperado", "Texto"=>"El Campo Teléfono no coincide con el formato solicitado", "Tipo"=>"error"];
                echo json_encode($alert); exit();
            }
            
            if($fecha_nacimiento == "") { $fecha_nacimiento = null; }
            if($edad == "") { $edad = null; }
            if($carga_familiar == "") { $carga_familiar = null; }
            if($trabaja == "") { $trabaja = null; }
            if($estudia == "") { $estudia = null; }

            if($sexo != ""){
                $sexo = substr($sexo, 0, 1);
            } else {
                $sexo = null;
            }

            $data = [
                "Cedula" => $cedula, "Nombres" => $nombres, "Apellidos" => $apellidos,
                "FechaNacimiento" => $fecha_nacimiento, "Sexo" => $sexo, "LugarNacimiento" => $lugar_nacimiento,
                "Telefono" => $telefono, "DireccionHabitacion" => $direccion_habitacion, "Correo" => $correo,
                "ProfesionOficio" => $profesion_oficio, "Trabaja" => $trabaja, "LugarTrabajo" => $lugar_trabajo,
                "CargaFamiliar" => $carga_familiar, "Religion" => $religion, "Estudia" => $estudia,
                "Institucion" => $institucion, "GradoInstruccion" => $grado_instruccion, "Edad" => $edad
            ];
            
             $add_estudiante = $this->add_estudiante_model($data); 

            if($add_estudiante->rowCount() == 1){
                $alert = [ "Alerta" => "limpiar", "Titulo" => "Estudiante registrado", "Texto" => "El estudiante se ha registrado con éxito", "Tipo" => "success" ];
            }else{
                $alert = [ "Alerta" => "simple", "Titulo" => "Ocurrió un error inesperado", "Texto" => "No se ha podido registrar el estudiante en la base de datos", "Tipo" => "error" ];
            }
            echo json_encode($alert); exit();
        } 
        /*-- Fin controlador de agregar --*/


/*== Controlador para listar estudiantes ==*/
        public function lista_estudiante_controller(){
            $consulta = $this->data_estudiante_model("All", 0);
            $datos = $consulta->fetchAll();
            $tabla = "";

            if($consulta->rowCount() > 0){
                foreach($datos as $rows){
                    // Validación de datos booleanos para vista
                    $trabaja_txt = ($rows['trabaja'] == 1) ? 'Sí' : (($rows['trabaja'] === '0') ? 'No' : 'N/A');
                    
                    // Convertir los datos a JSON y escapar correctamente las comillas
                    $json_datos = htmlspecialchars(json_encode($rows), ENT_QUOTES, 'UTF-8');
                    
                    $tabla .= '
                    <tr>
                        <td>'.$rows['cedula'].'</td>
                        <td>'.$rows['apellidos'].' '.$rows['nombres'].'</td>
                        <td>'.$rows['telefono'].'</td>
                        <td>'.$rows['profesion_oficio'].'</td>
                        <td>'.$trabaja_txt.'</td>
                        <td class="text-center">
                            <!-- Botón Visualizar / Consultar -->
                            <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#ModalConsultaEstudiante" data-estudiante="'.$json_datos.'" onclick="cargarDatosConsulta(this)">
                                <i class="mdi mdi-eye"></i>
                            </button>
                            
                            <!-- Botón Modificar -->
                            <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#ModalModificarEstudiante" data-estudiante="'.$json_datos.'" onclick="cargarDatosUpdate(this)">
                                <i class="mdi mdi-pencil"></i>
                            </button>
                            
                            <!-- Botón Eliminar -->
                            <form class="FormularioAjax d-inline-block" action="'.APP_URL.'router/requestEstudiante.php" method="POST" data-form="delete" autocomplete="off">
                                <input type="hidden" name="eliminarEstudiante" value="1">
                                <input type="hidden" name="cedula_del" value="'.$rows['cedula'].'">
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="mdi mdi-delete"></i>
                                </button>
                            </form>
                        </td>
                    </tr>';
                }
            }else{
                $tabla .= '<tr><td colspan="6" class="text-center">No hay estudiantes registrados en el sistema</td></tr>';
            }
            return $tabla;
        }

        /*== Controlador para eliminar estudiante (ORIGINAL INTACTO) ==*/
        public function delete_estudiante_controller(){
            $cedula = mainModel::clean_string($_POST['cedula_del']);
            
            /* Comprobar que el estudiante existe en DB */
            $check_estudiante = $this->data_estudiante_model("Only", $cedula);
            if($check_estudiante->rowCount() <= 0){
                $alert = [ "Alerta" => "simple", "Titulo" => "Ocurrió un error inesperado", "Texto" => "El estudiante que intenta eliminar no existe.", "Tipo" => "error" ];
                echo json_encode($alert); exit();
            }
            
            $eliminar_estudiante = $this->delete_estudiante_model($cedula);
            
            if($eliminar_estudiante->rowCount() == 1){
                $alert = [ "Alerta" => "recargar", "Titulo" => "Estudiante eliminado", "Texto" => "El estudiante ha sido eliminado exitosamente.", "Tipo" => "success" ];
            }else{
                $alert = [ "Alerta" => "simple", "Titulo" => "Ocurrió un error inesperado", "Texto" => "No se pudo eliminar el estudiante, intente nuevamente.", "Tipo" => "error" ];
            }
            echo json_encode($alert); exit();
        }

        /*== Controlador para modificar estudiante (ORIGINAL INTACTO) ==*/
        public function update_estudiante_controller(){
            // Recibe la cédula que se usará para buscar el UPDATE en el where
            $cedula = mainModel::clean_string($_POST['cedula_up']);
            
            $check_estudiante = $this->data_estudiante_model("Only", $cedula);
            if($check_estudiante->rowCount() <= 0){
                $alert = [ "Alerta" => "simple", "Titulo" => "Error", "Texto" => "No hemos encontrado el estudiante en el sistema.", "Tipo" => "error" ];
                echo json_encode($alert); exit();
            }

            // Recibir campos a actualizar
            $nombres = mainModel::clean_string($_POST['nombres_up']);
            $apellidos = mainModel::clean_string($_POST['apellidos_up']);
            $fecha_nacimiento = mainModel::clean_string($_POST['fecha_nacimiento_up']);
            $edad = mainModel::clean_string($_POST['edad_up']);
            $sexo = mainModel::clean_string($_POST['sexo_up']);
            $lugar_nacimiento = mainModel::clean_string($_POST['lugar_nacimiento_up']);
            $telefono = mainModel::clean_string($_POST['telefono_up']);
            $correo = mainModel::clean_string($_POST['correo_up']);
            $direccion_habitacion = mainModel::clean_string($_POST['direccion_habitacion_up']);
            
            $profesion_oficio = mainModel::clean_string($_POST['profesion_oficio_up']);
            $trabaja = mainModel::clean_string($_POST['trabaja_up']);
            $lugar_trabajo = mainModel::clean_string($_POST['lugar_trabajo_up']);
            $carga_familiar = mainModel::clean_string($_POST['carga_familiar_up']);
            $religion = mainModel::clean_string($_POST['religion_up']);
            $estudia = mainModel::clean_string($_POST['estudia_up']);
            $institucion = mainModel::clean_string($_POST['institucion_up']);
            $grado_instruccion = mainModel::clean_string($_POST['grado_instruccion_up']);

            if($fecha_nacimiento == "") { $fecha_nacimiento = null; }
            if($edad == "") { $edad = null; }
            if($carga_familiar == "") { $carga_familiar = null; }
            if($trabaja == "") { $trabaja = null; }
            if($estudia == "") { $estudia = null; }
            if($sexo != ""){ $sexo = substr($sexo, 0, 1); } else { $sexo = null; }

            $data = [
                "Cedula" => $cedula, "Nombres" => $nombres, "Apellidos" => $apellidos,
                "FechaNacimiento" => $fecha_nacimiento, "Sexo" => $sexo, "LugarNacimiento" => $lugar_nacimiento,
                "Telefono" => $telefono, "DireccionHabitacion" => $direccion_habitacion, "Correo" => $correo,
                "ProfesionOficio" => $profesion_oficio, "Trabaja" => $trabaja, "LugarTrabajo" => $lugar_trabajo,
                "CargaFamiliar" => $carga_familiar, "Religion" => $religion, "Estudia" => $estudia,
                "Institucion" => $institucion, "GradoInstruccion" => $grado_instruccion, "Edad" => $edad
            ];
            
            $update_estudiante = $this->update_estudiante_model($data); 

            if($update_estudiante->rowCount() == 1){
                $alert = [ "Alerta" => "recargar", "Titulo" => "Estudiante actualizado", "Texto" => "Los datos se actualizaron con éxito", "Tipo" => "success" ];
            }else{
                $alert = [ "Alerta" => "simple", "Titulo" => "Ocurrió un error inesperado", "Texto" => "No se ha podido actualizar el estudiante en la base de datos", "Tipo" => "error" ];
            }
            echo json_encode($alert); exit();
        }
    }