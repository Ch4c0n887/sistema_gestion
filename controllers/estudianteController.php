<?php
if (isset($peticionAjax) && $peticionAjax) {
    require_once "../models/estudianteModel.php";
} else {
    require_once "./models/estudianteModel.php";
}

class estudianteController extends estudianteModel {

    private function calcular_edad_servidor($fecha_nac) {
        if ($fecha_nac === '' || $fecha_nac === '0000-00-00') {
            return null;
        }
        $nacimiento = DateTime::createFromFormat('!Y-m-d', $fecha_nac);
        $hoy = new DateTime('today');
        if (!$nacimiento || $nacimiento->format('Y-m-d') !== $fecha_nac || $nacimiento > $hoy) {
            return null;
        }
        return (int)$hoy->diff($nacimiento)->y;
    }

        private function decimal_opcional($valor) {
        $valor = preg_replace('/\s+/', '', str_replace(',', '.', (string)$valor));
        if ($valor === '' || $valor === null) {
            return null;
        }
        if (!preg_match('/^\d+(\.\d{1,2})?$/', $valor)) {
            return false;
        }
        return number_format((float)$valor, 2, '.', '');
    }

    private function datos_tallas($sufijo = '') {
        $peso = $this->decimal_opcional($_POST['peso' . $sufijo] ?? '');
        $talla = $this->decimal_opcional($_POST['talla' . $sufijo] ?? '');
        if (($peso !== null && ($peso === false || (float)$peso <= 0 || (float)$peso > 500))
            || ($talla !== null && ($talla === false || (float)$talla <= 0 || (float)$talla > 3))) {
            throw new InvalidArgumentException("Ingrese un peso válido (hasta 500 kg) y una estatura válida en metros (hasta 3 m).");
        }

        return [
            "Lateralidad" => substr(self::clean_string($_POST['lateralidad' . $sufijo] ?? ''), 0, 20) ?: null,
            "Peso" => $peso,
            "Talla" => $talla,
            "TallaCamisa" => substr(self::clean_string($_POST['talla_camisa' . $sufijo] ?? ''), 0, 15) ?: null,
            "TallaPantalon" => substr(self::clean_string($_POST['talla_pantalon' . $sufijo] ?? ''), 0, 15) ?: null,
            "TallaZapatos" => substr(self::clean_string($_POST['talla_zapatos' . $sufijo] ?? ''), 0, 15) ?: null
        ];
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

            $check = self::conectar()->prepare("SELECT cedula FROM estudiante WHERE cedula = :Cedula LIMIT 1");
            $check->execute([":Cedula" => $cedula]);
            if ($check->rowCount() > 0) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Estudiante ya registrado",
                    "Texto"  => "La cédula ingresada ya se encuentra registrada en el sistema.",
                    "Tipo"   => "error"
                ]);
            }

            $fecha_nac    = self::clean_string($_POST['fecha_nacimiento'] ?? '');
            $edad         = $this->calcular_edad_servidor($fecha_nac);
            if ($edad === null) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Fecha de nacimiento inválida",
                    "Texto"  => "Indique una fecha válida que no sea posterior al día de hoy.",
                    "Tipo"   => "warning"
                ]);
            }
            $tallas = $this->datos_tallas();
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
                "Lateralidad"      => $tallas['Lateralidad'],
                "Peso"             => $tallas['Peso'],
                "Talla"            => $tallas['Talla'],
                "TallaCamisa"      => $tallas['TallaCamisa'],
                "TallaPantalon"    => $tallas['TallaPantalon'],
                "TallaZapatos"     => $tallas['TallaZapatos'],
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
            $edad         = $this->calcular_edad_servidor($fecha_nac);
            if ($edad === null) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Fecha de nacimiento inválida",
                    "Texto"  => "Indique una fecha válida que no sea posterior al día de hoy.",
                    "Tipo"   => "warning"
                ]);
            }
            $tallas = $this->datos_tallas('_up');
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
                "Lateralidad"      => $tallas['Lateralidad'],
                "Peso"             => $tallas['Peso'],
                "Talla"            => $tallas['Talla'],
                "TallaCamisa"      => $tallas['TallaCamisa'],
                "TallaPantalon"    => $tallas['TallaPantalon'],
                "TallaZapatos"     => $tallas['TallaZapatos'],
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
                    $rows['edad'] = $this->calcular_edad_servidor((string)($rows['fecha_nacimiento'] ?? '')) ?? '';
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
                        <td>' . htmlspecialchars(implode(' / ', array_filter([
                            $rows['lateralidad'] ?? '',
                            isset($rows['peso']) && $rows['peso'] !== null ? $rows['peso'] . ' kg' : '',
                            isset($rows['talla']) && $rows['talla'] !== null ? $rows['talla'] . ' m' : ''
                        ], 'strlen')) ?: '—', ENT_QUOTES, 'UTF-8') . '</td>
                        <td>' . htmlspecialchars(implode(' / ', array_filter([
                            $rows['talla_camisa'] ?? '',
                            $rows['talla_pantalon'] ?? '',
                            $rows['talla_zapatos'] ?? ''
                        ], 'strlen')) ?: '—', ENT_QUOTES, 'UTF-8') . '</td>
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
                $tabla .= '<tr><td colspan="10" class="text-center text-muted py-4">No hay estudiantes registrados</td></tr>';
            }
        } catch (Throwable $e) {
            $tabla .= '<tr><td colspan="10" class="text-center text-danger py-4">Error al cargar estudiantes: ' . htmlspecialchars($e->getMessage()) . '</td></tr>';
        }
        return $tabla;
    }
}