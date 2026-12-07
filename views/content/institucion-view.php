<div class="main-panel w-100">
  <div class="content-wrapper w-100 px-4 py-4 dash-wrapper">

    <!-- Encabezado -->
    <div class="welcome-banner p-3 px-4 mb-4 shadow-sm">
      <div class="d-flex align-items-center">
        <span class="welcome-icon mr-3 shadow-sm">
          <i class="mdi mdi-domain"></i>
        </span>
        <div>
          <h4 class="font-weight-bold text-dark mb-0">Gestión de Instituciones Educativas</h4>
          <p class="text-muted mb-0 welcome-subtitle">Administración del catálogo de instituciones educativas para el registro de estudiantes</p>
        </div>
      </div>
    </div>

    <!-- Contenedor principal -->
    <div class="dash-card mb-4">
      <div class="px-4 pt-2 dash-tabs-header">
        <ul class="nav nav-tabs dash-tabs" id="institucion-tabs" role="tablist">
          <li class="nav-item">
            <a class="nav-link active font-weight-bold" id="tab-nueva-inst-tab" data-toggle="tab" href="#tab-nueva-inst" role="tab">
              <i class="mdi mdi-plus-circle mr-1"></i> Agregar Institución
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link font-weight-bold" id="tab-lista-inst-tab" data-toggle="tab" href="#tab-lista-inst" role="tab">
              <i class="mdi mdi-format-list-bulleted mr-1"></i> Instituciones Registradas
            </a>
          </li>
        </ul>
      </div>

      <div class="tab-content dash-tab-content" id="institucion-tabsContent">
        
        <!-- TAB 1: AGREGAR INSTITUCIÓN -->
        <div class="tab-pane fade show active" id="tab-nueva-inst" role="tabpanel">
          <form class="FormularioAjax dash-form w-100" id="form-institucion" method="POST" action="<?php echo APP_URL; ?>router/requestInstitucion.php" data-form="save" autocomplete="off">
            <input type="hidden" name="guardarInstitucion" value="1">
            
            <div class="card dash-subcard mb-4 shadow-none w-100">
              <div class="card-header dash-subcard-header">
                <h6 class="text-dark font-weight-bold mb-0">
                  <i class="mdi mdi-school-outline text-warning mr-2"></i>Datos de la Institución Educativa
                </h6>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-4 form-group">
                    <label class="font-weight-bold text-dark">Código <span class="text-gold">*</span></label>
                    <input class="form-control dash-input" name="codigo_institucion" id="inst-codigo" type="text" required placeholder="Ej: INST-UPTP">
                  </div>
                  <div class="col-md-8 form-group">
                    <label class="font-weight-bold text-dark">Nombre de la Institución <span class="text-gold">*</span></label>
                    <input class="form-control dash-input" name="nombre_institucion" id="inst-nombre" type="text" required placeholder="Ej: UPTP Juan de Jesús Montilla">
                  </div>
                  <div class="col-md-6 form-group mb-md-0">
                    <label class="font-weight-bold text-dark">Tipo de Institución</label>
                    <select class="form-control dash-input" name="tipo_institucion" id="inst-tipo">
                      <option value="Pública">Pública</option>
                      <option value="Privada">Privada</option>
                      <option value="Subvencionada">Subvencionada</option>
                    </select>
                  </div>
                  <div class="col-md-6 form-group mb-0">
                    <label class="font-weight-bold text-dark">Estado Inicial</label>
                    <select class="form-control dash-input" name="estado" id="inst-estado">
                      <option value="Activo">Activo</option>
                      <option value="Inactivo">Inactivo</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>

            <div class="d-flex justify-content-start">
              <button type="submit" class="btn btn-dash-primary px-4 mr-3">
                <i class="mdi mdi-content-save mr-1"></i> Guardar Institución
              </button>
              <button type="reset" class="btn btn-dash-light px-4">
                <i class="mdi mdi-refresh mr-1"></i> Limpiar
              </button>
            </div>
          </form>
        </div>

        <!-- TAB 2: LISTA DE INSTITUCIONES -->
        <div class="tab-pane fade" id="tab-lista-inst" role="tabpanel">
          <div class="card border-0 shadow-none w-100 bg-transparent">
            <div class="card-body p-0">
              <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap">
                <h5 class="font-weight-bold mb-2 mb-md-0 text-dark">Instituciones Educativas Disponibles</h5>
                <span id="total-instituciones" class="badge dash-badge-pill">0 instituciones</span>
              </div>

              <div class="mb-4">
                <div class="search-box-dash">
                  <i class="mdi mdi-magnify"></i>
                  <input type="text" class="form-control" id="buscar-inst" placeholder="Buscar institución educativa..." oninput="filtrarTablaInst()">
                </div>
              </div>

              <div class="table-responsive w-100">
                <table class="table table-hover table-bordered table-categorizada dash-table w-100" id="tabla-instituciones">
                  <thead>
                    <tr>
                      <th class="font-weight-bold">ID</th>
                      <th class="font-weight-bold">Código</th>
                      <th class="font-weight-bold">Nombre de la Institución</th>
                      <th class="font-weight-bold">Tipo</th>
                      <th class="font-weight-bold text-center">Estado</th>
                      <th class="font-weight-bold text-center">Acciones</th>
                    </tr>
                  </thead>
                  <tbody id="tbody-instituciones">
                    <?php
                      $peticionAjax = false;
                      require_once "./controllers/institucionController.php";
                      $ins_inst_c = new institucionController();
                      echo $ins_inst_c->lista_institucion_controller();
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

