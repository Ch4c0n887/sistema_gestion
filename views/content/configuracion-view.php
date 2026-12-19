<?php
  require_once __DIR__ . '/../../config/APP.php';
  require_once __DIR__ . '/../../config/session.php';
  app_require_authenticated_session();

  $peticionAjax = false;
  require_once __DIR__ . '/../../controllers/configuracionController.php';
  $ins_config   = new configuracionController();
  $datos_config = $ins_config->obtener_datos_vista_controller();

  $info_bd         = $datos_config['bd'];
  $es_admin_config = $datos_config['es_administrador'];
  $ultimo_respaldo = $info_bd['ultimo_respaldo'];
?>

<div class="main-panel w-100">
  <div class="content-wrapper w-100 px-4 py-4 dash-wrapper">

    <!-- Encabezado -->
    <div class="welcome-banner p-3 px-4 mb-4 shadow-sm">
      <div class="d-flex align-items-center">
        <span class="welcome-icon mr-3 shadow-sm">
          <i class="mdi mdi-cog-outline"></i>
        </span>
        <div>
          <h4 class="font-weight-bold text-dark mb-0">Configuración</h4>
          <p class="text-muted mb-0 welcome-subtitle">Respaldo de base de datos y manuales del sistema.</p>
        </div>
      </div>
    </div>

    <div class="row">
      <!-- COPIA DE SEGURIDAD (EXPORTAR / IMPORTAR) -->
      <div class="col-lg-7 mb-4 d-flex">
        <section class="dash-card p-4 w-100 d-flex flex-column">
          <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="font-weight-bold text-dark mb-0">
              <i class="mdi mdi-database text-warning mr-1"></i> Copia de Seguridad
            </h5>
            <span class="badge dash-badge-pill">
              <?php echo (int)$info_bd['total_tablas']; ?> tablas &middot; <?php echo htmlspecialchars($info_bd['tamano_mb'], ENT_QUOTES, 'UTF-8'); ?>
            </span>
          </div>

          <p class="text-muted small mb-3">
            Último respaldo:
            <strong class="text-dark">
              <?php if ($ultimo_respaldo): ?>
                <?php echo htmlspecialchars(date('d/m/Y H:i', strtotime($ultimo_respaldo['fecha_hora'])), ENT_QUOTES, 'UTF-8'); ?>
              <?php else: ?>
                Sin registros
              <?php endif; ?>
            </strong>
          </p>

          <?php if ($es_admin_config): ?>
            <!-- Exportar -->
            <div class="card dash-subcard shadow-none mb-3">
              <div class="card-body py-3 d-flex align-items-center justify-content-between flex-wrap">
                <div class="mr-3 mb-2 mb-sm-0">
                  <h6 class="font-weight-bold text-dark mb-0">Exportar base de datos</h6>
                  <small class="text-muted">Descarga un respaldo en formato .sql.</small>
                </div>
                <a href="<?php echo APP_URL; ?>router/requestConfiguracion.php?accion=backup" class="btn btn-dash-primary btn-sm px-3" onclick="notificarDescargaBackup()">
                  <i class="mdi mdi-download mr-1"></i> Exportar
                </a>
              </div>
            </div>

            <!-- Importar -->
            <div class="card dash-subcard shadow-none mb-0">
              <div class="card-body py-3">
                <div class="mb-2">
                  <h6 class="font-weight-bold text-dark mb-0">Importar base de datos</h6>
                  <small class="text-muted">Restaura un archivo .sql guardado anteriormente.</small>
                </div>
                <form id="form-importar-backup" action="<?php echo APP_URL; ?>router/requestConfiguracion.php" method="POST" enctype="multipart/form-data" autocomplete="off">
                  <input type="hidden" name="importarBackup" value="1">
                  <div class="d-flex align-items-center flex-wrap">
                    <input type="file" id="input-archivo-sql" name="archivo_sql" accept=".sql" class="form-control dash-input mr-sm-2 mb-2 mb-sm-0" style="flex: 1 1 220px; padding: 6px 10px; height: auto;" required>
                    <button type="submit" id="btn-importar-sql" class="btn btn-dash-light btn-sm px-3" style="height: 38px;">
                      <i class="mdi mdi-upload mr-1"></i> Importar
                    </button>
                  </div>
                </form>
              </div>
            </div>
          <?php else: ?>
            <div class="alert alert-warning mb-0 py-2 px-3 small">
              <i class="mdi mdi-lock-outline mr-1"></i>
              Solo disponible para usuarios con rol Administrador.
            </div>
          <?php endif; ?>
        </section>
      </div>

      <!-- MANUALES (DESACTIVADOS) -->
      <div class="col-lg-5 mb-4 d-flex">
        <section class="dash-card p-4 w-100 d-flex flex-column">
          <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="font-weight-bold text-dark mb-0">
              <i class="mdi mdi-book-open-page-variant text-warning mr-1"></i> Manuales
            </h5>
            <span class="badge badge-secondary text-white px-2 py-1">No disponibles</span>
          </div>

          <div class="card dash-subcard shadow-none mb-3">
            <div class="card-body py-3 d-flex align-items-center justify-content-between">
              <div class="mr-3">
                <h6 class="font-weight-bold text-dark mb-0">Manual de Usuario</h6>
                <small class="text-muted">Documento PDF</small>
              </div>
              <button type="button" class="btn btn-secondary btn-sm px-3" disabled aria-disabled="true" title="No disponible aún">
                <i class="mdi mdi-download mr-1"></i> Descargar
              </button>
            </div>
          </div>

          <div class="card dash-subcard shadow-none mb-0">
            <div class="card-body py-3 d-flex align-items-center justify-content-between">
              <div class="mr-3">
                <h6 class="font-weight-bold text-dark mb-0">Manual Técnico</h6>
                <small class="text-muted">Documento PDF</small>
              </div>
              <button type="button" class="btn btn-secondary btn-sm px-3" disabled aria-disabled="true" title="No disponible aún">
                <i class="mdi mdi-download mr-1"></i> Descargar
              </button>
            </div>
          </div>
        </section>
      </div>
    </div>

  </div>
