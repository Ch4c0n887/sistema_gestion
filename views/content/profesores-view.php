
    <div class="main-panel">
      <div class="content-wrapper">
        <div class="row mb-4">
          <div class="col-12">
            <h3 class="text-dark font-weight-bold">Visualización del Personal Docente</h3>
            <p class="text-muted">Personal docente activo categorizado por su respectivo curso dictado</p>
          </div>
        </div>

        <!-- TABLA DE PROFESORES REGISTRADOS -->
        <div class="card border-0 shadow-sm bg-white mt-4" style="border-radius:12px;">
          <div class="card-body">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <h5 class="font-weight-bold mb-0" style="color:#2c3e50">
                <i class="mdi mdi-account-multiple mr-2 text-primary"></i>Profesores Registrados
              </h5>
              <span id="total-profesores" class="badge badge-primary"
                    style="border-radius:20px;padding:6px 14px;font-size:.85rem">0 profesores</span>
            </div>
            <div class="table-responsive">
              <table class="table table-hover table-bordered" id="tabla-profesores">
                <thead class="thead-light">
                  <tr>
                    <th>Cédula</th>
                    <th>Nombres y Apellidos</th>
                    <th>Especialidad</th>
                    <th>Curso / Área</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th class="text-center">Acción</th>
                  </tr>
                </thead>
                <tbody id="tbody-profesores">
                  <tr><td colspan="7" class="text-center text-muted py-4">
                    <i class="mdi mdi-account-outline mr-1"></i>Sin profesores registrados
                  </td></tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

      </div>

    </div>
  </div>
</div>
