<?php
if (!class_exists('mainModel')) {
    if (file_exists("./models/mainModel.php")) require_once "./models/mainModel.php";
    elseif (file_exists("../models/mainModel.php")) require_once "../models/mainModel.php";
    elseif (file_exists(__DIR__ . "/mainModel.php")) require_once __DIR__ . "/mainModel.php";
}

class profesorModel extends mainModel {

    public static function validar_ubicacion_profesor_model($estado, $municipio, $parroquia) {
        $sql = self::conectar()->prepare("
            SELECT COUNT(*)
            FROM estado e
            INNER JOIN municipio m ON m.id_estado = e.id_estado
            INNER JOIN parroquia p ON p.id_municipio = m.id_municipio
            WHERE e.id_estado = :Estado
              AND m.id_municipio = :Municipio
              AND p.id_parroquia = :Parroquia
              AND e.estado = 'Activo'
              AND m.estado = 'Activo'
              AND p.estado = 'Activo'
        ");
        $sql->bindValue(":Estado", (int)$estado, PDO::PARAM_INT);
        $sql->bindValue(":Municipio", (int)$municipio, PDO::PARAM_INT);
        $sql->bindValue(":Parroquia", (int)$parroquia, PDO::PARAM_INT);
        $sql->execute();
        return (int)$sql->fetchColumn() === 1;
    }

    public static function asegurar_estructura_profesor() {
        try {
            $pdo = self::conectar();
            $cols = $pdo->query("SHOW COLUMNS FROM profesor")->fetchAll(PDO::FETCH_COLUMN);

            if (!in_array('edad', $cols)) {
                $pdo->exec("ALTER TABLE profesor ADD COLUMN edad INT DEFAULT NULL AFTER fecha_nacimiento");
            }
            if (!in_array('id_estado', $cols)) {
                $pdo->exec("ALTER TABLE profesor ADD COLUMN id_estado INT DEFAULT NULL AFTER correo_electronico");
            }
            if (!in_array('id_municipio', $cols)) {
                $pdo->exec("ALTER TABLE profesor ADD COLUMN id_municipio INT DEFAULT NULL AFTER id_estado");
            }
            if (!in_array('id_parroquia', $cols)) {
                $pdo->exec("ALTER TABLE profesor ADD COLUMN id_parroquia INT DEFAULT NULL AFTER id_municipio");
            }
            if (!in_array('codigo_especialidad', $cols)) {
                $pdo->exec("ALTER TABLE profesor ADD COLUMN codigo_especialidad INT DEFAULT NULL AFTER id_parroquia");
            }
            if (!in_array('estado', $cols)) {
                $pdo->exec("ALTER TABLE profesor ADD COLUMN estado VARCHAR(20) NOT NULL DEFAULT 'Activo'");
            }

            $pdo->exec("
                CREATE TABLE IF NOT EXISTS profesor_area_formacion (
                  id_asignacion INT NOT NULL AUTO_INCREMENT,
                  cedula_profesor VARCHAR(20) NOT NULL,
                  codigo_especialidad INT DEFAULT NULL,
                  codigo_area_formacion INT NOT NULL,
                  fecha_asignacion DATE DEFAULT NULL,
                  observacion VARCHAR(150) DEFAULT NULL,
                  estado VARCHAR(20) NOT NULL DEFAULT 'Activo',
                  PRIMARY KEY (id_asignacion)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci
            ");

            $colsPa = $pdo->query("SHOW COLUMNS FROM profesor_area_formacion")->fetchAll(PDO::FETCH_COLUMN);
            if (!in_array('codigo_especialidad', $colsPa)) {
                $pdo->exec("ALTER TABLE profesor_area_formacion ADD COLUMN codigo_especialidad INT DEFAULT NULL AFTER cedula_profesor");
            }
            if (!in_array('estado', $colsPa)) {
                $pdo->exec("ALTER TABLE profesor_area_formacion ADD COLUMN estado VARCHAR(20) NOT NULL DEFAULT 'Activo'");
            }
        } catch (Throwable $e) {}
    }

    // INTERFAZ 1: Guardar Profesor con Estado, Municipio, Parroquia y Especialidad
    public static function add_profesor_con_especialidad_model($datos) {
        self::asegurar_estructura_profesor();
        $pdo = self::conectar();

        $sql = $pdo->prepare("
            INSERT INTO profesor (
                cedula, nombre_profesor, apellidos, fecha_nacimiento, edad, sexo,
                lugar_nacimiento, telefono, direccion_habitacion, correo_electronico,
                id_estado, id_municipio, id_parroquia,
                codigo_especialidad, codigo_area_formacion, estado
            ) VALUES (
                :Cedula, :Nombres, :Apellidos, :FechaNac, :Edad, :Sexo,
                :LugarNac, :Telefono, :Direccion, :Correo,
                :IdEstado, :IdMunicipio, :IdParroquia,
                :Especialidad, NULL, :Estado
            )
        ");
        $sql->bindValue(":Cedula", $datos['Cedula'], PDO::PARAM_STR);
        $sql->bindValue(":Nombres", $datos['Nombres'], PDO::PARAM_STR);
        $sql->bindValue(":Apellidos", $datos['Apellidos'], PDO::PARAM_STR);
        $sql->bindValue(":FechaNac", $datos['FechaNac'], $datos['FechaNac'] ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $sql->bindValue(":Edad", $datos['Edad'], $datos['Edad'] !== null ? PDO::PARAM_INT : PDO::PARAM_NULL);
        $sql->bindValue(":Sexo", $datos['Sexo'], PDO::PARAM_STR);
        $sql->bindValue(":LugarNac", $datos['LugarNac'], PDO::PARAM_STR);
        $sql->bindValue(":Telefono", $datos['Telefono'], PDO::PARAM_STR);
        $sql->bindValue(":Direccion", $datos['Direccion'], PDO::PARAM_STR);
        $sql->bindValue(":Correo", $datos['Correo'], PDO::PARAM_STR);
        $sql->bindValue(":IdEstado", !empty($datos['IdEstado']) ? (int)$datos['IdEstado'] : null, !empty($datos['IdEstado']) ? PDO::PARAM_INT : PDO::PARAM_NULL);
        $sql->bindValue(":IdMunicipio", !empty($datos['IdMunicipio']) ? (int)$datos['IdMunicipio'] : null, !empty($datos['IdMunicipio']) ? PDO::PARAM_INT : PDO::PARAM_NULL);
        $sql->bindValue(":IdParroquia", !empty($datos['IdParroquia']) ? (int)$datos['IdParroquia'] : null, !empty($datos['IdParroquia']) ? PDO::PARAM_INT : PDO::PARAM_NULL);
        $sql->bindValue(":Especialidad", (int)$datos['Especialidad'], PDO::PARAM_INT);
        $sql->bindValue(":Estado", $datos['Estado'], PDO::PARAM_STR);
        $sql->execute();

        // Guardar también en la tabla relacional profesor_especialidad
        try {
            $rel = $pdo->prepare("INSERT INTO profesor_especialidad (codigo_especialidad, cod_profesor) VALUES (:Esp, :Ced)");
            $rel->bindValue(":Esp", (int)$datos['Especialidad'], PDO::PARAM_INT);
            $rel->bindValue(":Ced", $datos['Cedula'], PDO::PARAM_STR);
            $rel->execute();
        } catch (Throwable $e) {}

        return $sql;
    }

    // INTERFAZ 2: Enlazar al Profesor (ya registrado con su Especialidad) con un Área de Formación
    public static function guardar_profesor_especialidad_con_area_model($datos) {
        self::asegurar_estructura_profesor();
        $pdo = self::conectar();

        // Actualizar el registro del profesor con su Área de Formación
        $up = $pdo->prepare("
            UPDATE profesor 
            SET codigo_area_formacion = :Area 
            WHERE cedula = :Cedula
        ");
        $up->bindValue(":Area", (int)$datos['Area'], PDO::PARAM_INT);
        $up->bindValue(":Cedula", $datos['Cedula'], PDO::PARAM_STR);
        $up->execute();

        // Registrar el enlace completo (Profesor + Especialidad + Área de Formación)
        $ins = $pdo->prepare("
            INSERT INTO profesor_area_formacion (
                cedula_profesor, codigo_especialidad, codigo_area_formacion, fecha_asignacion, observacion, estado
            ) VALUES (
                :Cedula, :Especialidad, :Area, :Fecha, :Observacion, 'Activo'
            )
        ");
        $ins->bindValue(":Cedula", $datos['Cedula'], PDO::PARAM_STR);
        $ins->bindValue(":Especialidad", (int)$datos['Especialidad'], PDO::PARAM_INT);
        $ins->bindValue(":Area", (int)$datos['Area'], PDO::PARAM_INT);
        $ins->bindValue(":Fecha", $datos['Fecha'], PDO::PARAM_STR);
        $ins->bindValue(":Observacion", $datos['Observacion'], PDO::PARAM_STR);
        $ins->execute();

        return $ins;
    }

    public static function update_profesor_model($datos) {
        self::asegurar_estructura_profesor();
        $sql = self::conectar()->prepare("
            UPDATE profesor
            SET nombre_profesor = :Nombres,
                apellidos = :Apellidos,
                telefono = :Telefono,
                direccion_habitacion = :Direccion,
                lugar_nacimiento = :LugarNac,
                correo_electronico = :Correo,
                id_estado = :IdEstado,
                id_municipio = :IdMunicipio,
                id_parroquia = :IdParroquia,
                codigo_especialidad = :Especialidad,
                estado = :Estado
            WHERE cedula = :Cedula
        ");
        $sql->bindValue(":Nombres", $datos['Nombres'], PDO::PARAM_STR);
        $sql->bindValue(":Apellidos", $datos['Apellidos'], PDO::PARAM_STR);
        $sql->bindValue(":Telefono", $datos['Telefono'], PDO::PARAM_STR);
        $sql->bindValue(":Direccion", $datos['Direccion'], PDO::PARAM_STR);
        $sql->bindValue(":LugarNac", $datos['LugarNac'], PDO::PARAM_STR);
        $sql->bindValue(":Correo", $datos['Correo'], PDO::PARAM_STR);
        $sql->bindValue(":IdEstado", !empty($datos['IdEstado']) ? (int)$datos['IdEstado'] : null, !empty($datos['IdEstado']) ? PDO::PARAM_INT : PDO::PARAM_NULL);
        $sql->bindValue(":IdMunicipio", !empty($datos['IdMunicipio']) ? (int)$datos['IdMunicipio'] : null, !empty($datos['IdMunicipio']) ? PDO::PARAM_INT : PDO::PARAM_NULL);
        $sql->bindValue(":IdParroquia", !empty($datos['IdParroquia']) ? (int)$datos['IdParroquia'] : null, !empty($datos['IdParroquia']) ? PDO::PARAM_INT : PDO::PARAM_NULL);
        $sql->bindValue(":Especialidad", (int)$datos['Especialidad'], PDO::PARAM_INT);
        $sql->bindValue(":Estado", $datos['Estado'], PDO::PARAM_STR);
        $sql->bindValue(":Cedula", $datos['Cedula'], PDO::PARAM_STR);
        $sql->execute();
        return $sql;
    }

    public static function change_status_profesor_model($cedula, $nuevo) {
        self::asegurar_estructura_profesor();
        $sql = self::conectar()->prepare("UPDATE profesor SET estado = :Estado WHERE cedula = :Cedula");
        $sql->bindValue(":Estado", $nuevo, PDO::PARAM_STR);
        $sql->bindValue(":Cedula", $cedula, PDO::PARAM_STR);
        $sql->execute();
        return $sql;
    }

    public static function update_asignacion_area_model($datos) {
        self::asegurar_estructura_profesor();
        $pdo = self::conectar();

        $sql = $pdo->prepare("
            UPDATE profesor_area_formacion
            SET codigo_area_formacion = :Area,
                fecha_asignacion = :Fecha,
                observacion = :Observacion,
                estado = :Estado
            WHERE id_asignacion = :ID
        ");
        $sql->bindValue(":Area", (int)$datos['Area'], PDO::PARAM_INT);
        $sql->bindValue(":Fecha", $datos['Fecha'], PDO::PARAM_STR);
        $sql->bindValue(":Observacion", $datos['Observacion'], PDO::PARAM_STR);
        $sql->bindValue(":Estado", $datos['Estado'], PDO::PARAM_STR);
        $sql->bindValue(":ID", (int)$datos['ID'], PDO::PARAM_INT);
        $sql->execute();

        if (!empty($datos['Cedula'])) {
            $up = $pdo->prepare("UPDATE profesor SET codigo_area_formacion = :Area WHERE cedula = :Cedula");
            $up->bindValue(":Area", (int)$datos['Area'], PDO::PARAM_INT);
            $up->bindValue(":Cedula", $datos['Cedula'], PDO::PARAM_STR);
            $up->execute();
        }

        return $sql;
    }

    public static function change_status_asignacion_area_model($id, $nuevo) {
        self::asegurar_estructura_profesor();
        $sql = self::conectar()->prepare("UPDATE profesor_area_formacion SET estado = :Estado WHERE id_asignacion = :ID");
        $sql->bindValue(":Estado", $nuevo, PDO::PARAM_STR);
        $sql->bindValue(":ID", (int)$id, PDO::PARAM_INT);
        $sql->execute();
        return $sql;
    }
}