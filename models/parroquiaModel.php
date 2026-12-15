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

class parroquiaModel extends mainModel {

    public function add_parroquia_model($datos) {
        $pdo = self::conectar();
        $sql = $pdo->prepare("
            INSERT INTO parroquia (codigo_parroquia, nombre_parroquia, id_municipio, estado) 
            VALUES (:Codigo, :Nombre, :IdMunicipio, :Estado)
        ");
        $sql->bindParam(":Codigo", $datos['Codigo']);
        $sql->bindParam(":Nombre", $datos['Nombre']);
        $sql->bindParam(":IdMunicipio", $datos['IdMunicipio']);
        $sql->bindParam(":Estado", $datos['Estado']);
        $sql->execute();
        self::guardar_codigo_autoincremental($pdo, "parroquia", "codigo_parroquia", "id_parroquia", $pdo->lastInsertId());
        return $sql;
    }

    public function data_parroquia_model($tipo, $id) {
        if ($tipo == "Unique") {
            $sql = self::conectar()->prepare("SELECT * FROM parroquia WHERE id_parroquia = :ID");
            $sql->bindParam(":ID", $id);
        } elseif ($tipo == "Active") {
            $sql = self::conectar()->prepare("
                SELECT p.*, m.nombre_municipio, m.id_estado, e.nombre_estado
                FROM parroquia p
                INNER JOIN municipio m ON p.id_municipio = m.id_municipio
                INNER JOIN estado e ON m.id_estado = e.id_estado
                WHERE p.estado = 'Activo' AND m.estado = 'Activo' AND e.estado = 'Activo'
                ORDER BY p.nombre_parroquia ASC
            ");
        } else {
            $sql = self::conectar()->prepare("
                SELECT p.*, m.nombre_municipio, m.id_estado, e.nombre_estado,
                       m.estado AS estado_municipio, e.estado AS estado_entidad
                FROM parroquia p
                LEFT JOIN municipio m ON p.id_municipio = m.id_municipio
                LEFT JOIN estado e ON m.id_estado = e.id_estado
                ORDER BY p.id_parroquia DESC
            ");
        }
        $sql->execute();
        return $sql;
    }

    public function update_parroquia_model($datos) {
        $sql = self::conectar()->prepare("
            UPDATE parroquia 
            SET nombre_parroquia = :Nombre,
                id_municipio = :IdMunicipio, 
                estado = :Estado 
            WHERE id_parroquia = :ID
        ");
        $sql->bindParam(":Nombre", $datos['Nombre']);
        $sql->bindParam(":IdMunicipio", $datos['IdMunicipio']);
        $sql->bindParam(":Estado", $datos['Estado']);
        $sql->bindParam(":ID", $datos['ID']);
        $sql->execute();
        return $sql;
    }

    public function change_status_parroquia_model($id, $nuevo_estado) {
        $sql = self::conectar()->prepare("UPDATE parroquia SET estado = :Estado WHERE id_parroquia = :ID");
        $sql->bindParam(":Estado", $nuevo_estado);
        $sql->bindParam(":ID", $id);
        $sql->execute();
        return $sql;
    }

    public function estados_activos_parroquia_model() {
        $sql = self::conectar()->prepare("SELECT * FROM estado WHERE estado = 'Activo' ORDER BY nombre_estado ASC");
        $sql->execute();
        return $sql;
    }

    public function municipios_activos_parroquia_model() {
        $sql = self::conectar()->prepare("
            SELECT m.id_municipio, m.codigo_municipio, m.nombre_municipio, m.id_estado, e.nombre_estado
            FROM municipio m
            INNER JOIN estado e ON m.id_estado = e.id_estado
            WHERE m.estado = 'Activo' AND e.estado = 'Activo'
            ORDER BY m.nombre_municipio ASC
        ");
        $sql->execute();
        return $sql;
    }
}