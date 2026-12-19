<?php
if (!defined('APP_URL')) {
    $ruta_app = __DIR__ . '/../config/APP.php';
    if (file_exists($ruta_app)) {
        require_once $ruta_app;
    }
}
require_once __DIR__ . '/../config/session.php';
app_require_authenticated_session();
if (!app_refresh_current_role()) {
    $loginUrl = defined('APP_URL') ? APP_URL . 'login/' : '../';
    header('Location: ' . $loginUrl, true, 303);
    exit();
}

if (!class_exists('mainModel')) {
    $ruta_main = __DIR__ . '/../models/mainModel.php';
    if (file_exists($ruta_main)) {
        require_once $ruta_main;
    }
}

/* ==========================================================================
   1. MODELO: reporteMatriculaInicialModel (En el mismo archivo)
   ========================================================================== */
class reporteMatriculaInicialModel extends mainModel {

    protected static function tiene_columna($conexion, $tabla, $columna) {
        try {
            $sql = $conexion->prepare("
                SELECT COUNT(*)
                FROM information_schema.columns
                WHERE table_schema = DATABASE()
                  AND table_name = :Tabla
                  AND column_name = :Columna
            ");
            $sql->execute([':Tabla' => $tabla, ':Columna' => $columna]);
            return (int)$sql->fetchColumn() > 0;
        } catch (Throwable $e) {
            return false;
        }
    }

    protected static function obtener_datos_curso_lapso_model($cod_curso = 0, $codigo_lapso = 0) {
        $conexion = self::conectar();
        $info = [
            'nombre_curso' => '',
            'seccion_curso' => '',
            'turno_curso'  => '',
            'codigo_lapso' => '',
            'descripcion_lapso' => ''
        ];

        if ((int)$cod_curso > 0) {
            $sqlCurso = $conexion->prepare("
                SELECT codigo_curso, nombre_curso, seccion, turno
                FROM cursos
                WHERE codigo_curso = :cod_curso
                LIMIT 1
            ");
            $sqlCurso->bindValue(":cod_curso", (int)$cod_curso, PDO::PARAM_INT);
            $sqlCurso->execute();
            $rowCurso = $sqlCurso->fetch(PDO::FETCH_ASSOC);
            if ($rowCurso) {
                $info['nombre_curso'] = $rowCurso['nombre_curso'] ?? '';
                $info['seccion_curso'] = $rowCurso['seccion'] ?? '';
                $info['turno_curso']  = $rowCurso['turno'] ?? '';
            }
        }

        if ((int)$codigo_lapso > 0) {
            $sqlLapso = $conexion->prepare("
                SELECT codigo, descripcion_lapso
                FROM lapso
                WHERE codigo_lapso = :codigo_lapso
                LIMIT 1
            ");
            $sqlLapso->bindValue(":codigo_lapso", (int)$codigo_lapso, PDO::PARAM_INT);
            $sqlLapso->execute();
            $rowLapso = $sqlLapso->fetch(PDO::FETCH_ASSOC);
            if ($rowLapso) {
                $info['codigo_lapso']      = $rowLapso['codigo'] ?? '';
                $info['descripcion_lapso'] = $rowLapso['descripcion_lapso'] ?? '';
            }
        }

        return $info;
    }

    protected static function obtener_director_activo_model() {
        try {
            $conexion = self::conectar();
            if (!self::tiene_columna($conexion, 'profesor', 'cargo')) {
                return null;
            }
            $sql = $conexion->prepare("
                SELECT cedula, nombre_profesor, apellidos
                FROM profesor
                WHERE cargo = 'Director'
                  AND estado = 'Activo'
                LIMIT 1
            ");
            $sql->execute();
            $row = $sql->fetch(PDO::FETCH_ASSOC);
            return $row ?: null;
        } catch (Throwable $e) {
            return null;
        }
    }

    protected static function obtener_docente_curso_model($cod_curso = 0) {
        if ((int)$cod_curso <= 0) {
            return null;
        }
        try {
            $conexion = self::conectar();
            $sql = $conexion->prepare("
                SELECT p.cedula, p.nombre_profesor, p.apellidos
                FROM profesor_curso pc
                INNER JOIN profesor p ON p.cedula = pc.cedula_profesor
                WHERE pc.codigo_curso = :cod_curso
                  AND pc.estado = 'Activo'
                  AND p.estado = 'Activo'
                ORDER BY pc.id_asignacion DESC
                LIMIT 1
            ");
            $sql->bindValue(':cod_curso', (int)$cod_curso, PDO::PARAM_INT);
            $sql->execute();
            $row = $sql->fetch(PDO::FETCH_ASSOC);
            return $row ?: null;
        } catch (Throwable $e) {
            return null;
        }
    }

    protected static function obtener_estudiantes_matricula_model($cod_curso = 0, $codigo_lapso = 0, $turno = '') {
        if ((int)$cod_curso <= 0) {
            return [];
        }

        $conexion = self::conectar();
        $filtroArchEst = self::tiene_columna($conexion, 'estudiante', 'archivado') ? " AND COALESCE(e.archivado, 0) = 0 " : "";
        $filtroArchPl  = self::tiene_columna($conexion, 'planilla', 'archivado') ? " AND COALESCE(p.archivado, 0) = 0 " : "";
        $turnoTrim     = trim((string)$turno);

        if ($turnoTrim !== '') {
            $condicionCurso = "((p.cod_curso = :cod_curso_1 AND LOWER(TRIM(COALESCE(p.turno, ''))) = LOWER(:turno_1)) OR (p.cod_curso_2 = :cod_curso_2 AND LOWER(TRIM(COALESCE(p.turno_2, ''))) = LOWER(:turno_2)))";
        } else {
            $condicionCurso = "(p.cod_curso = :cod_curso_1 OR p.cod_curso_2 = :cod_curso_2)";
        }

        $sql = $conexion->prepare("
            SELECT DISTINCT
                   e.cedula,
                   e.apellidos,
                   e.nombres,
                   e.fecha_nacimiento,
                   e.sexo,
                   e.lugar_nacimiento
            FROM planilla p
            INNER JOIN estudiante e ON p.cod_estudiante = e.cedula
            WHERE {$condicionCurso}
              AND (:codigo_lapso_todos = 0 OR p.codigo_lapso = :codigo_lapso_filtro)
              AND e.estado = 'Activo'
              AND p.estado = 'Activo'
              {$filtroArchEst}
              {$filtroArchPl}
            ORDER BY e.apellidos ASC, e.nombres ASC
            LIMIT 35
        ");
        $sql->bindValue(':cod_curso_1', (int)$cod_curso, PDO::PARAM_INT);
        $sql->bindValue(':cod_curso_2', (int)$cod_curso, PDO::PARAM_INT);
        $sql->bindValue(':codigo_lapso_todos', (int)$codigo_lapso, PDO::PARAM_INT);
        $sql->bindValue(':codigo_lapso_filtro', (int)$codigo_lapso, PDO::PARAM_INT);
        if ($turnoTrim !== '') {
            $sql->bindValue(':turno_1', $turnoTrim, PDO::PARAM_STR);
            $sql->bindValue(':turno_2', $turnoTrim, PDO::PARAM_STR);
        }
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    protected static function contar_estudiantes_matricula_model($cod_curso = 0, $codigo_lapso = 0, $turno = '') {
        if ((int)$cod_curso <= 0) {
            return 0;
        }

        $conexion = self::conectar();
        $filtroArchEst = self::tiene_columna($conexion, 'estudiante', 'archivado') ? " AND COALESCE(e.archivado, 0) = 0 " : "";
        $filtroArchPl  = self::tiene_columna($conexion, 'planilla', 'archivado') ? " AND COALESCE(p.archivado, 0) = 0 " : "";
        $turnoTrim     = trim((string)$turno);

        if ($turnoTrim !== '') {
            $condicionCurso = "((p.cod_curso = :cod_curso_1 AND LOWER(TRIM(COALESCE(p.turno, ''))) = LOWER(:turno_1)) OR (p.cod_curso_2 = :cod_curso_2 AND LOWER(TRIM(COALESCE(p.turno_2, ''))) = LOWER(:turno_2)))";
        } else {
            $condicionCurso = "(p.cod_curso = :cod_curso_1 OR p.cod_curso_2 = :cod_curso_2)";
        }

        $sql = $conexion->prepare("
            SELECT COUNT(DISTINCT p.cod_estudiante)
            FROM planilla p
            INNER JOIN estudiante e ON p.cod_estudiante = e.cedula
            WHERE {$condicionCurso}
              AND (:codigo_lapso_todos = 0 OR p.codigo_lapso = :codigo_lapso_filtro)
              AND e.estado = 'Activo'
              AND p.estado = 'Activo'
              {$filtroArchEst}
              {$filtroArchPl}
        ");
        $sql->bindValue(':cod_curso_1', (int)$cod_curso, PDO::PARAM_INT);
        $sql->bindValue(':cod_curso_2', (int)$cod_curso, PDO::PARAM_INT);
        $sql->bindValue(':codigo_lapso_todos', (int)$codigo_lapso, PDO::PARAM_INT);
        $sql->bindValue(':codigo_lapso_filtro', (int)$codigo_lapso, PDO::PARAM_INT);
        if ($turnoTrim !== '') {
            $sql->bindValue(':turno_1', $turnoTrim, PDO::PARAM_STR);
            $sql->bindValue(':turno_2', $turnoTrim, PDO::PARAM_STR);
        }
        $sql->execute();
        return (int)$sql->fetchColumn();
    }
}

/* ==========================================================================
   2. CONTROLADOR: reporteMatriculaInicialController (En el mismo archivo)
   ========================================================================== */
class reporteMatriculaInicialController extends reporteMatriculaInicialModel {

    public function preparar_datos_matricula_controller($cod_curso = 0, $codigo_lapso = 0, $turno = '', $postData = []) {
        $info_curso      = self::obtener_datos_curso_lapso_model($cod_curso, $codigo_lapso);
        $inscritos       = self::obtener_estudiantes_matricula_model($cod_curso, $codigo_lapso, $turno);
        $total_inscritos = self::contar_estudiantes_matricula_model($cod_curso, $codigo_lapso, $turno);
        $director_activo = self::obtener_director_activo_model();
        $docente_curso   = self::obtener_docente_curso_model($cod_curso);
        $anio_actual     = (int)date('Y');

        $director_nombre_auto = '';
        $director_ci_auto     = '';
        if ($director_activo) {
            $director_nombre_auto = trim(($director_activo['apellidos'] ?? '') . ' ' . ($director_activo['nombre_profesor'] ?? ''));
            $director_ci_auto     = trim((string)($director_activo['cedula'] ?? ''));
        }

        $docente_nombre_auto = '';
        $docente_ci_auto     = '';
        if ($docente_curso) {
            $docente_nombre_auto = trim(($docente_curso['apellidos'] ?? '') . ' ' . ($docente_curso['nombre_profesor'] ?? ''));
            $docente_ci_auto     = trim((string)($docente_curso['cedula'] ?? ''));
        }

        // Preparar las 35 filas de la tabla (01 a 35)
        $filas_estudiantes = [];
        for ($i = 0; $i < 35; $i++) {
            $nro_str = str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT);
            $fila = [
                'nro'       => $nro_str,
                'cedula'    => '',
                'apellidos' => '',
                'nombres'   => '',
                'ef'        => '',
                'sexo'      => '',
                'dia'       => '',
                'mes'       => '',
                'anio'      => '',
                'rg'        => '',
                'rp'        => ''
            ];

            if (isset($inscritos[$i])) {
                $est = $inscritos[$i];
                $fila['cedula']    = trim((string)($est['cedula'] ?? ''));
                $fila['apellidos'] = trim((string)($est['apellidos'] ?? ''));
                $fila['nombres']   = trim((string)($est['nombres'] ?? ''));
                $fila['sexo']      = strtoupper(substr(trim((string)($est['sexo'] ?? '')), 0, 1));
                $fila['rg']        = 'X';

                $fn = trim((string)($est['fecha_nacimiento'] ?? ''));
                if ($fn !== '' && $fn !== '0000-00-00') {
                    $ts = strtotime($fn);
                    if ($ts !== false) {
                        $fila['dia']  = date('d', $ts);
                        $fila['mes']  = date('m', $ts);
                        $fila['anio'] = date('Y', $ts);
                    }
                }
            }

            $filas_estudiantes[$i] = $fila;
        }

        $datos = [
            'cod_curso'               => (int)$cod_curso,
            'codigo_lapso'            => (int)$codigo_lapso,
            'turno'                   => $turno,
            'titulo_principal'        => 'MATRÍCULA INICIAL',
            'subtitulo_modalidad'     => '(MODALIDAD DE ADULTOS EMPRENDIMIENTO)',
            'codigo_formato'          => 'RR-DEA-07-04',
            'plan_estudio'            => '',
            'codigo_plan'             => '',
            'anio_escolar'            => $anio_actual . '/' . ($anio_actual + 1),
            'mes_anio'                => '',
            'inst_linea_extra'        => '',
            'inst_codigo'             => 'ON11941814',
            'inst_denominacion'       => 'ESCUELA PARA EL EMPRENDIMIENTO AMALIA MORANDI',
            'inst_direccion'          => 'AVENIDA 3 ESQUINA CALLE 6 SECTOR CENTRO I',
            'inst_telefono'           => '02563211521',
            'inst_municipio'          => 'TUREN',
            'inst_entidad'            => 'PORTUGUESA',
            'inst_cdcee'              => 'PORTUGUESA',
            'perfil_seccion'          => trim(($info_curso['nombre_curso'] ?? '') . (($info_curso['seccion_curso'] ?? '') !== '' ? ' - Sección ' . $info_curso['seccion_curso'] : '')),
            'num_estudiantes_seccion' => $total_inscritos > 0 ? (string)$total_inscritos : '',
            'num_estudiantes_pagina'  => $inscritos ? (string)count($inscritos) : '',
            'observacion_1'           => '',
            'observacion_2'           => '',
            'fecha_remision'          => '',
            'director_nombre'         => $director_nombre_auto,
            'director_ci'             => $director_ci_auto,
            'director_firma'          => '',
            'sello_institucion_1'     => 'SELLO DE LA',
            'sello_institucion_2'     => 'INSTITUCION EDUCATIVA',
            'fecha_recepcion'         => '',
            'receptor_nombre'         => '',
            'receptor_ci'             => '',
            'receptor_firma'          => '',
            'sello_cdcee_1'           => 'SELLO DEL CENTRO DE',
            'sello_cdcee_2'           => 'DESARROLLO DE LA',
            'sello_cdcee_3'           => 'CALIDAD EDUCATIVA',
            'sello_cdcee_4'           => 'ESTADAL',
            'docente_nombre'          => $docente_nombre_auto,
            'docente_ci'              => $docente_ci_auto,
            'docente_firma'           => '',
            'estudiantes'             => $filas_estudiantes
        ];

        // Sobrescribir con los datos editados enviados por POST
        if (!empty($postData)) {
            foreach ($datos as $key => $val) {
                if ($key === 'estudiantes') {
                    continue;
                }
                if (isset($postData[$key]) && !is_array($postData[$key])) {
                    $datos[$key] = trim((string)$postData[$key]);
                }
            }

            if (isset($postData['estudiantes']) && is_array($postData['estudiantes'])) {
                for ($i = 0; $i < 35; $i++) {
                    if (isset($postData['estudiantes'][$i]) && is_array($postData['estudiantes'][$i])) {
                        foreach ($datos['estudiantes'][$i] as $campo => $valor_defecto) {
                            if (isset($postData['estudiantes'][$i][$campo])) {
                                $datos['estudiantes'][$i][$campo] = trim((string)$postData['estudiantes'][$i][$campo]);
                            }
                        }
                    }
                }
            }
        }

        return $datos;
    }
}

/* ==========================================================================
   3. INICIALIZAR DATOS
   ========================================================================== */
$cod_curso    = isset($cod_curso_req)    ? (int)$cod_curso_req    : (int)($_REQUEST['cod_curso'] ?? ($_REQUEST['codigo_curso'] ?? 0));
$codigo_lapso = isset($codigo_lapso_req) ? (int)$codigo_lapso_req : (int)($_REQUEST['codigo_lapso'] ?? ($_REQUEST['lapso'] ?? 0));
$turno        = isset($turno_req)        ? trim($turno_req)       : trim($_REQUEST['turno'] ?? '');
$modo         = isset($modo_req)         ? $modo_req              : ($_REQUEST['modo'] ?? 'editar');

$ins_reporte  = new reporteMatriculaInicialController();
$d            = $ins_reporte->preparar_datos_matricula_controller($cod_curso, $codigo_lapso, $turno, $_POST);

/* ==========================================================================
   4. VISTA EDITABLE EN PANTALLA (IDÉNTICA AL FORMATO FÍSICO RR-DEA-07-04)
   ========================================================================== */
if ($modo !== 'pdf'):
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Matrícula Inicial - RR-DEA-07-04</title>
  <style>
    * { box-sizing: border-box; }
    body {
      margin: 0;
      padding: 0;
      background-color: #d9dce2;
      font-family: Arial, Helvetica, sans-serif;
      color: #000;
    }
    .barra-superior {
      background-color: #1e293b;
      color: #fff;
      padding: 10px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 100;
      font-size: 13px;
    }
    .barra-superior .btn-accion {
      background-color: #ffb300;
      color: #000;
      border: none;
      padding: 8px 16px;
      font-weight: bold;
      border-radius: 4px;
      cursor: pointer;
      font-size: 13px;
      margin-left: 8px;
    }
    .barra-superior .btn-accion:hover {
      background-color: #e6a100;
    }
    .hoja-a4 {
      width: 210mm;
      min-height: 297mm;
      margin: 16px auto;
      background: #fff;
      padding: 7mm 12mm 8mm 12mm;
      box-shadow: 0 4px 18px rgba(0,0,0,0.25);
    }

    /* ENCABEZADO Y SECCIÓN I */
    .cabecera-top {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      width: 100%;
    }
    .logo-box {
      width: 34%;
      padding-top: 2px;
    }
    .logo-box img {
      width: 100%;
      max-height: 15mm;
      object-fit: contain;
      object-position: left top;
    }
    .titulos-derecha {
      width: 65%;
      text-align: center;
      line-height: 1.25;
    }
    .input-titulo {
      border: none;
      text-align: center;
      font-family: inherit;
      font-weight: bold;
      background: transparent;
      color: #000;
      width: 100%;
      outline: none;
      padding: 0;
    }
    .input-titulo:focus { background-color: #fff9db; }
    .subrayado { text-decoration: underline; }

    .bloque-seccion-i {
      margin-left: 34%;
      width: 66%;
      margin-top: 3px;
      margin-bottom: 4px;
    }

    /* FILAS Y LÍNEAS EDITABLES */
    .fila-form {
      display: flex;
      align-items: flex-end;
      width: 100%;
      height: 17px;
      font-size: 10px;
      white-space: nowrap;
      margin-bottom: 1px;
    }
    .lbl {
      padding-right: 3px;
      line-height: 15px;
    }
    .lbl-bold {
      font-weight: bold;
      padding-right: 3px;
      line-height: 15px;
    }
    .linea-input {
      border: none;
      border-bottom: 1px solid #000;
      height: 15px;
      font-size: 10px;
      font-family: inherit;
      padding: 0 3px;
      background: transparent;
      color: #000;
      outline: none;
    }
    .linea-input:focus { background-color: #fff9db; }

    .titulo-seccion {
      font-weight: bold;
      font-size: 10px;
      margin-top: 3px;
      margin-bottom: 1px;
    }

    /* TABLA IV. DATOS DE IDENTIFICACIÓN DEL ESTUDIANTE */
    .tabla-matricula {
      width: 100%;
      border-collapse: collapse;
      table-layout: fixed;
      margin-top: 2px;
    }
    .tabla-matricula th,
    .tabla-matricula td {
      border: 1px solid #000;
      padding: 0;
      font-size: 9.5px;
      height: 15.5px;
      text-align: center;
      vertical-align: middle;
    }
    .tabla-matricula thead th {
      font-weight: normal;
      line-height: 1.1;
      height: 16px;
    }
    .th-sexo-wrap {
      position: relative;
      height: 32px;
      width: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .th-sexo-rotado {
      transform: rotate(-90deg);
      white-space: nowrap;
      display: inline-block;
      font-size: 9.5px;
    }
    .celda-input {
      width: 100%;
      height: 14.5px;
      border: none;
      padding: 0 2px;
      font-size: 9.5px;
      font-family: inherit;
      background: transparent;
      color: #000;
      outline: none;
      text-align: center;
    }
    .celda-input.texto-izq {
      text-align: left;
      padding-left: 3px;
    }
    .celda-input:focus {
      background-color: #fff9db;
    }

    /* SECCIÓN V. OBSERVACIONES */
    .tabla-observaciones {
      width: 100%;
      border-collapse: collapse;
      margin-top: 2px;
    }
    .tabla-observaciones td {
      border: 1px solid #000;
      height: 16px;
      padding: 0;
    }

    /* SECCIÓN VI, VII Y DOCENTE DEL CURSO */
    .tabla-firmas {
      width: 100%;
      border-collapse: collapse;
      table-layout: fixed;
      margin-top: 7px;
    }
    .tabla-firmas td {
      border: 1px solid #000;
      padding: 0 4px;
      font-size: 9.8px;
      height: 16px;
      vertical-align: middle;
    }
    .tabla-docente {
      width: 100%;
      border-collapse: collapse;
      table-layout: fixed;
      margin-top: 5px;
    }
    .tabla-docente td {
      border: 1px solid #000;
      padding: 2px 5px;
      font-size: 9.8px;
      vertical-align: middle;
    }
    .celda-sello {
      text-align: center;
      vertical-align: middle !important;
      padding: 4px !important;
    }
    .input-sello {
      width: 100%;
      border: none;
      text-align: center;
      font-size: 9px;
      font-family: inherit;
      background: transparent;
      color: #000;
      outline: none;
      padding: 1px 0;
    }
    .input-sello:focus { background-color: #fff9db; }

    @media print {
      body { background: #fff; }
      .barra-superior { display: none !important; }
      .hoja-a4 {
        margin: 0;
        box-shadow: none;
        width: 100%;
        min-height: auto;
        padding: 4mm 8mm;
      }
    }
  </style>
</head>
<body>

  <form action="" method="POST">
    <input type="hidden" name="cod_curso" value="<?php echo (int)$d['cod_curso']; ?>">
    <input type="hidden" name="codigo_lapso" value="<?php echo (int)$d['codigo_lapso']; ?>">
    <input type="hidden" name="turno" value="<?php echo htmlspecialchars($d['turno'], ENT_QUOTES, 'UTF-8'); ?>">
    <input type="hidden" name="modo" value="pdf">

    <div class="barra-superior">
      <div>
        <strong>MATRÍCULA INICIAL EDITABLE (RR-DEA-07-04)</strong> — Director y Docente del curso cargados automáticamente (sin firma). Todos los campos son editables.
      </div>
      <div>
        <button type="submit" class="btn-accion">Generar PDF (tFPDF)</button>
        <button type="button" class="btn-accion" style="background:#fff;" onclick="window.print();">Imprimir Directo</button>
      </div>
    </div>

    <div class="hoja-a4">
      <!-- ENCABEZADO SUPERIOR -->
      <div class="cabecera-top">
        <div class="logo-box">
          <img src="<?php echo APP_URL; ?>views/assets/images/brand_icons/logo-educacion-ministerio-header.png" alt="Ministerio del Poder Popular para la Educación">
        </div>
        <div class="titulos-derecha">
          <input type="text" name="titulo_principal" class="input-titulo subrayado" style="font-size: 11.5px;" value="<?php echo htmlspecialchars($d['titulo_principal'], ENT_QUOTES, 'UTF-8'); ?>">
          <input type="text" name="subtitulo_modalidad" class="input-titulo subrayado" style="font-size: 11px;" value="<?php echo htmlspecialchars($d['subtitulo_modalidad'], ENT_QUOTES, 'UTF-8'); ?>">
          <div style="font-weight: bold; font-size: 10.5px; margin-top: 1px;">
            Código del Formato:<input type="text" name="codigo_formato" class="input-titulo" style="width: 115px; font-size: 10.5px; text-align: left;" value="<?php echo htmlspecialchars($d['codigo_formato'], ENT_QUOTES, 'UTF-8'); ?>">
          </div>
        </div>
      </div>

      <!-- I. PLAN DE ESTUDIO -->
      <div class="bloque-seccion-i">
        <div class="fila-form">
          <span class="lbl-bold">I. Plan de Estudio:</span>
          <input type="text" name="plan_estudio" class="linea-input" style="flex: 1;" value="<?php echo htmlspecialchars($d['plan_estudio'], ENT_QUOTES, 'UTF-8'); ?>">
          <span class="lbl-bold" style="padding-left: 6px;">CODIGO:</span>
          <input type="text" name="codigo_plan" class="linea-input" style="width: 24%; text-align: center;" value="<?php echo htmlspecialchars($d['codigo_plan'], ENT_QUOTES, 'UTF-8'); ?>">
        </div>
        <div class="fila-form">
          <span class="lbl-bold">Año Escolar:</span>
          <input type="text" name="anio_escolar" class="linea-input" style="width: 21%; text-align: center;" value="<?php echo htmlspecialchars($d['anio_escolar'], ENT_QUOTES, 'UTF-8'); ?>">
          <span style="width: 17%;"></span>
          <span class="lbl-bold">Mes y Año:</span>
          <input type="text" name="mes_anio" class="linea-input" style="flex: 1; text-align: center;" value="<?php echo htmlspecialchars($d['mes_anio'], ENT_QUOTES, 'UTF-8'); ?>">
        </div>
      </div>

      <!-- II. DATOS DE LA INSTITUCIÓN EDUCATIVA -->
      <div class="fila-form" style="margin-top: 2px;">
        <span class="lbl-bold" style="width: 37%;">II. Datos de la Institución Educativa:</span>
        <input type="text" name="inst_linea_extra" class="linea-input" style="flex: 1;" value="<?php echo htmlspecialchars($d['inst_linea_extra'], ENT_QUOTES, 'UTF-8'); ?>">
      </div>

      <div class="fila-form">
        <span class="lbl">Código:</span>
        <input type="text" name="inst_codigo" class="linea-input" style="width: 17%; text-align: center;" value="<?php echo htmlspecialchars($d['inst_codigo'], ENT_QUOTES, 'UTF-8'); ?>">
        <span class="lbl" style="padding-left: 6px;">Denominación y Epónimo:</span>
        <input type="text" name="inst_denominacion" class="linea-input" style="flex: 1; text-align: center;" value="<?php echo htmlspecialchars($d['inst_denominacion'], ENT_QUOTES, 'UTF-8'); ?>">
      </div>

      <div class="fila-form">
        <span class="lbl">Dirección:</span>
        <input type="text" name="inst_direccion" class="linea-input" style="flex: 1; padding-left: 12px;" value="<?php echo htmlspecialchars($d['inst_direccion'], ENT_QUOTES, 'UTF-8'); ?>">
        <span class="lbl" style="padding-left: 6px;">Teléfono:</span>
        <input type="text" name="inst_telefono" class="linea-input" style="width: 20%; text-align: center;" value="<?php echo htmlspecialchars($d['inst_telefono'], ENT_QUOTES, 'UTF-8'); ?>">
      </div>

      <div class="fila-form">
        <span class="lbl">Municipio:</span>
        <input type="text" name="inst_municipio" class="linea-input" style="width: 25%; text-align: center;" value="<?php echo htmlspecialchars($d['inst_municipio'], ENT_QUOTES, 'UTF-8'); ?>">
        <span class="lbl" style="padding-left: 6px;">Entidad Federal:</span>
        <input type="text" name="inst_entidad" class="linea-input" style="width: 25%;" value="<?php echo htmlspecialchars($d['inst_entidad'], ENT_QUOTES, 'UTF-8'); ?>">
        <span class="lbl" style="padding-left: 6px;">CDCEE</span>
        <input type="text" name="inst_cdcee" class="linea-input" style="flex: 1; text-align: center;" value="<?php echo htmlspecialchars($d['inst_cdcee'], ENT_QUOTES, 'UTF-8'); ?>">
      </div>

      <!-- III. IDENTIFICACIÓN DEL CURSO -->
      <div class="titulo-seccion">III.&nbsp;&nbsp;&nbsp;&nbsp;Identificación del Curso</div>

      <div class="fila-form">
        <span class="lbl">Perfil y Sección:</span>
        <input type="text" name="perfil_seccion" class="linea-input" style="width: 24%; text-align: center;" value="<?php echo htmlspecialchars($d['perfil_seccion'], ENT_QUOTES, 'UTF-8'); ?>">
        <span class="lbl" style="padding-left: 8px;">Nº de Estudiantes de la Sección:</span>
        <input type="text" name="num_estudiantes_seccion" class="linea-input" style="width: 7%; text-align: center;" value="<?php echo htmlspecialchars($d['num_estudiantes_seccion'], ENT_QUOTES, 'UTF-8'); ?>">
        <span class="lbl" style="padding-left: 12px;">Nº de Estudiantes en esta Página:</span>
        <input type="text" name="num_estudiantes_pagina" class="linea-input" style="flex: 1; text-align: center;" value="<?php echo htmlspecialchars($d['num_estudiantes_pagina'], ENT_QUOTES, 'UTF-8'); ?>">
      </div>

      <!-- IV. DATOS DE IDENTIFICACIÓN DEL ESTUDIANTE -->
      <div class="titulo-seccion">IV. Datos de Identificacion del Estudiante:</div>

      <table class="tabla-matricula">
        <colgroup>
          <col style="width: 3.76%;">
          <col style="width: 19.35%;">
          <col style="width: 20.97%;">
          <col style="width: 20.97%;">
          <col style="width: 4.84%;">
          <col style="width: 3.76%;">
          <col style="width: 4.30%;">
          <col style="width: 4.30%;">
          <col style="width: 5.91%;">
          <col style="width: 5.91%;">
          <col style="width: 5.91%;">
        </colgroup>
        <thead>
          <tr>
            <th rowspan="2">Nº</th>
            <th rowspan="2">Cédula de Identidad o<br>Cedula Escolar</th>
            <th rowspan="2">Apellidos</th>
            <th rowspan="2">Nombres</th>
            <th rowspan="2">E.F.</th>
            <th rowspan="2">
              <div class="th-sexo-wrap"><span class="th-sexo-rotado">Sexo</span></div>
            </th>
            <th colspan="3">Fecha de Nac.</th>
            <th colspan="2">Escolaridad</th>
          </tr>
          <tr>
            <th>Día</th>
            <th>Mes</th>
            <th>Año</th>
            <th>RG</th>
            <th>RP</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($d['estudiantes'] as $idx => $est): ?>
          <tr>
            <td><input type="text" name="estudiantes[<?php echo $idx; ?>][nro]" class="celda-input" value="<?php echo htmlspecialchars($est['nro'], ENT_QUOTES, 'UTF-8'); ?>"></td>
            <td><input type="text" name="estudiantes[<?php echo $idx; ?>][cedula]" class="celda-input" value="<?php echo htmlspecialchars($est['cedula'], ENT_QUOTES, 'UTF-8'); ?>"></td>
            <td><input type="text" name="estudiantes[<?php echo $idx; ?>][apellidos]" class="celda-input texto-izq" value="<?php echo htmlspecialchars($est['apellidos'], ENT_QUOTES, 'UTF-8'); ?>"></td>
            <td><input type="text" name="estudiantes[<?php echo $idx; ?>][nombres]" class="celda-input texto-izq" value="<?php echo htmlspecialchars($est['nombres'], ENT_QUOTES, 'UTF-8'); ?>"></td>
            <td><input type="text" name="estudiantes[<?php echo $idx; ?>][ef]" class="celda-input" value="<?php echo htmlspecialchars($est['ef'], ENT_QUOTES, 'UTF-8'); ?>"></td>
            <td><input type="text" name="estudiantes[<?php echo $idx; ?>][sexo]" class="celda-input" maxlength="2" value="<?php echo htmlspecialchars($est['sexo'], ENT_QUOTES, 'UTF-8'); ?>"></td>
            <td><input type="text" name="estudiantes[<?php echo $idx; ?>][dia]" class="celda-input" maxlength="2" value="<?php echo htmlspecialchars($est['dia'], ENT_QUOTES, 'UTF-8'); ?>"></td>
            <td><input type="text" name="estudiantes[<?php echo $idx; ?>][mes]" class="celda-input" maxlength="2" value="<?php echo htmlspecialchars($est['mes'], ENT_QUOTES, 'UTF-8'); ?>"></td>
            <td><input type="text" name="estudiantes[<?php echo $idx; ?>][anio]" class="celda-input" maxlength="4" value="<?php echo htmlspecialchars($est['anio'], ENT_QUOTES, 'UTF-8'); ?>"></td>
            <td><input type="text" name="estudiantes[<?php echo $idx; ?>][rg]" class="celda-input" maxlength="2" value="<?php echo htmlspecialchars($est['rg'], ENT_QUOTES, 'UTF-8'); ?>"></td>
            <td><input type="text" name="estudiantes[<?php echo $idx; ?>][rp]" class="celda-input" maxlength="2" value="<?php echo htmlspecialchars($est['rp'], ENT_QUOTES, 'UTF-8'); ?>"></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>

      <!-- V. OBSERVACIONES -->
      <div class="titulo-seccion" style="margin-top: 3px;">V. Observaciones:</div>
      <table class="tabla-observaciones">
        <tr>
          <td><input type="text" name="observacion_1" class="celda-input texto-izq" value="<?php echo htmlspecialchars($d['observacion_1'], ENT_QUOTES, 'UTF-8'); ?>"></td>
        </tr>
        <tr>
          <td><input type="text" name="observacion_2" class="celda-input texto-izq" value="<?php echo htmlspecialchars($d['observacion_2'], ENT_QUOTES, 'UTF-8'); ?>"></td>
        </tr>
      </table>

      <!-- VI. FECHA DE REMISIÓN (DIRECTOR) Y VII. FECHA DE RECEPCIÓN -->
      <table class="tabla-firmas">
        <colgroup>
          <col style="width: 25.8%;">
          <col style="width: 24.2%;">
          <col style="width: 28.5%;">
          <col style="width: 21.5%;">
        </colgroup>
        <tr>
          <td colspan="2">
            <div style="display: flex; align-items: center;">
              <strong style="white-space: nowrap; padding-right: 4px;">VI.&nbsp;&nbsp;Fecha de Remisión:</strong>
              <input type="text" name="fecha_remision" class="celda-input texto-izq" value="<?php echo htmlspecialchars($d['fecha_remision'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>
          </td>
          <td colspan="2">
            <div style="display: flex; align-items: center;">
              <strong style="white-space: nowrap; padding-right: 4px;">VII. Fecha de Recepción:</strong>
              <input type="text" name="fecha_recepcion" class="celda-input texto-izq" value="<?php echo htmlspecialchars($d['fecha_recepcion'], ENT_QUOTES, 'UTF-8'); ?>">
            </div>
          </td>
        </tr>
        <tr>
          <td style="text-align: center; font-weight: bold;">Director(a)</td>
          <td rowspan="6" class="celda-sello">
            <input type="text" name="sello_institucion_1" class="input-sello" value="<?php echo htmlspecialchars($d['sello_institucion_1'], ENT_QUOTES, 'UTF-8'); ?>">
            <input type="text" name="sello_institucion_2" class="input-sello" value="<?php echo htmlspecialchars($d['sello_institucion_2'], ENT_QUOTES, 'UTF-8'); ?>">
          </td>
          <td style="font-weight: bold;">Funcionario Receptor</td>
          <td rowspan="6" class="celda-sello">
            <input type="text" name="sello_cdcee_1" class="input-sello" value="<?php echo htmlspecialchars($d['sello_cdcee_1'], ENT_QUOTES, 'UTF-8'); ?>">
            <input type="text" name="sello_cdcee_2" class="input-sello" value="<?php echo htmlspecialchars($d['sello_cdcee_2'], ENT_QUOTES, 'UTF-8'); ?>">
            <input type="text" name="sello_cdcee_3" class="input-sello" value="<?php echo htmlspecialchars($d['sello_cdcee_3'], ENT_QUOTES, 'UTF-8'); ?>">
            <input type="text" name="sello_cdcee_4" class="input-sello" value="<?php echo htmlspecialchars($d['sello_cdcee_4'], ENT_QUOTES, 'UTF-8'); ?>">
          </td>
        </tr>
        <tr>
          <td style="font-weight: bold;">Apellidos y Nombres:</td>
          <td style="font-weight: bold;">Apellidos y Nombres:</td>
        </tr>
        <tr>
          <td><input type="text" name="director_nombre" class="celda-input texto-izq" value="<?php echo htmlspecialchars($d['director_nombre'], ENT_QUOTES, 'UTF-8'); ?>"></td>
          <td><input type="text" name="receptor_nombre" class="celda-input texto-izq" value="<?php echo htmlspecialchars($d['receptor_nombre'], ENT_QUOTES, 'UTF-8'); ?>"></td>
        </tr>
        <tr>
          <td style="font-weight: bold;">Número de C.I.:</td>
          <td style="font-weight: bold;">Número de C.I.:</td>
        </tr>
        <tr>
          <td><input type="text" name="director_ci" class="celda-input texto-izq" value="<?php echo htmlspecialchars($d['director_ci'], ENT_QUOTES, 'UTF-8'); ?>"></td>
          <td><input type="text" name="receptor_ci" class="celda-input texto-izq" value="<?php echo htmlspecialchars($d['receptor_ci'], ENT_QUOTES, 'UTF-8'); ?>"></td>
        </tr>
        <tr>
          <td style="vertical-align: top; padding-top: 2px; height: 34px;">
            <div style="font-weight: bold; margin-bottom: 2px;">Firma:</div>
            <input type="text" name="director_firma" class="celda-input texto-izq" value="<?php echo htmlspecialchars($d['director_firma'], ENT_QUOTES, 'UTF-8'); ?>">
          </td>
          <td style="vertical-align: top; padding-top: 2px; height: 34px;">
            <div style="font-weight: bold; margin-bottom: 2px;">Firma:</div>
            <input type="text" name="receptor_firma" class="celda-input texto-izq" value="<?php echo htmlspecialchars($d['receptor_firma'], ENT_QUOTES, 'UTF-8'); ?>">
          </td>
        </tr>
      </table>

      <!-- DOCENTE ASIGNADO AL CURSO (AUTORELLENADO SIN FIRMA) -->
      <table class="tabla-docente">
        <colgroup>
          <col style="width: 48%;">
          <col style="width: 24%;">
          <col style="width: 28%;">
        </colgroup>
        <tr>
          <td colspan="3" style="font-weight: bold; text-align: center; background: #f8f9fa;">Docente del Curso</td>
        </tr>
        <tr>
          <td style="font-weight: bold;">Apellidos y Nombres:</td>
          <td style="font-weight: bold;">Número de C.I.:</td>
          <td style="font-weight: bold;">Firma:</td>
        </tr>
        <tr>
          <td style="height: 24px;">
            <input type="text" name="docente_nombre" class="celda-input texto-izq" value="<?php echo htmlspecialchars($d['docente_nombre'], ENT_QUOTES, 'UTF-8'); ?>">
          </td>
          <td style="height: 24px;">
            <input type="text" name="docente_ci" class="celda-input" value="<?php echo htmlspecialchars($d['docente_ci'], ENT_QUOTES, 'UTF-8'); ?>">
          </td>
          <td style="height: 24px;">
            <input type="text" name="docente_firma" class="celda-input texto-izq" value="<?php echo htmlspecialchars($d['docente_firma'], ENT_QUOTES, 'UTF-8'); ?>">
          </td>
        </tr>
      </table>

    </div>
  </form>

</body>
</html>
<?php
exit();
endif;

/* ==========================================================================
   5. GENERACIÓN DEL PDF CON tFPDF (IDÉNTICO AL FORMATO RR-DEA-07-04)
   ========================================================================== */
require_once __DIR__ . '/tfpdf/tfpdf.php';

$archivos_mtx = glob(__DIR__ . '/tfpdf/font/unifont/*.mtx.php') ?: [];
foreach ($archivos_mtx as $archivo_mtx) {
    unset($ttffile);
    include($archivo_mtx);
    if (isset($ttffile) && !file_exists($ttffile)) {
        @unlink($archivo_mtx);
        @unlink(str_replace('.mtx.php', '.cw.dat', $archivo_mtx));
    }
}

class PDF_MatriculaInicial extends tFPDF {
    protected $angle = 0;

    function Rotate($angle, $x = -1, $y = -1) {
        if ($x == -1) {
            $x = $this->x;
        }
        if ($y == -1) {
            $y = $this->y;
        }
        if ($this->angle != 0) {
            $this->_out('Q');
        }
        $this->angle = $angle;
        if ($angle != 0) {
            $angle *= M_PI / 180;
            $c = cos($angle);
            $s = sin($angle);
            $cx = $x * $this->k;
            $cy = ($this->h - $y) * $this->k;
            $this->_out(sprintf('q %.5F %.5F %.5F %.5F %.2F %.2F cm 1 0 0 1 %.2F %.2F cm', $c, $s, -$s, $c, $cx, $cy, -$cx, -$cy));
        }
    }

    function _endpage() {
        if ($this->angle != 0) {
            $this->angle = 0;
            $this->_out('Q');
        }
        parent::_endpage();
    }

    function RotatedText($x, $y, $txt, $angle) {
        $this->Rotate($angle, $x, $y);
        $this->Text($x, $y, $txt);
        $this->Rotate(0);
    }
}

$pdf = new PDF_MatriculaInicial('P', 'mm', 'A4');
$pdf->SetMargins(12, 6, 12);
$pdf->SetAutoPageBreak(false);

$pdf->AddFont('DejaVu', '', 'DejaVuSansCondensed.ttf', true);
$pdf->AddFont('DejaVu', 'B', 'DejaVuSansCondensed-Bold.ttf', true);
$pdf->AddFont('DejaVu', 'I', 'DejaVuSans-Oblique.ttf', true);

$pdf->AddPage();

// -------------------------------------------------------------------------
// ENCABEZADO SUPERIOR (LOGO Y TÍTULOS)
// -------------------------------------------------------------------------
$logo_path = __DIR__ . '/../views/assets/images/brand_icons/logo-educacion-ministerio-header.png';
if (file_exists($logo_path)) {
    $pdf->Image($logo_path, 12, 7, 60);
}

$pdf->SetXY(76, 7);
$pdf->SetFont('DejaVu', 'BU', 9);
$pdf->Cell(122, 4.0, $d['titulo_principal'], 0, 1, 'C');

$pdf->SetX(76);
$pdf->SetFont('DejaVu', 'BU', 8.5);
$pdf->Cell(122, 4.0, $d['subtitulo_modalidad'], 0, 1, 'C');

$pdf->SetX(76);
$pdf->SetFont('DejaVu', 'B', 8.5);
$pdf->Cell(122, 4.0, 'Código del Formato:' . $d['codigo_formato'], 0, 1, 'C');

// -------------------------------------------------------------------------
// I. PLAN DE ESTUDIO
// -------------------------------------------------------------------------
$pdf->SetXY(76, 20);
$pdf->SetFont('DejaVu', 'B', 7.5);
$pdf->Cell(25, 4.2, 'I. Plan de Estudio:', 0, 0, 'L');
$pdf->SetFont('DejaVu', '', 7.5);
$pdf->Cell(53, 4.2, $d['plan_estudio'], 'B', 0, 'C');
$pdf->SetFont('DejaVu', 'B', 7.5);
$pdf->Cell(14, 4.2, ' CODIGO:', 0, 0, 'L');
$pdf->SetFont('DejaVu', '', 7.5);
$pdf->Cell(30, 4.2, $d['codigo_plan'], 'B', 1, 'C');

$pdf->SetXY(76, 24.5);
$pdf->SetFont('DejaVu', 'B', 7.5);
$pdf->Cell(18, 4.2, 'Año Escolar:', 0, 0, 'L');
$pdf->SetFont('DejaVu', '', 7.5);
$pdf->Cell(24, 4.2, $d['anio_escolar'], 'B', 0, 'C');
$pdf->Cell(22, 4.2, '', 0, 0, 'C');
$pdf->SetFont('DejaVu', 'B', 7.5);
$pdf->Cell(16, 4.2, 'Mes y Año:', 0, 0, 'L');
$pdf->SetFont('DejaVu', '', 7.5);
$pdf->Cell(42, 4.2, $d['mes_anio'], 'B', 1, 'C');

// -------------------------------------------------------------------------
// II. DATOS DE LA INSTITUCIÓN EDUCATIVA
// -------------------------------------------------------------------------
$pdf->SetXY(12, 30.5);
$pdf->SetFont('DejaVu', 'B', 8);
$pdf->Cell(68, 4.0, 'II. Datos de la Institución Educativa:', 0, 0, 'L');
$pdf->SetFont('DejaVu', '', 7.5);
$pdf->Cell(118, 4.0, $d['inst_linea_extra'], 'B', 1, 'L');

$pdf->SetFont('DejaVu', '', 7.8);
$pdf->Cell(12, 4.2, 'Código:', 0, 0, 'L');
$pdf->Cell(32, 4.2, $d['inst_codigo'], 'B', 0, 'C');
$pdf->Cell(38, 4.2, ' Denominación y Epónimo:', 0, 0, 'L');
$pdf->Cell(104, 4.2, $d['inst_denominacion'], 'B', 1, 'C');

$pdf->Cell(16, 4.2, 'Dirección:', 0, 0, 'L');
$pdf->Cell(118, 4.2, '   ' . $d['inst_direccion'], 'B', 0, 'L');
$pdf->Cell(15, 4.2, ' Teléfono:', 0, 0, 'L');
$pdf->Cell(37, 4.2, $d['inst_telefono'], 'B', 1, 'C');

$pdf->Cell(16, 4.2, 'Municipio:', 0, 0, 'L');
$pdf->Cell(46, 4.2, $d['inst_municipio'], 'B', 0, 'C');
$pdf->Cell(24, 4.2, ' Entidad Federal:', 0, 0, 'L');
$pdf->Cell(48, 4.2, $d['inst_entidad'], 'B', 0, 'L');
$pdf->Cell(13, 4.2, ' CDCEE', 0, 0, 'L');
$pdf->Cell(39, 4.2, $d['inst_cdcee'], 'B', 1, 'C');

// -------------------------------------------------------------------------
// III. IDENTIFICACIÓN DEL CURSO
// -------------------------------------------------------------------------
$pdf->SetFont('DejaVu', 'B', 8);
$pdf->Cell(186, 4.0, 'III.    Identificación del Curso', 0, 1, 'L');

$pdf->SetFont('DejaVu', '', 7.8);
$pdf->Cell(23, 4.2, 'Perfil y Sección:', 0, 0, 'L');
$pdf->Cell(40, 4.2, $d['perfil_seccion'], 'B', 0, 'C');
$pdf->Cell(47, 4.2, '  Nº de Estudiantes de la Sección:', 0, 0, 'L');
$pdf->Cell(10, 4.2, $d['num_estudiantes_seccion'], 'B', 0, 'C');
$pdf->Cell(48, 4.2, '    Nº de Estudiantes en esta Página:', 0, 0, 'L');
$pdf->Cell(18, 4.2, $d['num_estudiantes_pagina'], 'B', 1, 'C');

// -------------------------------------------------------------------------
// IV. DATOS DE IDENTIFICACIÓN DEL ESTUDIANTE (TABLA 01 - 35)
// -------------------------------------------------------------------------
$pdf->SetFont('DejaVu', 'B', 8);
$pdf->Cell(186, 4.2, 'IV. Datos de Identificacion del Estudiante:', 0, 1, 'L');

$y_th = $pdf->GetY();
$h_th = 8.0;
$h_sub = 4.0;

$pdf->SetFont('DejaVu', '', 7.4);

$pdf->Rect(12, $y_th, 7, $h_th);
$pdf->SetXY(12, $y_th + 2.0);
$pdf->Cell(7, 4, 'Nº', 0, 0, 'C');

$pdf->Rect(19, $y_th, 36, $h_th);
$pdf->SetXY(19, $y_th + 0.6);
$pdf->Cell(36, 3.4, 'Cédula de Identidad o', 0, 0, 'C');
$pdf->SetXY(19, $y_th + 4.0);
$pdf->Cell(36, 3.4, 'Cedula Escolar', 0, 0, 'C');

$pdf->Rect(55, $y_th, 39, $h_th);
$pdf->SetXY(55, $y_th + 2.0);
$pdf->Cell(39, 4, 'Apellidos', 0, 0, 'C');

$pdf->Rect(94, $y_th, 39, $h_th);
$pdf->SetXY(94, $y_th + 2.0);
$pdf->Cell(39, 4, 'Nombres', 0, 0, 'C');

$pdf->Rect(133, $y_th, 9, $h_th);
$pdf->SetXY(133, $y_th + 2.0);
$pdf->Cell(9, 4, 'E.F.', 0, 0, 'C');

$pdf->Rect(142, $y_th, 7, $h_th);
$pdf->SetFont('DejaVu', '', 7);
$pdf->RotatedText(146.5, $y_th + 6.9, 'Sexo', 90);
$pdf->SetFont('DejaVu', '', 7.4);

$pdf->Rect(149, $y_th, 27, $h_sub);
$pdf->SetXY(149, $y_th + 0.3);
$pdf->Cell(27, 3.4, 'Fecha de Nac.', 0, 0, 'C');

$pdf->Rect(149, $y_th + $h_sub, 8, $h_sub);
$pdf->SetXY(149, $y_th + $h_sub + 0.3);
$pdf->Cell(8, 3.4, 'Día', 0, 0, 'C');

$pdf->Rect(157, $y_th + $h_sub, 8, $h_sub);
$pdf->SetXY(157, $y_th + $h_sub + 0.3);
$pdf->Cell(8, 3.4, 'Mes', 0, 0, 'C');

$pdf->Rect(165, $y_th + $h_sub, 11, $h_sub);
$pdf->SetXY(165, $y_th + $h_sub + 0.3);
$pdf->Cell(11, 3.4, 'Año', 0, 0, 'C');

$pdf->Rect(176, $y_th, 22, $h_sub);
$pdf->SetXY(176, $y_th + 0.3);
$pdf->Cell(22, 3.4, 'Escolaridad', 0, 0, 'C');

$pdf->Rect(176, $y_th + $h_sub, 11, $h_sub);
$pdf->SetXY(176, $y_th + $h_sub + 0.3);
$pdf->Cell(11, 3.4, 'RG', 0, 0, 'C');

$pdf->Rect(187, $y_th + $h_sub, 11, $h_sub);
$pdf->SetXY(187, $y_th + $h_sub + 0.3);
$pdf->Cell(11, 3.4, 'RP', 0, 0, 'C');

// Filas 01 a 35
$pdf->SetXY(12, $y_th + $h_th);
$pdf->SetFont('DejaVu', '', 7.2);
$h_fila = 4.05;

foreach ($d['estudiantes'] as $est) {
    $pdf->Cell(7,  $h_fila, $est['nro'],       1, 0, 'C');
    $pdf->Cell(36, $h_fila, $est['cedula'],    1, 0, 'C');
    $pdf->Cell(39, $h_fila, $est['apellidos'], 1, 0, 'L');
    $pdf->Cell(39, $h_fila, $est['nombres'],   1, 0, 'L');
    $pdf->Cell(9,  $h_fila, $est['ef'],        1, 0, 'C');
    $pdf->Cell(7,  $h_fila, $est['sexo'],      1, 0, 'C');
    $pdf->Cell(8,  $h_fila, $est['dia'],       1, 0, 'C');
    $pdf->Cell(8,  $h_fila, $est['mes'],       1, 0, 'C');
    $pdf->Cell(11, $h_fila, $est['anio'],      1, 0, 'C');
    $pdf->Cell(11, $h_fila, $est['rg'],        1, 0, 'C');
    $pdf->Cell(11, $h_fila, $est['rp'],        1, 1, 'C');
}

// -------------------------------------------------------------------------
// V. OBSERVACIONES
// -------------------------------------------------------------------------
$pdf->SetFont('DejaVu', 'B', 7.8);
$pdf->Cell(186, 3.8, 'V. Observaciones:', 0, 1, 'L');

$pdf->SetFont('DejaVu', '', 7.3);
$pdf->Cell(186, 4.1, $d['observacion_1'], 1, 1, 'L');
$pdf->Cell(186, 4.1, $d['observacion_2'], 1, 1, 'L');

// -------------------------------------------------------------------------
// VI. FECHA DE REMISIÓN (DIRECTOR) Y VII. FECHA DE RECEPCIÓN
// -------------------------------------------------------------------------
$pdf->Ln(2);

$pdf->SetFont('DejaVu', 'B', 7.8);
$pdf->Cell(93, 4.0, 'VI.  Fecha de Remisión: ' . $d['fecha_remision'], 1, 0, 'L');
$pdf->Cell(93, 4.0, 'VII. Fecha de Recepción: ' . $d['fecha_recepcion'], 1, 1, 'L');

$y_cuerpo = $pdf->GetY();
$h_r1 = 3.9;
$h_r2 = 3.9;
$h_r3 = 4.0;
$h_r4 = 3.9;
$h_r5 = 4.0;
$h_r6 = 10.5;
$h_total_sello = $h_r1 + $h_r2 + $h_r3 + $h_r4 + $h_r5 + $h_r6;

$pdf->Rect(60,  $y_cuerpo, 45, $h_total_sello);
$pdf->Rect(158, $y_cuerpo, 40, $h_total_sello);

$pdf->SetFont('DejaVu', '', 7.1);
$pdf->SetXY(60, $y_cuerpo + 10.5);
$pdf->Cell(45, 3.6, $d['sello_institucion_1'], 0, 0, 'C');
$pdf->SetXY(60, $y_cuerpo + 14.1);
$pdf->Cell(45, 3.6, $d['sello_institucion_2'], 0, 0, 'C');

$pdf->SetXY(158, $y_cuerpo + 7.5);
$pdf->Cell(40, 3.6, $d['sello_cdcee_1'], 0, 0, 'C');
$pdf->SetXY(158, $y_cuerpo + 11.1);
$pdf->Cell(40, 3.6, $d['sello_cdcee_2'], 0, 0, 'C');
$pdf->SetXY(158, $y_cuerpo + 14.7);
$pdf->Cell(40, 3.6, $d['sello_cdcee_3'], 0, 0, 'C');
$pdf->SetXY(158, $y_cuerpo + 18.3);
$pdf->Cell(40, 3.6, $d['sello_cdcee_4'], 0, 0, 'C');

$pdf->SetFont('DejaVu', 'B', 7.8);
$pdf->SetXY(12, $y_cuerpo);
$pdf->Cell(48, $h_r1, 'Director(a)', 1, 0, 'C');
$pdf->SetXY(105, $y_cuerpo);
$pdf->Cell(53, $h_r1, 'Funcionario Receptor', 1, 0, 'L');

$y_curr = $y_cuerpo + $h_r1;
$pdf->SetXY(12, $y_curr);
$pdf->Cell(48, $h_r2, 'Apellidos y Nombres:', 1, 0, 'L');
$pdf->SetXY(105, $y_curr);
$pdf->Cell(53, $h_r2, 'Apellidos y Nombres:', 1, 0, 'L');

$y_curr += $h_r2;
$pdf->SetFont('DejaVu', '', 7.3);
$pdf->SetXY(12, $y_curr);
$pdf->Cell(48, $h_r3, $d['director_nombre'], 1, 0, 'L');
$pdf->SetXY(105, $y_curr);
$pdf->Cell(53, $h_r3, $d['receptor_nombre'], 1, 0, 'L');

$y_curr += $h_r3;
$pdf->SetFont('DejaVu', 'B', 7.8);
$pdf->SetXY(12, $y_curr);
$pdf->Cell(48, $h_r4, 'Número de C.I.:', 1, 0, 'L');
$pdf->SetXY(105, $y_curr);
$pdf->Cell(53, $h_r4, 'Número de C.I.:', 1, 0, 'L');

$y_curr += $h_r4;
$pdf->SetFont('DejaVu', '', 7.3);
$pdf->SetXY(12, $y_curr);
$pdf->Cell(48, $h_r5, $d['director_ci'], 1, 0, 'L');
$pdf->SetXY(105, $y_curr);
$pdf->Cell(53, $h_r5, $d['receptor_ci'], 1, 0, 'L');

$y_curr += $h_r5;
$pdf->Rect(12,  $y_curr, 48, $h_r6);
$pdf->Rect(105, $y_curr, 53, $h_r6);

$pdf->SetFont('DejaVu', 'B', 7.8);
$pdf->SetXY(12, $y_curr);
$pdf->Cell(48, 3.8, 'Firma:', 'B', 0, 'L');
$pdf->SetXY(105, $y_curr);
$pdf->Cell(53, 3.8, 'Firma:', 'B', 0, 'L');

$pdf->SetFont('DejaVu', '', 7.3);
$pdf->SetXY(12, $y_curr + 4.1);
$pdf->Cell(48, 6.0, $d['director_firma'], 0, 0, 'L');
$pdf->SetXY(105, $y_curr + 4.1);
$pdf->Cell(53, 6.0, $d['receptor_firma'], 0, 0, 'L');

// -------------------------------------------------------------------------
// DOCENTE ASIGNADO AL CURSO (SIN FIRMA)
// -------------------------------------------------------------------------
$y_doc = $y_cuerpo + $h_total_sello + 2.0;
$pdf->SetXY(12, $y_doc);
$pdf->SetFont('DejaVu', 'B', 7.8);
$pdf->Cell(186, 4.0, 'Docente del Curso', 1, 1, 'C');

$pdf->SetX(12);
$pdf->Cell(89, 3.9, 'Apellidos y Nombres:', 1, 0, 'L');
$pdf->Cell(45, 3.9, 'Número de C.I.:', 1, 0, 'L');
$pdf->Cell(52, 3.9, 'Firma:', 1, 1, 'L');

$pdf->SetX(12);
$pdf->SetFont('DejaVu', '', 7.4);
$pdf->Cell(89, 7.0, $d['docente_nombre'], 1, 0, 'L');
$pdf->Cell(45, 7.0, $d['docente_ci'], 1, 0, 'C');
$pdf->Cell(52, 7.0, $d['docente_firma'], 1, 1, 'L');

while (ob_get_level() > 0) {
    ob_end_clean();
}
$pdf->Output('I', 'Matricula_Inicial_RR-DEA-07-04.pdf');
?>