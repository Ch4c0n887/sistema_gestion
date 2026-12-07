<?php
if (isset($peticionAjax) && $peticionAjax) {
    require_once "../models/gradoInstruccionModel.php";
} else {
    require_once "./models/gradoInstruccionModel.php";
}

class gradoInstruccionController extends gradoInstruccionModel {

    public function add_grado_controller() {
        try {
            $codigo = self::clean_string($_POST['codigo_grado'] ?? '');
            $nombre = self::clean_string($_POST['nombre_grado'] ?? '');
            $orden  = (int)($_POST['nivel_orden'] ?? 1);
            $estado = self::clean_string($_POST['estado'] ?? 'Activo');

            if ($codigo === "" || $nombre === "") {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Campos vacíos",
                    "Texto"  => "Complete todos los campos obligatorios.",
                    "Tipo"   => "warning"
                ]);
            }

            $check = self::ejecutar_consulta_simple("SELECT codigo_grado FROM grado_instruccion WHERE codigo_grado = '$codigo'");
            if ($check->rowCount() > 0) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Código duplicado",
                    "Texto"  => "El código del grado de instrucción ya existe.",
                    "Tipo"   => "error"
                ]);
            }

            $guardar = $this->add_grado_model([
                "Codigo" => $codigo,
                "Nombre" => $nombre,
                "Orden"  => $orden,
                "Estado" => $estado
            ]);

            if ($guardar->rowCount() == 1) {
                return json_encode([
                    "Alerta" => "recargar",
                    "Titulo" => "Grado registrado",
                    "Texto"  => "El Grado de Instrucción se registró correctamente.",
                    "Tipo"   => "success"
                ]);
            }
            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error",
                "Texto"  => "No se pudo registrar el grado de instrucción.",
                "Tipo"   => "error"
            ]);
        } catch (Throwable $e) {
            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error de servidor",
                "Texto"  => "Detalle: " . $e->getMessage(),
                "Tipo"   => "error"
            ]);
        }
    }

    public function update_grado_controller() {
        try {
            $id     = self::clean_string($_POST['id_grado_up'] ?? '');
            $codigo = self::clean_string($_POST['codigo_grado_up'] ?? '');
            $nombre = self::clean_string($_POST['nombre_grado_up'] ?? '');
            $orden  = (int)($_POST['nivel_orden_up'] ?? 1);
            $estado = self::clean_string($_POST['estado_up'] ?? 'Activo');

            if ($id === "" || $codigo === "" || $nombre === "") {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Campos vacíos",
                    "Texto"  => "Complete todos los campos obligatorios.",
                    "Tipo"   => "warning"
                ]);
            }

            $this->update_grado_model([
                "ID"     => (int)$id,
                "Codigo" => $codigo,
                "Nombre" => $nombre,
                "Orden"  => $orden,
                "Estado" => $estado
            ]);

            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "Actualizado",
                "Texto"  => "Grado de Instrucción actualizado exitosamente.",
                "Tipo"   => "success"
            ]);
        } catch (Throwable $e) {
            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error",
                "Texto"  => "No se pudo actualizar: " . $e->getMessage(),
                "Tipo"   => "error"
            ]);
        }
    }

    public function change_status_grado_controller() {
        try {
            $id     = self::clean_string($_POST['id_grado_status'] ?? '');
            $actual = self::clean_string($_POST['estado_actual'] ?? 'Activo');
            $nuevo  = ($actual === 'Activo') ? 'Inactivo' : 'Activo';

            $this->change_status_grado_model((int)$id, $nuevo);
            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "Estado cambiado",
                "Texto"  => "El grado de instrucción ahora está " . $nuevo . ".",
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

    public function lista_grado_controller() {
        $tabla = "";
        try {
            $datos = $this->data_grado_model("All", 0);
            if ($datos->rowCount() > 0) {
                foreach ($datos->fetchAll(PDO::FETCH_ASSOC) as $rows) {
                    $esActivo  = ($rows['estado'] === 'Activo');
                    $badge     = $esActivo ? 'bg-success' : 'bg-secondary';
                    $btnEstado = $esActivo ? 'btn-accion-activo' : 'btn-accion-inactivo';
                    $iconoEst  = $esActivo ? 'mdi-toggle-switch' : 'mdi-toggle-switch-off';

                    $idGrd  = (int)$rows['id_grado'];
                    $codGrd = htmlspecialchars($rows['codigo_grado'] ?? '', ENT_QUOTES, 'UTF-8');
                    $nomGrd = htmlspecialchars($rows['nombre_grado'] ?? '', ENT_QUOTES, 'UTF-8');
                    $ordGrd = (int)($rows['nivel_orden'] ?? 1);
                    $estGrd = htmlspecialchars($rows['estado'] ?? 'Activo', ENT_QUOTES, 'UTF-8');
                    $appUrl = defined('APP_URL') ? APP_URL : '';

                    $tabla .= '
                    <tr>
                        <td class="font-weight-bold text-dark">' . $idGrd . '</td>
                        <td><span class="badge badge-light border text-dark font-weight-bold">' . $codGrd . '</span></td>
                        <td class="font-weight-bold text-dark">' . $nomGrd . '</td>
                        <td class="text-center">' . $ordGrd . '</td>
                        <td class="text-center"><span class="badge ' . $badge . ' text-white px-2 py-1">' . $estGrd . '</span></td>
                        <td class="text-center">
                            <div class="acciones-grupo">
                                <button type="button" class="btn btn-accion-ver"
                                        data-id="' . $idGrd . '"
                                        data-codigo="' . $codGrd . '"
                                        data-nombre="' . $nomGrd . '"
                                        data-orden="' . $ordGrd . '"
                                        data-estado="' . $estGrd . '"
                                        data-toggle="modal" data-target="#ModalConsultaGrado"
                                        onclick="cargarDatosConsultaGrado(this)" title="Visualizar">
                                    <i class="mdi mdi-eye"></i>
                                </button>
                                <button type="button" class="btn btn-accion-editar"
                                        data-id="' . $idGrd . '"
                                        data-codigo="' . $codGrd . '"
                                        data-nombre="' . $nomGrd . '"
                                        data-orden="' . $ordGrd . '"
                                        data-estado="' . $estGrd . '"
                                        data-toggle="modal" data-target="#ModalModificarGrado"
                                        onclick="cargarDatosUpdateGrado(this)" title="Modificar">
                                    <i class="mdi mdi-pencil"></i>
                                </button>
                                <form class="FormularioAjax d-inline" action="' . $appUrl . 'router/requestGradoInstruccion.php" method="POST" data-form="update">
                                    <input type="hidden" name="cambiarEstadoGrado" value="1">
                                    <input type="hidden" name="id_grado_status" value="' . $idGrd . '">
                                    <input type="hidden" name="estado_actual" value="' . $estGrd . '">
                                    <button type="submit" class="btn btn-accion-estado ' . $btnEstado . '" title="Activar / Desactivar">
                                        <i class="mdi ' . $iconoEst . '"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>';
                }
            } else {
                $tabla .= '<tr><td colspan="6" class="text-center text-muted py-4">No hay grados de instrucción registrados</td></tr>';
            }
        } catch (Throwable $e) {
            $tabla .= '<tr><td colspan="6" class="text-center text-danger py-4">Error al cargar grados: ' . htmlspecialchars($e->getMessage()) . '</td></tr>';
        }
        return $tabla;
    }
}