<div class="main-panel w-100">
  <div class="content-wrapper w-100 px-4 py-4 dash-wrapper">
    
    <!-- Encabezado -->
    <div class="welcome-banner p-3 px-4 mb-4 shadow-sm">
      <div class="d-flex align-items-center">
        <span class="welcome-icon mr-3 shadow-sm">
          <i class="mdi mdi-school"></i>
        </span>
        <div>
          <h4 class="font-weight-bold text-dark mb-0">Gestión de Cursos (Perfiles de Egreso)</h4>
          <p class="text-muted mb-0 welcome-subtitle">Administración de cursos vinculados a los programas de formación y motores productivos</p>
        </div>
      </div>
    </div>

    <!-- Contenedor principal de pestañas -->
    <div class="dash-card mb-4">
      <!-- Pestañas de navegación (1° Agregar, 2° Registrados) -->
      <div class="px-4 pt-2 dash-tabs-header">
        <ul class="nav nav-tabs dash-tabs" id="curso-tabs" role="tablist">
          <li class="nav-item">
            <a class="nav-link active font-weight-bold" id="tab-nuevo-curso-tab" data-toggle="tab" href="#tab-nuevo-curso" role="tab">
              <i class="mdi mdi-plus-circle mr-1"></i> Agregar Curso
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link font-weight-bold" id="tab-lista-curso-tab" data-toggle="tab" href="#tab-lista-curso" role="tab">
              <i class="mdi mdi-format-list-bulleted mr-1"></i> Cursos Registrados
            </a>
          </li>
        </ul>
      </div>

      <div class="tab-content dash-tab-content" id="curso-tabsContent">
        
        <!-- Pestaña 1: Formulario Nuevo Curso (Formulario AJAX) -->
        <div class="tab-pane fade show active" id="tab-nuevo-curso" role="tabpanel">
          <form class="FormularioAjax dash-form w-100" id="form-curso" method="POST" action="<?php echo APP_URL; ?>router/requestCurso.php" data-form="save" autocomplete="off">
            <input type="hidden" name="guardarCurso" value="1">
            
            <div class="card dash-subcard mb-4 shadow-none w-100">
              <div class="card-header dash-subcard-header">
                <h6 class="text-dark font-weight-bold mb-0">
                  <i class="mdi mdi-card-text-outline text-warning mr-2"></i>Datos del Curso / Perfil de Egreso
                </h6>
              </div>
              
              <div class="card-body">
                <div class="row">
                  <!-- 1. Selección de Motor Productivo (Control de Cascada) -->
                  <div class="col-md-6 form-group">
                    <label class="font-weight-bold text-dark">1. Seleccione Motor <span class="text-gold">*</span></label>
                    <select class="form-control dash-input" id="c-motor" onchange="filtrarProgramasPorMotor(this.value, 'c-programa')" required>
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
                  
                  <!-- 2. Programa Vinculado (Dependiente del Motor) -->
                  <div class="col-md-6 form-group">
                    <label class="font-weight-bold text-dark">2. Programa Vinculado <span class="text-gold">*</span></label>
                    <select class="form-control dash-input" name="codigo_programa_asociado" id="c-programa" disabled required>
                      <option value="">Seleccione primero el motor...</option>
                    </select>
                  </div>

                  <div class="col-md-4 form-group">
                    <label class="font-weight-bold text-dark">Código del Curso <span class="text-gold">*</span></label>
                    <input class="form-control dash-input" name="codigo_curso" id="c-codigo" type="text" required placeholder="Ej: CUR-PANA">
                  </div>

                  <div class="col-md-8 form-group">
                    <label class="font-weight-bold text-dark">Nombre del Curso <span class="text-gold">*</span></label>
                    <input class="form-control dash-input" name="nombre_curso" id="c-nombre" type="text" required placeholder="Ej: Panadería Artesanal">
                  </div>

                  <div class="col-md-4 form-group">
                    <label class="font-weight-bold text-dark">Duración <span class="text-gold">*</span></label>
                    <input class="form-control dash-input" name="duracion" id="c-duracion" type="text" required placeholder="Ej: 40h">
                  </div>

                  <div class="col-md-4 form-group">
                    <label class="font-weight-bold text-dark">Modalidad</label>
                    <select class="form-control dash-input" name="modalidad" id="c-modalidad">
                      <option value="Presencial">Presencial</option>
                      <option value="Virtual">Virtual</option>
                      <option value="Semipresencial">Semipresencial</option>
                    </select>
                  </div>

                  <div class="col-md-4 form-group">
                    <label class="font-weight-bold text-dark">Turno</label>
                    <select class="form-control dash-input" name="turno" id="c-turno">
                      <option value="Mañana">Mañana</option>
                      <option value="Tarde">Tarde</option>
                      <option value="Noche">Noche</option>
                    </select>
                  </div>

                  <div class="col-md-6 form-group mb-0">
                    <label class="font-weight-bold text-dark">Cupo Máximo</label>
                    <input class="form-control dash-input" name="cupo_maximo" id="c-cupo" type="number" min="1" placeholder="Ej: 25">
                  </div>
                  
                  <div class="col-md-6 form-group mb-0">
                    <label class="font-weight-bold text-dark">Estado Inicial</label>
                    <select class="form-control dash-input" name="estado" id="c-estado">
                      <option value="Activo">Activo</option>
                      <option value="Inactivo">Inactivo</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>

            <div class="d-flex justify-content-start">
              <button type="submit" class="btn btn-dash-primary px-4 mr-3">
                <i class="mdi mdi-content-save mr-1"></i> Guardar Curso
              </button>
              <button type="reset" class="btn btn-dash-light px-4" onclick="resetFormularioCurso()">
                <i class="mdi mdi-refresh mr-1"></i> Limpiar
              </button>
            </div>
          </form>
        </div>

        <!-- Pestaña 2: Tabla de Cursos Registrados (Submenú estilo Especialidades) -->
        <div class="tab-pane fade" id="tab-lista-curso" role="tabpanel">
          <div class="card border-0 shadow-none w-100 bg-transparent">
            <div class="card-body p-0">
              <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap">
                <h5 class="font-weight-bold mb-2 mb-md-0 text-dark">Cursos / Perfiles Disponibles</h5>
                <span id="total-cursos" class="badge dash-badge-pill">0 cursos</span>
              </div>

              <!-- Buscador -->
              <div class="mb-4">
                <div class="search-box-dash">
                  <i class="mdi mdi-magnify"></i>
                  <input type="text" class="form-control" id="buscar-curso" placeholder="Buscar curso, programa o motor..." oninput="filtrarTablaCursos()">
                </div>
              </div>

              <div class="table-responsive w-100">
                <table class="table table-hover table-bordered table-categorizada dash-table w-100" id="tabla-cursos">
                  <thead>
                    <tr>
                      <th class="font-weight-bold">Código</th>
                      <th class="font-weight-bold">Curso (Perfil)</th>
                      <th class="font-weight-bold">Programa / Motor</th>
                      <th class="font-weight-bold text-center">Duración</th>
                      <th class="font-weight-bold">Modalidad / Turno</th>
                      <th class="font-weight-bold text-center">Cupos</th>
                      <th class="font-weight-bold text-center">Estado</th>
                      <th class="font-weight-bold text-center">Acciones</th>
                    </tr>
                  </thead>
                  <tbody id="tbody-cursos">
                      <?php
                        $peticionAjax = false;
                        require_once "./controllers/cursoController.php";
                        $ins_curso = new cursoController();
                        echo $ins_curso->lista_curso_controller();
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

