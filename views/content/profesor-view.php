<div class="main-panel w-100">
  <div class="content-wrapper w-100 px-4 py-4" style="background-color: #FAF7EE; min-height: 100vh;">

    <!-- HEADER -->
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
      <div class="d-flex align-items-center">
        <div style="background:linear-gradient(135deg,#283593,#3f51b5);border-radius:12px;width:48px;height:48px;display:flex;align-items:center;justify-content:center;margin-right:16px;box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
          <i class="mdi mdi-account-tie" style="font-size:1.6rem;color:#fff"></i>
        </div>
        <div>
          <h3 class="mb-0 font-weight-bold" style="color:#2c3e50">Gestión de Personal Docente</h3>
          <p class="text-muted mb-0">Registro académico y visualización del personal activo en el sistema</p>
        </div>
      </div>
    </div>
    
    <hr style="margin:14px 0 20px;border-color:#e3e5ef">

    <!-- TABS -->
    <ul class="nav nav-tabs nav-tabs-custom border-bottom-0 mb-0" id="profesoresTabs" role="tablist">
      <li class="nav-item">
        <a class="nav-link active font-weight-bold mr-2" id="tab-registro-link" data-toggle="tab" href="#tab-registro" role="tab" style="color:#283593;">
          <i class="mdi mdi-account-plus mr-1"></i> Registro de Personal
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link text-muted font-weight-bold" id="tab-lista-link" data-toggle="tab" href="#tab-lista" role="tab">
          <i class="mdi mdi-account-multiple mr-1"></i> Visualización Docente
        </a>
      </li>
    </ul>

    <!-- Contenedor Principal de Pestañas -->
    <div class="tab-content bg-white shadow-sm mb-4 p-4" style="border: 1px solid #dee2e6; border-top: none; border-radius: 0 12px 12px 12px;">

      <!-- TAB REGISTRO DE DOCENTE -->
      <div class="tab-pane fade show active" id="tab-registro" role="tabpanel">
        <div class="card border-0 shadow-none bg-transparent w-100">
          <div class="card-body p-0">
            <h5 class="text-dark font-weight-bold mb-1">Registro de Personal Docente</h5>
            <p class="text-muted mb-4">Ingrese de forma exacta los datos académicos e institucionales[cite: 12]</p>

            <form id="form-registrar-profesor" class="w-100">
              <div class="row">
                <div class="col-md-4 form-group mb-3">
                  <label class="text-secondary font-weight-bold">Nombres</label>
                  <input type="text" class="form-control bg-light" name="nombres" required style="border-radius:8px;">
                </div>
                <div class="col-md-4 form-group mb-3">
                  <label class="text-secondary font-weight-bold">Apellidos</label>
                  <input type="text" class="form-control bg-light" name="apellidos" required style="border-radius:8px;">
                </div>
                <div class="col-md-4 form-group mb-3">
                  <label class="text-secondary font-weight-bold">Cédula de Identidad</label>
                  <input type="text" class="form-control bg-light" name="cedula" required style="border-radius:8px;">
                </div>
              </div>

              <div class="row">
                <div class="col-md-4 form-group mb-3">
                  <label class="text-secondary font-weight-bold">Fecha de Nacimiento</label>
                  <input type="date" class="form-control bg-light" name="fecha_nacimiento" required style="border-radius:8px;">
                </div>
                <div class="col-md-4 form-group mb-3">
                  <label class="text-secondary font-weight-bold">Sexo</label>
                  <select class="form-control bg-light" name="sexo" style="border-radius:8px;">
                    <option value="M">Masculino</option>
                    <option value="F">Femenino</option>
                  </select>
                </div>
                <div class="col-md-4 form-group mb-3">
                  <label class="text-secondary font-weight-bold">Lugar de Nacimiento</label>
                  <input type="text" class="form-control bg-light" name="lugar_nacimiento" style="border-radius:8px;">
                </div>
              </div>

              <div class="row">
                <div class="col-md-4 form-group mb-3">
                  <label class="text-secondary font-weight-bold">Teléfono de Contacto</label>
                  <input type="text" class="form-control bg-light" name="telefono" style="border-radius:8px;">
                </div>
                <div class="col-md-4 form-group mb-3">
                  <label class="text-secondary font-weight-bold">Correo Electrónico</label>
                  <input type="email" class="form-control bg-light" name="correo" style="border-radius:8px;">
                </div>
                <div class="col-md-4 form-group mb-3">
                  <label class="text-secondary font-weight-bold">Dirección de Habitación</label>
                  <input type="text" class="form-control bg-light" name="direccion" style="border-radius:8px;">
                </div>
              </div>

              <hr class="my-4" style="border-color:#edf2f9">

              <!-- SECCIÓN ACADÉMICA: Especialidad y Área de Formación pobladas desde DB -->
              <div class="row">

                <!-- ESPECIALIDAD -->
                <div class="col-md-6 form-group mb-4">
                  <label class="text-dark font-weight-bold">
                    Especialidad
                    <a href="especialidad.php" class="ml-2" style="font-size:.78rem;font-weight:400" title="Gestionar especialidades">
                      <i class="mdi mdi-cog-outline"></i> Gestionar
                    </a>
                  </label>
                  <select class="form-control bg-light" name="especialidad" id="combo-especialidades" style="border-radius:8px;" required>
                    <option value="">— Seleccione Especialidad —</option>
                  </select>
                  <div id="aviso-sin-especialidades" style="display:none; margin-top:8px;">
                    <small class="text-warning">
                      <i class="mdi mdi-alert-outline mr-1"></i> No hay especialidades registradas.
                      <a href="especialidades" class="text-primary font-weight-bold">Registre una primero</a>.
                    </small>
                  </div>
                </div>

                <!-- ÁREA DE FORMACIÓN -->
                <div class="col-md-6 form-group mb-4">
                  <label class="text-dark font-weight-bold">
                    Área de Formación
                    <a href="area_formacion.php" class="ml-2" style="font-size:.78rem;font-weight:400" title="Gestionar áreas de formación">
                      <i class="mdi mdi-cog-outline"></i> Gestionar
                    </a>
                  </label>
                  <select class="form-control bg-light" name="area_formacion" id="combo-areas" style="border-radius:8px;" required>
                    <option value="">— Seleccione Área de Formación —</option>
                  </select>
                  <div id="aviso-sin-areas" style="display:none; margin-top:8px;">
                    <small class="text-warning">
                      <i class="mdi mdi-alert-outline mr-1"></i> No hay Áreas de Formación vinculadas a cursos.
                      <a href="area" class="text-primary font-weight-bold">Registre un área primero</a>.
                    </small>
                  </div>
                </div>

              </div>

              <!-- Vista previa selección académica -->
              <div id="preview-academico" class="w-100" style="display:none;background:#f0f4ff;border:1px solid #c5cae9;border-radius:10px;padding:14px 18px;margin-bottom:20px">
                <p class="mb-2" style="font-weight:600;color:#283593"><i class="mdi mdi-eye mr-1"></i>Asignación Académica[cite: 12]</p>
                <div class="row">
                  <div class="col-md-6 mb-2 mb-md-0">
                    <small class="text-muted">Especialidad</small><br>
                    <strong id="prev-especialidad" style="color:#2c3e50">—</strong>
                  </div>
                  <div class="col-md-6">
                    <small class="text-muted">Área de Formación / (Curso)</small><br>
                    <strong id="prev-area" style="color:#2c3e50">—</strong>
                  </div>
                </div>
              </div>

              <div class="d-flex justify-content-end mt-3">
                <button type="submit" class="btn btn-success px-5 py-2 font-weight-bold" style="border-radius:8px;">Guardar Registro de Profesor</button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- TAB VISUALIZACIÓN DOCENTE -->
      <div class="tab-pane fade" id="tab-lista" role="tabpanel">
        <div class="card border-0 shadow-none bg-transparent w-100">
          <div class="card-body p-0">
            <h5 class="text-dark font-weight-bold mb-1">Visualización del Personal Docente</h5>
            <p class="text-muted mb-4">Personal docente activo categorizado por su respectivo curso dictado[cite: 11]</p>

            <div class="d-flex align-items-center justify-content-between mb-3">
              <h6 class="font-weight-bold mb-0" style="color:#2c3e50">
                <i class="mdi mdi-account-multiple mr-2 text-primary"></i>Directorio de Profesores
              </h6>
              <span id="total-profesores" class="badge badge-primary" style="border-radius:20px;padding:6px 14px;font-size:.85rem">0 profesores[cite: 11]</span>
            </div>

            <div class="table-responsive w-100" style="border-radius:8px; overflow:hidden; border: 1px solid #e3e5ef;">
              <table class="table table-hover table-bordered align-middle w-100 mb-0" id="tabla-profesores">
                <thead class="bg-light">
                  <tr>
                    <th class="font-weight-bold">Cédula</th>
                    <th class="font-weight-bold">Nombres y Apellidos</th>
                    <th class="font-weight-bold">Especialidad</th>
                    <th class="font-weight-bold">Curso / Área</th>
                    <th class="font-weight-bold">Correo</th>
                    <th class="font-weight-bold">Teléfono</th>
                    <th class="text-center font-weight-bold">Acción</th>
                  </tr>
                </thead>
                <tbody id="tbody-profesores" class="bg-white">
                  <tr>
                    <td colspan="7" class="text-center text-muted py-5">
                      <i class="mdi mdi-account-outline" style="font-size:2rem; opacity:0.5;"></i><br>
                      Sin profesores registrados[cite: 11]
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

    </div><!-- /tab-content -->
  </div><!-- /content-wrapper -->
