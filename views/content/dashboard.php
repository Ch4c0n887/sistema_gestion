<!DOCTYPE html>
<html lang="es">
<?php include_once(__DIR__ . '/../include/head.php'); ?>
<body>
<div class="container-scroller">
  <?php include __DIR__ . '/../include/navbar.php'; ?>

  <div class="container-fluid page-body-wrapper">
    <?php include __DIR__ . '/../include/sidebar.php'; ?>

    <div class="main-panel">
      <div class="content-wrapper">

        <!-- PAGE HEADER -->
        <div class="row mb-4">
          <div class="col-12">
            <div class="d-flex align-items-center justify-content-between flex-wrap">
              <div>
                <h3 class="mb-1 font-weight-bold" style="color:#2c3e50">Panel General</h3>
                <p class="text-muted mb-0">Resumen del sistema de inscripciones </p>
              </div>
              <div>
                <span id="fecha-hoy" class="badge badge-light" style="font-size:.85rem;padding:6px 14px;border-radius:20px;color:#555;border:1px solid #e3e5ef"></span>
              </div>
            </div>
            <hr style="margin:14px 0 0;border-color:#e3e5ef">
          </div>
        </div>

        <!-- STAT CARDS -->
        <div class="row mb-4">
          <div class="col-sm-6 col-xl-3 mb-3">
            <div class="card card-tale text-white" style="background:linear-gradient(135deg,#3f51b5,#5c6bc0);border:none;border-radius:12px">
              <div class="card-body d-flex align-items-center">
                <div style="background:rgba(255,255,255,.2);border-radius:50%;width:52px;height:52px;display:flex;align-items:center;justify-content:center;margin-right:16px">
                  <i class="mdi mdi-account-multiple" style="font-size:1.6rem;color:#fff"></i>
                </div>
                <div>
                  <h3 class="mb-0 font-weight-bold" id="stat-estudiantes">0</h3>
                  <p class="mb-0" style="opacity:.85;font-size:.88rem">Profesores</p>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-xl-3 mb-3">
            <div class="card text-white" style="background:linear-gradient(135deg,#00bcd4,#4dd0e1);border:none;border-radius:12px">
              <div class="card-body d-flex align-items-center">
                <div style="background:rgba(255,255,255,.2);border-radius:50%;width:52px;height:52px;display:flex;align-items:center;justify-content:center;margin-right:16px">
                  <i class="mdi mdi-file-document-edit" style="font-size:1.6rem;color:#fff"></i>
                </div>
                <div>
                  <h3 class="mb-0 font-weight-bold" id="stat-planillas">0</h3>
                  <p class="mb-0" style="opacity:.85;font-size:.88rem">Inscripciones</p>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-xl-3 mb-3">
            <div class="card text-white" style="background:linear-gradient(135deg,#43a047,#66bb6a);border:none;border-radius:12px">
              <div class="card-body d-flex align-items-center">
                <div style="background:rgba(255,255,255,.2);border-radius:50%;width:52px;height:52px;display:flex;align-items:center;justify-content:center;margin-right:16px">
                  <i class="mdi mdi-calendar-check" style="font-size:1.6rem;color:#fff"></i>
                </div>
                <div>
                  <h3 class="mb-0 font-weight-bold" id="stat-lapsos">0</h3>
                  <p class="mb-0" style="opacity:.85;font-size:.88rem">Lapsos</p>
                </div>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-xl-3 mb-3">
            <div class="card text-white" style="background:linear-gradient(135deg,#ff5722,#ff8a65);border:none;border-radius:12px">
              <div class="card-body d-flex align-items-center">
                <div style="background:rgba(255,255,255,.2);border-radius:50%;width:52px;height:52px;display:flex;align-items:center;justify-content:center;margin-right:16px">
                  <i class="mdi mdi-view-dashboard" style="font-size:1.6rem;color:#fff"></i>
                </div>
                <div>
                  <h3 class="mb-0 font-weight-bold" id="stat-egresos">0</h3>
                  <p class="mb-0" style="opacity:.85;font-size:.88rem">Egresos</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- FILA PRINCIPAL -->
        <div class="row">
          <!-- Acciones Rápidas -->
          <div class="col-md-5 mb-4">
            <div class="card h-100" style="border:none;border-radius:12px;box-shadow:0 2px 14px rgba(0,0,0,.07)">
              <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                  <i class="mdi mdi-view-dashboard text-warning mr-2" style="font-size:1.4rem"></i>
                  <h5 class="mb-0 font-weight-bold" style="color:#2c3e50">Acciones Rápidas</h5>
                </div>
                <a href="estudiante.php" class="btn btn-outline-primary w-100 mb-2 text-left" style="border-radius:8px;font-weight:500">
                  <i class="mdi mdi-account-plus mr-2"></i> Registrar Estudiante
                </a>
                <a href="planilla.php" class="btn btn-outline-info w-100 mb-2 text-left" style="border-radius:8px;font-weight:500">
                  <i class="mdi mdi-file-document-edit mr-2"></i> Nueva Inscripción
                </a>
                <a href="lapso.php" class="btn btn-outline-success w-100 mb-2 text-left" style="border-radius:8px;font-weight:500">
                  <i class="mdi mdi-calendar-plus mr-2"></i> Crear Lapso
                </a>
                <a href="egreso.php" class="btn btn-outline-warning w-100 mb-2 text-left" style="border-radius:8px;font-weight:500">
                  <i class="mdi mdi-view-dashboard mr-2"></i> Registrar Egreso / Traslado
                </a>
                <a href="profesor.php" class="btn btn-outline-secondary w-100 text-left" style="border-radius:8px;font-weight:500">
                  <i class="mdi mdi-teach mr-2"></i> Registrar Profesor
                </a>
              </div>
            </div>
          </div>

          <!-- Últimas Inscripciones -->
          <div class="col-md-7 mb-4">
            <div class="card h-100" style="border:none;border-radius:12px;box-shadow:0 2px 14px rgba(0,0,0,.07)">
              <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                  <i class="mdi mdi-history mr-2" style="font-size:1.4rem;color:#3f51b5"></i>
                  <h5 class="mb-0 font-weight-bold" style="color:#2c3e50">Últimas Inscripciones</h5>
                </div>
                <div class="table-responsive">
                  <table class="table table-hover mb-0" style="font-size:.87rem">
                    <thead style="background:#f8f9fa">
                      <tr>
                        <th class="border-0 text-uppercase" style="font-size:.75rem;color:#888;font-weight:700">Estudiante</th>
                        <th class="border-0 text-uppercase" style="font-size:.75rem;color:#888;font-weight:700">Curso</th>
                        <th class="border-0 text-uppercase" style="font-size:.75rem;color:#888;font-weight:700">Lapso</th>
                        <th class="border-0 text-uppercase" style="font-size:.75rem;color:#888;font-weight:700">Estado</th>
                      </tr>
                    </thead>
                    <tbody id="recent-body">
                      <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                          <i class="mdi mdi-information-outline mr-1"></i>Sin inscripciones aún
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- LAPSOS ACTIVOS -->
        <div class="card mb-4" style="border:none;border-radius:12px;box-shadow:0 2px 14px rgba(0,0,0,.07)">
          <div class="card-body">
            <div class="d-flex align-items-center mb-3">
              <i class="mdi mdi-calendar-range mr-2" style="font-size:1.4rem;color:#43a047"></i>
              <h5 class="mb-0 font-weight-bold" style="color:#2c3e50">Lapsos Activos</h5>
            </div>
            <div id="lapsos-activos-container">
              <p class="text-muted text-center py-3 mb-0">
                <i class="mdi mdi-calendar-blank mr-1"></i>No hay lapsos activos.
                <a href="lapso.php">Crear un lapso</a>.
              </p>
            </div>
          </div>
        </div>

        <!-- PROFESORES POR CURSO (mini widget) -->
        <div class="card mb-4" style="border:none;border-radius:12px;box-shadow:0 2px 14px rgb(235, 7, 7)">
          <div class="card-body">
            <div class="d-flex align-items-center mb-3">
              <i class="mdi mdi-teach mr-2" style="font-size:1.4rem;color:#ff5722"></i>
              <h5 class="mb-0 font-weight-bold" style="color:#2c3e50">Profesores Registrados</h5>
            </div>
            <div id="profesores-widget">
              <p class="text-muted text-center py-3 mb-0">
                <i class="mdi mdi-account-outline mr-1"></i>No hay profesores registrados.
                <a href="profesor.php">Registrar uno</a>.
              </p>
            </div>
          </div>
        </div>

      </div><!-- /content-wrapper -->
      <?php include __DIR__ . '/../include/footer.php'; ?>
    </div><!-- /main-panel -->
  </div><!-- /page-body-wrapper -->
