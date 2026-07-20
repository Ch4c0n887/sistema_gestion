<?php

// Integración de los controladores separados
include 'controllers/MotorRegistroController.php';
include 'controllers/MotorConsultaController.php';
include 'controllers/MotorVisualizacionController.php';
?>

<div class="main-panel w-100">
  <!-- Se añade w-100 y p-4 o p-sm-5 para que respire pero ocupe el ancho total -->
  <div class="content-wrapper w-100 px-4 py-4" style="background-color: #FAF7EE; min-height: 100vh;">
    
    <!-- Encabezado -->
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
      <div>
        <h3 class="page-title font-weight-bold text-dark mb-1">
          <span class="page-title-icon bg-warning text-white mr-2 shadow-sm" style="width:36px;height:36px;display:inline-flex;align-items:center;justify-content:center;border-radius:4px;">
            <i class="mdi mdi-engine"></i>
          </span>
          Gestión de Motores Productivos
        </h3>
        <p class="text-muted mb-0 ml-5">Administración de categorías de la Escuela para el Emprendimiento Amalia Morandi</p>
      </div>
    </div>

    <!-- Alerta de éxito -->
    <?php if (!empty($mensaje)): ?>
      <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-left: 5px solid #28a745; background-color: #fff;">
        <i class="mdi mdi-check-circle mr-2 text-success"></i>
        <strong>¡Éxito!</strong> <?php echo $mensaje; ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
    <?php endif; ?>

    <!-- Pestañas de navegación -->
    <ul class="nav nav-tabs nav-tabs-custom border-bottom-0" id="motor-tabs" role="tablist">
      <li class="nav-item">
        <a class="nav-link active font-weight-bold" id="tab-nuevo-motor-tab" data-toggle="tab" href="#tab-nuevo-motor" role="tab" style="color: #d19a22;">
          <i class="mdi mdi-plus-circle"></i> Agregar Motor
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link text-muted font-weight-bold" id="tab-lista-motor-tab" data-toggle="tab" href="#tab-lista-motor" role="tab">
          <i class="mdi mdi-format-list-bulleted"></i> Motores Registrados
        </a>
      </li>
    </ul>

    <!-- Contenedor principal de pestañas (Ocupa todo el ancho disponible con p-4) -->
    <div class="tab-content bg-white shadow-sm mb-4 p-4" id="motor-tabsContent" style="border: 1px solid #dee2e6; border-top: none;">
      
      <!-- Pestaña: Formulario Nuevo Motor -->
      <div class="tab-pane fade show active" id="tab-nuevo-motor" role="tabpanel">
        <form id="form-motor" method="POST" action="" class="w-100">
          <input type="hidden" name="action" value="guardar">
          
          <!-- Tarjeta de datos sin márgenes laterales (eliminado el mx-4) para que use el 100% del contenedor -->
          <div class="card border mb-4 shadow-none w-100">
            <div class="card-header bg-white border-bottom py-3">
              <h6 class="text-dark font-weight-bold mb-0">
                <i class="mdi mdi-card-text-outline mr-2"></i>Datos del Motor
              </h6>
            </div>
            
            <div class="card-body">
              <div class="row">
                
                <div class="col-md-6 form-group">
                  <label class="font-weight-bold text-dark">Código del Motor <span style="color: #d19a22;">*</span></label>
                  <input class="form-control bg-white" name="codigo" id="m-codigo" type="text" required placeholder="Ej: MOT-AGRO">
                </div>
                
                <div class="col-md-6 form-group">
                  <label class="font-weight-bold text-dark">Estado Inicial</label>
                  <select class="form-control bg-white" name="estado" id="m-estado">
                    <option value="Activo">Activo</option>
                    <option value="Inactivo">Inactivo</option>
                  </select>
                </div>
                
                <div class="col-md-12 form-group">
                  <label class="font-weight-bold text-dark">Nombre del Motor <span style="color: #d19a22;">*</span></label>
                  <input class="form-control bg-white" name="nombre" id="m-nombre" type="text" required placeholder="Nombre descriptivo completo">
                </div>
                
                <div class="col-md-12 form-group mb-0">
                  <label class="font-weight-bold text-dark">Descripción</label>
                  <textarea class="form-control bg-white" id="m-descripcion" name="descripcion" rows="3" placeholder="Breve reseña sobre el alcance formativo..."></textarea>
                </div>

              </div>
            </div>
          </div>

          <!-- Botones de Acción sin margen lateral restrictivo -->
          <div class="d-flex justify-content-start">
            <button type="submit" class="btn btn-warning text-dark font-weight-bold px-4 mr-3" style="background-color: #f6c23e; border-color: #f6c23e;">
              <i class="mdi mdi-content-save mr-1"></i> Guardar Motor
            </button>
            <button type="reset" class="btn btn-light border px-4">
              <i class="mdi mdi-refresh mr-1"></i> Limpiar
            </button>
          </div>
        </form>
      </div>
      
      <!-- Pestaña: Tabla de Motores Registrados -->
      <div class="tab-pane fade" id="tab-lista-motor" role="tabpanel">
        <div class="table-responsive w-100">
          <table class="table table-hover table-bordered table-categorizada w-100" id="tabla-motores">
            <thead class="bg-light">
              <tr>
                <th class="font-weight-bold">ID</th>
                <th class="font-weight-bold">Código</th>
                <th class="font-weight-bold">Nombre del Motor</th>
                <th class="font-weight-bold">Descripción</th>
                <th class="font-weight-bold text-center">Estado</th>
                <th class="font-weight-bold text-center">Acciones</th>
              </tr>
            </thead>
            <tbody id="tbody-motores">
              <?php foreach ($motores as $m): ?>
                <tr>
                  <td class="align-middle"><?php echo $m['id']; ?></td>
                  <td class="align-middle"><span class="badge badge-light border text-dark font-weight-bold"><?php echo $m['codigo']; ?></span></td>
                  <td class="font-weight-bold text-dark align-middle"><?php echo $m['nombre']; ?></td>
                  <td class="align-middle" style="max-width: 300px; white-space: normal;"><?php echo $m['descripcion']; ?></td>
                  <td class="align-middle text-center">
                    <span class="badge <?php echo $m['estado'] == 'Activo' ? 'bg-success' : 'bg-secondary'; ?> text-white px-2 py-1">
                      <?php echo $m['estado']; ?>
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