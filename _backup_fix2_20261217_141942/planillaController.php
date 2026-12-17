<?php
if (isset($peticionAjax) && $peticionAjax) {
    require_once "../models/profesorModel.php";
} else {
    require_once "./models/profesorModel.php";
}

class profesorController extends profesorModel {

    private function cargos_permitidos() {
        return ['Docente', 'Administrativo', 'Director'];
    }

    // INTERFAZ 1: Guardar Datos del Profesor + Ubicación + Especialidad + Cargo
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
            $cargo        = self::clean_string($_POST['cargo'] ?? 'Docente');
            $direccion    = substr(self::clean_string($_POST['direccion_habitacion'] ?? $_POST['direccion'] ?? ''), 0, 150);

            if ($cedula === "" || $nombres === "" || $apellidos === "" || !$esp || $direccion === "") {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Faltan datos obligatorios",
                    "Texto"  => "Complete Cédula, Nombres, Apellidos, Dirección de Habitación y seleccione la Especialidad y el Cargo.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }

            if (!in_array($cargo, $this->cargos_permitidos(), true)) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Cargo inválido",
                    "Texto"  => "Seleccione un cargo válido: Docente, Administrativo o Director.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }

            if (!$id_estado || !$id_municipio || !$id_parroquia) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Falta Ubicación Geográfica",
                    "Texto"  => "Seleccione el Estado, Municipio y Parroquia del profesor.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }

            if (!self::validar_ubicacion_profesor_model($id_estado, $id_municipio, $id_parroquia)) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Lugar de nacimiento inválido",
                    "Texto"  => "Seleccione una Parroquia que pertenezca al Municipio y Estado indicados.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }

            $existente = self::obtener_profesor_por_cedula_model($cedula);
            if ($existente) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Cédula ya registrada",
                    "Texto"  => "Ya existe una persona registrada con la cédula '$cedula'. Revise el directorio antes de volver a registrarla.",
                    "Tipo"   => "error"
                ], JSON_UNESCAPED_UNICODE);
            }

            if ($cargo === 'Director') {
                $directorActual = self::existe_director_activo_model();
                if ($directorActual) {
                    $nomDir = trim(($directorActual['nombre_profesor'] ?? '') . ' ' . ($directorActual['apellidos'] ?? ''));
                    return json_encode([
                        "Alerta" => "simple",
                        "Titulo" => "Ya existe un Director activo",
                        "Texto"  => "Solo puede haber un Director activo en el sistema. Actualmente está registrado: $nomDir (C.I: " . $directorActual['cedula'] . "). Cambie su cargo o desactívelo primero.",
                        "Tipo"   => "warning"
                    ], JSON_UNESCAPED_UNICODE);
                }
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
                "Cargo"        => $cargo,
                "Estado"       => "Activo"
            ]);

            self::registrar_movimiento_model(
                'Profesores',
                'Registrar',
                "Se registró a $nombres $apellidos (C.I: $cedula) con el cargo $cargo.",
                $cedula
            );

            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "¡Registro Guardado!",
                "Texto"  => "Se registraron los datos personales, ubicación, especialidad y cargo ($cargo) de $nombres $apellidos.",
                "Tipo"   => "success"
            ], JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error al registrar profesor",
                "Texto"  => $e->getMessage(),
                "Tipo"   => "error"
            ], JSON_UNESCAPED_UNICODE);
        }
    }

    public function asignar_curso_profesor_controller() {
        try {
            self::asegurar_estructura_profesor();

            $cedula   = self::clean_string($_POST['cedula_profesor'] ?? '');
            $motor    = (int)($_POST['codigo_motor'] ?? 0);
            $programa = (int)($_POST['codigo_programa'] ?? 0);
            $curso    = (int)($_POST['codigo_curso'] ?? 0);
            $fecha    = self::clean_string($_POST['fecha_registro'] ?? date('Y-m-d'));
            $obs      = substr(self::clean_string($_POST['observacion'] ?? ''), 0, 255);

            if ($cedula === "" || !$motor || !$programa || !$curso) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Faltan datos para el enlace",
                    "Texto"  => "Seleccione el profesor y el curso específico que va a impartir.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }

            $datosProf = self::obtener_profesor_para_curso_model($cedula);
            if (!$datosProf) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Profesor no encontrado",
                    "Texto"  => "Primero debe registrar al profesor en el módulo de Profesores.",
                    "Tipo"   => "error"
                ], JSON_UNESCAPED_UNICODE);
            }

            if (($datosProf['estado'] ?? 'Activo') !== 'Activo') {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Profesor Inactivo",
                    "Texto"  => "El expediente del profesor seleccionado se encuentra Inactivo.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }

            if (!self::validar_curso_para_asignacion_model($curso, $programa, $motor)) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Curso no disponible",
                    "Texto"  => "Seleccione un curso activo que pertenezca al motor y programa indicados.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }

            if (self::existe_asignacion_curso_model($cedula, $curso)) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Enlace ya existente",
                    "Texto"  => "Este profesor ya tiene una asignación activa para ese curso.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }

            if (!$this->fecha_valida($fecha)) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Fecha inválida",
                    "Texto"  => "Indique una fecha de registro válida.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }

            self::guardar_asignacion_curso_model([
                "Cedula" => $cedula,
                "Curso" => $curso,
                "Fecha" => $fecha,
                "Observacion" => $obs
            ]);

            self::registrar_movimiento_model(
                'Profesor-Curso',
                'Asignar curso',
                "Se enlazó a " . $datosProf['nombre_profesor'] . " " . $datosProf['apellidos'] . " (C.I: $cedula) con el curso #$curso.",
                $cedula . '-' . $curso
            );

            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "¡Profesor enlazado al curso!",
                "Texto"  => "Se asignó el curso al docente " . $datosProf['nombre_profesor'] . " " . $datosProf['apellidos'] . ".",
                "Tipo"   => "success"
            ], JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error al asignar curso",
                "Texto"  => $e->getMessage(),
                "Tipo"   => "error"
            ], JSON_UNESCAPED_UNICODE);
        }
    }

    public function update_profesor_controller() {
        try {
            self::asegurar_estructura_profesor();

            $cedula       = self::clean_string($_POST['cedula_up'] ?? '');
            $nombres      = substr(self::clean_string($_POST['nombres_up'] ?? ''), 0, 50);
            $apellidos    = substr(self::clean_string($_POST['apellidos_up'] ?? ''), 0, 50);
            $esp          = !empty($_POST['especialidad_up']) ? (int)$_POST['especialidad_up'] : 0;
            $cargo        = self::clean_string($_POST['cargo_up'] ?? 'Docente');
            $estado       = self::clean_string($_POST['estado_up'] ?? 'Activo');
            $id_estado    = !empty($_POST['id_estado_up']) ? (int)$_POST['id_estado_up'] : null;
            $id_municipio = !empty($_POST['id_municipio_up']) ? (int)$_POST['id_municipio_up'] : null;
            $id_parroquia = !empty($_POST['id_parroquia_up']) ? (int)$_POST['id_parroquia_up'] : null;
            $direccion    = substr(self::clean_string($_POST['direccion_up'] ?? ''), 0, 150);
            $lugarNac     = substr(self::clean_string($_POST['lugar_nacimiento_up'] ?? ''), 0, 150);

            if ($cedula === "" || $nombres === "" || $apellidos === "" || !$esp || !$id_estado || !$id_municipio || !$id_parroquia || $direccion === "") {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Campos obligatorios",
                    "Texto"  => "Complete los datos personales, la Especialidad, el Cargo, el lugar de nacimiento y la Dirección de Habitación.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }

            if (!in_array($cargo, $this->cargos_permitidos(), true)) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Cargo inválido",
                    "Texto"  => "Seleccione un cargo válido: Docente, Administrativo o Director.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }

            if (!in_array($estado, ['Activo', 'Inactivo'], true)) {
                $estado = 'Activo';
            }

            if (!self::validar_ubicacion_profesor_model($id_estado, $id_municipio, $id_parroquia)) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Lugar de nacimiento inválido",
                    "Texto"  => "Seleccione una Parroquia que pertenezca al Municipio y Estado indicados.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }

            if ($cargo === 'Director' && $estado === 'Activo') {
                $directorActual = self::existe_director_activo_model($cedula);
                if ($directorActual) {
                    $nomDir = trim(($directorActual['nombre_profesor'] ?? '') . ' ' . ($directorActual['apellidos'] ?? ''));
                    return json_encode([
                        "Alerta" => "simple",
                        "Titulo" => "Ya existe un Director activo",
                        "Texto"  => "Solo puede haber un Director activo en la institución. Actualmente es $nomDir (C.I: " . $directorActual['cedula'] . ").",
                        "Tipo"   => "warning"
                    ], JSON_UNESCAPED_UNICODE);
                }
            }

            self::update_profesor_model([
                "Cedula"       => $cedula,
                "Nombres"      => $nombres,
                "Apellidos"    => $apellidos,
                "Telefono"     => substr(self::clean_string($_POST['telefono_up'] ?? ''), 0, 15),
                "Direccion"    => $direccion,
                "LugarNac"     => $lugarNac,
                "Correo"       => substr(self::clean_string($_POST['correo_up'] ?? ''), 0, 80),
                "IdEstado"     => $id_estado,
                "IdMunicipio"  => $id_municipio,
                "IdParroquia"  => $id_parroquia,
                "Especialidad" => $esp,
                "Cargo"        => $cargo,
                "Estado"       => $estado
            ]);

            self::registrar_movimiento_model(
                'Profesores',
                'Modificar',
                "Se actualizaron los datos de $nombres $apellidos (C.I: $cedula), cargo: $cargo, estado: $estado.",
                $cedula
            );

            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "Actualizado",
                "Texto"  => "Datos personales, cargo ($cargo), ubicación y especialidad del profesor actualizados.",
                "Tipo"   => "success"
            ], JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error",
                "Texto"  => $e->getMessage(),
                "Tipo"   => "error"
            ], JSON_UNESCAPED_UNICODE);
        }
    }

    public function change_status_profesor_controller() {
        try {
            self::asegurar_estructura_profesor();

            $cedula = self::clean_string($_POST['cedula_status'] ?? '');
            $prof   = self::obtener_profesor_por_cedula_model($cedula);
            if (!$prof) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "No encontrado",
                    "Texto"  => "No se encontró el registro del profesor.",
                    "Tipo"   => "error"
                ], JSON_UNESCAPED_UNICODE);
            }

            $actual = $prof['estado'] ?? 'Activo';
            $nuevo  = ($actual === 'Activo') ? 'Inactivo' : 'Activo';

            if ($nuevo === 'Activo' && ($prof['cargo'] ?? 'Docente') === 'Director') {
                $directorActual = self::existe_director_activo_model($cedula);
                if ($directorActual) {
                    $nomDir = trim(($directorActual['nombre_profesor'] ?? '') . ' ' . ($directorActual['apellidos'] ?? ''));
                    return json_encode([
                        "Alerta" => "simple",
                        "Titulo" => "Ya existe un Director activo",
                        "Texto"  => "No se puede reactivar a este Director porque ya existe un Director activo: $nomDir (C.I: " . $directorActual['cedula'] . ").",
                        "Tipo"   => "warning"
                    ], JSON_UNESCAPED_UNICODE);
                }
            }

            self::change_status_profesor_model($cedula, $nuevo);

            self::registrar_movimiento_model(
                'Profesores',
                'Cambiar estado',
                "Se cambió el estado de " . $prof['nombre_profesor'] . " " . $prof['apellidos'] . " (C.I: $cedula, " . ($prof['cargo'] ?? 'Docente') . ") a $nuevo.",
                $cedula
            );

            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "Estado cambiado",
                "Texto"  => "El registro ahora está " . $nuevo . ".",
                "Tipo"   => "success"
            ], JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error",
                "Texto"  => "No se pudo cambiar el estado: " . $e->getMessage(),
                "Tipo"   => "error"
            ], JSON_UNESCAPED_UNICODE);
        }
    }

    public function update_asignacion_curso_controller() {
        try {
            $id = (int)($_POST['id_asignacion_up'] ?? 0);
            $motor = (int)($_POST['codigo_motor_up'] ?? 0);
            $programa = (int)($_POST['codigo_programa_up'] ?? 0);
            $curso = (int)($_POST['codigo_curso_up'] ?? 0);
            $fecha = self::clean_string($_POST['fecha_registro_up'] ?? date('Y-m-d'));
            $obs = substr(self::clean_string($_POST['observacion_up'] ?? ''), 0, 255);
            $estado = self::clean_string($_POST['estado_asig_up'] ?? 'Activo');

            $asignacion = self::obtener_asignacion_curso_model($id);
            if (!$asignacion || !$curso || !$motor || !$programa) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Datos incompletos",
                    "Texto"  => "No se encontró el enlace o la selección de curso está incompleta.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }
            if (!$this->fecha_valida($fecha) || !in_array($estado, ["Activo", "Inactivo"], true)) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Datos inválidos",
                    "Texto"  => "Revise la fecha de registro y el estado del enlace.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }
            if (!self::validar_curso_para_asignacion_model($curso, $programa, $motor, $estado === "Activo")) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Curso no disponible",
                    "Texto"  => $estado === "Activo"
                        ? "Para activar el enlace, seleccione un curso, programa y motor activos."
                        : "Seleccione un curso que pertenezca al programa y motor indicados.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }
            if ($estado === "Activo") {
                $profesor = self::obtener_profesor_para_curso_model($asignacion['cedula_profesor']);
                if (!$profesor || ($profesor['estado'] ?? 'Inactivo') !== 'Activo') {
                    return json_encode([
                        "Alerta" => "simple",
                        "Titulo" => "Profesor no disponible",
                        "Texto"  => "Solo se pueden activar enlaces de profesores activos.",
                        "Tipo"   => "warning"
                    ], JSON_UNESCAPED_UNICODE);
                }
            }
            if ($estado === "Activo" && self::existe_asignacion_curso_model($asignacion['cedula_profesor'], $curso, $id)) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Enlace ya existente",
                    "Texto"  => "El profesor ya tiene una asignación activa para ese curso.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }

            self::update_asignacion_curso_model([
                "ID"          => $id,
                "Curso"       => $curso,
                "Fecha"       => $fecha,
                "Observacion" => $obs,
                "Estado"      => $estado
            ]);

            self::registrar_movimiento_model(
                'Profesor-Curso',
                'Modificar asignación',
                "Se actualizó la asignación #$id del profesor C.I: " . $asignacion['cedula_profesor'] . " al curso #$curso (estado: $estado).",
                (string)$id
            );

            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "Asignación actualizada",
                "Texto"  => "La asignación del profesor con el curso fue actualizada.",
                "Tipo"   => "success"
            ], JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error al actualizar asignación",
                "Texto"  => $e->getMessage(),
                "Tipo"   => "error"
            ], JSON_UNESCAPED_UNICODE);
        }
    }

    public function change_status_asignacion_curso_controller() {
        try {
            $id     = (int)($_POST['id_asignacion_status'] ?? 0);
            $asignacion = self::obtener_asignacion_curso_model($id);
            if (!$asignacion) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Asignación no encontrada",
                    "Texto"  => "No se pudo identificar la asignación al curso.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }
            $nuevo = ($asignacion['estado'] === 'Activo') ? 'Inactivo' : 'Activo';
            if ($nuevo === "Activo" && !self::validar_curso_para_asignacion_model(
                $asignacion['codigo_curso'],
                $asignacion['codigo_programa'],
                $asignacion['codigo_motor_asociado']
            )) {
                return json_encode([
                    "Alerta" => "simple",
                    "Titulo" => "Curso no disponible",
                    "Texto"  => "Active el curso, el programa y el motor antes de reactivar esta asignación.",
                    "Tipo"   => "warning"
                ], JSON_UNESCAPED_UNICODE);
            }
            if ($nuevo === "Activo") {
                $profesor = self::obtener_profesor_para_curso_model($asignacion['cedula_profesor']);
                if (!$profesor || ($profesor['estado'] ?? 'Inactivo') !== 'Activo') {
                    return json_encode([
                        "Alerta" => "simple",
                        "Titulo" => "Profesor no disponible",
                        "Texto"  => "Solo se pueden activar asignaciones de profesores activos.",
                        "Tipo"   => "warning"
                    ], JSON_UNESCAPED_UNICODE);
                }
                if (self::existe_asignacion_curso_model($asignacion['cedula_profesor'], $asignacion['codigo_curso'], $id)) {
                    return json_encode([
                        "Alerta" => "simple",
                        "Titulo" => "Enlace ya existente",
                        "Texto"  => "El profesor ya tiene otra asignación activa para ese curso.",
                        "Tipo"   => "warning"
                    ], JSON_UNESCAPED_UNICODE);
                }
            }

            self::change_status_asignacion_curso_model($id, $nuevo);

            self::registrar_movimiento_model(
                'Profesor-Curso',
                'Cambiar estado asignación',
                "Se cambió el estado de la asignación #$id (C.I: " . $asignacion['cedula_profesor'] . ", curso #" . $asignacion['codigo_curso'] . ") a $nuevo.",
                (string)$id
            );

            return json_encode([
                "Alerta" => "recargar",
                "Titulo" => "Estado actualizado",
                "Texto"  => "La asignación del curso ahora está " . $nuevo . ".",
                "Tipo"   => "success"
            ], JSON_UNESCAPED_UNICODE);
        } catch (Throwable $e) {
            return json_encode([
                "Alerta" => "simple",
                "Titulo" => "Error",
                "Texto"  => "No se pudo cambiar el estado del enlace.",
                "Tipo"   => "error"
            ], JSON_UNESCAPED_UNICODE);
        }
    }

    private function fecha_valida($fecha) {
        $valor = DateTime::createFromFormat('!Y-m-d', $fecha);
        return $valor && $valor->format('Y-m-d') === $fecha;
    }
}