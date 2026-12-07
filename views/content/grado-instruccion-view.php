<?php
  if (!class_exists('mainModel')) {
      if (file_exists("./models/mainModel.php")) {
          require_once "./models/mainModel.php";
      } elseif (file_exists(__DIR__ . "/../../models/mainModel.php")) {
          require_once __DIR__ . "/../../models/mainModel.php";
      }
  }

  if (!class_exists('puenteSqlHelper') && class_exists('mainModel')) {
      class puenteSqlHelper extends mainModel {
          public function consultar($sql) {
              return self::ejecutar_consulta_simple($sql);
          }
      }
  }

  $lista_grados_bd = [];
  if (class_exists('puenteSqlHelper')) {
      $ins_hg = new puenteSqlHelper();
      try {
          $lista_grados_bd = $ins_hg->consultar("SELECT * FROM grado_instruccion ORDER BY nivel_orden ASC, id_grado ASC")->fetchAll(PDO::FETCH_ASSOC);
      } catch (Throwable $e) {}
  }
?>

<div class="main-panel w-100">
  <div class="content-wrapper w-100 px-4 py-4 dash-wrapper">

    <!-- Encabezado -->
    <div class="welcome-banner p-3 px-4 mb-4 shadow-sm">
      <div class="d-flex align-items-center">
        <span class="welcome-icon mr-3 shadow-sm">
          <i class="mdi mdi-school"></i>
        </span>
        <div>
          <h4 class="font-weight-bold text-dark mb-0">Gestión de Grados de Instrucción</h4>
          <p class="text-muted mb-0 welcome-subtitle">Administración de niveles académicos para el expediente de los estudiantes</p>
        </div>
      </div>
    </div>

    <!-- Contenedor principal -->
    <div class="dash-card mb-4">
      <div class="px-4 pt-2 dash-tabs-header">
        <ul class="nav nav-tabs dash-tabs" id="grado-tabs" role="tablist">
          <li class="nav-item">
            <a class="nav-link active font-weight-bold" id="tab-nuevo-grado-tab" data-toggle="tab" href="#tab-nuevo-grado" role="tab">
              <i class="mdi mdi-plus-circle mr-1"></i> Agregar Grado
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link font-weight-bold" id="tab-lista-grado-tab" data-toggle="tab" href="#tab-lista-grado" role="tab">
              <i class="mdi mdi-format-list-bulleted mr-1"></i> Grados Registrados
            </a>
          </li>
        </ul>
      </div>

      <div class="tab-content dash-tab-content" id="grado-tabsContent">
        
        <!-- TAB 1: AGREGAR GRADO -->
        <div class="tab-pane fade show active" id="tab-nuevo-grado" role="tabpanel">
          <form class="FormularioAjax dash-form w-100" id="form-grado" method="POST" action="<?php echo APP_URL; ?>router/requestGradoInstruccion.php" data-form="save" autocomplete="off">
            <input type="hidden" name="guardarGrado" value="1">
            
            <div class="card dash-subcard mb-4 shadow-none w-100">
              <div class="card-header dash-subcard-header">
                <h6 class="text-dark font-weight-bold mb-0">
                  <i class="mdi mdi-certificate-outline text-warning mr-2"></i>Datos del Grado de Instrucción
                </h6>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-3 form-group mb-md-0">
                    <label class="font-weight-bold text-dark">Código <span class="text-gold">*</span></label>
                    <input class="form-control dash-input" name="codigo_grado" id="grd-codigo" type="text" required placeholder="Ej: GRD-TSU">
                  </div>
                  <div class="col-md-5 form-group mb-md-0">
                    <label class="font-weight-bold text-dark">Nombre del Grado <span class="text-gold">*</span></label>
                    <input class="form-control dash-input" name="nombre_grado" id="grd-nombre" type="text" required placeholder="Ej: Técnico Superior Universitario">
                  </div>
                  <div class="col-md-2 form-group mb-md-0">
                    <label class="font-weight-bold text-dark">Nivel / Orden</label>
                    <input class="form-control dash-input" name="nivel_orden" id="grd-orden" type="number" min="1" value="1">
                  </div>
                  <div class="col-md-2 form-group mb-0">
                    <label class="font-weight-bold text-dark">Estado Inicial</label>
                    <select class="form-control dash-input" name="estado" id="grd-estado">
                      <option value="Activo">Activo</option>
                      <option value="Inactivo">Inactivo</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>

            <div class="d-flex justify-content-start">
              <button type="submit" class="btn btn-dash-primary px-4 mr-3">
                <i class="mdi mdi-content-save mr-1"></i> Guardar Grado
              </button>
              <button type="reset" class="btn btn-dash-light px-4">
                <i class="mdi mdi-refresh mr-1"></i> Limpiar
              </button>
            </div>
          </form>
        </div>

        <!-- TAB 2: LISTA DE GRADOS (Sin require_once externo) -->
        <div class="tab-pane fade" id="tab-lista-grado" role="tabpanel">
          <div class="card border-0 shadow-none w-100 bg-transparent">
            <div class="card-body p-0">
              <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap">
                <h5 class="font-weight-bold mb-2 mb-md-0 text-dark">Grados de Instrucción Disponibles</h5>
                <span id="total-grados" class="badge dash-badge-pill"><?php echo count($lista_grados_bd); ?> grados</span>
              </div>

              <div class="mb-4">
                <div class="search-box-dash">
                  <i class="mdi mdi-magnify"></i>
                  <input type="text" class="form-control" id="buscar-grado" placeholder="Buscar grado de instrucción..." oninput="filtrarTablaGrados()">
                </div>
              </div>

              <div class="table-responsive w-100">
                <table class="table table-hover table-bordered table-categorizada dash-table w-100" id="tabla-grados">
                  <thead>
                    <tr>
                      <th class="font-weight-bold">ID</th>
                      <th class="font-weight-bold">Código</th>
                      <th class="font-weight-bold">Nombre del Grado</th>
                      <th class="font-weight-bold text-center">Orden</th>
                      <th class="font-weight-bold text-center">Estado</th>
                      <th class="font-weight-bold text-center">Acciones</th>
                    </tr>
                  </thead>
                  <tbody id="tbody-grados">
                    <?php if (!empty($lista_grados_bd)): ?>
                      <?php foreach ($lista_grados_bd as $rows): 
                        $esActivo  = (($rows['estado'] ?? 'Activo') === 'Activo');
                        $badge     = $esActivo ? 'bg-success' : 'bg-secondary';
                        $btnEstado = $esActivo ? 'btn-accion-activo' : 'btn-accion-inactivo';
                        $iconoEst  = $esActivo ? 'mdi-toggle-switch' : 'mdi-toggle-switch-off';

                        $idGrd     = (int)$rows['id_grado'];
                        $codGrd    = htmlspecialchars($rows['codigo_grado'] ?? '', ENT_QUOTES, 'UTF-8');
                        $nomGrd    = htmlspecialchars($rows['nombre_grado'] ?? '', ENT_QUOTES, 'UTF-8');
                        $ordGrd    = (int)($rows['nivel_orden'] ?? 1);
                        $estGrd    = htmlspecialchars($rows['estado'] ?? 'Activo', ENT_QUOTES, 'UTF-8');
                        $appUrl    = defined('APP_URL') ? APP_URL : '';
                      ?>
                        <tr>
                          <td class="font-weight-bold text-dark"><?php echo $idGrd; ?></td>
                          <td><span class="badge badge-light border text-dark font-weight-bold"><?php echo $codGrd; ?></span></td>
                          <td class="font-weight-bold text-dark"><?php echo $nomGrd; ?></td>
                          <td class="text-center"><?php echo $ordGrd; ?></td>
                          <td class="text-center"><span class="badge <?php echo $badge; ?> text-white px-2 py-1"><?php echo $estGrd; ?></span></td>
                          <td class="text-center">
                            <div class="acciones-grupo">
                              <button type="button" class="btn btn-accion-ver"
                                      data-id="<?php echo $idGrd; ?>"
                                      data-codigo="<?php echo $codGrd; ?>"
                                      data-nombre="<?php echo $nomGrd; ?>"
                                      data-orden="<?php echo $ordGrd; ?>"
                                      data-estado="<?php echo $estGrd; ?>"
                                      data-toggle="modal" data-target="#ModalConsultaGrado"
                                      onclick="cargarDatosConsultaGrado(this)" title="Visualizar">
                                <i class="mdi mdi-eye"></i>
                              </button>
                              <button type="button" class="btn btn-accion-editar"
                                      data-id="<?php echo $idGrd; ?>"
                                      data-codigo="<?php echo $codGrd; ?>"
                                      data-nombre="<?php echo $nomGrd; ?>"
                                      data-orden="<?php echo $ordGrd; ?>"
                                      data-estado="<?php echo $estGrd; ?>"
                                      data-toggle="modal" data-target="#ModalModificarGrado"
                                      onclick="cargarDatosUpdateGrado(this)" title="Modificar">
                                <i class="mdi mdi-pencil"></i>
                              </button>
                              <form class="FormularioAjax d-inline" action="<?php echo $appUrl; ?>router/requestGradoInstruccion.php" method="POST" data-form="update">
                                <input type="hidden" name="cambiarEstadoGrado" value="1">
                                <input type="hidden" name="id_grado_status" value="<?php echo $idGrd; ?>">
                                <input type="hidden" name="estado_actual" value="<?php echo $estGrd; ?>">
                                <button type="submit" class="btn btn-accion-estado <?php echo $btnEstado; ?>" title="Activar / Desactivar">
                                  <i class="mdi <?php echo $iconoEst; ?>"></i>
                                </button>
                              </form>
                            </div>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    <?php else: ?>
                      <tr><td colspan="6" class="text-center text-muted py-4">No hay grados de instrucción registrados</td></tr>
                    <?php endif; ?>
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

