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

class gradoInstruccionModel extends mainModel {

    public function add_grado_model($datos) {
        $sql = self::conectar()->prepare("
            INSERT INTO grado_instruccion (codigo_grado, nombre_grado, nivel_orden, estado) 
            VALUES (:Codigo, :Nombre, :Orden, :Estado)
        ");
        $sql->bindParam(":Codigo", $datos['Codigo']);
        $sql->bindParam(":Nombre", $datos['Nombre']);
        $sql->bindParam(":Orden", $datos['Orden']);
        $sql->bindParam(":Estado", $datos['Estado']);
        $sql->execute();
        return $sql;
    }

    public function data_grado_model($tipo, $id) {
        if ($tipo == "Unique") {
            $sql = self::conectar()->prepare("SELECT * FROM grado_instruccion WHERE id_grado = :ID");
            $sql->bindParam(":ID", $id);
        } elseif ($tipo == "Active") {
            $sql = self::conectar()->prepare("SELECT * FROM grado_instruccion WHERE estado = 'Activo' ORDER BY nivel_orden ASC, id_grado ASC");
        } else {
            $sql = self::conectar()->prepare("SELECT * FROM grado_instruccion ORDER BY nivel_orden ASC, id_grado ASC");
        }
        $sql->execute();
        return $sql;
    }

    public function update_grado_model($datos) {
        $sql = self::conectar()->prepare("
            UPDATE grado_instruccion 
            SET codigo_grado = :Codigo, 
                nombre_grado = :Nombre, 
                nivel_orden = :Orden, 
                estado = :Estado 
            WHERE id_grado = :ID
        ");
        $sql->bindParam(":Codigo", $datos['Codigo']);
        $sql->bindParam(":Nombre", $datos['Nombre']);
        $sql->bindParam(":Orden", $datos['Orden']);
        $sql->bindParam(":Estado", $datos['Estado']);
        $sql->bindParam(":ID", $datos['ID']);
        $sql->execute();
        return $sql;
    }

    public function change_status_grado_model($id, $nuevo_estado) {
        $sql = self::conectar()->prepare("UPDATE grado_instruccion SET estado = :Estado WHERE id_grado = :ID");
        $sql->bindParam(":Estado", $nuevo_estado);
        $sql->bindParam(":ID", $id);
        $sql->execute();
        return $sql;
    }
}