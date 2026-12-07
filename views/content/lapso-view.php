<?php
  if (!class_exists('mainModel')) {
      if (file_exists("./models/mainModel.php")) require_once "./models/mainModel.php";
      elseif (file_exists(__DIR__ . "/../../models/mainModel.php")) require_once __DIR__ . "/../../models/mainModel.php";
  }
  if (!class_exists('puenteSqlHelper') && class_exists('mainModel')) {
      class puenteSqlHelper extends mainModel {
          public function consultar($sql) { return self::ejecutar_consulta_simple($sql); }
      }
  }

  $lista_lapsos_bd = [];
  $lapso_activo_hoy = null;

  if (class_exists('puenteSqlHelper')) {
      $ins_hl = new puenteSqlHelper();
      try {
          $lista_lapsos_bd = $ins_hl->consultar("
              SELECT l.*,
                     (SELECT COUNT(*) FROM planilla pl WHERE pl.codigo_lapso = l.codigo_lapso) AS total_inscritos
              FROM lapso l
              ORDER BY l.codigo_lapso DESC
          ")->fetchAll(PDO::FETCH_ASSOC);

          foreach ($lista_lapsos_bd as $lp) {
              if (($lp['estado'] ?? 'Activo') === 'Activo') {
                  $lapso_activo_hoy = $lp;
                  break;
              }
          }
      } catch (Throwable $e) {}
  }
?>

<div class="main-panel w-100">
  <div class="content-wrapper w-100 px-4 py-4 dash-wrapper">
    
    <!-- HEADER -->
    <div class="welcome-banner p-3 px-4 mb-4 shadow-sm">
      <div class="d-flex align-items-center">
        <span class="welcome-icon mr-3 shadow-sm">
          <i class="mdi mdi-calendar-range"></i>
        </span>
        <div>
          <h4 class="mb-0 font-weight-bold text-dark">Gestión de Lapsos Académicos</h4>
          <p class="text-muted mb-0 welcome-subtitle">Creación, habilitación e inhabilitación de períodos vinculados a las planillas de inscripción</p>
        </div>
      </div>
    </div>

    <?php if ($lapso_activo_hoy): ?>
      <div class="alert dash-alert-banner d-flex align-items-center mb-4 shadow-sm">
        <i class="mdi mdi-calendar-check mr-3 text-success icon-md"></i>
        <div>
          <strong class="text-dark">Lapso Habilitado Actual:</strong>
          <span class="font-weight-bold text-success"><?php echo htmlspecialchars($lapso_activo_hoy['codigo'] ?: ('LAP-' . $lapso_activo_hoy['codigo_lapso']), ENT_QUOTES, 'UTF-8'); ?></span>
          &nbsp;<span class="text-muted">|</span>&nbsp;
          <span class="text-muted"><?php echo htmlspecialchars($lapso_activo_hoy['descripcion_lapso'] ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
        </div>
      </div>
    <?php endif; ?>

    <!-- Contenedor Principal de Pestañas -->
    <div class="dash-card mb-4">
      <div class="px-4 pt-2 dash-tabs-header">
        <ul class="nav nav-tabs dash-tabs" id="lapsoTabs" role="tablist">
          <li class="nav-item">
            <a class="nav-link active font-weight-bold" data-toggle="tab" href="#tab-crear" role="tab">
              <i class="mdi mdi-plus-circle mr-1"></i> Crear Lapso
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link font-weight-bold" data-toggle="tab" href="#tab-lista" role="tab">
              <i class="mdi mdi-format-list-bulleted mr-1"></i> Lista de Lapsos (Habilitar / Inhabilitar)
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link font-weight-bold" data-toggle="tab" href="#tab-migrar" role="tab">
              <i class="mdi mdi-swap-horizontal mr-1"></i> Mudar Estudiantes (Egreso)
            </a>
          </li>
        </ul>
      </div>

      <div class="tab-content dash-tab-content">

        <!-- TAB 1: CREAR LAPSO (Campos cortos y limitados) -->
        <div class="tab-pane fade show active" id="tab-crear" role="tabpanel">
          <form class="FormularioAjax dash-form w-100" action="<?php echo APP_URL; ?>router/requestLapso.php" method="POST" data-form="save" autocomplete="off">
            <input type="hidden" name="guardarLapso" value="1">
            <div class="card dash-subcard mb-4 shadow-none w-100">
              <div class="card-header dash-subcard-header">
                <h6 class="text-dark font-weight-bold mb-0">
                  <i class="mdi mdi-calendar-plus mr-2 text-warning"></i>Nuevo Lapso Académico
                </h6>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-3 mb-3">
                    <label class="font-weight-bold text-dark">Código del Lapso <span class="text-gold">*</span></label>
                    <input type="text" class="form-control dash-input" name="codigo" id="l-codigo" maxlength="16" placeholder="Ej: LAP-2026-I" required>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="font-weight-bold text-dark">Descripción del Lapso <span class="text-gold">*</span></label>
                    <input type="text" class="form-control dash-input" name="descripcion_lapso" id="l-descripcion" maxlength="80" placeholder="Ej: Primer Período Académico 2026" required>
                  </div>
                  <div class="col-md-3 mb-3">
                    <label class="font-weight-bold text-dark">Estado Inicial</label>
                    <select class="form-control dash-input" name="estado">
                      <option value="Activo">Habilitado (Activo)</option>
                      <option value="Inactivo">Inhabilitado (Inactivo)</option>
                    </select>
                  </div>
                  <div class="col-md-4 mb-2">
                    <label class="font-weight-bold text-dark">Fecha de Inicio <span class="text-gold">*</span></label>
                    <input type="date" class="form-control dash-input" name="fecha_inicio" id="l-inicio" required>
                  </div>
                  <div class="col-md-4 mb-2">
                    <label class="font-weight-bold text-dark">Fecha de Fin <span class="text-gold">*</span></label>
                    <input type="date" class="form-control dash-input" name="fecha_fin" id="l-fin" required>
                  </div>
                </div>
              </div>
            </div>
            <div class="d-flex justify-content-start">
              <button type="submit" class="btn btn-dash-primary px-4 mr-3">
                <i class="mdi mdi-content-save mr-1"></i>Guardar Lapso
              </button>
              <button type="reset" class="btn btn-dash-light px-4">
                <i class="mdi mdi-refresh mr-1"></i>Limpiar
              </button>
            </div>
          </form>
        </div>

        <!-- TAB 2: LISTA DE LAPSOS PARA HABILITAR O INHABILITAR -->
        <div class="tab-pane fade" id="tab-lista" role="tabpanel">
          <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap">
            <div>
              <h5 class="font-weight-bold mb-1 text-dark">Lista de Lapsos Registrados</h5>
              <p class="text-muted mb-0">Habilite o inhabilite los lapsos disponibles para las planillas de inscripción</p>
            </div>
            <span class="badge dash-badge-pill"><?php echo count($lista_lapsos_bd); ?> lapsos</span>
          </div>

          <div class="mb-4">
            <div class="search-box-dash">
              <i class="mdi mdi-magnify"></i>
              <input type="text" class="form-control" id="buscar-lapso" placeholder="Buscar lapso..." oninput="filtrarTablaLapsos()">
            </div>
          </div>

          <div class="table-responsive w-100">
            <table class="table table-hover table-bordered dash-table align-middle w-100" id="tabla-lapsos">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Código</th>
                  <th>Descripción del Lapso</th>
                  <th class="text-center">Fecha Inicio</th>
                  <th class="text-center">Fecha Fin</th>
                  <th class="text-center">Planillas Inscritas</th>
                  <th class="text-center">Estado</th>
                  <th class="text-center">Acciones (Habilitar / Inhabilitar)</th>
                </tr>
              </thead>
              <tbody id="tbody-lapsos">
                <?php if (!empty($lista_lapsos_bd)): ?>
                  <?php foreach ($lista_lapsos_bd as $l):
                    $esAct  = (($l['estado'] ?? 'Activo') === 'Activo');
                    $idLap  = (int)$l['codigo_lapso'];
                    $codLap = htmlspecialchars($l['codigo'] ?: ('LAP-' . $idLap), ENT_QUOTES, 'UTF-8');
                    $desLap = htmlspecialchars($l['descripcion_lapso'] ?? '', ENT_QUOTES, 'UTF-8');
                    $iniLap = htmlspecialchars($l['fecha_inicio'] ?: ($l['fecha_lapso'] ?? ''), ENT_QUOTES, 'UTF-8');
                    $finLap = htmlspecialchars($l['fecha_fin'] ?: ($l['fecha_lapso'] ?? ''), ENT_QUOTES, 'UTF-8');
                    $totIns = (int)($l['total_inscritos'] ?? 0);
                    $estLap = htmlspecialchars($l['estado'] ?? 'Activo', ENT_QUOTES, 'UTF-8');
                  ?>
                    <tr>
                      <td class="font-weight-bold text-dark"><?php echo $idLap; ?></td>
                      <td><span class="badge badge-light border text-dark font-weight-bold"><?php echo $codLap; ?></span></td>
                      <td class="font-weight-bold text-dark"><?php echo $desLap; ?></td>
                      <td class="text-center"><?php echo $iniLap ?: '—'; ?></td>
                      <td class="text-center"><?php echo $finLap ?: '—'; ?></td>
                      <td class="text-center"><span class="badge badge-light border text-dark"><?php echo $totIns; ?> planillas</span></td>
                      <td class="text-center">
                        <span class="badge <?php echo $esAct ? 'bg-success' : 'bg-secondary'; ?> text-white px-2 py-1">
                          <?php echo $esAct ? 'Habilitado' : 'Inhabilitado'; ?>
                        </span>
                      </td>
                      <td class="text-center">
                        <div class="acciones-grupo">
                          <button type="button" class="btn btn-accion-ver"
                                  data-codigo="<?php echo $codLap; ?>"
                                  data-desc="<?php echo $desLap; ?>"
                                  data-inicio="<?php echo $iniLap; ?>"
                                  data-fin="<?php echo $finLap; ?>"
                                  data-inscritos="<?php echo $totIns; ?>"
                                  data-estado="<?php echo $estLap; ?>"
                                  data-toggle="modal" data-target="#ModalConsultaLapso"
                                  onclick="verLapsoModal(this)" title="Visualizar">
                            <i class="mdi mdi-eye"></i>
                          </button>
                          <button type="button" class="btn btn-accion-editar"
                                  data-id="<?php echo $idLap; ?>"
                                  data-codigo="<?php echo $codLap; ?>"
                                  data-desc="<?php echo $desLap; ?>"
                                  data-inicio="<?php echo $iniLap; ?>"
                                  data-fin="<?php echo $finLap; ?>"
                                  data-estado="<?php echo $estLap; ?>"
                                  data-toggle="modal" data-target="#ModalModificarLapso"
                                  onclick="editarLapsoModal(this)" title="Modificar">
                            <i class="mdi mdi-pencil"></i>
                          </button>
                          <form class="FormularioAjax d-inline" action="<?php echo APP_URL; ?>router/requestLapso.php" method="POST" data-form="update">
                            <input type="hidden" name="cambiarEstadoLapso" value="1">
                            <input type="hidden" name="codigo_lapso_status" value="<?php echo $idLap; ?>">
                            <input type="hidden" name="estado_actual" value="<?php echo $estLap; ?>">
                            <button type="submit" class="btn btn-accion-estado <?php echo $esAct ? 'btn-accion-activo' : 'btn-accion-inactivo'; ?>" title="<?php echo $esAct ? 'Inhabilitar Lapso' : 'Habilitar Lapso'; ?>">
                              <i class="mdi mdi-<?php echo $esAct ? 'toggle-switch' : 'toggle-switch-off'; ?>"></i>
                            </button>
                          </form>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr><td colspan="8" class="text-center text-muted py-4">No hay lapsos registrados</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

        <!-- TAB 3: MUDAR ESTUDIANTES (EGRESO / TRANSFERENCIA DE LAPSO) -->
        <div class="tab-pane fade" id="tab-migrar" role="tabpanel">
          <div class="card dash-subcard shadow-none w-100">
            <div class="card-header dash-subcard-header">
              <h6 class="text-dark font-weight-bold mb-0">
                <i class="mdi mdi-swap-horizontal text-warning mr-2"></i>Mudar Estudiantes de Lapso (Egreso / Promoción)
              </h6>
            </div>
            <div class="card-body dash-form">
              <p class="text-muted mb-4">Transfiere las planillas de inscripción activas desde un lapso de origen hacia un nuevo lapso académico.</p>
              <form class="FormularioAjax" action="<?php echo APP_URL; ?>router/requestLapso.php" method="POST" data-form="update">
                <input type="hidden" name="migrarEstudiantesLapso" value="1">
                <div class="row">
                  <div class="col-md-4 form-group">
                    <label class="font-weight-bold text-dark">Lapso de Origen <span class="text-gold">*</span></label>
                    <select class="form-control dash-input" name="lapso_origen" required>
                      <option value="">— Seleccione Origen —</option>
                      <?php foreach ($lista_lapsos_bd as $l): ?>
                        <option value="<?php echo $l['codigo_lapso']; ?>">
                          <?php echo htmlspecialchars(($l['codigo'] ?: 'LAP-' . $l['codigo_lapso']) . ' - ' . $l['descripcion_lapso'], ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="col-md-4 form-group">
                    <label class="font-weight-bold text-dark">Lapso de Destino <span class="text-gold">*</span></label>
                    <select class="form-control dash-input" name="lapso_destino" required>
                      <option value="">— Seleccione Destino —</option>
                      <?php foreach ($lista_lapsos_bd as $l): ?>
                        <?php if (($l['estado'] ?? 'Activo') === 'Activo'): ?>
                          <option value="<?php echo $l['codigo_lapso']; ?>">
                            <?php echo htmlspecialchars(($l['codigo'] ?: 'LAP-' . $l['codigo_lapso']) . ' - ' . $l['descripcion_lapso'], ENT_QUOTES, 'UTF-8'); ?>
                          </option>
                        <?php endif; ?>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="col-md-4 form-group">
                    <label class="font-weight-bold text-dark">Filtro de Transferencia</label>
                    <select class="form-control dash-input" name="tipo_migracion">
                      <option value="todos">Todos los Estudiantes Activos</option>
                      <option value="aprobados">Egresados / Aprobados Solamente</option>
                    </select>
                  </div>
                </div>
                <button type="submit" class="btn btn-dash-primary px-4">
                  <i class="mdi mdi-swap-horizontal mr-1"></i> Ejecutar Migración de Datos
                </button>
              </form>
            </div>
          </div>
        </div>

      </div>
    </div>

  </div>
</div>

<!-- Modal Consulta Lapso -->
<div class="modal fade dash-modal" id="ModalConsultaLapso" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-eye text-warning mr-1"></i> Consultar Lapso Académico</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body p-4">
        <div class="row mb-3">
          <div class="col-md-6"><strong>Código:</strong> <br><span id="cl-codigo" class="text-muted"></span></div>
          <div class="col-md-6"><strong>Estado:</strong> <br><span id="cl-estado" class="text-muted"></span></div>
        </div>
        <div class="mb-3"><strong>Descripción:</strong> <br><span id="cl-desc" class="text-muted"></span></div>
        <div class="row mb-3">
          <div class="col-md-6"><strong>Fecha Inicio:</strong> <br><span id="cl-inicio" class="text-muted"></span></div>
          <div class="col-md-6"><strong>Fecha Fin:</strong> <br><span id="cl-fin" class="text-muted"></span></div>
        </div>
        <div class="mb-0"><strong>Planillas asociadas:</strong> <br><span id="cl-inscritos" class="text-muted"></span></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-dash-light" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Modificar Lapso -->
<div class="modal fade dash-modal" id="ModalModificarLapso" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-pencil text-warning mr-1"></i> Modificar Lapso</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <form class="FormularioAjax dash-form" action="<?php echo APP_URL; ?>router/requestLapso.php" method="POST" data-form="update">
        <div class="modal-body">
          <input type="hidden" name="actualizarLapso" value="1">
          <input type="hidden" name="codigo_lapso_up" id="up-lapso-id">
          <div class="form-group">
            <label class="font-weight-bold text-dark">Código del Lapso <span class="text-gold">*</span></label>
            <input type="text" class="form-control dash-input" name="codigo_up" id="up-lapso-codigo" maxlength="16" required>
          </div>
          <div class="form-group">
            <label class="font-weight-bold text-dark">Descripción <span class="text-gold">*</span></label>
            <input type="text" class="form-control dash-input" name="descripcion_lapso_up" id="up-lapso-desc" maxlength="80" required>
          </div>
          <div class="row">
            <div class="col-md-6 form-group">
              <label class="font-weight-bold text-dark">Fecha Inicio <span class="text-gold">*</span></label>
              <input type="date" class="form-control dash-input" name="fecha_inicio_up" id="up-lapso-inicio" required>
            </div>
            <div class="col-md-6 form-group">
              <label class="font-weight-bold text-dark">Fecha Fin <span class="text-gold">*</span></label>
              <input type="date" class="form-control dash-input" name="fecha_fin_up" id="up-lapso-fin" required>
            </div>
          </div>
          <div class="form-group mb-0">
            <label class="font-weight-bold text-dark">Estado</label>
            <select class="form-control dash-input" name="estado_up" id="up-lapso-estado">
              <option value="Activo">Habilitado (Activo)</option>
              <option value="Inactivo">Inhabilitado (Inactivo)</option>
            </select>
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
function verLapsoModal(b) {
  document.getElementById('cl-codigo').textContent    = b.getAttribute('data-codigo') || '—';
  document.getElementById('cl-desc').textContent      = b.getAttribute('data-desc') || '—';
  document.getElementById('cl-inicio').textContent    = b.getAttribute('data-inicio') || '—';
  document.getElementById('cl-fin').textContent       = b.getAttribute('data-fin') || '—';
  document.getElementById('cl-inscritos').textContent = (b.getAttribute('data-inscritos') || '0') + ' planillas';
  document.getElementById('cl-estado').textContent    = b.getAttribute('data-estado') || 'Activo';
}
function editarLapsoModal(b) {
  document.getElementById('up-lapso-id').value     = b.getAttribute('data-id') || '';
  document.getElementById('up-lapso-codigo').value = b.getAttribute('data-codigo') || '';
  document.getElementById('up-lapso-desc').value   = b.getAttribute('data-desc') || '';
  document.getElementById('up-lapso-inicio').value = b.getAttribute('data-inicio') || '';
  document.getElementById('up-lapso-fin').value    = b.getAttribute('data-fin') || '';
  document.getElementById('up-lapso-estado').value = b.getAttribute('data-estado') || 'Activo';
}
function filtrarTablaLapsos() {
  const q = (document.getElementById('buscar-lapso')?.value || '').toLowerCase().trim();
  document.querySelectorAll('#tbody-lapsos tr').forEach(tr => {
    if (tr.cells.length <= 1) return;
    tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
  });
}
</script>