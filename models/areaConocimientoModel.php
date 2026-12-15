<?php
if (!class_exists('mainModel')) {
    if (file_exists("./models/mainModel.php")) require_once "./models/mainModel.php";
    elseif (file_exists("../models/mainModel.php")) require_once "../models/mainModel.php";
    elseif (file_exists(__DIR__ . "/mainModel.php")) require_once __DIR__ . "/mainModel.php";
}

class areaConocimientoModel extends mainModel {

    public static function add_area_conocimiento_model($datos) {
        $pdo = self::conectar();
        $sql = $pdo->prepare("
            INSERT INTO area_conocimiento (codigo_area_conocimiento, nombre_area_conocimiento, descripcion, estado)
            VALUES (:Codigo, :Nombre, :Descripcion, :Estado)
        ");
        $sql->bindParam(":Codigo", $datos['Codigo']);
        $sql->bindParam(":Nombre", $datos['Nombre']);
        $sql->bindParam(":Descripcion", $datos['Descripcion']);
        $sql->bindParam(":Estado", $datos['Estado']);
        $sql->execute();
        self::guardar_codigo_autoincremental($pdo, "area_conocimiento", "codigo_area_conocimiento", "id_area_conocimiento", $pdo->lastInsertId());
        return $sql;
    }

    public static function data_area_conocimiento_model($tipo, $id) {
        if ($tipo == "Active") {
            $sql = self::conectar()->prepare("SELECT * FROM area_conocimiento WHERE estado = 'Activo' ORDER BY nombre_area_conocimiento ASC");
        } else {
            $sql = self::conectar()->prepare("SELECT * FROM area_conocimiento ORDER BY id_area_conocimiento DESC");
        }
        $sql->execute();
        return $sql;
    }

    public static function update_area_conocimiento_model($datos) {
        $sql = self::conectar()->prepare("
            UPDATE area_conocimiento
            SET nombre_area_conocimiento = :Nombre,
                descripcion = :Descripcion,
                estado = :Estado
            WHERE id_area_conocimiento = :ID
        ");
        $sql->bindParam(":Nombre", $datos['Nombre']);
        $sql->bindParam(":Descripcion", $datos['Descripcion']);
        $sql->bindParam(":Estado", $datos['Estado']);
        $sql->bindParam(":ID", $datos['ID']);
        $sql->execute();
        return $sql;
    }

    public static function change_status_area_conocimiento_model($id, $nuevo) {
        $sql = self::conectar()->prepare("UPDATE area_conocimiento SET estado = :Estado WHERE id_area_conocimiento = :ID");
        $sql->bindParam(":Estado", $nuevo);
        $sql->bindParam(":ID", $id);
        $sql->execute();
        return $sql;
    }
}