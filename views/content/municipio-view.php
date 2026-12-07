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

  $lista_estados_mun   = [];
  $lista_municipios_bd = [];

  if (class_exists('puenteSqlHelper')) {
      $ins_h = new puenteSqlHelper();
      try {
          $lista_estados_mun = $ins_h->consultar("SELECT id_estado, codigo_estado, nombre_estado FROM estado WHERE estado = 'Activo' ORDER BY nombre_estado ASC")->fetchAll(PDO::FETCH_ASSOC);
      } catch (Throwable $e) {}

      try {
          $lista_municipios_bd = $ins_h->consultar("
              SELECT m.*, e.nombre_estado, e.estado AS estado_padre
              FROM municipio m 
              LEFT JOIN estado e ON m.id_estado = e.id_estado 
              ORDER BY m.id_municipio DESC
          ")->fetchAll(PDO::FETCH_ASSOC);
      } catch (Throwable $e) {}
  }
?>

<div class="main-panel w-100">
  <div class="content-wrapper w-100 px-4 py-4 dash-wrapper">

    <!-- Encabezado -->
    <div class="welcome-banner p-3 px-4 mb-4 shadow-sm">
      <div class="d-flex align-items-center">
        <span class="welcome-icon mr-3 shadow-sm">
          <i class="mdi mdi-city-variant-outline"></i>
        </span>
        <div>
          <h4 class="font-weight-bold text-dark mb-0">Gestión de Municipios</h4>
          <p class="text-muted mb-0 welcome-subtitle">Administración de municipios vinculados a cada Estado</p>
        </div>
      </div>
    </div>

    <!-- Contenedor principal -->
    <div class="dash-card mb-4">
      <div class="px-4 pt-2 dash-tabs-header">
        <ul class="nav nav-tabs dash-tabs" id="municipio-tabs" role="tablist">
          <li class="nav-item">
            <a class="nav-link active font-weight-bold" id="tab-nuevo-municipio-tab" data-toggle="tab" href="#tab-nuevo-municipio" role="tab">
              <i class="mdi mdi-plus-circle mr-1"></i> Agregar Municipio
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link font-weight-bold" id="tab-lista-municipio-tab" data-toggle="tab" href="#tab-lista-municipio" role="tab">
              <i class="mdi mdi-format-list-bulleted mr-1"></i> Municipios Registrados
            </a>
          </li>
        </ul>
      </div>

      <div class="tab-content dash-tab-content" id="municipio-tabsContent">
        
        <!-- TAB 1: AGREGAR MUNICIPIO -->
        <div class="tab-pane fade show active" id="tab-nuevo-municipio" role="tabpanel">
          <form class="FormularioAjax dash-form w-100" id="form-municipio" method="POST" action="<?php echo APP_URL; ?>router/requestMunicipio.php" data-form="save" autocomplete="off">
            <input type="hidden" name="guardarMunicipio" value="1">
            
            <div class="card dash-subcard mb-4 shadow-none w-100">
              <div class="card-header dash-subcard-header">
                <h6 class="text-dark font-weight-bold mb-0">
                  <i class="mdi mdi-city text-warning mr-2"></i>Datos del Municipio
                </h6>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-6 form-group">
                    <label class="font-weight-bold text-dark">Estado Asociado <span class="text-gold">*</span></label>
                    <select class="form-control dash-input" name="id_estado" id="mun-id_estado" required>
                      <option value="">Seleccione el Estado...</option>
                      <?php foreach ($lista_estados_mun as $est): ?>
                        <option value="<?php echo $est['id_estado']; ?>">
                          <?php echo htmlspecialchars($est['nombre_estado'] . ' (' . $est['codigo_estado'] . ')', ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="col-md-6 form-group">
                    <label class="font-weight-bold text-dark">Código del Municipio <span class="text-gold">*</span></label>
                    <input class="form-control dash-input" name="codigo_municipio" id="mun-codigo" type="text" required placeholder="Ej: MUN-PAEZ">
                  </div>
                  <div class="col-md-8 form-group mb-md-0">
                    <label class="font-weight-bold text-dark">Nombre del Municipio <span class="text-gold">*</span></label>
                    <input class="form-control dash-input" name="nombre_municipio" id="mun-nombre" type="text" required placeholder="Ej: Páez">
                  </div>
                  <div class="col-md-4 form-group mb-0">
                    <label class="font-weight-bold text-dark">Estado Inicial</label>
                    <select class="form-control dash-input" name="estado" id="mun-estado">
                      <option value="Activo">Activo</option>
                      <option value="Inactivo">Inactivo</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>

            <div class="d-flex justify-content-start">
              <button type="submit" class="btn btn-dash-primary px-4 mr-3">
                <i class="mdi mdi-content-save mr-1"></i> Guardar Municipio
              </button>
              <button type="reset" class="btn btn-dash-light px-4">
                <i class="mdi mdi-refresh mr-1"></i> Limpiar
              </button>
            </div>
          </form>
        </div>

        <!-- TAB 2: LISTA DE MUNICIPIOS -->
        <div class="tab-pane fade" id="tab-lista-municipio" role="tabpanel">
          <div class="card border-0 shadow-none w-100 bg-transparent">
            <div class="card-body p-0">
              <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap">
                <h5 class="font-weight-bold mb-2 mb-md-0 text-dark">Municipios Disponibles</h5>
                <span id="total-municipios" class="badge dash-badge-pill"><?php echo count($lista_municipios_bd); ?> municipios</span>
              </div>

              <div class="mb-4">
                <div class="search-box-dash">
                  <i class="mdi mdi-magnify"></i>
                  <input type="text" class="form-control" id="buscar-municipio" placeholder="Buscar municipio o estado..." oninput="filtrarTablaMunicipios()">
                </div>
              </div>

              <div class="table-responsive w-100">
                <table class="table table-hover table-bordered table-categorizada dash-table w-100" id="tabla-municipios">
                  <thead>
                    <tr>
                      <th class="font-weight-bold">ID</th>
                      <th class="font-weight-bold">Código</th>
                      <th class="font-weight-bold">Municipio</th>
                      <th class="font-weight-bold">Estado Asociado</th>
                      <th class="font-weight-bold text-center">Estado</th>
                      <th class="font-weight-bold text-center">Acciones</th>
                    </tr>
                  </thead>
                  <tbody id="tbody-municipios">
                    <?php if (!empty($lista_municipios_bd)): ?>
                      <?php foreach ($lista_municipios_bd as $rows): 
                        $padreActivo = (($rows['estado_padre'] ?? 'Activo') === 'Activo');
                        $estadoReal  = ($rows['estado'] === 'Activo' && $padreActivo) ? 'Activo' : 'Inactivo';
                        $esActivo    = ($estadoReal === 'Activo');

                        $badge     = $esActivo ? 'bg-success' : 'bg-secondary';
                        $btnEstado = $esActivo ? 'btn-accion-activo' : 'btn-accion-inactivo';
                        $iconoEst  = $esActivo ? 'mdi-toggle-switch' : 'mdi-toggle-switch-off';

                        $idMun     = (int)$rows['id_municipio'];
                        $codMun    = htmlspecialchars($rows['codigo_municipio'] ?? '', ENT_QUOTES, 'UTF-8');
                        $nomMun    = htmlspecialchars($rows['nombre_municipio'] ?? '', ENT_QUOTES, 'UTF-8');
                        $idEst     = (int)($rows['id_estado'] ?? 0);
                        $nomEst    = htmlspecialchars($rows['nombre_estado'] ?? 'Sin Estado', ENT_QUOTES, 'UTF-8');
                        $estPropio = htmlspecialchars($rows['estado'] ?? 'Activo', ENT_QUOTES, 'UTF-8');
                        $appUrl    = defined('APP_URL') ? APP_URL : '';
                      ?>
                        <tr>
                          <td class="font-weight-bold text-dark"><?php echo $idMun; ?></td>
                          <td><span class="badge badge-light border text-dark font-weight-bold"><?php echo $codMun; ?></span></td>
                          <td class="font-weight-bold text-dark"><?php echo $nomMun; ?></td>
                          <td><?php echo $nomEst; ?></td>
                          <td class="text-center"><span class="badge <?php echo $badge; ?> text-white px-2 py-1"><?php echo $estadoReal; ?></span></td>
                          <td class="text-center">
                            <div class="acciones-grupo">
                              <button type="button" class="btn btn-accion-ver"
                                      data-id="<?php echo $idMun; ?>"
                                      data-codigo="<?php echo $codMun; ?>"
                                      data-nombre="<?php echo $nomMun; ?>"
                                      data-estadonom="<?php echo $nomEst; ?>"
                                      data-estado="<?php echo $estadoReal; ?>"
                                      data-toggle="modal" data-target="#ModalConsultaMunicipio"
                                      onclick="cargarDatosConsultaMunicipio(this)" title="Visualizar">
                                <i class="mdi mdi-eye"></i>
                              </button>
                              <button type="button" class="btn btn-accion-editar"
                                      data-id="<?php echo $idMun; ?>"
                                      data-codigo="<?php echo $codMun; ?>"
                                      data-nombre="<?php echo $nomMun; ?>"
                                      data-estadoid="<?php echo $idEst; ?>"
                                      data-estado="<?php echo $estPropio; ?>"
                                      data-toggle="modal" data-target="#ModalModificarMunicipio"
                                      onclick="cargarDatosUpdateMunicipio(this)" title="Modificar">
                                <i class="mdi mdi-pencil"></i>
                              </button>
                              <form class="FormularioAjax d-inline" action="<?php echo $appUrl; ?>router/requestMunicipio.php" method="POST" data-form="update">
                                <input type="hidden" name="cambiarEstadoMunicipio" value="1">
                                <input type="hidden" name="id_municipio_status" value="<?php echo $idMun; ?>">
                                <input type="hidden" name="estado_actual" value="<?php echo $estPropio; ?>">
                                <button type="submit" class="btn btn-accion-estado <?php echo $btnEstado; ?>" title="Activar / Desactivar">
                                  <i class="mdi <?php echo $iconoEst; ?>"></i>
                                </button>
                              </form>
                            </div>
                          </td>
                        </tr>
                      <?php endforeach; ?>
                    <?php else: ?>
                      <tr><td colspan="6" class="text-center text-muted py-4">No hay municipios registrados</td></tr>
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

<!-- Modal Modificar Municipio -->
<div class="modal fade dash-modal" id="ModalModificarMunicipio" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-pencil text-warning mr-1"></i> Modificar Municipio</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <form class="FormularioAjax dash-form" action="<?php echo APP_URL; ?>router/requestMunicipio.php" method="POST" data-form="update" autocomplete="off">
        <div class="modal-body">
          <input type="hidden" name="actualizarMunicipio" value="1">
          <input type="hidden" name="id_municipio_up" id="up-id_municipio">
          
          <div class="row">
            <div class="col-md-6 form-group">
              <label class="font-weight-bold text-dark">Estado Asociado <span class="text-gold">*</span></label>
              <select class="form-control dash-input" name="id_estado_up" id="up-id_estado_mun" required>
                <option value="">Seleccione el Estado...</option>
                <?php foreach ($lista_estados_mun as $est_up): ?>
                  <option value="<?php echo $est_up['id_estado']; ?>">
                    <?php echo htmlspecialchars($est_up['nombre_estado'], ENT_QUOTES, 'UTF-8'); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6 form-group">
              <label class="font-weight-bold text-dark">Código <span class="text-gold">*</span></label>
              <input class="form-control dash-input" name="codigo_municipio_up" id="up-codigo_municipio" type="text" required>
            </div>
            <div class="col-md-8 form-group mb-md-0">
              <label class="font-weight-bold text-dark">Nombre del Municipio <span class="text-gold">*</span></label>
              <input class="form-control dash-input" name="nombre_municipio_up" id="up-nombre_municipio" type="text" required>
            </div>
            <div class="col-md-4 form-group mb-0">
              <label class="font-weight-bold text-dark">Estado</label>
              <select class="form-control dash-input" name="estado_up" id="up-estado_municipio">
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

<!-- Modal Consulta Municipio -->
<div class="modal fade dash-modal" id="ModalConsultaMunicipio" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-eye text-warning mr-1"></i> Consultar Municipio</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body p-4">
        <div class="row mb-3">
          <div class="col-md-6"><strong>Código:</strong> <br><span id="cm-codigo" class="text-muted"></span></div>
          <div class="col-md-6"><strong>Estado Actual:</strong> <br><span id="cm-estado" class="text-muted"></span></div>
        </div>
        <div class="row mb-3">
          <div class="col-md-12"><strong>Nombre del Municipio:</strong> <br><span id="cm-nombre" class="text-muted"></span></div>
        </div>
        <div class="row mb-0">
          <div class="col-md-12"><strong>Estado Asociado:</strong> <br><span id="cm-estado-nom" class="text-muted"></span></div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-dash-light" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const inputNombre = document.getElementById('mun-nombre');
    const inputCodigo = document.getElementById('mun-codigo');
    const upNombre    = document.getElementById('up-nombre_municipio');

    if (inputCodigo) {
        inputCodigo.readOnly = true;
        inputCodigo.value = 'MUN-' + Math.floor(100 + Math.random() * 900);
    }

    if (inputNombre) {
        inputNombre.addEventListener('input', function() {
            this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]/g, '');
            const limpio = this.value.normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[^a-zA-Z]/g, '').toUpperCase();
            const pref = (limpio.substring(0, 4) || 'MUNI');
            if (inputCodigo) {
                inputCodigo.value = 'MUN-' + pref + '-' + Math.floor(100 + Math.random() * 900);
            }
        });
    }

    if (upNombre) {
        upNombre.addEventListener('input', function() {
            this.value = this.value.replace(/[^a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]/g, '');
        });
    }
});