<!-- Modal Modificar Grado -->
<div class="modal fade dash-modal" id="ModalModificarGrado" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-pencil text-warning mr-1"></i> Modificar Grado de Instrucción</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <form class="FormularioAjax dash-form" action="<?php echo APP_URL; ?>router/requestGradoInstruccion.php" method="POST" data-form="update" autocomplete="off">
        <div class="modal-body">
          <input type="hidden" name="actualizarGrado" value="1">
          <input type="hidden" name="id_grado_up" id="up-id_grado">
          <div class="row">
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Código <span class="text-gold">*</span></label>
              <input class="form-control dash-input" name="codigo_grado_up" id="up-codigo_grado" type="text" required>
            </div>
            <div class="col-md-8 form-group">
              <label class="font-weight-bold text-dark">Nombre del Grado <span class="text-gold">*</span></label>
              <input class="form-control dash-input" name="nombre_grado_up" id="up-nombre_grado" type="text" required>
            </div>
            <div class="col-md-6 form-group mb-md-0">
              <label class="font-weight-bold text-dark">Nivel / Orden</label>
              <input class="form-control dash-input" name="nivel_orden_up" id="up-nivel_orden" type="number" min="1">
            </div>
            <div class="col-md-6 form-group mb-0">
              <label class="font-weight-bold text-dark">Estado</label>
              <select class="form-control dash-input" name="estado_up" id="up-estado_grado">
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

