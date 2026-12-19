<?php
  if (is_file(__DIR__ . '/../../models/lapsoModel.php')) { require_once __DIR__ . '/../../models/lapsoModel.php'; lapsoModel::sincronizar_lapsos_por_fecha_model(); }
  if (!class_exists('mainModel')) {
      if (file_exists("./models/mainModel.php")) require_once "./models/mainModel.php";
      elseif (file_exists(__DIR__ . "/../../models/mainModel.php")) require_once __DIR__ . "/../../models/mainModel.php";
  }
  if (!class_exists('puenteSqlHelper') && class_exists('mainModel')) {
      class puenteSqlHelper extends mainModel {
          public function consultar($sql) { return self::ejecutar_consulta_simple($sql); }
      }
  }

  $estudiantes_js = [];
  $motores_act    = [];
  $programas_js   = [];
  $cursos_js      = [];
  $lapsos_act     = [];
  $planillas_bd   = [];

  if (class_exists('puenteSqlHelper')) {
      $ins_hp = new puenteSqlHelper();
      try {
          $cols = $ins_hp->consultar("SHOW COLUMNS FROM planilla")->fetchAll(PDO::FETCH_COLUMN);
          if (!in_array('codigo_planilla', $cols)) $ins_hp->consultar("ALTER TABLE planilla ADD COLUMN codigo_planilla VARCHAR(30) DEFAULT NULL AFTER cod_planilla");
          if (!in_array('cod_curso_2', $cols))     $ins_hp->consultar("ALTER TABLE planilla ADD COLUMN cod_curso_2 INT DEFAULT NULL AFTER cod_curso");
          if (!in_array('turno_2', $cols))         $ins_hp->consultar("ALTER TABLE planilla ADD COLUMN turno_2 VARCHAR(50) DEFAULT NULL AFTER turno");
          if (!in_array('codigo_lapso', $cols))    $ins_hp->consultar("ALTER TABLE planilla ADD COLUMN codigo_lapso INT DEFAULT NULL AFTER cod_estudiante");
          if (!in_array('estado', $cols))          $ins_hp->consultar("ALTER TABLE planilla ADD COLUMN estado VARCHAR(20) NOT NULL DEFAULT 'Activo'");
      } catch (Throwable $e) {}

      try {
          $estudiantes_js = $ins_hp->consultar("SELECT cedula, nombres, apellidos, telefono FROM estudiante WHERE estado = 'Activo' AND COALESCE(archivado, 0) = 0")->fetchAll(PDO::FETCH_ASSOC);
      } catch (Throwable $e) {}
      try {
          $motores_act = $ins_hp->consultar("SELECT codigo_motor, codigo, nombre, descripcion FROM motor_asociado WHERE estado = 'Activo' ORDER BY nombre ASC")->fetchAll(PDO::FETCH_ASSOC);
      } catch (Throwable $e) {}
      try {
          $programas_js = $ins_hp->consultar("SELECT codigo_programa, nombre_programa, codigo_motor_asociado FROM programa WHERE estado = 'Activo' ORDER BY nombre_programa ASC")->fetchAll(PDO::FETCH_ASSOC);
      } catch (Throwable $e) {}
      try {
          $cursos_js = $ins_hp->consultar("SELECT codigo_curso, codigo, nombre_curso, seccion, codigo_programa, duracion, turno, modalidad, cupo_maximo FROM cursos WHERE estado = 'Activo' ORDER BY nombre_curso ASC, seccion ASC")->fetchAll(PDO::FETCH_ASSOC);
      } catch (Throwable $e) {}
      try {
          $lapsos_act = $ins_hp->consultar("SELECT * FROM lapso WHERE estado = 'Activo' ORDER BY codigo_lapso DESC")->fetchAll(PDO::FETCH_ASSOC);
      } catch (Throwable $e) {
          try {
              $lapsos_act = $ins_hp->consultar("SELECT * FROM lapso ORDER BY codigo_lapso DESC")->fetchAll(PDO::FETCH_ASSOC);
          } catch (Throwable $e2) {}
      }
      try {
          $planillas_bd = $ins_hp->consultar("
              SELECT pl.*,
                     e.nombres, e.apellidos,
                     c1.nombre_curso AS nombre_curso_1, c1.seccion AS seccion_curso_1,
                     c2.nombre_curso AS nombre_curso_2, c2.seccion AS seccion_curso_2,
                     l.codigo AS cod_lapso_txt, l.descripcion_lapso
              FROM planilla pl
              LEFT JOIN estudiante e ON pl.cod_estudiante = e.cedula
              LEFT JOIN cursos c1 ON pl.cod_curso = c1.codigo_curso
              LEFT JOIN cursos c2 ON pl.cod_curso_2 = c2.codigo_curso
              LEFT JOIN lapso l ON pl.codigo_lapso = l.codigo_lapso
              WHERE COALESCE(pl.archivado, 0) = 0 AND COALESCE(e.archivado, 0) = 0
              ORDER BY pl.cod_planilla DESC
          ")->fetchAll(PDO::FETCH_ASSOC);
      } catch (Throwable $e) {}
  }
?>

<div class="main-panel w-100">
  <div class="content-wrapper w-100 px-4 py-4 dash-wrapper">

    <!-- Encabezado -->
    <div class="welcome-banner p-3 px-4 mb-4 shadow-sm">
      <div class="d-flex align-items-center">
        <span class="welcome-icon mr-3 shadow-sm">
          <i class="mdi mdi-file-document-edit"></i>
        </span>
        <div>
          <h4 class="font-weight-bold text-dark mb-0">Planilla de Inscripción</h4>
          <p class="text-muted mb-0 welcome-subtitle">Inscriba al estudiante en un curso, en dos turnos opuestos o en dos cursos de la mañana para completar su carga horaria</p>
        </div>
      </div>
    </div>

    <!-- Banner Dinámico de Alertas en Pantalla -->
    <div id="alerta-planilla-box" class="alert dash-preview-box dash-hidden mb-4 shadow-sm">
      <div class="d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
          <i id="alerta-planilla-icono" class="mdi mdi-alert-circle-outline text-warning mr-3 icon-md"></i>
          <div>
            <h6 id="alerta-planilla-titulo" class="font-weight-bold text-dark mb-0">Aviso del Sistema</h6>
            <small id="alerta-planilla-texto" class="text-muted"></small>
          </div>
        </div>
        <button type="button" class="close" onclick="cerrarAlertaPlanilla()"><span>&times;</span></button>
      </div>
    </div>

    <div class="dash-card mb-4">
      <div class="px-4 pt-2 dash-tabs-header">
        <ul class="nav nav-tabs dash-tabs" id="main-tabs" role="tablist">
          <li class="nav-item">
            <a class="nav-link active font-weight-bold" id="tab-nueva-pl-link" data-toggle="tab" href="#tab-nueva" role="tab">
              <i class="mdi mdi-plus-circle mr-1"></i> Nueva Inscripción
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link font-weight-bold" id="tab-lista-pl-link" data-toggle="tab" href="#tab-lista" role="tab">
              <i class="mdi mdi-format-list-bulleted mr-1"></i> Planillas Registradas
            </a>
          </li>
        </ul>
      </div>

      <div class="tab-content dash-tab-content">
        
        <!-- PESTAÑA 1: NUEVA INSCRIPCIÓN -->
        <div class="tab-pane fade show active" id="tab-nueva" role="tabpanel">
          <form class="dash-form" id="form-planilla-inscripcion" action="<?php echo APP_URL; ?>router/requestPlanilla.php" method="POST" autocomplete="off">
            <input type="hidden" name="guardarPlanilla" value="1">

            <!-- 1. Selección de Estudiante -->
            <div class="card dash-subcard mb-4 shadow-none">
              <div class="card-header dash-subcard-header">
                <h6 class="text-dark font-weight-bold mb-0"><i class="mdi mdi-account-search text-warning mr-2"></i>1. Selección de Estudiante</h6>
              </div>
              <div class="card-body">
                <div class="row align-items-center">
                  <div class="col-md-5">
                    <label class="font-weight-bold text-dark">Buscar Cédula del Estudiante <span class="text-gold">*</span></label>
                    <div class="input-group">
                      <input type="text" id="buscar-cedula" class="form-control dash-input" maxlength="15" inputmode="numeric" pattern="[0-9]{6,15}" placeholder="Ej: 32127996">
                      <div class="input-group-append">
                        <button class="btn btn-dash-primary" id="btn-buscar-estudiante" type="button">
                          <i class="mdi mdi-magnify"></i> Buscar
                        </button>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-7 mt-3 mt-md-0">
                    <div class="alert dash-alert-banner dash-hidden align-items-center mb-0" id="est-found-banner">
                      <i class="mdi mdi-account-check text-success mr-3 icon-md"></i>
                      <div>
                        <h6 class="mb-0 font-weight-bold text-dark" id="est-found-name">—</h6>
                        <small class="text-muted" id="est-found-cedula">Cédula: —</small>
                      </div>
                    </div>
                    <input type="hidden" id="p-cod-estudiante" name="cod_estudiante">
                  </div>
                </div>
              </div>
            </div>

            <!-- 2. Datos Generales de la Planilla y Lapso -->
            <div class="card dash-subcard mb-4 shadow-none">
              <div class="card-header dash-subcard-header">
                <h6 class="text-dark font-weight-bold mb-0"><i class="mdi mdi-clipboard-text text-warning mr-2"></i>2. Datos de la Planilla y Lapso Académico</h6>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-4 form-group mb-md-0">
                    <label class="font-weight-bold text-dark">Fecha de Inscripción <span class="text-gold">*</span></label>
                    <input class="form-control dash-input" id="p-fechaInscripcion" name="fecha_inscripcion" type="date" value="<?php echo date('Y-m-d'); ?>">
                  </div>
                  <div class="col-md-3 form-group mb-md-0">
                    <label class="font-weight-bold text-dark">Cancelación de Ficha</label>
                    <select class="form-control dash-input" id="p-cancelacionFicha" name="cancelacion_ficha">
                      <option value="0">Pendiente</option>
                      <option value="1">Cancelado</option>
                    </select>
                  </div>
                  <div class="col-md-5 form-group mb-0">
                    <label class="font-weight-bold text-dark">
                      Lapso Académico <span class="text-gold">*</span>
                      <a href="<?php echo APP_URL; ?>lapso/?return_to=planilla" class="ml-2 dash-link-sm" data-save-form-draft="planilla" data-draft-form="#form-planilla-inscripcion"><i class="mdi mdi-view-dashboard"></i> Gestionar Lapsos</a>
                    </label>
                    <select class="form-control dash-input" id="p-lapso" name="codigo_lapso">
                      <option value="">— Seleccione Lapso —</option>
                      <?php foreach ($lapsos_act as $lp): ?>
                        <option value="<?php echo $lp['codigo_lapso']; ?>" selected>
                          <?php echo htmlspecialchars($lp['descripcion_lapso'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                </div>
              </div>
            </div>

            <!-- 3. Selección de Cursos con Filtro Cruzado Mañana <-> Tarde -->
            <div class="card dash-subcard mb-4 shadow-none">
              <div class="card-header dash-subcard-header d-flex justify-content-between align-items-center flex-wrap">
                <h6 class="text-dark font-weight-bold mb-0"><i class="mdi mdi-school text-warning mr-2"></i>3. Selección de Cursos y Turnos</h6>
                <span class="badge dash-badge-pill">Máximo 2 cursos por inscripción</span>
              </div>
              <div class="card-body">
                
                <!-- CURSO 1 (PRINCIPAL) -->
                <h6 class="font-weight-bold text-dark mb-3"><i class="mdi mdi-numeric-1-box text-warning mr-1"></i>Curso Principal (Obligatorio)</h6>
                <div class="row mb-2">
                  <div class="col-md-3 mb-2">
                    <label class="font-weight-bold text-dark">Motor Asociado <span class="text-gold">*</span> <a href="<?php echo APP_URL; ?>motor/?return_to=planilla" class="ml-2 dash-link-sm" data-save-form-draft="planilla" data-draft-form="#form-planilla-inscripcion"><i class="mdi mdi-view-dashboard"></i> Gestionar Motores</a></label>
                    <select class="form-control dash-input" id="sel-motor-1" onchange="filtrarProgramasPlanilla(1)">
                      <option value="">— Seleccione Motor —</option>
                      <?php foreach ($motores_act as $m): ?>
                        <option value="<?php echo $m['codigo_motor']; ?>"><?php echo htmlspecialchars($m['nombre'], ENT_QUOTES, 'UTF-8'); ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="col-md-3 mb-2">
                    <label class="font-weight-bold text-dark">Programa <span class="text-gold">*</span> <a href="<?php echo APP_URL; ?>programa/?return_to=planilla" class="ml-2 dash-link-sm" data-save-form-draft="planilla" data-draft-form="#form-planilla-inscripcion"><i class="mdi mdi-view-dashboard"></i> Gestionar Programas</a></label>
                    <select class="form-control dash-input" id="sel-programa-1" onchange="filtrarCursosPlanilla(1)" disabled>
                      <option value="">— Seleccione Programa —</option>
                    </select>
                  </div>
                  <div class="col-md-3 mb-2">
                    <label class="font-weight-bold text-dark">Curso 1 <span class="text-gold">*</span> <a href="<?php echo APP_URL; ?>curso/?return_to=planilla" class="ml-2 dash-link-sm" data-save-form-draft="planilla" data-draft-form="#form-planilla-inscripcion"><i class="mdi mdi-view-dashboard"></i> Gestionar Cursos</a></label>
                    <select class="form-control dash-input" id="sel-curso-1" name="cod_curso" onchange="seleccionarCursoDetalle(1)" disabled>
                      <option value="">— Seleccione Curso 1 —</option>
                    </select>
                  </div>
                  <div class="col-md-3 mb-2">
                    <label class="font-weight-bold text-dark">Turno Curso 1 <span class="text-gold">*</span></label>
                    <select class="form-control dash-input" id="p-turno-1" name="turno" onchange="alCambiarTurnoCurso1()">
                      <option value="Mañana">Mañana</option>
                      <option value="Tarde">Tarde</option>
                    </select>
                  </div>
                </div>
                <div id="info-verificacion-curso-1" class="dash-tag-box p-2 mb-3 dash-hidden">
                  <small class="text-dark"><i class="mdi mdi-check-decagram text-success mr-1"></i><strong>Detalle Curso 1:</strong> <span id="txt-detalle-curso-1"></span></small>
                </div>

                <hr class="dash-divider">

                <!-- CONDICIÓN PARA AGREGAR EL SEGUNDO CURSO -->
                <div class="row align-items-center mb-3">
                  <div class="col-md-6">
                    <label class="font-weight-bold text-dark mb-1">
                      <i class="mdi mdi-numeric-2-box text-warning mr-1"></i>Modalidad de inscripción
                    </label>
                    <small class="text-muted d-block">Puede inscribir un curso, dos en turnos opuestos o dos cursos del turno mañana.</small>
                  </div>
                  <div class="col-md-6">
                    <select class="form-control dash-input" id="sel-desea-segundo" name="desea_segundo_curso" onchange="toggleSegundoCursoPlanilla(this.value)">
                      <option value="0" selected>No, inscribir solo 1 curso</option>
                      <option value="1">Inscribir 2 cursos en turnos opuestos</option>
                      <option value="2">Inscribir 2 cursos en la mañana (completar carga horaria)</option>
                    </select>
                  </div>
                </div>

                <!-- CONTENEDOR DEL CURSO 2 (OCULTO POR DEFECTO) -->
                <div id="bloque-segundo-curso" class="dash-hidden pt-2">
                  <div class="alert dash-preview-box py-2 px-3 mb-3">
                    <small class="text-dark font-weight-bold">
                      <i class="mdi mdi-check-circle text-warning mr-1"></i>
                      <span id="texto-filtro-curso-2">El segundo curso debe ser del turno opuesto al primero:</span>
                      <span id="lbl-turno-permitido-2" class="badge bg-warning text-dark px-2">Tarde</span>
                    </small>
                  </div>

                  <div class="row mb-2">
                    <div class="col-md-3 mb-2">
                      <label class="font-weight-bold text-dark">Motor (Curso 2) <span class="text-gold">*</span> <a href="<?php echo APP_URL; ?>motor/?return_to=planilla" class="ml-2 dash-link-sm" data-save-form-draft="planilla" data-draft-form="#form-planilla-inscripcion"><i class="mdi mdi-view-dashboard"></i> Gestionar Motores</a></label>
                      <select class="form-control dash-input" id="sel-motor-2" onchange="filtrarProgramasPlanilla(2)">
                        <option value="">— Seleccione Motor —</option>
                        <?php foreach ($motores_act as $m): ?>
                          <option value="<?php echo $m['codigo_motor']; ?>"><?php echo htmlspecialchars($m['nombre'], ENT_QUOTES, 'UTF-8'); ?></option>
                        <?php endforeach; ?>
                      </select>
                    </div>
                    <div class="col-md-3 mb-2">
                      <label class="font-weight-bold text-dark">Programa (Curso 2) <span class="text-gold">*</span> <a href="<?php echo APP_URL; ?>programa/?return_to=planilla" class="ml-2 dash-link-sm" data-save-form-draft="planilla" data-draft-form="#form-planilla-inscripcion"><i class="mdi mdi-view-dashboard"></i> Gestionar Programas</a></label>
                      <select class="form-control dash-input" id="sel-programa-2" onchange="filtrarCursosPlanilla(2)" disabled>
                        <option value="">— Seleccione Programa —</option>
                      </select>
                    </div>
                    <div class="col-md-3 mb-2">
                      <label class="font-weight-bold text-dark">Curso 2 <span class="text-gold">*</span> <a href="<?php echo APP_URL; ?>curso/?return_to=planilla" class="ml-2 dash-link-sm" data-save-form-draft="planilla" data-draft-form="#form-planilla-inscripcion"><i class="mdi mdi-view-dashboard"></i> Gestionar Cursos</a></label>
                      <select class="form-control dash-input" id="sel-curso-2" name="cod_curso_2" onchange="seleccionarCursoDetalle(2)" disabled>
                        <option value="">— Seleccione Curso 2 —</option>
                      </select>
                    </div>
                    <div class="col-md-3 mb-2">
                      <label class="font-weight-bold text-dark">Turno Curso 2 (Automático) <span class="text-gold">*</span></label>
                      <select class="form-control dash-input" id="p-turno-2" name="turno_2" readonly style="pointer-events: none; background-color: #e9ecef;">
                        <option value="Tarde" selected>Tarde</option>
                        <option value="Mañana">Mañana</option>
                      </select>
                    </div>
                  </div>

                  <div id="info-verificacion-curso-2" class="dash-tag-box p-2 mb-2 dash-hidden">
                    <small class="text-dark"><i class="mdi mdi-check-decagram text-success mr-1"></i><strong>Detalle Curso 2:</strong> <span id="txt-detalle-curso-2"></span></small>
                  </div>

                  <!-- Alerta en vivo si choca el horario entre Curso 1 y Curso 2 -->
                  <div id="alerta-choque-horario" class="alert dash-preview-box dash-hidden mb-0 mt-2">
                    <i class="mdi mdi-clock-alert-outline text-danger mr-2"></i>
                    <strong class="text-danger">¡Atención - Choque de Horario!:</strong>
                    <span id="texto-choque-horario" class="text-dark">El Curso 1 y el Curso 2 tienen el mismo turno.</span>
                  </div>
                </div>

              </div>
            </div>

            <!-- Botones Principales -->
            <div class="d-flex justify-content-start flex-wrap dash-gap-8">
              <button type="button" class="btn btn-dash-primary px-4" onclick="previsualizarPlanillaAntesDeGuardar()">
                <i class="mdi mdi-eye-check-outline mr-1"></i> 1° Visualizar Planilla antes de Guardar
              </button>
              <button type="button" class="btn btn-dash-light px-4" onclick="limpiarPlanillaForm()">
                <i class="mdi mdi-refresh mr-1"></i> Limpiar
              </button>
            </div>

            <!-- MODAL DE VISTA PREVIA Y GUARDADO DEFINITIVO -->
            <div class="modal fade dash-modal" id="ModalPrevisualizarPlanilla" tabindex="-1" role="dialog" aria-hidden="true">
              <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title font-weight-bold">
                      <i class="mdi mdi-file-find-outline text-warning mr-1"></i> Vista Previa de Planilla de Inscripción
                    </h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                  </div>
                  <div class="modal-body p-4">
                    <div class="dash-preview-box mb-3">
                      <h6 class="font-weight-bold text-dark mb-1"><i class="mdi mdi-shield-check-outline text-success mr-1"></i>Verificación previa completada sin choque de horario</h6>
                      <small class="text-muted">Confirme los datos de la planilla y presione "Confirmar y Guardar Planilla".</small>
                    </div>
                    <div class="row mb-3">
                      <div class="col-md-6"><strong>Estudiante:</strong> <br><span id="prev-pl-estudiante" class="text-dark font-weight-bold"></span></div>
                      <div class="col-md-6"><strong>Cédula:</strong> <br><span id="prev-pl-cedula" class="text-muted"></span></div>
                    </div>
                    <div class="row mb-3">
                      <div class="col-md-4"><strong>Fecha de Inscripción:</strong> <br><span id="prev-pl-fecha" class="text-muted"></span></div>
                      <div class="col-md-4"><strong>Estado de Ficha:</strong> <br><span id="prev-pl-ficha" class="text-muted"></span></div>
                      <div class="col-md-4"><strong>Lapso Académico:</strong> <br><span id="prev-pl-lapso" class="text-dark font-weight-bold"></span></div>
                    </div>
                    <hr class="dash-divider">
                    <div class="row mb-0">
                      <div class="col-md-6">
                        <strong>1° Curso Principal:</strong> <br>
                        <span id="prev-pl-curso1" class="text-success font-weight-bold"></span><br>
                        <small class="text-muted">Turno: <strong id="prev-pl-turno1"></strong></small>
                      </div>
                      <div class="col-md-6">
                        <strong>2° Segundo Curso:</strong> <br>
                        <span id="prev-pl-curso2" class="text-dark font-weight-bold"></span><br>
                        <small class="text-muted">Turno: <strong id="prev-pl-turno2"></strong></small>
                      </div>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="button" id="btn-confirmar-guardar-planilla" class="btn btn-dash-primary px-4" onclick="enviarPlanillaAjax()">
                      <i class="mdi mdi-check-circle mr-1"></i> 2° Confirmar y Guardar Planilla
                    </button>
                    <button type="button" class="btn btn-dash-light" data-dismiss="modal">Volver a Editar</button>
                  </div>
                </div>
              </div>
            </div>

          </form>
        </div>
        
        <!-- PESTAÑA 2: PLANILLAS REGISTRADAS -->
        <div class="tab-pane fade" id="tab-lista" role="tabpanel">
          <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap">
            <h5 class="font-weight-bold mb-2 mb-md-0 text-dark">Planillas de Inscripción Registradas</h5>
            <span class="badge dash-badge-pill"><?php echo count($planillas_bd); ?> planillas</span>
          </div>

          <div class="mb-4">
            <div class="search-box-dash">
              <i class="mdi mdi-magnify"></i>
              <input type="text" class="form-control" id="buscar-planilla" placeholder="Buscar estudiante o curso..." oninput="filtrarTablaPlanillas()">
            </div>
          </div>

          <div class="table-responsive">
            <table class="table table-hover table-bordered dash-table" id="tabla-planillas">
              <thead>
                <tr>
                  <th>Fecha</th>
                  <th>Estudiante</th>
                  <th>Curso 1 / Turno</th>
                  <th>Curso 2 / Turno</th>
                  <th>Lapso</th>
                  <th class="text-center">Estado</th>
                  <th class="text-center">Acciones</th>
                </tr>
              </thead>
              <tbody id="tbody-planillas">
                <?php if (!empty($planillas_bd)): ?>
                  <?php foreach ($planillas_bd as $pl):
                    $esAct  = (($pl['estado'] ?? 'Activo') === 'Activo');
                    $idPl   = (int)$pl['cod_planilla'];
                    $nomEs  = htmlspecialchars(($pl['nombres'] ?? '') . ' ' . ($pl['apellidos'] ?? ''), ENT_QUOTES, 'UTF-8');
                    $cedEs  = htmlspecialchars($pl['cod_estudiante'] ?? '', ENT_QUOTES, 'UTF-8');
                    $cur1   = htmlspecialchars(($pl['nombre_curso_1'] ?? 'Sin curso') . ' (Sección ' . ($pl['seccion_curso_1'] ?? 'Única') . ')', ENT_QUOTES, 'UTF-8');
                    $tur1   = htmlspecialchars($pl['turno'] ?? 'Mañana', ENT_QUOTES, 'UTF-8');
                    $cur2   = !empty($pl['nombre_curso_2']) ? htmlspecialchars($pl['nombre_curso_2'] . ' (Sección ' . ($pl['seccion_curso_2'] ?? 'Única') . ')', ENT_QUOTES, 'UTF-8') : '';
                    $tur2   = htmlspecialchars($pl['turno_2'] ?? '', ENT_QUOTES, 'UTF-8');
                    $lapTx  = htmlspecialchars(($pl['cod_lapso_txt'] ?? '') . ' ' . ($pl['descripcion_lapso'] ?? ''), ENT_QUOTES, 'UTF-8');
                    $ficha  = ((int)($pl['cancelacion_ficha'] ?? 0) === 1) ? 'Cancelado' : 'Pendiente';
                    $estPl  = htmlspecialchars($pl['estado'] ?? 'Activo', ENT_QUOTES, 'UTF-8');
                  ?>
                    <tr>
                      <td><?php echo htmlspecialchars($pl['fecha_inscripcion'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                      <td>
                        <strong class="text-dark"><?php echo $nomEs; ?></strong>
                        <br><small class="text-muted">C.I: <?php echo $cedEs; ?></small>
                      </td>
                      <td>
                        <span class="badge badge-light border text-dark font-weight-bold"><?php echo $cur1; ?></span>
                        <br><small class="text-muted">Turno: <?php echo $tur1; ?></small>
                      </td>
                      <td>
                        <?php if ($cur2): ?>
                          <span class="badge badge-light border text-dark font-weight-bold"><?php echo $cur2; ?></span>
                          <br><small class="text-muted">Turno: <?php echo $tur2 ?: '—'; ?></small>
                        <?php else: ?>
                          <small class="text-muted">Sin 2do curso</small>
                        <?php endif; ?>
                      </td>
                      <td><?php echo $lapTx ?: '—'; ?></td>
                      <td class="text-center"><span class="badge <?php echo $esAct ? 'bg-success' : 'bg-secondary'; ?> text-white px-2 py-1"><?php echo $estPl; ?></span></td>
                      <td class="text-center">
                        <div class="acciones-grupo">
                          <button type="button" class="btn btn-accion-ver"
                                  data-est="<?php echo $nomEs . ' (C.I: ' . $cedEs . ')'; ?>"
                                  data-curso1="<?php echo $cur1 . ' (' . $tur1 . ')'; ?>"
                                  data-curso2="<?php echo $cur2 ? ($cur2 . ' (' . $tur2 . ')') : 'No inscrito'; ?>"
                                  data-lapso="<?php echo $lapTx; ?>"
                                  data-ficha="<?php echo $ficha; ?>"
                                  data-toggle="modal" data-target="#ModalVerPlanillaGuardada"
                                  onclick="verPlanillaGuardada(this)" title="Visualizar">
                            <i class="mdi mdi-eye"></i>
                          </button>
                          <button type="button" class="btn btn-accion-editar"
                                  data-id="<?php echo $idPl; ?>"
                                  data-curso1id="<?php echo (int)($pl['cod_curso'] ?? 0); ?>"
                                  data-turno1="<?php echo $tur1; ?>"
                                  data-curso2id="<?php echo (int)($pl['cod_curso_2'] ?? 0); ?>"
                                  data-turno2="<?php echo $tur2; ?>"
                                  data-lapsoid="<?php echo (int)($pl['codigo_lapso'] ?? 0); ?>"
                                  data-ficha="<?php echo (int)($pl['cancelacion_ficha'] ?? 0); ?>"
                                  data-estado="<?php echo $estPl; ?>"
                                  data-toggle="modal" data-target="#ModalModificarPlanilla"
                                  onclick="cargarDatosUpdatePlanilla(this)" title="Modificar">
                            <i class="mdi mdi-pencil"></i>
                          </button>
                          <form class="FormularioAjax d-inline" action="<?php echo APP_URL; ?>router/requestPlanilla.php" method="POST" data-form="update">
                            <input type="hidden" name="cambiarEstadoPlanilla" value="1">
                            <input type="hidden" name="cod_planilla_status" value="<?php echo $idPl; ?>">
                            <input type="hidden" name="estado_actual" value="<?php echo $estPl; ?>">
                            <button type="submit" class="btn btn-accion-estado <?php echo $esAct ? 'btn-accion-activo' : 'btn-accion-inactivo'; ?>" title="Activar / Desactivar">
                              <i class="mdi mdi-<?php echo $esAct ? 'toggle-switch' : 'toggle-switch-off'; ?>"></i>
                            </button>
                          </form>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr><td colspan="7" class="text-center text-muted py-4">Sin planillas registradas</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

      </div>
    </div>

  </div>
</div>

<!-- Modal Consultar Planilla Guardada -->
<div class="modal fade dash-modal" id="ModalVerPlanillaGuardada" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-eye text-warning mr-1"></i> Detalle de Planilla Registrada</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body p-4">
        <div class="mb-3"><strong>Estudiante:</strong> <br><span id="vpg-est" class="text-dark font-weight-bold"></span></div>
        <div class="mb-3"><strong>Curso Principal (1):</strong> <br><span id="vpg-curso1" class="text-success font-weight-bold"></span></div>
        <div class="mb-3"><strong>Segundo Curso (2):</strong> <br><span id="vpg-curso2" class="text-muted"></span></div>
        <div class="row mb-0">
          <div class="col-md-6"><strong>Lapso Académico:</strong> <br><span id="vpg-lapso" class="text-muted"></span></div>
          <div class="col-md-6"><strong>Ficha:</strong> <br><span id="vpg-ficha" class="text-muted"></span></div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-dash-light" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Modificar Planilla -->
<div class="modal fade dash-modal" id="ModalModificarPlanilla" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-pencil text-warning mr-1"></i> Modificar Planilla de Inscripción</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <form class="FormularioAjax dash-form" action="<?php echo APP_URL; ?>router/requestPlanilla.php" method="POST" data-form="update">
        <div class="modal-body">
          <input type="hidden" name="actualizarPlanilla" value="1">
          <input type="hidden" name="cod_planilla_up" id="up-pl-id">
          <div class="row">
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Modalidad de cursos</label>
              <select class="form-control dash-input" name="modo_cursos_up" id="up-pl-modo" onchange="actualizarModalModalidad(true)">
                <option value="0">Un curso</option>
                <option value="1">Dos cursos en turnos opuestos</option>
                <option value="2">Dos cursos en la mañana</option>
              </select>
            </div>
            <div class="col-md-8 form-group">
              <label class="font-weight-bold text-dark">Curso Principal (1) <span class="text-gold">*</span> <a href="<?php echo APP_URL; ?>curso/?return_to=planilla" class="ml-2 dash-link-sm" data-save-form-draft="planilla" data-draft-form="#form-planilla-inscripcion"><i class="mdi mdi-view-dashboard"></i> Gestionar Cursos</a></label>
              <select class="form-control dash-input" name="cod_curso_up" id="up-pl-curso1" onchange="sincronizarModalCurso1()" required>
                <?php foreach ($cursos_js as $c): ?>
                  <option value="<?php echo $c['codigo_curso']; ?>" data-turno="<?php echo htmlspecialchars($c['turno'] ?? 'Mañana', ENT_QUOTES, 'UTF-8'); ?>">
                    <?php echo htmlspecialchars($c['nombre_curso'] . ' (Sección ' . ($c['seccion'] ?? 'Única') . ', Turno: ' . ($c['turno'] ?? 'Mañana') . ')', ENT_QUOTES, 'UTF-8'); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Turno Curso 1</label>
              <select class="form-control dash-input" name="turno_up" id="up-pl-turno1" onchange="filtrarCurso2ModalUpdate()">
                <option value="Mañana">Mañana</option>
                <option value="Tarde">Tarde</option>
              </select>
            </div>
            <div class="col-md-8 form-group">
              <label class="font-weight-bold text-dark">Segundo Curso <a href="<?php echo APP_URL; ?>curso/?return_to=planilla" class="ml-2 dash-link-sm" data-save-form-draft="planilla" data-draft-form="#form-planilla-inscripcion"><i class="mdi mdi-view-dashboard"></i> Gestionar Cursos</a></label>
              <select class="form-control dash-input" name="cod_curso_2_up" id="up-pl-curso2" onchange="sincronizarModalCurso2()">
                <option value="">— Sin segundo curso —</option>
                <?php foreach ($cursos_js as $c): ?>
                  <option value="<?php echo $c['codigo_curso']; ?>" data-turno="<?php echo htmlspecialchars($c['turno'] ?? 'Tarde', ENT_QUOTES, 'UTF-8'); ?>">
                    <?php echo htmlspecialchars($c['nombre_curso'] . ' (Sección ' . ($c['seccion'] ?? 'Única') . ', Turno: ' . ($c['turno'] ?? 'Tarde') . ')', ENT_QUOTES, 'UTF-8'); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Turno Curso 2</label>
              <select class="form-control dash-input" name="turno_2_up" id="up-pl-turno2" readonly style="pointer-events: none; background-color: #e9ecef;">
                <option value="">— Ninguno —</option>
                <option value="Mañana">Mañana</option>
                <option value="Tarde">Tarde</option>
              </select>
            </div>
            <div class="col-md-4 form-group mb-0">
              <label class="font-weight-bold text-dark">Lapso Académico</label>
              <select class="form-control dash-input" name="codigo_lapso_up" id="up-pl-lapso" required>
                <?php foreach ($lapsos_act as $lp): ?>
                  <option value="<?php echo $lp['codigo_lapso']; ?>"><?php echo htmlspecialchars($lp['descripcion_lapso'] ?? '', ENT_QUOTES, 'UTF-8'); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4 form-group mb-0">
              <label class="font-weight-bold text-dark">Cancelación Ficha</label>
              <select class="form-control dash-input" name="cancelacion_ficha_up" id="up-pl-ficha">
                <option value="0">Pendiente</option>
                <option value="1">Cancelado</option>
              </select>
            </div>
            <div class="col-md-4 form-group mb-0">
              <label class="font-weight-bold text-dark">Estado</label>
              <select class="form-control dash-input" name="estado_up" id="up-pl-estado">
                <option value="Activo">Activo</option>
                <option value="Inactivo">Inactivo</option>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-dash-primary"><i class="mdi mdi-content-save mr-1"></i> Guardar Cambios</button>
          <button type="button" class="btn btn-dash-light" data-dismiss="modal">Cancelar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
const estudiantesPlGlob = <?php echo json_encode($estudiantes_js, JSON_UNESCAPED_UNICODE); ?>;
const programasPlGlob   = <?php echo json_encode($programas_js, JSON_UNESCAPED_UNICODE); ?>;
const cursosPlGlob      = <?php echo json_encode($cursos_js, JSON_UNESCAPED_UNICODE); ?>;

function normalizarTurnoStr(t) {
  const s = String(t || '').trim().toLowerCase();
  if (s.includes('tarde')) return 'tarde';
  if (s.includes('mañana') || s.includes('manana')) return 'mañana';
  if (s.includes('noche')) return 'noche';
  return s;
}

function obtenerTurnoOpuesto(turnoBase) {
  return normalizarTurnoStr(turnoBase) === 'mañana' ? 'Tarde' : 'Mañana';
}

function lanzarAlertaPlanilla(titulo, texto, tipo = 'warning') {
  const box  = document.getElementById('alerta-planilla-box');
  const tEl  = document.getElementById('alerta-planilla-titulo');
  const txEl = document.getElementById('alerta-planilla-texto');
  const icEl = document.getElementById('alerta-planilla-icono');

  if (box && tEl && txEl) {
    tEl.textContent   = titulo;
    txEl.textContent  = texto;
    box.style.display = 'block';
    if (tipo === 'success') icEl.className = 'mdi mdi-check-circle-outline text-success mr-3 icon-md';
    else if (tipo === 'error') icEl.className = 'mdi mdi-close-circle-outline text-danger mr-3 icon-md';
    else icEl.className = 'mdi mdi-alert-circle-outline text-warning mr-3 icon-md';
  }

  if (typeof Swal !== 'undefined') {
    Swal.fire({ title: titulo, text: texto, icon: tipo, confirmButtonText: 'Entendido' });
  } else if (typeof swal !== 'undefined') {
    swal(titulo, texto, tipo);
  } else {
    alert(titulo + "\n\n" + texto);
  }
}

function cerrarAlertaPlanilla() {
  const box = document.getElementById('alerta-planilla-box');
  if (box) box.style.display = 'none';
}

function buscarEstudiantePlanilla() {
  const ced = document.getElementById('buscar-cedula').value.trim();
  if (!ced) {
    lanzarAlertaPlanilla('Cédula vacía', 'Por favor ingrese el número de cédula del estudiante que desea inscribir.', 'warning');
    return;
  }
  const est = estudiantesPlGlob.find(e => String(e.cedula).trim().toLowerCase() === ced.toLowerCase());
  const banner = document.getElementById('est-found-banner');
  if (est) {
    document.getElementById('p-cod-estudiante').value = est.cedula;
    document.getElementById('est-found-name').textContent = est.nombres + ' ' + est.apellidos;
    document.getElementById('est-found-cedula').textContent = 'Cédula verificada: ' + est.cedula;
    banner.style.display = 'flex';
    lanzarAlertaPlanilla('Estudiante Verificado', 'Se cargó correctamente a ' + est.nombres + ' ' + est.apellidos + '.', 'success');
  } else {
    document.getElementById('p-cod-estudiante').value = '';
    banner.style.display = 'none';
    lanzarAlertaPlanilla('Estudiante No Encontrado', 'No existe ningún estudiante activo con la cédula "' + ced + '". Regístrelo primero en el módulo de Estudiantes.', 'error');
  }
}

function filtrarProgramasPlanilla(num) {
  const motorId = document.getElementById('sel-motor-' + num).value;
  const selProg = document.getElementById('sel-programa-' + num);
  const selCur  = document.getElementById('sel-curso-' + num);
  const infoBox = document.getElementById('info-verificacion-curso-' + num);

  selProg.innerHTML = '<option value="">— Seleccione Programa —</option>';
  selCur.innerHTML  = '<option value="">— Seleccione Curso ' + num + ' —</option>';
  selCur.disabled   = true;
  if (infoBox) infoBox.style.display = 'none';

  if (!motorId) {
    selProg.disabled = true;
    return;
  }

  let filtrados = programasPlGlob.filter(p => String(p.codigo_motor_asociado) === String(motorId));

  if (!filtrados.length) {
    lanzarAlertaPlanilla('Sin programas activos', 'El motor seleccionado no tiene programas de formación activos.', 'warning');
    selProg.disabled = true;
    return;
  }

  filtrados.forEach(p => {
    const op = document.createElement('option');
    op.value = p.codigo_programa;
    op.textContent = p.nombre_programa;
    selProg.appendChild(op);
  });
  selProg.disabled = false;
  selProg.removeAttribute('disabled');
}

function filtrarCursosPlanilla(num) {
  const progId  = document.getElementById('sel-programa-' + num).value;
  const selCur  = document.getElementById('sel-curso-' + num);
  const infoBox = document.getElementById('info-verificacion-curso-' + num);
  const modoCursos = document.getElementById('sel-desea-segundo').value;

  selCur.innerHTML = '<option value="">— Seleccione Curso ' + num + ' —</option>';
  if (infoBox) infoBox.style.display = 'none';

  if (!progId) {
    selCur.disabled = true;
    return;
  }

  let filtrados = cursosPlGlob.filter(c => String(c.codigo_programa) === String(progId));

  if (num === 1 && modoCursos === '2') {
    filtrados = filtrados.filter(c => normalizarTurnoStr(c.turno) === 'mañana');
  }

  if (num === 2 && modoCursos !== '0') {
    const idCurso1 = document.getElementById('sel-curso-1').value;
    const turnoPermitido2 = modoCursos === '2'
      ? 'Mañana'
      : obtenerTurnoOpuesto(document.getElementById('p-turno-1').value);

    filtrados = filtrados.filter(c =>
      normalizarTurnoStr(c.turno) === normalizarTurnoStr(turnoPermitido2) &&
      String(c.codigo_curso) !== String(idCurso1)
    );

    if (!filtrados.length) {
      lanzarAlertaPlanilla(
        'Sin cursos disponibles en el turno ' + turnoPermitido2,
        'El programa seleccionado no tiene otro curso activo en el turno ' + turnoPermitido2 + '. Seleccione otro programa o motor.',
        'warning'
      );
      selCur.disabled = true;
      return;
    }
  } else {
    if (!filtrados.length) {
      lanzarAlertaPlanilla('Sin cursos activos', 'El programa seleccionado no tiene cursos habilitados en este momento.', 'warning');
      selCur.disabled = true;
      return;
    }
  }

  filtrados.forEach(c => {
    const op = document.createElement('option');
    op.value = c.codigo_curso;
    op.textContent = c.nombre_curso + ' (Sección ' + c.seccion + ', Turno: ' + (c.turno || 'Mañana') + ')';
    selCur.appendChild(op);
  });
  selCur.disabled = false;
  selCur.removeAttribute('disabled');
}

function seleccionarCursoDetalle(num) {
  const selCur  = document.getElementById('sel-curso-' + num);
  const selTur  = document.getElementById('p-turno-' + num);
  const infoBox = document.getElementById('info-verificacion-curso-' + num);
  const txtDet  = document.getElementById('txt-detalle-curso-' + num);

  if (!selCur || !selCur.value) {
    if (infoBox) infoBox.style.display = 'none';
    return;
  }

  const cursoObj = cursosPlGlob.find(c => String(c.codigo_curso) === String(selCur.value));
  if (cursoObj) {
    if (num === 1 && cursoObj.turno && selTur) {
      selTur.value = normalizarTurnoStr(cursoObj.turno) === 'tarde' ? 'Tarde' : 'Mañana';
    }
    if (infoBox && txtDet) {
      txtDet.textContent = cursoObj.nombre_curso + ' | Sección: ' + cursoObj.seccion + ' | Duración: ' + (cursoObj.duracion || 'No especificada') + ' | Modalidad: ' + (cursoObj.modalidad || 'Presencial') + ' | Turno: ' + (cursoObj.turno || 'Mañana') + ' | Cupo máx: ' + (cursoObj.cupo_maximo || '25');
      infoBox.style.display = 'block';
    }
  }

  if (num === 1) {
    actualizarTurnoOpuestoEnCurso2();
  } else {
    verificarChoqueHorarioEnVivo();
  }
}

function alCambiarTurnoCurso1() {
  actualizarTurnoOpuestoEnCurso2();
}

function actualizarTurnoOpuestoEnCurso2() {
  const modoCursos     = document.getElementById('sel-desea-segundo').value;
  const turno1          = document.getElementById('p-turno-1').value;
  const turnoPermitido2 = modoCursos === '2' ? 'Mañana' : obtenerTurnoOpuesto(turno1);
  const selTurno2       = document.getElementById('p-turno-2');
  const lblPermitido2   = document.getElementById('lbl-turno-permitido-2');
  const notaFiltro2     = document.getElementById('texto-filtro-curso-2');
  const prog2           = document.getElementById('sel-programa-2');

  if (modoCursos === '2') {
    const turno1Select = document.getElementById('p-turno-1');
    turno1Select.value = 'Mañana';
    turno1Select.disabled = true;
  } else {
    document.getElementById('p-turno-1').disabled = false;
  }

  if (selTurno2) selTurno2.value = turnoPermitido2;
  if (lblPermitido2) lblPermitido2.textContent = turnoPermitido2;
  if (notaFiltro2) {
    notaFiltro2.textContent = modoCursos === '2'
      ? 'El primer y el segundo curso deben ser del turno Mañana.'
      : 'El segundo curso debe ser del turno opuesto al primero.';
  }

  if (prog2 && prog2.value) {
    filtrarCursosPlanilla(2);
  }
  verificarChoqueHorarioEnVivo();
}

function toggleSegundoCursoPlanilla(valor) {
  const bloque2 = document.getElementById('bloque-segundo-curso');
  const alertaChoque = document.getElementById('alerta-choque-horario');
  const modoCursos = String(valor);
  const turno1Select = document.getElementById('p-turno-1');

  if (modoCursos !== '0') {
    bloque2.style.display = 'block';
    turno1Select.disabled = modoCursos === '2';
    if (modoCursos === '2') turno1Select.value = 'Mañana';
    const prog1 = document.getElementById('sel-programa-1');
    if (prog1.value) filtrarCursosPlanilla(1);
    actualizarTurnoOpuestoEnCurso2();
  } else {
    turno1Select.disabled = false;
    bloque2.style.display = 'none';
    if (alertaChoque) alertaChoque.style.display = 'none';
    document.getElementById('sel-motor-2').value = '';
    document.getElementById('sel-programa-2').innerHTML = '<option value="">— Seleccione Programa —</option>';
    document.getElementById('sel-programa-2').disabled = true;
    document.getElementById('sel-curso-2').innerHTML = '<option value="">— Seleccione Curso 2 —</option>';
    document.getElementById('sel-curso-2').disabled = true;
    document.getElementById('info-verificacion-curso-2').style.display = 'none';
    const prog1 = document.getElementById('sel-programa-1');
    if (prog1.value) filtrarCursosPlanilla(1);
  }
}

function verificarChoqueHorarioEnVivo() {
  const desea2 = document.getElementById('sel-desea-segundo').value !== '0';
  const alerta = document.getElementById('alerta-choque-horario');
  const txtAl  = document.getElementById('texto-choque-horario');
  if (!desea2) {
    if (alerta) alerta.style.display = 'none';
    return true;
  }

  const c1 = document.getElementById('sel-curso-1').value;
  const c2 = document.getElementById('sel-curso-2').value;
  const t1 = document.getElementById('p-turno-1').value;
  const t2 = document.getElementById('p-turno-2').value;

  if (c1 && c2 && c1 === c2) {
    txtAl.textContent = 'No puede elegir el mismo curso dos veces. Seleccione un segundo curso diferente.';
    alerta.style.display = 'block';
    return false;
  }

  const mismaMananaPermitida = document.getElementById('sel-desea-segundo').value === '2' &&
    normalizarTurnoStr(t1) === 'mañana' &&
    normalizarTurnoStr(t2) === 'mañana';

  if (t1 && t2 && normalizarTurnoStr(t1) === normalizarTurnoStr(t2) && !mismaMananaPermitida) {
    txtAl.textContent = 'El Curso 1 y el Curso 2 tienen asignado el mismo turno (' + t1 + '). Seleccione turnos opuestos o use la modalidad de dos cursos en la mañana.';
    alerta.style.display = 'block';
    return false;
  }

  alerta.style.display = 'none';
  return true;
}

function previsualizarPlanillaAntesDeGuardar() {
  const codEst = document.getElementById('p-cod-estudiante').value;
  const selC1  = document.getElementById('sel-curso-1');
  const selC2  = document.getElementById('sel-curso-2');
  const selT1  = document.getElementById('p-turno-1');
  const selT2  = document.getElementById('p-turno-2');
  const selLap = document.getElementById('p-lapso');
  const modoCursos = document.getElementById('sel-desea-segundo').value;
  const desea2 = modoCursos !== '0';

  if (!codEst) {
    lanzarAlertaPlanilla('Falta Estudiante', 'Primero escriba la cédula y presione "Buscar" para seleccionar un estudiante.', 'warning');
    return;
  }
  if (!selLap.value) {
    lanzarAlertaPlanilla('Falta Lapso Académico', 'Seleccione un Lapso Académico activo para la planilla.', 'warning');
    return;
  }
  if (!selC1.value) {
    lanzarAlertaPlanilla('Falta Curso Principal', 'Seleccione el Motor, Programa y el Curso Principal (Curso 1).', 'warning');
    return;
  }

  if (desea2) {
    if (!selC2.value) {
      lanzarAlertaPlanilla('Falta Segundo Curso', 'Seleccione el segundo curso según la modalidad elegida.', 'warning');
      return;
    }
    if (selC1.value === selC2.value) {
      lanzarAlertaPlanilla('Cursos Idénticos', 'El segundo curso debe ser diferente al Curso Principal.', 'error');
      return;
    }
    if (modoCursos === '1' && normalizarTurnoStr(selT1.value) === normalizarTurnoStr(selT2.value)) {
      lanzarAlertaPlanilla('¡Choque de Horario Detectado!', 'Un curso debe ser en la Mañana y el otro en la Tarde.', 'error');
      return;
    }
    if (modoCursos === '2') {
      const curso1 = cursosPlGlob.find(c => String(c.codigo_curso) === String(selC1.value));
      const curso2 = cursosPlGlob.find(c => String(c.codigo_curso) === String(selC2.value));
      if (!curso1 || !curso2 || normalizarTurnoStr(curso1.turno) !== 'mañana' || normalizarTurnoStr(curso2.turno) !== 'mañana') {
        lanzarAlertaPlanilla('Cursos no válidos para esta modalidad', 'Seleccione dos cursos distintos registrados para el turno Mañana.', 'warning');
        return;
      }
    }
  }

  document.getElementById('prev-pl-estudiante').textContent = document.getElementById('est-found-name').textContent;
  document.getElementById('prev-pl-cedula').textContent     = codEst;
  document.getElementById('prev-pl-fecha').textContent      = document.getElementById('p-fechaInscripcion').value;
  document.getElementById('prev-pl-ficha').textContent      = document.getElementById('p-cancelacionFicha').value === '1' ? 'Cancelado' : 'Pendiente';
  document.getElementById('prev-pl-lapso').textContent      = selLap.options[selLap.selectedIndex].text;
  document.getElementById('prev-pl-curso1').textContent     = selC1.options[selC1.selectedIndex].text;
  document.getElementById('prev-pl-turno1').textContent     = selT1.value;

  if (desea2 && selC2.value) {
    document.getElementById('prev-pl-curso2').textContent = selC2.options[selC2.selectedIndex].text;
    document.getElementById('prev-pl-turno2').textContent = selT2.value;
  } else {
    document.getElementById('prev-pl-curso2').textContent = 'No aplica (Solo 1 curso)';
    document.getElementById('prev-pl-turno2').textContent = '—';
  }

  $('#ModalPrevisualizarPlanilla').modal('show');
}

function enviarPlanillaAjax() {
  const form = document.getElementById('form-planilla-inscripcion');
  const btn  = document.getElementById('btn-confirmar-guardar-planilla');

  form.querySelectorAll('select:disabled').forEach(s => {
    if (s.value !== '') {
      s.disabled = false;
      s.removeAttribute('disabled');
    }
  });

  if (btn) btn.disabled = true;
  const formData = new FormData(form);

  fetch(form.action, {
    method: 'POST',
    body: formData
  })
  .then(res => res.json())
  .then(data => {
    if (btn) btn.disabled = false;
    $('#ModalPrevisualizarPlanilla').modal('hide');

    if (data.Tipo === 'success') {
      lanzarAlertaPlanilla(data.Titulo || 'Guardado', data.Texto || 'Planilla registrada correctamente.', 'success');
      setTimeout(() => { window.location.reload(); }, 1400);
    } else {
      lanzarAlertaPlanilla(data.Titulo || 'Atención', data.Texto || 'Verifique los datos ingresados.', data.Tipo || 'warning');
    }
  })
  .catch(() => {
    if (btn) btn.disabled = false;
    $('#ModalPrevisualizarPlanilla').modal('hide');
    lanzarAlertaPlanilla('Error de conexión', 'No se pudo procesar la respuesta del servidor.', 'error');
  });
}

function limpiarPlanillaForm() {
  document.getElementById('buscar-cedula').value = '';
  document.getElementById('p-cod-estudiante').value = '';
  document.getElementById('est-found-banner').style.display = 'none';
  document.getElementById('info-verificacion-curso-1').style.display = 'none';
  document.getElementById('info-verificacion-curso-2').style.display = 'none';
  toggleSegundoCursoPlanilla('0');
  document.getElementById('sel-desea-segundo').value = '0';
  ['sel-programa-1','sel-curso-1','sel-programa-2','sel-curso-2'].forEach(id => {
    document.getElementById(id).disabled = true;
  });
}

function verPlanillaGuardada(b) {
  document.getElementById('vpg-est').textContent    = b.getAttribute('data-est') || '—';
  document.getElementById('vpg-curso1').textContent = b.getAttribute('data-curso1') || '—';
  document.getElementById('vpg-curso2').textContent = b.getAttribute('data-curso2') || '—';
  document.getElementById('vpg-lapso').textContent  = b.getAttribute('data-lapso') || '—';
  document.getElementById('vpg-ficha').textContent  = b.getAttribute('data-ficha') || '—';
}

// Filtros de cursos del modal de modificación.
function sincronizarModalCurso1() {
  const selC1 = document.getElementById('up-pl-curso1');
  const selT1 = document.getElementById('up-pl-turno1');
  if (selC1 && selC1.selectedIndex >= 0) {
    const t = selC1.options[selC1.selectedIndex].getAttribute('data-turno');
    if (t) selT1.value = normalizarTurnoStr(t) === 'tarde' ? 'Tarde' : 'Mañana';
  }
  filtrarCurso2ModalUpdate(true);
}

function actualizarModalModalidad(resetearCurso2 = false) {
  const modo = document.getElementById('up-pl-modo').value;
  const selC1 = document.getElementById('up-pl-curso1');
  const selT1 = document.getElementById('up-pl-turno1');
  const selC2 = document.getElementById('up-pl-curso2');

  Array.from(selC1.options).forEach(opt => {
    if (!opt.value) return;
    const turno = normalizarTurnoStr(opt.getAttribute('data-turno'));
    opt.hidden = modo === '2' && turno !== 'mañana';
  });

  if (modo === '2') {
    const cursoActual = selC1.options[selC1.selectedIndex];
    if (!cursoActual || normalizarTurnoStr(cursoActual.getAttribute('data-turno')) !== 'mañana') {
      const primerCursoMañana = Array.from(selC1.options).find(opt =>
        opt.value && normalizarTurnoStr(opt.getAttribute('data-turno')) === 'mañana'
      );
      if (primerCursoMañana) selC1.value = primerCursoMañana.value;
    }
  }

  sincronizarModalCurso1();
  selT1.disabled = modo === '2';
  selC2.disabled = modo === '0';
  selC2.required = modo !== '0';
  filtrarCurso2ModalUpdate(resetearCurso2);
}

function filtrarCurso2ModalUpdate(resetearCurso2 = false) {
  const modo = document.getElementById('up-pl-modo').value;
  const selC1 = document.getElementById('up-pl-curso1');
  const selT1 = document.getElementById('up-pl-turno1');
  const selC2 = document.getElementById('up-pl-curso2');
  const selT2 = document.getElementById('up-pl-turno2');

  const turnoPermitido = modo === '2' ? 'mañana' : normalizarTurnoStr(obtenerTurnoOpuesto(selT1.value));
  if (resetearCurso2) selC2.value = '';

  Array.from(selC2.options).forEach(opt => {
    if (!opt.value) return;
    const turnoOpt = opt.getAttribute('data-turno') || 'Tarde';
    const okTurno  = modo === '0' || normalizarTurnoStr(turnoOpt) === turnoPermitido;
    const okCurso  = String(opt.value) !== String(selC1.value);
    opt.hidden = !(okTurno && okCurso);
  });

  sincronizarModalCurso2();
}

function sincronizarModalCurso2() {
  const selC2 = document.getElementById('up-pl-curso2');
  const selT2 = document.getElementById('up-pl-turno2');
  if (!selC2.value) {
    selT2.value = '';
  } else {
    const opt = selC2.options[selC2.selectedIndex];
    selT2.value = opt.getAttribute('data-turno') || '';
  }
}

function cargarDatosUpdatePlanilla(b) {
  document.getElementById('up-pl-id').value     = b.getAttribute('data-id') || '';
  document.getElementById('up-pl-curso1').value = b.getAttribute('data-curso1id') || '';
  document.getElementById('up-pl-turno1').value = normalizarTurnoStr(b.getAttribute('data-turno1')) === 'tarde' ? 'Tarde' : 'Mañana';
  const curso2 = b.getAttribute('data-curso2id') || '';
  const mismoTurnoManana = curso2 &&
    normalizarTurnoStr(b.getAttribute('data-turno1')) === 'mañana' &&
    normalizarTurnoStr(b.getAttribute('data-turno2')) === 'mañana';
  document.getElementById('up-pl-modo').value = !curso2 ? '0' : (mismoTurnoManana ? '2' : '1');
  actualizarModalModalidad(false);
  document.getElementById('up-pl-curso2').value = b.getAttribute('data-curso2id') || '';
  filtrarCurso2ModalUpdate(false);
  sincronizarModalCurso2();
  document.getElementById('up-pl-lapso').value  = b.getAttribute('data-lapsoid') || '';
  document.getElementById('up-pl-ficha').value  = b.getAttribute('data-ficha') || '0';
  document.getElementById('up-pl-estado').value = b.getAttribute('data-estado') || 'Activo';
}

function filtrarTablaPlanillas() {
  const q = (document.getElementById('buscar-planilla')?.value || '').toLowerCase().trim();
  document.querySelectorAll('#tbody-planillas tr').forEach(tr => {
    if (tr.cells.length <= 1) return;
    tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
  });
}

window.addEventListener('formdraft:restored', function (event) {
  if (!event.detail || event.detail.source !== 'planilla') return;
  const values = event.detail.values;
  const modo = values['sel-desea-segundo'] || '0';
  const cedula = values['buscar-cedula'] || '';

  document.getElementById('p-cod-estudiante').value = '';
  document.getElementById('est-found-banner').style.display = 'none';
  if (cedula) {
    const estudiante = estudiantesPlGlob.find(item => String(item.cedula).trim().toLowerCase() === cedula.trim().toLowerCase());
    if (estudiante) {
      document.getElementById('p-cod-estudiante').value = estudiante.cedula;
      document.getElementById('est-found-name').textContent = estudiante.nombres + ' ' + estudiante.apellidos;
      document.getElementById('est-found-cedula').textContent = 'Cédula verificada: ' + estudiante.cedula;
      document.getElementById('est-found-banner').style.display = 'flex';
    } else {
      document.getElementById('p-cod-estudiante').value = '';
      document.getElementById('est-found-banner').style.display = 'none';
    }
  }

  document.getElementById('sel-desea-segundo').value = modo;
  toggleSegundoCursoPlanilla(modo);

  const motor1 = document.getElementById('sel-motor-1');
  motor1.value = values['sel-motor-1'] || '';
  if (motor1.value) {
    filtrarProgramasPlanilla(1);
    document.getElementById('sel-programa-1').value = values['sel-programa-1'] || '';
    if (document.getElementById('sel-programa-1').value) {
      filtrarCursosPlanilla(1);
      document.getElementById('sel-curso-1').value = values['sel-curso-1'] || '';
      seleccionarCursoDetalle(1);
    }
  }

  const turno1 = document.getElementById('p-turno-1');
  if (modo !== '2' && values['p-turno-1']) turno1.value = values['p-turno-1'];
  if (modo !== '0') actualizarTurnoOpuestoEnCurso2();

  const motor2 = document.getElementById('sel-motor-2');
  motor2.value = values['sel-motor-2'] || '';
  if (modo !== '0' && motor2.value) {
    filtrarProgramasPlanilla(2);
    document.getElementById('sel-programa-2').value = values['sel-programa-2'] || '';
    if (document.getElementById('sel-programa-2').value) {
      filtrarCursosPlanilla(2);
      document.getElementById('sel-curso-2').value = values['sel-curso-2'] || '';
      seleccionarCursoDetalle(2);
    }
  }
});

const formularioPlanilla = document.getElementById('form-planilla-inscripcion');
const buscarCedulaPlanilla = document.getElementById('buscar-cedula');
const botonBuscarEstudiante = document.getElementById('btn-buscar-estudiante');

if (formularioPlanilla) {
  formularioPlanilla.addEventListener('submit', event => event.preventDefault());
}

if (botonBuscarEstudiante) {
  botonBuscarEstudiante.addEventListener('click', event => {
    event.preventDefault();
    buscarEstudiantePlanilla();
  });
}

if (buscarCedulaPlanilla) {
  buscarCedulaPlanilla.addEventListener('keydown', event => {
    if (event.key === 'Enter') {
      event.preventDefault();
      buscarEstudiantePlanilla();
    }
  });
}
</script>