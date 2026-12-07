<?php
if ($peticionAjax) {
    require_once "../models/estadoModel.php";
} else {
    require_once "./models/estadoModel.php";
}

class estadoController extends estadoModel {

    public function add_estado_controller() {
        $codigo = mainModel::clean_string($_POST['codigo_estado'] ?? '');
        $nombre = mainModel::clean_string($_POST['nombre_estado'] ?? '');
        $estado = mainModel::clean_string($_POST['estado'] ?? 'Activo');

        if ($codigo == "" || $nombre == "") {
            return json_encode(["Alerta" => "simple", "Titulo" => "Campos vacíos", "Texto" => "Complete todos los campos obligatorios", "Tipo" => "warning"]);
        }

        $guardar = estadoModel::add_estado_model([
            "Codigo" => $codigo,
            "Nombre" => $nombre,
            "Estado" => $estado
        ]);

        if ($guardar->rowCount() == 1) {
            return json_encode(["Alerta" => "recargar", "Titulo" => "Estado registrado", "Texto" => "El Estado se registró correctamente", "Tipo" => "success"]);
        }
        return json_encode(["Alerta" => "simple", "Titulo" => "Error", "Texto" => "No se pudo registrar el Estado", "Tipo" => "error"]);
    }

    public function update_estado_controller() {
        $id     = mainModel::clean_string($_POST['id_estado_up'] ?? '');
        $codigo = mainModel::clean_string($_POST['codigo_estado_up'] ?? '');
        $nombre = mainModel::clean_string($_POST['nombre_estado_up'] ?? '');
        $estado = mainModel::clean_string($_POST['estado_up'] ?? 'Activo');

        $actualizar = estadoModel::update_estado_model([
            "ID"     => $id,
            "Codigo" => $codigo,
            "Nombre" => $nombre,
            "Estado" => $estado
        ]);

        if ($actualizar->rowCount() >= 0) {
            return json_encode(["Alerta" => "recargar", "Titulo" => "Actualizado", "Texto" => "Datos del Estado actualizados", "Tipo" => "success"]);
        }
        return json_encode(["Alerta" => "simple", "Titulo" => "Error", "Texto" => "No se pudo actualizar", "Tipo" => "error"]);
    }

    public function change_status_estado_controller() {
        $id     = mainModel::clean_string($_POST['id_estado_status'] ?? '');
        $actual = mainModel::clean_string($_POST['estado_actual'] ?? 'Activo');
        $nuevo  = ($actual == 'Activo') ? 'Inactivo' : 'Activo';

        estadoModel::change_status_estado_model($id, $nuevo);
        return json_encode(["Alerta" => "recargar", "Titulo" => "Estado cambiado", "Texto" => "Ahora se encuentra " . $nuevo, "Tipo" => "success"]);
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
                $json      = htmlspecialchars(json_encode($rows, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');

                $tabla .= '
                <tr>
                    <td class="font-weight-bold text-dark">' . $rows['id_estado'] . '</td>
                    <td><span class="badge badge-light border text-dark font-weight-bold">' . htmlspecialchars($rows['codigo_estado'], ENT_QUOTES, 'UTF-8') . '</span></td>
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
            $tabla .= '<tr><td colspan="5" class="text-center text-muted py-4">No hay estados registrados</td></tr>';
        }
        return $tabla;
    }
}