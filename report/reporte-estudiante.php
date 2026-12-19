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
   1. MODELO: reporteEstudianteModel (En el mismo archivo)
   ========================================================================== */
class reporteEstudianteModel extends mainModel {

    protected static function obtener_datos_planilla_estudiante_model($cod_planilla = 0, $cedula = '') {
        $conexion = self::conectar();

        if ((int)$cod_planilla > 0) {
            $sql = $conexion->prepare("
                SELECT p.*,
                       e.cedula, e.nombres, e.apellidos, e.fecha_nacimiento, e.sexo,
                       e.lugar_nacimiento, mun.nombre_municipio AS municipio_nacimiento,
                       e.telefono, e.direccion_habitacion, e.correo,
                       e.profesion_oficio, e.trabaja, e.lugar_trabajo, e.carga_familiar,
                       e.religion, e.estudia, e.institucion, e.grado_instruccion,
                       c1.codigo_curso AS cod_curso_1, c1.nombre_curso AS nombre_curso_1, c1.turno AS turno_curso_1,
                       c2.codigo_curso AS cod_curso_2_id, c2.nombre_curso AS nombre_curso_2, c2.turno AS turno_curso_2,
                       l.codigo AS codigo_lapso_str, l.descripcion_lapso
                FROM planilla p
                INNER JOIN estudiante e ON p.cod_estudiante = e.cedula
                LEFT JOIN municipio mun ON e.id_municipio = mun.id_municipio
                INNER JOIN cursos c1 ON p.cod_curso = c1.codigo_curso
                LEFT JOIN cursos c2 ON p.cod_curso_2 = c2.codigo_curso
                LEFT JOIN lapso l ON p.codigo_lapso = l.codigo_lapso
                WHERE p.cod_planilla = :cod_planilla
                LIMIT 1
            ");
            $sql->bindParam(":cod_planilla", $cod_planilla, PDO::PARAM_INT);
        } else {
            $sql = $conexion->prepare("
                SELECT p.*,
                       e.cedula, e.nombres, e.apellidos, e.fecha_nacimiento, e.sexo,
                       e.lugar_nacimiento, mun.nombre_municipio AS municipio_nacimiento,
                       e.telefono, e.direccion_habitacion, e.correo,
                       e.profesion_oficio, e.trabaja, e.lugar_trabajo, e.carga_familiar,
                       e.religion, e.estudia, e.institucion, e.grado_instruccion,
                       c1.codigo_curso AS cod_curso_1, c1.nombre_curso AS nombre_curso_1, c1.turno AS turno_curso_1,
                       c2.codigo_curso AS cod_curso_2_id, c2.nombre_curso AS nombre_curso_2, c2.turno AS turno_curso_2,
                       l.codigo AS codigo_lapso_str, l.descripcion_lapso
                FROM estudiante e
                LEFT JOIN municipio mun ON e.id_municipio = mun.id_municipio
                LEFT JOIN planilla p ON p.cod_estudiante = e.cedula
                LEFT JOIN cursos c1 ON p.cod_curso = c1.codigo_curso
                LEFT JOIN cursos c2 ON p.cod_curso_2 = c2.codigo_curso
                LEFT JOIN lapso l ON p.codigo_lapso = l.codigo_lapso
                WHERE e.cedula = :cedula
                ORDER BY p.cod_planilla DESC
                LIMIT 1
            ");
            $sql->bindParam(":cedula", $cedula, PDO::PARAM_STR);
        }

        $sql->execute();
        return $sql->fetch(PDO::FETCH_ASSOC);
    }
}

/* ==========================================================================
   2. CONTROLADOR: reporteEstudianteController (En el mismo archivo)
   ========================================================================== */
class reporteEstudianteController extends reporteEstudianteModel {

    public function preparar_datos_ficha_controller($cod_planilla = 0, $cedula = '', $num_curso = 1, $postData = []) {
        $db = self::obtener_datos_planilla_estudiante_model($cod_planilla, $cedula);
        if (!$db) {
            $db = [];
        }

        $fecha_nac_raw = $db['fecha_nacimiento'] ?? '';
        $fecha_nac_fmt = ($fecha_nac_raw && $fecha_nac_raw !== '0000-00-00') ? date('d/m/Y', strtotime($fecha_nac_raw)) : '';
        $nacimiento = DateTime::createFromFormat('!Y-m-d', (string)$fecha_nac_raw);
        $hoy = new DateTime('today');
        $edad_actual = ($fecha_nac_raw !== '' && $fecha_nac_raw !== '0000-00-00' && $nacimiento && $nacimiento->format('Y-m-d') === $fecha_nac_raw && $nacimiento <= $hoy)
            ? (string)$nacimiento->diff($hoy)->y
            : '';

        $fecha_ins_raw = $db['fecha_inscripcion'] ?? '';
        $fecha_ins_fmt = ($fecha_ins_raw && $fecha_ins_raw !== '0000-00-00') ? date('d-m-y', strtotime($fecha_ins_raw)) : date('d-m-y');

        $trabaja_bool = isset($db['trabaja']) ? (int)$db['trabaja'] : 0;
        $estudia_bool = isset($db['estudia']) ? (int)$db['estudia'] : 0;
        $cancela_bool = isset($db['cancelacion_ficha']) ? (int)$db['cancelacion_ficha'] : 1;

        $nombres_db   = trim($db['nombres'] ?? '');
        $apellidos_db = trim($db['apellidos'] ?? '');
        $nombre_comp  = trim($nombres_db . ' ' . $apellidos_db);

        // Seleccionar los datos del Curso 1 o del Curso 2 según se haya filtrado en inscritos
        if ((int)$num_curso === 2 && !empty($db['nombre_curso_2'])) {
            $curso_seleccionado = $db['nombre_curso_2'];
            $turno_seleccionado = $db['turno_2'] ?: ($db['turno_curso_2'] ?? 'Tarde');
        } else {
            $curso_seleccionado = $db['nombre_curso_1'] ?? '';
            $turno_seleccionado = $db['turno'] ?: ($db['turno_curso_1'] ?? 'Mañana');
        }

        $es_tarde = (stripos($turno_seleccionado, 'tarde') !== false);

        $datos = [
            'cod_planilla'         => $db['cod_planilla'] ?? $cod_planilla,
            'num_curso'            => (int)$num_curso,
            'anio_escolar'         => date('Y') . '/' . ((int)date('Y') + 1),
            'cedula'               => $db['cedula'] ?? '',
            'apellidos'            => $apellidos_db,
            'nombres'              => $nombres_db,
            'lugar_nacimiento'     => (function ($dbRow) {
                $mun = trim((string)($dbRow['municipio_nacimiento'] ?? ''));
                if ($mun !== '') {
                    return $mun;
                }
                $raw = trim((string)($dbRow['lugar_nacimiento'] ?? ''));
                if ($raw === '') {
                    return '';
                }
                $partes = array_values(array_filter(array_map('trim', explode(',', $raw)), 'strlen'));
                if (count($partes) >= 3) {
                    return $partes[1];
                }
                if (count($partes) === 2) {
                    return $partes[0];
                }
                return $raw;
            })($db),
            'fecha_nacimiento'     => $fecha_nac_fmt,
            'edad'                 => $edad_actual,
            'sexo'                 => strtoupper($db['sexo'] ?? ''),
            'direccion_habitacion' => $db['direccion_habitacion'] ?? '',
            'telefono'             => $db['telefono'] ?? '',
            'correo'               => $db['correo'] ?? '',
            'profesion_oficio'     => $db['profesion_oficio'] ?? '',
            'trabaja_si'           => $trabaja_bool === 1 ? 'X' : '',
            'trabaja_no'           => $trabaja_bool !== 1 ? 'X' : '',
            'lugar_trabajo'        => ($trabaja_bool === 1 && ($db['lugar_trabajo'] ?? '') !== 'No aplica') ? ($db['lugar_trabajo'] ?? '') : '',
            'carga_familiar'       => (string)($db['carga_familiar'] ?? ''),
            'religion'             => $db['religion'] ?? '',
            'estudia_si'           => $estudia_bool === 1 ? 'X' : '',
            'estudia_no'           => $estudia_bool !== 1 ? 'X' : '',
            'institucion'          => ($estudia_bool === 1 && ($db['institucion'] ?? '') !== 'Ninguna') ? ($db['institucion'] ?? '') : '',
            'grado_instruccion'    => $db['grado_instruccion'] ?? '',
            'fecha_inscripcion'    => $fecha_ins_fmt,
            'cursos_anteriores'    => 'NO',
            'curso_realizar'       => $curso_seleccionado,
            'turno_manana'         => !$es_tarde ? 'X' : '',
            'turno_tarde'          => $es_tarde ? 'X' : '',
            'horario'              => '',
            'cancela_si'           => $cancela_bool === 1 ? 'X' : '',
            'cancela_no'           => $cancela_bool !== 1 ? 'X' : '',
            'aporte'               => '',
            'referencia'           => '',
            'yo_compromiso'        => $nombre_comp,
            'ci_compromiso'        => $db['cedula'] ?? '',
            'firma_conforme'       => $nombre_comp,
            'observacion_1'        => '',
            'observacion_2'        => '',
            'observacion_3'        => ''
        ];

        if (!empty($postData)) {
            foreach ($datos as $key => $val) {
                if ($key !== 'edad' && isset($postData[$key])) {
                    $datos[$key] = trim((string)$postData[$key]);
                }
            }
        }

        return $datos;
    }
}

/* ==========================================================================
   3. INICIALIZAR DATOS Y ACUERDOS DE CONVIVENCIA
   ========================================================================== */
$cod_planilla = isset($cod_planilla_req) ? (int)$cod_planilla_req : (int)($_REQUEST['cod_planilla'] ?? 0);
$num_curso    = isset($num_curso_req)    ? (int)$num_curso_req    : (int)($_REQUEST['num_curso'] ?? 1);
$cedula       = isset($cedula_req)       ? trim($cedula_req)       : trim($_REQUEST['cedula'] ?? '');
$modo         = isset($modo_req)         ? $modo_req               : ($_REQUEST['modo'] ?? 'editar');

$ins_reporte  = new reporteEstudianteController();
$d            = $ins_reporte->preparar_datos_ficha_controller($cod_planilla, $cedula, $num_curso, $_POST);

$acuerdos = [
    "1  ASISTIR DIARIAMENTE Y PUNTUALMENTE AL CURSO.",
    "2  APORTAR LA COLABORACION QUE SE SOLICITE EN PRO DEL FUNCIONAMIENTO Y MANTENIMIENTO GENERAL DE LA INSTITUCION. (MATERIAL DE LIMPIEZA, PAPELERIA, HERRAMIENTAS DE TRABAJO U OTROS GASTOS)",
    "3 CUMPLIR CON LOS MATERIALES QUE EL DOCENTE SOLICITE PARA EL DESARROLLO DE LOS CONTENIDOS DEL CURSO.",
    "4  MANTENER UNA CONDUCTA DECOROSA, TENER UN TRATO RESPETUOSO CON TODO EL PERSONAL.",
    "5  EVITAR COMENTARIOS QUE ATENTEN CON LA PAZ ESCOLAR.",
    "6  PARTICIPAR EN LAS ACTIVIDADES CURRICULARES: CONGRESOS, MESAS DE TRABAJO, JORNADAS VOLUNTARIADAS DE MANTENIMIENTO ESCOLAR A LAS CUALES SEA CONVOCADO.",
    "7 CUMPLIR CON LOS ACUERDOS DE CONVIVENCIA QUE SE HAYAN ESTABLECIDOS EN AÑOS ANTERIORES Y EN EL ACTUAL AÑO ESCOLAR. (INSTITUCIONAL Y DEL AULA).",
    "8  CANCELAR A LA FECHA ESTABLECIDA LOS GASTOS DE, CERTIFICADO, CONSTANCIAS, COMPARTIR Y TODO LO RELATIVO A LA ACTIVIDAD DE CIERRE DE AÑO ESCOLAR.",
    "9  DESARROLLAR EL ARTICULO N° 13 EN CONCORDANCIA CON LA LOE EN LA SEGUNDA SEMANA DEL MES DE JUNIO.",
    "10 PORTAR TODOS LOS DIAS EL UNIFORME JEAN AZUL O FALDA SUETER O CHEMIS BLANCA. (CON LA IDENTIFICACION DE LA ESPECIALIDAD QUE CURSA.",
    "11  PROHIBIDA LA ENTRADA EN LICRAS, BERMUDAS, SHORS Y FRANELILLAS.",
    "12  PARTICIPAR LA INASISTENCIA Y JUSTIFICAR LA MISMA AL DOCENTE DE LA ESPECIALIDAD.",
    "13 CUMPLIR CON EL HORARIO DE ENTRADA Y SALIDA ESTABLECIDOEN LA INSTITUCION.",
    "14 SE PROHIBE LOS ACOMPAÑANTES EXEPTO LAS AREAS QUE REQUIEREN DE MODELOS PARA LAS PRACTICAS.",
    "15 NO PERMANECER EN LAS OTRAS AREAS Y EN LOS PASILLOS EN HORARIO DE CLASES.",
    "16 LAS BICICLETAS DEBEN PERMANECER EN LA PARTE POSTERIOR. ENTRAR POR EL PORTON.",
    "17 LOS ESTUDIANTES DEBEN CUMPLIR CON EL TRABAJO SOCIAL/ COMUNITARIO.",
    "18 DEJAR EL AULA LIMPIA Y ORDENADA AL FINALIZAR LA JORNADA DE CLASE.",
    "19 PROHIBIDO SENTARSE EN LOS VENTANALES.",
    "20 PRESENTAR POR ESCRITO ANTE LA DIRECCION DEL PLANTEL CUALQUIER SITUACION QUE AFECTE EL PROCESO DE ENSEÑANZA APRENDIZAJE."
];

if (isset($_POST['acuerdos']) && is_array($_POST['acuerdos'])) {
    foreach ($acuerdos as $idx => $acuerdo) {
        if (isset($_POST['acuerdos'][$idx]) && is_string($_POST['acuerdos'][$idx])) {
            $acuerdos[$idx] = trim(mb_substr(strip_tags($_POST['acuerdos'][$idx]), 0, 500, 'UTF-8'));
        }
    }
}

/* ==========================================================================
   4. VISTA EDITABLE EN PANTALLA (IDÉNTICA AL FORMATO FÍSICO DE LA FICHA)
   ========================================================================== */
if ($modo !== 'pdf'):
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Ficha de Inscripción - <?php echo htmlspecialchars($d['cedula'] ?: 'Estudiante', ENT_QUOTES, 'UTF-8'); ?></title>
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
      margin: 18px auto;
      background: #fff;
      padding: 10mm 12mm 12mm 12mm;
      box-shadow: 0 4px 18px rgba(0,0,0,0.25);
    }
    .cintillo {
      display: flex;
      width: 100%;
      margin-bottom: 10px;
      font-size: 8.5px;
      font-weight: bold;
      line-height: 1.25;
    }
    .cintillo-logo {
      display: block;
      width: 100%;
      height: auto;
      max-height: 9mm;
      object-fit: contain;
      object-position: left center;
    }
    .cintillo-col { padding: 2px 8px; }
    .cintillo-col.col-1 { width: 28%; padding-left: 0; padding-right: 0; display: flex; align-items: center; }
    .cintillo-col.col-2 { width: 25%; border-left: 1px solid #000; }
    .cintillo-col.col-3 { width: 26%; border-left: 1px solid #000; }
    .cintillo-col.col-4 { width: 21%; border-left: 1px solid #000; }

    .titulos-ficha {
      text-align: center;
      font-weight: bold;
      font-size: 12.5px;
      line-height: 1.35;
      margin-bottom: 8px;
    }
    .input-anio {
      border: none;
      border-bottom: 1px dashed #555;
      font-weight: bold;
      font-size: 12.5px;
      width: 85px;
      text-align: center;
      font-family: inherit;
      background: transparent;
    }
    .titulo-seccion {
      font-weight: bold;
      font-size: 10.5px;
      margin-top: 6px;
      margin-bottom: 3px;
    }
    .fila-ficha {
      display: flex;
      align-items: flex-end;
      width: 100%;
      height: 19px;
      font-size: 10.5px;
      white-space: nowrap;
    }
    .lbl {
      padding-right: 4px;
      line-height: 16px;
    }
    .linea-input {
      border: none;
      border-bottom: 1px solid #000;
      height: 17px;
      font-size: 10.5px;
      font-family: inherit;
      padding: 0 4px;
      background: transparent;
      color: #000;
      outline: none;
    }
    .linea-input:focus { background-color: #fff9db; }
    .paren-input {
      border: none;
      width: 14px;
      text-align: center;
      font-size: 10.5px;
      font-weight: bold;
      font-family: inherit;
      background: transparent;
      padding: 0;
      outline: none;
    }
    .paren-input:focus { background-color: #fff9db; }

    .lista-acuerdos {
      margin-top: 4px;
      font-size: 9.8px;
      line-height: 1.32;
    }
    .acuerdo-item {
      margin-bottom: 1.5px;
      text-align: left;
    }
    .acuerdo-input {
      display: block;
      width: 100%;
      min-height: 15px;
      padding: 0;
      border: 0;
      border-bottom: 1px dashed transparent;
      border-radius: 0;
      resize: none;
      overflow: hidden;
      background: transparent;
      color: inherit;
      font: inherit;
      line-height: inherit;
      outline: none;
    }
    .acuerdo-input:focus {
      border-bottom-color: #777;
      background-color: #fff9db;
    }
    .acuerdo-bold { font-weight: bold; }

    @media print {
      body { background: #fff; }
      .barra-superior { display: none !important; }
      .hoja-a4 {
        margin: 0;
        box-shadow: none;
        width: 100%;
        min-height: auto;
      }
      .input-anio { border-bottom: none; }
      .acuerdo-input {
        border: none !important;
        background: transparent !important;
      }
    }
  </style>
</head>
<body>

  <form action="" method="POST">
    <input type="hidden" name="cod_planilla" value="<?php echo (int)$d['cod_planilla']; ?>">
    <input type="hidden" name="num_curso" value="<?php echo (int)$d['num_curso']; ?>">
    <input type="hidden" name="modo" value="pdf">

    <div class="barra-superior">
      <div>
        <strong>FICHA DE INSCRIPCIÓN EDITABLE (CURSO <?php echo (int)$d['num_curso']; ?>)</strong> — Haga clic sobre cualquier línea para modificar los datos antes de generar el PDF.
      </div>
      <div>
        <button type="submit" class="btn-accion">Generar PDF (tFPDF)</button>
        <button type="button" class="btn-accion" style="background:#fff;" onclick="window.print();">Imprimir Directo</button>
      </div>
    </div>

    <div class="hoja-a4">
      <!-- CINTILLO INSTITUCIONAL -->
      <div class="cintillo">
        <div class="cintillo-col col-1">
          <img class="cintillo-logo" src="<?php echo APP_URL; ?>views/assets/images/brand_icons/logo-educacion-ministerio-header.png" alt="Logo del Ministerio de Educación">
        </div>
        <div class="cintillo-col col-2">ZONA EDUCATIVA<br>ESTADO PORTUGUESA</div>
        <div class="cintillo-col col-3">DIRECCION DE EDUCACIÓN<br>ESTADO PORTUGUESA</div>
        <div class="cintillo-col col-4">MUNICIPIO ESCOLAR<br>TUREN</div>
      </div>

      <!-- TÍTULOS PRINCIPALES -->
      <div class="titulos-ficha">
        <div>COORDINACION DE JOVENES Y ADULTO</div>
        <div>ESCUELA PARA EL EMPRENDIMIENTO "AMALIA MORANDI".</div>
        <div>
          FICHA DE INSCRIPCION AÑO ESCOLAR
          <input type="text" name="anio_escolar" class="input-anio" value="<?php echo htmlspecialchars($d['anio_escolar'], ENT_QUOTES, 'UTF-8'); ?>">
        </div>
      </div>

      <!-- 1. DATOS PERSONALES -->
      <div class="titulo-seccion">1-DATOS PERSONALES:</div>

      <div class="fila-ficha">
        <span style="width: 24%;"></span>
        <span class="lbl">CEDULA DE IDENTIDAD:</span>
        <input type="text" name="cedula" class="linea-input" style="width: 30%; text-align: center;" value="<?php echo htmlspecialchars($d['cedula'], ENT_QUOTES, 'UTF-8'); ?>">
      </div>

      <div class="fila-ficha">
        <span class="lbl">APELLIDOS:</span>
        <input type="text" name="apellidos" class="linea-input" style="width: 41%;" value="<?php echo htmlspecialchars($d['apellidos'], ENT_QUOTES, 'UTF-8'); ?>">
        <span class="lbl" style="padding-left: 6px;">NOMBRES:</span>
        <input type="text" name="nombres" class="linea-input" style="flex: 1;" value="<?php echo htmlspecialchars($d['nombres'], ENT_QUOTES, 'UTF-8'); ?>">
      </div>

      <div class="fila-ficha">
        <span class="lbl">LUGAR DE NACIMIENTO:</span>
        <input type="text" name="lugar_nacimiento" class="linea-input" style="width: 26%;" value="<?php echo htmlspecialchars($d['lugar_nacimiento'], ENT_QUOTES, 'UTF-8'); ?>">
        <span class="lbl" style="padding-left: 6px;">FECHA DE NAC.</span>
        <input type="text" name="fecha_nacimiento" class="linea-input" style="width: 16%; text-align: center;" value="<?php echo htmlspecialchars($d['fecha_nacimiento'], ENT_QUOTES, 'UTF-8'); ?>">
        <span class="lbl" style="padding-left: 6px;">EDAD:</span>
        <input type="text" name="edad" class="linea-input" style="width: 7%; text-align: center;" value="<?php echo htmlspecialchars($d['edad'], ENT_QUOTES, 'UTF-8'); ?>" readonly>
        <span class="lbl" style="padding-left: 6px;">SEXO:</span>
        <input type="text" name="sexo" class="linea-input" style="flex: 1; text-align: center;" value="<?php echo htmlspecialchars($d['sexo'], ENT_QUOTES, 'UTF-8'); ?>">
      </div>

      <div class="fila-ficha">
        <span class="lbl">DIRECCION DE HABITACION:</span>
        <input type="text" name="direccion_habitacion" class="linea-input" style="flex: 1;" value="<?php echo htmlspecialchars($d['direccion_habitacion'], ENT_QUOTES, 'UTF-8'); ?>">
      </div>

      <div class="fila-ficha">
        <span class="lbl">TELEFONO:</span>
        <input type="text" name="telefono" class="linea-input" style="width: 30%;" value="<?php echo htmlspecialchars($d['telefono'], ENT_QUOTES, 'UTF-8'); ?>">
        <span class="lbl" style="padding-left: 6px;">CORREO:</span>
        <input type="text" name="correo" class="linea-input" style="flex: 1;" value="<?php echo htmlspecialchars($d['correo'], ENT_QUOTES, 'UTF-8'); ?>">
      </div>

      <div class="fila-ficha">
        <span class="lbl">PROFESION U OFICIO:</span>
        <input type="text" name="profesion_oficio" class="linea-input" style="flex: 1;" value="<?php echo htmlspecialchars($d['profesion_oficio'], ENT_QUOTES, 'UTF-8'); ?>">
      </div>

      <div class="fila-ficha">
        <span class="lbl">TRABAJA: SI</span>
        <input type="text" name="trabaja_si" class="linea-input" style="width: 6.5%; text-align: center;" value="<?php echo htmlspecialchars($d['trabaja_si'], ENT_QUOTES, 'UTF-8'); ?>">
        <span class="lbl" style="padding-left: 6px;">NO</span>
        <input type="text" name="trabaja_no" class="linea-input" style="width: 6.5%; text-align: center;" value="<?php echo htmlspecialchars($d['trabaja_no'], ENT_QUOTES, 'UTF-8'); ?>">
        <span class="lbl" style="padding-left: 6px;">LUGAR DE TRABAJO:</span>
        <input type="text" name="lugar_trabajo" class="linea-input" style="flex: 1;" value="<?php echo htmlspecialchars($d['lugar_trabajo'], ENT_QUOTES, 'UTF-8'); ?>">
      </div>

      <div class="fila-ficha">
        <span class="lbl">CARGA FAMILIAR:</span>
        <input type="text" name="carga_familiar" class="linea-input" style="width: 12.5%; text-align: center;" value="<?php echo htmlspecialchars($d['carga_familiar'], ENT_QUOTES, 'UTF-8'); ?>">
        <span class="lbl" style="padding-left: 6px;">RELIGION:</span>
        <input type="text" name="religion" class="linea-input" style="flex: 1;" value="<?php echo htmlspecialchars($d['religion'], ENT_QUOTES, 'UTF-8'); ?>">
      </div>

      <div class="fila-ficha">
        <span class="lbl">ESTUDIA: SI</span>
        <input type="text" name="estudia_si" class="linea-input" style="width: 6.5%; text-align: center;" value="<?php echo htmlspecialchars($d['estudia_si'], ENT_QUOTES, 'UTF-8'); ?>">
        <span class="lbl" style="padding-left: 6px;">NO</span>
        <input type="text" name="estudia_no" class="linea-input" style="width: 6.5%; text-align: center;" value="<?php echo htmlspecialchars($d['estudia_no'], ENT_QUOTES, 'UTF-8'); ?>">
        <span class="lbl" style="padding-left: 6px;">INSTITUCION:</span>
        <input type="text" name="institucion" class="linea-input" style="flex: 1;" value="<?php echo htmlspecialchars($d['institucion'], ENT_QUOTES, 'UTF-8'); ?>">
      </div>

      <div class="fila-ficha">
        <span class="lbl">GRADO DE INSTRUCCIÓN:</span>
        <input type="text" name="grado_instruccion" class="linea-input" style="width: 35%;" value="<?php echo htmlspecialchars($d['grado_instruccion'], ENT_QUOTES, 'UTF-8'); ?>">
      </div>

      <div class="fila-ficha">
        <span class="lbl">FECHA DE INSCRIPCION:</span>
        <input type="text" name="fecha_inscripcion" class="linea-input" style="width: 35.5%;" value="<?php echo htmlspecialchars($d['fecha_inscripcion'], ENT_QUOTES, 'UTF-8'); ?>">
      </div>

      <div class="fila-ficha">
        <span class="lbl">CURSOS REALIZADOS ANTERIORMENTE:</span>
        <input type="text" name="cursos_anteriores" class="linea-input" style="flex: 1;" value="<?php echo htmlspecialchars($d['cursos_anteriores'], ENT_QUOTES, 'UTF-8'); ?>">
      </div>

      <div class="fila-ficha">
        <span class="lbl">CURSO A REALIZAR:</span>
        <input type="text" name="curso_realizar" class="linea-input" style="width: 35%;" value="<?php echo htmlspecialchars($d['curso_realizar'], ENT_QUOTES, 'UTF-8'); ?>">
        <span class="lbl" style="padding-left: 6px;">
          TURNO: MAÑANA (<input type="text" name="turno_manana" class="paren-input" maxlength="2" value="<?php echo htmlspecialchars($d['turno_manana'], ENT_QUOTES, 'UTF-8'); ?>">)
          TARDE (<input type="text" name="turno_tarde" class="paren-input" maxlength="2" value="<?php echo htmlspecialchars($d['turno_tarde'], ENT_QUOTES, 'UTF-8'); ?>">)
          HORARIO
        </span>
        <input type="text" name="horario" class="linea-input" style="flex: 1;" value="<?php echo htmlspecialchars($d['horario'], ENT_QUOTES, 'UTF-8'); ?>">
      </div>

      <div class="fila-ficha">
        <span class="lbl">CANCELA FICHA SI</span>
        <input type="text" name="cancela_si" class="linea-input" style="width: 5.5%; text-align: center;" value="<?php echo htmlspecialchars($d['cancela_si'], ENT_QUOTES, 'UTF-8'); ?>">
        <span class="lbl" style="padding-left: 6px;">NO</span>
        <input type="text" name="cancela_no" class="linea-input" style="width: 5.5%; text-align: center;" value="<?php echo htmlspecialchars($d['cancela_no'], ENT_QUOTES, 'UTF-8'); ?>">
        <span class="lbl" style="padding-left: 6px;">APORTE:</span>
        <input type="text" name="aporte" class="linea-input" style="width: 16%;" value="<?php echo htmlspecialchars($d['aporte'], ENT_QUOTES, 'UTF-8'); ?>">
        <span class="lbl" style="padding-left: 6px;">N REFFERENCIA</span>
        <input type="text" name="referencia" class="linea-input" style="flex: 1;" value="<?php echo htmlspecialchars($d['referencia'], ENT_QUOTES, 'UTF-8'); ?>">
      </div>

      <!-- 2. COMPROMISO DEL PARTICIPANTE -->
      <div class="titulo-seccion" style="margin-top: 8px;">2- COMPROMISO DEL PARTICIPANTE:</div>

      <div class="fila-ficha">
        <span class="lbl">YO.</span>
        <input type="text" name="yo_compromiso" class="linea-input" style="width: 39%;" value="<?php echo htmlspecialchars($d['yo_compromiso'], ENT_QUOTES, 'UTF-8'); ?>">
        <span class="lbl" style="padding-left: 6px;">C.I. N°</span>
        <input type="text" name="ci_compromiso" class="linea-input" style="width: 19%; text-align: center;" value="<?php echo htmlspecialchars($d['ci_compromiso'], ENT_QUOTES, 'UTF-8'); ?>">
        <span class="lbl" style="padding-left: 6px;">ME COMPROMETO A CUMPLIR CON LAS</span>
      </div>
      <div style="font-size: 10.5px; margin-top: 2px;">SIGUIENTES ACUERDOS DE CONVIVENCIA:</div>

      <div class="lista-acuerdos">
        <?php foreach ($acuerdos as $idx => $texto_acuerdo): ?>
          <div class="acuerdo-item <?php echo ($idx === 7 || $idx === 8) ? 'acuerdo-bold' : ''; ?>">
            <textarea class="acuerdo-input" name="acuerdos[<?php echo $idx; ?>]" rows="1" maxlength="500" aria-label="Acuerdo <?php echo $idx + 1; ?>"><?php echo htmlspecialchars($texto_acuerdo, ENT_QUOTES, 'UTF-8'); ?></textarea>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- 3. FIRMA Y OBSERVACIONES -->
      <div class="fila-ficha" style="margin-top: 10px; height: 22px;">
        <span style="width: 22.5%;"></span>
        <span class="lbl" style="font-weight: bold; font-size: 11px;">FIRMA CONFORME:</span>
        <input type="text" name="firma_conforme" class="linea-input" style="width: 40%; text-align: center; font-size: 11px;" value="<?php echo htmlspecialchars($d['firma_conforme'], ENT_QUOTES, 'UTF-8'); ?>">
      </div>

      <div class="fila-ficha" style="margin-top: 6px;">
        <span class="lbl">OBSERVACION:</span>
        <input type="text" name="observacion_1" class="linea-input" style="flex: 1;" value="<?php echo htmlspecialchars($d['observacion_1'], ENT_QUOTES, 'UTF-8'); ?>">
      </div>
      <div class="fila-ficha">
        <input type="text" name="observacion_2" class="linea-input" style="width: 100%;" value="<?php echo htmlspecialchars($d['observacion_2'], ENT_QUOTES, 'UTF-8'); ?>">
      </div>
      <div class="fila-ficha">
        <input type="text" name="observacion_3" class="linea-input" style="width: 100%;" value="<?php echo htmlspecialchars($d['observacion_3'], ENT_QUOTES, 'UTF-8'); ?>">
      </div>

    </div>
  </form>

  <script>
    (function () {
      var campos = document.querySelectorAll('.acuerdo-input');
      function ajustarAltura(campo) {
        campo.style.height = 'auto';
        campo.style.height = campo.scrollHeight + 'px';
      }
      campos.forEach(function (campo) {
        ajustarAltura(campo);
        campo.addEventListener('input', function () {
          ajustarAltura(campo);
        });
      });
      window.addEventListener('beforeprint', function () {
        campos.forEach(ajustarAltura);
      });
    })();
  </script>
</body>
</html>
<?php
exit();
endif;

/* ==========================================================================
   5. GENERACIÓN DEL PDF CON tFPDF (IDÉNTICO A LA FICHA ORIGINAL)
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

class PDF_FichaInscripcion extends tFPDF {
    function Footer() {
        $this->SetY(-12);
        $this->SetFont('DejaVu', 'I', 7);
        $this->SetTextColor(120, 120, 120);
        $this->Cell(0, 8, 'Página ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
}

$pdf = new PDF_FichaInscripcion('P', 'mm', 'A4');
$pdf->AliasNbPages();
$pdf->SetMargins(12, 10, 12);
$pdf->SetAutoPageBreak(true, 12);

$pdf->AddFont('DejaVu', '', 'DejaVuSansCondensed.ttf', true);
$pdf->AddFont('DejaVu', 'B', 'DejaVuSansCondensed-Bold.ttf', true);
$pdf->AddFont('DejaVu', 'I', 'DejaVuSans-Oblique.ttf', true);

$pdf->AddPage();

// ENCABEZADO INSTITUCIONAL (CINTILLO)
$logo_path = __DIR__ . '/../views/assets/images/brand_icons/logo-educacion-ministerio-header.png';
$pdf->SetFont('DejaVu', 'B', 6.5);
$y_cintillo = $pdf->GetY();

if (file_exists($logo_path)) {
    $pdf->Image($logo_path, 12, $y_cintillo + 1, 52);
}
$pdf->SetXY(12 + 52, $y_cintillo);

$pdf->MultiCell(46, 4.5, "ZONA EDUCATIVA\nESTADO PORTUGUESA", 'L', 'L');
$pdf->SetXY(12 + 52 + 46, $y_cintillo);

$pdf->MultiCell(48, 4.5, "DIRECCION DE EDUCACIÓN\nESTADO PORTUGUESA", 'L', 'L');
$pdf->SetXY(12 + 52 + 46 + 48, $y_cintillo);

$pdf->MultiCell(40, 4.5, "MUNICIPIO ESCOLAR\nTUREN", 'L', 'L');

$pdf->Ln(3);

// TÍTULOS PRINCIPALES
$pdf->SetFont('DejaVu', 'B', 9.5);
$pdf->Cell(186, 4.5, 'COORDINACION DE JOVENES Y ADULTO', 0, 1, 'C');
$pdf->Cell(186, 4.5, 'ESCUELA PARA EL EMPRENDIMIENTO "AMALIA MORANDI".', 0, 1, 'C');
$pdf->Cell(186, 4.5, 'FICHA DE INSCRIPCION AÑO ESCOLAR ' . $d['anio_escolar'], 0, 1, 'C');

$pdf->Ln(2);

// 1. DATOS PERSONALES
$pdf->SetFont('DejaVu', 'B', 8);
$pdf->Cell(186, 4.5, '1-DATOS PERSONALES:', 0, 1, 'L');

$pdf->SetFont('DejaVu', '', 8);
$pdf->Cell(45, 5, '', 0, 0);
$pdf->Cell(35, 5, 'CEDULA DE IDENTIDAD:', 0, 0, 'L');
$pdf->Cell(55, 5, $d['cedula'], 'B', 1, 'C');

$pdf->Cell(18, 5, 'APELLIDOS:', 0, 0, 'L');
$pdf->Cell(77, 5, $d['apellidos'], 'B', 0, 'L');
$pdf->Cell(18, 5, ' NOMBRES:', 0, 0, 'L');
$pdf->Cell(73, 5, $d['nombres'], 'B', 1, 'L');

$pdf->Cell(36, 5, 'LUGAR DE NACIMIENTO:', 0, 0, 'L');
$pdf->Cell(48, 5, $d['lugar_nacimiento'], 'B', 0, 'L');
$pdf->Cell(24, 5, ' FECHA DE NAC.', 0, 0, 'L');
$pdf->Cell(30, 5, $d['fecha_nacimiento'], 'B', 0, 'C');
$pdf->Cell(12, 5, ' EDAD:', 0, 0, 'L');
$pdf->Cell(13, 5, $d['edad'], 'B', 0, 'C');
$pdf->Cell(11, 5, ' SEXO:', 0, 0, 'L');
$pdf->Cell(12, 5, $d['sexo'], 'B', 1, 'C');

$pdf->Cell(42, 5, 'DIRECCION DE HABITACION:', 0, 0, 'L');
$pdf->Cell(144, 5, $d['direccion_habitacion'], 'B', 1, 'L');

$pdf->Cell(18, 5, 'TELEFONO:', 0, 0, 'L');
$pdf->Cell(56, 5, $d['telefono'], 'B', 0, 'L');
$pdf->Cell(16, 5, ' CORREO:', 0, 0, 'L');
$pdf->Cell(96, 5, $d['correo'], 'B', 1, 'L');

$pdf->Cell(33, 5, 'PROFESION U OFICIO:', 0, 0, 'L');
$pdf->Cell(153, 5, $d['profesion_oficio'], 'B', 1, 'L');

$pdf->Cell(19, 5, 'TRABAJA: SI', 0, 0, 'L');
$pdf->Cell(12, 5, $d['trabaja_si'], 'B', 0, 'C');
$pdf->Cell(8, 5, ' NO', 0, 0, 'L');
$pdf->Cell(12, 5, $d['trabaja_no'], 'B', 0, 'C');
$pdf->Cell(33, 5, ' LUGAR DE TRABAJO:', 0, 0, 'L');
$pdf->Cell(102, 5, $d['lugar_trabajo'], 'B', 1, 'L');

$pdf->Cell(28, 5, 'CARGA FAMILIAR:', 0, 0, 'L');
$pdf->Cell(23, 5, $d['carga_familiar'], 'B', 0, 'C');
$pdf->Cell(19, 5, ' RELIGION:', 0, 0, 'L');
$pdf->Cell(116, 5, $d['religion'], 'B', 1, 'L');

$pdf->Cell(19, 5, 'ESTUDIA: SI', 0, 0, 'L');
$pdf->Cell(12, 5, $d['estudia_si'], 'B', 0, 'C');
$pdf->Cell(8, 5, ' NO', 0, 0, 'L');
$pdf->Cell(12, 5, $d['estudia_no'], 'B', 0, 'C');
$pdf->Cell(24, 5, ' INSTITUCION:', 0, 0, 'L');
$pdf->Cell(111, 5, $d['institucion'], 'B', 1, 'L');

$pdf->Cell(38, 5, 'GRADO DE INSTRUCCIÓN:', 0, 0, 'L');
$pdf->Cell(65, 5, $d['grado_instruccion'], 'B', 1, 'L');

$pdf->Cell(37, 5, 'FECHA DE INSCRIPCION:', 0, 0, 'L');
$pdf->Cell(66, 5, $d['fecha_inscripcion'], 'B', 1, 'L');

$pdf->Cell(58, 5, 'CURSOS REALIZADOS ANTERIORMENTE:', 0, 0, 'L');
$pdf->Cell(128, 5, $d['cursos_anteriores'], 'B', 1, 'L');

$m_mark = $d['turno_manana'] !== '' ? $d['turno_manana'] : ' ';
$t_mark = $d['turno_tarde']  !== '' ? $d['turno_tarde']  : ' ';

$pdf->Cell(30, 5, 'CURSO A REALIZAR:', 0, 0, 'L');
$pdf->Cell(65, 5, $d['curso_realizar'], 'B', 0, 'L');
$pdf->Cell(59, 5, ' TURNO: MAÑANA (' . $m_mark . ') TARDE (' . $t_mark . ') HORARIO', 0, 0, 'L');
$pdf->Cell(32, 5, $d['horario'], 'B', 1, 'L');

$pdf->Cell(28, 5, 'CANCELA FICHA SI', 0, 0, 'L');
$pdf->Cell(10, 5, $d['cancela_si'], 'B', 0, 'C');
$pdf->Cell(7, 5, ' NO', 0, 0, 'L');
$pdf->Cell(10, 5, $d['cancela_no'], 'B', 0, 'C');
$pdf->Cell(16, 5, ' APORTE:', 0, 0, 'L');
$pdf->Cell(30, 5, $d['aporte'], 'B', 0, 'L');
$pdf->Cell(26, 5, ' N REFFERENCIA', 0, 0, 'L');
$pdf->Cell(59, 5, $d['referencia'], 'B', 1, 'L');

$pdf->Ln(2);

// 2. COMPROMISO DEL PARTICIPANTE
$pdf->SetFont('DejaVu', 'B', 8);
$pdf->Cell(186, 4.5, '2- COMPROMISO DEL PARTICIPANTE:', 0, 1, 'L');

$pdf->SetFont('DejaVu', '', 8);
$pdf->Cell(7, 5, 'YO.', 0, 0, 'L');
$pdf->Cell(73, 5, $d['yo_compromiso'], 'B', 0, 'L');
$pdf->Cell(13, 5, ' C.I. N°', 0, 0, 'L');
$pdf->Cell(35, 5, $d['ci_compromiso'], 'B', 0, 'C');
$pdf->Cell(58, 5, ' ME COMPROMETO A CUMPLIR CON LAS', 0, 1, 'L');
$pdf->Cell(186, 4.5, 'SIGUIENTES ACUERDOS DE CONVIVENCIA:', 0, 1, 'L');

$pdf->Ln(1);

foreach ($acuerdos as $index => $acuerdo) {
    if ($index === 7 || $index === 8) {
        $pdf->SetFont('DejaVu', 'B', 7.5);
    } else {
        $pdf->SetFont('DejaVu', '', 7.5);
    }
    $pdf->MultiCell(186, 3.8, $acuerdo, 0, 'L');
}

$pdf->Ln(3);

// 3. FIRMA Y OBSERVACIONES
$pdf->SetFont('DejaVu', 'B', 8.5);
$pdf->Cell(42, 6, '', 0, 0);
$pdf->Cell(32, 6, 'FIRMA CONFORME:', 0, 0, 'L');
$pdf->SetFont('DejaVu', '', 8.5);
$pdf->Cell(75, 6, $d['firma_conforme'], 'B', 1, 'C');

$pdf->Ln(2);

$pdf->SetFont('DejaVu', '', 8);
$pdf->Cell(24, 5.5, 'OBSERVACION:', 0, 0, 'L');
$pdf->Cell(162, 5.5, $d['observacion_1'], 'B', 1, 'L');
$pdf->Cell(186, 5.5, $d['observacion_2'], 'B', 1, 'L');
$pdf->Cell(186, 5.5, $d['observacion_3'], 'B', 1, 'L');

$cedula_archivo = preg_replace('/[^A-Za-z0-9_-]/', '', (string)($d['cedula'] ?: 'Estudiante'));
if ($cedula_archivo === '') {
    $cedula_archivo = 'Estudiante';
}
$num_curso_archivo = (int)($d['num_curso'] ?? 1);
while (ob_get_level() > 0) {
    ob_end_clean();
}
$pdf->Output('I', 'Ficha_Inscripcion_' . $cedula_archivo . '_Curso' . $num_curso_archivo . '.pdf');
?>