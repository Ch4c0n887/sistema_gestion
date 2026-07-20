<!-- PAGE HEADER -->
        <div class="row mb-4">
          <div class="col-12">
            <div class="d-flex align-items-center justify-content-between flex-wrap">
              <div>
                <h3 class="mb-1 font-weight-bold" style="color:#2c3e50">Panel General</h3>
                <p class="text-muted mb-0">Resumen del sistema de inscripciones</p>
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
                  <i class="mdi mdi-transfer" style="font-size:1.6rem;color:#fff"></i>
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
                  <i class="mdi mdi-lightning-bolt text-warning mr-2" style="font-size:1.4rem"></i>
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
                  <i class="mdi mdi-transfer mr-2"></i> Registrar Egreso / Traslado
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
        <div class="card mb-4" style="border:none;border-radius:12px;box-shadow:0 2px 14px rgba(0,0,0,.07)">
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