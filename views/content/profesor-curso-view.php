<?php
require_once __DIR__ . '/../../models/profesorModel.php';

$profesores = [];
$motores = [];
$programas = [];
$cursos = [];
$asignaciones = [];
$errorAsignaciones = '';

try {
    profesorModel::asegurar_estructura_profesor();
    $profesores = profesorModel::listar_profesores_para_curso_model();
    $motores = profesorModel::listar_motores_para_curso_model();
    $programas = profesorModel::listar_programas_para_curso_model();
    $cursos = profesorModel::listar_cursos_para_asignacion_model();
    $asignaciones = profesorModel::listar_asignaciones_curso_model();
} catch (Throwable $e) {
    $errorAsignaciones = $e->getMessage();
}
?>

<div class="main-panel w-100">
  <div class="content-wrapper w-100 px-4 py-4 dash-wrapper">
    <div class="welcome-banner p-3 px-4 mb-4 shadow-sm">
      <div class="d-flex align-items-center">
        <span class="welcome-icon mr-3 shadow-sm"><i class="mdi mdi-account-school-outline"></i></span>
        <div>
          <h4 class="mb-0 font-weight-bold text-dark">Asignar Cursos a Profesores</h4>
          <p class="text-muted mb-0 welcome-subtitle">Vincule cada profesor con el curso específico que impartirá</p>
        </div>
      </div>
    </div>

    <?php if ($errorAsignaciones !== ''): ?>
      <div class="alert alert-danger" role="alert">
        No se pudieron cargar las asignaciones: <?php echo htmlspecialchars($errorAsignaciones, ENT_QUOTES, 'UTF-8'); ?>
      </div>
    <?php else: ?>
      <div class="dash-card mb-4">
        <div class="px-4 pt-2 dash-tabs-header">
          <ul class="nav nav-tabs dash-tabs mb-0" role="tablist">
            <li class="nav-item">
              <a class="nav-link active font-weight-bold" data-toggle="tab" href="#tab-asignar-profesor-curso" role="tab">
                <i class="mdi mdi-link-variant mr-1"></i> Asignar Curso
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link font-weight-bold" data-toggle="tab" href="#tab-lista-profesor-curso" role="tab">
                <i class="mdi mdi-format-list-bulleted mr-1"></i> Asignaciones Registradas
              </a>
            </li>
          </ul>
        </div>

        <div class="tab-content dash-tab-content">
          <div class="tab-pane fade show active" id="tab-asignar-profesor-curso" role="tabpanel">
            <form class="FormularioAjax dash-form w-100" id="form-profesor-curso" action="<?php echo APP_URL; ?>router/requestProfesor.php" method="POST" data-form="save" autocomplete="off">
              <input type="hidden" name="asignarCursoProfesor" value="1">
              <div class="card dash-subcard mb-4 shadow-none w-100">
                <div class="card-header dash-subcard-header">
                  <h6 class="text-dark font-weight-bold mb-0">
                    <i class="mdi mdi-account-tie text-warning mr-2"></i>Datos de la Asignación
                  </h6>
                </div>
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-6 form-group">
                      <label class="font-weight-bold text-dark">Profesor <span class="text-gold">*</span></label>
                      <select class="form-control dash-input" name="cedula_profesor" required>
                        <option value="">— Seleccione profesor —</option>
                        <?php foreach ($profesores as $profesor): ?>
                          <option value="<?php echo htmlspecialchars($profesor['cedula'], ENT_QUOTES, 'UTF-8'); ?>">
                            <?php echo htmlspecialchars($profesor['cedula'] . ' — ' . $profesor['nombre_profesor'] . ' ' . $profesor['apellidos'] . ' — ' . $profesor['nombre_especialidad'], ENT_QUOTES, 'UTF-8'); ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                      <?php if (!$profesores): ?>
                        <small class="text-muted d-block mt-1">Primero registre un profesor activo con especialidad.</small>
                      <?php endif; ?>
                    </div>
                    <div class="col-md-6 form-group">
                      <label class="font-weight-bold text-dark">Motor productivo <span class="text-gold">*</span></label>
                      <select class="form-control dash-input" id="asig-motor" name="codigo_motor" onchange="filtrarProgramasAsignacion(this.value, 'asig-programa', 'asig-curso')" required>
                        <option value="">— Seleccione motor —</option>
                        <?php foreach ($motores as $motor): ?>
                          <?php if ($motor['estado'] === 'Activo'): ?>
                            <option value="<?php echo (int)$motor['codigo_motor']; ?>"><?php echo htmlspecialchars($motor['nombre'], ENT_QUOTES, 'UTF-8'); ?></option>
                          <?php endif; ?>
                        <?php endforeach; ?>
                      </select>
                    </div>
                    <div class="col-md-6 form-group">
                      <label class="font-weight-bold text-dark">Programa <span class="text-gold">*</span></label>
                      <select class="form-control dash-input" id="asig-programa" name="codigo_programa" onchange="filtrarCursosAsignacion(this.value, 'asig-curso')" disabled required>
                        <option value="">Seleccione primero el motor...</option>
                      </select>
                    </div>
                    <div class="col-md-6 form-group">
                      <label class="font-weight-bold text-dark">
                        Curso específico <span class="text-gold">*</span>
                        <a href="<?php echo APP_URL; ?>curso/?return_to=profesor-curso" class="ml-2 dash-link-sm" data-save-form-draft="profesor-curso" data-draft-form="#form-profesor-curso">
                          <i class="mdi mdi-cog-outline"></i> Gestionar cursos
                        </a>
                      </label>
                      <select class="form-control dash-input" id="asig-curso" name="codigo_curso" disabled required>
                        <option value="">Seleccione primero el programa...</option>
                      </select>
                    </div>
                    <div class="col-md-4 form-group mb-md-0">
                      <label class="font-weight-bold text-dark">Fecha de registro <span class="text-gold">*</span></label>
                      <input class="form-control dash-input" type="date" name="fecha_registro" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="col-md-8 form-group mb-0">
                      <label class="font-weight-bold text-dark">Observación</label>
                      <input class="form-control dash-input" type="text" name="observacion" maxlength="255" placeholder="Opcional">
                    </div>
                  </div>
                </div>
              </div>
              <div class="d-flex justify-content-start">
                <button type="submit" class="btn btn-dash-primary px-4 mr-3" <?php echo (!$profesores || !$motores || !$cursos) ? 'disabled' : ''; ?>>
                  <i class="mdi mdi-content-save mr-1"></i> Guardar Asignación
                </button>
                <button type="reset" class="btn btn-dash-light px-4">
                  <i class="mdi mdi-refresh mr-1"></i> Limpiar
                </button>
              </div>
            </form>
          </div>

          <div class="tab-pane fade" id="tab-lista-profesor-curso" role="tabpanel">
            <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap">
              <h5 class="font-weight-bold mb-2 mb-md-0 text-dark">Profesores y cursos asignados</h5>
              <span class="badge dash-badge-pill"><?php echo count($asignaciones); ?> asignaciones</span>
            </div>
            <div class="mb-4">
              <div class="search-box-dash">
                <i class="mdi mdi-magnify"></i>
                <input type="search" class="form-control" id="buscar-profesor-curso" oninput="filtrarAsignacionesCurso()" placeholder="Buscar profesor, motor, programa o curso...">
              </div>
            </div>
            <div class="table-responsive w-100">
              <table class="table table-hover table-bordered dash-table align-middle w-100">
                <thead>
                  <tr>
                    <th>Profesor</th>
                    <th>Motor / Programa / Curso</th>
                    <th>Fecha de registro</th>
                    <th>Observación</th>
                    <th class="text-center">Estado</th>
                    <th class="text-center">Acciones</th>
                  </tr>
                </thead>
                <tbody id="tbody-profesor-curso">
                  <?php if ($asignaciones): ?>
                    <?php foreach ($asignaciones as $asignacion):
                      $idAsignacion = (int)$asignacion['id_asignacion'];
                      $cedula = htmlspecialchars($asignacion['cedula_profesor'] ?? '', ENT_QUOTES, 'UTF-8');
                      $nombreProfesor = htmlspecialchars(trim(($asignacion['nombre_profesor'] ?? '') . ' ' . ($asignacion['apellidos'] ?? '')), ENT_QUOTES, 'UTF-8');
                      $especialidad = htmlspecialchars($asignacion['nombre_especialidad'] ?? 'Sin especialidad', ENT_QUOTES, 'UTF-8');
                      $nombreMotor = htmlspecialchars($asignacion['nombre_motor'] ?? 'Motor no disponible', ENT_QUOTES, 'UTF-8');
                      $nombrePrograma = htmlspecialchars($asignacion['nombre_programa'] ?? 'Programa no disponible', ENT_QUOTES, 'UTF-8');
                      $nombreCurso = htmlspecialchars($asignacion['nombre_curso'] ?? 'Curso no disponible', ENT_QUOTES, 'UTF-8');
                      $seccion = htmlspecialchars($asignacion['seccion'] ?? 'Única', ENT_QUOTES, 'UTF-8');
                      $fecha = htmlspecialchars($asignacion['fecha_registro'] ?? '', ENT_QUOTES, 'UTF-8');
                      $observacion = htmlspecialchars($asignacion['observacion'] ?? '', ENT_QUOTES, 'UTF-8');
                      $estado = htmlspecialchars($asignacion['estado'] ?? 'Activo', ENT_QUOTES, 'UTF-8');
                      $activo = $estado === 'Activo';
                      $cursoNoDisponible = ($asignacion['estado_curso'] ?? '') !== 'Activo'
                          || ($asignacion['estado_programa'] ?? '') !== 'Activo'
                          || ($asignacion['estado_motor'] ?? '') !== 'Activo';
                    ?>
                      <tr>
                        <td><strong class="text-dark"><?php echo $nombreProfesor; ?></strong><br><small class="text-muted"><?php echo $cedula; ?> · <?php echo $especialidad; ?></small></td>
                        <td><small class="d-block text-muted"><?php echo $nombreMotor; ?></small><small class="d-block"><?php echo $nombrePrograma; ?></small><strong><?php echo $nombreCurso; ?></strong> <small class="text-muted">(Sección <?php echo $seccion; ?>)</small></td>
                        <td><?php echo $fecha ?: '—'; ?></td>
                        <td><?php echo $observacion ?: '—'; ?></td>
                        <td class="text-center">
                          <span class="badge <?php echo $activo ? 'bg-success' : 'bg-secondary'; ?> text-white px-2 py-1"><?php echo $estado; ?></span>
                          <?php if ($cursoNoDisponible): ?><small class="d-block text-danger mt-1">Curso o catálogo inactivo</small><?php endif; ?>
                        </td>
                        <td class="text-center">
                          <div class="acciones-grupo">
                            <button type="button" class="btn btn-accion-editar" title="Modificar asignación"
                                    data-id="<?php echo $idAsignacion; ?>" data-cedula="<?php echo $cedula; ?>"
                                    data-motor="<?php echo (int)$asignacion['codigo_motor_asociado']; ?>"
                                    data-programa="<?php echo (int)$asignacion['codigo_programa']; ?>"
                                    data-curso="<?php echo (int)$asignacion['codigo_curso']; ?>"
                                    data-fecha="<?php echo $fecha; ?>" data-observacion="<?php echo $observacion; ?>"
                                    data-estado="<?php echo $estado; ?>"
                                    data-toggle="modal" data-target="#ModalModificarAsignacionCurso" onclick="editarAsignacionCurso(this)">
                              <i class="mdi mdi-pencil"></i>
                            </button>
                            <form class="FormularioAjax d-inline" action="<?php echo APP_URL; ?>router/requestProfesor.php" method="POST" data-form="update">
                              <input type="hidden" name="cambiarEstadoAsignacionCurso" value="1">
                              <input type="hidden" name="id_asignacion_status" value="<?php echo $idAsignacion; ?>">
                              <button type="submit" class="btn btn-accion-estado <?php echo $activo ? 'btn-accion-activo' : 'btn-accion-inactivo'; ?>" title="<?php echo $activo ? 'Desactivar asignación' : 'Activar asignación'; ?>">
                                <i class="mdi mdi-<?php echo $activo ? 'toggle-switch' : 'toggle-switch-off'; ?>"></i>
                              </button>
                            </form>
                          </div>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <tr><td colspan="6" class="text-center text-muted py-5">Todavía no hay cursos asignados a profesores.</td></tr>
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

