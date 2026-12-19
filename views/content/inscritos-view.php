<?php
  require_once __DIR__ . '/../../models/lapsoModel.php';
  require_once __DIR__ . '/../../models/planillaModel.php';

  lapsoModel::sincronizar_lapsos_por_fecha_model();

  $lapsos_filtro    = [];
  $motores_filtro   = [];
  $programas_filtro = [];
  $cursos_filtro    = [];
  $planillas_lista  = [];

  try {
      $datos_inscritos  = planillaModel::listar_datos_vista_inscritos_model();
      $lapsos_filtro    = $datos_inscritos['lapsos'];
      $motores_filtro   = $datos_inscritos['motores'];
      $programas_filtro = $datos_inscritos['programas'];
      $cursos_filtro    = $datos_inscritos['cursos'];
      $planillas_lista  = $datos_inscritos['planillas_lista'];
  } catch (Throwable $e) {}

  // Agrupar inscripciones activas/no archivadas por estudiante para detectar si tiene otra planilla/curso
  $inscripciones_por_cedula = [];
  foreach ($planillas_lista as $itemPl) {
      $cedKey = trim((string)($itemPl['cedula'] ?? $itemPl['cod_estudiante'] ?? ''));
      if ($cedKey === '') continue;
      $inscripciones_por_cedula[$cedKey][] = [
          'cod_planilla' => (int)($itemPl['cod_planilla'] ?? 0),
          'num_curso'    => (int)($itemPl['num_curso'] ?? 1),
          'curso'        => ($itemPl['nombre_curso'] ?? 'N/A') . ' (Sección ' . ($itemPl['seccion_curso'] ?? 'Única') . ')',
          'turno'        => (string)($itemPl['turno_actual'] ?? 'Mañana'),
          'lapso'        => (string)($itemPl['descripcion_lapso'] ?? 'Sin lapso')
      ];
  }
?>

