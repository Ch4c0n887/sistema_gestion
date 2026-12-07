<div class="main-panel w-100">
  <div class="content-wrapper w-100 px-4 py-4 dash-wrapper">
    
    <!-- Encabezado -->
    <div class="welcome-banner p-3 px-4 mb-4 shadow-sm">
      <div class="d-flex align-items-center">
        <span class="welcome-icon mr-3 shadow-sm">
          <i class="mdi mdi-format-list-bulleted"></i>
        </span>
        <div>
          <h4 class="font-weight-bold text-dark mb-0">Gestión de Programas de Formación</h4>
          <p class="text-muted mb-0 welcome-subtitle">Administración de programas vinculados a los Motores Productivos</p>
        </div>
      </div>
    </div>

    <!-- Contenedor principal de pestañas -->
    <div class="dash-card mb-4">
      <!-- Pestañas de navegación (1° Agregar, 2° Registrados) -->
      <div class="px-4 pt-2 dash-tabs-header">
        <ul class="nav nav-tabs dash-tabs" id="programa-tabs" role="tablist">
          <li class="nav-item">
            <a class="nav-link active font-weight-bold" id="tab-nuevo-programa-tab" data-toggle="tab" href="#tab-nuevo-programa" role="tab">
              <i class="mdi mdi-plus-circle mr-1"></i> Agregar Programa
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link font-weight-bold" id="tab-lista-programa-tab" data-toggle="tab" href="#tab-lista-programa" role="tab">
              <i class="mdi mdi-format-list-bulleted mr-1"></i> Programas Registrados
            </a>
          </li>
        </ul>
      </div>

      <div class="tab-content dash-tab-content" id="programa-tabsContent">
        
        <!-- Pestaña 1: Formulario Nuevo Programa (Formulario AJAX) -->
        <div class="tab-pane fade show active" id="tab-nuevo-programa" role="tabpanel">
          <form class="FormularioAjax dash-form w-100" id="form-programa" method="POST" action="<?php echo APP_URL; ?>router/requestPrograma.php" data-form="save" autocomplete="off">
            <input type="hidden" name="guardarPrograma" value="1">
            
            <div class="card dash-subcard mb-4 shadow-none w-100">
              <div class="card-header dash-subcard-header">
                <h6 class="text-dark font-weight-bold mb-0">
                  <i class="mdi mdi-card-text-outline text-warning mr-2"></i>Datos del Programa de Formación
                </h6>
              </div>
              
              <div class="card-body">
                <div class="row">
                  <div class="col-md-12 form-group">
                    <label class="font-weight-bold text-dark">Motor Asociado (Vínculo) <span class="text-gold">*</span></label>
                    <select class="form-control dash-input" name="codigo_motor_asociado" id="p-motor" required>
                      <option value="">Seleccione el Motor Productivo...</option>
                      <?php
                        require_once "./models/motorModel.php";
                        $ins_motor = new motorModel();
                        $datos_motores = $ins_motor->data_motor_model("Active", 0);
                        while($motor = $datos_motores->fetch()){
                            echo '<option value="'.$motor['codigo_motor'].'">'.$motor['nombre'].' (Nro: '.$motor['codigo'].')</option>';
                        }
                      ?>
                    </select>
                  </div>
                  
                  <div class="col-md-8 form-group mb-md-0">
                    <label class="font-weight-bold text-dark">Nombre del Programa <span class="text-gold">*</span></label>
                    <input class="form-control dash-input" name="nombre_programa" id="p-nombre" type="text" required placeholder="Ej: Procesamiento de Alimentos">
                  </div>
                  
                  <div class="col-md-4 form-group mb-0">
                    <label class="font-weight-bold text-dark">Estado Inicial</label>
                    <select class="form-control dash-input" name="estado" id="p-estado">
                      <option value="Activo">Activo</option>
                      <option value="Inactivo">Inactivo</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>

            <div class="d-flex justify-content-start">
              <button type="submit" class="btn btn-dash-primary px-4 mr-3">
                <i class="mdi mdi-content-save mr-1"></i> Guardar Programa
              </button>
              <button type="reset" class="btn btn-dash-light px-4">
                <i class="mdi mdi-refresh mr-1"></i> Limpiar
              </button>
            </div>
          </form>
        </div>

        <!-- Pestaña 2: Tabla de Programas Registrados (Submenú estilo Especialidades) -->
        <div class="tab-pane fade" id="tab-lista-programa" role="tabpanel">
          <div class="card border-0 shadow-none w-100 bg-transparent">
            <div class="card-body p-0">
              <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap">
                <h5 class="font-weight-bold mb-2 mb-md-0 text-dark">Programas de Formación Disponibles</h5>
                <span id="total-programas" class="badge dash-badge-pill">0 programas</span>
              </div>

              <!-- Buscador -->
              <div class="mb-4">
                <div class="search-box-dash">
                  <i class="mdi mdi-magnify"></i>
                  <input type="text" class="form-control" id="buscar-programa" placeholder="Buscar programa o motor..." oninput="filtrarTablaProgramas()">
                </div>
              </div>

              <div class="table-responsive w-100">
                <table class="table table-hover table-bordered table-categorizada dash-table w-100" id="tabla-programas">
                  <thead>
                    <tr>
                      <th class="font-weight-bold">ID</th>
                      <th class="font-weight-bold">Nombre del Programa</th>
                      <th class="font-weight-bold">Motor Enlazado</th>
                      <th class="font-weight-bold text-center">Estado</th>
                      <th class="font-weight-bold text-center">Acciones</th>
                    </tr>
                  </thead>
                  <tbody id="tbody-programas">
                      <?php
                        $peticionAjax = false;
                        require_once "./controllers/programaController.php";
                        $ins_programa = new programaController();
                        echo $ins_programa->lista_programa_controller();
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

