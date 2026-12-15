<?php
if (!class_exists('mainModel')) {
    if (isset($peticionAjax) && $peticionAjax) {
        require_once "../models/mainModel.php";
    } else {
        require_once "./models/mainModel.php";
    }
}

class municipioModel extends mainModel {

    public static function add_municipio_model($datos) {
        $pdo = mainModel::conectar();
        $sql = $pdo->prepare("
            INSERT INTO municipio (codigo_municipio, nombre_municipio, id_estado, estado) 
            VALUES (:Codigo, :Nombre, :IdEstado, :Estado)
        ");
        $sql->bindParam(":Codigo", $datos['Codigo']);
        $sql->bindParam(":Nombre", $datos['Nombre']);
        $sql->bindParam(":IdEstado", $datos['IdEstado'], PDO::PARAM_INT);
        $sql->bindParam(":Estado", $datos['Estado']);
        $sql->execute();
        self::guardar_codigo_autoincremental($pdo, "municipio", "codigo_municipio", "id_municipio", $pdo->lastInsertId());
        return $sql;
    }

    public static function data_municipio_model($tipo, $id) {
        if ($tipo == "Active") {
            $sql = mainModel::conectar()->prepare("
                SELECT m.*, e.nombre_estado 
                FROM municipio m 
                INNER JOIN estado e ON m.id_estado = e.id_estado 
                WHERE m.estado = 'Activo' AND e.estado = 'Activo'
                ORDER BY m.nombre_municipio ASC
            ");
        } else {
            $sql = mainModel::conectar()->prepare("
                SELECT m.*, e.nombre_estado, e.estado AS estado_padre
                FROM municipio m 
                LEFT JOIN estado e ON m.id_estado = e.id_estado 
                ORDER BY m.id_municipio DESC
            ");
        }
        $sql->execute();
        return $sql;
    }

    public static function update_municipio_model($datos) {
        $sql = mainModel::conectar()->prepare("
            UPDATE municipio 
            SET nombre_municipio = :Nombre,
                id_estado = :IdEstado, 
                estado = :Estado 
            WHERE id_municipio = :ID
        ");
        $sql->bindParam(":Nombre", $datos['Nombre']);
        $sql->bindParam(":IdEstado", $datos['IdEstado'], PDO::PARAM_INT);
        $sql->bindParam(":Estado", $datos['Estado']);
        $sql->bindParam(":ID", $datos['ID'], PDO::PARAM_INT);
        $sql->execute();
        return $sql;
    }

    public static function change_status_municipio_model($id, $nuevo_estado) {
        $sql = mainModel::conectar()->prepare("UPDATE municipio SET estado = :Estado WHERE id_municipio = :ID");
        $sql->bindParam(":Estado", $nuevo_estado);
        $sql->bindParam(":ID", $id, PDO::PARAM_INT);
        $sql->execute();
        return $sql;
    }
}