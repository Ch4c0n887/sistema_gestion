
    
          <div class="col-md-6 grid-margin stretch-card">
            <div class="card border-0 shadow-sm bg-white" style="border-radius:12px;">
              <div class="card-body">
                <h4 class="card-title text-danger"><i class="mdi mdi-swap-horizontal mr-2"></i>Mudar Estudiantes (Egreso)</h4>
                <p class="text-muted small">Transfiere los expedientes de estudiantes activos hacia un nuevo lapso académico.</p>
                <form id="form-mudar-estudiantes" class="mt-4">
                  <div class="form-group mb-3">
                    <label class="text-muted">Lapso de Origen</label>
                    <select class="form-control" name="lapso_origen" style="border-radius:8px;" required></select>
                  </div>
                  <div class="form-group mb-3">
                    <label class="text-muted font-weight-bold text-success">Lapso de Destino</label>
                    <select class="form-control" name="lapso_destino" style="border-radius:8px;" required></select>
                  </div>
                  <div class="form-group mb-4">
                    <label class="text-muted">Filtro de Transferencia</label>
                    <select class="form-control" name="tipo_migracion" style="border-radius:8px;">
                      <option value="todos">Todos los Estudiantes Activos</option>
                      <option value="aprobados">Egresados/Aprobados Solamente</option>
                    </select>
                  </div>
                  <button type="submit" class="btn btn-danger btn-block p-3 font-weight-bold" style="border-radius:8px;">Ejecutar Migración de Datos</button>
                </form>
              </div>
            </div>
          </div>
        </div>

      </div>

