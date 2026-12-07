<?php
if (!class_exists('mainModel')) {
    if (file_exists("./models/mainModel.php")) {
        require_once "./models/mainModel.php";
    } elseif (file_exists("../models/mainModel.php")) {
        require_once "../models/mainModel.php";
    } elseif (file_exists(__DIR__ . "/mainModel.php")) {
        require_once __DIR__ . "/mainModel.php";
    }
}

class institucionModel extends mainModel {

    public function add_institucion_model($datos) {
        $sql = self::conectar()->prepare("
            INSERT INTO institucion_educativa (codigo_institucion, nombre_institucion, tipo_institucion, estado) 
            VALUES (:Codigo, :Nombre, :Tipo, :Estado)
        ");
        $sql->bindParam(":Codigo", $datos['Codigo']);
        $sql->bindParam(":Nombre", $datos['Nombre']);
        $sql->bindParam(":Tipo", $datos['Tipo']);
        $sql->bindParam(":Estado", $datos['Estado']);
        $sql->execute();
        return $sql;
    }

    public function data_institucion_model($tipo, $id) {
        if ($tipo == "Unique") {
            $sql = self::conectar()->prepare("SELECT * FROM institucion_educativa WHERE id_institucion = :ID");
            $sql->bindParam(":ID", $id);
        } elseif ($tipo == "Active") {
            $sql = self::conectar()->prepare("SELECT * FROM institucion_educativa WHERE estado = 'Activo' ORDER BY nombre_institucion ASC");
        } else {
            $sql = self::conectar()->prepare("SELECT * FROM institucion_educativa ORDER BY id_institucion DESC");
        }
        $sql->execute();
        return $sql;
    }

    public function update_institucion_model($datos) {
        $sql = self::conectar()->prepare("
            UPDATE institucion_educativa 
            SET codigo_institucion = :Codigo, 
                nombre_institucion = :Nombre, 
                tipo_institucion = :Tipo, 
                estado = :Estado 
            WHERE id_institucion = :ID
        ");
        $sql->bindParam(":Codigo", $datos['Codigo']);
        $sql->bindParam(":Nombre", $datos['Nombre']);
        $sql->bindParam(":Tipo", $datos['Tipo']);
        $sql->bindParam(":Estado", $datos['Estado']);
        $sql->bindParam(":ID", $datos['ID']);
        $sql->execute();
        return $sql;
    }

    public function change_status_institucion_model($id, $nuevo_estado) {
        $sql = self::conectar()->prepare("UPDATE institucion_educativa SET estado = :Estado WHERE id_institucion = :ID");
        $sql->bindParam(":Estado", $nuevo_estado);
        $sql->bindParam(":ID", $id);
        $sql->execute();
        return $sql;
    }
}