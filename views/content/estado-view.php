<div class="main-panel w-100">
  <div class="content-wrapper w-100 px-4 py-4 dash-wrapper">

    <!-- Encabezado -->
    <div class="welcome-banner p-3 px-4 mb-4 shadow-sm">
      <div class="d-flex align-items-center">
        <span class="welcome-icon mr-3 shadow-sm">
          <i class="mdi mdi-map"></i>
        </span>
        <div>
          <h4 class="font-weight-bold text-dark mb-0">Gestión de Estados</h4>
          <p class="text-muted mb-0 welcome-subtitle">Entidad territorial para el lugar de nacimiento de los estudiantes</p>
        </div>
      </div>
    </div>

    <!-- Contenedor principal -->
    <div class="dash-card mb-4">
      <div class="px-4 pt-2 dash-tabs-header">
        <ul class="nav nav-tabs dash-tabs" id="estado-tabs" role="tablist">
          <li class="nav-item">
            <a class="nav-link active font-weight-bold" data-toggle="tab" href="#tab-nuevo-estado" role="tab">
              <i class="mdi mdi-plus-circle mr-1"></i> Agregar Estado
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link font-weight-bold" data-toggle="tab" href="#tab-lista-estado" role="tab">
              <i class="mdi mdi-format-list-bulleted mr-1"></i> Estados Registrados
            </a>
          </li>
        </ul>
      </div>

      <div class="tab-content dash-tab-content">
        
        <!-- TAB 1: AGREGAR ESTADO -->
        <div class="tab-pane fade show active" id="tab-nuevo-estado" role="tabpanel">
          <form class="FormularioAjax dash-form w-100" method="POST" action="<?php echo APP_URL; ?>router/requestEstado.php" data-form="save" autocomplete="off">
            <input type="hidden" name="guardarEstado" value="1">
            
            <div class="card dash-subcard mb-4 shadow-none w-100">
              <div class="card-header dash-subcard-header">
                <h6 class="text-dark font-weight-bold mb-0">
                  <i class="mdi mdi-map-marker text-warning mr-2"></i>Datos del Estado
                </h6>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-4 form-group mb-md-0">
                    <label class="font-weight-bold text-dark">Código <span class="text-gold">*</span></label>
                    <input class="form-control dash-input" name="codigo_estado" type="text" required placeholder="Ej: EST-PORT">
                  </div>
                  <div class="col-md-5 form-group mb-md-0">
                    <label class="font-weight-bold text-dark">Nombre del Estado <span class="text-gold">*</span></label>
                    <input class="form-control dash-input" name="nombre_estado" type="text" required placeholder="Ej: Portuguesa">
                  </div>
                  <div class="col-md-3 form-group mb-0">
                    <label class="font-weight-bold text-dark">Estado Inicial</label>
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
                <i class="mdi mdi-content-save mr-1"></i> Guardar Estado
              </button>
              <button type="reset" class="btn btn-dash-light px-4">
                <i class="mdi mdi-refresh mr-1"></i> Limpiar
              </button>
            </div>
          </form>
        </div>

        <!-- TAB 2: LISTA DE ESTADOS -->
        <div class="tab-pane fade" id="tab-lista-estado" role="tabpanel">
          <div class="card border-0 shadow-none w-100 bg-transparent">
            <div class="card-body p-0">
              <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap">
                <h5 class="font-weight-bold mb-2 mb-md-0 text-dark">Estados Disponibles</h5>
                <span id="total-estados" class="badge dash-badge-pill">0 estados</span>
              </div>

              <div class="mb-4">
                <div class="search-box-dash">
                  <i class="mdi mdi-magnify"></i>
                  <input type="text" class="form-control" id="buscar-estado" placeholder="Buscar estado..." oninput="filtrarTablaSimple('buscar-estado', 'tbody-estados')">
                </div>
              </div>

              <div class="table-responsive w-100">
                <table class="table table-hover table-bordered dash-table w-100">
                  <thead>
                    <tr>
                      <th>ID</th>
                      <th>Código</th>
                      <th>Nombre del Estado</th>
                      <th class="text-center">Estado</th>
                      <th class="text-center">Acciones</th>
                    </tr>
                  </thead>
                  <tbody id="tbody-estados">
                    <?php
                      $peticionAjax = false;
                      require_once "./controllers/estadoController.php";
                      $ins_estado = new estadoController();
                      echo $ins_estado->lista_estado_controller();
                    ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>

  </div>
