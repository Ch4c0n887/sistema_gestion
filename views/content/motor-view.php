<div class="main-panel w-100">
  <div class="content-wrapper w-100 px-4 py-4 dash-wrapper">
    
    <!-- Encabezado -->
    <div class="welcome-banner p-3 px-4 mb-4 shadow-sm">
      <div class="d-flex align-items-center">
        <span class="welcome-icon mr-3 shadow-sm">
          <i class="mdi mdi-engine"></i>
        </span>
        <div>
          <h4 class="font-weight-bold text-dark mb-0">Gestión de Motores Productivos</h4>
          <p class="text-muted mb-0 welcome-subtitle">Administración de categorías de la Escuela para el Emprendimiento Amalia Morandi</p>
        </div>
      </div>
    </div>

    <!-- Contenedor principal de pestañas -->
    <div class="dash-card mb-4">
      <!-- Pestañas de navegación (1° Agregar, 2° Registrados) -->
      <div class="px-4 pt-2 dash-tabs-header">
        <ul class="nav nav-tabs dash-tabs" id="motor-tabs" role="tablist">
          <li class="nav-item">
            <a class="nav-link active font-weight-bold" id="tab-nuevo-motor-tab" data-toggle="tab" href="#tab-nuevo-motor" role="tab">
              <i class="mdi mdi-plus-circle mr-1"></i> Agregar Motor
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link font-weight-bold" id="tab-lista-motor-tab" data-toggle="tab" href="#tab-lista-motor" role="tab">
              <i class="mdi mdi-format-list-bulleted mr-1"></i> Motores Registrados
            </a>
          </li>
        </ul>
      </div>

      <div class="tab-content dash-tab-content" id="motor-tabsContent">
        
        <!-- Pestaña 1: Formulario Nuevo Motor (Formulario AJAX) -->
        <div class="tab-pane fade show active" id="tab-nuevo-motor" role="tabpanel">
          <form class="FormularioAjax dash-form w-100" id="form-motor" method="POST" action="<?php echo APP_URL; ?>router/requestMotor.php" data-form="save" autocomplete="off">
            <input type="hidden" name="guardarMotor" value="1">
            
            <div class="card dash-subcard mb-4 shadow-none w-100">
              <div class="card-header dash-subcard-header">
                <h6 class="text-dark font-weight-bold mb-0">
                  <i class="mdi mdi-card-text-outline text-warning mr-2"></i>Datos del Motor
                </h6>
              </div>
              
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6 form-group">
                    <label class="font-weight-bold text-dark">Numero del Motor <span class="text-gold">*</span></label>
                    <input class="form-control dash-input" name="codigo" id="m-codigo" type="text" required placeholder="Ej: MOT-AGRO">
                  </div>
                  
                  <div class="col-md-6 form-group">
                    <label class="font-weight-bold text-dark">Estado Inicial</label>
                    <select class="form-control dash-input" name="estado" id="m-estado">
                      <option value="Activo">Activo</option>
                      <option value="Inactivo">Inactivo</option>
                    </select>
                  </div>
                  
                  <div class="col-md-12 form-group">
                    <label class="font-weight-bold text-dark">Nombre del Motor <span class="text-gold">*</span></label>
                    <input class="form-control dash-input" name="nombre" id="m-nombre" type="text" required placeholder="Nombre descriptivo completo">
                  </div>
                  
                  <div class="col-md-12 form-group mb-0">
                    <label class="font-weight-bold text-dark">Descripción</label>
                    <textarea class="form-control dash-input" id="m-descripcion" name="descripcion" rows="3" placeholder="Breve reseña sobre el alcance formativo..."></textarea>
                  </div>
                </div>
              </div>
            </div>

            <div class="d-flex justify-content-start">
              <button type="submit" class="btn btn-dash-primary px-4 mr-3">
                <i class="mdi mdi-content-save mr-1"></i> Guardar Motor
              </button>
              <button type="reset" class="btn btn-dash-light px-4">
                <i class="mdi mdi-refresh mr-1"></i> Limpiar
              </button>
            </div>
          </form>
        </div>
        
        <!-- Pestaña 2: Tabla de Motores Registrados (Submenú estilo Especialidades) -->
        <div class="tab-pane fade" id="tab-lista-motor" role="tabpanel">
          <div class="card border-0 shadow-none w-100 bg-transparent">
            <div class="card-body p-0">
              <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap">
                <h5 class="font-weight-bold mb-2 mb-md-0 text-dark">Motores Productivos Disponibles</h5>
                <span id="total-motores" class="badge dash-badge-pill">0 motores</span>
              </div>

              <!-- Buscador -->
              <div class="mb-4">
                <div class="search-box-dash">
                  <i class="mdi mdi-magnify"></i>
                  <input type="text" class="form-control" id="buscar-motor" placeholder="Buscar motor productivo..." oninput="filtrarTablaMotores()">
                </div>
              </div>

              <div class="table-responsive w-100">
                <table class="table table-hover table-bordered table-categorizada dash-table w-100" id="tabla-motores">
                  <thead>
                    <tr>
                      <th class="font-weight-bold">ID</th>
                      <th class="font-weight-bold">Numero</th>
                      <th class="font-weight-bold">Nombre del Motor</th>
                      <th class="font-weight-bold">Descripción</th>
                      <th class="font-weight-bold text-center">Estado</th>
                      <th class="font-weight-bold text-center">Acciones</th>
                    </tr>
                  </thead>
                  <tbody id="tbody-motores">
                    <?php
                      $peticionAjax = false;
                      require_once "./controllers/motorController.php";
                      $ins_motor = new motorController();
                      echo $ins_motor->lista_motor_controller();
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

