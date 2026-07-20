<?php
// Simulación de procesamiento de datos
$opciones_motores = [
    ['id' => 1, 'nombre' => 'Motor Agroalimentario'],
    ['id' => 2, 'nombre' => 'Motor Industrial'],
    ['id' => 3, 'nombre' => 'Motor Telecomunicaciones e Informática']
];

$programas = [
    [
        'id' => 1,
        'codigo' => 'PRG-ALIM',
        'nombre' => 'Procesamiento de Alimentos',
        'motor' => 'Motor Agroalimentario',
        'area' => 'Producción Agrícola',
        'estado' => 'Activo'
    ],
    [
        'id' => 2,
        'codigo' => 'PRG-MEC',
        'nombre' => 'Mecánica Industrial',
        'motor' => 'Motor Industrial',
        'area' => 'Metalmecánica',
        'estado' => 'Activo'
    ]
];

$mensaje_programa = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'guardar_programa') {
    $mensaje_programa = "Programa guardado y enlazado correctamente al Motor seleccionado.";
}
?>

<div class="main-panel w-100">
  <div class="content-wrapper w-100 px-4 py-4" style="background-color: #FAF7EE; min-height: 100vh;">
    
    <!-- Encabezado -->
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
      <div>
        <h3 class="page-title font-weight-bold text-dark mb-1">
          <span class="page-title-icon bg-warning text-white mr-2 shadow-sm" style="width:36px;height:36px;display:inline-flex;align-items:center;justify-content:center;border-radius:4px;">
            <i class="mdi mdi-format-list-bulleted"></i>
          </span>
          Gestión de Programas de Formación
        </h3>
        <p class="text-muted mb-0 ml-5">Subcategorías de estudio vinculadas a un Motor Productivo</p>
      </div>
    </div>

    <!-- Alerta de éxito -->
    <?php if (!empty($mensaje_programa)): ?>
      <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-left: 5px solid #28a745; background-color: #fff;">
        <i class="mdi mdi-check-circle mr-2 text-success"></i>
        <strong>¡Éxito!</strong> <?php echo $mensaje_programa; ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    <?php endif; ?>

    <!-- Pestañas de navegación -->
    <ul class="nav nav-tabs nav-tabs-custom border-bottom-0" id="programa-tabs" role="tablist">
      <li class="nav-item">
        <a class="nav-link active font-weight-bold" id="tab-nuevo-programa-tab" data-toggle="tab" href="#tab-nuevo-programa" role="tab" style="color: #d19a22;">
          <i class="mdi mdi-plus-circle"></i> Agregar Programa
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link text-muted font-weight-bold" id="tab-lista-programa-tab" data-toggle="tab" href="#tab-lista-programa" role="tab">
          <i class="mdi mdi-format-list-bulleted"></i> Programas Registrados
        </a>
      </li>
    </ul>

    <!-- Contenedor principal de pestañas -->
    <div class="tab-content bg-white shadow-sm mb-4 p-4" id="programa-tabsContent" style="border: 1px solid #dee2e6; border-top: none;">
      
      <!-- Pestaña: Formulario Nuevo Programa -->
      <div class="tab-pane fade show active" id="tab-nuevo-programa" role="tabpanel">
        <form id="form-programa" method="POST" action="" class="w-100">
          <input type="hidden" name="action" value="guardar_programa">

          <div class="card border mb-4 shadow-none w-100">
            <div class="card-header bg-white border-bottom py-3">
              <h6 class="text-dark font-weight-bold mb-0">
                <i class="mdi mdi-card-text-outline mr-2"></i>Datos del Programa
              </h6>
            </div>
            
            <div class="card-body">
              
              <div class="row">
                <div class="col-md-12 form-group">
                  <label for="p-motor" class="font-weight-bold text-dark">Motor Asociado (Vínculo Jerárquico) <span style="color: #d19a22;">*</span></label>
                  <select class="form-control bg-light" id="p-motor" name="id_motor" required>
                    <option value="">Seleccione el Motor...</option>
                    <?php foreach ($opciones_motores as $opt): ?>
                      <option value="<?php echo $opt['id']; ?>"><?php echo $opt['nombre']; ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 form-group">
                  <label for="p-codigo" class="font-weight-bold text-dark">Código de Programa <span style="color: #d19a22;">*</span></label>
                  <input type="text" class="form-control bg-white" id="p-codigo" name="codigo_programa" placeholder="Ej: PRG-ALIM" required>
                </div>
                
                <div class="col-md-6 form-group">
                  <label for="p-estado" class="font-weight-bold text-dark">Estado del Programa</label>
                  <select class="form-control bg-white" id="p-estado" name="estado">
                    <option value="Activo">Activo</option>
                    <option value="Inactivo">Inactivo</option>
                  </select>
                </div>
              </div>

              <div class="row mb-0">
                <div class="col-md-6 form-group mb-0">
                  <label for="p-nombre" class="font-weight-bold text-dark">Nombre del Programa <span style="color: #d19a22;">*</span></label>
                  <input type="text" class="form-control bg-white" id="p-nombre" name="nombre_programa" placeholder="Nombre de la especialidad" required>
                </div>

                <div class="col-md-6 form-group mb-0">
                  <label for="p-area" class="font-weight-bold text-dark">Área / Línea de Trabajo</label>
                  <input type="text" class="form-control bg-white" id="p-area" name="area" placeholder="Ej: Metalmecánica, Agropecuaria">
                </div>
              </div>

            </div>
          </div>

          <!-- Botones de Acción -->
          <div class="d-flex justify-content-start">
            <button type="submit" class="btn btn-warning text-dark font-weight-bold px-4 mr-3" style="background-color: #f6c23e; border-color: #f6c23e;">
              <i class="mdi mdi-link mr-1"></i> Vincular y Guardar Programa
            </button>
            <button type="reset" class="btn btn-light border px-4">
              <i class="mdi mdi-refresh mr-1"></i> Limpiar
            </button>
          </div>
        </form>
      </div>

      <!-- Pestaña: Tabla de Programas Registrados -->
      <div class="tab-pane fade" id="tab-lista-programa" role="tabpanel">
        <div class="table-responsive w-100">
          <table class="table table-hover table-bordered table-categorizada w-100">
            <thead class="bg-light">
              <tr>
                <th class="font-weight-bold">ID</th>
                <th class="font-weight-bold">Código</th>
                <th class="font-weight-bold">Programa</th>
                <th class="font-weight-bold">Motor Asociado</th>
                <th class="font-weight-bold">Área</th>
                <th class="font-weight-bold text-center">Estado</th>
                <th class="font-weight-bold text-center">Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($programas as $p): ?>
                <tr>
                  <td class="align-middle"><?php echo $p['id']; ?></td>
                  <td class="align-middle"><span class="badge badge-light border text-dark font-weight-bold"><?php echo $p['codigo']; ?></span></td>
                  <td class="font-weight-bold text-dark align-middle"><?php echo $p['nombre']; ?></td>
                  <td class="align-middle text-muted"><?php echo $p['motor']; ?></td>
                  <td class="align-middle"><?php echo $p['area']; ?></td>
                  <td class="align-middle text-center">
                    <span class="badge <?php echo $p['estado'] == 'Activo' ? 'bg-success' : 'bg-secondary'; ?> text-white px-2 py-1">
                      <?php echo $p['estado']; ?>
                    </span>
                  </td>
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