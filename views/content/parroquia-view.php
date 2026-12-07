<div class="main-panel w-100">
  <div class="content-wrapper w-100 px-4 py-4 dash-wrapper">

    <!-- Encabezado -->
    <div class="welcome-banner p-3 px-4 mb-4 shadow-sm">
      <div class="d-flex align-items-center">
        <span class="welcome-icon mr-3 shadow-sm">
          <i class="mdi mdi-home-group"></i>
        </span>
        <div>
          <h4 class="font-weight-bold text-dark mb-0">Gestión de Parroquias</h4>
          <p class="text-muted mb-0 welcome-subtitle">Administración de parroquias vinculadas a los Municipios y Estados</p>
        </div>
      </div>
    </div>

    <!-- Contenedor principal de pestañas -->
    <div class="dash-card mb-4">
      <div class="px-4 pt-2 dash-tabs-header">
        <ul class="nav nav-tabs dash-tabs" id="parroquia-tabs" role="tablist">
          <li class="nav-item">
            <a class="nav-link active font-weight-bold" id="tab-nueva-parroquia-tab" data-toggle="tab" href="#tab-nueva-parroquia" role="tab">
              <i class="mdi mdi-plus-circle mr-1"></i> Agregar Parroquia
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link font-weight-bold" id="tab-lista-parroquia-tab" data-toggle="tab" href="#tab-lista-parroquia" role="tab">
              <i class="mdi mdi-format-list-bulleted mr-1"></i> Parroquias Registradas
            </a>
          </li>
        </ul>
      </div>

      <div class="tab-content dash-tab-content" id="parroquia-tabsContent">
        
        <!-- PESTAÑA 1: AGREGAR PARROQUIA -->
        <div class="tab-pane fade show active" id="tab-nueva-parroquia" role="tabpanel">
          <form class="FormularioAjax dash-form w-100" id="form-parroquia" method="POST" action="<?php echo APP_URL; ?>router/requestParroquia.php" data-form="save" autocomplete="off">
            <input type="hidden" name="guardarParroquia" value="1">
            
            <div class="card dash-subcard mb-4 shadow-none w-100">
              <div class="card-header dash-subcard-header">
                <h6 class="text-dark font-weight-bold mb-0">
                  <i class="mdi mdi-card-text-outline text-warning mr-2"></i>Datos de la Parroquia
                </h6>
              </div>
              <div class="card-body">
                <div class="row">
                  <!-- 1. Selección de Estado (Control de Cascada) -->
                  <div class="col-md-6 form-group">
                    <label class="font-weight-bold text-dark">1. Seleccione Estado <span class="text-gold">*</span></label>
                    <select class="form-control dash-input" id="p-estado-geo" onchange="filtrarMunicipiosPorEstado(this.value, 'p-municipio')" required>
                      <option value="">Seleccione el Estado...</option>
                      <?php
                        $peticionAjax = false;
                        require_once "./controllers/parroquiaController.php";
                        $ins_parroquia_ctrl = new parroquiaController();
                        $datos_estados = $ins_parroquia_ctrl->estados_activos_parroquia_model();
                        while ($est = $datos_estados->fetch(PDO::FETCH_ASSOC)) {
                            echo '<option value="' . $est['id_estado'] . '">' . htmlspecialchars($est['nombre_estado'], ENT_QUOTES, 'UTF-8') . ' (' . htmlspecialchars($est['codigo_estado'], ENT_QUOTES, 'UTF-8') . ')</option>';
                        }
                      ?>
                    </select>
                  </div>

                  <!-- 2. Municipio Vinculado (Dependiente del Estado) -->
                  <div class="col-md-6 form-group">
                    <label class="font-weight-bold text-dark">2. Municipio Vinculado <span class="text-gold">*</span></label>
                    <select class="form-control dash-input" name="id_municipio" id="p-municipio" disabled required>
                      <option value="">Seleccione primero el estado...</option>
                    </select>
                  </div>

                  <div class="col-md-4 form-group mb-md-0">
                    <label class="font-weight-bold text-dark">Código de Parroquia <span class="text-gold">*</span></label>
                    <input class="form-control dash-input" name="codigo_parroquia" id="p-codigo" type="text" required placeholder="Ej: PAR-ACAR">
                  </div>

                  <div class="col-md-5 form-group mb-md-0">
                    <label class="font-weight-bold text-dark">Nombre de la Parroquia <span class="text-gold">*</span></label>
                    <input class="form-control dash-input" name="nombre_parroquia" id="p-nombre" type="text" required placeholder="Ej: Acarigua">
                  </div>

                  <div class="col-md-3 form-group mb-0">
                    <label class="font-weight-bold text-dark">Estado Inicial</label>
                    <select class="form-control dash-input" name="estado" id="p-estado-inicial">
                      <option value="Activo">Activo</option>
                      <option value="Inactivo">Inactivo</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>

            <div class="d-flex justify-content-start">
              <button type="submit" class="btn btn-dash-primary px-4 mr-3">
                <i class="mdi mdi-content-save mr-1"></i> Guardar Parroquia
              </button>
              <button type="reset" class="btn btn-dash-light px-4" onclick="resetFormularioParroquia()">
                <i class="mdi mdi-refresh mr-1"></i> Limpiar
              </button>
            </div>
          </form>
        </div>

        <!-- PESTAÑA 2: LISTA DE PARROQUIAS -->
        <div class="tab-pane fade" id="tab-lista-parroquia" role="tabpanel">
          <div class="card border-0 shadow-none w-100 bg-transparent">
            <div class="card-body p-0">
              <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap">
                <h5 class="font-weight-bold mb-2 mb-md-0 text-dark">Parroquias Disponibles</h5>
                <span id="total-parroquias" class="badge dash-badge-pill">0 parroquias</span>
              </div>

              <div class="mb-4">
                <div class="search-box-dash">
                  <i class="mdi mdi-magnify"></i>
                  <input type="text" class="form-control" id="buscar-parroquia" placeholder="Buscar parroquia, municipio o estado..." oninput="filtrarTablaParroquias()">
                </div>
              </div>

              <div class="table-responsive w-100">
                <table class="table table-hover table-bordered table-categorizada dash-table w-100" id="tabla-parroquias">
                  <thead>
                    <tr>
                      <th class="font-weight-bold">ID</th>
                      <th class="font-weight-bold">Código</th>
                      <th class="font-weight-bold">Parroquia</th>
                      <th class="font-weight-bold">Municipio / Estado</th>
                      <th class="font-weight-bold text-center">Estado</th>
                      <th class="font-weight-bold text-center">Acciones</th>
                    </tr>
                  </thead>
                  <tbody id="tbody-parroquias">
                    <?php
                      echo $ins_parroquia_ctrl->lista_parroquia_controller();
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

