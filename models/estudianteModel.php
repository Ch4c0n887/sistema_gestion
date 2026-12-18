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

class estudianteModel extends mainModel {

    protected static function asegurar_columnas_archivo_estudiante($conexion = null) {
        try {
            $pdo = $conexion ?: self::conectar();
            $cols = $pdo->query("SHOW COLUMNS FROM estudiante")->fetchAll(PDO::FETCH_COLUMN);
            if (!in_array('archivado', $cols, true)) {
                $pdo->exec("ALTER TABLE estudiante ADD COLUMN archivado TINYINT(1) NOT NULL DEFAULT 0 AFTER estado");
            }
            if (!in_array('fecha_archivado', $cols, true)) {
                $pdo->exec("ALTER TABLE estudiante ADD COLUMN fecha_archivado DATETIME DEFAULT NULL AFTER archivado");
            }
            if (!in_array('lapso_archivado', $cols, true)) {
                $pdo->exec("ALTER TABLE estudiante ADD COLUMN lapso_archivado INT DEFAULT NULL AFTER fecha_archivado");
            }

            $colsPl = $pdo->query("SHOW COLUMNS FROM planilla")->fetchAll(PDO::FETCH_COLUMN);
            if (!in_array('archivado', $colsPl, true)) {
                $pdo->exec("ALTER TABLE planilla ADD COLUMN archivado TINYINT(1) NOT NULL DEFAULT 0 AFTER estado");
            }
            if (!in_array('fecha_archivado', $colsPl, true)) {
                $pdo->exec("ALTER TABLE planilla ADD COLUMN fecha_archivado DATETIME DEFAULT NULL AFTER archivado");
            }
            if (!in_array('lapso_origen_archivo', $colsPl, true)) {
                $pdo->exec("ALTER TABLE planilla ADD COLUMN lapso_origen_archivo INT DEFAULT NULL AFTER fecha_archivado");
            }
        } catch (Throwable $e) {}
    }

