<?php
if (isset($peticionAjax) && $peticionAjax) {
    require_once "../models/estudianteModel.php";
} else {
    require_once "./models/estudianteModel.php";
}

class estudianteController extends estudianteModel {

    private function calcular_edad_servidor($fecha_nac, $edad_post) {
        if (!empty($fecha_nac)) {
            try {
                $nac = new DateTime($fecha_nac);
                $hoy = new DateTime();
                return (int)$hoy->diff($nac)->y;
            } catch (Throwable $e) {}
        }
        return ($edad_post !== '' && $edad_post !== null) ? (int)$edad_post : null;
    }

    private function normalizar_sexo($sexo_raw) {
        $s = strtoupper(trim((string)$sexo_raw));
        if ($s === 'M' || strpos($s, 'MASC') === 0) return 'M';
        if ($s === 'F' || strpos($s, 'FEM') === 0)  return 'F';
        if ($s !== '') return substr($s, 0, 1);
        return null;
    }

    public function add_estudiante_controller() {
        try {
            $cedula    = self::clean_string($_POST['cedula'] ?? '');
            $nombres   = self::clean_string($_POST['nombres'] ?? '');
            $apellidos = self::clean_string($_POST['apellidos'] ?? '');

            if ($cedula === "" || $nombres === "" || $apellidos === "") {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Campos obligatorios",
                    "Texto"  => "Cédula, Nombres y Apellidos son obligatorios.",
                    "Tipo"   => "warning"
                ]);
            }