<!-- Modal Modificar Parroquia -->
<div class="modal fade dash-modal" id="ModalModificarParroquia" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-pencil text-warning mr-1"></i> Modificar Datos de la Parroquia</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <form class="FormularioAjax dash-form" action="<?php echo APP_URL; ?>router/requestParroquia.php" method="POST" data-form="update" autocomplete="off">
        <div class="modal-body">
          <input type="hidden" name="actualizarParroquia" value="1">
          <input type="hidden" name="id_parroquia_up" id="up-id_parroquia">
          
          <div class="row">
            <div class="col-md-6 form-group">
              <label class="font-weight-bold text-dark">1. Estado <span class="text-gold">*</span></label>
              <select class="form-control dash-input" id="up-estado_parroquia_geo" onchange="filtrarMunicipiosPorEstado(this.value, 'up-id_municipio_par')" required>
                <option value="">Seleccione el Estado...</option>
                <?php
                  $datos_estados_up = $ins_parroquia_ctrl->estados_activos_parroquia_model();
                  while ($est_up = $datos_estados_up->fetch(PDO::FETCH_ASSOC)) {
                      echo '<option value="' . $est_up['id_estado'] . '">' . htmlspecialchars($est_up['nombre_estado'], ENT_QUOTES, 'UTF-8') . '</option>';
                  }
                ?>
              </select>
            </div>
            <div class="col-md-6 form-group">
              <label class="font-weight-bold text-dark">2. Municipio Vinculado <span class="text-gold">*</span></label>
              <select class="form-control dash-input" name="id_municipio_up" id="up-id_municipio_par" required>
                <option value="">Seleccione primero el estado...</option>
              </select>
            </div>
            <div class="col-md-4 form-group mb-md-0">
              <label class="font-weight-bold text-dark">Código <span class="text-gold">*</span></label>
              <input class="form-control dash-input" name="codigo_parroquia_up" id="up-codigo_parroquia" type="text" required>
            </div>
            <div class="col-md-5 form-group mb-md-0">
              <label class="font-weight-bold text-dark">Nombre de la Parroquia <span class="text-gold">*</span></label>
              <input class="form-control dash-input" name="nombre_parroquia_up" id="up-nombre_parroquia" type="text" required>
            </div>
            <div class="col-md-3 form-group mb-0">
              <label class="font-weight-bold text-dark">Estado</label>
              <select class="form-control dash-input" name="estado_up" id="up-estado_parroquia">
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