</div>

<!-- INICIO DEL SCRIPT ORIGINAL -->
<script>
// =====================================================================
// DB helpers para especialidades, cursos y áreas[cite: 12]
// =====================================================================
function getEspecialidadesDB() { return JSON.parse(localStorage.getItem('especialidades') || '[]'); }
function getCursosDB()         { return JSON.parse(localStorage.getItem('af_cursos')       || '[]'); }
function getAreasDB()          { return JSON.parse(localStorage.getItem('af_areas')        || '[]'); }
function getProfesoresDB()     { return JSON.parse(localStorage.getItem('profesores_db')   || '[]'); }
function saveProfesoresDB(d)   { localStorage.setItem('profesores_db', JSON.stringify(d)); }

// =====================================================================
// Poblar combos desde DB[cite: 12]
// =====================================================================
function poblarEspecialidades() {
  const sel  = document.getElementById('combo-especialidades');
  const aviso= document.getElementById('aviso-sin-especialidades');
  const esps = getEspecialidadesDB();
  sel.innerHTML = '<option value="">— Seleccione Especialidad —</option>';
  if (!esps.length) {
    aviso.style.display = 'block';
    sel.disabled = false; // mantener funcional pero vacío
    return;
  }
  aviso.style.display = 'none';
  esps.forEach(e => {
    const op = document.createElement('option');
    op.value       = e.codigo;
    op.textContent = e.descripcion + (e.area ? ' (' + e.area + ')' : '');
    sel.appendChild(op);
  });
}

