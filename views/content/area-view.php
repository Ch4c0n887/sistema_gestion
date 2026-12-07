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

  $motores_activos_area = [];
  $programas_activos_area = [];
  $cursos_activos_area = [];
  $areas_formacion_bd  = [];

  if (class_exists('puenteSqlHelper')) {
      $ins_ha = new puenteSqlHelper();
      $motores_activos_area = $ins_ha->consultar("
          SELECT codigo_motor, codigo, nombre
          FROM motor_asociado
          WHERE estado = 'Activo'
          ORDER BY nombre ASC
      ")->fetchAll(PDO::FETCH_ASSOC);
      $programas_activos_area = $ins_ha->consultar("
          SELECT codigo_programa, nombre_programa, codigo_motor_asociado
          FROM programa
          WHERE estado = 'Activo'
          ORDER BY nombre_programa ASC
      ")->fetchAll(PDO::FETCH_ASSOC);
      $cursos_activos_area = $ins_ha->consultar("
          SELECT c.codigo_curso, c.codigo, c.nombre_curso, c.codigo_programa,
                 p.codigo_motor_asociado
          FROM cursos c
          INNER JOIN programa p ON p.codigo_programa = c.codigo_programa
          INNER JOIN motor_asociado m ON m.codigo_motor = p.codigo_motor_asociado
          WHERE c.estado = 'Activo' AND p.estado = 'Activo' AND m.estado = 'Activo'
          ORDER BY c.nombre_curso ASC
      ")->fetchAll(PDO::FETCH_ASSOC);
      $areas_formacion_bd = $ins_ha->consultar("
          SELECT a.*, c.nombre_curso, c.codigo_curso, p.nombre_programa,
                 p.codigo_programa, m.nombre AS nombre_motor, m.codigo_motor
          FROM area_de_formacion a
          LEFT JOIN cursos c ON a.codigo_curso = c.codigo_curso
          LEFT JOIN programa p ON c.codigo_programa = p.codigo_programa
          LEFT JOIN motor_asociado m ON p.codigo_motor_asociado = m.codigo_motor
          ORDER BY a.codigo_area_formacion DESC
      ")->fetchAll(PDO::FETCH_ASSOC);
  }
?>

<div class="main-panel w-100">
  <div class="content-wrapper w-100 px-4 py-4 dash-wrapper">

    <!-- HEADER -->
    <div class="welcome-banner p-3 px-4 mb-4 shadow-sm">
      <div class="d-flex align-items-center">
        <span class="welcome-icon mr-3 shadow-sm">
          <i class="mdi mdi-bookshelf"></i>
        </span>
        <div>
          <h4 class="mb-0 font-weight-bold text-dark">Gestión de Áreas de Formación</h4>
          <p class="text-muted mb-0 welcome-subtitle">Definición, registro y control de disponibilidad de las áreas académicas</p>
        </div>
      </div>
    </div>

    <div class="dash-card mb-4">
      <!-- TABS: 1° Registrar Área, 2° Ver Áreas -->
      <div class="px-4 pt-2 dash-tabs-header">
        <ul class="nav nav-tabs dash-tabs mb-0" id="areaTabs" role="tablist">
          <li class="nav-item">
            <a class="nav-link active font-weight-bold mr-2" data-toggle="tab" href="#tab-registro" role="tab">
              <i class="mdi mdi-plus-circle mr-1"></i> Registrar Área
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link font-weight-bold" data-toggle="tab" href="#tab-lista" role="tab">
              <i class="mdi mdi-format-list-bulleted mr-1"></i> Ver Áreas de Formación
            </a>
          </li>
        </ul>
      </div>

      <div class="tab-content dash-tab-content">
        
        <!-- TAB 1: REGISTRO (Campos limitados) -->
        <div class="tab-pane fade show active" id="tab-registro" role="tabpanel">
          <form action="<?php echo APP_URL; ?>router/requestArea.php" method="POST" class="FormularioAjax dash-form w-100" data-form="save" autocomplete="off">
            <input type="hidden" name="guardarArea" value="1">
            <div class="card dash-subcard shadow-none w-100 mb-4">
              <div class="card-header dash-subcard-header">
                <h6 class="text-dark font-weight-bold mb-0"><i class="mdi mdi-bookshelf text-warning mr-2"></i>Configurar Nueva Área de Formación</h6>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-3 mb-3">
                    <label class="font-weight-bold text-dark">Código <span class="text-gold">*</span></label>
                    <input type="text" class="form-control dash-input" name="codigo" maxlength="15" placeholder="Ej: AR-AGRO" required>
                  </div>
                  <div class="col-md-5 mb-3">
                    <label class="font-weight-bold text-dark">Nombre del Área <span class="text-gold">*</span></label>
                    <input type="text" class="form-control dash-input" name="nombre_area" maxlength="65" placeholder="Ej: Producción Agrícola" required>
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="font-weight-bold text-dark">Motor <span class="text-gold">*</span></label>
                    <select class="form-control dash-input" name="codigo_motor" id="area-motor" required onchange="filtrarProgramasArea()">
                      <option value="">— Seleccione Motor —</option>
                      <?php foreach ($motores_activos_area as $motor): ?>
                        <option value="<?php echo (int)$motor['codigo_motor']; ?>">
                          <?php echo htmlspecialchars($motor['nombre'], ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="font-weight-bold text-dark">Programa <span class="text-gold">*</span></label>
                    <select class="form-control dash-input" name="codigo_programa" id="area-programa" required disabled onchange="filtrarCursosArea()">
                      <option value="">— Seleccione primero un Motor —</option>
                    </select>
                  </div>
                  <div class="col-md-4 mb-3">
                    <label class="font-weight-bold text-dark">Curso <span class="text-gold">*</span></label>
                    <select class="form-control dash-input" name="codigo_curso" id="area-curso" required disabled>
                      <option value="">— Seleccione primero un Programa —</option>
                    </select>
                  </div>
                  <div class="col-md-6 mb-3 mb-md-0">
                    <label class="font-weight-bold text-dark">Descripción <span class="text-gold">*</span></label>
                    <input type="text" class="form-control dash-input" name="descripcion" maxlength="160" placeholder="Alcances del área (máx. 160 caracteres)..." required>
                  </div>
                  <div class="col-md-3 mb-3 mb-md-0">
                    <label class="font-weight-bold text-dark">Estado Inicial</label>
                    <select class="form-control dash-input" name="estado">
                      <option value="Activo">Activo</option>
                      <option value="Inactivo">Inactivo</option>
                    </select>
                  </div>
                  <div class="col-md-3">
                    <label class="font-weight-bold text-dark">Fecha Registro</label>
                    <input type="date" class="form-control dash-input" name="fecha_registro" value="<?php echo date('Y-m-d'); ?>" required>
                  </div>
                </div>
              </div>
            </div>
            <div class="d-flex justify-content-start">
              <button type="submit" class="btn btn-dash-primary mr-3 px-4"><i class="mdi mdi-content-save mr-1"></i> Guardar Área</button>
              <button type="reset" class="btn btn-dash-light px-4"><i class="mdi mdi-refresh mr-1"></i> Limpiar</button>
            </div>
          </form>
        </div>

        <!-- TAB 2: LISTA -->
        <div class="tab-pane fade" id="tab-lista" role="tabpanel">
          <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap">
            <h5 class="font-weight-bold mb-2 mb-md-0 text-dark">Áreas de Formación Registradas</h5>
            <span class="badge dash-badge-pill"><?php echo count($areas_formacion_bd); ?> áreas</span>
          </div>

          <div class="mb-4">
            <div class="search-box-dash">
              <i class="mdi mdi-magnify"></i>
              <input type="text" class="form-control" id="buscar-area" placeholder="Buscar área, motor, programa o curso..." oninput="filtrarAreasTabla()">
            </div>
          </div>
          
          <div class="table-responsive w-100">
            <table class="table table-hover table-bordered dash-table align-middle w-100">
              <thead>
                <tr>
                  <th>Código</th>
                  <th>Nombre de Área</th>
                  <th>Motor</th>
                  <th>Programa</th>
                  <th>Curso</th>
                  <th>Descripción</th>
                  <th class="text-center">Estado</th>
                  <th class="text-center">Acciones</th>
                </tr>
              </thead>
              <tbody id="tbody-areas">
                <?php if (!empty($areas_formacion_bd)): ?>
                  <?php foreach ($areas_formacion_bd as $area):
                    $esAct  = (($area['estado'] ?? 'Activo') === 'Activo');
                    $idAr   = (int)$area['codigo_area_formacion'];
                    $codAr  = htmlspecialchars($area['codigo'] ?? ('AR-' . $idAr), ENT_QUOTES, 'UTF-8');
                    $nomAr  = htmlspecialchars($area['nombre_area'] ?? '', ENT_QUOTES, 'UTF-8');
                    $desAr  = htmlspecialchars($area['descripcion'] ?? '', ENT_QUOTES, 'UTF-8');
                    $motorId = (int)($area['codigo_motor'] ?? 0);
                    $motorNom = htmlspecialchars($area['nombre_motor'] ?? '—', ENT_QUOTES, 'UTF-8');
                    $programaId = (int)($area['codigo_programa'] ?? 0);
                    $programaNom = htmlspecialchars($area['nombre_programa'] ?? '—', ENT_QUOTES, 'UTF-8');
                    $curId  = (int)($area['codigo_curso'] ?? 0);
                    $curNom = htmlspecialchars($area['nombre_curso'] ?? '—', ENT_QUOTES, 'UTF-8');
                    $estAr  = htmlspecialchars($area['estado'] ?? 'Activo', ENT_QUOTES, 'UTF-8');
                  ?>
                    <tr>
                      <td><span class="badge badge-light border text-dark font-weight-bold"><?php echo $codAr; ?></span></td>
                      <td class="font-weight-bold text-dark"><?php echo $nomAr; ?></td>
                      <td><?php echo $motorNom; ?></td>
                      <td><?php echo $programaNom; ?></td>
                      <td><?php echo $curNom; ?></td>
                      <td><small class="text-muted"><?php echo $desAr; ?></small></td>
                      <td class="text-center">
                        <span class="badge <?php echo $esAct ? 'bg-success' : 'bg-secondary'; ?> text-white px-2 py-1"><?php echo $estAr; ?></span>
                      </td>
                      <td class="text-center">
                        <div class="acciones-grupo">
                          <button type="button" class="btn btn-accion-ver"
                                  data-codigo="<?php echo $codAr; ?>"
                                  data-nombre="<?php echo $nomAr; ?>"
                                  data-motor="<?php echo $motorNom; ?>"
                                  data-programa="<?php echo $programaNom; ?>"
                                  data-curso="<?php echo $curNom; ?>"
                                  data-desc="<?php echo $desAr; ?>"
                                  data-estado="<?php echo $estAr; ?>"
                                  data-toggle="modal" data-target="#ModalConsultaArea"
                                  onclick="verAreaModal(this)" title="Visualizar"><i class="mdi mdi-eye"></i></button>
                          <button type="button" class="btn btn-accion-editar"
                                  data-id="<?php echo $idAr; ?>"
                                  data-codigo="<?php echo $codAr; ?>"
                                  data-nombre="<?php echo $nomAr; ?>"
                                  data-motorid="<?php echo $motorId; ?>"
                                  data-programaid="<?php echo $programaId; ?>"
                                  data-cursoid="<?php echo $curId; ?>"
                                  data-desc="<?php echo $desAr; ?>"
                                  data-estado="<?php echo $estAr; ?>"
                                  data-toggle="modal" data-target="#ModalModificarArea"
                                  onclick="editarAreaModal(this)" title="Modificar"><i class="mdi mdi-pencil"></i></button>
                          <form class="FormularioAjax d-inline" action="<?php echo APP_URL; ?>router/requestArea.php" method="POST" data-form="update">
                            <input type="hidden" name="cambiarEstadoArea" value="1">
                            <input type="hidden" name="codigo_area_status" value="<?php echo $idAr; ?>">
                            <input type="hidden" name="estado_actual" value="<?php echo $estAr; ?>">
                            <button type="submit" class="btn btn-accion-estado <?php echo $esAct ? 'btn-accion-activo' : 'btn-accion-inactivo'; ?>" title="Habilitar / Inhabilitar">
                              <i class="mdi mdi-<?php echo $esAct ? 'toggle-switch' : 'toggle-switch-off'; ?>"></i>
                            </button>
                          </form>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr><td colspan="8" class="text-center text-muted py-4">No hay áreas de formación registradas</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

      </div>
    </div>

  </div>
</div>

<!-- Modal Modificar Área -->
<div class="modal fade dash-modal" id="ModalModificarArea" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-pencil text-warning mr-1"></i> Modificar Área de Formación</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <form class="FormularioAjax dash-form" method="POST" action="<?php echo APP_URL; ?>router/requestArea.php" data-form="update">
        <div class="modal-body">
          <input type="hidden" name="actualizarArea" value="1">
          <input type="hidden" name="codigo_area_formacion_up" id="up-id_area">
          <div class="row">
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Código <span class="text-gold">*</span></label>
              <input class="form-control dash-input" name="codigo_up" id="up-area-codigo" maxlength="15" type="text" required>
            </div>
            <div class="col-md-8 form-group">
              <label class="font-weight-bold text-dark">Nombre del Área <span class="text-gold">*</span></label>
              <input class="form-control dash-input" name="nombre_area_up" id="up-area-nombre" maxlength="65" type="text" required>
            </div>
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Motor <span class="text-gold">*</span></label>
              <select class="form-control dash-input" name="codigo_motor_up" id="up-area-motor" required onchange="filtrarProgramasArea('up-area-motor', 'up-area-programa', 'up-area-curso')">
                <option value="">— Seleccione Motor —</option>
                <?php foreach ($motores_activos_area as $motor): ?>
                  <option value="<?php echo (int)$motor['codigo_motor']; ?>"><?php echo htmlspecialchars($motor['nombre'], ENT_QUOTES, 'UTF-8'); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Programa <span class="text-gold">*</span></label>
              <select class="form-control dash-input" name="codigo_programa_up" id="up-area-programa" required disabled onchange="filtrarCursosArea('up-area-programa', 'up-area-curso')">
                <option value="">— Seleccione primero un Motor —</option>
              </select>
            </div>
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Curso <span class="text-gold">*</span></label>
              <select class="form-control dash-input" name="codigo_curso_up" id="up-area-curso" required disabled>
                <option value="">— Seleccione primero un Programa —</option>
              </select>
            </div>
            <div class="col-md-6 form-group">
              <label class="font-weight-bold text-dark">Estado</label>
              <select class="form-control dash-input" name="estado_up" id="up-area-estado">
                <option value="Activo">Activo</option>
                <option value="Inactivo">Inactivo</option>
              </select>
            </div>
            <div class="col-md-12 form-group mb-0">
              <label class="font-weight-bold text-dark">Descripción</label>
              <input class="form-control dash-input" name="descripcion_up" id="up-area-descripcion" maxlength="160" type="text">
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

<!-- Modal Consulta Área -->
<div class="modal fade dash-modal" id="ModalConsultaArea" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-eye text-warning mr-1"></i> Consultar Área de Formación</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body p-4">
        <div class="mb-3"><strong>Código:</strong> <br><span id="ca-codigo" class="text-muted"></span></div>
        <div class="mb-3"><strong>Nombre del Área:</strong> <br><span id="ca-nombre" class="text-muted"></span></div>
        <div class="mb-3"><strong>Motor:</strong> <br><span id="ca-motor" class="text-muted"></span></div>
        <div class="mb-3"><strong>Programa:</strong> <br><span id="ca-programa" class="text-muted"></span></div>
        <div class="mb-3"><strong>Curso:</strong> <br><span id="ca-curso" class="text-muted"></span></div>
        <div class="mb-3"><strong>Descripción:</strong> <br><span id="ca-descripcion" class="text-muted"></span></div>
        <div class="mb-0"><strong>Estado:</strong> <br><span id="ca-estado" class="text-muted"></span></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-dash-light" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<script>
const programasArea = <?php echo json_encode($programas_activos_area, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;
const cursosArea = <?php echo json_encode($cursos_activos_area, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;

function resetSelect(select, placeholder) {
  if (!select) return;
  select.innerHTML = '';
  const option = document.createElement('option');
  option.value = '';
  option.textContent = placeholder;
  select.appendChild(option);
  select.disabled = true;
}

function filtrarProgramasArea(motorId = 'area-motor', programaId = 'area-programa', cursoId = 'area-curso', programaPreseleccionado = null, cursoPreseleccionado = null) {
  const motor = document.getElementById(motorId);
  const programa = document.getElementById(programaId);
  const curso = document.getElementById(cursoId);
  if (!motor || !programa || !curso) return;

  resetSelect(programa, '— Seleccione Programa —');
  resetSelect(curso, '— Seleccione primero un Programa —');
  if (!motor.value) return;

  programasArea
    .filter(item => String(item.codigo_motor_asociado) === String(motor.value))
    .forEach(item => {
      const option = document.createElement('option');
      option.value = item.codigo_programa;
      option.textContent = item.nombre_programa;
      programa.appendChild(option);
    });
  programa.disabled = false;

  if (programaPreseleccionado) {
    programa.value = String(programaPreseleccionado);
    filtrarCursosArea(programaId, cursoId, cursoPreseleccionado);
  }
}

function filtrarCursosArea(programaId = 'area-programa', cursoId = 'area-curso', cursoPreseleccionado = null) {
  const programa = document.getElementById(programaId);
  const curso = document.getElementById(cursoId);
  if (!programa || !curso) return;

  resetSelect(curso, '— Seleccione Curso —');
  if (!programa.value) return;

  cursosArea
    .filter(item => String(item.codigo_programa) === String(programa.value))
    .forEach(item => {
      const option = document.createElement('option');
      option.value = item.codigo_curso;
      option.textContent = item.nombre_curso;
      curso.appendChild(option);
    });
  curso.disabled = false;
  if (cursoPreseleccionado) curso.value = String(cursoPreseleccionado);
}

function editarAreaModal(b) {
  document.getElementById('up-id_area').value          = b.getAttribute('data-id') || '';
  document.getElementById('up-area-codigo').value      = b.getAttribute('data-codigo') || '';
  document.getElementById('up-area-nombre').value      = b.getAttribute('data-nombre') || '';
  document.getElementById('up-area-descripcion').value = b.getAttribute('data-desc') || '';
  document.getElementById('up-area-estado').value      = b.getAttribute('data-estado') || 'Activo';
  document.getElementById('up-area-motor').value       = b.getAttribute('data-motorid') || '';
  filtrarProgramasArea(
    'up-area-motor',
    'up-area-programa',
    'up-area-curso',
    b.getAttribute('data-programaid'),
    b.getAttribute('data-cursoid')
  );
}
function verAreaModal(b) {
  document.getElementById('ca-codigo').textContent      = b.getAttribute('data-codigo') || 'N/A';
  document.getElementById('ca-nombre').textContent      = b.getAttribute('data-nombre') || 'N/A';
  document.getElementById('ca-motor').textContent       = b.getAttribute('data-motor') || 'N/A';
  document.getElementById('ca-programa').textContent    = b.getAttribute('data-programa') || 'N/A';
  document.getElementById('ca-curso').textContent       = b.getAttribute('data-curso') || 'N/A';
  document.getElementById('ca-descripcion').textContent = b.getAttribute('data-desc') || 'N/A';
  document.getElementById('ca-estado').textContent      = b.getAttribute('data-estado') || 'N/A';
}
function filtrarAreasTabla() {
  const q = (document.getElementById('buscar-area')?.value || '').toLowerCase().trim();
  document.querySelectorAll('#tbody-areas tr').forEach(tr => {
    if (tr.cells.length <= 1) return;
    tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
  });
}
</script>