<!-- Modal Modificar Motor -->
<div class="modal fade dash-modal" id="ModalModificarMotor" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-pencil text-warning mr-1"></i> Modificar Datos del Motor</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form class="FormularioAjax dash-form" action="<?php echo APP_URL; ?>router/requestMotor.php" method="POST" data-form="update" autocomplete="off">
        <div class="modal-body">
          <input type="hidden" name="actualizarMotor" value="1">
          <input type="hidden" name="codigo_motor_up" id="up-codigo_motor">
          
          <div class="row">
            <div class="col-md-6 form-group">
              <label class="font-weight-bold text-dark">Código del Motor <span class="text-gold">*</span></label>
              <input class="form-control dash-input" name="codigo_up" id="up-codigo" type="text" required>
            </div>
            <div class="col-md-6 form-group">
              <label class="font-weight-bold text-dark">Estado</label>
              <select class="form-control dash-input" name="estado_up" id="up-estado">
                <option value="Activo">Activo</option>
                <option value="Inactivo">Inactivo</option>
              </select>
            </div>
            <div class="col-md-12 form-group">
              <label class="font-weight-bold text-dark">Nombre del Motor <span class="text-gold">*</span></label>
              <input class="form-control dash-input" name="nombre_up" id="up-nombre" type="text" required>
            </div>
            <div class="col-md-12 form-group mb-0">
              <label class="font-weight-bold text-dark">Descripción</label>
              <textarea class="form-control dash-input" name="descripcion_up" id="up-descripcion" rows="3"></textarea>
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

<!-- Modal Consulta Motor -->
<div class="modal fade dash-modal" id="ModalConsultaMotor" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-eye text-warning mr-1"></i> Consultar Datos del Motor Productivo</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body p-4">
        <div class="row mb-3">
          <div class="col-md-4"><strong>ID:</strong> <br><span id="c-codigo_motor" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Código:</strong> <br><span id="c-codigo" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Estado:</strong> <br><span id="c-estado" class="text-muted"></span></div>
        </div>
        <div class="row mb-3">
          <div class="col-md-12"><strong>Nombre del Motor:</strong> <br><span id="c-nombre" class="text-muted"></span></div>
        </div>
        <div class="row mb-3">
          <div class="col-md-12"><strong>Descripción:</strong> <br><span id="c-descripcion" class="text-muted"></span></div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-dash-light" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<script>
function cargarDatosUpdateMotor(boton) {
    let datos = JSON.parse(boton.getAttribute('data-motor'));
    document.getElementById('up-codigo_motor').value = datos.codigo_motor || '';
    document.getElementById('up-codigo').value = datos.codigo || '';
    document.getElementById('up-nombre').value = datos.nombre || '';
    document.getElementById('up-descripcion').value = datos.descripcion || '';
    document.getElementById('up-estado').value = datos.estado || 'Activo';
}

function cargarDatosConsultaMotor(boton) {
    let datos = JSON.parse(boton.getAttribute('data-motor'));
    document.getElementById('c-codigo_motor').textContent = datos.codigo_motor || 'N/A';
    document.getElementById('c-codigo').textContent = datos.codigo || 'N/A';
    document.getElementById('c-nombre').textContent = datos.nombre || 'N/A';
    document.getElementById('c-descripcion').textContent = datos.descripcion || 'N/A';
    document.getElementById('c-estado').textContent = datos.estado || 'N/A';
}

function actualizarContadorMotores() {
    const tbody = document.getElementById('tbody-motores');
    const badge = document.getElementById('total-motores');
    if (!tbody || !badge) return;
    const filas = Array.from(tbody.querySelectorAll('tr')).filter(tr => tr.cells.length > 1);
    badge.textContent = filas.length + ' motor' + (filas.length !== 1 ? 'es' : '');
}

function filtrarTablaMotores() {
    const termino = (document.getElementById('buscar-motor')?.value || '').toLowerCase().trim();
    const filas = document.querySelectorAll('#tbody-motores tr');
    filas.forEach(fila => {
        if (fila.cells.length <= 1) return;
        fila.style.display = fila.textContent.toLowerCase().includes(termino) ? '' : 'none';
    });
}

document.addEventListener('DOMContentLoaded', actualizarContadorMotores);
</script>