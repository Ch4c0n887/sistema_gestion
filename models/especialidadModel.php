<?php
if (!class_exists('mainModel')) {
    if (file_exists("./models/mainModel.php")) require_once "./models/mainModel.php";
    elseif (file_exists("../models/mainModel.php")) require_once "../models/mainModel.php";
    elseif (file_exists(__DIR__ . "/mainModel.php")) require_once __DIR__ . "/mainModel.php";
}

class especialidadModel extends mainModel {

    public static function add_especialidad_model($datos) {
        $pdo = self::conectar();
        $sql = $pdo->prepare("
            INSERT INTO especialidad (codigo, descripcion, id_area_conocimiento, estado)
            VALUES (:Codigo, :Descripcion, :IdAreaConocimiento, :Estado)
        ");
        $sql->bindParam(":Codigo", $datos['Codigo']);
        $sql->bindParam(":Descripcion", $datos['Descripcion']);
        $sql->bindParam(":IdAreaConocimiento", $datos['IdAreaConocimiento']);
        $sql->bindParam(":Estado", $datos['Estado']);
        $sql->execute();
        self::guardar_codigo_autoincremental($pdo, "especialidad", "codigo", "codigo_especialidad", $pdo->lastInsertId());
        return $sql;
    }

    public static function update_especialidad_model($datos) {
        $sql = self::conectar()->prepare("
            UPDATE especialidad
            SET descripcion = :Descripcion,
                id_area_conocimiento = :IdAreaConocimiento,
                estado = :Estado
            WHERE codigo_especialidad = :ID
        ");
        $sql->bindParam(":Descripcion", $datos['Descripcion']);
        $sql->bindParam(":IdAreaConocimiento", $datos['IdAreaConocimiento']);
        $sql->bindParam(":Estado", $datos['Estado']);
        $sql->bindParam(":ID", $datos['ID']);
        $sql->execute();
        return $sql;
    }

    public static function change_status_especialidad_model($id, $nuevo) {
        $sql = self::conectar()->prepare("UPDATE especialidad SET estado = :Estado WHERE codigo_especialidad = :ID");
        $sql->bindParam(":Estado", $nuevo);
        $sql->bindParam(":ID", $id);
        $sql->execute();
        return $sql;
    }
}