</div>

<script>
function notificarDescargaBackup() {
  if (typeof Swal !== 'undefined' && typeof window.crearConfigSwalSistema === 'function') {
    Swal.fire(window.crearConfigSwalSistema({
      title: 'Exportando respaldo',
      text: 'La descarga del archivo .sql comenzará en unos segundos.',
      icon: 'success',
      timer: 2200,
      showConfirmButton: false
    }));
  }
}

document.getElementById('form-importar-backup')?.addEventListener('submit', function (e) {
  e.preventDefault();
  const form = this;
  const input = document.getElementById('input-archivo-sql');
  const btn = document.getElementById('btn-importar-sql');

  if (!input || !input.files || input.files.length === 0) {
    if (typeof Swal !== 'undefined') {
      Swal.fire(window.crearConfigSwalSistema({
        title: 'Sin archivo',
        text: 'Seleccione un archivo .sql antes de continuar.',
        icon: 'warning'
      }));
    }
    return;
  }

  const ejecutarImportacion = function () {
    const data = new FormData(form);
    if (btn) btn.disabled = true;

    fetch(form.getAttribute('action'), {
      method: 'POST',
      body: data,
      credentials: 'same-origin',
      headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
      .then(function (resp) {
        return resp.text().then(function (txt) {
          try {
            return JSON.parse(txt);
          } catch (err) {
            throw new Error('Respuesta inválida del servidor (HTTP ' + resp.status + ').');
          }
        });
      })
      .then(function (alerta) {
        if (typeof window.alertas_ajax === 'function') {
          window.alertas_ajax(alerta, form);
        } else if (alerta && alerta.Alerta === 'recargar') {
          window.location.reload();
        }
      })
      .catch(function (err) {
        if (typeof Swal !== 'undefined') {
          Swal.fire(window.crearConfigSwalSistema({
            title: 'Error',
            text: err && err.message ? err.message : 'No se pudo importar el respaldo.',
            icon: 'error'
          }));
        }
      })
      .finally(function () {
        if (btn) btn.disabled = false;
      });
  };

  if (typeof Swal === 'undefined') {
    if (window.confirm('¿Restaurar la base de datos con este archivo? Se reemplazarán los datos actuales.')) {
      ejecutarImportacion();
    }
    return;
  }

  Swal.fire(window.crearConfigSwalSistema({
    title: '¿Importar respaldo?',
    text: 'Se reemplazarán los datos actuales con el archivo seleccionado.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Importar',
    cancelButtonText: 'Cancelar'
  })).then(function (result) {
    if (result.isConfirmed || result.value) {
      ejecutarImportacion();
    }
  });
});
</script>