<!-- Modal Modificar Programa -->
<div class="modal fade dash-modal" id="ModalModificarPrograma" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-pencil text-warning mr-1"></i> Modificar Datos del Programa</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form class="FormularioAjax dash-form" action="<?php echo APP_URL; ?>router/requestPrograma.php" method="POST" data-form="update" autocomplete="off">
        <div class="modal-body">
          <input type="hidden" name="actualizarPrograma" value="1">
          <input type="hidden" name="codigo_programa_up" id="up-codigo_programa">
          
          <div class="row">
            <div class="col-md-12 form-group">
              <label class="font-weight-bold text-dark">Motor Asociado <span class="text-gold">*</span></label>
              <select class="form-control dash-input" name="codigo_motor_asociado_up" id="up-codigo_motor_asociado" required>
                <option value="">Seleccione el Motor Productivo...</option>
                <?php
                  require_once "./models/motorModel.php";
                  $ins_motor = new motorModel();
                  $datos_motores = $ins_motor->data_motor_model("Active", 0);
                  while($motor = $datos_motores->fetch()){
                      echo '<option value="'.$motor['codigo_motor'].'">'.$motor['nombre'].' (Nro: '.$motor['codigo'].')</option>';
                  }
                ?>
              </select>
            </div>
            <div class="col-md-8 form-group mb-0">
              <label class="font-weight-bold text-dark">Nombre del Programa <span class="text-gold">*</span></label>
              <input class="form-control dash-input" name="nombre_programa_up" id="up-nombre_programa" type="text" required>
            </div>
            <div class="col-md-4 form-group mb-0">
              <label class="font-weight-bold text-dark">Estado</label>
              <select class="form-control dash-input" name="estado_up" id="up-estado-modal">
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

<!-- Modal Consulta Programa -->
<div class="modal fade dash-modal" id="ModalConsultaPrograma" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-eye text-warning mr-1"></i> Consultar Datos del Programa de Formación</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body p-4">
        <div class="row mb-3">
          <div class="col-md-6"><strong>ID del Programa:</strong> <br><span id="c-codigo_programa" class="text-muted"></span></div>
          <div class="col-md-6"><strong>Estado:</strong> <br><span id="c-estado" class="text-muted"></span></div>
        </div>
        <div class="row mb-3">
          <div class="col-md-12"><strong>Nombre del Programa:</strong> <br><span id="c-nombre_programa" class="text-muted"></span></div>
        </div>
        <div class="row mb-3">
          <div class="col-md-12"><strong>Motor Asociado:</strong> <br><span id="c-nombre_motor" class="text-muted"></span></div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-dash-light" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<script>
function cargarDatosUpdatePrograma(boton) {
    document.getElementById('up-codigo_programa').value = boton.getAttribute('data-codigo') || '';
    document.getElementById('up-nombre_programa').value = boton.getAttribute('data-nombre') || '';
    document.getElementById('up-codigo_motor_asociado').value = boton.getAttribute('data-motorid') || '';
    document.getElementById('up-estado-modal').value = boton.getAttribute('data-estado') || 'Activo';
}

function cargarDatosConsultaPrograma(boton) {
    document.getElementById('c-codigo_programa').textContent = boton.getAttribute('data-codigo') || 'N/A';
    document.getElementById('c-nombre_programa').textContent = boton.getAttribute('data-nombre') || 'N/A';
    document.getElementById('c-nombre_motor').textContent = boton.getAttribute('data-motornombre') || 'Sin motor enlazado';
    document.getElementById('c-estado').textContent = boton.getAttribute('data-estado') || 'N/A';
}

function actualizarContadorProgramas() {
    const tbody = document.getElementById('tbody-programas');
    const badge = document.getElementById('total-programas');
    if (!tbody || !badge) return;
    const filas = Array.from(tbody.querySelectorAll('tr')).filter(tr => tr.cells.length > 1);
    badge.textContent = filas.length + ' programa' + (filas.length !== 1 ? 's' : '');
}

function filtrarTablaProgramas() {
    const termino = (document.getElementById('buscar-programa')?.value || '').toLowerCase().trim();
    const filas = document.querySelectorAll('#tbody-programas tr');
    filas.forEach(fila => {
        if (fila.cells.length <= 1) return;
        fila.style.display = fila.textContent.toLowerCase().includes(termino) ? '' : 'none';
    });
}

// Control de seguridad anti-congelamiento para formularios AJAX
document.addEventListener('DOMContentLoaded', function () {
    actualizarContadorProgramas();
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