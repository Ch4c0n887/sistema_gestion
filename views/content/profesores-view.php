
<?php
if (!class_exists('mainModel')) {
    require_once __DIR__ . '/../../models/mainModel.php';
}
require_once __DIR__ . '/../../models/profesorModel.php';
profesorModel::asegurar_estructura_profesor();

if (!class_exists('puenteSqlHelper')) {
    class puenteSqlHelper extends mainModel {
        public function consultar($sql) {
            return self::ejecutar_consulta_simple($sql);
        }
    }
}

$consultaProfesores = new puenteSqlHelper();
$profesoresActivos = $consultaProfesores->consultar("
    SELECT p.cedula, p.nombre_profesor, p.apellidos, p.lugar_nacimiento,
           p.direccion_habitacion, p.telefono, p.correo_electronico,
           e.descripcion AS nombre_especialidad, a.nombre_area,
           c.nombre_curso, pr.nombre_programa, m.nombre AS nombre_motor
    FROM profesor p
    LEFT JOIN especialidad e ON e.codigo_especialidad = p.codigo_especialidad
    LEFT JOIN area_de_formacion a ON a.codigo_area_formacion = p.codigo_area_formacion
    LEFT JOIN cursos c ON c.codigo_curso = a.codigo_curso
    LEFT JOIN programa pr ON pr.codigo_programa = c.codigo_programa
    LEFT JOIN motor_asociado m ON m.codigo_motor = pr.codigo_motor_asociado
    WHERE p.estado = 'Activo'
    ORDER BY c.nombre_curso ASC, p.apellidos ASC, p.nombre_profesor ASC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="main-panel w-100">
  <div class="content-wrapper w-100 px-4 py-4 dash-wrapper">
    <div class="welcome-banner p-3 px-4 mb-4 shadow-sm">
      <div class="d-flex align-items-center">
        <span class="welcome-icon mr-3 shadow-sm"><i class="mdi mdi-account-multiple"></i></span>
        <div>
          <h4 class="mb-0 font-weight-bold text-dark">Visualización del Personal Docente</h4>
          <p class="text-muted mb-0 welcome-subtitle">Profesores activos organizados por motor, programa y curso</p>
        </div>
      </div>
    </div>

    <div class="dash-card p-4">
      <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap">
        <h5 class="font-weight-bold mb-2 mb-md-0 text-dark">Profesores Registrados</h5>
        <span class="badge dash-badge-pill"><?php echo count($profesoresActivos); ?> profesores activos</span>
      </div>
      <div class="search-box-dash mb-4">
        <i class="mdi mdi-magnify"></i>
        <input type="text" class="form-control" id="buscar-profesor-curso" placeholder="Buscar por cédula, nombre, especialidad o curso..." oninput="filtrarProfesorCurso()">
      </div>
      <div class="table-responsive">
        <table class="table table-hover table-bordered dash-table align-middle w-100">
          <thead>
            <tr>
              <th>Cédula</th>
              <th>Nombres y Apellidos</th>
              <th>Especialidad</th>
              <th>Motor / Programa / Curso</th>
              <th>Correo</th>
              <th>Teléfono</th>
              <th class="text-center">Acción</th>
            </tr>
          </thead>
          <tbody id="tbody-profesores-curso">
            <?php if ($profesoresActivos): ?>
              <?php foreach ($profesoresActivos as $profesor):
                $cedula = htmlspecialchars($profesor['cedula'] ?? '', ENT_QUOTES, 'UTF-8');
                $nombre = htmlspecialchars(trim(($profesor['nombre_profesor'] ?? '') . ' ' . ($profesor['apellidos'] ?? '')), ENT_QUOTES, 'UTF-8');
                $especialidad = htmlspecialchars($profesor['nombre_especialidad'] ?? 'Sin especialidad', ENT_QUOTES, 'UTF-8');
                $motor = htmlspecialchars($profesor['nombre_motor'] ?? 'Sin motor asignado', ENT_QUOTES, 'UTF-8');
                $programa = htmlspecialchars($profesor['nombre_programa'] ?? 'Sin programa asignado', ENT_QUOTES, 'UTF-8');
                $curso = htmlspecialchars($profesor['nombre_curso'] ?? 'Sin curso asignado', ENT_QUOTES, 'UTF-8');
                $area = htmlspecialchars($profesor['nombre_area'] ?? 'Sin área asignada', ENT_QUOTES, 'UTF-8');
                $correo = htmlspecialchars($profesor['correo_electronico'] ?? '—', ENT_QUOTES, 'UTF-8');
                $telefono = htmlspecialchars($profesor['telefono'] ?? '—', ENT_QUOTES, 'UTF-8');
                $lugar = htmlspecialchars($profesor['lugar_nacimiento'] ?? '—', ENT_QUOTES, 'UTF-8');
                $direccion = htmlspecialchars($profesor['direccion_habitacion'] ?? '—', ENT_QUOTES, 'UTF-8');
              ?>
                <tr>
                  <td class="font-weight-bold"><?php echo $cedula; ?></td>
                  <td><?php echo $nombre; ?></td>
                  <td><?php echo $especialidad; ?></td>
                  <td>
                    <small class="d-block"><?php echo $motor; ?></small>
                    <small class="d-block"><?php echo $programa; ?></small>
                    <strong><?php echo $curso; ?></strong>
                    <small class="d-block text-muted"><?php echo $area; ?></small>
                  </td>
                  <td><?php echo $correo; ?></td>
                  <td><?php echo $telefono; ?></td>
                  <td class="text-center">
                    <button type="button" class="btn btn-accion-ver"
                      data-cedula="<?php echo $cedula; ?>"
                      data-nombre="<?php echo $nombre; ?>"
                      data-especialidad="<?php echo $especialidad; ?>"
                      data-motor="<?php echo $motor; ?>"
                      data-programa="<?php echo $programa; ?>"
                      data-curso="<?php echo $curso; ?>"
                      data-area="<?php echo $area; ?>"
                      data-correo="<?php echo $correo; ?>"
                      data-telefono="<?php echo $telefono; ?>"
                      data-lugar="<?php echo $lugar; ?>"
                      data-direccion="<?php echo $direccion; ?>"
                      data-toggle="modal" data-target="#ModalConsultaProfesorCurso"
                      onclick="verProfesorCurso(this)" title="Visualizar">
                      <i class="mdi mdi-eye"></i>
                    </button>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="7" class="text-center text-muted py-4">No hay profesores activos registrados.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<div class="modal fade dash-modal" id="ModalConsultaProfesorCurso" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-eye text-warning mr-1"></i> Datos del Profesor</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-4 mb-3"><strong>Cédula</strong><div id="pc-cedula"></div></div>
          <div class="col-md-8 mb-3"><strong>Nombre completo</strong><div id="pc-nombre"></div></div>
          <div class="col-md-6 mb-3"><strong>Especialidad</strong><div id="pc-especialidad"></div></div>
          <div class="col-md-6 mb-3"><strong>Área de formación</strong><div id="pc-area"></div></div>
          <div class="col-md-4 mb-3"><strong>Motor</strong><div id="pc-motor"></div></div>
          <div class="col-md-4 mb-3"><strong>Programa</strong><div id="pc-programa"></div></div>
          <div class="col-md-4 mb-3"><strong>Curso</strong><div id="pc-curso"></div></div>
          <div class="col-md-6 mb-3"><strong>Correo</strong><div id="pc-correo"></div></div>
          <div class="col-md-6 mb-3"><strong>Teléfono</strong><div id="pc-telefono"></div></div>
          <div class="col-md-6 mb-3"><strong>Lugar de nacimiento</strong><div id="pc-lugar"></div></div>
          <div class="col-md-6 mb-3"><strong>Dirección de habitación</strong><div id="pc-direccion"></div></div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-dash-light" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<script>
function verProfesorCurso(boton) {
  const campos = {
    'pc-cedula': 'cedula',
    'pc-nombre': 'nombre',
    'pc-especialidad': 'especialidad',
    'pc-area': 'area',
    'pc-motor': 'motor',
    'pc-programa': 'programa',
    'pc-curso': 'curso',
    'pc-correo': 'correo',
    'pc-telefono': 'telefono',
    'pc-lugar': 'lugar',
    'pc-direccion': 'direccion'
  };
  Object.keys(campos).forEach(id => {
    document.getElementById(id).textContent = boton.getAttribute('data-' + campos[id]) || '—';
  });
}

function filtrarProfesorCurso() {
  const consulta = (document.getElementById('buscar-profesor-curso').value || '').toLowerCase().trim();
  document.querySelectorAll('#tbody-profesores-curso tr').forEach(fila => {
    fila.style.display = fila.textContent.toLowerCase().includes(consulta) ? '' : 'none';
  });
}
</script>
