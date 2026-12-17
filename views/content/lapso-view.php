<?php
  if (!class_exists('mainModel')) {
      if (file_exists("./models/mainModel.php")) require_once "./models/mainModel.php";
      elseif (file_exists(__DIR__ . "/../../models/mainModel.php")) require_once __DIR__ . "/../../models/mainModel.php";
  }
  require_once __DIR__ . "/../../models/lapsoModel.php";

  if (!class_exists('puenteSqlHelper') && class_exists('mainModel')) {
      class puenteSqlHelper extends mainModel {
          public function consultar($sql) { return self::ejecutar_consulta_simple($sql); }
      }
  }

  $sync_lapsos_info   = lapsoModel::sincronizar_lapsos_por_fecha_model();
  $hoy_fecha_iso      = date('Y-m-d');
  $fin_default_iso    = date('Y-m-d', strtotime('+1 month'));
  $lista_lapsos_bd    = [];
  $lapso_activo_hoy   = null;

  if (class_exists('puenteSqlHelper')) {
      $ins_hl = new puenteSqlHelper();
      try {
          $lista_lapsos_bd = $ins_hl->consultar("
              SELECT l.*,
                     (SELECT COUNT(*) FROM planilla pl WHERE pl.codigo_lapso = l.codigo_lapso AND COALESCE(pl.archivado, 0) = 0) AS total_inscritos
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
          <p class="text-muted mb-0 welcome-subtitle">Al vencer la fecha límite de un lapso se desactiva automáticamente y se activa el siguiente solo si tiene sus fechas configuradas</p>
        </div>
      </div>
    </div>

    <?php if (!empty($sync_lapsos_info['desactivados']) || !empty($sync_lapsos_info['activado'])): ?>
      <div class="alert alert-warning d-flex align-items-center mb-3 shadow-sm">
        <i class="mdi mdi-calendar-sync mr-3 icon-md"></i>
        <div>
          <strong>Actualización automática por fecha límite:</strong>
          <?php if (!empty($sync_lapsos_info['desactivados'])): ?>
            Se desactivó el lapso vencido
            <strong><?php echo htmlspecialchars($sync_lapsos_info['desactivados'][0]['descripcion_lapso'] ?? '', ENT_QUOTES, 'UTF-8'); ?></strong>.
          <?php endif; ?>
          <?php if (!empty($sync_lapsos_info['activado'])): ?>
            Se activó automáticamente el nuevo lapso configurado:
            <strong><?php echo htmlspecialchars($sync_lapsos_info['activado']['descripcion_lapso'] ?? '', ENT_QUOTES, 'UTF-8'); ?></strong>.
          <?php elseif (!empty($sync_lapsos_info['desactivados'])): ?>
            No se activó ningún lapso nuevo porque no hay otro con fechas vigentes configuradas.
          <?php endif; ?>
        </div>
      </div>
    <?php endif; ?>

    <?php if ($lapso_activo_hoy): ?>
      <?php
        $finActivo = $lapso_activo_hoy['fecha_fin'] ?? '';
        $diasRestTxt = '';
        if ($finActivo !== '' && $finActivo !== '0000-00-00') {
            $diffDias = (int)(new DateTime($hoy_fecha_iso))->diff(new DateTime($finActivo))->format('%r%a');
            $diasRestTxt = $diffDias === 0 ? 'Vence hoy' : ($diffDias > 0 ? "Faltan {$diffDias} día(s) para la fecha límite ({$finActivo})" : "Vencido");
        }
      ?>
      <div class="alert dash-alert-banner d-flex align-items-center justify-content-between flex-wrap mb-4 shadow-sm">
        <div class="d-flex align-items-center">
          <i class="mdi mdi-calendar-check mr-3 text-success icon-md"></i>
          <div>
            <strong class="text-dark">Lapso Habilitado Actual:</strong>
            <span class="text-muted"><?php echo htmlspecialchars($lapso_activo_hoy['descripcion_lapso'] ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
            <?php if ($diasRestTxt !== ''): ?>
              <small class="d-block text-muted"><?php echo htmlspecialchars($diasRestTxt, ENT_QUOTES, 'UTF-8'); ?></small>
            <?php endif; ?>
          </div>
        </div>
        <span class="badge bg-success text-white px-2 py-1 mt-2 mt-md-0">Activo</span>
      </div>
    <?php else: ?>
      <div class="alert alert-light border d-flex align-items-center mb-4 shadow-sm">
        <i class="mdi mdi-calendar-alert text-warning mr-3 icon-md"></i>
        <div>
          <strong class="text-dark">Sin lapso activo actualmente.</strong>
          <span class="text-muted">Crea un nuevo lapso o configura las fechas de uno existente para activarlo.</span>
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

        <!-- TAB 1: CREAR LAPSO -->
        <div class="tab-pane fade show active" id="tab-crear" role="tabpanel">
          <form class="FormularioAjax dash-form w-100" id="form-crear-lapso" action="<?php echo APP_URL; ?>router/requestLapso.php" method="POST" data-form="save" autocomplete="off">
            <input type="hidden" name="guardarLapso" value="1">
            <div class="card dash-subcard mb-4 shadow-none w-100">
              <div class="card-header dash-subcard-header d-flex justify-content-between align-items-center flex-wrap">
                <h6 class="text-dark font-weight-bold mb-0">
                  <i class="mdi mdi-calendar-plus mr-2 text-warning"></i>Nuevo Lapso Académico
                </h6>
                <small class="text-muted">Fecha actual precargada (modificable) · Fin sugerido a 20 días o 1 mes</small>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-8 mb-3">
                    <label class="font-weight-bold text-dark">Descripción del Lapso <span class="text-gold">*</span></label>
                    <input type="text" class="form-control dash-input" name="descripcion_lapso" id="l-descripcion" maxlength="80" placeholder="Ej: Primer Período Académico 2027" required>
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="font-weight-bold text-dark">Estado Inicial</label>
                    <select class="form-control dash-input" name="estado" id="l-estado">
                      <option value="Activo">Habilitado (Activo)</option>
                      <option value="Inactivo">Programado / Inhabilitado (Inactivo)</option>
                    </select>
                  </div>

                  <div class="col-md-4 mb-2">
                    <label class="font-weight-bold text-dark">Fecha de Inicio (Editable)</label>
                    <input type="date" class="form-control dash-input" name="fecha_inicio" id="l-inicio" value="<?php echo $hoy_fecha_iso; ?>" onchange="recalcularFinLapso('l-inicio', 'l-fin')">
                    <small class="text-muted">Inicia con la fecha principal</small>
                  </div>
                  <div class="col-md-4 mb-2">
                    <label class="font-weight-bold text-dark">Fecha Límite</label>
                    <input type="date" class="form-control dash-input" name="fecha_fin" id="l-fin" value="<?php echo $fin_default_iso; ?>" oninput="marcarFinManual('l-fin')">
                    <small class="text-muted">Al pasar esta fecha el lapso se desactiva automáticamente.</small>
                  </div>
                  <div class="col-md-4 mb-2 d-flex flex-column justify-content-start">
                    <label class="font-weight-bold text-dark">Periodo Rápido / Fechas</label>
                    <div class="btn-group btn-group-sm" role="group">
                      <button type="button" class="btn btn-dash-light" id="btn-l-20d" onclick="aplicarPeriodoLapso('l-inicio', 'l-fin', '20d')">+20 días</button>
                      <button type="button" class="btn btn-dash-primary" id="btn-l-1m" onclick="aplicarPeriodoLapso('l-inicio', 'l-fin', '1m')">+1 mes</button>
                      <button type="button" class="btn btn-dash-light" onclick="limpiarFechasLapso('l-inicio', 'l-fin')">Sin fechas</button>
                    </div>
                    <small class="text-muted mt-1">Si lo dejas "Sin fechas", no se activará automáticamente.</small>
                  </div>
                </div>
              </div>
            </div>
            <div class="d-flex justify-content-start">
              <button type="submit" class="btn btn-dash-primary px-4 mr-3">
                <i class="mdi mdi-content-save mr-1"></i>Guardar Lapso
              </button>
              <button type="reset" class="btn btn-dash-light px-4" onclick="restablecerFechasDefaultLapso()">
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
              <p class="text-muted mb-0">Habilite, modifique las fechas límite o programe el siguiente lapso académico</p>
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
                  <th>Descripción del Lapso</th>
                  <th class="text-center">Fecha Inicio</th>
                  <th class="text-center">Fecha Límite (Fin)</th>
                  <th class="text-center">Planillas Activas</th>
                  <th class="text-center">Estado / Vigencia</th>
                  <th class="text-center">Acciones</th>
                </tr>
              </thead>
              <tbody id="tbody-lapsos">
                <?php if (!empty($lista_lapsos_bd)): ?>
                  <?php foreach ($lista_lapsos_bd as $l):
                    $esAct      = (($l['estado'] ?? 'Activo') === 'Activo');
                    $idLap      = (int)$l['codigo_lapso'];
                    $desLap     = htmlspecialchars($l['descripcion_lapso'] ?? '', ENT_QUOTES, 'UTF-8');
                    $iniRaw     = (!empty($l['fecha_inicio']) && $l['fecha_inicio'] !== '0000-00-00') ? $l['fecha_inicio'] : '';
                    $finRaw     = (!empty($l['fecha_fin']) && $l['fecha_fin'] !== '0000-00-00') ? $l['fecha_fin'] : '';
                    $iniLap     = htmlspecialchars($iniRaw, ENT_QUOTES, 'UTF-8');
                    $finLap     = htmlspecialchars($finRaw, ENT_QUOTES, 'UTF-8');
                    $totIns     = (int)($l['total_inscritos'] ?? 0);
                    $estLap     = htmlspecialchars($l['estado'] ?? 'Activo', ENT_QUOTES, 'UTF-8');
                    $desManual  = (int)($l['desactivado_manual'] ?? 0);

                    $tieneFechas = ($iniRaw !== '' && $finRaw !== '');
                    $estaVencido = ($finRaw !== '' && $finRaw < $hoy_fecha_iso);
                    $esProgramado = (!$esAct && $tieneFechas && !$estaVencido && $desManual === 0);

                    if ($esAct) {
                        $badgeColor = 'bg-success text-white';
                        $badgeTexto = 'Habilitado';
                    } elseif ($estaVencido) {
                        $badgeColor = 'bg-danger text-white';
                        $badgeTexto = 'Vencido (Inactivo)';
                    } elseif ($esProgramado) {
                        $badgeColor = 'bg-warning text-dark';
                        $badgeTexto = 'Programado (Auto)';
                    } elseif (!$tieneFechas) {
                        $badgeColor = 'bg-secondary text-white';
                        $badgeTexto = 'Inactivo (Sin fechas)';
                    } else {
                        $badgeColor = 'bg-secondary text-white';
                        $badgeTexto = 'Inhabilitado';
                    }
                  ?>
                    <tr>
                      <td class="font-weight-bold text-dark"><?php echo $desLap; ?></td>
                      <td class="text-center"><?php echo $iniLap ?: '<span class="text-muted">Sin configurar</span>'; ?></td>
                      <td class="text-center"><?php echo $finLap ?: '<span class="text-muted">Sin configurar</span>'; ?></td>
                      <td class="text-center"><span class="badge badge-light border text-dark"><?php echo $totIns; ?> planillas</span></td>
                      <td class="text-center">
                        <span class="badge <?php echo $badgeColor; ?> px-2 py-1"><?php echo $badgeTexto; ?></span>
                      </td>
                      <td class="text-center">
                        <div class="acciones-grupo">
                          <button type="button" class="btn btn-accion-ver"
                                  data-desc="<?php echo $desLap; ?>"
                                  data-inicio="<?php echo $iniLap ?: 'Sin configurar'; ?>"
                                  data-fin="<?php echo $finLap ?: 'Sin configurar'; ?>"
                                  data-inscritos="<?php echo $totIns; ?>"
                                  data-estado="<?php echo htmlspecialchars($badgeTexto, ENT_QUOTES, 'UTF-8'); ?>"
                                  data-toggle="modal" data-target="#ModalConsultaLapso"
                                  onclick="verLapsoModal(this)" title="Visualizar">
                            <i class="mdi mdi-eye"></i>
                          </button>
                          <button type="button" class="btn btn-accion-editar"
                                  data-id="<?php echo $idLap; ?>"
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
                  <tr><td colspan="6" class="text-center text-muted py-4">No hay lapsos registrados</td></tr>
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
              <p class="text-muted mb-4">Transfiere los estudiantes activos con su planilla al siguiente lapso y envía los estudiantes inactivos (con su planilla) a la Lista de Archivados.</p>
              <form class="FormularioAjax" action="<?php echo APP_URL; ?>router/requestLapso.php" method="POST" data-form="update">
                <input type="hidden" name="migrarEstudiantesLapso" value="1">
                <div class="row">
                  <div class="col-md-4 form-group">
                    <label class="font-weight-bold text-dark">Lapso de Origen <span class="text-gold">*</span></label>
                    <select class="form-control dash-input" name="lapso_origen" required>
                      <option value="">— Seleccione Origen —</option>
                      <?php foreach ($lista_lapsos_bd as $l): ?>
                        <option value="<?php echo $l['codigo_lapso']; ?>">
                          <?php echo htmlspecialchars($l['descripcion_lapso'], ENT_QUOTES, 'UTF-8'); ?>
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
                            <?php echo htmlspecialchars($l['descripcion_lapso'], ENT_QUOTES, 'UTF-8'); ?>
                          </option>
                        <?php endif; ?>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="col-md-4 form-group">
                    <label class="font-weight-bold text-dark">Regla de Transferencia</label>
                    <select class="form-control dash-input" name="tipo_migracion">
                      <option value="todos">Activos al nuevo lapso / Inactivos a Archivados</option>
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
          <div class="col-md-12"><strong>Estado / Vigencia:</strong> <br><span id="cl-estado" class="text-muted"></span></div>
        </div>
        <div class="mb-3"><strong>Descripción:</strong> <br><span id="cl-desc" class="text-muted"></span></div>
        <div class="row mb-3">
          <div class="col-md-6"><strong>Fecha Inicio:</strong> <br><span id="cl-inicio" class="text-muted"></span></div>
          <div class="col-md-6"><strong>Fecha Límite (Fin):</strong> <br><span id="cl-fin" class="text-muted"></span></div>
        </div>
        <div class="mb-0"><strong>Planillas activas asociadas:</strong> <br><span id="cl-inscritos" class="text-muted"></span></div>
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
            <label class="font-weight-bold text-dark">Descripción <span class="text-gold">*</span></label>
            <input type="text" class="form-control dash-input" name="descripcion_lapso_up" id="up-lapso-desc" maxlength="80" required>
          </div>
          <div class="row">
            <div class="col-md-6 form-group">
              <label class="font-weight-bold text-dark">Fecha Inicio</label>
              <input type="date" class="form-control dash-input" name="fecha_inicio_up" id="up-lapso-inicio" onchange="recalcularFinLapso('up-lapso-inicio', 'up-lapso-fin')">
            </div>
            <div class="col-md-6 form-group">
              <label class="font-weight-bold text-dark">Fecha Límite (Fin)</label>
              <input type="date" class="form-control dash-input" name="fecha_fin_up" id="up-lapso-fin" oninput="marcarFinManual('up-lapso-fin')">
            </div>
          </div>
          <div class="mb-3">
            <div class="btn-group btn-group-sm" role="group">
              <button type="button" class="btn btn-dash-light" onclick="aplicarPeriodoLapso('up-lapso-inicio', 'up-lapso-fin', '20d')">+20 días</button>
              <button type="button" class="btn btn-dash-light" onclick="aplicarPeriodoLapso('up-lapso-inicio', 'up-lapso-fin', '1m')">+1 mes</button>
              <button type="button" class="btn btn-dash-light" onclick="limpiarFechasLapso('up-lapso-inicio', 'up-lapso-fin')">Sin fechas</button>
            </div>
          </div>
          <div class="form-group mb-0">
            <label class="font-weight-bold text-dark">Estado</label>
            <select class="form-control dash-input" name="estado_up" id="up-lapso-estado">
              <option value="Activo">Habilitado (Activo)</option>
              <option value="Inactivo">Programado / Inhabilitado (Inactivo)</option>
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
const lapsoHoyISO = <?php echo json_encode($hoy_fecha_iso); ?>;
const lapsoFinDefaultISO = <?php echo json_encode($fin_default_iso); ?>;
const periodoLapsoEstado = {
  'l-fin': { modo: '1m', manual: false },
  'up-lapso-fin': { modo: '1m', manual: true }
};

function formatearFechaISO(dateObj) {
  const y = dateObj.getFullYear();
  const m = String(dateObj.getMonth() + 1).padStart(2, '0');
  const d = String(dateObj.getDate()).padStart(2, '0');
  return `${y}-${m}-${d}`;
}

function sumarPeriodoAFecha(fechaISO, modo) {
  const partes = String(fechaISO || '').split('-').map(Number);
  if (partes.length !== 3 || !partes[0] || !partes[1] || !partes[2]) return '';
  const dt = new Date(partes[0], partes[1] - 1, partes[2]);
  if (modo === '20d') {
    dt.setDate(dt.getDate() + 20);
  } else {
    dt.setMonth(dt.getMonth() + 1);
  }
  return formatearFechaISO(dt);
}

function actualizarEstiloBotonesPeriodo(finId, modo) {
  if (finId !== 'l-fin') return;
  const b20 = document.getElementById('btn-l-20d');
  const b1m = document.getElementById('btn-l-1m');
  if (!b20 || !b1m) return;
  b20.className = modo === '20d' ? 'btn btn-dash-primary' : 'btn btn-dash-light';
  b1m.className = modo === '1m' ? 'btn btn-dash-primary' : 'btn btn-dash-light';
}

function aplicarPeriodoLapso(iniId, finId, modo) {
  const iniEl = document.getElementById(iniId);
  const finEl = document.getElementById(finId);
  if (!iniEl || !finEl) return;
  if (!iniEl.value) iniEl.value = lapsoHoyISO;
  finEl.value = sumarPeriodoAFecha(iniEl.value, modo);
  periodoLapsoEstado[finId] = { modo: modo, manual: false };
  actualizarEstiloBotonesPeriodo(finId, modo);
}

function recalcularFinLapso(iniId, finId) {
  const iniEl = document.getElementById(iniId);
  const finEl = document.getElementById(finId);
  const st = periodoLapsoEstado[finId] || { modo: '1m', manual: false };
  if (!iniEl || !finEl) return;
  if (!iniEl.value) {
    finEl.value = '';
    return;
  }
  if (!st.manual || !finEl.value || finEl.value < iniEl.value) {
    finEl.value = sumarPeriodoAFecha(iniEl.value, st.modo);
  }
}

function marcarFinManual(finId) {
  if (!periodoLapsoEstado[finId]) periodoLapsoEstado[finId] = { modo: '1m', manual: true };
  periodoLapsoEstado[finId].manual = true;
}

function limpiarFechasLapso(iniId, finId) {
  const iniEl = document.getElementById(iniId);
  const finEl = document.getElementById(finId);
  if (iniEl) iniEl.value = '';
  if (finEl) finEl.value = '';
  if (periodoLapsoEstado[finId]) periodoLapsoEstado[finId].manual = false;
  actualizarEstiloBotonesPeriodo(finId, '');
}

function restablecerFechasDefaultLapso() {
  setTimeout(function () {
    const iniEl = document.getElementById('l-inicio');
    const finEl = document.getElementById('l-fin');
    if (iniEl) iniEl.value = lapsoHoyISO;
    if (finEl) finEl.value = lapsoFinDefaultISO;
    periodoLapsoEstado['l-fin'] = { modo: '1m', manual: false };
    actualizarEstiloBotonesPeriodo('l-fin', '1m');
  }, 50);
}

function verLapsoModal(b) {
  document.getElementById('cl-desc').textContent      = b.getAttribute('data-desc') || '—';
  document.getElementById('cl-inicio').textContent    = b.getAttribute('data-inicio') || '—';
  document.getElementById('cl-fin').textContent       = b.getAttribute('data-fin') || '—';
  document.getElementById('cl-inscritos').textContent = (b.getAttribute('data-inscritos') || '0') + ' planillas';
  document.getElementById('cl-estado').textContent    = b.getAttribute('data-estado') || 'Activo';
}

function editarLapsoModal(b) {
  document.getElementById('up-lapso-id').value     = b.getAttribute('data-id') || '';
  document.getElementById('up-lapso-desc').value   = b.getAttribute('data-desc') || '';
  document.getElementById('up-lapso-inicio').value = b.getAttribute('data-inicio') || '';
  document.getElementById('up-lapso-fin').value    = b.getAttribute('data-fin') || '';
  document.getElementById('up-lapso-estado').value = b.getAttribute('data-estado') || 'Activo';
  periodoLapsoEstado['up-lapso-fin'] = { modo: '1m', manual: true };
  if (typeof window.syncSearchableSelects === 'function') window.syncSearchableSelects();
}

function filtrarTablaLapsos() {
  const q = (document.getElementById('buscar-lapso')?.value || '').toLowerCase().trim();
  document.querySelectorAll('#tbody-lapsos tr').forEach(tr => {
    if (tr.cells.length <= 1) return;
    tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
  });
}
</script>