<!-- Modal Modificar Curso -->
<div class="modal fade dash-modal" id="ModalModificarCurso" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-pencil text-warning mr-1"></i> Modificar Datos del Curso</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form class="FormularioAjax dash-form" action="<?php echo APP_URL; ?>router/requestCurso.php" method="POST" data-form="update" autocomplete="off">
        <div class="modal-body">
          <input type="hidden" name="actualizarCurso" value="1">
          <input type="hidden" name="id_curso_up" id="up-id_curso">
          
          <div class="row">
            <div class="col-md-6 form-group">
              <label class="font-weight-bold text-dark">1. Motor Productivo <span class="text-gold">*</span></label>
              <select class="form-control dash-input" id="up-motor_curso" onchange="filtrarProgramasPorMotor(this.value, 'up-codigo_programa_asociado')" required>
                <option value="">Seleccione el Motor Productivo...</option>
                <?php
                  $datos_motores_up = $ins_motor->data_motor_model("Active", 0);
                  while($motor_up = $datos_motores_up->fetch()){
                      echo '<option value="'.$motor_up['codigo_motor'].'">'.$motor_up['nombre'].' (Nro: '.$motor_up['codigo'].')</option>';
                  }
                ?>
              </select>
            </div>
            <div class="col-md-6 form-group">
              <label class="font-weight-bold text-dark">2. Programa Vinculado <span class="text-gold">*</span></label>
              <select class="form-control dash-input" name="codigo_programa_asociado_up" id="up-codigo_programa_asociado" required>
                <option value="">Seleccione primero el motor...</option>
              </select>
            </div>
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Código del Curso <span class="text-gold">*</span></label>
              <input class="form-control dash-input" name="codigo_curso_up" id="up-codigo_curso" type="text" required>
            </div>
            <div class="col-md-8 form-group">
              <label class="font-weight-bold text-dark">Nombre del Curso <span class="text-gold">*</span></label>
              <input class="form-control dash-input" name="nombre_curso_up" id="up-nombre_curso" type="text" required>
            </div>
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Duración <span class="text-gold">*</span></label>
              <input class="form-control dash-input" name="duracion_up" id="up-duracion" type="text" required>
            </div>
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Modalidad</label>
              <select class="form-control dash-input" name="modalidad_up" id="up-modalidad">
                <option value="Presencial">Presencial</option>
                <option value="Virtual">Virtual</option>
                <option value="Semipresencial">Semipresencial</option>
              </select>
            </div>
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Turno</label>
              <select class="form-control dash-input" name="turno_up" id="up-turno">
                <option value="Mañana">Mañana</option>
                <option value="Tarde">Tarde</option>
                <option value="Noche">Noche</option>
              </select>
            </div>
            <div class="col-md-6 form-group">
              <label class="font-weight-bold text-dark">Cupo Máximo</label>
              <input class="form-control dash-input" name="cupo_maximo_up" id="up-cupo_maximo" type="number" min="1">
            </div>
            <div class="col-md-6 form-group">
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

