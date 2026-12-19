<?php
if (isset($peticionAjax) && $peticionAjax) {
    require_once "../models/estadoModel.php";
} else {
    require_once "./models/estadoModel.php";
}

class estadoController extends estadoModel {

    public function add_estado_controller() {
        try {
            $codigo = mainModel::clean_string($_POST['codigo_estado'] ?? '');
            $nombre = trim(mainModel::clean_string($_POST['nombre_estado'] ?? ''));
            $estado = mainModel::clean_string($_POST['estado'] ?? 'Activo');

            if ($nombre === "") {
                return json_encode(["Alerta" => "simple", "Titulo" => "Campos vacíos", "Texto" => "Indique el nombre del estado.", "Tipo" => "warning"], JSON_UNESCAPED_UNICODE);
            }
            if (!in_array($estado, ['Activo', 'Inactivo'], true)) {
                $estado = 'Activo';
            }

            $chk = mainModel::conectar()->prepare("SELECT id_estado FROM estado WHERE LOWER(TRIM(nombre_estado)) = LOWER(TRIM(:Nombre)) LIMIT 1");
            $chk->execute([":Nombre" => $nombre]);
            if ($chk->fetchColumn()) {
                return json_encode(["Alerta" => "simple", "Titulo" => "Estado duplicado", "Texto" => "Ya existe un estado registrado con ese nombre.", "Tipo" => "warning"], JSON_UNESCAPED_UNICODE);
            }

            $guardar = estadoModel::add_estado_model([
                "Codigo" => $codigo,
                "Nombre" => $nombre,
                "Estado" => $estado
            ]);

            if ($guardar->rowCount() == 1) {
                return json_encode(["Alerta" => "recargar", "Titulo" => "Estado registrado", "Texto" => "El Estado se registró correctamente.", "Tipo" => "success"], JSON_UNESCAPED_UNICODE);
            }
            return json_encode(["Alerta" => "simple", "Titulo" => "Error", "Texto" => "No se pudo registrar el Estado.", "Tipo" => "error"], JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            return json_encode(["Alerta" => "simple", "Titulo" => "Error de servidor", "Texto" => "Detalle: " . $e->getMessage(), "Tipo" => "error"], JSON_UNESCAPED_UNICODE);
        }
    }

    public function update_estado_controller() {
        try {
            $id     = (int)mainModel::clean_string($_POST['id_estado_up'] ?? '0');
            $codigo = '';
            $nombre = trim(mainModel::clean_string($_POST['nombre_estado_up'] ?? ''));
            $estado = mainModel::clean_string($_POST['estado_up'] ?? 'Activo');

            if ($id <= 0 || $nombre === "") {
                return json_encode(["Alerta" => "simple", "Titulo" => "Campos vacíos", "Texto" => "Indique el nombre del estado.", "Tipo" => "warning"], JSON_UNESCAPED_UNICODE);
            }
            if (!in_array($estado, ['Activo', 'Inactivo'], true)) {
                $estado = 'Activo';
            }

            $chk = mainModel::conectar()->prepare("SELECT id_estado FROM estado WHERE LOWER(TRIM(nombre_estado)) = LOWER(TRIM(:Nombre)) AND id_estado <> :ID LIMIT 1");
            $chk->execute([":Nombre" => $nombre, ":ID" => $id]);
            if ($chk->fetchColumn()) {
                return json_encode(["Alerta" => "simple", "Titulo" => "Estado duplicado", "Texto" => "Ya existe otro estado registrado con ese nombre.", "Tipo" => "warning"], JSON_UNESCAPED_UNICODE);
            }

            $actualizar = estadoModel::update_estado_model([
                "ID"     => $id,
                "Codigo" => $codigo,
                "Nombre" => $nombre,
                "Estado" => $estado
            ]);

            if ($actualizar->rowCount() >= 0) {
                return json_encode(["Alerta" => "recargar", "Titulo" => "Actualizado", "Texto" => "Datos del Estado actualizados.", "Tipo" => "success"], JSON_UNESCAPED_UNICODE);
            }
            return json_encode(["Alerta" => "simple", "Titulo" => "Error", "Texto" => "No se pudo actualizar.", "Tipo" => "error"], JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            return json_encode(["Alerta" => "simple", "Titulo" => "Error de servidor", "Texto" => "Detalle: " . $e->getMessage(), "Tipo" => "error"], JSON_UNESCAPED_UNICODE);
        }
    }

    public function change_status_estado_controller() {
        try {
            $id     = (int)mainModel::clean_string($_POST['id_estado_status'] ?? '0');
            $actual = mainModel::clean_string($_POST['estado_actual'] ?? 'Activo');
            if ($id <= 0) {
                return json_encode(["Alerta" => "simple", "Titulo" => "Datos inválidos", "Texto" => "No se pudo identificar el estado.", "Tipo" => "error"], JSON_UNESCAPED_UNICODE);
            }
            $nuevo  = ($actual == 'Activo') ? 'Inactivo' : 'Activo';

            estadoModel::change_status_estado_model($id, $nuevo);
            return json_encode(["Alerta" => "recargar", "Titulo" => "Estado cambiado", "Texto" => "Ahora se encuentra " . $nuevo . ".", "Tipo" => "success"], JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            return json_encode(["Alerta" => "simple", "Titulo" => "Error", "Texto" => "No se pudo cambiar el estado.", "Tipo" => "error"], JSON_UNESCAPED_UNICODE);
        }
    }

    public function lista_estado_controller() {
        $datos = estadoModel::data_estado_model("All", 0);
        $tabla = "";
        if ($datos->rowCount() > 0) {
            foreach ($datos->fetchAll(PDO::FETCH_ASSOC) as $rows) {
                $esActivo  = ($rows['estado'] == 'Activo');
                $badge     = $esActivo ? 'bg-success' : 'bg-secondary';
                $btnEstado = $esActivo ? 'btn-accion-activo' : 'btn-accion-inactivo';
                $iconoEst  = $esActivo ? 'mdi-toggle-switch' : 'mdi-toggle-switch-off';
                $json      = htmlspecialchars(json_encode([
                    'id_estado' => $rows['id_estado'],
                    'nombre_estado' => $rows['nombre_estado'],
                    'estado' => $rows['estado']
                ], JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');

                $tabla .= '
                <tr>
                    <td class="font-weight-bold text-dark">' . htmlspecialchars($rows['nombre_estado'], ENT_QUOTES, 'UTF-8') . '</td>
                    <td class="text-center"><span class="badge ' . $badge . ' text-white px-2 py-1">' . $rows['estado'] . '</span></td>
                    <td class="text-center">
                        <div class="acciones-grupo">
                            <button type="button" class="btn btn-accion-ver" data-estado="' . $json . '" data-toggle="modal" data-target="#ModalConsultaEstado" onclick="cargarDatosConsultaEstado(this)" title="Visualizar">
                                <i class="mdi mdi-eye"></i>
                            </button>
                            <button type="button" class="btn btn-accion-editar" data-estado="' . $json . '" data-toggle="modal" data-target="#ModalModificarEstado" onclick="cargarDatosUpdateEstado(this)" title="Modificar">
                                <i class="mdi mdi-pencil"></i>
                            </button>
                            <form class="FormularioAjax d-inline" action="' . APP_URL . 'router/requestEstado.php" method="POST" data-form="update">
                                <input type="hidden" name="cambiarEstadoGeo" value="1">
                                <input type="hidden" name="id_estado_status" value="' . $rows['id_estado'] . '">
                                <input type="hidden" name="estado_actual" value="' . $rows['estado'] . '">
                                <button type="submit" class="btn btn-accion-estado ' . $btnEstado . '" title="Activar / Desactivar">
                                    <i class="mdi ' . $iconoEst . '"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>';
            }
        } else {
            $tabla .= '<tr><td colspan="3" class="text-center text-muted py-4">No hay estados registrados</td></tr>';
        }
        return $tabla;
    }
}