<!-- Modal Consulta Parroquia -->
<div class="modal fade dash-modal" id="ModalConsultaParroquia" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-eye text-warning mr-1"></i> Consultar Datos de la Parroquia</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
      </div>
      <div class="modal-body p-4">
        <div class="row mb-3">
          <div class="col-md-6"><strong>Código:</strong> <br><span id="cpar-codigo" class="text-muted"></span></div>
          <div class="col-md-6"><strong>Estado Actual:</strong> <br><span id="cpar-estado" class="text-muted"></span></div>
        </div>
        <div class="row mb-3">
          <div class="col-md-12"><strong>Nombre de la Parroquia:</strong> <br><span id="cpar-nombre" class="text-muted"></span></div>
        </div>
        <div class="row mb-0">
          <div class="col-md-6"><strong>Municipio Vinculado:</strong> <br><span id="cpar-municipio" class="text-muted"></span></div>
          <div class="col-md-6"><strong>Estado:</strong> <br><span id="cpar-estadonom" class="text-muted"></span></div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-dash-light" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<?php
  $array_municipios_par = [];
  try {
      $datos_js_mun = $ins_parroquia_ctrl->municipios_activos_parroquia_model();
      while ($m = $datos_js_mun->fetch(PDO::FETCH_ASSOC)) {
          $array_municipios_par[] = [
              'id_municipio'     => (string)$m['id_municipio'],
              'nombre_municipio' => $m['nombre_municipio'],
              'id_estado'        => (string)$m['id_estado']
          ];
      }
  } catch (Throwable $e) {}
?>

<script>
  const municipiosParGlob = <?php echo json_encode($array_municipios_par, JSON_UNESCAPED_UNICODE); ?>;

  function filtrarMunicipiosPorEstado(estadoId, selectDestinoId, municipioSeleccionado = "") {
      const munSelect = document.getElementById(selectDestinoId);
      if (!munSelect) return;

      munSelect.innerHTML = '<option value="">Seleccione Municipio...</option>';

      if (estadoId && String(estadoId).trim() !== "") {
          const filtrados = municipiosParGlob.filter(m => String(m.id_estado).trim() === String(estadoId).trim());
          if (filtrados.length > 0) {
              filtrados.forEach(m => {
                  const opt = document.createElement('option');
                  opt.value = m.id_municipio;
                  opt.textContent = m.nombre_municipio;
                  if (String(municipioSeleccionado) === String(m.id_municipio)) {
                      opt.selected = true;
                  }
                  munSelect.appendChild(opt);
              });
              munSelect.disabled = false;
              munSelect.removeAttribute('disabled');
          } else {
              munSelect.innerHTML = '<option value="">No hay municipios activos para este estado</option>';
              munSelect.disabled = true;
          }
      } else {
          munSelect.disabled = true;
          munSelect.innerHTML = '<option value="">Seleccione primero el estado...</option>';
      }
  }

  function resetFormularioParroquia() {
      setTimeout(() => {
          const munSelect = document.getElementById('p-municipio');
          if (munSelect) {
              munSelect.disabled = true;
              munSelect.innerHTML = '<option value="">Seleccione primero el estado...</option>';
          }
      }, 50);
  }

  function cargarDatosUpdateParroquia(boton) {
      const estadoId    = boton.getAttribute('data-estadoid') || '';
      const municipioId = boton.getAttribute('data-municipioid') || '';

      document.getElementById('up-id_parroquia').value     = boton.getAttribute('data-id') || '';
      document.getElementById('up-codigo_parroquia').value = boton.getAttribute('data-codigo') || '';
      document.getElementById('up-nombre_parroquia').value = boton.getAttribute('data-nombre') || '';
      document.getElementById('up-estado_parroquia').value = boton.getAttribute('data-estado') || 'Activo';

      const selectEstadoUp = document.getElementById('up-estado_parroquia_geo');
      if (selectEstadoUp) {
          selectEstadoUp.value = estadoId;
          filtrarMunicipiosPorEstado(estadoId, 'up-id_municipio_par', municipioId);
      }
  }

  function cargarDatosConsultaParroquia(boton) {
      document.getElementById('cpar-codigo').textContent    = boton.getAttribute('data-codigo') || 'N/A';
      document.getElementById('cpar-nombre').textContent    = boton.getAttribute('data-nombre') || 'N/A';
      document.getElementById('cpar-municipio').textContent = boton.getAttribute('data-municipio') || 'N/A';
      document.getElementById('cpar-estadonom').textContent = boton.getAttribute('data-estadonom') || 'N/A';
      document.getElementById('cpar-estado').textContent    = boton.getAttribute('data-estado') || 'N/A';
  }

  function filtrarTablaParroquias() {
      const q = (document.getElementById('buscar-parroquia')?.value || '').toLowerCase().trim();
      document.querySelectorAll('#tbody-parroquias tr').forEach(tr => {
          if (tr.cells.length <= 1) return;
          tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
      });
  }

  document.addEventListener('DOMContentLoaded', function () {
      const filas = Array.from(document.querySelectorAll('#tbody-parroquias tr')).filter(tr => tr.cells.length > 1);
      const badge = document.getElementById('total-parroquias');
      if (badge) {
          badge.textContent = filas.length + ' parroquia' + (filas.length !== 1 ? 's' : '');
      }

      // Control de seguridad anti-congelamiento para formularios AJAX
      const formularios = document.querySelectorAll('.FormularioAjax');
      formularios.forEach(form => {
          form.addEventListener('submit', function () {
              // Asegurar que ningún select con valor quede disabled al enviar por POST
              this.querySelectorAll('select:disabled').forEach(sel => {
                  if (sel.value !== "") {
                      sel.disabled = false;
                      sel.removeAttribute('disabled');
                  }
              });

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