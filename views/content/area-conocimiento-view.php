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
  $lista_ac_bd = [];
  if (class_exists('puenteSqlHelper')) {
      $ins_h = new puenteSqlHelper();
      try {
          $lista_ac_bd = $ins_h->consultar("SELECT * FROM area_conocimiento ORDER BY id_area_conocimiento DESC")->fetchAll(PDO::FETCH_ASSOC);
      } catch (Throwable $e) {}
  }
?>

<div class="main-panel w-100">
  <div class="content-wrapper w-100 px-4 py-4 dash-wrapper">

    <div class="welcome-banner p-3 px-4 mb-4 shadow-sm">
      <div class="d-flex align-items-center">
        <span class="welcome-icon mr-3 shadow-sm">
          <i class="mdi mdi-Lightbulb-on-outline"></i>
        </span>
        <div>
          <h4 class="font-weight-bold text-dark mb-0">Gestión de Áreas de Conocimiento</h4>
          <p class="text-muted mb-0 welcome-subtitle">Clasificación académica para las especialidades del personal docente</p>
        </div>
      </div>
    </div>

    <div class="dash-card mb-4">
      <div class="px-4 pt-2 dash-tabs-header">
        <ul class="nav nav-tabs dash-tabs" role="tablist">
          <li class="nav-item">
            <a class="nav-link active font-weight-bold" data-toggle="tab" href="#tab-nueva-ac" role="tab">
              <i class="mdi mdi-plus-circle mr-1"></i> Agregar Área de Conocimiento
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link font-weight-bold" data-toggle="tab" href="#tab-lista-ac" role="tab">
              <i class="mdi mdi-format-list-bulleted mr-1"></i> Áreas Registradas
            </a>
          </li>
        </ul>
      </div>

      <div class="tab-content dash-tab-content">
        <!-- TAB 1: AGREGAR (Campos limitados) -->
        <div class="tab-pane fade show active" id="tab-nueva-ac" role="tabpanel">
          <form class="FormularioAjax dash-form w-100" method="POST" action="<?php echo APP_URL; ?>router/requestAreaConocimiento.php" data-form="save" autocomplete="off">
            <input type="hidden" name="guardarAreaConocimiento" value="1">
            <div class="card dash-subcard mb-4 shadow-none">
              <div class="card-header dash-subcard-header">
                <h6 class="text-dark font-weight-bold mb-0"><i class="mdi mdi-tag-text-outline text-warning mr-2"></i>Datos del Área de Conocimiento</h6>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-3 form-group">
                    <label class="font-weight-bold text-dark">Código <span class="text-gold">*</span></label>
                    <input type="text" class="form-control dash-input" name="codigo_area_conocimiento" maxlength="15" required placeholder="Ej: AC-ING">
                  </div>
                  <div class="col-md-6 form-group">
                    <label class="font-weight-bold text-dark">Nombre del Área <span class="text-gold">*</span></label>
                    <input type="text" class="form-control dash-input" name="nombre_area_conocimiento" maxlength="60" required placeholder="Ej: Ingeniería y Tecnología">
                  </div>
                  <div class="col-md-3 form-group">
                    <label class="font-weight-bold text-dark">Estado Inicial</label>
                    <select class="form-control dash-input" name="estado">
                      <option value="Activo">Activo</option>
                      <option value="Inactivo">Inactivo</option>
                    </select>
                  </div>
                  <div class="col-md-9 form-group mb-0">
                    <label class="font-weight-bold text-dark">Descripción Breve</label>
                    <input type="text" class="form-control dash-input" name="descripcion" maxlength="140" placeholder="Máximo 140 caracteres...">
                  </div>
                </div>
              </div>
            </div>
            <div class="d-flex justify-content-start">
              <button type="submit" class="btn btn-dash-primary px-4 mr-3"><i class="mdi mdi-content-save mr-1"></i> Guardar Área</button>
              <button type="reset" class="btn btn-dash-light px-4"><i class="mdi mdi-refresh mr-1"></i> Limpiar</button>
            </div>
          </form>
        </div>

        <!-- TAB 2: LISTA -->
        <div class="tab-pane fade" id="tab-lista-ac" role="tabpanel">
          <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap">
            <h5 class="font-weight-bold mb-2 mb-md-0 text-dark">Áreas de Conocimiento Disponibles</h5>
            <span class="badge dash-badge-pill"><?php echo count($lista_ac_bd); ?> áreas</span>
          </div>
          <div class="mb-4">
            <div class="search-box-dash">
              <i class="mdi mdi-magnify"></i>
              <input type="text" class="form-control" id="buscar-ac" placeholder="Buscar área de conocimiento..." oninput="filtrarTablaAC()">
            </div>
          </div>
          <div class="table-responsive">
            <table class="table table-hover table-bordered dash-table w-100">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Código</th>
                  <th>Nombre del Área</th>
                  <th>Descripción</th>
                  <th class="text-center">Estado</th>
                  <th class="text-center">Acciones</th>
                </tr>
              </thead>
              <tbody id="tbody-ac">
                <?php if (!empty($lista_ac_bd)): ?>
                  <?php foreach ($lista_ac_bd as $r):
                    $esAct = ($r['estado'] === 'Activo');
                    $idAC  = (int)$r['id_area_conocimiento'];
                    $codAC = htmlspecialchars($r['codigo_area_conocimiento'] ?? '', ENT_QUOTES, 'UTF-8');
                    $nomAC = htmlspecialchars($r['nombre_area_conocimiento'] ?? '', ENT_QUOTES, 'UTF-8');
                    $desAC = htmlspecialchars($r['descripcion'] ?? '', ENT_QUOTES, 'UTF-8');
                    $estAC = htmlspecialchars($r['estado'] ?? 'Activo', ENT_QUOTES, 'UTF-8');
                  ?>
                    <tr>
                      <td class="font-weight-bold text-dark"><?php echo $idAC; ?></td>
                      <td><span class="badge badge-light border text-dark font-weight-bold"><?php echo $codAC; ?></span></td>
                      <td class="font-weight-bold text-dark"><?php echo $nomAC; ?></td>
                      <td><small class="text-muted"><?php echo $desAC ?: '—'; ?></small></td>
                      <td class="text-center"><span class="badge <?php echo $esAct ? 'bg-success' : 'bg-secondary'; ?> text-white px-2 py-1"><?php echo $estAC; ?></span></td>
                      <td class="text-center">
                        <div class="acciones-grupo">
                          <button type="button" class="btn btn-accion-ver" data-codigo="<?php echo $codAC; ?>" data-nombre="<?php echo $nomAC; ?>" data-desc="<?php echo $desAC; ?>" data-estado="<?php echo $estAC; ?>" data-toggle="modal" data-target="#ModalConsultaAC" onclick="verAC(this)" title="Visualizar"><i class="mdi mdi-eye"></i></button>
                          <button type="button" class="btn btn-accion-editar" data-id="<?php echo $idAC; ?>" data-codigo="<?php echo $codAC; ?>" data-nombre="<?php echo $nomAC; ?>" data-desc="<?php echo $desAC; ?>" data-estado="<?php echo $estAC; ?>" data-toggle="modal" data-target="#ModalModificarAC" onclick="editarAC(this)" title="Modificar"><i class="mdi mdi-pencil"></i></button>
                          <form class="FormularioAjax d-inline" action="<?php echo APP_URL; ?>router/requestAreaConocimiento.php" method="POST" data-form="update">
                            <input type="hidden" name="cambiarEstadoAreaConocimiento" value="1">
                            <input type="hidden" name="id_area_conocimiento_status" value="<?php echo $idAC; ?>">
                            <input type="hidden" name="estado_actual" value="<?php echo $estAC; ?>">
                            <button type="submit" class="btn btn-accion-estado <?php echo $esAct ? 'btn-accion-activo' : 'btn-accion-inactivo'; ?>" title="Habilitar / Inhabilitar">
                              <i class="mdi mdi-<?php echo $esAct ? 'toggle-switch' : 'toggle-switch-off'; ?>"></i>
                            </button>
                          </form>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr><td colspan="6" class="text-center text-muted py-4">Sin áreas de conocimiento registradas</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- Modal Modificar AC -->
