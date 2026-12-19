<?php
if (isset($peticionAjax) && $peticionAjax) {
    require_once "../models/parroquiaModel.php";
} else {
    require_once "./models/parroquiaModel.php";
}

class parroquiaController extends parroquiaModel {

    public function add_parroquia_controller() {
        try {
            $codigo       = self::clean_string($_POST['codigo_parroquia'] ?? '');
            $nombre       = self::clean_string($_POST['nombre_parroquia'] ?? '');
            $id_municipio = self::clean_string($_POST['id_municipio'] ?? '');
            $estado       = self::clean_string($_POST['estado'] ?? 'Activo');

            if ($nombre === "" || $id_municipio === "") {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Campos incompletos",
                    "Texto"  => "Por favor, seleccione el Estado, el Municipio y complete todos los campos obligatorios.",
                    "Tipo"   => "warning"
                ]);
            }

            $chkPar = self::conectar()->prepare("SELECT id_parroquia FROM parroquia WHERE LOWER(TRIM(nombre_parroquia)) = LOWER(TRIM(:Nombre)) AND id_municipio = :IdMun LIMIT 1");
            $chkPar->execute([":Nombre" => $nombre, ":IdMun" => (int)$id_municipio]);
            if ($chkPar->fetchColumn()) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Parroquia duplicada",
                    "Texto"  => "Ya existe una parroquia con ese nombre en el Municipio seleccionado.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }

            $guardar = $this->add_parroquia_model([
                "Codigo"      => $codigo,
                "Nombre"      => $nombre,
                "IdMunicipio" => (int)$id_municipio,
                "Estado"      => $estado
            ]);

