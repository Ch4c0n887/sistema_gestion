<?php
require_once "mainModel.php";

class estadoModel extends mainModel {

    protected static function add_estado_model($datos) {
        $pdo = mainModel::conectar();
        $sql = $pdo->prepare("INSERT INTO estado (codigo_estado, nombre_estado, estado) VALUES (:Codigo, :Nombre, :Estado)");
        $sql->bindParam(":Codigo", $datos['Codigo']);
        $sql->bindParam(":Nombre", $datos['Nombre']);
        $sql->bindParam(":Estado", $datos['Estado']);
        $sql->execute();
        self::guardar_codigo_autoincremental($pdo, "estado", "codigo_estado", "id_estado", $pdo->lastInsertId());
        return $sql;
    }

    public static function data_estado_model($tipo, $id) {
        if ($tipo == "Unique") {
            $sql = mainModel::conectar()->prepare("SELECT * FROM estado WHERE id_estado = :ID");
            $sql->bindParam(":ID", $id);
        } elseif ($tipo == "Active") {
            $sql = mainModel::conectar()->prepare("SELECT * FROM estado WHERE estado = 'Activo' ORDER BY nombre_estado ASC");
        } else {
            $sql = mainModel::conectar()->prepare("SELECT * FROM estado ORDER BY id_estado DESC");
        }
        $sql->execute();
        return $sql;
    }

    protected static function update_estado_model($datos) {
        $sql = mainModel::conectar()->prepare("UPDATE estado SET nombre_estado = :Nombre, estado = :Estado WHERE id_estado = :ID");
        $sql->bindParam(":Nombre", $datos['Nombre']);
        $sql->bindParam(":Estado", $datos['Estado']);
        $sql->bindParam(":ID", $datos['ID']);
        $sql->execute();
        return $sql;
    }

    protected static function change_status_estado_model($id, $nuevo_estado) {
        $sql = mainModel::conectar()->prepare("UPDATE estado SET estado = :Estado WHERE id_estado = :ID");
        $sql->bindParam(":Estado", $nuevo_estado);
        $sql->bindParam(":ID", $id);
        $sql->execute();
        return $sql;
    }
}