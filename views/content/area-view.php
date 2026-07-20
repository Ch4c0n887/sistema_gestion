<?php
// Simulación de procesamiento de datos para la entidad Área de Formación
$areas_formacion = [
    [
        'id' => 1,
        'codigo' => 'AR-AGRO',
        'nombre' => 'Producción Agrícola',
        'descripcion' => 'Área dedicada al estudio y desarrollo de técnicas de cultivo sustentable y gestión del suelo.',
        'estado' => 'Activo',
        'fecha' => '2026-01-20'
    ],
    [
        'id' => 2,
        'codigo' => 'AR-SFTW',
        'nombre' => 'Desarrollo de Software',
        'descripcion' => 'Área enfocada en la programación, arquitectura de sistemas y gestión de bases de datos.',
        'estado' => 'Activo',
        'fecha' => '2026-03-05'
    ],
    [
        'id' => 3,
        'codigo' => 'AR-ELEC',
        'nombre' => 'Electrónica y Redes',
        'descripcion' => 'Área orientada al mantenimiento de hardware, redes de comunicación y circuitos.',
        'estado' => 'Inactivo',
        'fecha' => '2026-04-12'
    ]
];

$mensaje = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'guardar') {
    $mensaje = "Área de Formación registrada exitosamente en el sistema.";
}
?>

<div class="main-panel w-100">
  <div class="content-wrapper w-100 px-4 py-4" style="background-color: #FAF7EE; min-height: 100vh;">

    <!-- HEADER -->
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
      <div>
        <h3 class="mb-0 font-weight-bold text-dark">Gestión de Áreas de Formación</h3>
        <p class="text-muted mb-0">Definición, registro y control de disponibilidad de las áreas académicas</p>
      </div>
    </div>
    
    <hr style="margin:14px 0 20px;border-color:#e3e5ef">

    <?php if (!empty($mensaje)): ?>
      <div class="alert alert-success alert-dismissible fade show shadow-sm" style="border-radius:10px;" role="alert">
        <?php echo $mensaje; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <!-- TABS -->
    <ul class="nav nav-tabs nav-tabs-custom border-bottom-0 mb-0" id="areaTabs" role="tablist">
      <li class="nav-item">
        <a class="nav-link active font-weight-bold me-2" data-bs-toggle="tab" href="#tab-lista" role="tab" style="color: #3f51b5;">
          <i class="mdi mdi-view-list me-1"></i> Ver Áreas de Formación
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link text-muted font-weight-bold" data-bs-toggle="tab" href="#tab-registro" role="tab">
          <i class="mdi mdi-plus-circle me-1"></i> Registrar Área
        </a>
      </li>
    </ul>

    <!-- Contenedor Principal de Pestañas -->
    <div class="tab-content bg-white shadow-sm mb-4 p-4" style="border: 1px solid #dee2e6; border-top: none; border-radius: 0 12px 12px 12px;">
      
      <!-- TAB LISTA -->
      <div class="tab-pane fade show active" id="tab-lista" role="tabpanel">
        <div class="card border-0 shadow-none w-100">
          <div class="card-body p-0">
            <h5 class="card-title text-dark font-weight-bold mb-1">Áreas de Formación Registradas</h5>
            <p class="card-description text-muted mb-4">Listado general y estado de disponibilidad en el sistema</p>
            
            <div class="table-responsive w-100">
              <table class="table table-hover align-middle w-100">
                <thead class="table-light">
                  <tr>
                    <th class="font-weight-bold">Código</th>
                    <th class="font-weight-bold">Nombre de Área</th>
                    <th class="font-weight-bold">Descripción</th>
                    <th class="font-weight-bold">Estado</th>
                    <th class="font-weight-bold">Fecha Registro</th>
                    <th class="text-center font-weight-bold">Acciones</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($areas_formacion as $area): ?>
                    <tr>
                      <td class="font-weight-bold text-dark"><?php echo $area['codigo']; ?></td>
                      <td><?php echo $area['nombre']; ?></td>
                      <td><small class="text-wrap text-muted"><?php echo $area['descripcion']; ?></small></td>
                      <td>
                        <span class="badge <?php echo $area['estado'] == 'Activo' ? 'bg-success text-white' : 'bg-secondary text-white'; ?> rounded-pill px-3 py-2">
                          <?php echo $area['estado']; ?>
                        </span>
                      </td>
                      <td><small class="text-muted"><?php echo $area['fecha']; ?></small></td>
                      <td class="text-center">
                        <button class="btn btn-sm btn-outline-primary p-1 rounded me-1" title="Editar"><i class="mdi mdi-pencil"></i></button>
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

      <!-- TAB REGISTRO -->
      <div class="tab-pane fade" id="tab-registro" role="tabpanel">
        <div class="card border-0 shadow-none w-100">
          <div class="card-body p-0">
            <h5 class="card-title text-dark font-weight-bold mb-1">Configurar Nueva Área de Formación</h5>
            <p class="card-description text-muted mb-4">Complete todos los campos requeridos por el modelo de datos</p>
            
            <form action="" method="POST" class="forms-sample w-100">
              <input type="hidden" name="action" value="guardar">
              
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="codigo" class="form-label font-weight-bold text-dark">Código del Área</label>
                  <input type="text" class="form-control bg-light" id="codigo" name="codigo" placeholder="Ej. AR-AGRO" style="border-radius:8px;" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label for="nombre" class="form-label font-weight-bold text-dark">Nombre de la Área</label>
                  <input type="text" class="form-control bg-light" id="nombre" name="nombre" placeholder="Ej. Producción Agrícola" style="border-radius:8px;" required>
                </div>
              </div>

              <div class="mb-3">
                <label for="descripcion" class="form-label font-weight-bold text-dark">Descripción</label>
                <textarea class="form-control bg-light" id="descripcion" name="descripcion" rows="4" placeholder="Detalle los alcances o competencias del área de formación..." style="border-radius:8px; resize:none;" required></textarea>
              </div>

              <div class="row">
                <div class="col-md-6 mb-4">
                  <label for="estado" class="form-label font-weight-bold text-dark">Estado inicial</label>
                  <select class="form-control bg-light" id="estado" name="estado" style="border-radius:8px;" required>
                    <option value="Activo">Activo</option>
                    <option value="Inactivo">Inactivo</option>
                  </select>
                </div>
                <div class="col-md-6 mb-4">
                  <label for="fecha" class="form-label font-weight-bold text-dark">Fecha de Registro</label>
                  <input type="date" class="form-control bg-light" id="fecha" name="fecha" value="<?php echo date('Y-m-d'); ?>" style="border-radius:8px;" required>
                </div>
              </div>

              <div class="d-flex justify-content-end mt-2">
                <button type="reset" class="btn btn-light border me-3 px-4 font-weight-bold" style="border-radius:8px;">Limpiar</button>
                <button type="submit" class="btn text-white px-4 font-weight-bold" style="background-color: #d19a22; border-radius:8px;">Guardar Área</button>
              </div>
            </form>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>