            if ($guardar->rowCount() == 1) {
                return json_encode([
                    "Alerta" => "recargar",
                    "Titulo" => "Parroquia registrada",
                    "Texto"  => "La parroquia fue registrada exitosamente en el sistema.",
                    "Tipo"   => "success"
                ]);
            }

            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Ocurrió un error",
                "Texto"  => "No se pudo registrar la parroquia.",
                "Tipo"   => "error"
            ]);
        } catch (Throwable $e) {
            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error de servidor",
                "Texto"  => "No se pudo procesar la solicitud: " . $e->getMessage(),
                "Tipo"   => "error"
            ]);
        }
    }

    public function update_parroquia_controller() {
        try {
            $id           = self::clean_string($_POST['id_parroquia_up'] ?? '');
            $codigo       = '';
            $nombre       = self::clean_string($_POST['nombre_parroquia_up'] ?? '');
            $id_municipio = self::clean_string($_POST['id_municipio_up'] ?? '');
            $estado       = self::clean_string($_POST['estado_up'] ?? 'Activo');

            if ($id === "" || $nombre === "" || $id_municipio === "") {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Campos vacíos",
                    "Texto"  => "Complete todos los campos requeridos para actualizar.",
                    "Tipo"   => "warning"
                ]);
            }

            $chkParUp = self::conectar()->prepare("SELECT id_parroquia FROM parroquia WHERE LOWER(TRIM(nombre_parroquia)) = LOWER(TRIM(:Nombre)) AND id_municipio = :IdMun AND id_parroquia <> :ID LIMIT 1");
            $chkParUp->execute([":Nombre" => $nombre, ":IdMun" => (int)$id_municipio, ":ID" => (int)$id]);
            if ($chkParUp->fetchColumn()) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Parroquia duplicada",
                    "Texto"  => "Ya existe otra parroquia con ese nombre en el Municipio seleccionado.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }

            $this->update_parroquia_model([
                "ID"          => (int)$id,
                "Codigo"      => $codigo,
                "Nombre"      => $nombre,
                "IdMunicipio" => (int)$id_municipio,
                "Estado"      => $estado
            ]);

            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "Datos actualizados",
                "Texto"  => "Los datos de la parroquia se actualizaron correctamente.",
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

    public function change_status_parroquia_controller() {
        try {
            $id     = self::clean_string($_POST['id_parroquia_status'] ?? '');
            $actual = self::clean_string($_POST['estado_actual'] ?? 'Activo');
            $nuevo  = ($actual === 'Activo') ? 'Inactivo' : 'Activo';

            $this->change_status_parroquia_model((int)$id, $nuevo);

            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "Estado actualizado",
                "Texto"  => "El estado de la parroquia cambió a " . $nuevo . ".",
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

    public function lista_parroquia_controller() {
        $tabla = "";
        try {
            $datos = $this->data_parroquia_model("All", 0);
            if ($datos->rowCount() > 0) {
                $registros = $datos->fetchAll(PDO::FETCH_ASSOC);
                foreach ($registros as $rows) {
                    // Si el Municipio o Estado padre están inactivos, se muestra como Inactivo por cascada
                    $padreActivo = (($rows['estado_municipio'] ?? 'Activo') === 'Activo') && (($rows['estado_entidad'] ?? 'Activo') === 'Activo');
                    $estadoReal  = ($rows['estado'] === 'Activo' && $padreActivo) ? 'Activo' : 'Inactivo';
                    $esActivo    = ($estadoReal === 'Activo');

                    $badge     = $esActivo ? 'bg-success' : 'bg-secondary';
                    $btnEstado = $esActivo ? 'btn-accion-activo' : 'btn-accion-inactivo';
                    $iconoEst  = $esActivo ? 'mdi-toggle-switch' : 'mdi-toggle-switch-off';

                    $idPar      = (int)$rows['id_parroquia'];
                    $nomPar     = htmlspecialchars($rows['nombre_parroquia'] ?? '', ENT_QUOTES, 'UTF-8');
                    $idMun      = (int)($rows['id_municipio'] ?? 0);
                    $idEst      = (int)($rows['id_estado'] ?? 0);
                    $nomMun     = htmlspecialchars($rows['nombre_municipio'] ?? 'Sin municipio', ENT_QUOTES, 'UTF-8');
                    $nomEst     = htmlspecialchars($rows['nombre_estado'] ?? 'Sin estado', ENT_QUOTES, 'UTF-8');
                    $estPropio  = htmlspecialchars($rows['estado'] ?? 'Activo', ENT_QUOTES, 'UTF-8');
                    $appUrl     = defined('APP_URL') ? APP_URL : '';

                    $tabla .= '
                    <tr>
                        <td class="font-weight-bold text-dark">' . $nomPar . '</td>
                        <td>
                            <span class="text-dark font-weight-bold">' . $nomMun . '</span>
                            <br><small class="text-muted">Estado: ' . $nomEst . '</small>
                        </td>
                        <td class="text-center">
                            <span class="badge ' . $badge . ' text-white px-2 py-1">' . $estadoReal . '</span>
                        </td>
                        <td class="text-center">
                            <div class="acciones-grupo">
                                <button type="button" class="btn btn-accion-ver"
                                        data-id="' . $idPar . '"
                                        data-nombre="' . $nomPar . '"
                                        data-municipio="' . $nomMun . '"
                                        data-estadonom="' . $nomEst . '"
                                        data-estado="' . $estadoReal . '"
                                        data-toggle="modal" data-target="#ModalConsultaParroquia"
                                        onclick="cargarDatosConsultaParroquia(this)" title="Visualizar">
                                    <i class="mdi mdi-eye"></i>
                                </button>
                                <button type="button" class="btn btn-accion-editar"
                                        data-id="' . $idPar . '"
                                        data-nombre="' . $nomPar . '"
                                        data-municipioid="' . $idMun . '"
                                        data-estadoid="' . $idEst . '"
                                        data-estado="' . $estPropio . '"
                                        data-toggle="modal" data-target="#ModalModificarParroquia"
                                        onclick="cargarDatosUpdateParroquia(this)" title="Modificar">
                                    <i class="mdi mdi-pencil"></i>
                                </button>
                                <form class="FormularioAjax d-inline" action="' . $appUrl . 'router/requestParroquia.php" method="POST" data-form="update">
                                    <input type="hidden" name="cambiarEstadoParroquia" value="1">
                                    <input type="hidden" name="id_parroquia_status" value="' . $idPar . '">
                                    <input type="hidden" name="estado_actual" value="' . $estPropio . '">
                                    <button type="submit" class="btn btn-accion-estado ' . $btnEstado . '" title="Activar / Desactivar">
                                        <i class="mdi ' . $iconoEst . '"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>';
                }
            } else {
                $tabla .= '<tr><td colspan="4" class="text-center text-muted py-4">No hay parroquias registradas</td></tr>';
            }
        } catch (Throwable $e) {
            $tabla .= '<tr><td colspan="4" class="text-center text-danger py-4">Error al cargar parroquias: ' . htmlspecialchars($e->getMessage()) . '</td></tr>';
        }
        return $tabla;
    }
}