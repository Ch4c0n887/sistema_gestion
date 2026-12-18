<?php
  require_once __DIR__ . '/../../config/APP.php';
  require_once __DIR__ . '/../../config/session.php';
  app_require_authenticated_session();
  app_require_history_access();

  $es_admin_hist = function_exists('app_is_administrator') && app_is_administrator();

  $peticionAjax = false;
  if(file_exists("./controller/userController.php")){
      require_once "./controller/userController.php";
  }else{
      require_once "./controllers/userController.php";
  }
  $ins_usuario = new userController();
  $movimientos = $ins_usuario->obtener_historial_movimientos_controller(0);

  $usuarios_unicos = [];
  $modulos_unicos  = [];
  $acciones_unicas = [];
  $hoy_fecha       = date('Y-m-d');
  $movimientos_hoy = 0;

  foreach ($movimientos as $mov) {
      $uKey = trim((string)($mov['usuario_username'] ?? 'Sistema'));
      if ($uKey !== '' && !in_array($uKey, $usuarios_unicos, true)) {
          $usuarios_unicos[] = $uKey;
      }
      $mKey = trim((string)($mov['modulo'] ?? 'General'));
      if ($mKey !== '' && !in_array($mKey, $modulos_unicos, true)) {
          $modulos_unicos[] = $mKey;
      }
      $aKey = trim((string)($mov['accion'] ?? 'Operación'));
      if ($aKey !== '' && !in_array($aKey, $acciones_unicas, true)) {
          $acciones_unicas[] = $aKey;
      }
      if (substr((string)($mov['fecha_hora'] ?? ''), 0, 10) === $hoy_fecha) {
          $movimientos_hoy++;
      }
  }
  sort($usuarios_unicos);
  sort($modulos_unicos);
  sort($acciones_unicas);
?>

