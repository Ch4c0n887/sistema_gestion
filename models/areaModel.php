<?php
if (!class_exists('mainModel')) {
    if (isset($peticionAjax) && $peticionAjax) {
        require_once "../models/mainModel.php";
    } else {
        require_once "./models/mainModel.php";
    }
}

class areaModel extends mainModel {

    public static function validar_seleccion_formacion_model($motor, $programa, $curso) {
        $sql = self::conectar()->prepare("
            SELECT COUNT(*)
            FROM motor_asociado m
            INNER JOIN programa p ON p.codigo_motor_asociado = m.codigo_motor
            INNER JOIN cursos c ON c.codigo_programa = p.codigo_programa
            WHERE m.codigo_motor = :Motor
              AND p.codigo_programa = :Programa
              AND c.codigo_curso = :Curso
              AND m.estado = 'Activo'
              AND p.estado = 'Activo'
              AND c.estado = 'Activo'
        ");
        $sql->bindValue(":Motor", (int)$motor, PDO::PARAM_INT);
        $sql->bindValue(":Programa", (int)$programa, PDO::PARAM_INT);
        $sql->bindValue(":Curso", (int)$curso, PDO::PARAM_INT);
        $sql->execute();
        return (int)$sql->fetchColumn() === 1;
    }

    public static function add_area_model($datos) {
        $pdo = self::conectar();
        $sql = $pdo->prepare("
            INSERT INTO area_de_formacion (codigo, nombre_area, descripcion, codigo_curso, fecha_registro, estado)
            VALUES (:Codigo, :Nombre, :Descripcion, :Curso, :Fecha, :Estado)
        ");
        $sql->bindParam(":Codigo", $datos['Codigo']);
        $sql->bindParam(":Nombre", $datos['Nombre']);
        $sql->bindParam(":Descripcion", $datos['Descripcion']);
        $sql->bindParam(":Curso", $datos['Curso'], PDO::PARAM_INT);
        $sql->bindParam(":Fecha", $datos['Fecha']);
        $sql->bindParam(":Estado", $datos['Estado']);
        $sql->execute();
        self::guardar_codigo_autoincremental($pdo, "area_de_formacion", "codigo", "codigo_area_formacion", $pdo->lastInsertId());
        return $sql;
    }

    public static function update_area_model($datos) {
        $sql = self::conectar()->prepare("
            UPDATE area_de_formacion
            SET nombre_area = :Nombre,
                descripcion = :Descripcion,
                codigo_curso = :Curso,
                estado = :Estado
            WHERE codigo_area_formacion = :ID
        ");
        $sql->bindParam(":Nombre", $datos['Nombre']);
        $sql->bindParam(":Descripcion", $datos['Descripcion']);
        $sql->bindParam(":Curso", $datos['Curso'], PDO::PARAM_INT);
        $sql->bindParam(":Estado", $datos['Estado']);
        $sql->bindParam(":ID", $datos['ID'], PDO::PARAM_INT);
        $sql->execute();
        return $sql;
    }

    public static function change_status_area_model($id, $nuevo) {
        $sql = self::conectar()->prepare("UPDATE area_de_formacion SET estado = :Estado WHERE codigo_area_formacion = :ID");
        $sql->bindParam(":Estado", $nuevo);
        $sql->bindParam(":ID", $id, PDO::PARAM_INT);
        $sql->execute();
        return $sql;
    }
}