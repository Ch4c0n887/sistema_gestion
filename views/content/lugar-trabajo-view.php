<?php
require_once "./models/lugarTrabajoModel.php";
$lugarTrabajoModel = new lugarTrabajoModel();
$lugaresTrabajo = [];
$errorLugaresTrabajo = "";

try {
    $lugaresTrabajo = $lugarTrabajoModel->data_lugar_trabajo_model("All")->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
    $errorLugaresTrabajo = $e->getMessage();
}
?>

<div class="main-panel w-100">
  <div class="content-wrapper w-100 px-4 py-4 dash-wrapper">
    <div class="welcome-banner p-3 px-4 mb-4 shadow-sm">
      <div class="d-flex align-items-center">
        <span class="welcome-icon mr-3 shadow-sm"><i class="mdi mdi-briefcase-outline"></i></span>
        <div>
          <h4 class="mb-0 font-weight-bold text-dark">Gestión de Lugares de Trabajo</h4>
          <p class="text-muted mb-0 welcome-subtitle">Administre los lugares disponibles al registrar estudiantes</p>
        </div>
      </div>
    </div>

    <?php if ($errorLugaresTrabajo !== ""): ?>
      <div class="alert alert-danger" role="alert">
        No se pudo cargar el catálogo de lugares de trabajo: <?php echo htmlspecialchars($errorLugaresTrabajo, ENT_QUOTES, 'UTF-8'); ?>
      </div>
    <?php else: ?>
      <div class="dash-card mb-4">
        <div class="px-4 pt-2 dash-tabs-header">
          <ul class="nav nav-tabs dash-tabs mb-0" role="tablist">
            <li class="nav-item">
              <a class="nav-link active font-weight-bold" data-toggle="tab" href="#tab-crear-trabajo" role="tab">
                <i class="mdi mdi-plus-circle mr-1"></i> Registrar Lugar
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link font-weight-bold" data-toggle="tab" href="#tab-lista-trabajo" role="tab">
                <i class="mdi mdi-format-list-bulleted mr-1"></i> Lugares Registrados
              </a>
            </li>
          </ul>
        </div>

        <div class="tab-content dash-tab-content">
          <div class="tab-pane fade show active" id="tab-crear-trabajo" role="tabpanel">
            <form class="FormularioAjax dash-form w-100" action="<?php echo APP_URL; ?>router/requestLugarTrabajo.php" method="POST" data-form="save" autocomplete="off">
              <input type="hidden" name="guardarLugarTrabajo" value="1">
              <div class="card dash-subcard mb-4 shadow-none w-100">
                <div class="card-header dash-subcard-header">
                  <h6 class="text-dark font-weight-bold mb-0">
                    <i class="mdi mdi-briefcase-plus-outline text-warning mr-2"></i>Datos del Lugar de Trabajo
                  </h6>
                </div>
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-8 form-group">
                      <label class="font-weight-bold text-dark">Nombre <span class="text-gold">*</span></label>
                      <input class="form-control dash-input" type="text" name="nombre_lugar_trabajo" maxlength="150" required placeholder="Ej: Alcaldía del Municipio">
                    </div>
                    <div class="col-md-4 form-group">
                      <label class="font-weight-bold text-dark">Sector <span class="text-gold">*</span></label>
                      <input class="form-control dash-input" type="text" name="sector" maxlength="50" required placeholder="Público, privado, independiente...">
                    </div>
                    <div class="col-md-4 form-group mb-0">
                      <label class="font-weight-bold text-dark">Estado inicial</label>
                      <select class="form-control dash-input" name="estado">
                        <option value="Activo">Activo</option>
                        <option value="Inactivo">Inactivo</option>
                      </select>
                    </div>
                  </div>
                </div>
              </div>
              <div class="d-flex justify-content-start">
                <button type="submit" class="btn btn-dash-primary px-4 mr-3">
                  <i class="mdi mdi-content-save mr-1"></i> Guardar Lugar
                </button>
                <button type="reset" class="btn btn-dash-light px-4">
                  <i class="mdi mdi-refresh mr-1"></i> Limpiar
                </button>
              </div>
            </form>
          </div>

          <div class="tab-pane fade" id="tab-lista-trabajo" role="tabpanel">
            <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap">
              <h5 class="font-weight-bold mb-2 mb-md-0 text-dark">Lugares de Trabajo Registrados</h5>
              <span class="badge dash-badge-pill"><?php echo count($lugaresTrabajo); ?> lugares</span>
            </div>
            <div class="mb-4">
              <div class="search-box-dash">
                <i class="mdi mdi-magnify"></i>
                <input type="search" class="form-control" id="buscar-lugar-trabajo" oninput="filtrarLugaresTrabajo()" placeholder="Buscar por nombre, sector o estado...">
              </div>
            </div>
            <div class="table-responsive w-100">
              <table class="table table-hover table-bordered dash-table align-middle w-100">
                <thead>
                  <tr>
                    <th>Nombre</th>
                    <th>Sector</th>
                    <th class="text-center">Estado</th>
                    <th class="text-center">Acciones</th>
                  </tr>
                </thead>
                <tbody id="tbody-lugares-trabajo">
                  <?php if ($lugaresTrabajo): ?>
                    <?php foreach ($lugaresTrabajo as $lugar):
                      $id = (int)$lugar['id_lugar_trabajo'];
                      $nombre = htmlspecialchars($lugar['nombre_lugar_trabajo'], ENT_QUOTES, 'UTF-8');
                      $sector = htmlspecialchars($lugar['sector'], ENT_QUOTES, 'UTF-8');
                      $estado = htmlspecialchars($lugar['estado'], ENT_QUOTES, 'UTF-8');
                      $activo = $estado === 'Activo';
                    ?>
                      <tr>
                        <td class="font-weight-bold text-dark"><?php echo $nombre; ?></td>
                        <td><?php echo $sector; ?></td>
                        <td class="text-center">
                          <span class="badge <?php echo $activo ? 'bg-success' : 'bg-secondary'; ?> text-white px-2 py-1"><?php echo $estado; ?></span>
                        </td>
                        <td class="text-center">
                          <div class="acciones-grupo">
                            <button type="button" class="btn btn-accion-ver" title="Visualizar"
                                    data-nombre="<?php echo $nombre; ?>" data-sector="<?php echo $sector; ?>" data-estado="<?php echo $estado; ?>"
                                    data-toggle="modal" data-target="#ModalConsultaLugarTrabajo" onclick="verLugarTrabajo(this)">
                              <i class="mdi mdi-eye"></i>
                            </button>
                            <button type="button" class="btn btn-accion-editar" title="Modificar"
                                    data-id="<?php echo $id; ?>" data-nombre="<?php echo $nombre; ?>" data-sector="<?php echo $sector; ?>" data-estado="<?php echo $estado; ?>"
                                    data-toggle="modal" data-target="#ModalModificarLugarTrabajo" onclick="editarLugarTrabajo(this)">
                              <i class="mdi mdi-pencil"></i>
                            </button>
                            <form class="FormularioAjax d-inline" action="<?php echo APP_URL; ?>router/requestLugarTrabajo.php" method="POST" data-form="update">
                              <input type="hidden" name="cambiarEstadoLugarTrabajo" value="1">
                              <input type="hidden" name="id_lugar_trabajo_status" value="<?php echo $id; ?>">
                              <input type="hidden" name="estado_actual" value="<?php echo $estado; ?>">
                              <button type="submit" class="btn btn-accion-estado <?php echo $activo ? 'btn-accion-activo' : 'btn-accion-inactivo'; ?>" title="Activar / Desactivar">
                                <i class="mdi mdi-<?php echo $activo ? 'toggle-switch' : 'toggle-switch-off'; ?>"></i>
                              </button>
                            </form>
                          </div>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <tr><td colspan="4" class="text-center text-muted py-5">Todavía no hay lugares de trabajo registrados.</td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>