</div><!-- /container-scroller -->

<?php include __DIR__ . '/../include/script.php'; ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
  // Fecha de hoy
  const opciones = { weekday:'long', year:'numeric', month:'long', day:'numeric' };
  document.getElementById('fecha-hoy').textContent = new Date().toLocaleDateString('es-VE', opciones);

  // Stats
  const estudiantes = DB.getEstudiantes();
  const planillas   = DB.getPlanillas();
  const lapsos      = DB.getLapsos();
  const profesores  = DB.getProfesores ? DB.getProfesores() : [];
  const egresos     = planillas.filter(p => p.egresado).length;

  document.getElementById('stat-estudiantes').textContent = estudiantes.length;
  document.getElementById('stat-planillas').textContent   = planillas.length;
  document.getElementById('stat-lapsos').textContent      = lapsos.length;
  document.getElementById('stat-egresos').textContent     = egresos;

  // Últimas inscripciones
  const tbody  = document.getElementById('recent-body');
  const recent = [...planillas].reverse().slice(0, 8);
  if (recent.length) {
    tbody.innerHTML = recent.map(p => {
      const est    = DB.getEstudiante(p.cedula);
      const nombre = est ? `${est.nombres} ${est.apellidos}` : p.cedula;
      const bClass = p.egresado ? 'badge-danger' : 'badge-success';
      const bTxt   = p.egresado ? 'Egresado' : 'Activo';
      return `<tr>
        <td>${nombre}</td>
        <td><small class="text-muted">${p.curso}</small></td>
        <td><small class="text-muted">${p.lapso || '—'}</small></td>
        <td><span class="badge ${bClass}" style="border-radius:20px;padding:4px 10px">${bTxt}</span></td>
      </tr>`;
    }).join('');
  }

  // Lapsos activos
  const hoy    = new Date().toISOString().slice(0, 10);
  const activos = lapsos.filter(l => l.fechaInicio <= hoy && l.fechaFin >= hoy);
  if (activos.length) {
    const cont = document.getElementById('lapsos-activos-container');
    cont.innerHTML = `<div class="row">` + activos.map(l => `
      <div class="col-md-4 mb-3">
        <div class="card mb-0" style="background:linear-gradient(135deg,#43a047,#66bb6a);border:none;border-radius:10px;color:#fff">
          <div class="card-body py-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <strong style="font-size:1rem">${l.codigoLapso}</strong>
              <span class="badge badge-light" style="border-radius:20px;color:#43a047">
                <i class="mdi mdi-check-circle"></i> Activo
              </span>
            </div>
            <p class="mb-1" style="font-size:.85rem;opacity:.9">
              <i class="mdi mdi-calendar mr-1"></i>${l.fechaInicio} → ${l.fechaFin}
            </p>
            <p class="mb-0" style="font-size:.85rem;opacity:.85">
              <i class="mdi mdi-account-group mr-1"></i>
              ${DB.getPlanillas().filter(p => p.lapso === l.codigoLapso && !p.egresado).length} inscritos activos
            </p>
          </div>
        </div>
      </div>`).join('') + `</div>`;
  }

  // Profesores widget
  if (profesores.length) {
    const pw = document.getElementById('profesores-widget');
    // Agrupar por curso
    const byCurso = {};
    profesores.forEach(pr => {
      const c = pr.curso || 'Sin asignar';
      if (!byCurso[c]) byCurso[c] = [];
      byCurso[c].push(pr);
    });
    pw.innerHTML = `<div class="row">` + Object.entries(byCurso).slice(0,4).map(([curso, profs]) => `
      <div class="col-md-3 mb-2">
        <div style="background:#f8f9fa;border-radius:8px;padding:12px 14px">
          <div style="font-size:.75rem;font-weight:700;text-transform:uppercase;color:#888;margin-bottom:4px">${curso}</div>
          ${profs.map(p => `<div style="font-size:.87rem;color:#2c3e50">${p.nombres} ${p.apellidos}</div>`).join('')}
        </div>
      </div>`).join('') + `</div>`;
  }
});
</script>
</body>
</html>