function poblarAreas() {
  const sel   = document.getElementById('combo-areas');
  const aviso = document.getElementById('aviso-sin-areas');
  const hoy   = new Date().toISOString().slice(0, 10);
  
  let lapsosActivos = [];
  if (typeof DB !== 'undefined') {
    lapsosActivos = DB.getLapsos()
      .filter(l => l.activo && l.fechaInicio <= hoy && l.fechaFin >= hoy)
      .map(l => l.codigoLapso);
  }

  const cursos = getCursosDB();
  const areas  = getAreasDB();

  // Validamos que el curso contenedor del área posea un lapso activo
  const areasFinales = areas.filter(a => {
      const cursoAsociado = cursos.find(c => c.codigo === a.cursoCod);
      if (!cursoAsociado) return false;
      // Si no hay sistema de lapsos configurado, pasa por default. Si lo hay, filtramos.
      if (lapsosActivos.length === 0) return true;
      return !cursoAsociado.lapso || lapsosActivos.includes(cursoAsociado.lapso);
  });

  sel.innerHTML = '<option value="">— Seleccione Área de Formación —</option>';
  if (!areasFinales.length) {
    aviso.style.display = 'block';
  } else {
    aviso.style.display = 'none';
    areasFinales.forEach(a => {
      const cursoAsociado = cursos.find(c => c.codigo === a.cursoCod);
      const op = document.createElement('option');
      op.value       = a.codigo;
      op.textContent = 'Área: ' + a.codigo + ' › (Curso: ' + (cursoAsociado ? cursoAsociado.nombre : 'S/C') + ')';
      sel.appendChild(op);
    });
  }
}

