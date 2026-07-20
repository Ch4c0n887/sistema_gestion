 
    <div class="main-panel">
      <div class="content-wrapper">
        <div class="row mb-4">
          <div class="col-12">
            <h3 class="text-dark font-weight-bold mb-1">Información de Inscritos</h3>
            <p class="text-muted">Filtros ordenados por Motor Asociado, Programas y Curso</p>
          </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 bg-white" style="border-radius:12px;">
          <div class="card-body">
            <div class="row">
              <div class="col-md-4 mb-3">
                <label class="font-weight-bold text-secondary">Motor Asociado</label>
                <select class="form-control" id="filtro-motor" style="border-radius:8px;">
                  <option value="">Todos los Motores</option>
                  </select>
              </div>
              <div class="col-md-4 mb-3">
                <label class="font-weight-bold text-secondary">Programa</label>
                <select class="form-control" id="filtro-programa" style="border-radius:8px;">
                  <option value="">Todos los Programas</option>
                </select>
              </div>
              <div class="col-md-4 mb-3">
                <label class="font-weight-bold text-secondary">Curso</label>
                <select class="form-control" id="filtro-curso" style="border-radius:8px;">
                  <option value="">Todos los Cursos</option>
                </select>
              </div>
            </div>
          </div>
        </div>

        <div class="card border-0 shadow-sm bg-white" style="border-radius:12px;">
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-hover align-middle">
                <thead class="thead-light">
                  <tr>
                    <th>Cédula</th>
                    <th>Estudiante</th>
                    <th>Motor</th>
                    <th>Programa</th>
                    <th>Curso asignado</th>
                  </tr>
                </thead>
                <tbody id="tabla-inscritos-datos">
                  </tbody>
              </table>
            </div>
          </div>
        </div>

      </div>
</html>