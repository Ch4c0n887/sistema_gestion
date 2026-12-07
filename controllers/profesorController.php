<?php
if (isset($peticionAjax) && $peticionAjax) {
    require_once "../models/profesorModel.php";
} else {
    require_once "./models/profesorModel.php";
}

class profesorController extends profesorModel {

    // INTERFAZ 1: Guardar Datos del Profesor + Ubicación (Estado, Municipio, Parroquia) + Especialidad
    public function add_profesor_controller() {
        try {
            self::asegurar_estructura_profesor();

            $cedula       = substr(self::clean_string($_POST['cedula'] ?? ''), 0, 15);
            $nombres      = substr(self::clean_string($_POST['nombres'] ?? ''), 0, 50);
            $apellidos    = substr(self::clean_string($_POST['apellidos'] ?? ''), 0, 50);
            $fecha_nac    = self::clean_string($_POST['fecha_nacimiento'] ?? '');
            $edad         = !empty($_POST['edad']) ? (int)$_POST['edad'] : null;
            $sexo         = substr(strtoupper(self::clean_string($_POST['sexo'] ?? 'M')), 0, 1);
            $id_estado    = !empty($_POST['id_estado']) ? (int)$_POST['id_estado'] : null;
            $id_municipio = !empty($_POST['id_municipio']) ? (int)$_POST['id_municipio'] : null;
            $id_parroquia = !empty($_POST['id_parroquia']) ? (int)$_POST['id_parroquia'] : null;
            $esp          = !empty($_POST['codigo_especialidad']) ? (int)$_POST['codigo_especialidad'] : 0;
            $direccion    = substr(self::clean_string($_POST['direccion_habitacion'] ?? $_POST['direccion'] ?? ''), 0, 150);

            if ($cedula === "" || $nombres === "" || $apellidos === "" || !$esp || $direccion === "") {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Faltan datos obligatorios",
                    "Texto"  => "Complete Cédula, Nombres, Apellidos, Dirección de Habitación y seleccione la Especialidad del profesor.",
                    "Tipo"   => "warning"
                ]);
            }