<div class="main-panel w-100">
  <div class="content-wrapper w-100 px-4 py-4 dash-wrapper">

    <!-- Encabezado -->
    <div class="welcome-banner p-3 px-4 mb-4 shadow-sm">
      <div class="d-flex align-items-center">
        <span class="welcome-icon mr-3 shadow-sm">
          <i class="mdi mdi-file-find-outline"></i>
        </span>
        <div>
          <h4 class="font-weight-bold text-dark mb-0">Inscritos por Lapso y Búsqueda de Planillas</h4>
          <p class="text-muted mb-0 welcome-subtitle">Filtre las planillas de estudiantes por Lapso, Motor, Programa y Curso (Mañana o Tarde) y gestione las fichas</p>
        </div>
      </div>
    </div>

    <!-- Contenedor Principal con el estilo de estudiante-view -->
    <div class="dash-card p-4 mb-4">

      <!-- Subtarjeta 1: Filtros por Categoría -->
      <div class="card dash-subcard mb-4 shadow-none">
        <div class="card-header dash-subcard-header">
          <h6 class="text-dark font-weight-bold mb-0">
            <i class="mdi mdi-filter-variant text-warning mr-2"></i>Filtros de Búsqueda de Planillas
          </h6>
        </div>
        <div class="card-body">
          <form id="form-filtro-inscritos" class="dash-form">
            <div class="row">
              <div class="col-md-3 form-group">
                <label class="font-weight-bold text-dark">Lapso Académico</label>
                <select class="form-control dash-input" id="f-lapso" name="codigo_lapso" onchange="aplicarFiltrosInscritos()">
                  <option value="">— Todos los Lapsos —</option>
                  <?php foreach ($lapsos_filtro as $lp): ?>
                    <option value="<?php echo $lp['codigo_lapso']; ?>">
                      <?php echo htmlspecialchars($lp['descripcion_lapso'], ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="col-md-3 form-group">
                <label class="font-weight-bold text-dark">Motor</label>
                <select class="form-control dash-input" id="f-motor" name="codigo_motor" onchange="cascadaMotorInscritos()">
                  <option value="">— Todos los Motores —</option>
                  <?php foreach ($motores_filtro as $m): ?>
                    <option value="<?php echo $m['codigo_motor']; ?>">
                      <?php echo htmlspecialchars($m['nombre'], ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="col-md-3 form-group">
                <label class="font-weight-bold text-dark">Programa</label>
                <select class="form-control dash-input" id="f-programa" name="codigo_programa" onchange="cascadaProgramaInscritos()">
                  <option value="">— Todos los Programas —</option>
                  <?php foreach ($programas_filtro as $pr): ?>
                    <option value="<?php echo $pr['codigo_programa']; ?>" data-motor="<?php echo $pr['codigo_motor_asociado']; ?>">
                      <?php echo htmlspecialchars($pr['nombre_programa'], ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>

              <div class="col-md-3 form-group">
                <label class="font-weight-bold text-dark">Curso (Mañana / Tarde)</label>
                <select class="form-control dash-input" id="f-curso" name="codigo_curso" onchange="aplicarFiltrosInscritos()">
                  <option value="">— Todos los Cursos —</option>
                  <?php foreach ($cursos_filtro as $c): ?>
                    <option value="<?php echo $c['codigo_curso']; ?>" data-programa="<?php echo $c['codigo_programa']; ?>">
                      <?php echo htmlspecialchars($c['nombre_curso'] . ' (Sección ' . ($c['seccion'] ?? 'Única') . ', ' . ($c['turno'] ?? 'Mañana') . ')', ENT_QUOTES, 'UTF-8'); ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap mt-2">
              <div>
                <button type="button" class="btn btn-dash-primary px-4 mr-2" onclick="aplicarFiltrosInscritos()">
                  <i class="mdi mdi-magnify mr-1"></i> Buscar Planillas
                </button>
                <button type="button" class="btn btn-dash-light px-4" onclick="limpiarFiltrosInscritos()">
                  <i class="mdi mdi-refresh mr-1"></i> Mostrar Todas
                </button>
              </div>
              <button type="button" id="btn-generar-reporte-matricula" class="btn btn-dash-primary px-4" disabled
                      data-report-url="<?php echo htmlspecialchars(APP_URL . 'report/reporte-grande.php', ENT_QUOTES, 'UTF-8'); ?>"
                      onclick="abrirReporteMatriculaInicial()"
                      title="Seleccione un motor, programa y curso específico">
                <i class="mdi mdi-file-pdf-box mr-1"></i> Generar Reporte PDF
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Subtarjeta 2: Listado y Buscador de Texto del Submenú -->
      <div class="card border-0 shadow-none w-100 bg-transparent">
        <div class="card-body p-0">
          <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap">
            <h5 class="font-weight-bold mb-2 mb-md-0 text-dark">Planillas e Inscripciones por Curso</h5>
            <span id="total-inscritos" class="badge dash-badge-pill">0 registros</span>
          </div>

          <!-- Buscador por filtro igual al submenú de estudiante-view -->
          <div class="mb-4">
            <div class="search-box-dash">
              <i class="mdi mdi-magnify"></i>
              <input type="text" class="form-control" id="buscar-inscrito" placeholder="Buscar por cédula, estudiante, curso o turno (Mañana / Tarde)..." oninput="aplicarFiltrosInscritos()">
            </div>
          </div>

          <div class="table-responsive w-100">
            <table class="table table-hover table-bordered table-categorizada dash-table w-100" id="tabla-inscritos-lapso">
              <thead>
                <tr>
                  <th class="font-weight-bold">Cédula</th>
                  <th class="font-weight-bold">Estudiante</th>
                  <th class="font-weight-bold">Motor</th>
                  <th class="font-weight-bold">Programa</th>
                  <th class="font-weight-bold">Curso Inscrito</th>
                  <th class="font-weight-bold">Lapso</th>
                  <th class="font-weight-bold text-center">Turno</th>
                  <th class="font-weight-bold text-center">Estado</th>
                  <th class="font-weight-bold text-center">Acciones</th>
                </tr>
              </thead>
              <tbody id="tbody-inscritos-lapso">
                <?php if (!empty($planillas_lista)): ?>
                  <?php foreach ($planillas_lista as $pl):
                    $numCurso = (int)($pl['num_curso'] ?? 1);
                    $codPlanillaActual = (int)($pl['cod_planilla'] ?? 0);
                    $fechaNacimiento = (string)($pl['fecha_nacimiento'] ?? '');
                    $nacimiento = DateTime::createFromFormat('!Y-m-d', $fechaNacimiento);
                    $hoy = new DateTime('today');
                    $edadActual = ($fechaNacimiento !== '' && $fechaNacimiento !== '0000-00-00' && $nacimiento && $nacimiento->format('Y-m-d') === $fechaNacimiento && $nacimiento <= $hoy)
                      ? (int)$nacimiento->diff($hoy)->y
                      : '';
                    $cedRaw   = trim((string)($pl['cedula'] ?? $pl['cod_estudiante'] ?? ''));
                    $cedSt    = htmlspecialchars($cedRaw, ENT_QUOTES, 'UTF-8');
                    $nomRaw   = trim(($pl['apellidos'] ?? '') . ' ' . ($pl['nombres'] ?? ''));
                    $nomSt    = htmlspecialchars($nomRaw, ENT_QUOTES, 'UTF-8');
                    $nomMo    = htmlspecialchars($pl['nombre_motor'] ?? 'N/A', ENT_QUOTES, 'UTF-8');
                    $nomPr    = htmlspecialchars($pl['nombre_programa'] ?? 'N/A', ENT_QUOTES, 'UTF-8');
                    $nombreCursoCompleto = ($pl['nombre_curso'] ?? 'N/A') . ' (Sección ' . ($pl['seccion_curso'] ?? 'Única') . ')';
                    $nomCu    = htmlspecialchars($nombreCursoCompleto, ENT_QUOTES, 'UTF-8');
                    $nomLp    = htmlspecialchars($pl['descripcion_lapso'] ?? '', ENT_QUOTES, 'UTF-8');
                    $turPl    = htmlspecialchars($pl['turno_actual'] ?? 'Mañana', ENT_QUOTES, 'UTF-8');
                    $estPl    = htmlspecialchars($pl['estado'] ?? 'Activo', ENT_QUOTES, 'UTF-8');

                    $otrasDescList = [];
                    foreach ($inscripciones_por_cedula[$cedRaw] ?? [] as $otraIns) {
                        if ($otraIns['cod_planilla'] === $codPlanillaActual && $otraIns['num_curso'] === $numCurso) {
                            continue;
                        }
                        $otrasDescList[] = $otraIns['curso'] . ' — ' . $otraIns['turno'] . ' (' . $otraIns['lapso'] . ')';
                    }

                    $jsonArchivar = htmlspecialchars(json_encode([
                        'cedula'       => $cedRaw,
                        'estudiante'   => $nomRaw,
                        'cod_planilla' => $codPlanillaActual,
                        'num_curso'    => $numCurso,
                        'lapso_origen' => (int)($pl['codigo_lapso'] ?? 0),
                        'lapso_nombre' => $pl['descripcion_lapso'] ?? 'Sin lapso',
                        'curso_actual' => $nombreCursoCompleto . ' — ' . ($pl['turno_actual'] ?? 'Mañana'),
                        'tiene_otra'   => !empty($otrasDescList),
                        'otras_desc'   => implode(' | ', $otrasDescList)
                    ], JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');

                    $jsonDetalle = htmlspecialchars(json_encode([
                        'cod_planilla'         => $codPlanillaActual,
                        'num_curso'            => $numCurso,
                        'fecha_inscripcion'    => $pl['fecha_inscripcion'] ?? '',
                        'cedula'               => $cedRaw,
                        'nombres'              => $pl['nombres'] ?? '',
                        'apellidos'            => $pl['apellidos'] ?? '',
                        'fecha_nacimiento'     => $pl['fecha_nacimiento'] ?? '',
                        'edad'                 => $edadActual,
                        'sexo'                 => $pl['sexo'] ?? '',
                        'lugar_nacimiento'     => $pl['lugar_nacimiento'] ?? '',
                        'telefono'             => $pl['telefono'] ?? '',
                        'correo'               => $pl['correo'] ?? '',
                        'direccion_habitacion' => $pl['direccion_habitacion'] ?? '',
                        'profesion_oficio'     => $pl['profesion_oficio'] ?? '',
                        'trabaja'              => $pl['trabaja'] ?? 0,
                        'lugar_trabajo'        => $pl['lugar_trabajo'] ?? '',
                        'carga_familiar'       => $pl['carga_familiar'] ?? 0,
                        'religion'             => $pl['religion'] ?? '',
                        'estudia'              => $pl['estudia'] ?? 0,
                        'institucion'          => $pl['institucion'] ?? '',
                        'grado_instruccion'    => $pl['grado_instruccion'] ?? '',
                        'nombre_motor'         => $pl['nombre_motor'] ?? 'N/A',
                        'nombre_programa'      => $pl['nombre_programa'] ?? 'N/A',
                        'nombre_curso'         => $nombreCursoCompleto,
                        'lapso'                => $nomLp ?: 'Sin lapso',
                        'turno'                => $pl['turno_actual'] ?? 'Mañana',
                        'estado'               => $pl['estado'] ?? 'Activo'
                    ], JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
                  ?>
                    <tr class="fila-inscrito"
                        data-lapso="<?php echo (int)($pl['codigo_lapso'] ?? 0); ?>"
                        data-motor="<?php echo (int)($pl['codigo_motor'] ?? 0); ?>"
                        data-programa="<?php echo (int)($pl['codigo_programa'] ?? 0); ?>"
                        data-curso="<?php echo (int)($pl['codigo_curso'] ?? 0); ?>">
                      <td class="font-weight-bold text-dark"><?php echo $cedSt; ?></td>
                      <td><?php echo $nomSt; ?></td>
                      <td><?php echo $nomMo; ?></td>
                      <td><?php echo $nomPr; ?></td>
                      <td class="font-weight-bold text-dark"><?php echo $nomCu; ?></td>
                      <td><?php echo $nomLp ?: 'Sin lapso'; ?></td>
                      <td class="text-center">
                        <span class="badge badge-light border text-dark px-2 py-1"><?php echo $turPl; ?></span>
                      </td>
                      <td class="text-center">
                        <span class="badge <?php echo $estPl === 'Activo' ? 'bg-success' : 'bg-secondary'; ?> text-white px-2 py-1">
                          <?php echo $estPl; ?>
                        </span>
                      </td>
                      <td class="text-center">
                        <div class="acciones-grupo">
                          <!-- Visualizar Planilla de este curso -->
                          <button type="button" class="btn btn-accion-ver"
                                  data-inscrito="<?php echo $jsonDetalle; ?>"
                                  data-toggle="modal" data-target="#ModalVerInscrito"
                                  onclick="verDetalleInscrito(this)" title="Visualizar Planilla">
                            <i class="mdi mdi-eye"></i>
                          </button>
                          <!-- Imprimir / Editar Planilla PDF con este curso específico -->
                          <a href="<?php echo APP_URL; ?>router/requestReporteEstudiante.php?cod_planilla=<?php echo $codPlanillaActual; ?>&num_curso=<?php echo $numCurso; ?>&modo=editar"
                             target="_blank" class="btn btn-accion-editar" title="Imprimir Planilla de <?php echo $nomCu; ?> (<?php echo $turPl; ?>)">
                            <i class="mdi mdi-printer"></i>
                          </a>
                          <!-- Archivar inscripción (solo esta o ambas si tiene otra) -->
                          <button type="button" class="btn btn-accion-estado btn-accion-archivar"
                                  data-archivar="<?php echo $jsonArchivar; ?>"
                                  data-toggle="modal" data-target="#ModalArchivarInscrito"
                                  onclick="prepararArchivadoInscrito(this)"
                                  title="Archivar esta inscripción">
                            <i class="mdi mdi-archive"></i>
                          </button>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr><td colspan="9" class="text-center text-muted py-4">No hay planillas registradas</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>

    </div>

  </div>
</div>

<!-- Modal Archivar Inscripción (Individual o Ambas) -->
<div class="modal fade dash-modal" id="ModalArchivarInscrito" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-archive text-warning mr-1"></i> Archivar Inscripción</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form class="FormularioAjax dash-form" action="<?php echo APP_URL; ?>router/requestLapso.php" method="POST" data-form="update" autocomplete="off">
        <div class="modal-body p-4">
          <input type="hidden" name="archivarInscrito" value="1">
          <input type="hidden" name="cedula_arch" id="ai-cedula">
          <input type="hidden" name="cod_planilla_arch" id="ai-cod-planilla">
          <input type="hidden" name="num_curso_arch" id="ai-num-curso" value="1">
          <input type="hidden" name="lapso_origen_arch" id="ai-lapso-origen">

          <div class="mb-3">
            <strong>Estudiante:</strong><br>
            <span id="ai-estudiante" class="text-dark font-weight-bold"></span>
            <small class="d-block text-muted">C.I: <span id="ai-cedula-txt"></span></small>
          </div>

          <div class="mb-3">
            <strong>Inscripción seleccionada:</strong><br>
            <span id="ai-curso-actual" class="text-dark font-weight-bold"></span>
            <small class="d-block text-muted">Lapso: <span id="ai-lapso-nombre"></span></small>
          </div>

          <!-- Bloque visible solo si el estudiante tiene otra inscripción/planilla -->
          <div id="ai-bloque-otra" class="alert dash-preview-box p-3 mb-0" style="display: none;">
            <div class="mb-2">
              <strong class="text-dark"><i class="mdi mdi-information-outline text-warning mr-1"></i>Otra inscripción activa detectada:</strong>
              <div id="ai-otras-desc" class="small text-muted mt-1"></div>
            </div>
            <div class="custom-control custom-checkbox mt-2">
              <input type="checkbox" class="custom-control-input" id="ai-incluir-otra" name="incluir_otra_planilla" value="1" onchange="actualizarResumenArchivado()">
              <label class="custom-control-label font-weight-bold text-dark" for="ai-incluir-otra">
                También archivar la otra planilla (enviar ambas a Archivados)
              </label>
            </div>
            <small id="ai-resumen-texto" class="d-block text-muted mt-2">
              Solo se archivará la inscripción seleccionada. La otra planilla y el estudiante permanecerán activos.
            </small>
          </div>

          <!-- Nota cuando es su única inscripción -->
          <div id="ai-bloque-unica" class="alert alert-light border py-2 px-3 mb-0 small text-muted" style="display: none;">
            <i class="mdi mdi-information-outline text-warning mr-1"></i>
            Esta es la única inscripción activa del estudiante. Al archivarla, tanto la planilla como el expediente pasarán a <strong>Estudiantes Archivados</strong>.
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" id="ai-btn-confirmar" class="btn btn-dash-primary">
            <i class="mdi mdi-archive mr-1"></i> Archivar Solo Esta
          </button>
          <button type="button" class="btn btn-dash-light" data-dismiss="modal">Cancelar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Visualizar Planilla de Estudiante -->
<div class="modal fade dash-modal" id="ModalVerInscrito" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-eye text-warning mr-1"></i> Consultar Datos de la Planilla e Inscrito</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body p-4">
        <h6 class="text-dark font-weight-bold mb-3 border-bottom dash-divider pb-2">
          <i class="mdi mdi-file-document-outline text-warning mr-1"></i> Información de la Inscripción
        </h6>
        <div class="row mb-3">
          <div class="col-md-4"><strong>Fecha Inscripción:</strong> <br><span id="vi-fecha" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Estado Planilla:</strong> <br><span id="vi-estado" class="text-muted"></span></div>
        </div>
        <div class="row mb-4">
          <div class="col-md-3"><strong>Lapso:</strong> <br><span id="vi-lapso" class="text-muted"></span></div>
          <div class="col-md-3"><strong>Motor:</strong> <br><span id="vi-motor" class="text-muted"></span></div>
          <div class="col-md-3"><strong>Programa:</strong> <br><span id="vi-programa" class="text-muted"></span></div>
          <div class="col-md-3"><strong>Curso / Turno:</strong> <br><span id="vi-curso-turno" class="text-dark font-weight-bold"></span></div>
        </div>

        <h6 class="text-dark font-weight-bold mb-3 border-bottom dash-divider pb-2">
          <i class="mdi mdi-card-account-details text-warning mr-1"></i> Datos Personales del Estudiante
        </h6>
        <div class="row mb-3">
          <div class="col-md-4"><strong>Cédula:</strong> <br><span id="vi-cedula" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Nombres:</strong> <br><span id="vi-nombres" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Apellidos:</strong> <br><span id="vi-apellidos" class="text-muted"></span></div>
        </div>
        <div class="row mb-3">
          <div class="col-md-4"><strong>Fecha Nacimiento:</strong> <br><span id="vi-fecha-nac" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Edad:</strong> <br><span id="vi-edad" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Sexo:</strong> <br><span id="vi-sexo" class="text-muted"></span></div>
        </div>
        <div class="row mb-3">
          <div class="col-md-4"><strong>Lugar Nacimiento:</strong> <br><span id="vi-lugar-nac" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Teléfono:</strong> <br><span id="vi-telefono" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Correo:</strong> <br><span id="vi-correo" class="text-muted"></span></div>
        </div>
        <div class="row mb-4">
          <div class="col-md-12"><strong>Dirección de Habitación:</strong> <br><span id="vi-direccion" class="text-muted"></span></div>
        </div>

        <h6 class="text-dark font-weight-bold mb-3 border-bottom dash-divider pb-2">
          <i class="mdi mdi-briefcase-outline text-warning mr-1"></i> Datos Socioeconómicos y Académicos
        </h6>
        <div class="row mb-2">
          <div class="col-md-4"><strong>Profesión/Oficio:</strong> <br><span id="vi-profesion" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Lugar de Trabajo:</strong> <br><span id="vi-trabajo" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Grado Instrucción:</strong> <br><span id="vi-grado" class="text-muted"></span></div>
        </div>
      </div>
      <div class="modal-footer">
        <a href="#" id="vi-btn-imprimir" target="_blank" class="btn btn-dash-primary">
          <i class="mdi mdi-printer mr-1"></i> Imprimir Planilla de este Curso
        </a>
        <button type="button" class="btn btn-dash-light" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<script>
function prepararArchivadoInscrito(btn) {
    const d = JSON.parse(btn.getAttribute('data-archivar') || '{}');
    document.getElementById('ai-cedula').value            = d.cedula || '';
    document.getElementById('ai-cod-planilla').value      = d.cod_planilla || '0';
    document.getElementById('ai-num-curso').value         = d.num_curso || '1';
    document.getElementById('ai-lapso-origen').value      = d.lapso_origen || '0';

    document.getElementById('ai-estudiante').textContent  = d.estudiante || '—';
    document.getElementById('ai-cedula-txt').textContent  = d.cedula || '—';
    document.getElementById('ai-curso-actual').textContent = d.curso_actual || '—';
    document.getElementById('ai-lapso-nombre').textContent = d.lapso_nombre || 'Sin lapso';

    const chk = document.getElementById('ai-incluir-otra');
    const bloqueOtra = document.getElementById('ai-bloque-otra');
    const bloqueUnica = document.getElementById('ai-bloque-unica');
    const otrasDesc = document.getElementById('ai-otras-desc');

    if (chk) chk.checked = false;

    if (d.tiene_otra) {
        if (otrasDesc) otrasDesc.textContent = d.otras_desc || '';
        if (bloqueOtra) bloqueOtra.style.display = 'block';
        if (bloqueUnica) bloqueUnica.style.display = 'none';
    } else {
        if (bloqueOtra) bloqueOtra.style.display = 'none';
        if (bloqueUnica) bloqueUnica.style.display = 'block';
    }
    actualizarResumenArchivado(!!d.tiene_otra);
}

function actualizarResumenArchivado(forzarTieneOtra) {
    const chk = document.getElementById('ai-incluir-otra');
    const bloqueOtra = document.getElementById('ai-bloque-otra');
    const resumen = document.getElementById('ai-resumen-texto');
    const btn = document.getElementById('ai-btn-confirmar');
    const tieneOtra = (typeof forzarTieneOtra === 'boolean')
        ? forzarTieneOtra
        : (bloqueOtra && bloqueOtra.style.display !== 'none');

    if (!tieneOtra) {
        if (btn) btn.innerHTML = '<i class="mdi mdi-archive mr-1"></i> Archivar Inscripción';
        return;
    }

    if (chk && chk.checked) {
        if (resumen) resumen.textContent = 'Se archivarán ambas inscripciones y el estudiante pasará completo a Estudiantes Archivados.';
        if (btn) btn.innerHTML = '<i class="mdi mdi-archive mr-1"></i> Archivar Ambas';
    } else {
        if (resumen) resumen.textContent = 'Solo se archivará la inscripción seleccionada. La otra planilla y el estudiante permanecerán activos.';
        if (btn) btn.innerHTML = '<i class="mdi mdi-archive mr-1"></i> Archivar Solo Esta';
    }
}

function cascadaMotorInscritos() {
    const idMotor = document.getElementById('f-motor').value;
    const selProg = document.getElementById('f-programa');
    const selCur  = document.getElementById('f-curso');

    selProg.value = '';
    selCur.value  = '';

    Array.from(selProg.options).forEach(opt => {
        if (!opt.value) return;
        const coincide = !!idMotor && opt.getAttribute('data-motor') === idMotor;
        opt.hidden = !coincide;
        opt.disabled = !coincide;
    });
    selProg.disabled = !idMotor;
    cascadaProgramaInscritos();
}

function cascadaProgramaInscritos() {
    const idProg = document.getElementById('f-programa').value;
    const selCur = document.getElementById('f-curso');
    selCur.value = '';

    Array.from(selCur.options).forEach(opt => {
        if (!opt.value) return;
        const coincide = !!idProg && opt.getAttribute('data-programa') === idProg;
        opt.hidden = !coincide;
        opt.disabled = !coincide;
    });
    selCur.disabled = !idProg;
    aplicarFiltrosInscritos();
}

function aplicarFiltrosInscritos() {
    const fLapso  = document.getElementById('f-lapso').value;
    const fMotor  = document.getElementById('f-motor').value;
    const fProg   = document.getElementById('f-programa').value;
    const fCurso  = document.getElementById('f-curso').value;
    const termino = (document.getElementById('buscar-inscrito')?.value || '').toLowerCase().trim();

    let visibles = 0;

    document.querySelectorAll('#tbody-inscritos-lapso tr.fila-inscrito').forEach(tr => {
        const okLapso = !fLapso || tr.getAttribute('data-lapso') === fLapso;
        const okMotor = !fMotor || tr.getAttribute('data-motor') === fMotor;
        const okProg  = !fProg  || tr.getAttribute('data-programa') === fProg;
        const okCurso = !fCurso || tr.getAttribute('data-curso') === fCurso;
        const okTexto = !termino || tr.textContent.toLowerCase().includes(termino);

        if (okLapso && okMotor && okProg && okCurso && okTexto) {
            tr.style.display = '';
            visibles++;
        } else {
            tr.style.display = 'none';
        }
    });

    const badge = document.getElementById('total-inscritos');
    if (badge) {
        badge.textContent = visibles + ' registro' + (visibles !== 1 ? 's' : '');
    }

    actualizarBotonReporteMatricula();
}

function limpiarFiltrosInscritos() {
    document.getElementById('form-filtro-inscritos').reset();
    const inputBuscar = document.getElementById('buscar-inscrito');
    if (inputBuscar) inputBuscar.value = '';
    cascadaMotorInscritos();
    aplicarFiltrosInscritos();
}

function actualizarBotonReporteMatricula() {
    const boton = document.getElementById('btn-generar-reporte-matricula');
    const motor = document.getElementById('f-motor');
    const programa = document.getElementById('f-programa');
    const curso = document.getElementById('f-curso');
    if (!boton || !motor || !programa || !curso) return;

    const programaSeleccionado = programa.options[programa.selectedIndex];
    const cursoSeleccionado = curso.options[curso.selectedIndex];
    const seleccionValida = !!motor.value && !!programa.value && !!curso.value
        && programaSeleccionado.getAttribute('data-motor') === motor.value
        && cursoSeleccionado.getAttribute('data-programa') === programa.value;
    boton.disabled = !seleccionValida;
    boton.title = seleccionValida
        ? 'Generar matrícula inicial del curso y sección seleccionados'
        : 'Seleccione un motor, programa y curso específico';
}

function abrirReporteMatriculaInicial() {
    actualizarBotonReporteMatricula();
    const boton = document.getElementById('btn-generar-reporte-matricula');
    if (!boton || boton.disabled) return;

    const parametros = new URLSearchParams({
        cod_curso: document.getElementById('f-curso').value,
        modo: 'editar'
    });
    const lapso = document.getElementById('f-lapso').value;
    if (lapso) parametros.set('codigo_lapso', lapso);

    window.open(boton.dataset.reportUrl + '?' + parametros.toString(), '_blank', 'noopener');
}

function verDetalleInscrito(btn) {
    const d = JSON.parse(btn.getAttribute('data-inscrito') || '{}');

    document.getElementById('vi-fecha').textContent       = d.fecha_inscripcion || 'N/A';
    document.getElementById('vi-estado').textContent      = d.estado || 'N/A';
    document.getElementById('vi-lapso').textContent       = d.lapso || 'N/A';
    document.getElementById('vi-motor').textContent       = d.nombre_motor || 'N/A';
    document.getElementById('vi-programa').textContent    = d.nombre_programa || 'N/A';
    document.getElementById('vi-curso-turno').textContent = (d.nombre_curso || 'N/A') + ' (' + (d.turno || 'Mañana') + ')';

    document.getElementById('vi-cedula').textContent      = d.cedula || 'N/A';
    document.getElementById('vi-nombres').textContent     = d.nombres || 'N/A';
    document.getElementById('vi-apellidos').textContent   = d.apellidos || 'N/A';
    document.getElementById('vi-fecha-nac').textContent   = d.fecha_nacimiento || 'N/A';
    document.getElementById('vi-edad').textContent        = d.edad ? (d.edad + ' años') : 'N/A';

    let sexoTxt = d.sexo || 'N/A';
    if (sexoTxt === 'M') sexoTxt = 'Masculino';
    else if (sexoTxt === 'F') sexoTxt = 'Femenino';
    else if (sexoTxt === 'O') sexoTxt = 'Otro';
    document.getElementById('vi-sexo').textContent        = sexoTxt;

    document.getElementById('vi-lugar-nac').textContent   = d.lugar_nacimiento || 'N/A';
    document.getElementById('vi-telefono').textContent    = d.telefono || 'N/A';
    document.getElementById('vi-correo').textContent      = d.correo || 'N/A';
    document.getElementById('vi-direccion').textContent   = d.direccion_habitacion || 'N/A';
    document.getElementById('vi-profesion').textContent   = d.profesion_oficio || 'N/A';
    document.getElementById('vi-trabajo').textContent     = (String(d.trabaja) === '1') ? ('Sí - ' + (d.lugar_trabajo || '')) : 'No';
    document.getElementById('vi-grado').textContent       = d.grado_instruccion || 'N/A';

    const btnImp = document.getElementById('vi-btn-imprimir');
    if (btnImp && d.cod_planilla) {
        btnImp.href = '<?php echo APP_URL; ?>router/requestReporteEstudiante.php?cod_planilla=' + d.cod_planilla + '&num_curso=' + (d.num_curso || 1) + '&modo=editar';
    }
}

document.addEventListener('DOMContentLoaded', function () {
    cascadaMotorInscritos();
    aplicarFiltrosInscritos();
});
</script>