<div class="modal fade dash-modal" id="ModalModificarAC" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-pencil text-warning mr-1"></i> Modificar Área de Conocimiento</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <form class="FormularioAjax dash-form" action="<?php echo APP_URL; ?>router/requestAreaConocimiento.php" method="POST" data-form="update">
        <div class="modal-body">
          <input type="hidden" name="actualizarAreaConocimiento" value="1">
          <input type="hidden" name="id_area_conocimiento_up" id="up-ac-id">
          <div class="form-group">
            <label class="font-weight-bold text-dark">Código <span class="text-gold">*</span></label>
            <input type="text" class="form-control dash-input" name="codigo_area_conocimiento_up" id="up-ac-codigo" maxlength="15" required>
          </div>
          <div class="form-group">
            <label class="font-weight-bold text-dark">Nombre del Área <span class="text-gold">*</span></label>
            <input type="text" class="form-control dash-input" name="nombre_area_conocimiento_up" id="up-ac-nombre" maxlength="60" required>
          </div>
          <div class="form-group">
            <label class="font-weight-bold text-dark">Descripción</label>
            <input type="text" class="form-control dash-input" name="descripcion_up" id="up-ac-desc" maxlength="140">
          </div>
          <div class="form-group mb-0">
            <label class="font-weight-bold text-dark">Estado</label>
            <select class="form-control dash-input" name="estado_up" id="up-ac-estado">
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

<!-- Modal Consulta AC -->
<div class="modal fade dash-modal" id="ModalConsultaAC" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-eye text-warning mr-1"></i> Consultar Área de Conocimiento</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body p-4">
        <div class="mb-3"><strong>Código:</strong> <br><span id="cac-codigo" class="text-muted"></span></div>
        <div class="mb-3"><strong>Nombre:</strong> <br><span id="cac-nombre" class="text-muted"></span></div>
        <div class="mb-3"><strong>Descripción:</strong> <br><span id="cac-desc" class="text-muted"></span></div>
        <div class="mb-0"><strong>Estado:</strong> <br><span id="cac-estado" class="text-muted"></span></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-dash-light" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<script>
function editarAC(b) {
  document.getElementById('up-ac-id').value     = b.getAttribute('data-id') || '';
  document.getElementById('up-ac-codigo').value = b.getAttribute('data-codigo') || '';
  document.getElementById('up-ac-nombre').value = b.getAttribute('data-nombre') || '';
  document.getElementById('up-ac-desc').value   = b.getAttribute('data-desc') || '';
  document.getElementById('up-ac-estado').value = b.getAttribute('data-estado') || 'Activo';
}
function verAC(b) {
  document.getElementById('cac-codigo').textContent = b.getAttribute('data-codigo') || 'N/A';
  document.getElementById('cac-nombre').textContent = b.getAttribute('data-nombre') || 'N/A';
  document.getElementById('cac-desc').textContent   = b.getAttribute('data-desc') || 'Sin descripción';
  document.getElementById('cac-estado').textContent = b.getAttribute('data-estado') || 'N/A';
}
function filtrarTablaAC() {
  const q = (document.getElementById('buscar-ac')?.value || '').toLowerCase().trim();
  document.querySelectorAll('#tbody-ac tr').forEach(tr => {
    if (tr.cells.length <= 1) return;
    tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
  });
}
</script>