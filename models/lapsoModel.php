<?php
if (!class_exists('mainModel')) {
    if (isset($peticionAjax) && $peticionAjax) {
        require_once "../models/mainModel.php";
    } else {
        require_once "./models/mainModel.php";
    }
}

class lapsoModel extends mainModel {

    public static function add_lapso_model($datos) {
        $pdo = self::conectar();

        // Si el nuevo lapso se registra como Activo, desactivar todos los demás lapsos activos
        if (($datos['Estado'] ?? 'Activo') === 'Activo') {
            $pdo->exec("UPDATE lapso SET estado = 'Inactivo' WHERE estado = 'Activo'");
        }

        $sql = $pdo->prepare("
            INSERT INTO lapso (codigo, descripcion_lapso, fecha_inicio, fecha_fin, fecha_lapso, estado)
            VALUES (:Codigo, :Descripcion, :Inicio, :Fin, :Inicio, :Estado)
        ");
        $sql->bindParam(":Codigo", $datos['Codigo']);
        $sql->bindParam(":Descripcion", $datos['Descripcion']);
        $sql->bindParam(":Inicio", $datos['Inicio']);
        $sql->bindParam(":Fin", $datos['Fin']);
        $sql->bindParam(":Estado", $datos['Estado']);
        $sql->execute();
        self::guardar_codigo_autoincremental($pdo, "lapso", "codigo", "codigo_lapso", $pdo->lastInsertId());
        return $sql;
    }

    public static function update_lapso_model($datos) {
        $pdo = self::conectar();

        // Si se actualiza a Activo, desactivar cualquier otro lapso que estuviera activo
        if (($datos['Estado'] ?? 'Activo') === 'Activo') {
            $desactivar = $pdo->prepare("UPDATE lapso SET estado = 'Inactivo' WHERE codigo_lapso != :ID");
            $desactivar->bindParam(":ID", $datos['ID'], PDO::PARAM_INT);
            $desactivar->execute();
        }

        $sql = $pdo->prepare("
            UPDATE lapso
            SET descripcion_lapso = :Descripcion,
                fecha_inicio = :Inicio,
                fecha_fin = :Fin,
                fecha_lapso = :Inicio,
                estado = :Estado
            WHERE codigo_lapso = :ID
        ");
        $sql->bindParam(":Descripcion", $datos['Descripcion']);
        $sql->bindParam(":Inicio", $datos['Inicio']);
        $sql->bindParam(":Fin", $datos['Fin']);
        $sql->bindParam(":Estado", $datos['Estado']);
        $sql->bindParam(":ID", $datos['ID'], PDO::PARAM_INT);
        $sql->execute();
        return $sql;
    }

    public static function change_status_lapso_model($id, $nuevo) {
        $pdo = self::conectar();

        // Si se va a activar este lapso, desactivar automáticamente el que estaba activo antes
        if ($nuevo === 'Activo') {
            $desactivar = $pdo->prepare("UPDATE lapso SET estado = 'Inactivo' WHERE codigo_lapso != :ID");
            $desactivar->bindParam(":ID", $id, PDO::PARAM_INT);
            $desactivar->execute();
        }

        $sql = $pdo->prepare("UPDATE lapso SET estado = :Estado WHERE codigo_lapso = :ID");
        $sql->bindParam(":Estado", $nuevo);
        $sql->bindParam(":ID", $id, PDO::PARAM_INT);
        $sql->execute();
        return $sql;
    }

    public static function migrar_lapso_planillas_model($origen, $destino) {
        $sql = self::conectar()->prepare("UPDATE planilla SET codigo_lapso = :Destino WHERE codigo_lapso = :Origen AND estado = 'Activo'");
        $sql->bindParam(":Destino", $destino, PDO::PARAM_INT);
        $sql->bindParam(":Origen", $origen, PDO::PARAM_INT);
        $sql->execute();
        return $sql;
    }
}