<div class="main-panel w-100">
  <div class="content-wrapper w-100 px-4 py-4 dash-wrapper">

    <!-- Encabezado -->
    <div class="welcome-banner p-3 px-4 mb-4 shadow-sm">
      <div class="d-flex align-items-center justify-content-between flex-wrap">
        <div class="d-flex align-items-center">
          <span class="welcome-icon mr-3 shadow-sm">
            <i class="mdi mdi-history"></i>
          </span>
          <div>
            <h4 class="font-weight-bold text-dark mb-0">Historial Completo de Movimientos</h4>
            <p class="text-muted mb-0 welcome-subtitle">Auditoría total de absolutamente todas las acciones realizadas en todos los módulos del sistema.</p>
          </div>
        </div>
        <div class="mt-2 mt-md-0">
          <span class="badge badge-warning text-dark px-3 py-2 mr-2 font-weight-bold">
            Hoy: <?php echo $movimientos_hoy; ?> mov.
          </span>
          <?php if ($es_admin_hist): ?>
            <a class="btn btn-dash-light btn-sm px-3" href="<?php echo APP_URL; ?>user-list/">
              <i class="mdi mdi-account-multiple mr-1"></i> Lista de Usuarios
            </a>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <section class="dash-card p-4 mb-4">
      <!-- Filtros -->
      <div class="card dash-subcard mb-4 shadow-none">
        <div class="card-header dash-subcard-header">
          <h6 class="text-dark font-weight-bold mb-0">
            <i class="mdi mdi-filter-variant text-warning mr-2"></i>Filtros del Historial
          </h6>
        </div>
        <div class="card-body dash-form">
          <div class="row">
            <div class="col-md-2 form-group">
              <label class="font-weight-bold text-dark">Usuario</label>
              <select class="form-control dash-input" id="fh-usuario" onchange="filtrarHistorialMovimientos()">
                <option value="">— Todos —</option>
                <?php foreach ($usuarios_unicos as $u): ?>
                  <option value="<?php echo htmlspecialchars($u, ENT_QUOTES, 'UTF-8'); ?>">
                    <?php echo htmlspecialchars($u, ENT_QUOTES, 'UTF-8'); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-2 form-group">
              <label class="font-weight-bold text-dark">Módulo</label>
              <select class="form-control dash-input" id="fh-modulo" onchange="filtrarHistorialMovimientos()">
                <option value="">— Todos —</option>
                <?php foreach ($modulos_unicos as $m): ?>
                  <option value="<?php echo htmlspecialchars($m, ENT_QUOTES, 'UTF-8'); ?>">
                    <?php echo htmlspecialchars($m, ENT_QUOTES, 'UTF-8'); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-2 form-group">
              <label class="font-weight-bold text-dark">Acción</label>
              <select class="form-control dash-input" id="fh-accion" onchange="filtrarHistorialMovimientos()">
                <option value="">— Todas —</option>
                <?php foreach ($acciones_unicas as $a): ?>
                  <option value="<?php echo htmlspecialchars($a, ENT_QUOTES, 'UTF-8'); ?>">
                    <?php echo htmlspecialchars($a, ENT_QUOTES, 'UTF-8'); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-2 form-group">
              <label class="font-weight-bold text-dark">Desde</label>
              <input type="date" class="form-control dash-input" id="fh-desde" onchange="filtrarHistorialMovimientos()">
            </div>
            <div class="col-md-2 form-group">
              <label class="font-weight-bold text-dark">Hasta</label>
              <input type="date" class="form-control dash-input" id="fh-hasta" onchange="filtrarHistorialMovimientos()">
            </div>
            <div class="col-md-2 form-group d-flex align-items-end">
              <button type="button" class="btn btn-dash-light btn-block" onclick="limpiarFiltrosHistorial()">
                <i class="mdi mdi-refresh mr-1"></i> Limpiar
              </button>
            </div>
          </div>
        </div>
      </div>

      <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap">
        <h5 class="font-weight-bold mb-2 mb-md-0 text-dark">
          <i class="mdi mdi-clipboard-text text-warning mr-1"></i> Registro Total de Actividad
        </h5>
        <span id="total-movimientos" class="badge dash-badge-pill"><?php echo count($movimientos); ?> movimientos</span>
      </div>

      <div class="mb-4">
        <div class="search-box-dash">
          <i class="mdi mdi-magnify" aria-hidden="true"></i>
          <input type="search" class="form-control" id="buscar-movimiento"
            placeholder="Buscar por usuario, acción, módulo, registro o detalle..." oninput="filtrarHistorialMovimientos()">
        </div>
      </div>

      <div class="table-responsive w-100">
        <table class="table table-hover table-bordered dash-table align-middle w-100">
          <thead>
            <tr>
              <th>Fecha y Hora</th>
              <th>Usuario</th>
              <th>Módulo</th>
              <th class="text-center">Acción</th>
              <th>Detalle del Movimiento</th>
              <th class="text-center">IP</th>
            </tr>
          </thead>
          <tbody id="tbody-historial">
            <?php if (!empty($movimientos)): ?>
              <?php foreach ($movimientos as $mov):
                $fechaRaw   = (string)($mov['fecha_hora'] ?? '');
                $fechaSolo  = substr($fechaRaw, 0, 10);
                $userEsc    = htmlspecialchars($mov['usuario_username'] ?? 'Sistema', ENT_QUOTES, 'UTF-8');
                $nomEsc     = htmlspecialchars($mov['usuario_nombre'] ?? 'Sistema', ENT_QUOTES, 'UTF-8');
                $modEsc     = htmlspecialchars($mov['modulo'] ?? 'General', ENT_QUOTES, 'UTF-8');
                $accRaw     = (string)($mov['accion'] ?? 'Operación');
                $accEsc     = htmlspecialchars($accRaw, ENT_QUOTES, 'UTF-8');
                $detEsc     = htmlspecialchars($mov['detalle'] ?? '', ENT_QUOTES, 'UTF-8');
                $ipEsc      = htmlspecialchars($mov['ip_origen'] ?? '—', ENT_QUOTES, 'UTF-8');

                $accLower = mb_strtolower($accRaw, 'UTF-8');
                if (strpos($accLower, 'deshabilit') !== false || strpos($accLower, 'desactiv') !== false || strpos($accLower, 'elimin') !== false || strpos($accLower, 'bloque') !== false || strpos($accLower, 'archiv') !== false) {
                    $accBadge = 'bg-danger text-white';
                } elseif (strpos($accLower, 'registr') !== false || strpos($accLower, 'habilit') !== false || strpos($accLower, 'activ') !== false || strpos($accLower, 'asign') !== false || strpos($accLower, 'inicio') !== false) {
                    $accBadge = 'bg-success text-white';
                } elseif (strpos($accLower, 'modific') !== false || strpos($accLower, 'actualiz') !== false || strpos($accLower, 'cambi') !== false || strpos($accLower, 'migr') !== false) {
                    $accBadge = 'bg-warning text-dark';
                } else {
                    $accBadge = 'bg-secondary text-white';
                }
              ?>
                <tr class="fila-historial"
                    data-usuario="<?php echo $userEsc; ?>"
                    data-modulo="<?php echo $modEsc; ?>"
                    data-accion="<?php echo $accEsc; ?>"
                    data-fecha="<?php echo htmlspecialchars($fechaSolo, ENT_QUOTES, 'UTF-8'); ?>">
                  <td style="white-space: nowrap;">
                    <span class="font-weight-bold text-dark"><?php echo htmlspecialchars($fechaRaw, ENT_QUOTES, 'UTF-8'); ?></span>
                  </td>
                  <td>
                    <span class="badge badge-light border text-dark font-weight-bold"><?php echo $userEsc; ?></span>
                    <small class="d-block text-muted"><?php echo $nomEsc; ?></small>
                  </td>
                  <td class="font-weight-bold text-dark"><?php echo $modEsc; ?></td>
                  <td class="text-center">
                    <span class="badge <?php echo $accBadge; ?> px-2 py-1"><?php echo $accEsc; ?></span>
                  </td>
                  <td style="white-space: normal; min-width: 260px;"><?php echo $detEsc; ?></td>
                  <td class="text-center"><small class="text-muted"><?php echo $ipEsc; ?></small></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="6" class="text-center text-muted py-5">Todavía no hay movimientos registrados en el historial.</td>
              </tr>
            <?php endif; ?>
            <tr id="sin-resultados-historial" hidden>
              <td colspan="6" class="text-center text-muted py-4">No se encontraron movimientos con los filtros seleccionados.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>

  </div>
