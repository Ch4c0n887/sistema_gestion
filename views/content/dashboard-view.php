<?php
  // Clase puente que hereda de mainModel para acceder legalmente a ejecutar_consulta_simple()
  if (file_exists("./models/mainModel.php")) {
      require_once "./models/mainModel.php";
  } elseif (file_exists(__DIR__ . "/../../models/mainModel.php")) {
      require_once __DIR__ . "/../../models/mainModel.php";
  }

  if (!class_exists('dashboardHelperModel') && class_exists('mainModel')) {
      class dashboardHelperModel extends mainModel {
          public function consultar($sql) {
              return self::ejecutar_consulta_simple($sql);
          }
      }
  }

  $db_stats = [
      'estudiantes'       => 0,
      'planillas'         => 0,
      'lapsos'            => 0,
      'cursos_activos'    => 0,
      'cursos_total'      => 0,
      'programas_activos' => 0,
      'programas_total'   => 0,
      'motores_activos'   => 0,
      'motores_total'     => 0,
      'profesores'        => 0
  ];

  $ultimas_inscripciones_db = [];
  $ultimos_estudiantes_db   = [];
  $cursos_resumen_db        = [];
  $motores_distribucion_db  = [];
  $profesores_db            = [];
  $lapsos_db                = [];

  if (class_exists('dashboardHelperModel')) {
      $ins_dash = new dashboardHelperModel();

      try { $db_stats['estudiantes']       = (int)$ins_dash->consultar("SELECT COUNT(*) FROM estudiante")->fetchColumn(); } catch (Throwable $e) {}
      try { $db_stats['planillas']         = (int)$ins_dash->consultar("SELECT COUNT(*) FROM planilla")->fetchColumn(); } catch (Throwable $e) {}
      try { $db_stats['lapsos']            = (int)$ins_dash->consultar("SELECT COUNT(*) FROM lapso")->fetchColumn(); } catch (Throwable $e) {}
      try { $db_stats['programas_activos'] = (int)$ins_dash->consultar("SELECT COUNT(*) FROM programa WHERE estado='Activo'")->fetchColumn(); } catch (Throwable $e) {}
      try { $db_stats['programas_total']   = (int)$ins_dash->consultar("SELECT COUNT(*) FROM programa")->fetchColumn(); } catch (Throwable $e) {}
      try { $db_stats['motores_activos']   = (int)$ins_dash->consultar("SELECT COUNT(*) FROM motor_asociado WHERE estado='Activo'")->fetchColumn(); } catch (Throwable $e) {}
      try { $db_stats['motores_total']     = (int)$ins_dash->consultar("SELECT COUNT(*) FROM motor_asociado")->fetchColumn(); } catch (Throwable $e) {}
      try { $db_stats['profesores']        = (int)$ins_dash->consultar("SELECT COUNT(*) FROM profesor")->fetchColumn(); } catch (Throwable $e) {}

      try {
          $db_stats['cursos_total']   = (int)$ins_dash->consultar("SELECT COUNT(*) FROM cursos")->fetchColumn();
          $db_stats['cursos_activos'] = (int)$ins_dash->consultar("SELECT COUNT(*) FROM cursos WHERE estado='Activo'")->fetchColumn();
      } catch (Throwable $e) {
          $db_stats['cursos_activos'] = $db_stats['cursos_total'];
      }

      // Últimas inscripciones
      try {
          $q_ins = $ins_dash->consultar("
              SELECT pl.cod_planilla, pl.fecha_inscripcion, pl.turno,
                     e.cedula, e.nombres, e.apellidos,
                     c.nombre_curso, pr.nombre_programa
              FROM planilla pl
              LEFT JOIN estudiante e ON pl.cod_estudiante = e.cedula
              LEFT JOIN cursos c ON pl.cod_curso = c.codigo_curso
              LEFT JOIN programa pr ON c.codigo_programa = pr.codigo_programa
              ORDER BY pl.cod_planilla DESC LIMIT 5
          ");
          $ultimas_inscripciones_db = $q_ins->fetchAll(PDO::FETCH_ASSOC);
      } catch (Throwable $e) {}

      // Últimos estudiantes registrados
      try {
          $q_est = $ins_dash->consultar("SELECT cedula, nombres, apellidos, telefono, correo, profesion_oficio FROM estudiante ORDER BY cedula DESC LIMIT 5");
          $ultimos_estudiantes_db = $q_est->fetchAll(PDO::FETCH_ASSOC);
      } catch (Throwable $e) {}

      // Distribución de Motores y cuántos programas tienen
      try {
          $q_mot = $ins_dash->consultar("
              SELECT m.codigo_motor, m.codigo, m.nombre, m.estado,
                     COUNT(p.codigo_programa) as total_programas
              FROM motor_asociado m
              LEFT JOIN programa p ON m.codigo_motor = p.codigo_motor_asociado
              GROUP BY m.codigo_motor, m.codigo, m.nombre, m.estado
              ORDER BY total_programas DESC, m.nombre ASC LIMIT 5
          ");
          $motores_distribucion_db = $q_mot->fetchAll(PDO::FETCH_ASSOC);
      } catch (Throwable $e) {}

      // Resumen de Cursos con su Programa y Motor
      try {
          $q_cur = $ins_dash->consultar("
              SELECT c.*, p.nombre_programa, m.nombre as nombre_motor
              FROM cursos c
              LEFT JOIN programa p ON c.codigo_programa = p.codigo_programa
              LEFT JOIN motor_asociado m ON p.codigo_motor_asociado = m.codigo_motor
              ORDER BY c.codigo_curso DESC LIMIT 6
          ");
          $cursos_resumen_db = $q_cur->fetchAll(PDO::FETCH_ASSOC);
      } catch (Throwable $e) {}

      // Profesores registrados
      try {
          $q_prof = $ins_dash->consultar("SELECT cedula, nombre_profesor, apellidos, telefono, correo_electronico FROM profesor LIMIT 6");
          $profesores_db = $q_prof->fetchAll(PDO::FETCH_ASSOC);
      } catch (Throwable $e) {}

      // Lapsos registrados
      try {
          $q_lap = $ins_dash->consultar("SELECT codigo_lapso, descripcion_lapso, fecha_lapso FROM lapso ORDER BY codigo_lapso DESC LIMIT 6");
          $lapsos_db = $q_lap->fetchAll(PDO::FETCH_ASSOC);
      } catch (Throwable $e) {}
  }

  // Cálculo de porcentajes para las barras de estado
  $pct_motores   = ($db_stats['motores_total'] > 0)   ? round(($db_stats['motores_activos'] / $db_stats['motores_total']) * 100) : 0;
  $pct_programas = ($db_stats['programas_total'] > 0) ? round(($db_stats['programas_activos'] / $db_stats['programas_total']) * 100) : 0;
  $pct_cursos    = ($db_stats['cursos_total'] > 0)    ? round(($db_stats['cursos_activos'] / $db_stats['cursos_total']) * 100) : 0;
  $base_url      = defined('APP_URL') ? APP_URL : '';
?>

<style>
  .dash-card {
    background: #FCF8EE;
    border: 1px solid #E6DEC8;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }
  .dash-card-hover:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.07);
  }
  .welcome-banner {
    background: linear-gradient(135deg, #FCF8EE 0%, #F7EDD4 100%);
    border: 1px solid #E6DEC8;
    border-left: 5px solid #f6c23e;
    border-radius: 10px;
  }
  .stat-icon-circle {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.55rem;
    flex-shrink: 0;
  }
  .module-tile {
    display: flex;
    align-items: center;
    padding: 12px 14px;
    border-radius: 8px;
    border: 1px solid #E6DEC8;
    background: #F9F3E3;
    color: #2c3e50;
    font-weight: 600;
    font-size: 0.87rem;
    text-decoration: none !important;
    transition: all 0.2s ease;
    height: 100%;
  }
  .module-tile:hover {
    background: #FDF4DC;
    border-color: #f6c23e;
    color: #b58318;
    transform: translateY(-2px);
  }
  .module-tile-icon {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 12px;
    font-size: 1.2rem;
    flex-shrink: 0;
  }
  .dash-tabs .nav-link {
    border: none;
    color: #6c757d;
    font-weight: 600;
    font-size: 0.9rem;
    padding: 12px 18px;
    border-bottom: 3px solid transparent;
    transition: all 0.2s ease;
  }
  .dash-tabs .nav-link.active {
    color: #d19a22 !important;
    background: transparent !important;
    border-bottom: 3px solid #f6c23e;
  }
  .dash-tabs .nav-link:hover {
    color: #d19a22;
  }
  .progress-thin {
    height: 8px;
    border-radius: 10px;
    background-color: #EFE8D5;
  }
  .search-box-dash {
    position: relative;
    width: 240px;
    max-width: 100%;
  }
  .search-box-dash i {
    position: absolute;
    left: 11px;
    top: 50%;
    transform: translateY(-50%);
    color: #888;
  }
  .search-box-dash input {
    padding-left: 32px;
    border-radius: 20px;
    font-size: 0.83rem;
    border: 1px solid #dfd6be;
    background: #F9F3E3;
  }
  .search-box-dash input:focus {
    background: #FCF8EE;
    border-color: #f6c23e;
    box-shadow: 0 0 0 0.15rem rgba(246, 194, 62, 0.2);
  }
</style>

<div class="main-panel w-100">
  <div class="content-wrapper w-100 px-4 py-4" style="background-color: #F7F1E1; min-height: 100vh;">

    <!-- 1. BANNER SUPERIOR DE BIENVENIDA Y RELOJ EN VIVO -->
    <div class="welcome-banner p-3 px-4 mb-4 shadow-sm">
      <div class="row align-items-center">
        <div class="col-md-7 mb-2 mb-md-0">
          <div class="d-flex align-items-center">
            <span class="bg-warning text-white mr-3 shadow-sm" style="width:42px;height:42px;display:inline-flex;align-items:center;justify-content:center;border-radius:8px;font-size:1.3rem;flex-shrink:0;">
              <i class="mdi mdi-view-dashboard"></i>
            </span>
            <div>
              <h4 class="font-weight-bold text-dark mb-0" id="saludo-dinamico">Panel General de Gestión</h4>
              <p class="text-muted mb-0" style="font-size: 0.88rem;">Control académico de motores productivos, programas de formación, cursos e inscripciones</p>
            </div>
          </div>
        </div>
        <div class="col-md-5 text-md-right">
          <div class="d-inline-flex align-items-center border px-3 py-2 rounded shadow-sm" style="background-color:#F9F3E3; border-color:#e6dec8 !important;">
            <i class="mdi mdi-calendar-clock text-warning mr-2" style="font-size: 1.25rem;"></i>
            <div class="text-left">
              <div id="fecha-hoy" class="font-weight-bold text-dark" style="font-size: 0.83rem; line-height: 1.1;">Cargando fecha...</div>
              <small id="reloj-vivo" class="text-muted" style="font-size: 0.78rem;">--:--:--</small>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- 2. FILA DE 4 TARJETAS KPI PRINCIPALES -->
    <div class="row mb-4">
      <!-- Estudiantes -->
      <div class="col-sm-6 col-xl-3 mb-3 mb-xl-0">
        <div class="dash-card dash-card-hover p-3 h-100" style="border-top: 4px solid #f6c23e;">
          <div class="d-flex align-items-center justify-content-between">
            <div>
              <span class="text-muted text-uppercase font-weight-bold" style="font-size: 0.72rem; letter-spacing: 0.5px;">Estudiantes</span>
              <h3 class="font-weight-bold text-dark mb-0 mt-1" id="stat-estudiantes"><?php echo $db_stats['estudiantes']; ?></h3>
            </div>
            <div class="stat-icon-circle" style="background: #F9EED2; color: #d19a22;">
              <i class="mdi mdi-account-group"></i>
            </div>
          </div>
          <div class="mt-3 pt-2 border-top d-flex justify-content-between align-items-center" style="font-size: 0.8rem;">
            <span class="text-muted">Expedientes activos</span>
            <a href="<?php echo $base_url; ?>estudiante" class="font-weight-bold" style="color: #d19a22;">Ver módulo <i class="mdi mdi-arrow-right"></i></a>
          </div>
        </div>
      </div>

      <!-- Inscripciones -->
      <div class="col-sm-6 col-xl-3 mb-3 mb-xl-0">
        <div class="dash-card dash-card-hover p-3 h-100" style="border-top: 4px solid #17a2b8;">
          <div class="d-flex align-items-center justify-content-between">
            <div>
              <span class="text-muted text-uppercase font-weight-bold" style="font-size: 0.72rem; letter-spacing: 0.5px;">Inscripciones</span>
              <h3 class="font-weight-bold text-dark mb-0 mt-1" id="stat-planillas"><?php echo $db_stats['planillas']; ?></h3>
            </div>
            <div class="stat-icon-circle" style="background: #e6f6f8; color: #17a2b8;">
              <i class="mdi mdi-file-document-edit-outline"></i>
            </div>
          </div>
          <div class="mt-3 pt-2 border-top d-flex justify-content-between align-items-center" style="font-size: 0.8rem;">
            <span class="text-muted">Planillas registradas</span>
            <a href="<?php echo $base_url; ?>planilla" class="text-info font-weight-bold">Inscribir <i class="mdi mdi-arrow-right"></i></a>
          </div>
        </div>
      </div>

      <!-- Cursos y Programas -->
      <div class="col-sm-6 col-xl-3 mb-3 mb-sm-0">
        <div class="dash-card dash-card-hover p-3 h-100" style="border-top: 4px solid #28a745;">
          <div class="d-flex align-items-center justify-content-between">
            <div>
              <span class="text-muted text-uppercase font-weight-bold" style="font-size: 0.72rem; letter-spacing: 0.5px;">Cursos Activos</span>
              <h3 class="font-weight-bold text-dark mb-0 mt-1" id="stat-cursos">
                <?php echo $db_stats['cursos_activos']; ?>
                <small class="text-muted font-weight-normal" style="font-size: 0.95rem;">/ <?php echo $db_stats['cursos_total']; ?></small>
              </h3>
            </div>
            <div class="stat-icon-circle" style="background: #eaf6ec; color: #28a745;">
              <i class="mdi mdi-school"></i>
            </div>
          </div>
          <div class="mt-3 pt-2 border-top d-flex justify-content-between align-items-center" style="font-size: 0.8rem;">
            <span class="text-success font-weight-bold"><?php echo $db_stats['programas_activos']; ?> Programas activos</span>
            <a href="<?php echo $base_url; ?>curso" class="text-success font-weight-bold">Gestionar <i class="mdi mdi-arrow-right"></i></a>
          </div>
        </div>
      </div>

      <!-- Motores y Docentes -->
      <div class="col-sm-6 col-xl-3">
        <div class="dash-card dash-card-hover p-3 h-100" style="border-top: 4px solid #6c757d;">
          <div class="d-flex align-items-center justify-content-between">
            <div>
              <span class="text-muted text-uppercase font-weight-bold" style="font-size: 0.72rem; letter-spacing: 0.5px;">Motores / Docentes</span>
              <h3 class="font-weight-bold text-dark mb-0 mt-1">
                <?php echo $db_stats['motores_activos']; ?>
                <small class="text-muted font-weight-normal" style="font-size: 0.95rem;">/ <?php echo $db_stats['profesores']; ?> Prof.</small>
              </h3>
            </div>
            <div class="stat-icon-circle" style="background: #EFECE6; color: #495057;">
              <i class="mdi mdi-cog-transfer-outline"></i>
            </div>
          </div>
          <div class="mt-3 pt-2 border-top d-flex justify-content-between align-items-center" style="font-size: 0.8rem;">
            <span class="text-muted"><?php echo $db_stats['lapsos']; ?> Lapsos creados</span>
            <a href="<?php echo $base_url; ?>programa" class="text-secondary font-weight-bold">Programas <i class="mdi mdi-arrow-right"></i></a>
          </div>
        </div>
      </div>
    </div>

    <!-- 3. FILA INTERMEDIA: ACCESOS RÁPIDOS + SALUD DE LA OFERTA ACADÉMICA -->
    <div class="row mb-4">
      <!-- Columna Izquierda: Cuadrícula de Accesos Rápidos bien alineada -->
      <div class="col-lg-7 mb-4 mb-lg-0">
        <div class="dash-card h-100 d-flex flex-column">
          <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center">
            <h6 class="font-weight-bold text-dark mb-0">
              <i class="mdi mdi-apps text-warning mr-1"></i> Accesos Rápidos del Sistema
            </h6>
            <span class="badge badge-light border text-muted">6 Módulos</span>
          </div>
          <div class="p-3 my-auto">
            <div class="row">
              <div class="col-sm-6 mb-3">
                <a href="<?php echo $base_url; ?>estudiante" class="module-tile">
                  <span class="module-tile-icon" style="background:#F9EED2;color:#d19a22;"><i class="mdi mdi-account-plus"></i></span>
                  <div>
                    <div class="text-dark">Estudiantes</div>
                    <small class="text-muted font-weight-normal">Registro y consulta</small>
                  </div>
                </a>
              </div>
              <div class="col-sm-6 mb-3">
                <a href="<?php echo $base_url; ?>planilla" class="module-tile">
                  <span class="module-tile-icon" style="background:#e6f6f8;color:#17a2b8;"><i class="mdi mdi-file-document-edit"></i></span>
                  <div>
                    <div class="text-dark">Inscripciones</div>
                    <small class="text-muted font-weight-normal">Planillas y cupos</small>
                  </div>
                </a>
              </div>
              <div class="col-sm-6 mb-3">
                <a href="<?php echo $base_url; ?>curso" class="module-tile">
                  <span class="module-tile-icon" style="background:#eaf6ec;color:#28a745;"><i class="mdi mdi-school"></i></span>
                  <div>
                    <div class="text-dark">Gestión de Cursos</div>
                    <small class="text-muted font-weight-normal">Perfiles de egreso</small>
                  </div>
                </a>
              </div>
              <div class="col-sm-6 mb-3">
                <a href="<?php echo $base_url; ?>programa" class="module-tile">
                  <span class="module-tile-icon" style="background:#F9EED2;color:#d19a22;"><i class="mdi mdi-format-list-bulleted"></i></span>
                  <div>
                    <div class="text-dark">Programas</div>
                    <small class="text-muted font-weight-normal">Vinculados a motores</small>
                  </div>
                </a>
              </div>
              <div class="col-sm-6 mb-3 mb-sm-0">
                <a href="<?php echo $base_url; ?>profesor" class="module-tile">
                  <span class="module-tile-icon" style="background:#EFECE6;color:#495057;"><i class="mdi mdi-teach"></i></span>
                  <div>
                    <div class="text-dark">Profesores</div>
                    <small class="text-muted font-weight-normal">Plantilla docente</small>
                  </div>
                </a>
              </div>
              <div class="col-sm-6">
                <a href="<?php echo $base_url; ?>lapso" class="module-tile">
                  <span class="module-tile-icon" style="background:#e8eaf6;color:#3f51b5;"><i class="mdi mdi-calendar-check"></i></span>
                  <div>
                    <div class="text-dark">Lapsos Académicos</div>
                    <small class="text-muted font-weight-normal">Periodos y fechas</small>
                  </div>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Columna Derecha: Estado Operativo (Barras de Progreso de Motores, Programas y Cursos) -->
      <div class="col-lg-5">
        <div class="dash-card h-100 d-flex flex-column">
          <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center">
            <h6 class="font-weight-bold text-dark mb-0">
              <i class="mdi mdi-chart-bar text-warning mr-1"></i> Disponibilidad Académica
            </h6>
            <span class="badge bg-warning text-dark font-weight-bold">En tiempo real</span>
          </div>
          <div class="p-4 my-auto">
            <!-- Barra Motores -->
            <div class="mb-3">
              <div class="d-flex justify-content-between mb-1" style="font-size: 0.85rem;">
                <span class="font-weight-bold text-dark"><i class="mdi mdi-cog text-warning mr-1"></i>Motores Productivos Activos</span>
                <span class="text-muted font-weight-bold"><?php echo $db_stats['motores_activos']; ?> de <?php echo $db_stats['motores_total']; ?> (<?php echo $pct_motores; ?>%)</span>
              </div>
              <div class="progress progress-thin">
                <div class="progress-bar bg-warning" role="progressbar" style="width: <?php echo $pct_motores; ?>%"></div>
              </div>
            </div>

            <!-- Barra Programas -->
            <div class="mb-3">
              <div class="d-flex justify-content-between mb-1" style="font-size: 0.85rem;">
                <span class="font-weight-bold text-dark"><i class="mdi mdi-format-list-bulleted text-info mr-1"></i>Programas de Formación Activos</span>
                <span class="text-muted font-weight-bold"><?php echo $db_stats['programas_activos']; ?> de <?php echo $db_stats['programas_total']; ?> (<?php echo $pct_programas; ?>%)</span>
              </div>
              <div class="progress progress-thin">
                <div class="progress-bar bg-info" role="progressbar" style="width: <?php echo $pct_programas; ?>%"></div>
              </div>
            </div>

            <!-- Barra Cursos -->
            <div class="mb-2">
              <div class="d-flex justify-content-between mb-1" style="font-size: 0.85rem;">
                <span class="font-weight-bold text-dark"><i class="mdi mdi-school text-success mr-1"></i>Cursos / Perfiles Habilitados</span>
                <span class="text-muted font-weight-bold"><?php echo $db_stats['cursos_activos']; ?> de <?php echo $db_stats['cursos_total']; ?> (<?php echo $pct_cursos; ?>%)</span>
              </div>
              <div class="progress progress-thin">
                <div class="progress-bar bg-success" role="progressbar" style="width: <?php echo $pct_cursos; ?>%"></div>
              </div>
            </div>

            <div class="mt-3 pt-2 border-top text-muted" style="font-size: 0.78rem;">
              <i class="mdi mdi-shield-check-outline text-success mr-1"></i>
              Regla activa: Los cursos con programas o motores inactivos se deshabilitan automáticamente.
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- 4. CENTRO DE CONSULTA RÁPIDA CON PESTAÑAS (Cursos, Inscripciones, Estudiantes, Motores y Docentes) -->
    <div class="dash-card mb-2">
      <div class="px-4 pt-2 border-bottom d-flex justify-content-between align-items-center flex-wrap">
        <ul class="nav nav-tabs dash-tabs border-bottom-0" id="dash-main-tabs" role="tablist">
          <li class="nav-item">
            <a class="nav-link active" data-toggle="tab" href="#tab-dash-cursos" role="tab">
              <i class="mdi mdi-school mr-1"></i> Cursos y Programas
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#tab-dash-inscripciones" role="tab">
              <i class="mdi mdi-file-document-edit-outline mr-1"></i> Últimas Inscripciones
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#tab-dash-estudiantes" role="tab">
              <i class="mdi mdi-account-group-outline mr-1"></i> Estudiantes Recientes
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#tab-dash-motores" role="tab">
              <i class="mdi mdi-cog-outline mr-1"></i> Motores y Lapsos
            </a>
          </li>
        </ul>

        <!-- Buscador universal para filtrar dentro de las pestañas -->
        <div class="search-box-dash my-2">
          <i class="mdi mdi-magnify"></i>
          <input type="text" id="buscador-universal-dash" class="form-control form-control-sm" placeholder="Buscar en esta vista...">
        </div>
      </div>

      <div class="p-4">
        <div class="tab-content" id="dash-tabs-content">

          <!-- PESTAÑA 1: CURSOS Y PROGRAMAS -->
          <div class="tab-pane fade show active" id="tab-dash-cursos" role="tabpanel">
            <?php if (!empty($cursos_resumen_db)): ?>
              <div class="row" id="contenedor-filtro-cursos">
                <?php foreach ($cursos_resumen_db as $cur): 
                  $estadoCurso = isset($cur['estado']) ? $cur['estado'] : 'Activo';
                  $badgeCurso  = ($estadoCurso == 'Activo') ? 'bg-success' : 'bg-secondary';
                  $codVisual   = !empty($cur['codigo']) ? $cur['codigo'] : 'CUR-'.$cur['codigo_curso'];
                ?>
                  <div class="col-md-6 col-lg-4 mb-3 item-filtrable">
                    <div class="p-3 border rounded h-100" style="background: #F9F3E3; border-color: #E6DEC8 !important;">
                      <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                          <span class="badge badge-light border text-dark font-weight-bold mb-1"><?php echo htmlspecialchars($codVisual, ENT_QUOTES, 'UTF-8'); ?></span>
                          <h6 class="font-weight-bold text-dark mb-0"><?php echo htmlspecialchars($cur['nombre_curso'], ENT_QUOTES, 'UTF-8'); ?></h6>
                        </div>
                        <span class="badge <?php echo $badgeCurso; ?> text-white px-2 py-1" style="font-size: 0.72rem;">
                          <?php echo htmlspecialchars($estadoCurso, ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                      </div>
                      <div class="text-muted mt-2 pt-2 border-top" style="font-size: 0.82rem;">
                        <div class="mb-1">
                          <i class="mdi mdi-format-list-bulleted text-warning mr-1"></i>
                          <strong>Programa:</strong> <?php echo htmlspecialchars($cur['nombre_programa'] ?? 'Sin programa', ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                        <div>
                          <i class="mdi mdi-cog-outline text-secondary mr-1"></i>
                          <strong>Motor:</strong> <?php echo htmlspecialchars($cur['nombre_motor'] ?? 'Sin motor', ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php else: ?>
              <div class="text-center text-muted py-4">
                <i class="mdi mdi-school-outline d-block mb-2" style="font-size: 2rem; color: #d19a22;"></i>
                No hay cursos registrados todavía. <a href="<?php echo $base_url; ?>curso" class="font-weight-bold" style="color:#d19a22;">Registrar el primero aquí</a>.
              </div>
            <?php endif; ?>
          </div>

          <!-- PESTAÑA 2: ÚLTIMAS INSCRIPCIONES -->
          <div class="tab-pane fade" id="tab-dash-inscripciones" role="tabpanel">
            <div class="table-responsive">
              <table class="table table-hover table-bordered mb-0">
                <thead class="bg-light">
                  <tr>
                    <th class="font-weight-bold text-dark">Planilla</th>
                    <th class="font-weight-bold text-dark">Estudiante</th>
                    <th class="font-weight-bold text-dark">Curso / Programa</th>
                    <th class="font-weight-bold text-dark text-center">Turno / Fecha</th>
                    <th class="font-weight-bold text-dark text-center">Estado</th>
                  </tr>
                </thead>
                <tbody id="recent-body">
                  <?php if (!empty($ultimas_inscripciones_db)): ?>
                    <?php foreach ($ultimas_inscripciones_db as $ins): ?>
                      <tr class="item-filtrable">
                        <td class="align-middle font-weight-bold">#<?php echo htmlspecialchars($ins['cod_planilla'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td class="align-middle font-weight-bold text-dark">
                          <?php echo htmlspecialchars(($ins['nombres'] ?? '') . ' ' . ($ins['apellidos'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>
                          <br><small class="text-muted">C.I: <?php echo htmlspecialchars($ins['cedula'] ?? 'N/A', ENT_QUOTES, 'UTF-8'); ?></small>
                        </td>
                        <td class="align-middle">
                          <span class="text-dark font-weight-medium"><?php echo htmlspecialchars($ins['nombre_curso'] ?? 'Sin curso', ENT_QUOTES, 'UTF-8'); ?></span>
                          <br><small class="text-muted"><?php echo htmlspecialchars($ins['nombre_programa'] ?? '', ENT_QUOTES, 'UTF-8'); ?></small>
                        </td>
                        <td class="align-middle text-center">
                          <span class="badge badge-light border text-dark"><?php echo htmlspecialchars($ins['turno'] ?? 'Mañana', ENT_QUOTES, 'UTF-8'); ?></span>
                          <br><small class="text-muted"><?php echo htmlspecialchars($ins['fecha_inscripcion'] ?? '', ENT_QUOTES, 'UTF-8'); ?></small>
                        </td>
                        <td class="align-middle text-center">
                          <span class="badge bg-success text-white px-2 py-1">Inscrito</span>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <tr>
                      <td colspan="5" class="text-center text-muted py-4">
                        <i class="mdi mdi-information-outline mr-1"></i>No hay inscripciones registradas aún
                      </td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>

          <!-- PESTAÑA 3: ESTUDIANTES RECIENTES -->
          <div class="tab-pane fade" id="tab-dash-estudiantes" role="tabpanel">
            <div class="table-responsive">
              <table class="table table-hover table-bordered mb-0">
                <thead class="bg-light">
                  <tr>
                    <th class="font-weight-bold text-dark">Cédula</th>
                    <th class="font-weight-bold text-dark">Nombres y Apellidos</th>
                    <th class="font-weight-bold text-dark">Teléfono / Correo</th>
                    <th class="font-weight-bold text-dark">Oficio / Profesión</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (!empty($ultimos_estudiantes_db)): ?>
                    <?php foreach ($ultimos_estudiantes_db as $est): ?>
                      <tr class="item-filtrable">
                        <td class="align-middle"><span class="badge badge-light border text-dark font-weight-bold"><?php echo htmlspecialchars($est['cedula'], ENT_QUOTES, 'UTF-8'); ?></span></td>
                        <td class="align-middle font-weight-bold text-dark"><?php echo htmlspecialchars($est['nombres'] . ' ' . $est['apellidos'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td class="align-middle text-muted">
                          <?php echo htmlspecialchars($est['telefono'] ?? 'N/A', ENT_QUOTES, 'UTF-8'); ?>
                          <br><small><?php echo htmlspecialchars($est['correo'] ?? '', ENT_QUOTES, 'UTF-8'); ?></small>
                        </td>
                        <td class="align-middle text-muted"><?php echo htmlspecialchars($est['profesion_oficio'] ?? 'No especificado', ENT_QUOTES, 'UTF-8'); ?></td>
                      </tr>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <tr>
                      <td colspan="4" class="text-center text-muted py-4">No hay estudiantes registrados en la base de datos.</td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>

          <!-- PESTAÑA 4: MOTORES PRODUCTIVOS Y LAPSOS -->
          <div class="tab-pane fade" id="tab-dash-motores" role="tabpanel">
            <div class="row">
              <!-- Lista de Motores y su cantidad de Programas -->
              <div class="col-md-7 mb-3 mb-md-0">
                <h6 class="font-weight-bold text-dark mb-3"><i class="mdi mdi-cog text-warning mr-1"></i>Motores Productivos Registrados</h6>
                <?php if (!empty($motores_distribucion_db)): ?>
                  <div class="list-group">
                    <?php foreach ($motores_distribucion_db as $mot): 
                      $mActivo = ($mot['estado'] == 'Activo');
                    ?>
                      <div class="list-group-item d-flex justify-content-between align-items-center item-filtrable" style="background:#F9F3E3;border-color:#E6DEC8;">
                        <div>
                          <span class="badge badge-light border text-dark font-weight-bold mr-2">Nro: <?php echo htmlspecialchars($mot['codigo'], ENT_QUOTES, 'UTF-8'); ?></span>
                          <strong class="text-dark"><?php echo htmlspecialchars($mot['nombre'], ENT_QUOTES, 'UTF-8'); ?></strong>
                        </div>
                        <div class="d-flex align-items-center">
                          <span class="badge badge-light border text-muted mr-2"><?php echo (int)$mot['total_programas']; ?> Programas</span>
                          <span class="badge <?php echo $mActivo ? 'bg-success' : 'bg-secondary'; ?> text-white px-2 py-1"><?php echo htmlspecialchars($mot['estado'], ENT_QUOTES, 'UTF-8'); ?></span>
                        </div>
                      </div>
                    <?php endforeach; ?>
                  </div>
                <?php else: ?>
                  <p class="text-muted">No hay motores registrados.</p>
                <?php endif; ?>
              </div>

              <!-- Lapsos y Docentes -->
              <div class="col-md-5">
                <h6 class="font-weight-bold text-dark mb-3"><i class="mdi mdi-calendar-range text-warning mr-1"></i>Lapsos y Plantilla Docente</h6>
                <?php if (!empty($lapsos_db)): ?>
                  <?php foreach ($lapsos_db as $lap): ?>
                    <div class="p-3 border rounded mb-2 d-flex justify-content-between align-items-center item-filtrable" style="background:#F9F3E3;border-color:#E6DEC8 !important;">
                      <div>
                        <strong class="text-dark d-block"><?php echo htmlspecialchars($lap['descripcion_lapso'], ENT_QUOTES, 'UTF-8'); ?></strong>
                        <small class="text-muted"><i class="mdi mdi-calendar mr-1"></i><?php echo htmlspecialchars($lap['fecha_lapso'], ENT_QUOTES, 'UTF-8'); ?></small>
                      </div>
                      <span class="badge bg-success text-white">Activo</span>
                    </div>
                  <?php endforeach; ?>
                <?php else: ?>
                  <div class="p-3 border rounded text-center text-muted mb-3" style="background:#F9F3E3;border-color:#E6DEC8 !important;">
                    <i class="mdi mdi-calendar-blank mr-1"></i>Sin lapsos registrados
                  </div>
                <?php endif; ?>

                <div class="p-3 border rounded d-flex justify-content-between align-items-center" style="background:#F9EED2;border-color:#f6c23e !important;">
                  <div>
                    <strong class="text-dark d-block">Docentes Registrados</strong>
                    <small class="text-muted">Total en el sistema: <?php echo $db_stats['profesores']; ?></small>
                  </div>
                  <a href="<?php echo $base_url; ?>profesor" class="btn btn-sm btn-warning text-dark font-weight-bold">Ver Profesores</a>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>

  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  // 1. Saludo dinámico, fecha y reloj en tiempo real
  function actualizarRelojYSaludo() {
    const ahora = new Date();
    const hora = ahora.getHours();
    let saludo = 'Panel General de Gestión';
    if (hora >= 5 && hora < 12) saludo = '¡Buenos días! Panel General de Gestión';
    else if (hora >= 12 && hora < 19) saludo = '¡Buenas tardes! Panel General de Gestión';
    else saludo = '¡Buenas noches! Panel General de Gestión';

    const elSaludo = document.getElementById('saludo-dinamico');
    if (elSaludo) elSaludo.textContent = saludo;

    const elFecha = document.getElementById('fecha-hoy');
    if (elFecha) {
      const opciones = { weekday:'long', year:'numeric', month:'long', day:'numeric' };
      const texto = ahora.toLocaleDateString('es-VE', opciones);
      elFecha.textContent = texto.charAt(0).toUpperCase() + texto.slice(1);
    }

    const elReloj = document.getElementById('reloj-vivo');
    if (elReloj) {
      elReloj.textContent = ahora.toLocaleTimeString('es-VE');
    }
  }
  actualizarRelojYSaludo();
  setInterval(actualizarRelojYSaludo, 1000);

  // 2. Buscador universal para filtrar tarjetas o filas en las pestañas inferiores
  const buscador = document.getElementById('buscador-universal-dash');
  if (buscador) {
    buscador.addEventListener('keyup', function() {
      const termino = this.value.toLowerCase().trim();
      const items = document.querySelectorAll('.item-filtrable');
      items.forEach(item => {
        const texto = item.textContent.toLowerCase();
        item.style.display = texto.includes(termino) ? '' : 'none';
      });
    });
  }
});
</script>