            $check = self::ejecutar_consulta_simple("SELECT cedula FROM estudiante WHERE cedula = '$cedula'");
            if ($check->rowCount() > 0) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Estudiante ya registrado",
                    "Texto"  => "La cédula ingresada ya se encuentra registrada en el sistema.",
                    "Tipo"   => "error"
                ]);
            }

            $fecha_nac    = self::clean_string($_POST['fecha_nacimiento'] ?? '');
            $edad         = $this->calcular_edad_servidor($fecha_nac, $_POST['edad'] ?? '');
            $sexo         = $this->normalizar_sexo($_POST['sexo'] ?? '');
            $id_estado    = !empty($_POST['id_estado']) ? (int)$_POST['id_estado'] : null;
            $id_municipio = !empty($_POST['id_municipio']) ? (int)$_POST['id_municipio'] : null;
            $id_parroquia = !empty($_POST['id_parroquia']) ? (int)$_POST['id_parroquia'] : null;
            $lugar_nac    = self::clean_string($_POST['lugar_nacimiento'] ?? '');

            $trabaja      = (isset($_POST['trabaja']) && $_POST['trabaja'] !== '') ? (int)$_POST['trabaja'] : 0;
            $lugar_trab   = ($trabaja === 1) ? self::clean_string($_POST['lugar_trabajo'] ?? 'No especificado') : 'No aplica';

            $estudia      = (isset($_POST['estudia']) && $_POST['estudia'] !== '') ? (int)$_POST['estudia'] : 0;
            $institucion  = ($estudia === 1) ? self::clean_string($_POST['institucion'] ?? 'No especificada') : 'Ninguna';

            $guardar = $this->add_estudiante_model([
                "Cedula"           => $cedula,
                "Nombres"          => $nombres,
                "Apellidos"        => $apellidos,
                "FechaNac"         => ($fecha_nac !== '') ? $fecha_nac : null,
                "Sexo"             => $sexo,
                "LugarNac"         => $lugar_nac,
                "Telefono"         => self::clean_string($_POST['telefono'] ?? ''),
                "Direccion"        => self::clean_string($_POST['direccion_habitacion'] ?? ''),
                "Correo"           => self::clean_string($_POST['correo'] ?? ''),
                "Profesion"        => self::clean_string($_POST['profesion_oficio'] ?? ''),
                "Trabaja"          => $trabaja,
                "LugarTrabajo"     => $lugar_trab,
                "CargaFamiliar"    => (isset($_POST['carga_familiar']) && $_POST['carga_familiar'] !== '') ? (int)$_POST['carga_familiar'] : 0,
                "Religion"         => self::clean_string($_POST['religion'] ?? ''),
                "Estudia"          => $estudia,
                "Institucion"      => $institucion,
                "GradoInstruccion" => self::clean_string($_POST['grado_instruccion'] ?? ''),
                "Edad"             => $edad,
                "IdEstado"         => $id_estado,
                "IdMunicipio"      => $id_municipio,
                "IdParroquia"      => $id_parroquia,
                "Estado"           => "Activo"
            ]);

            if ($guardar->rowCount() == 1) {
                return json_encode([
                    "Alerta" => "recargar",
                    "Titulo" => "Estudiante registrado",
                    "Texto"  => "Los datos del estudiante se guardaron correctamente.",
                    "Tipo"   => "success"
                ]);
            }

            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error",
                "Texto"  => "No se pudo guardar el estudiante.",
                "Tipo"   => "error"
            ]);
        } catch (Throwable $e) {
            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error al guardar",
                "Texto"  => "Detalle: " . $e->getMessage(),
                "Tipo"   => "error"
            ]);
        }
    }

    public function update_estudiante_controller() {
        try {
            $cedula    = self::clean_string($_POST['cedula_up'] ?? '');
            $nombres   = self::clean_string($_POST['nombres_up'] ?? '');
            $apellidos = self::clean_string($_POST['apellidos_up'] ?? '');

            if ($cedula === "" || $nombres === "" || $apellidos === "") {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Campos vacíos",
                    "Texto"  => "Cédula, Nombres y Apellidos son obligatorios.",
                    "Tipo"   => "warning"
                ]);
            }

            $fecha_nac    = self::clean_string($_POST['fecha_nacimiento_up'] ?? '');
            $edad         = $this->calcular_edad_servidor($fecha_nac, $_POST['edad_up'] ?? '');
            $sexo         = $this->normalizar_sexo($_POST['sexo_up'] ?? '');
            $id_estado    = !empty($_POST['id_estado_up']) ? (int)$_POST['id_estado_up'] : null;
            $id_municipio = !empty($_POST['id_municipio_up']) ? (int)$_POST['id_municipio_up'] : null;
            $id_parroquia = !empty($_POST['id_parroquia_up']) ? (int)$_POST['id_parroquia_up'] : null;

            $trabaja      = (isset($_POST['trabaja_up']) && $_POST['trabaja_up'] !== '') ? (int)$_POST['trabaja_up'] : 0;
            $lugar_trab   = ($trabaja === 1) ? self::clean_string($_POST['lugar_trabajo_up'] ?? 'No especificado') : 'No aplica';

            $estudia      = (isset($_POST['estudia_up']) && $_POST['estudia_up'] !== '') ? (int)$_POST['estudia_up'] : 0;
            $institucion  = ($estudia === 1) ? self::clean_string($_POST['institucion_up'] ?? 'No especificada') : 'Ninguna';

            $this->update_estudiante_model([
                "Cedula"           => $cedula,
                "Nombres"          => $nombres,
                "Apellidos"        => $apellidos,
                "FechaNac"         => ($fecha_nac !== '') ? $fecha_nac : null,
                "Sexo"             => $sexo,
                "LugarNac"         => self::clean_string($_POST['lugar_nacimiento_up'] ?? ''),
                "Telefono"         => self::clean_string($_POST['telefono_up'] ?? ''),
                "Direccion"        => self::clean_string($_POST['direccion_habitacion_up'] ?? ''),
                "Correo"           => self::clean_string($_POST['correo_up'] ?? ''),
                "Profesion"        => self::clean_string($_POST['profesion_oficio_up'] ?? ''),
                "Trabaja"          => $trabaja,
                "LugarTrabajo"     => $lugar_trab,
                "CargaFamiliar"    => (isset($_POST['carga_familiar_up']) && $_POST['carga_familiar_up'] !== '') ? (int)$_POST['carga_familiar_up'] : 0,
                "Religion"         => self::clean_string($_POST['religion_up'] ?? ''),
                "Estudia"          => $estudia,
                "Institucion"      => $institucion,
                "GradoInstruccion" => self::clean_string($_POST['grado_instruccion_up'] ?? ''),
                "Edad"             => $edad,
                "IdEstado"         => $id_estado,
                "IdMunicipio"      => $id_municipio,
                "IdParroquia"      => $id_parroquia
            ]);

            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "Actualizado",
                "Texto"  => "Los datos del estudiante fueron actualizados exitosamente.",
                "Tipo"   => "success"
            ]);
        } catch (Throwable $e) {
            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error al actualizar",
                "Texto"  => "Detalle: " . $e->getMessage(),
                "Tipo"   => "error"
            ]);
        }
    }

    public function change_status_estudiante_controller() {
        try {
            $cedula = self::clean_string($_POST['cedula_status'] ?? '');
            $actual = self::clean_string($_POST['estado_actual'] ?? 'Activo');
            $nuevo  = ($actual === 'Activo') ? 'Inactivo' : 'Activo';

            $this->change_status_estudiante_model($cedula, $nuevo);
            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "Estado actualizado",
                "Texto"  => "El expediente del estudiante ahora está " . $nuevo . ".",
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

    public function lista_estudiante_controller() {
        $tabla = "";
        try {
            $datos = $this->data_estudiante_model("All", "");
            if ($datos->rowCount() > 0) {
                foreach ($datos->fetchAll(PDO::FETCH_ASSOC) as $rows) {
                    $estadoEst = $rows['estado'] ?? 'Activo';
                    $esActivo  = ($estadoEst === 'Activo');
                    $badge     = $esActivo ? 'bg-success' : 'bg-secondary';
                    $btnEstado = $esActivo ? 'btn-accion-activo' : 'btn-accion-inactivo';
                    $iconoEst  = $esActivo ? 'mdi-toggle-switch' : 'mdi-toggle-switch-off';

                    $trabajaTxt = ((string)($rows['trabaja'] ?? '0') === '1') ? 'Sí' : 'No';
                    $jsonEst    = htmlspecialchars(json_encode($rows, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
                    $cedulaEsc  = htmlspecialchars($rows['cedula'] ?? '', ENT_QUOTES, 'UTF-8');
                    $appUrl     = defined('APP_URL') ? APP_URL : '';

                    $tabla .= '
                    <tr>
                        <td><span class="badge badge-light border text-dark font-weight-bold">' . $cedulaEsc . '</span></td>
                        <td class="font-weight-bold text-dark">' . htmlspecialchars(($rows['apellidos'] ?? '') . ' ' . ($rows['nombres'] ?? ''), ENT_QUOTES, 'UTF-8') . '</td>
                        <td class="text-center">' . htmlspecialchars((string)($rows['edad'] ?? '—'), ENT_QUOTES, 'UTF-8') . '</td>
                        <td>' . htmlspecialchars($rows['lugar_nacimiento'] ?? '—', ENT_QUOTES, 'UTF-8') . '</td>
                        <td>' . htmlspecialchars($rows['telefono'] ?? '—', ENT_QUOTES, 'UTF-8') . '</td>
                        <td>' . htmlspecialchars($rows['grado_instruccion'] ?? '—', ENT_QUOTES, 'UTF-8') . '</td>
                        <td class="text-center"><span class="badge ' . $badge . ' text-white px-2 py-1">' . htmlspecialchars($estadoEst, ENT_QUOTES, 'UTF-8') . '</span></td>
                        <td class="text-center">
                            <div class="acciones-grupo">
                                <button type="button" class="btn btn-accion-ver"
                                        data-estudiante="' . $jsonEst . '"
                                        data-toggle="modal" data-target="#ModalConsultaEstudiante"
                                        onclick="cargarDatosConsulta(this)" title="Visualizar">
                                    <i class="mdi mdi-eye"></i>
                                </button>
                                <button type="button" class="btn btn-accion-editar"
                                        data-estudiante="' . $jsonEst . '"
                                        data-toggle="modal" data-target="#ModalModificarEstudiante"
                                        onclick="cargarDatosUpdate(this)" title="Modificar">
                                    <i class="mdi mdi-pencil"></i>
                                </button>
                                <form class="FormularioAjax d-inline" action="' . $appUrl . 'router/requestEstudiante.php" method="POST" data-form="update">
                                    <input type="hidden" name="cambiarEstadoEstudiante" value="1">
                                    <input type="hidden" name="cedula_status" value="' . $cedulaEsc . '">
                                    <input type="hidden" name="estado_actual" value="' . htmlspecialchars($estadoEst, ENT_QUOTES, 'UTF-8') . '">
                                    <button type="submit" class="btn btn-accion-estado ' . $btnEstado . '" title="Activar / Desactivar">
                                        <i class="mdi ' . $iconoEst . '"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>';
                }
            } else {
                $tabla .= '<tr><td colspan="8" class="text-center text-muted py-4">No hay estudiantes registrados</td></tr>';
            }
        } catch (Throwable $e) {
            $tabla .= '<tr><td colspan="8" class="text-center text-danger py-4">Error al cargar estudiantes: ' . htmlspecialchars($e->getMessage()) . '</td></tr>';
        }
        return $tabla;
    }
}