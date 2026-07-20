<?php
// Simulación de procesamiento de datos
$motores_maestros = [
    ['id' => 1, 'nombre' => 'Motor Agroalimentario'],
    ['id' => 3, 'nombre' => 'Motor Telecomunicaciones e Informática']
];

$cursos_perfiles = [
    [
        'id' => 1,
        'codigo' => 'CUR-PANA',
        'nombre' => 'Panadería Artesanal',
        'programa' => 'Procesamiento de Alimentos',
        'duracion' => '40h',
        'modalidad' => 'Presencial',
        'turno' => 'Mañana',
        'cupo' => 25,
        'estado' => 'Activo'
    ],
    [
        'id' => 2,
        'codigo' => 'CUR-BASE',
        'nombre' => 'Diseño de Bases de Datos SQL',
        'programa' => 'Desarrollo de Aplicaciones Web',
        'duracion' => '48h',
        'modalidad' => 'Semipresencial',
        'turno' => 'Noche',
        'cupo' => 30,
        'estado' => 'Activo'
    ]
];

$mensaje_curso = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'guardar_curso') {
    $mensaje_curso = "Curso / Perfil de Egreso registrado y enlazado a la jerarquía de forma correcta.";
}
?>

<div class="main-panel w-100">
  <div class="content-wrapper w-100 px-4 py-4" style="background-color: #FAF7EE; min-height: 100vh;">
    
    <!-- Encabezado -->
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
      <div>
        <h3 class="page-title font-weight-bold text-dark mb-1">
          <span class="page-title-icon bg-warning text-white mr-2 shadow-sm" style="width:36px;height:36px;display:inline-flex;align-items:center;justify-content:center;border-radius:4px;">
            <i class="mdi mdi-school"></i>
          </span>
          Gestión de Cursos (Perfiles de Egreso)
        </h3>
        <p class="text-muted mb-0 ml-5">Especializaciones finales del flujo formativo vinculadas a los programas</p>
      </div>
    </div>

    <!-- Alerta de éxito -->
    <?php if (!empty($mensaje_curso)): ?>
      <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-left: 5px solid #28a745; background-color: #fff;">
        <i class="mdi mdi-check-circle mr-2 text-success"></i>
        <strong>¡Éxito!</strong> <?php echo $mensaje_curso; ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    <?php endif; ?>

    <!-- Pestañas de navegación -->
    <ul class="nav nav-tabs nav-tabs-custom border-bottom-0" id="curso-tabs" role="tablist">
      <li class="nav-item">
        <a class="nav-link active font-weight-bold" id="tab-nuevo-curso-tab" data-toggle="tab" href="#tab-nuevo-curso" role="tab" style="color: #d19a22;">
          <i class="mdi mdi-plus-circle"></i> Agregar Curso
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link text-muted font-weight-bold" id="tab-lista-curso-tab" data-toggle="tab" href="#tab-lista-curso" role="tab">
          <i class="mdi mdi-format-list-bulleted"></i> Cursos Registrados
        </a>
      </li>
    </ul>

    <!-- Contenedor principal de pestañas -->
    <div class="tab-content bg-white shadow-sm mb-4 p-4" id="curso-tabsContent" style="border: 1px solid #dee2e6; border-top: none;">
      
      <!-- Pestaña: Formulario Nuevo Curso -->
      <div class="tab-pane fade show active" id="tab-nuevo-curso" role="tabpanel">
        <form id="form-curso" method="POST" action="" class="w-100">
          <input type="hidden" name="action" value="guardar_curso">

          <div class="card border mb-4 shadow-none w-100">
            <div class="card-header bg-white border-bottom py-3">
              <h6 class="text-dark font-weight-bold mb-0">
                <i class="mdi mdi-card-text-outline mr-2"></i>Datos del Curso / Perfil
              </h6>
            </div>
            
            <div class="card-body">
              
              <!-- Caja resaltada para selección de jerarquía -->
              <div class="row bg-light p-3 mb-4 mx-0 rounded border">
                <div class="col-md-6 form-group mb-0">
                  <label for="c-motor" class="font-weight-bold text-dark">1. Seleccione Motor <span style="color: #d19a22;">*</span></label>
                  <select class="form-control bg-white" id="c-motor" name="id_motor" required>
                    <option value="">Seleccione Motor...</option>
                    <?php foreach ($motores_maestros as $mm): ?>
                      <option value="<?php echo $mm['id']; ?>"><?php echo $mm['nombre']; ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="col-md-6 form-group mb-0">
                  <label for="c-programa" class="font-weight-bold text-dark">2. Programa Vinculado <span style="color: #d19a22;">*</span></label>
                  <select class="form-control bg-white" id="c-programa" name="id_programa" disabled required>
                    <option value="">Seleccione primero el motor...</option>
                  </select>
                </div>
              </div>

              <!-- Resto de los campos -->
              <div class="row">
                <div class="col-md-4 form-group">
                  <label for="c-codigo" class="font-weight-bold text-dark">Código Curso <span style="color: #d19a22;">*</span></label>
                  <input type="text" class="form-control bg-white" id="c-codigo" name="codigo_curso" placeholder="CUR-XXXX" required>
                </div>
                
                <div class="col-md-8 form-group">
                  <label for="c-nombre" class="font-weight-bold text-dark">Nombre del Curso <span style="color: #d19a22;">*</span></label>
                  <input type="text" class="form-control bg-white" id="c-nombre" name="nombre_curso" placeholder="Ej: Mecanografía Digital" required>
                </div>
              </div>

              <div class="row">
                <div class="col-md-4 form-group">
                  <label for="c-duracion" class="font-weight-bold text-dark">Duración <span style="color: #d19a22;">*</span></label>
                  <input type="text" class="form-control bg-white" id="c-duracion" name="duracion" placeholder="Ej: 40h" required>
                </div>

                <div class="col-md-4 form-group">
                  <label for="c-modalidad" class="font-weight-bold text-dark">Modalidad</label>
                  <select class="form-control bg-white" id="c-modalidad" name="modalidad">
                    <option value="Presencial">Presencial</option>
                    <option value="Virtual">Virtual</option>
                    <option value="Semipresencial">Semipresencial</option>
                  </select>
                </div>

                <div class="col-md-4 form-group">
                  <label for="c-turno" class="font-weight-bold text-dark">Turno</label>
                  <select class="form-control bg-white" id="c-turno" name="turno">
                    <option value="Mañana">Mañana</option>
                    <option value="Tarde">Tarde</option>
                    <option value="Noche">Noche</option>
                  </select>
                </div>
              </div>

              <div class="row mb-0">
                <div class="col-md-6 form-group mb-0">
                  <label for="c-cupo" class="font-weight-bold text-dark">Cupo Máximo</label>
                  <input type="number" class="form-control bg-white" id="c-cupo" name="cupo_maximo" placeholder="Cantidad de alumnos" min="1">
                </div>

                <div class="col-md-6 form-group mb-0">
                  <label for="c-estado" class="font-weight-bold text-dark">Estado del Curso</label>
                  <select class="form-control bg-white" id="c-estado" name="estado">
                    <option value="Activo">Activo</option>
                    <option value="Inactivo">Inactivo</option>
                  </select>
                </div>
              </div>

            </div>
          </div>

          <!-- Botones de Acción -->
          <div class="d-flex justify-content-start">
            <button type="submit" class="btn btn-warning text-dark font-weight-bold px-4 mr-3" style="background-color: #f6c23e; border-color: #f6c23e;">
              <i class="mdi mdi-school mr-1"></i> Registrar y Enlazar Curso
            </button>
            <button type="reset" class="btn btn-light border px-4">
              <i class="mdi mdi-refresh mr-1"></i> Limpiar
            </button>
          </div>
        </form>
      </div>

      <!-- Pestaña: Tabla de Cursos Registrados -->
      <div class="tab-pane fade" id="tab-lista-curso" role="tabpanel">
        <div class="table-responsive w-100">
          <table class="table table-hover table-bordered table-categorizada w-100">
            <thead class="bg-light">
              <tr>
                <th class="font-weight-bold">Código</th>
                <th class="font-weight-bold">Curso (Perfil)</th>
                <th class="font-weight-bold">Programa Relacionado</th>
                <th class="font-weight-bold text-center">Duración</th>
                <th class="font-weight-bold">Modalidad / Turno</th>
                <th class="font-weight-bold text-center">Cupos</th>
                <th class="font-weight-bold text-center">Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($cursos_perfiles as $cur): ?>
                <tr>
                  <td class="align-middle"><span class="badge badge-light border text-dark font-weight-bold"><?php echo $cur['codigo']; ?></span></td>
                  <td class="font-weight-bold text-dark align-middle"><?php echo $cur['nombre']; ?></td>
                  <td class="align-middle text-muted"><?php echo $cur['programa']; ?></td>
                  <td class="align-middle text-center"><span class="badge bg-light text-dark border"><?php echo $cur['duracion']; ?></span></td>
                  <td class="align-middle">
                    <span class="d-block text-dark font-weight-medium"><?php echo $cur['modalidad']; ?></span>
                    <small class="text-muted"><?php echo $cur['turno']; ?></small>
                  </td>
                  <td class="text-center font-weight-bold text-dark align-middle"><?php echo $cur['cupo']; ?></td>
                  <td class="text-center align-middle">
                    <button class="btn btn-sm btn-outline-primary p-1 rounded mr-1" title="Editar"><i class="mdi mdi-pencil"></i></button>
                    <button class="btn btn-sm btn-outline-danger p-1 rounded" title="Eliminar"><i class="mdi mdi-delete"></i></button>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </div>
</div>

<script>
  // Manejo de la dependencia en cascada de los selects (Motor -> Programa)
  document.getElementById('c-motor').addEventListener('change', function() {
    const programaSelect = document.getElementById('c-programa');
    if(this.value === "1") { 
      programaSelect.disabled = false;
      programaSelect.innerHTML = '<option value="">Seleccione Programa...</option><option value="1">Procesamiento de Alimentos</option>';
    } else if(this.value === "3") { 
      programaSelect.disabled = false;
      programaSelect.innerHTML = '<option value="">Seleccione Programa...</option><option value="3">Desarrollo de Aplicaciones Web</option>';
    } else {
      programaSelect.disabled = true;
      programaSelect.innerHTML = '<option value="">Seleccione primero el motor...</option>';
    }
  });
</script>