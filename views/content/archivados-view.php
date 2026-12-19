<?php
  require_once __DIR__ . '/../../models/lapsoModel.php';

  $archivados_lista = [];
  $lapsos_activos   = [];
  $lapso_actual     = null;
  $error_archivados = '';

  try {
      $archivados_lista = lapsoModel::listar_archivados_model();
      $lapsos_activos   = lapsoModel::listar_lapsos_activos_model();
      $lapso_actual     = lapsoModel::obtener_lapso_activo_actual_model();
  } catch (Throwable $e) {
      $error_archivados = $e->getMessage();
  }

  // Agrupar planillas archivadas por estudiante para detectar si tiene otra planilla archivada
  $archivadas_por_cedula = [];
  foreach ($archivados_lista as $arItem) {
      $cedKey = trim((string)($arItem['cedula'] ?? ''));
      $codPlItem = (int)($arItem['cod_planilla'] ?? 0);
      if ($cedKey === '' || $codPlItem <= 0) continue;
      $c1Desc = !empty($arItem['nombre_curso_1'])
          ? ($arItem['nombre_curso_1'] . ' (SEC. ' . ($arItem['seccion_curso_1'] ?? 'ÚNICA') . ', ' . ($arItem['turno'] ?? 'MAÑANA') . ')')
          : 'PLANILLA #' . $codPlItem;
      $c2Desc = !empty($arItem['nombre_curso_2'])
          ? (' + ' . $arItem['nombre_curso_2'] . ' (SEC. ' . ($arItem['seccion_curso_2'] ?? 'ÚNICA') . ', ' . ($arItem['turno_2'] ?? 'TARDE') . ')')
          : '';
      $archivadas_por_cedula[$cedKey][] = [
          'cod_planilla' => $codPlItem,
          'desc'         => $c1Desc . $c2Desc
      ];
  }
?>