            if (!$id_estado || !$id_municipio || !$id_parroquia) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Falta Ubicación Geográfica",
                    "Texto"  => "Seleccione el Estado, Municipio y Parroquia del profesor.",
                    "Tipo"   => "warning"
                ]);
            }

            if (!self::validar_ubicacion_profesor_model($id_estado, $id_municipio, $id_parroquia)) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Lugar de nacimiento inválido",
                    "Texto"  => "Seleccione una Parroquia que pertenezca al Municipio y Estado indicados.",
                    "Tipo"   => "warning"
                ]);
            }

            $check = self::ejecutar_consulta_simple("SELECT cedula FROM profesor WHERE cedula = '$cedula'");
            if ($check->rowCount() > 0) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Cédula ya registrada",
                    "Texto"  => "Ya existe un profesor registrado con la cédula '$cedula'. Revise el directorio de profesores antes de volver a registrarlo.",
                    "Tipo"   => "error"
                ]);
            }

            self::add_profesor_con_especialidad_model([
                "Cedula"       => $cedula,
                "Nombres"      => $nombres,
                "Apellidos"    => $apellidos,
                "FechaNac"     => $fecha_nac ?: null,
                "Edad"         => $edad,
                "Sexo"         => $sexo,
                "LugarNac"     => substr(self::clean_string($_POST['lugar_nacimiento'] ?? ''), 0, 150),
                "Telefono"     => substr(self::clean_string($_POST['telefono'] ?? ''), 0, 15),
                "Direccion"    => $direccion,
                "Correo"       => substr(self::clean_string($_POST['correo'] ?? ''), 0, 80),
                "IdEstado"     => $id_estado,
                "IdMunicipio"  => $id_municipio,
                "IdParroquia"  => $id_parroquia,
                "Especialidad" => $esp,
                "Estado"       => "Activo"
            ]);

            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "¡Profesor y Especialidad Guardados!",
                "Texto"  => "Se registraron los datos personales, ubicación geográfica y especialidad del docente $nombres $apellidos.",
                "Tipo"   => "success"
            ]);
        } catch (Throwable $e) {
            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error al registrar profesor",
                "Texto"  => $e->getMessage(),
                "Tipo"   => "error"
            ]);
        }
    }

    // INTERFAZ 2: Enlazar al Profesor (ya creado con su Especialidad) con un Área de Formación
    public function asignar_area_profesor_controller() {
        try {
            self::asegurar_estructura_profesor();

            $cedula = self::clean_string($_POST['cedula_profesor'] ?? '');
            $area   = !empty($_POST['codigo_area_formacion']) ? (int)$_POST['codigo_area_formacion'] : 0;
            $fecha  = self::clean_string($_POST['fecha_asignacion'] ?? date('Y-m-d'));
            $obs    = substr(self::clean_string($_POST['observacion'] ?? ''), 0, 120);

            if ($cedula === "" || !$area) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Faltan datos para el enlace",
                    "Texto"  => "Seleccione al Profesor (previamente registrado con su Especialidad) y el Área de Formación a vincular.",
                    "Tipo"   => "warning"
                ]);
            }

            // Verificar que el profesor exista y ya tenga Especialidad guardada
            $checkProf = self::ejecutar_consulta_simple("
                SELECT p.cedula, p.nombre_profesor, p.apellidos, p.codigo_especialidad, p.estado,
                       e.descripcion AS nombre_esp
                FROM profesor p
                LEFT JOIN especialidad e ON p.codigo_especialidad = e.codigo_especialidad
                WHERE p.cedula = '$cedula'
            ");

            if ($checkProf->rowCount() == 0) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Profesor no encontrado",
                    "Texto"  => "Primero debe registrar al profesor con su especialidad en el módulo de Profesores.",
                    "Tipo"   => "error"
                ]);
            }

            $datosProf = $checkProf->fetch(PDO::FETCH_ASSOC);
            if (($datosProf['estado'] ?? 'Activo') !== 'Activo') {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Profesor Inactivo",
                    "Texto"  => "El expediente del profesor seleccionado se encuentra Inactivo.",
                    "Tipo"   => "warning"
                ]);
            }

            if (empty($datosProf['codigo_especialidad'])) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Profesor sin Especialidad",
                    "Texto"  => "El profesor seleccionado aún no tiene una Especialidad asignada.",
                    "Tipo"   => "warning"
                ]);
            }

            // Verificar que no esté ya enlazado a la misma Área de Formación activa
            $checkDup = self::ejecutar_consulta_simple("
                SELECT id_asignacion FROM profesor_area_formacion
                WHERE cedula_profesor = '$cedula' AND codigo_area_formacion = '$area' AND estado = 'Activo'
            ");
            if ($checkDup->rowCount() > 0) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Enlace ya existente",
                    "Texto"  => "Este profesor ya se encuentra enlazado activamente a la misma Área de Formación.",
                    "Tipo"   => "warning"
                ]);
            }

            self::guardar_profesor_especialidad_con_area_model([
                "Cedula"       => $cedula,
                "Especialidad" => (int)$datosProf['codigo_especialidad'],
                "Area"         => $area,
                "Fecha"        => $fecha,
                "Observacion"  => $obs
            ]);

            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "¡Profesor Enlazado con Área de Formación!",
                "Texto"  => "El docente " . $datosProf['nombre_profesor'] . " " . $datosProf['apellidos'] . " (" . ($datosProf['nombre_esp'] ?? 'Especialidad') . ") fue enlazado exitosamente con su Área de Formación.",
                "Tipo"   => "success"
            ]);
        } catch (Throwable $e) {
            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error al enlazar Área de Formación",
                "Texto"  => $e->getMessage(),
                "Tipo"   => "error"
            ]);
        }
    }

    public function update_profesor_controller() {
        try {
            $cedula       = self::clean_string($_POST['cedula_up'] ?? '');
            $esp          = !empty($_POST['especialidad_up']) ? (int)$_POST['especialidad_up'] : 0;
            $id_estado    = !empty($_POST['id_estado_up']) ? (int)$_POST['id_estado_up'] : null;
            $id_municipio = !empty($_POST['id_municipio_up']) ? (int)$_POST['id_municipio_up'] : null;
            $id_parroquia = !empty($_POST['id_parroquia_up']) ? (int)$_POST['id_parroquia_up'] : null;
            $direccion    = substr(self::clean_string($_POST['direccion_up'] ?? ''), 0, 150);
            $lugarNac     = substr(self::clean_string($_POST['lugar_nacimiento_up'] ?? ''), 0, 150);

            if ($cedula === "" || !$esp || !$id_estado || !$id_municipio || !$id_parroquia || $direccion === "") {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Campos obligatorios",
                    "Texto"  => "Complete la Especialidad, el lugar de nacimiento y la Dirección de Habitación.",
                    "Tipo"   => "warning"
                ]);
            }

            if (!self::validar_ubicacion_profesor_model($id_estado, $id_municipio, $id_parroquia)) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Lugar de nacimiento inválido",
                    "Texto"  => "Seleccione una Parroquia que pertenezca al Municipio y Estado indicados.",
                    "Tipo"   => "warning"
                ]);
            }

            self::update_profesor_model([
                "Cedula"       => $cedula,
                "Nombres"      => substr(self::clean_string($_POST['nombres_up'] ?? ''), 0, 50),
                "Apellidos"    => substr(self::clean_string($_POST['apellidos_up'] ?? ''), 0, 50),
                "Telefono"     => substr(self::clean_string($_POST['telefono_up'] ?? ''), 0, 15),
                "Direccion"    => $direccion,
                "LugarNac"     => $lugarNac,
                "Correo"       => substr(self::clean_string($_POST['correo_up'] ?? ''), 0, 80),
                "IdEstado"     => $id_estado,
                "IdMunicipio"  => $id_municipio,
                "IdParroquia"  => $id_parroquia,
                "Especialidad" => $esp,
                "Estado"       => self::clean_string($_POST['estado_up'] ?? 'Activo')
            ]);

            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "Actualizado",
                "Texto"  => "Datos personales, ubicación y especialidad del profesor actualizados.",
                "Tipo"   => "success"
            ]);
        } catch (Throwable $e) {
            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error",
                "Texto"  => $e->getMessage(),
                "Tipo"   => "error"
            ]);
        }
    }

    public function change_status_profesor_controller() {
        try {
            $cedula = self::clean_string($_POST['cedula_status'] ?? '');
            $actual = self::clean_string($_POST['estado_actual'] ?? 'Activo');
            $nuevo  = ($actual === 'Activo') ? 'Inactivo' : 'Activo';

            self::change_status_profesor_model($cedula, $nuevo);
            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "Estado cambiado",
                "Texto"  => "El docente ahora está " . $nuevo . ".",
                "Tipo"   => "success"
            ]);
        } catch (Throwable $e) {
            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error",
                "Texto"  => "No se pudo cambiar el estado.",
                "Tipo"   => "error"
            ]);
        }
    }

    public function update_asignacion_area_controller() {
        try {
            $id     = (int)($_POST['id_asignacion_up'] ?? 0);
            $cedula = self::clean_string($_POST['cedula_profesor_up'] ?? '');
            $area   = (int)($_POST['codigo_area_formacion_up'] ?? 0);
            $fecha  = self::clean_string($_POST['fecha_asignacion_up'] ?? date('Y-m-d'));
            $obs    = substr(self::clean_string($_POST['observacion_up'] ?? ''), 0, 120);
            $estado = self::clean_string($_POST['estado_asig_up'] ?? 'Activo');

            if (!$id || !$area) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Datos incompletos",
                    "Texto"  => "Seleccione un Área de Formación válida.",
                    "Tipo"   => "warning"
                ]);
            }

            self::update_asignacion_area_model([
                "ID"          => $id,
                "Cedula"      => $cedula,
                "Area"        => $area,
                "Fecha"       => $fecha,
                "Observacion" => $obs,
                "Estado"      => $estado
            ]);

            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "Enlace Actualizado",
                "Texto"  => "La asignación del profesor con el Área de Formación fue actualizada.",
                "Tipo"   => "success"
            ]);
        } catch (Throwable $e) {
            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error al actualizar enlace",
                "Texto"  => $e->getMessage(),
                "Tipo"   => "error"
            ]);
        }
    }

    public function change_status_asignacion_area_controller() {
        try {
            $id     = (int)($_POST['id_asignacion_status'] ?? 0);
            $actual = self::clean_string($_POST['estado_actual_asig'] ?? 'Activo');
            $nuevo  = ($actual === 'Activo') ? 'Inactivo' : 'Activo';

            self::change_status_asignacion_area_model($id, $nuevo);
            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "Estado actualizado",
                "Texto"  => "El enlace ahora está " . $nuevo . ".",
                "Tipo"   => "success"
            ]);
        } catch (Throwable $e) {
            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error",
                "Texto"  => "No se pudo cambiar el estado del enlace.",
                "Tipo"   => "error"
            ]);
        }
    }
}