<div class="modal fade dash-modal" id="ModalModificarLugarTrabajo" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-pencil text-warning mr-1"></i> Modificar Lugar de Trabajo</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <form class="FormularioAjax dash-form" action="<?php echo APP_URL; ?>router/requestLugarTrabajo.php" method="POST" data-form="update">
        <div class="modal-body">
          <input type="hidden" name="actualizarLugarTrabajo" value="1">
          <input type="hidden" name="id_lugar_trabajo_up" id="up-id-lugar-trabajo">
          <div class="form-group">
            <label class="font-weight-bold text-dark">Nombre <span class="text-gold">*</span></label>
            <input class="form-control dash-input" type="text" name="nombre_lugar_trabajo_up" id="up-nombre-lugar-trabajo" maxlength="150" required>
          </div>
          <div class="form-group">
            <label class="font-weight-bold text-dark">Sector <span class="text-gold">*</span></label>
            <input class="form-control dash-input" type="text" name="sector_up" id="up-sector-lugar-trabajo" maxlength="50" required>
          </div>
          <div class="form-group mb-0">
            <label class="font-weight-bold text-dark">Estado</label>
            <select class="form-control dash-input" name="estado_up" id="up-estado-lugar-trabajo">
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

<div class="modal fade dash-modal" id="ModalConsultaLugarTrabajo" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-eye text-warning mr-1"></i> Detalle del Lugar de Trabajo</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
        <p><strong>Nombre:</strong><br><span id="consulta-nombre-lugar-trabajo" class="text-muted"></span></p>
        <p><strong>Sector:</strong><br><span id="consulta-sector-lugar-trabajo" class="text-muted"></span></p>
        <p class="mb-0"><strong>Estado:</strong><br><span id="consulta-estado-lugar-trabajo" class="text-muted"></span></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-dash-light" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<script>
function editarLugarTrabajo(boton) {
  document.getElementById('up-id-lugar-trabajo').value = boton.dataset.id || '';
  document.getElementById('up-nombre-lugar-trabajo').value = boton.dataset.nombre || '';
  document.getElementById('up-sector-lugar-trabajo').value = boton.dataset.sector || '';
  document.getElementById('up-estado-lugar-trabajo').value = boton.dataset.estado || 'Activo';
}

function verLugarTrabajo(boton) {
  document.getElementById('consulta-nombre-lugar-trabajo').textContent = boton.dataset.nombre || '—';
  document.getElementById('consulta-sector-lugar-trabajo').textContent = boton.dataset.sector || '—';
  document.getElementById('consulta-estado-lugar-trabajo').textContent = boton.dataset.estado || '—';
}

function filtrarLugaresTrabajo() {
  const consulta = (document.getElementById('buscar-lugar-trabajo')?.value || '').toLowerCase().trim();
  document.querySelectorAll('#tbody-lugares-trabajo tr').forEach(fila => {
    if (fila.cells.length > 1) {
      fila.style.display = fila.textContent.toLowerCase().includes(consulta) ? '' : 'none';
    }
  });
}
</script>