function cargarDatosUpdateMunicipio(boton) {
    document.getElementById('up-id_municipio').value     = boton.getAttribute('data-id') || '';
    document.getElementById('up-codigo_municipio').value = boton.getAttribute('data-codigo') || '';
    document.getElementById('up-nombre_municipio').value = boton.getAttribute('data-nombre') || '';
    document.getElementById('up-id_estado_mun').value    = boton.getAttribute('data-estadoid') || '';
    document.getElementById('up-estado_municipio').value = boton.getAttribute('data-estado') || 'Activo';
}

function cargarDatosConsultaMunicipio(boton) {
    document.getElementById('cm-codigo').textContent     = boton.getAttribute('data-codigo') || 'N/A';
    document.getElementById('cm-nombre').textContent     = boton.getAttribute('data-nombre') || 'N/A';
    document.getElementById('cm-estado-nom').textContent = boton.getAttribute('data-estadonom') || 'N/A';
    document.getElementById('cm-estado').textContent     = boton.getAttribute('data-estado') || 'N/A';
}

function filtrarTablaMunicipios() {
    const q = (document.getElementById('buscar-municipio')?.value || '').toLowerCase().trim();
    document.querySelectorAll('#tbody-municipios tr').forEach(tr => {
        if (tr.cells.length <= 1) return;
        tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
}
</script>