<div class="modal fade dash-modal" id="ModalModificarAsignacionCurso" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-pencil text-warning mr-1"></i> Modificar Asignación del Curso</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <form class="FormularioAjax dash-form" action="<?php echo APP_URL; ?>router/requestProfesor.php" method="POST" data-form="update">
        <div class="modal-body">
          <input type="hidden" name="actualizarAsignacionCurso" value="1">
          <input type="hidden" name="id_asignacion_up" id="up-id-asignacion-curso">
          <input type="hidden" name="cedula_profesor_up" id="up-cedula-profesor-curso">
          <div class="form-group">
            <label class="font-weight-bold text-dark">Profesor</label>
            <input class="form-control dash-input" id="up-nombre-profesor-curso" type="text" readonly>
          </div>
          <div class="row">
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Motor <span class="text-gold">*</span></label>
              <select class="form-control dash-input" id="up-motor-curso" name="codigo_motor_up" onchange="filtrarProgramasAsignacion(this.value, 'up-programa-curso', 'up-curso-especifico', true)" required>
                <option value="">— Seleccione motor —</option>
                <?php foreach ($motores as $motor): ?>
                  <option value="<?php echo (int)$motor['codigo_motor']; ?>"><?php echo htmlspecialchars($motor['nombre'] . ($motor['estado'] === 'Activo' ? '' : ' (Inactivo)'), ENT_QUOTES, 'UTF-8'); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Programa <span class="text-gold">*</span></label>
              <select class="form-control dash-input" id="up-programa-curso" name="codigo_programa_up" onchange="filtrarCursosAsignacion(this.value, 'up-curso-especifico', true)" disabled required>
                <option value="">Seleccione primero el motor...</option>
              </select>
            </div>
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Curso <span class="text-gold">*</span></label>
              <select class="form-control dash-input" id="up-curso-especifico" name="codigo_curso_up" disabled required>
                <option value="">Seleccione primero el programa...</option>
              </select>
            </div>
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Fecha de registro <span class="text-gold">*</span></label>
              <input class="form-control dash-input" type="date" name="fecha_registro_up" id="up-fecha-registro-curso" required>
            </div>
            <div class="col-md-8 form-group">
              <label class="font-weight-bold text-dark">Observación</label>
              <input class="form-control dash-input" type="text" name="observacion_up" id="up-observacion-curso" maxlength="255">
            </div>
            <div class="col-md-12 form-group mb-0">
              <label class="font-weight-bold text-dark">Estado de la asignación</label>
              <select class="form-control dash-input" name="estado_asig_up" id="up-estado-asig-curso">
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

