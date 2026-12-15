<?php
if (!class_exists('mainModel')) {
    if (isset($peticionAjax) && $peticionAjax) {
        require_once "../models/mainModel.php";
    } else {
        require_once "./models/mainModel.php";
    }
}

class lugarTrabajoModel extends mainModel {

    public function data_lugar_trabajo_model($tipo = "All", $id = 0) {
        if ($tipo === "Unique") {
            $sql = self::conectar()->prepare("
                SELECT id_lugar_trabajo, nombre_lugar_trabajo, sector, estado
                FROM lugar_trabajo
                WHERE id_lugar_trabajo = :ID
            ");
            $sql->bindValue(":ID", (int)$id, PDO::PARAM_INT);
        } elseif ($tipo === "Active") {
            $sql = self::conectar()->prepare("
                SELECT id_lugar_trabajo, nombre_lugar_trabajo, sector, estado
                FROM lugar_trabajo
                WHERE estado = 'Activo'
                ORDER BY nombre_lugar_trabajo ASC
            ");
        } else {
            $sql = self::conectar()->prepare("
                SELECT id_lugar_trabajo, nombre_lugar_trabajo, sector, estado
                FROM lugar_trabajo
                ORDER BY nombre_lugar_trabajo ASC
            ");
        }
        $sql->execute();
        return $sql;
    }

    public function existe_nombre_lugar_trabajo_model($nombre, $idExcluir = 0) {
        $sql = self::conectar()->prepare("
            SELECT COUNT(*)
            FROM lugar_trabajo
            WHERE LOWER(TRIM(nombre_lugar_trabajo)) = LOWER(TRIM(:Nombre))
              AND id_lugar_trabajo <> :ID
        ");
        $sql->bindValue(":Nombre", $nombre, PDO::PARAM_STR);
        $sql->bindValue(":ID", (int)$idExcluir, PDO::PARAM_INT);
        $sql->execute();
        return (int)$sql->fetchColumn() > 0;
    }

    public function add_lugar_trabajo_model($datos) {
        $pdo = self::conectar();
        $pdo->beginTransaction();
        try {
            $sql = $pdo->prepare("
                INSERT INTO lugar_trabajo (codigo_trabajo, nombre_lugar_trabajo, sector, estado)
                VALUES (:Codigo, :Nombre, :Sector, :Estado)
            ");
            $sql->execute([
                ":Codigo" => "TMP-" . bin2hex(random_bytes(8)),
                ":Nombre" => $datos['Nombre'],
                ":Sector" => $datos['Sector'],
                ":Estado" => $datos['Estado']
            ]);

            $id = (int)$pdo->lastInsertId();
            self::guardar_codigo_autoincremental(
                $pdo,
                "lugar_trabajo",
                "codigo_trabajo",
                "id_lugar_trabajo",
                $id
            );
            $pdo->commit();
            return $id;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public function update_lugar_trabajo_model($datos) {
        $sql = self::conectar()->prepare("
            UPDATE lugar_trabajo
            SET nombre_lugar_trabajo = :Nombre,
                sector = :Sector,
                estado = :Estado
            WHERE id_lugar_trabajo = :ID
        ");
        $sql->execute([
            ":Nombre" => $datos['Nombre'],
            ":Sector" => $datos['Sector'],
            ":Estado" => $datos['Estado'],
            ":ID" => (int)$datos['ID']
        ]);
        return $sql;
    }

    public function change_status_lugar_trabajo_model($id, $nuevoEstado) {
        $sql = self::conectar()->prepare("
            UPDATE lugar_trabajo
            SET estado = :Estado
            WHERE id_lugar_trabajo = :ID
        ");
        $sql->bindValue(":Estado", $nuevoEstado, PDO::PARAM_STR);
        $sql->bindValue(":ID", (int)$id, PDO::PARAM_INT);
        $sql->execute();
        return $sql;
    }
}