<!-- Modal Consulta Curso -->
<div class="modal fade dash-modal" id="ModalConsultaCurso" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-eye text-warning mr-1"></i> Consultar Datos del Curso</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body p-4">
        <div class="row mb-3">
          <div class="col-md-4"><strong>Código:</strong> <br><span id="c-codigo_curso" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Estado:</strong> <br><span id="c-estado_curso" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Cupo Máximo:</strong> <br><span id="c-cupo_curso" class="text-muted"></span></div>
        </div>
        <div class="row mb-3">
          <div class="col-md-12"><strong>Nombre del Curso:</strong> <br><span id="c-nombre_curso" class="text-muted"></span></div>
        </div>
        <div class="row mb-3">
          <div class="col-md-6"><strong>Programa Vinculado:</strong> <br><span id="c-nombre_programa" class="text-muted"></span></div>
          <div class="col-md-6"><strong>Motor Productivo:</strong> <br><span id="c-nombre_motor" class="text-muted"></span></div>
        </div>
        <div class="row mb-3">
          <div class="col-md-4"><strong>Duración:</strong> <br><span id="c-duracion_curso" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Modalidad:</strong> <br><span id="c-modalidad_curso" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Turno:</strong> <br><span id="c-turno_curso" class="text-muted"></span></div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-dash-light" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<?php
  // Carga segura de programas ACTIVOS (con motor ACTIVO) para el filtrado en cascada en JS
  require_once "./models/programaModel.php";
  $ins_prog_js = new programaModel();
  $datos_js_prog = $ins_prog_js->data_programa_model("Active", 0);
  $array_programas = [];
  while($p = $datos_js_prog->fetch()){
      $array_programas[] = [
          'codigo_programa' => (string)$p['codigo_programa'],
          'nombre_programa' => $p['nombre_programa'],
          'codigo_motor_asociado' => (string)$p['codigo_motor_asociado']
      ];
  }
?>