<script>
const programasAsignacion = <?php echo json_encode($programas, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;
const cursosAsignacion = <?php echo json_encode($cursos, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;
const motoresAsignacion = <?php echo json_encode($motores, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;

function filtrarProgramasAsignacion(motorId, programaSelectId, cursoSelectId, permitirInactivos = false, programaSeleccionado = '') {
  const programaSelect = document.getElementById(programaSelectId);
  const cursoSelect = document.getElementById(cursoSelectId);
  programaSelect.innerHTML = '<option value="">— Seleccione programa —</option>';
  cursoSelect.innerHTML = '<option value="">Seleccione primero el programa...</option>';
  cursoSelect.disabled = true;

  const motor = motoresAsignacion.find(item => String(item.codigo_motor) === String(motorId));
  const programas = programasAsignacion.filter(item =>
    String(item.codigo_motor_asociado) === String(motorId)
    && (permitirInactivos || (motor && motor.estado === 'Activo' && item.estado === 'Activo'))
  );
  programas.forEach(item => {
    const option = document.createElement('option');
    option.value = item.codigo_programa;
    option.textContent = item.nombre_programa + (item.estado === 'Activo' ? '' : ' (Inactivo)');
    option.selected = String(item.codigo_programa) === String(programaSeleccionado);
    programaSelect.appendChild(option);
  });
  programaSelect.disabled = programas.length === 0;
  if (programaSeleccionado && !programaSelect.disabled) {
    filtrarCursosAsignacion(programaSeleccionado, cursoSelectId, permitirInactivos);
  }
}

function filtrarCursosAsignacion(programaId, cursoSelectId, permitirInactivos = false, cursoSeleccionado = '') {
  const cursoSelect = document.getElementById(cursoSelectId);
  cursoSelect.innerHTML = '<option value="">— Seleccione curso —</option>';
  const programa = programasAsignacion.find(item => String(item.codigo_programa) === String(programaId));
  const motor = programa && motoresAsignacion.find(item => String(item.codigo_motor) === String(programa.codigo_motor_asociado));
  const cursos = cursosAsignacion.filter(item =>
    String(item.codigo_programa) === String(programaId)
    && (permitirInactivos || (item.estado === 'Activo' && programa && programa.estado === 'Activo' && motor && motor.estado === 'Activo'))
  );
  cursos.forEach(item => {
    const option = document.createElement('option');
    option.value = item.codigo_curso;
    option.textContent = item.nombre_curso + ' (Sección ' + (item.seccion || 'Única') + ')' + (item.estado === 'Activo' ? '' : ' (Inactivo)');
    option.selected = String(item.codigo_curso) === String(cursoSeleccionado);
    cursoSelect.appendChild(option);
  });
  cursoSelect.disabled = cursos.length === 0;
}

function editarAsignacionCurso(boton) {
  const cedula = boton.dataset.cedula || '';
  const profesorOption = Array.from(document.querySelectorAll('#form-profesor-curso select[name="cedula_profesor"] option'))
    .find(option => option.value === cedula);
  document.getElementById('up-id-asignacion-curso').value = boton.dataset.id || '';
  document.getElementById('up-cedula-profesor-curso').value = cedula;
  document.getElementById('up-nombre-profesor-curso').value = profesorOption ? profesorOption.textContent.trim() : cedula;
  document.getElementById('up-fecha-registro-curso').value = boton.dataset.fecha || '';
  document.getElementById('up-observacion-curso').value = boton.dataset.observacion || '';
  document.getElementById('up-estado-asig-curso').value = boton.dataset.estado || 'Activo';
  document.getElementById('up-motor-curso').value = boton.dataset.motor || '';
  filtrarProgramasAsignacion(boton.dataset.motor || '', 'up-programa-curso', 'up-curso-especifico', true, boton.dataset.programa || '');
  document.getElementById('up-curso-especifico').value = boton.dataset.curso || '';
}

function filtrarAsignacionesCurso() {
  const consulta = (document.getElementById('buscar-profesor-curso').value || '').toLowerCase().trim();
  document.querySelectorAll('#tbody-profesor-curso tr').forEach(fila => {
    fila.style.display = fila.textContent.toLowerCase().includes(consulta) ? '' : 'none';
  });
}

document.getElementById('form-profesor-curso')?.addEventListener('reset', function () {
  setTimeout(function () {
    const programa = document.getElementById('asig-programa');
    const curso = document.getElementById('asig-curso');
    programa.innerHTML = '<option value="">Seleccione primero el motor...</option>';
    programa.disabled = true;
    curso.innerHTML = '<option value="">Seleccione primero el programa...</option>';
    curso.disabled = true;
  }, 0);
});

window.addEventListener('formdraft:restored', function (event) {
  if (!event.detail || event.detail.source !== 'profesor-curso') return;
  const values = event.detail.values;
  const motorId = values.codigo_motor || '';
  const programaId = values.codigo_programa || '';
  const cursoId = values.codigo_curso || '';
  document.getElementById('asig-motor').value = motorId;
  filtrarProgramasAsignacion(motorId, 'asig-programa', 'asig-curso', false, programaId);
  filtrarCursosAsignacion(programaId, 'asig-curso', false, cursoId);
});
</script>