    public function add_estudiante_model($datos) {
        self::asegurar_columnas_archivo_estudiante();
        $sql = self::conectar()->prepare("
            INSERT INTO estudiante (
                cedula, nombres, apellidos, fecha_nacimiento, sexo, lugar_nacimiento,
                telefono, direccion_habitacion, correo, profesion_oficio, trabaja,
                lugar_trabajo, carga_familiar, religion, estudia, institucion,
                grado_instruccion, edad, lateralidad, peso, talla, talla_camisa,
                talla_pantalon, talla_zapatos, id_estado, id_municipio, id_parroquia, estado, archivado
            ) VALUES (
                :Cedula, :Nombres, :Apellidos, :FechaNac, :Sexo, :LugarNac,
                :Telefono, :Direccion, :Correo, :Profesion, :Trabaja,
                :LugarTrabajo, :CargaFamiliar, :Religion, :Estudia, :Institucion,
                :GradoInstruccion, :Edad, :Lateralidad, :Peso, :Talla, :TallaCamisa,
                :TallaPantalon, :TallaZapatos, :IdEstado, :IdMunicipio, :IdParroquia, :Estado, 0
            )
        ");
        $sql->bindParam(":Cedula", $datos['Cedula']);
        $sql->bindParam(":Nombres", $datos['Nombres']);
        $sql->bindParam(":Apellidos", $datos['Apellidos']);
        $sql->bindParam(":FechaNac", $datos['FechaNac']);
        $sql->bindParam(":Sexo", $datos['Sexo']);
        $sql->bindParam(":LugarNac", $datos['LugarNac']);
        $sql->bindParam(":Telefono", $datos['Telefono']);
        $sql->bindParam(":Direccion", $datos['Direccion']);
        $sql->bindParam(":Correo", $datos['Correo']);
        $sql->bindParam(":Profesion", $datos['Profesion']);
        $sql->bindParam(":Trabaja", $datos['Trabaja']);
        $sql->bindParam(":LugarTrabajo", $datos['LugarTrabajo']);
        $sql->bindParam(":CargaFamiliar", $datos['CargaFamiliar']);
        $sql->bindParam(":Religion", $datos['Religion']);
        $sql->bindParam(":Estudia", $datos['Estudia']);
        $sql->bindParam(":Institucion", $datos['Institucion']);
        $sql->bindParam(":GradoInstruccion", $datos['GradoInstruccion']);
        $sql->bindParam(":Edad", $datos['Edad']);
        $sql->bindValue(":Lateralidad", $datos['Lateralidad'], $datos['Lateralidad'] !== null ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $sql->bindValue(":Peso", $datos['Peso'], $datos['Peso'] !== null ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $sql->bindValue(":Talla", $datos['Talla'], $datos['Talla'] !== null ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $sql->bindValue(":TallaCamisa", $datos['TallaCamisa'], $datos['TallaCamisa'] !== null ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $sql->bindValue(":TallaPantalon", $datos['TallaPantalon'], $datos['TallaPantalon'] !== null ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $sql->bindValue(":TallaZapatos", $datos['TallaZapatos'], $datos['TallaZapatos'] !== null ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $sql->bindParam(":IdEstado", $datos['IdEstado']);
        $sql->bindParam(":IdMunicipio", $datos['IdMunicipio']);
        $sql->bindParam(":IdParroquia", $datos['IdParroquia']);
        $sql->bindParam(":Estado", $datos['Estado']);
        $sql->execute();
        return $sql;
    }

    public function data_estudiante_model($tipo, $cedula) {
        self::asegurar_columnas_archivo_estudiante();
        if ($tipo == "Unique") {
            $sql = self::conectar()->prepare("SELECT * FROM estudiante WHERE cedula = :Cedula");
            $sql->bindParam(":Cedula", $cedula);
        } elseif ($tipo == "UniqueVisible") {
            $sql = self::conectar()->prepare("SELECT * FROM estudiante WHERE cedula = :Cedula AND COALESCE(archivado, 0) = 0");
            $sql->bindParam(":Cedula", $cedula);
        } elseif ($tipo == "Active") {
            $sql = self::conectar()->prepare("SELECT * FROM estudiante WHERE estado = 'Activo' AND COALESCE(archivado, 0) = 0 ORDER BY apellidos ASC, nombres ASC");
        } else {
            $sql = self::conectar()->prepare("SELECT * FROM estudiante WHERE COALESCE(archivado, 0) = 0 ORDER BY cedula DESC");
        }
        $sql->execute();
        return $sql;
    }

    public function update_estudiante_model($datos) {
        $sql = self::conectar()->prepare("
            UPDATE estudiante SET
                nombres = :Nombres,
                apellidos = :Apellidos,
                fecha_nacimiento = :FechaNac,
                sexo = :Sexo,
                lugar_nacimiento = :LugarNac,
                telefono = :Telefono,
                direccion_habitacion = :Direccion,
                correo = :Correo,
                profesion_oficio = :Profesion,
                trabaja = :Trabaja,
                lugar_trabajo = :LugarTrabajo,
                carga_familiar = :CargaFamiliar,
                religion = :Religion,
                estudia = :Estudia,
                institucion = :Institucion,
                grado_instruccion = :GradoInstruccion,
                edad = :Edad,
                lateralidad = :Lateralidad,
                peso = :Peso,
                talla = :Talla,
                talla_camisa = :TallaCamisa,
                talla_pantalon = :TallaPantalon,
                talla_zapatos = :TallaZapatos,
                id_estado = :IdEstado,
                id_municipio = :IdMunicipio,
                id_parroquia = :IdParroquia
            WHERE cedula = :Cedula
              AND COALESCE(archivado, 0) = 0
        ");
        $sql->bindParam(":Nombres", $datos['Nombres']);
        $sql->bindParam(":Apellidos", $datos['Apellidos']);
        $sql->bindParam(":FechaNac", $datos['FechaNac']);
        $sql->bindParam(":Sexo", $datos['Sexo']);
        $sql->bindParam(":LugarNac", $datos['LugarNac']);
        $sql->bindParam(":Telefono", $datos['Telefono']);
        $sql->bindParam(":Direccion", $datos['Direccion']);
        $sql->bindParam(":Correo", $datos['Correo']);
        $sql->bindParam(":Profesion", $datos['Profesion']);
        $sql->bindParam(":Trabaja", $datos['Trabaja']);
        $sql->bindParam(":LugarTrabajo", $datos['LugarTrabajo']);
        $sql->bindParam(":CargaFamiliar", $datos['CargaFamiliar']);
        $sql->bindParam(":Religion", $datos['Religion']);
        $sql->bindParam(":Estudia", $datos['Estudia']);
        $sql->bindParam(":Institucion", $datos['Institucion']);
        $sql->bindParam(":GradoInstruccion", $datos['GradoInstruccion']);
        $sql->bindParam(":Edad", $datos['Edad']);
        $sql->bindValue(":Lateralidad", $datos['Lateralidad'], $datos['Lateralidad'] !== null ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $sql->bindValue(":Peso", $datos['Peso'], $datos['Peso'] !== null ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $sql->bindValue(":Talla", $datos['Talla'], $datos['Talla'] !== null ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $sql->bindValue(":TallaCamisa", $datos['TallaCamisa'], $datos['TallaCamisa'] !== null ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $sql->bindValue(":TallaPantalon", $datos['TallaPantalon'], $datos['TallaPantalon'] !== null ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $sql->bindValue(":TallaZapatos", $datos['TallaZapatos'], $datos['TallaZapatos'] !== null ? PDO::PARAM_STR : PDO::PARAM_NULL);
        $sql->bindParam(":IdEstado", $datos['IdEstado']);
        $sql->bindParam(":IdMunicipio", $datos['IdMunicipio']);
        $sql->bindParam(":IdParroquia", $datos['IdParroquia']);
        $sql->bindParam(":Cedula", $datos['Cedula']);
        $sql->execute();
        return $sql;
    }

    public function change_status_estudiante_model($cedula, $nuevo_estado) {
        $pdo = self::conectar();
        self::asegurar_columnas_archivo_estudiante($pdo);

        $pdo->beginTransaction();
        try {
            $sql = $pdo->prepare("
                UPDATE estudiante
                SET estado = :Estado
                WHERE cedula = :Cedula
                  AND COALESCE(archivado, 0) = 0
            ");
            $sql->bindParam(":Estado", $nuevo_estado);
            $sql->bindParam(":Cedula", $cedula);
            $sql->execute();

            // Si el estudiante es desactivado, sus planillas activas también se desactivan
            if ($nuevo_estado !== 'Activo') {
                $stmtPl = $pdo->prepare("
                    UPDATE planilla
                    SET estado = 'Inactivo'
                    WHERE cod_estudiante = :Cedula
                      AND COALESCE(archivado, 0) = 0
                      AND estado = 'Activo'
                ");
                $stmtPl->bindParam(":Cedula", $cedula);
                $stmtPl->execute();
            }

            $pdo->commit();
            return $sql;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public function obtener_catalogo_activo($sql_query) {
        $sql = self::conectar()->prepare($sql_query);
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }
}