// =====================================================================
// Vista previa selección académica[cite: 12]
// =====================================================================
function actualizarPreviewAcademico() {
  const espSel   = document.getElementById('combo-especialidades');
  const areaSel  = document.getElementById('combo-areas');
  const prev     = document.getElementById('preview-academico');
  const espTxt   = espSel.options[espSel.selectedIndex]?.text || '—';
  const areaTxt  = areaSel.options[areaSel.selectedIndex]?.text || '—';
  if (espSel.value || areaSel.value) {
    prev.style.display = 'block';
    document.getElementById('prev-especialidad').textContent = espSel.value ? espTxt : '—';
    document.getElementById('prev-area').textContent         = areaSel.value ? areaTxt : '—';
  } else {
    prev.style.display = 'none';
  }
}

// =====================================================================
// Guardar profesor[cite: 12]
// =====================================================================
document.getElementById('form-registrar-profesor').addEventListener('submit', function(e) {
  e.preventDefault();
  const form     = this;
  const nombres  = form.nombres.value.trim();
  const apellidos= form.apellidos.value.trim();
  const cedula   = form.cedula.value.trim();
  const espSel   = document.getElementById('combo-especialidades');
  const areaSel  = document.getElementById('combo-areas');

  if (!nombres || !apellidos || !cedula) {
    alert('Nombres, apellidos y cédula son obligatorios'); return;
  }

  const profs = getProfesoresDB();
  if (profs.find(p => p.cedula === cedula)) {
    alert('Ya existe un profesor registrado con esa cédula'); return;
  }

  const espTxt  = espSel.options[espSel.selectedIndex]?.text || espSel.value;
  const areaTxt = areaSel.options[areaSel.selectedIndex]?.text || areaSel.value;

  profs.push({
    id:             'PROF-' + Date.now(),
    nombres,
    apellidos,
    cedula,
    fechaNacimiento: form.fecha_nacimiento.value,
    sexo:            form.sexo.value,
    lugarNacimiento: form.lugar_nacimiento.value,
    telefono:        form.telefono.value,
    correo:          form.correo.value,
    direccion:       form.direccion.value,
    especialidadCod: espSel.value,
    especialidad:    espTxt,
    areaCod:         areaSel.value, // Clave foránea como pide el diagrama
    area:            areaTxt
  });
  saveProfesoresDB(profs);
  form.reset();
  document.getElementById('preview-academico').style.display = 'none';
  renderProfesores();
  
  // Cambiar a la pestaña de lista automáticamente después de guardar
  document.getElementById('tab-lista-link').click();
  
  if (typeof toast === 'function') toast('Profesor registrado', nombres + ' ' + apellidos, 'success');
});

// =====================================================================
// Render tabla[cite: 12]
// =====================================================================
function renderProfesores() {
  const profs = getProfesoresDB();
  const tbody = document.getElementById('tbody-profesores');
  const total = document.getElementById('total-profesores');
  if(total) total.textContent = profs.length + ' profesor' + (profs.length !== 1 ? 'es' : '');
  
  if(!tbody) return; // Validación por si se está en otra vista parcial

  if (!profs.length) {
    tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted py-4"><i class="mdi mdi-account-outline mr-1" style="font-size:1.5rem"></i><br>Sin profesores registrados</td></tr>';
    return;
  }
  tbody.innerHTML = profs.map(p => `
    <tr>
      <td class="font-weight-bold">${p.cedula}</td>
      <td>${p.nombres} ${p.apellidos}</td>
      <td><span class="badge bg-light text-dark border">${p.especialidad || '—'}</span></td>
      <td><small class="text-muted">${p.area || '—'}</small></td>
      <td>${p.correo || '—'}</td>
      <td>${p.telefono || '—'}</td>
      <td class="text-center">
        <button class="btn btn-outline-danger btn-sm p-1" onclick="eliminarProfesor('${p.id}')" style="border-radius:6px" title="Eliminar">
          <i class="mdi mdi-delete"></i>
        </button>
      </td>
    </tr>`).join('');
}

function eliminarProfesor(id) {
  if (!confirm('¿Eliminar este profesor?')) return;
  saveProfesoresDB(getProfesoresDB().filter(p => p.id !== id));
  renderProfesores();
}

// =====================================================================
// INIT[cite: 12]
// =====================================================================
document.addEventListener('DOMContentLoaded', () => {
  poblarEspecialidades();
  poblarAreas();
  renderProfesores();

  document.getElementById('combo-especialidades').addEventListener('change', actualizarPreviewAcademico);
  document.getElementById('combo-areas').addEventListener('change', actualizarPreviewAcademico);
  
  // Refrescar lista al cambiar de pestaña
  document.getElementById('tab-lista-link').addEventListener('click', renderProfesores);
});
</script>