<!-- Modal Consulta Grado -->
<div class="modal fade dash-modal" id="ModalConsultaGrado" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-eye text-warning mr-1"></i> Consultar Grado de Instrucción</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body p-4">
        <div class="row mb-3">
          <div class="col-md-6"><strong>Código:</strong> <br><span id="cg-codigo" class="text-muted"></span></div>
          <div class="col-md-6"><strong>Estado:</strong> <br><span id="cg-estado" class="text-muted"></span></div>
        </div>
        <div class="row mb-3">
          <div class="col-md-12"><strong>Grado de Instrucción:</strong> <br><span id="cg-nombre" class="text-muted"></span></div>
        </div>
        <div class="row mb-0">
          <div class="col-md-12"><strong>Nivel de Orden:</strong> <br><span id="cg-orden" class="text-muted"></span></div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-dash-light" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<script>
function cargarDatosUpdateGrado(boton) {
    document.getElementById('up-id_grado').value     = boton.getAttribute('data-id') || '';
    document.getElementById('up-codigo_grado').value = boton.getAttribute('data-codigo') || '';
    document.getElementById('up-nombre_grado').value = boton.getAttribute('data-nombre') || '';
    document.getElementById('up-nivel_orden').value  = boton.getAttribute('data-orden') || 1;
    document.getElementById('up-estado_grado').value = boton.getAttribute('data-estado') || 'Activo';
}

function cargarDatosConsultaGrado(boton) {
    document.getElementById('cg-codigo').textContent = boton.getAttribute('data-codigo') || 'N/A';
    document.getElementById('cg-nombre').textContent = boton.getAttribute('data-nombre') || 'N/A';
    document.getElementById('cg-orden').textContent  = boton.getAttribute('data-orden') || '1';
    document.getElementById('cg-estado').textContent = boton.getAttribute('data-estado') || 'N/A';
}

function filtrarTablaGrados() {
    const q = (document.getElementById('buscar-grado')?.value || '').toLowerCase().trim();
    document.querySelectorAll('#tbody-grados tr').forEach(tr => {
        if (tr.cells.length <= 1) return;
        tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
}

document.addEventListener('DOMContentLoaded', function () {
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