</div>

<script>
function filtrarHistorialMovimientos() {
    const fUsuario = document.getElementById('fh-usuario')?.value || '';
    const fModulo  = document.getElementById('fh-modulo')?.value || '';
    const fAccion  = document.getElementById('fh-accion')?.value || '';
    const fDesde   = document.getElementById('fh-desde')?.value || '';
    const fHasta   = document.getElementById('fh-hasta')?.value || '';
    const termino  = (document.getElementById('buscar-movimiento')?.value || '').toLowerCase().trim();

    const filas = Array.from(document.querySelectorAll('#tbody-historial tr.fila-historial'));
    let visibles = 0;

    filas.forEach(tr => {
        const u = tr.getAttribute('data-usuario') || '';
        const m = tr.getAttribute('data-modulo') || '';
        const a = tr.getAttribute('data-accion') || '';
        const f = tr.getAttribute('data-fecha') || '';

        const okUsuario = !fUsuario || u === fUsuario;
        const okModulo  = !fModulo || m === fModulo;
        const okAccion  = !fAccion || a === fAccion;
        const okDesde   = !fDesde || (f !== '' && f >= fDesde);
        const okHasta   = !fHasta || (f !== '' && f <= fHasta);
        const okTexto   = !termino || tr.textContent.toLowerCase().includes(termino);

        if (okUsuario && okModulo && okAccion && okDesde && okHasta && okTexto) {
            tr.style.display = '';
            visibles++;
        } else {
            tr.style.display = 'none';
        }
    });

    const badge = document.getElementById('total-movimientos');
    const vacio = document.getElementById('sin-resultados-historial');
    if (badge) badge.textContent = visibles + ' movimiento' + (visibles !== 1 ? 's' : '');
    if (vacio) vacio.hidden = filas.length === 0 || visibles > 0;
}

function limpiarFiltrosHistorial() {
    document.getElementById('fh-usuario').value = '';
    document.getElementById('fh-modulo').value = '';
    document.getElementById('fh-accion').value = '';
    document.getElementById('fh-desde').value = '';
    document.getElementById('fh-hasta').value = '';
    document.getElementById('buscar-movimiento').value = '';
    if (typeof window.syncSearchableSelects === 'function') {
        window.syncSearchableSelects();
    }
    filtrarHistorialMovimientos();
}
</script>