<!-- Modal Modificar Institución -->
<div class="modal fade dash-modal" id="ModalModificarInstitucion" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-pencil text-warning mr-1"></i> Modificar Institución Educativa</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <form class="FormularioAjax dash-form" action="<?php echo APP_URL; ?>router/requestInstitucion.php" method="POST" data-form="update" autocomplete="off">
        <div class="modal-body">
          <input type="hidden" name="actualizarInstitucion" value="1">
          <input type="hidden" name="id_institucion_up" id="up-id_institucion">
          <div class="row">
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Código <span class="text-gold">*</span></label>
              <input class="form-control dash-input" name="codigo_institucion_up" id="up-codigo_institucion" type="text" required>
            </div>
            <div class="col-md-8 form-group">
              <label class="font-weight-bold text-dark">Nombre de la Institución <span class="text-gold">*</span></label>
              <input class="form-control dash-input" name="nombre_institucion_up" id="up-nombre_institucion" type="text" required>
            </div>
            <div class="col-md-6 form-group mb-md-0">
              <label class="font-weight-bold text-dark">Tipo de Institución</label>
              <select class="form-control dash-input" name="tipo_institucion_up" id="up-tipo_institucion">
                <option value="Pública">Pública</option>
                <option value="Privada">Privada</option>
                <option value="Subvencionada">Subvencionada</option>
              </select>
            </div>
            <div class="col-md-6 form-group mb-0">
              <label class="font-weight-bold text-dark">Estado</label>
              <select class="form-control dash-input" name="estado_up" id="up-estado_institucion">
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

<!-- Modal Consulta Institución -->
<div class="modal fade dash-modal" id="ModalConsultaInstitucion" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-eye text-warning mr-1"></i> Consultar Institución Educativa</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body p-4">
        <div class="row mb-3">
          <div class="col-md-6"><strong>Código:</strong> <br><span id="ci-codigo" class="text-muted"></span></div>
          <div class="col-md-6"><strong>Estado:</strong> <br><span id="ci-estado" class="text-muted"></span></div>
        </div>
        <div class="row mb-3">
          <div class="col-md-12"><strong>Nombre de la Institución:</strong> <br><span id="ci-nombre" class="text-muted"></span></div>
        </div>
        <div class="row mb-0">
          <div class="col-md-12"><strong>Tipo de Institución:</strong> <br><span id="ci-tipo" class="text-muted"></span></div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-dash-light" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<script>
function cargarDatosUpdateInst(boton) {
    document.getElementById('up-id_institucion').value     = boton.getAttribute('data-id') || '';
    document.getElementById('up-codigo_institucion').value = boton.getAttribute('data-codigo') || '';
    document.getElementById('up-nombre_institucion').value = boton.getAttribute('data-nombre') || '';
    document.getElementById('up-tipo_institucion').value   = boton.getAttribute('data-tipo') || 'Pública';
    document.getElementById('up-estado_institucion').value = boton.getAttribute('data-estado') || 'Activo';
}

function cargarDatosConsultaInst(boton) {
    document.getElementById('ci-codigo').textContent = boton.getAttribute('data-codigo') || 'N/A';
    document.getElementById('ci-nombre').textContent = boton.getAttribute('data-nombre') || 'N/A';
    document.getElementById('ci-tipo').textContent   = boton.getAttribute('data-tipo') || 'N/A';
    document.getElementById('ci-estado').textContent = boton.getAttribute('data-estado') || 'N/A';
}

function filtrarTablaInst() {
    const q = (document.getElementById('buscar-inst')?.value || '').toLowerCase().trim();
    document.querySelectorAll('#tbody-instituciones tr').forEach(tr => {
        if (tr.cells.length <= 1) return;
        tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
}

document.addEventListener('DOMContentLoaded', function () {
    const filas = Array.from(document.querySelectorAll('#tbody-instituciones tr')).filter(tr => tr.cells.length > 1);
    const badge = document.getElementById('total-instituciones');
    if (badge) {
        badge.textContent = filas.length + ' institución' + (filas.length !== 1 ? 'es' : '');
    }

    const formularios = document.querySelectorAll('.FormularioAjax');
    formularios.forEach(form => {
        form.addEventListener('submit', function () {
            const btnSubmit = this.querySelector('button[type="submit"]');
            if (btnSubmit) {
                btnSubmit.disabled = true;
                setTimeout(() => {
                    btnSubmit.disabled = false;
                }, 5000);
            }
        });
    });
});
</script>