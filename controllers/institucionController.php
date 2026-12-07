<?php
if (isset($peticionAjax) && $peticionAjax) {
    require_once "../models/institucionModel.php";
} else {
    require_once "./models/institucionModel.php";
}

class institucionController extends institucionModel {

    public function add_institucion_controller() {
        try {
            $codigo = self::clean_string($_POST['codigo_institucion'] ?? '');
            $nombre = self::clean_string($_POST['nombre_institucion'] ?? '');
            $tipo   = self::clean_string($_POST['tipo_institucion'] ?? 'Pública');
            $estado = self::clean_string($_POST['estado'] ?? 'Activo');

            if ($codigo === "" || $nombre === "") {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Campos vacíos",
                    "Texto"  => "Complete todos los campos obligatorios.",
                    "Tipo"   => "warning"
                ]);
            }

            $check = self::ejecutar_consulta_simple("SELECT codigo_institucion FROM institucion_educativa WHERE codigo_institucion = '$codigo'");
            if ($check->rowCount() > 0) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Código duplicado",
                    "Texto"  => "El código de institución ya se encuentra registrado.",
                    "Tipo"   => "error"
                ]);
            }

            $guardar = $this->add_institucion_model([
                "Codigo" => $codigo,
                "Nombre" => $nombre,
                "Tipo"   => $tipo,
                "Estado" => $estado
            ]);

            if ($guardar->rowCount() == 1) {
                return json_encode([
                    "Alerta" => "recargar",
                    "Titulo" => "Institución registrada",
                    "Texto"  => "La Institución Educativa se registró exitosamente.",
                    "Tipo"   => "success"
                ]);
            }
            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error",
                "Texto"  => "No se pudo registrar la institución.",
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

    public function update_institucion_controller() {
        try {
            $id     = self::clean_string($_POST['id_institucion_up'] ?? '');
            $codigo = self::clean_string($_POST['codigo_institucion_up'] ?? '');
            $nombre = self::clean_string($_POST['nombre_institucion_up'] ?? '');
            $tipo   = self::clean_string($_POST['tipo_institucion_up'] ?? 'Pública');
            $estado = self::clean_string($_POST['estado_up'] ?? 'Activo');

            if ($id === "" || $codigo === "" || $nombre === "") {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Campos vacíos",
                    "Texto"  => "Complete todos los campos obligatorios.",
                    "Tipo"   => "warning"
                ]);
            }

            $this->update_institucion_model([
                "ID"     => (int)$id,
                "Codigo" => $codigo,
                "Nombre" => $nombre,
                "Tipo"   => $tipo,
                "Estado" => $estado
            ]);

            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "Actualizada",
                "Texto"  => "Institución Educativa actualizada correctamente.",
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

    public function change_status_institucion_controller() {
        try {
            $id     = self::clean_string($_POST['id_institucion_status'] ?? '');
            $actual = self::clean_string($_POST['estado_actual'] ?? 'Activo');
            $nuevo  = ($actual === 'Activo') ? 'Inactivo' : 'Activo';

            $this->change_status_institucion_model((int)$id, $nuevo);
            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "Estado actualizado",
                "Texto"  => "La institución ahora está " . $nuevo . ".",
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

    public function lista_institucion_controller() {
        $tabla = "";
        try {
            $datos = $this->data_institucion_model("All", 0);
            if ($datos->rowCount() > 0) {
                foreach ($datos->fetchAll(PDO::FETCH_ASSOC) as $rows) {
                    $esActivo  = ($rows['estado'] === 'Activo');
                    $badge     = $esActivo ? 'bg-success' : 'bg-secondary';
                    $btnEstado = $esActivo ? 'btn-accion-activo' : 'btn-accion-inactivo';
                    $iconoEst  = $esActivo ? 'mdi-toggle-switch' : 'mdi-toggle-switch-off';

                    $idInst  = (int)$rows['id_institucion'];
                    $codInst = htmlspecialchars($rows['codigo_institucion'] ?? '', ENT_QUOTES, 'UTF-8');
                    $nomInst = htmlspecialchars($rows['nombre_institucion'] ?? '', ENT_QUOTES, 'UTF-8');
                    $tipInst = htmlspecialchars($rows['tipo_institucion'] ?? 'Pública', ENT_QUOTES, 'UTF-8');
                    $estInst = htmlspecialchars($rows['estado'] ?? 'Activo', ENT_QUOTES, 'UTF-8');
                    $appUrl  = defined('APP_URL') ? APP_URL : '';

                    $tabla .= '
                    <tr>
                        <td class="font-weight-bold text-dark">' . $idInst . '</td>
                        <td><span class="badge badge-light border text-dark font-weight-bold">' . $codInst . '</span></td>
                        <td class="font-weight-bold text-dark">' . $nomInst . '</td>
                        <td>' . $tipInst . '</td>
                        <td class="text-center"><span class="badge ' . $badge . ' text-white px-2 py-1">' . $estInst . '</span></td>
                        <td class="text-center">
                            <div class="acciones-grupo">
                                <button type="button" class="btn btn-accion-ver"
                                        data-id="' . $idInst . '"
                                        data-codigo="' . $codInst . '"
                                        data-nombre="' . $nomInst . '"
                                        data-tipo="' . $tipInst . '"
                                        data-estado="' . $estInst . '"
                                        data-toggle="modal" data-target="#ModalConsultaInstitucion"
                                        onclick="cargarDatosConsultaInst(this)" title="Visualizar">
                                    <i class="mdi mdi-eye"></i>
                                </button>
                                <button type="button" class="btn btn-accion-editar"
                                        data-id="' . $idInst . '"
                                        data-codigo="' . $codInst . '"
                                        data-nombre="' . $nomInst . '"
                                        data-tipo="' . $tipInst . '"
                                        data-estado="' . $estInst . '"
                                        data-toggle="modal" data-target="#ModalModificarInstitucion"
                                        onclick="cargarDatosUpdateInst(this)" title="Modificar">
                                    <i class="mdi mdi-pencil"></i>
                                </button>
                                <form class="FormularioAjax d-inline" action="' . $appUrl . 'router/requestInstitucion.php" method="POST" data-form="update">
                                    <input type="hidden" name="cambiarEstadoInstitucion" value="1">
                                    <input type="hidden" name="id_institucion_status" value="' . $idInst . '">
                                    <input type="hidden" name="estado_actual" value="' . $estInst . '">
                                    <button type="submit" class="btn btn-accion-estado ' . $btnEstado . '" title="Activar / Desactivar">
                                        <i class="mdi ' . $iconoEst . '"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>';
                }
            } else {
                $tabla .= '<tr><td colspan="6" class="text-center text-muted py-4">No hay instituciones educativas registradas</td></tr>';
            }
        } catch (Throwable $e) {
            $tabla .= '<tr><td colspan="6" class="text-center text-danger py-4">Error al cargar instituciones: ' . htmlspecialchars($e->getMessage()) . '</td></tr>';
        }
        return $tabla;
    }
}