</div>

<!-- Modal Modificar Estado -->
<div class="modal fade dash-modal" id="ModalModificarEstado" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-pencil text-warning mr-1"></i> Modificar Estado</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <form class="FormularioAjax dash-form" action="<?php echo APP_URL; ?>router/requestEstado.php" method="POST" data-form="update">
        <div class="modal-body">
          <input type="hidden" name="actualizarEstado" value="1">
          <input type="hidden" name="id_estado_up" id="up-id_estado_geo">
          <div class="form-group">
            <label class="font-weight-bold text-dark">Código <span class="text-gold">*</span></label>
            <input class="form-control dash-input" name="codigo_estado_up" id="up-codigo_estado_geo" type="text" required>
          </div>
          <div class="form-group">
            <label class="font-weight-bold text-dark">Nombre del Estado <span class="text-gold">*</span></label>
            <input class="form-control dash-input" name="nombre_estado_up" id="up-nombre_estado_geo" type="text" required>
          </div>
          <div class="form-group mb-0">
            <label class="font-weight-bold text-dark">Estado</label>
            <select class="form-control dash-input" name="estado_up" id="up-estado_geo">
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

<!-- Modal Consulta Estado -->
<div class="modal fade dash-modal" id="ModalConsultaEstado" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-eye text-warning mr-1"></i> Consultar Estado</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body p-4">
        <div class="mb-3"><strong>ID:</strong> <br><span id="ce-id_estado" class="text-muted"></span></div>
        <div class="mb-3"><strong>Código:</strong> <br><span id="ce-codigo_estado" class="text-muted"></span></div>
        <div class="mb-3"><strong>Nombre del Estado:</strong> <br><span id="ce-nombre_estado" class="text-muted"></span></div>
        <div class="mb-0"><strong>Estado:</strong> <br><span id="ce-estado_geo" class="text-muted"></span></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-dash-light" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<script>
function cargarDatosUpdateEstado(boton) {
    const d = JSON.parse(boton.getAttribute('data-estado'));
    document.getElementById('up-id_estado_geo').value = d.id_estado || '';
    document.getElementById('up-codigo_estado_geo').value = d.codigo_estado || '';
    document.getElementById('up-nombre_estado_geo').value = d.nombre_estado || '';
    document.getElementById('up-estado_geo').value = d.estado || 'Activo';
}
function cargarDatosConsultaEstado(boton) {
    const d = JSON.parse(boton.getAttribute('data-estado'));
    document.getElementById('ce-id_estado').textContent = d.id_estado || 'N/A';
    document.getElementById('ce-codigo_estado').textContent = d.codigo_estado || 'N/A';
    document.getElementById('ce-nombre_estado').textContent = d.nombre_estado || 'N/A';
    document.getElementById('ce-estado_geo').textContent = d.estado || 'N/A';
}
function filtrarTablaSimple(inputId, tbodyId) {
    const q = (document.getElementById(inputId)?.value || '').toLowerCase().trim();
    document.querySelectorAll('#' + tbodyId + ' tr').forEach(tr => {
        if (tr.cells.length <= 1) return;
        tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
}
document.addEventListener('DOMContentLoaded', () => {
    const filas = Array.from(document.querySelectorAll('#tbody-estados tr')).filter(tr => tr.cells.length > 1);
    document.getElementById('total-estados').textContent = filas.length + ' estado' + (filas.length !== 1 ? 's' : '');
});
</script>