<script>
  // Arreglo global de programas activos para el control en cascada
  const programasGlob = <?php echo json_encode($array_programas, JSON_UNESCAPED_UNICODE); ?>;

  function filtrarProgramasPorMotor(motorId, selectDestinoId, programaSeleccionado = "") {
      const programaSelect = document.getElementById(selectDestinoId);
      if (!programaSelect) return;

      programaSelect.innerHTML = '<option value="">Seleccione Programa...</option>';

      if (motorId && String(motorId).trim() !== "") {
          const filtrados = programasGlob.filter(p => String(p.codigo_motor_asociado).trim() === String(motorId).trim());
          if (filtrados.length > 0) {
              filtrados.forEach(p => {
                  const opt = document.createElement('option');
                  opt.value = p.codigo_programa;
                  opt.textContent = p.nombre_programa;
                  if (String(programaSeleccionado) === String(p.codigo_programa)) {
                      opt.selected = true;
                  }
                  programaSelect.appendChild(opt);
              });
              programaSelect.disabled = false;
              programaSelect.removeAttribute('disabled');
          } else {
              programaSelect.innerHTML = '<option value="">No hay programas activos para este motor</option>';
              programaSelect.disabled = true;
          }
      } else {
          programaSelect.disabled = true;
          programaSelect.innerHTML = '<option value="">Seleccione primero el motor...</option>';
      }
  }

  function resetFormularioCurso() {
      setTimeout(() => {
          const programaSelect = document.getElementById('c-programa');
          if (programaSelect) {
              programaSelect.disabled = true;
              programaSelect.innerHTML = '<option value="">Seleccione primero el motor...</option>';
          }
      }, 50);
  }

  function cargarDatosUpdateCurso(boton) {
      const motorId = boton.getAttribute('data-motorid') || '';
      const programaId = boton.getAttribute('data-programaid') || '';

      document.getElementById('up-id_curso').value = boton.getAttribute('data-id') || '';
      document.getElementById('up-codigo_curso').value = boton.getAttribute('data-codigo') || '';
      document.getElementById('up-nombre_curso').value = boton.getAttribute('data-nombre') || '';
      document.getElementById('up-duracion').value = boton.getAttribute('data-duracion') || '';
      document.getElementById('up-modalidad').value = boton.getAttribute('data-modalidad') || 'Presencial';
      document.getElementById('up-turno').value = boton.getAttribute('data-turno') || 'Mañana';
      document.getElementById('up-cupo_maximo').value = boton.getAttribute('data-cupo') || '';
      document.getElementById('up-estado-modal').value = boton.getAttribute('data-estado') || 'Activo';

      const selectMotorUp = document.getElementById('up-motor_curso');
      if (selectMotorUp) {
          selectMotorUp.value = motorId;
          filtrarProgramasPorMotor(motorId, 'up-codigo_programa_asociado', programaId);
      }
  }

  function cargarDatosConsultaCurso(boton) {
      document.getElementById('c-codigo_curso').textContent = boton.getAttribute('data-codigo') || 'N/A';
      document.getElementById('c-nombre_curso').textContent = boton.getAttribute('data-nombre') || 'N/A';
      document.getElementById('c-nombre_programa').textContent = boton.getAttribute('data-programa') || 'Sin programa enlazado';
      document.getElementById('c-nombre_motor').textContent = boton.getAttribute('data-motor') || 'Sin motor enlazado';
      document.getElementById('c-duracion_curso').textContent = boton.getAttribute('data-duracion') || 'N/A';
      document.getElementById('c-modalidad_curso').textContent = boton.getAttribute('data-modalidad') || 'N/A';
      document.getElementById('c-turno_curso').textContent = boton.getAttribute('data-turno') || 'N/A';
      document.getElementById('c-cupo_curso').textContent = boton.getAttribute('data-cupo') || 'N/A';
      document.getElementById('c-estado_curso').textContent = boton.getAttribute('data-estado') || 'N/A';
  }

  function actualizarContadorCursos() {
      const tbody = document.getElementById('tbody-cursos');
      const badge = document.getElementById('total-cursos');
      if (!tbody || !badge) return;
      const filas = Array.from(tbody.querySelectorAll('tr')).filter(tr => tr.cells.length > 1);
      badge.textContent = filas.length + ' curso' + (filas.length !== 1 ? 's' : '');
  }

  function filtrarTablaCursos() {
      const termino = (document.getElementById('buscar-curso')?.value || '').toLowerCase().trim();
      const filas = document.querySelectorAll('#tbody-cursos tr');
      filas.forEach(fila => {
          if (fila.cells.length <= 1) return;
          fila.style.display = fila.textContent.toLowerCase().includes(termino) ? '' : 'none';
      });
  }

  document.addEventListener('DOMContentLoaded', function () {
      actualizarContadorCursos();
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