<div class="main-panel w-100">
  <div class="content-wrapper w-100 px-4 py-4 dash-wrapper">

    <!-- Encabezado alineado -->
    <div class="welcome-banner p-3 px-4 mb-4 shadow-sm">
      <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between">
        <div class="d-flex align-items-center pr-md-3">
          <span class="welcome-icon mr-3 shadow-sm flex-shrink-0">
            <i class="mdi mdi-archive"></i>
          </span>
          <div>
            <h4 class="font-weight-bold text-dark mb-1">Lista de Estudiantes Archivados</h4>
            <p class="text-muted mb-0 welcome-subtitle">Consulta expedientes y planillas en archivo o vuelve a habilitarlos asignándoles el lapso actual.</p>
          </div>
        </div>
        <div class="d-flex align-items-center flex-shrink-0 mt-3 mt-md-0">
          <a href="<?php echo APP_URL; ?>inscritos/" class="btn btn-dash-light btn-sm px-3 mr-2">
            <i class="mdi mdi-account-multiple mr-1"></i> Inscritos
          </a>
          <a href="<?php echo APP_URL; ?>lapso/" class="btn btn-dash-primary btn-sm px-3">
            <i class="mdi mdi-calendar-range mr-1"></i> Gestionar Lapsos
          </a>
        </div>
      </div>
    </div>

    <!-- Banner de Lapso Actual -->
    <?php if ($lapso_actual): ?>
      <div class="alert dash-alert-banner d-flex align-items-center justify-content-between flex-wrap mb-4 shadow-sm">
        <div class="d-flex align-items-center">
          <i class="mdi mdi-calendar-check mr-3 text-success icon-md"></i>
          <div>
            <strong class="text-dark">Lapso Actual Disponible para Reactivación:</strong>
            <span class="text-muted text-uppercase ml-1"><?php echo htmlspecialchars($lapso_actual['descripcion_lapso'] ?? '', ENT_QUOTES, 'UTF-8'); ?></span>
          </div>
        </div>
        <span class="badge bg-success text-white px-3 py-1 mt-2 mt-md-0 text-uppercase">Activo</span>
      </div>
    <?php else: ?>
      <div class="alert alert-warning d-flex align-items-center justify-content-between flex-wrap mb-4 shadow-sm">
        <div class="d-flex align-items-center">
          <i class="mdi mdi-alert mr-2 icon-md"></i>
          <div>
            <strong>No hay ningún Lapso Académico activo.</strong> Habilita o crea un lapso actual antes de reincorporar estudiantes archivados.
          </div>
        </div>
        <a href="<?php echo APP_URL; ?>lapso/" class="btn btn-sm btn-warning text-dark font-weight-bold mt-2 mt-md-0">Ir a Lapsos</a>
      </div>
    <?php endif; ?>

    <?php if ($error_archivados !== ''): ?>
      <div class="alert alert-danger" role="alert">
        No se pudo cargar la lista de archivados: <?php echo htmlspecialchars($error_archivados, ENT_QUOTES, 'UTF-8'); ?>
      </div>
    <?php endif; ?>

    <!-- Tarjeta principal -->
    <section class="dash-card p-4 mb-4">
      <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between mb-3">
        <div class="pr-md-3">
          <h5 class="font-weight-bold mb-1 text-dark">
            <i class="mdi mdi-folder-account text-warning mr-1"></i> Expedientes y Planillas en Archivo
          </h5>
          <p class="text-muted small mb-0">Al habilitar un registro, puedes mudar solo la planilla seleccionada o incluir también la otra si el estudiante tiene dos.</p>
        </div>
        <span id="total-archivados" class="badge dash-badge-pill mt-2 mt-md-0 flex-shrink-0 text-uppercase">
          <?php echo count($archivados_lista); ?> archivados
        </span>
      </div>

      <div class="mb-4">
        <div class="search-box-dash" style="max-width: 520px; width: 100%;">
          <i class="mdi mdi-magnify"></i>
          <input type="search" class="form-control text-uppercase" id="buscar-archivado"
            placeholder="BUSCAR POR CÉDULA, NOMBRE, CURSO O LAPSO..." oninput="filtrarTablaArchivados()">
        </div>
      </div>

      <div class="table-responsive w-100">
        <table class="table table-hover table-bordered dash-table align-middle w-100">
          <thead>
            <tr>
              <th style="width: 12%;">CÉDULA</th>
              <th style="width: 22%;">ESTUDIANTE</th>
              <th style="width: 24%;">CURSO(S) EN PLANILLA</th>
              <th style="width: 16%;">LAPSO DE ORIGEN</th>
              <th class="text-center" style="width: 12%;">FECHA ARCHIVADO</th>
              <th class="text-center" style="width: 7%;">ESTADO</th>
              <th class="text-center" style="width: 7%;">ACCIONES</th>
            </tr>
          </thead>
          <tbody id="tbody-archivados">
            <?php if (!empty($archivados_lista)): ?>
              <?php foreach ($archivados_lista as $row):
                $cedRaw  = trim((string)($row['cedula'] ?? ''));
                $cedEsc  = htmlspecialchars($cedRaw, ENT_QUOTES, 'UTF-8');
                $nomComp = trim(($row['apellidos'] ?? '') . ' ' . ($row['nombres'] ?? ''));
                $nomEsc  = htmlspecialchars($nomComp, ENT_QUOTES, 'UTF-8');
                $codPl   = (int)($row['cod_planilla'] ?? 0);
                $cur1    = !empty($row['nombre_curso_1'])
                    ? ($row['nombre_curso_1'] . ' (SEC. ' . ($row['seccion_curso_1'] ?? 'ÚNICA') . ', ' . ($row['turno'] ?? 'MAÑANA') . ')')
                    : 'SIN PLANILLA ASOCIADA';
                $cur2    = !empty($row['nombre_curso_2'])
                    ? ($row['nombre_curso_2'] . ' (SEC. ' . ($row['seccion_curso_2'] ?? 'ÚNICA') . ', ' . ($row['turno_2'] ?? 'TARDE') . ')')
                    : '';
                $lapOrig = htmlspecialchars($row['lapso_origen_nombre'] ?? 'SIN LAPSO', ENT_QUOTES, 'UTF-8');
                $fecArch = htmlspecialchars($row['fecha_archivado'] ?? '—', ENT_QUOTES, 'UTF-8');

                $otrasArchDesc = [];
                foreach ($archivadas_por_cedula[$cedRaw] ?? [] as $oItem) {
                    if ($oItem['cod_planilla'] === $codPl) continue;
                    $otrasArchDesc[] = $oItem['desc'];
                }

                $jsonArc = htmlspecialchars(json_encode([
                    'cedula'            => $cedRaw,
                    'nombre_completo'   => $nomComp,
                    'telefono'          => $row['telefono'] ?? '—',
                    'correo'            => $row['correo'] ?? '—',
                    'lugar_nacimiento'  => $row['lugar_nacimiento'] ?? '—',
                    'direccion'         => $row['direccion_habitacion'] ?? '—',
                    'grado'             => $row['grado_instruccion'] ?? '—',
                    'cod_planilla'      => $codPl,
                    'fecha_inscripcion' => $row['fecha_inscripcion'] ?? '—',
                    'curso_1'           => $cur1,
                    'curso_2'           => $cur2 ?: 'NO APLICA',
                    'lapso_origen'      => $row['lapso_origen_nombre'] ?? 'SIN LAPSO',
                    'fecha_archivado'   => $row['fecha_archivado'] ?? '—'
                ], JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');

                $jsonReac = htmlspecialchars(json_encode([
                    'cedula'          => $cedRaw,
                    'nombre'          => $nomComp,
                    'cod_planilla'    => $codPl,
                    'curso_1'         => $cur1,
                    'curso_2'         => $cur2,
                    'cursos_txt'      => $cur1 . ($cur2 ? ' | ' . $cur2 : ''),
                    'lapso_origen'    => $row['lapso_origen_nombre'] ?? 'SIN LAPSO',
                    'tiene_otra_pl'   => !empty($otrasArchDesc),
                    'otras_pl_desc'   => implode(' | ', $otrasArchDesc),
                    'tiene_2_cursos'  => ($cur2 !== '')
                ], JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
              ?>
                <tr class="fila-archivado text-uppercase">
                  <td><span class="badge badge-light border text-dark font-weight-bold"><?php echo $cedEsc; ?></span></td>
                  <td>
                    <strong class="text-dark"><?php echo $nomEsc; ?></strong>
                    <small class="d-block text-muted"><?php echo htmlspecialchars($row['telefono'] ?? '—', ENT_QUOTES, 'UTF-8'); ?></small>
                  </td>
                  <td>
                    <span class="d-block text-dark font-weight-bold"><?php echo htmlspecialchars($cur1, ENT_QUOTES, 'UTF-8'); ?></span>
                    <?php if ($cur2 !== ''): ?>
                      <small class="text-muted d-block">2°: <?php echo htmlspecialchars($cur2, ENT_QUOTES, 'UTF-8'); ?></small>
                    <?php endif; ?>
                  </td>
                  <td><?php echo $lapOrig; ?></td>
                  <td class="text-center"><small class="text-muted"><?php echo $fecArch; ?></small></td>
                  <td class="text-center">
                    <span class="badge bg-secondary text-white px-2 py-1">ARCHIVADO</span>
                  </td>
                  <td class="text-center">
                    <div class="acciones-grupo">
                      <button type="button" class="btn btn-accion-ver"
                              data-archivado="<?php echo $jsonArc; ?>"
                              data-toggle="modal" data-target="#ModalConsultaArchivado"
                              onclick="verDetalleArchivado(this)" title="Visualizar expediente y planilla">
                        <i class="mdi mdi-eye"></i>
                      </button>
                      <button type="button" class="btn btn-accion-estado btn-accion-inactivo"
                              data-reactivar="<?php echo $jsonReac; ?>"
                              data-toggle="modal" data-target="#ModalReactivarArchivado"
                              onclick="prepararReactivacionArchivado(this)"
                              title="Habilitar / Mudar al Lapso Actual"
                              <?php echo !$lapso_actual ? 'disabled' : ''; ?>>
                        <i class="mdi mdi-backup-restore"></i>
                      </button>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="7" class="text-center text-muted py-5">
                  <i class="mdi mdi-archive d-block mb-2 text-warning" style="font-size: 2rem;"></i>
                  NO HAY ESTUDIANTES NI PLANILLAS ARCHIVADOS ACTUALMENTE.
                </td>
              </tr>
            <?php endif; ?>
            <tr id="sin-resultados-archivados" hidden>
              <td colspan="7" class="text-center text-muted py-4">NO SE ENCONTRARON REGISTROS ARCHIVADOS CON ESA BÚSQUEDA.</td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>

  </div>
</div>

<!-- Modal Consultar Archivado -->
<div class="modal fade dash-modal" id="ModalConsultaArchivado" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-eye text-warning mr-1"></i> Detalle del Registro Archivado</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body p-4 text-uppercase">
        <div class="row mb-3">
          <div class="col-md-4"><strong>Cédula:</strong> <br><span id="ca-ced" class="text-dark font-weight-bold"></span></div>
          <div class="col-md-8"><strong>Estudiante:</strong> <br><span id="ca-nom" class="text-dark font-weight-bold"></span></div>
        </div>
        <div class="row mb-3">
          <div class="col-md-4"><strong>Teléfono:</strong> <br><span id="ca-tel" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Correo:</strong> <br><span id="ca-cor" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Grado Instrucción:</strong> <br><span id="ca-grd" class="text-muted"></span></div>
        </div>
        <div class="row mb-3">
          <div class="col-md-6"><strong>Lugar Nacimiento:</strong> <br><span id="ca-lnac" class="text-muted"></span></div>
          <div class="col-md-6"><strong>Dirección:</strong> <br><span id="ca-dir" class="text-muted"></span></div>
        </div>
        <hr class="dash-divider">
        <div class="row mb-3">
          <div class="col-md-6"><strong>Curso Principal:</strong> <br><span id="ca-cur1" class="text-dark font-weight-bold"></span></div>
          <div class="col-md-6"><strong>Segundo Curso:</strong> <br><span id="ca-cur2" class="text-muted"></span></div>
        </div>
        <div class="row mb-0">
          <div class="col-md-4"><strong>Fecha Inscripción:</strong> <br><span id="ca-fins" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Lapso de Origen:</strong> <br><span id="ca-lorig" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Fecha de Archivado:</strong> <br><span id="ca-farch" class="text-muted"></span></div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-dash-light" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Reactivar Archivado -->
<div class="modal fade dash-modal" id="ModalReactivarArchivado" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-backup-restore text-success mr-1"></i> Habilitar Estudiante en Lapso Actual</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <form class="FormularioAjax dash-form" action="<?php echo APP_URL; ?>router/requestLapso.php" method="POST" data-form="update" autocomplete="off">
        <div class="modal-body">
          <input type="hidden" name="reactivarArchivado" value="1">
          <input type="hidden" name="cedula_arch" id="ra-cedula">
          <input type="hidden" name="cod_planilla_arch" id="ra-planilla">

          <div class="mb-3 text-uppercase">
            <strong>Estudiante:</strong><br>
            <span id="ra-nombre" class="text-dark font-weight-bold"></span>
            <small class="d-block text-muted">C.I: <span id="ra-cedula-txt"></span></small>
          </div>
          <div class="mb-3 text-uppercase">
            <strong>Planilla / Curso(s):</strong><br>
            <span id="ra-cursos" class="text-muted"></span>
          </div>
          <div class="mb-3 text-uppercase">
            <strong>Lapso donde fue archivado:</strong><br>
            <span id="ra-lapso-origen" class="text-muted"></span>
          </div>

          <!-- Opción cuando el estudiante tiene otra planilla archivada separada -->
          <div id="ra-bloque-otra-planilla" class="alert dash-preview-box p-3 mb-3" style="display: none;">
            <div class="mb-2">
              <strong class="text-dark"><i class="mdi mdi-information-outline text-warning mr-1"></i>Otra planilla archivada del estudiante:</strong>
              <div id="ra-otras-pl-desc" class="small text-muted text-uppercase mt-1"></div>
            </div>
            <div class="custom-control custom-checkbox mt-2">
              <input type="checkbox" class="custom-control-input" id="ra-incluir-otra" name="incluir_otra_planilla" value="1">
              <label class="custom-control-label font-weight-bold text-dark" for="ra-incluir-otra">
                También habilitar la otra planilla archivada al lapso actual
              </label>
            </div>
            <small class="d-block text-muted mt-1">Si lo dejas desmarcado, solo se habilitara la planilla seleccionada.</small>
          </div>

          <!-- Opción cuando esta planilla archivada contiene 2 cursos -->
          <div id="ra-bloque-dos-cursos" class="form-group mb-3" style="display: none;">
            <label class="font-weight-bold text-dark">¿Qué curso(s) deseas reincoporar al lapso actual?</label>
            <select class="form-control dash-input" name="modo_cursos_reactivar" id="ra-modo-cursos" data-no-search="1">
              <option value="ambos">Ambos cursos de esta planilla</option>
              <option value="solo_1" id="ra-opt-solo-1">Solo 1° Curso</option>
              <option value="solo_2" id="ra-opt-solo-2">Solo 2° Curso</option>
            </select>
            <small class="text-muted d-block mt-1">Si eliges solo uno, el otro curso permanecerá guardado en Archivados.</small>
          </div>

          <div class="form-group mb-0">
            <label class="font-weight-bold text-dark">Asignar al Lapso Actual <span class="text-gold">*</span></label>
            <select class="form-control dash-input text-uppercase" name="codigo_lapso_actual" id="ra-lapso-actual" required>
              <?php if (!empty($lapsos_activos)): ?>
                <?php foreach ($lapsos_activos as $lp): ?>
                  <option value="<?php echo (int)$lp['codigo_lapso']; ?>" selected>
                    <?php echo htmlspecialchars($lp['descripcion_lapso'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                  </option>
                <?php endforeach; ?>
              <?php else: ?>
                <option value="">NO HAY LAPSOS ACTIVOS DISPONIBLES</option>
              <?php endif; ?>
            </select>
            <small class="text-muted d-block mt-1">Al confirmar, el estudiante y la(s) inscripción(es) elegida(s) pasarán a estado Activo en el lapso seleccionado.</small>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-dash-primary" <?php echo !$lapso_actual ? 'disabled' : ''; ?>>
            <i class="mdi mdi-check-circle mr-1"></i> Habilitar y Reincorporar
          </button>
          <button type="button" class="btn btn-dash-light" data-dismiss="modal">Cancelar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function verDetalleArchivado(btn) {
    const d = JSON.parse(btn.getAttribute('data-archivado') || '{}');
    document.getElementById('ca-ced').textContent   = d.cedula || '—';
    document.getElementById('ca-nom').textContent   = d.nombre_completo || '—';
    document.getElementById('ca-tel').textContent   = d.telefono || '—';
    document.getElementById('ca-cor').textContent   = d.correo || '—';
    document.getElementById('ca-grd').textContent   = d.grado || '—';
    document.getElementById('ca-lnac').textContent  = d.lugar_nacimiento || '—';
    document.getElementById('ca-dir').textContent   = d.direccion || '—';
    document.getElementById('ca-cur1').textContent  = d.curso_1 || '—';
    document.getElementById('ca-cur2').textContent  = d.curso_2 || 'NO APLICA';
    document.getElementById('ca-fins').textContent  = d.fecha_inscripcion || '—';
    document.getElementById('ca-lorig').textContent = d.lapso_origen || '—';
    document.getElementById('ca-farch').textContent = d.fecha_archivado || '—';
}

function prepararReactivacionArchivado(btn) {
    const d = JSON.parse(btn.getAttribute('data-reactivar') || '{}');
    document.getElementById('ra-cedula').value              = d.cedula || '';
    document.getElementById('ra-planilla').value            = d.cod_planilla || '0';
    document.getElementById('ra-cedula-txt').textContent    = d.cedula || '—';
    document.getElementById('ra-nombre').textContent        = d.nombre || '—';
    document.getElementById('ra-cursos').textContent        = d.cursos_txt || '—';
    document.getElementById('ra-lapso-origen').textContent  = d.lapso_origen || '—';

    const chkOtra    = document.getElementById('ra-incluir-otra');
    const bloqueOtra = document.getElementById('ra-bloque-otra-planilla');
    const descOtra   = document.getElementById('ra-otras-pl-desc');
    const bloque2Cur = document.getElementById('ra-bloque-dos-cursos');
    const selModo    = document.getElementById('ra-modo-cursos');
    const optSolo1   = document.getElementById('ra-opt-solo-1');
    const optSolo2   = document.getElementById('ra-opt-solo-2');

    if (chkOtra) chkOtra.checked = false;
    if (selModo) selModo.value = 'ambos';

    if (d.tiene_otra_pl) {
        if (descOtra) descOtra.textContent = d.otras_pl_desc || '';
        if (bloqueOtra) bloqueOtra.style.display = 'block';
    } else {
        if (bloqueOtra) bloqueOtra.style.display = 'none';
    }

    if (d.tiene_2_cursos && !d.tiene_otra_pl) {
        if (optSolo1) optSolo1.textContent = 'Solo 1° Curso: ' + (d.curso_1 || '');
        if (optSolo2) optSolo2.textContent = 'Solo 2° Curso: ' + (d.curso_2 || '');
        if (bloque2Cur) bloque2Cur.style.display = 'block';
    } else {
        if (bloque2Cur) bloque2Cur.style.display = 'none';
    }

    if (typeof window.syncSearchableSelects === 'function') {
        window.syncSearchableSelects();
    }
}

function filtrarTablaArchivados() {
    const q = (document.getElementById('buscar-archivado')?.value || '').toLowerCase().trim();
    const filas = Array.from(document.querySelectorAll('#tbody-archivados tr.fila-archivado'));
    let visibles = 0;
    filas.forEach(tr => {
        const ok = tr.textContent.toLowerCase().includes(q);
        tr.style.display = ok ? '' : 'none';
        if (ok) visibles++;
    });
    const badge = document.getElementById('total-archivados');
    const vacio = document.getElementById('sin-resultados-archivados');
    if (badge) badge.textContent = visibles + ' ARCHIVADO' + (visibles !== 1 ? 'S' : '');
    if (vacio) vacio.hidden = filas.length === 0 || visibles > 0;
}
</script>