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

  $areas_conocimiento_act = [];
  $especialidades_bd      = [];

  if (class_exists('puenteSqlHelper')) {
      $ins_he = new puenteSqlHelper();
      try {
          $areas_conocimiento_act = $ins_he->consultar("SELECT * FROM area_conocimiento WHERE estado = 'Activo' ORDER BY nombre_area_conocimiento ASC")->fetchAll(PDO::FETCH_ASSOC);
      } catch (Throwable $e) {}

      try {
          $especialidades_bd = $ins_he->consultar("
              SELECT e.*, ac.nombre_area_conocimiento, ac.estado AS estado_ac
              FROM especialidad e
              LEFT JOIN area_conocimiento ac ON e.id_area_conocimiento = ac.id_area_conocimiento
              ORDER BY e.codigo_especialidad DESC
          ")->fetchAll(PDO::FETCH_ASSOC);
      } catch (Throwable $e) {}
  }
?>

<div class="main-panel w-100">
  <div class="content-wrapper w-100 px-4 py-4 dash-wrapper">

    <!-- HEADER -->
    <div class="welcome-banner p-3 px-4 mb-4 shadow-sm">
      <div class="d-flex align-items-center">
        <span class="welcome-icon mr-3 shadow-sm">
          <i class="mdi mdi-certificate"></i>
        </span>
        <div>
          <h4 class="mb-0 font-weight-bold text-dark">Gestión de Especialidades</h4>
          <p class="text-muted mb-0 welcome-subtitle">Registra las especialidades docentes vinculadas a la entidad Área de Conocimiento</p>
        </div>
      </div>
    </div>

    <div class="dash-card mb-4">
      <div class="px-4 pt-2 dash-tabs-header">
        <ul class="nav nav-tabs dash-tabs mb-0" id="espTabs" role="tablist">
          <li class="nav-item">
            <a class="nav-link active font-weight-bold mr-2" id="tab-crear-esp-link" data-toggle="tab" href="#tab-crear-esp" role="tab">
              <i class="mdi mdi-plus-circle mr-1"></i> Registrar Especialidad
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link font-weight-bold" id="tab-lista-esp-link" data-toggle="tab" href="#tab-lista-esp" role="tab">
              <i class="mdi mdi-format-list-bulleted mr-1"></i> Especialidades Registradas
            </a>
          </li>
        </ul>
      </div>

      <div class="tab-content dash-tab-content">

        <!-- TAB 1: CREAR ESPECIALIDAD (Campos limitados + Entidad Área de Conocimiento) -->
        <div class="tab-pane fade show active" id="tab-crear-esp" role="tabpanel">
          <form class="FormularioAjax dash-form w-100" action="<?php echo APP_URL; ?>router/requestEspecialidad.php" method="POST" data-form="save" autocomplete="off">
            <input type="hidden" name="guardarEspecialidad" value="1">
            <div class="card dash-subcard mb-4 shadow-none w-100">
              <div class="card-header dash-subcard-header">
                <h6 class="text-dark font-weight-bold mb-0">
                  <i class="mdi mdi-certificate mr-2 text-warning"></i>Nueva Especialidad
                </h6>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-3 mb-3">
                    <label class="font-weight-bold text-dark">
                      Código <span class="text-gold">*</span>
                    </label>
                    <input type="text" class="form-control dash-input" name="codigo" id="e-codigo" maxlength="15" placeholder="Ej: ESP-SIST" required>
                    <small class="text-muted">Máx. 15 caracteres</small>
                  </div>
                  <div class="col-md-5 mb-3">
                    <label class="font-weight-bold text-dark">
                      Nombre de Especialidad <span class="text-gold">*</span>
                    </label>
                    <input type="text" class="form-control dash-input" name="descripcion" id="e-descripcion" maxlength="65" data-letters-only placeholder="Ej: Ingeniero en Sistemas" required>
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="font-weight-bold text-dark">
                      Área de Conocimiento <span class="text-gold">*</span>
                      <a href="<?php echo APP_URL; ?>area-conocimiento" class="ml-2 dash-link-sm">
                        <i class="mdi mdi-cog-outline"></i> Gestionar
                      </a>
                    </label>
                    <select class="form-control dash-input" name="id_area_conocimiento" id="e-area" required>
                      <option value="">— Seleccione Área —</option>
                      <?php foreach ($areas_conocimiento_act as $ac): ?>
                        <option value="<?php echo $ac['id_area_conocimiento']; ?>">
                          <?php echo htmlspecialchars($ac['nombre_area_conocimiento'], ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="col-md-3 mb-2">
                    <label class="font-weight-bold text-dark">Estado Inicial</label>
                    <select class="form-control dash-input" name="estado">
                      <option value="Activo">Activo</option>
                      <option value="Inactivo">Inactivo</option>
                    </select>
                  </div>
                </div>

                <!-- Vista previa -->
                <div id="esp-preview" class="w-100 dash-preview-box dash-hidden mt-2">
                  <p class="mb-2 font-weight-bold text-gold"><i class="mdi mdi-eye mr-1"></i>Vista Previa</p>
                  <div class="row">
                    <div class="col-md-4"><small class="text-muted">Código</small><br><strong id="prev-e-codigo" class="text-dark">—</strong></div>
                    <div class="col-md-8"><small class="text-muted">Descripción</small><br><strong id="prev-e-desc" class="text-dark">—</strong></div>
                  </div>
                </div>

                <div class="d-flex justify-content-start mt-3">
                  <button type="submit" class="btn btn-dash-primary px-4 mr-3">
                    <i class="mdi mdi-content-save mr-1"></i>Guardar Especialidad
                  </button>
                  <button type="reset" class="btn btn-dash-light px-4" onclick="limpiarPreviewEsp()">
                    <i class="mdi mdi-refresh mr-1"></i>Limpiar
                  </button>
                </div>
              </div>
            </div>
          </form>
        </div>

        <!-- TAB 2: LISTA ESPECIALIDADES -->
        <div class="tab-pane fade" id="tab-lista-esp" role="tabpanel">
          <div class="card border-0 shadow-none w-100 bg-transparent">
            <div class="card-body p-0">
              <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap">
                <h5 class="font-weight-bold mb-2 mb-md-0 text-dark">Especialidades Disponibles</h5>
                <span id="total-esp" class="badge dash-badge-pill"><?php echo count($especialidades_bd); ?> especialidades</span>
              </div>

              <div class="mb-4">
                <div class="search-box-dash">
                  <i class="mdi mdi-magnify"></i>
                  <input type="text" class="form-control" id="buscar-esp" placeholder="Buscar especialidad o área..." oninput="filtrarEspecialidadesDOM()">
                </div>
              </div>

              <div id="esp-grid" class="row mx-0 w-100">
                <?php if (!empty($especialidades_bd)): ?>
                  <?php foreach ($especialidades_bd as $e):
                    $esAct  = (($e['estado'] ?? 'Activo') === 'Activo');
                    $idEsp  = (int)$e['codigo_especialidad'];
                    $codEsp = htmlspecialchars($e['codigo'] ?? ('ESP-' . $idEsp), ENT_QUOTES, 'UTF-8');
                    $desEsp = htmlspecialchars($e['descripcion'] ?? '', ENT_QUOTES, 'UTF-8');
                    $idAC   = (int)($e['id_area_conocimiento'] ?? 0);
                    $nomAC  = htmlspecialchars($e['nombre_area_conocimiento'] ?? 'Sin área asignada', ENT_QUOTES, 'UTF-8');
                    $estEsp = htmlspecialchars($e['estado'] ?? 'Activo', ENT_QUOTES, 'UTF-8');
                  ?>
                    <div class="col-md-6 col-lg-4 mb-4 pl-0 pr-lg-3 item-esp-card">
                      <div class="card mb-0 h-100 dash-item-card <?php echo $esAct ? '' : 'dash-item-card-muted'; ?>">
                        <div class="card-body p-4 d-flex flex-column">
                          <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="badge bg-warning text-dark font-weight-bold px-2 py-1"><?php echo $codEsp; ?></span>
                            <span class="badge <?php echo $esAct ? 'bg-success' : 'bg-secondary'; ?> text-white px-2 py-1"><?php echo $estEsp; ?></span>
                          </div>
                          <h6 class="font-weight-bold mb-2 text-dark"><?php echo $desEsp; ?></h6>
                          <small class="text-muted d-block mt-2 mb-3 px-2 py-1 dash-tag-box">
                            <i class="mdi mdi-tag-outline mr-1 text-gold"></i><?php echo $nomAC; ?>
                          </small>
                          <div class="mt-auto pt-2 border-top dash-divider d-flex justify-content-end">
                            <div class="acciones-grupo">
                              <button type="button" class="btn btn-accion-ver"
                                      data-codigo="<?php echo $codEsp; ?>"
                                      data-desc="<?php echo $desEsp; ?>"
                                      data-area="<?php echo $nomAC; ?>"
                                      data-estado="<?php echo $estEsp; ?>"
                                      data-toggle="modal" data-target="#ModalConsultaEspecialidad"
                                      onclick="verEspecialidadModal(this)" title="Visualizar">
                                <i class="mdi mdi-eye"></i>
                              </button>
                              <button type="button" class="btn btn-accion-editar"
                                      data-id="<?php echo $idEsp; ?>"
                                      data-codigo="<?php echo $codEsp; ?>"
                                      data-desc="<?php echo $desEsp; ?>"
                                      data-idarea="<?php echo $idAC; ?>"
                                      data-estado="<?php echo $estEsp; ?>"
                                      data-toggle="modal" data-target="#ModalModificarEspecialidad"
                                      onclick="editarEspecialidadModal(this)" title="Modificar">
                                <i class="mdi mdi-pencil"></i>
                              </button>
                              <form class="FormularioAjax d-inline" action="<?php echo APP_URL; ?>router/requestEspecialidad.php" method="POST" data-form="update">
                                <input type="hidden" name="cambiarEstadoEspecialidad" value="1">
                                <input type="hidden" name="codigo_especialidad_status" value="<?php echo $idEsp; ?>">
                                <input type="hidden" name="estado_actual" value="<?php echo $estEsp; ?>">
                                <button type="submit" class="btn btn-accion-estado <?php echo $esAct ? 'btn-accion-activo' : 'btn-accion-inactivo'; ?>" title="Activar / Desactivar">
                                  <i class="mdi mdi-<?php echo $esAct ? 'toggle-switch' : 'toggle-switch-off'; ?>"></i>
                                </button>
                              </form>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  <?php endforeach; ?>
                <?php else: ?>
                  <div class="col-12 text-center text-muted py-5 w-100">
                    <i class="mdi mdi-certificate icon-lg text-gold"></i>
                    <p class="mt-2">No hay especialidades registradas aún</p>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>

  </div>
</div>

<!-- Modal Consulta Especialidad -->
<div class="modal fade dash-modal" id="ModalConsultaEspecialidad" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-eye text-warning mr-1"></i> Consultar Especialidad</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body p-4">
        <div class="mb-3"><strong>Código:</strong> <br><span id="ce-codigo" class="text-muted"></span></div>
        <div class="mb-3"><strong>Descripción:</strong> <br><span id="ce-descripcion" class="text-muted"></span></div>
        <div class="mb-3"><strong>Área de Conocimiento:</strong> <br><span id="ce-area" class="text-muted"></span></div>
        <div class="mb-0"><strong>Estado:</strong> <br><span id="ce-estado" class="text-muted"></span></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-dash-light" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Modificar Especialidad -->
<div class="modal fade dash-modal" id="ModalModificarEspecialidad" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-pencil text-warning mr-1"></i> Modificar Especialidad</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <form class="FormularioAjax dash-form" action="<?php echo APP_URL; ?>router/requestEspecialidad.php" method="POST" data-form="update">
        <div class="modal-body">
          <input type="hidden" name="actualizarEspecialidad" value="1">
          <input type="hidden" name="codigo_especialidad_up" id="up-esp-id">
          <div class="form-group">
            <label class="font-weight-bold text-dark">Código <span class="text-gold">*</span></label>
            <input type="text" class="form-control dash-input" name="codigo_up" id="up-esp-codigo" maxlength="15" required>
          </div>
          <div class="form-group">
            <label class="font-weight-bold text-dark">Descripción <span class="text-gold">*</span></label>
            <input type="text" class="form-control dash-input" name="descripcion_up" id="up-esp-descripcion" maxlength="65" data-letters-only required>
          </div>
          <div class="form-group">
            <label class="font-weight-bold text-dark">Área de Conocimiento <span class="text-gold">*</span></label>
            <select class="form-control dash-input" name="id_area_conocimiento_up" id="up-esp-area" required>
              <?php foreach ($areas_conocimiento_act as $ac): ?>
                <option value="<?php echo $ac['id_area_conocimiento']; ?>">
                  <?php echo htmlspecialchars($ac['nombre_area_conocimiento'], ENT_QUOTES, 'UTF-8'); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group mb-0">
            <label class="font-weight-bold text-dark">Estado</label>
            <select class="form-control dash-input" name="estado_up" id="up-esp-estado">
              <option value="Activo">Activo</option>
              <option value="Inactivo">Inactivo</option>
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
['e-codigo','e-descripcion'].forEach(id => {
  document.getElementById(id).addEventListener('input', () => {
    const cod = document.getElementById('e-codigo').value.trim();
    const des = document.getElementById('e-descripcion').value.trim();
    const prv = document.getElementById('esp-preview');
    if (cod || des) {
      prv.style.display = 'block';
      document.getElementById('prev-e-codigo').textContent = cod || '—';
      document.getElementById('prev-e-desc').textContent   = des || '—';
    } else {
      prv.style.display = 'none';
    }
  });
});

function limpiarPreviewEsp() {
  document.getElementById('esp-preview').style.display = 'none';
}

function verEspecialidadModal(b) {
  document.getElementById('ce-codigo').textContent      = b.getAttribute('data-codigo') || '—';
  document.getElementById('ce-descripcion').textContent = b.getAttribute('data-desc') || '—';
  document.getElementById('ce-area').textContent        = b.getAttribute('data-area') || '—';
  document.getElementById('ce-estado').textContent      = b.getAttribute('data-estado') || 'Activo';
}

function editarEspecialidadModal(b) {
  document.getElementById('up-esp-id').value          = b.getAttribute('data-id') || '';
  document.getElementById('up-esp-codigo').value      = b.getAttribute('data-codigo') || '';
  document.getElementById('up-esp-descripcion').value = b.getAttribute('data-desc') || '';
  document.getElementById('up-esp-area').value        = b.getAttribute('data-idarea') || '';
  document.getElementById('up-esp-estado').value      = b.getAttribute('data-estado') || 'Activo';
}

function filtrarEspecialidadesDOM() {
  const q = (document.getElementById('buscar-esp')?.value || '').toLowerCase().trim();
  document.querySelectorAll('.item-esp-card').forEach(card => {
    card.style.display = card.textContent.toLowerCase().includes(q) ? '' : 'none';
  });
}
</script>