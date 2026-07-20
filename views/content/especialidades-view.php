<div class="main-panel w-100">
  <div class="content-wrapper w-100 px-4 py-4" style="background-color: #FAF7EE; min-height: 100vh;">

    <!-- HEADER -->
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
      <div class="d-flex align-items-center">
        <div style="background:linear-gradient(135deg,#e53935,#c62828);border-radius:12px;width:48px;height:48px;display:flex;align-items:center;justify-content:center;margin-right:16px;box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
          <i class="mdi mdi-certificate" style="font-size:1.6rem;color:#fff"></i>
        </div>
        <div>
          <h3 class="mb-0 font-weight-bold" style="color:#2c3e50">Gestión de Especialidades</h3>
          <p class="text-muted mb-0">Registra las especialidades disponibles para asignar a los docentes</p>
        </div>
      </div>
    </div>
    
    <hr style="margin:14px 0 20px;border-color:#e3e5ef">

    <!-- TABS -->
    <ul class="nav nav-tabs nav-tabs-custom border-bottom-0 mb-0" id="espTabs" role="tablist">
      <li class="nav-item">
        <a class="nav-link active font-weight-bold mr-2" id="tab-crear-esp-link" data-toggle="tab" href="#tab-crear-esp" role="tab" style="color:#c62828;">
          <i class="mdi mdi-plus-circle mr-1"></i> Registrar Especialidad
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link text-muted font-weight-bold" id="tab-lista-esp-link" data-toggle="tab" href="#tab-lista-esp" role="tab">
          <i class="mdi mdi-format-list-bulleted mr-1"></i> Especialidades Registradas
        </a>
      </li>
    </ul>

    <!-- Contenedor Principal de Pestañas -->
    <div class="tab-content bg-white shadow-sm mb-4 p-4" style="border: 1px solid #dee2e6; border-top: none; border-radius: 0 12px 12px 12px;">

      <!-- TAB CREAR ESPECIALIDAD -->
      <div class="tab-pane fade show active" id="tab-crear-esp" role="tabpanel">
        <div class="card border mb-4 shadow-none w-100">
          <div class="card-header bg-white border-bottom py-3">
            <h6 class="text-dark font-weight-bold mb-0">
              <i class="mdi mdi-certificate mr-2" style="color:#c62828"></i>Nueva Especialidad
            </h6>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-5 mb-3">
                <label class="font-weight-bold text-dark">
                  Código de Especialidad <span style="color:#dc3545">*</span>
                </label>
                <input type="text" class="form-control bg-light" id="e-codigo" placeholder="Ej: ESP-SISTEMAS" style="border-radius:8px; height:44px">
                <small class="text-muted">Identificador único</small>
              </div>
              <div class="col-md-7 mb-3">
                <label class="font-weight-bold text-dark">
                  Descripción / Nombre de Especialidad <span style="color:#dc3545">*</span>
                </label>
                <input type="text" class="form-control bg-light" id="e-descripcion" placeholder="Ej: Ingeniero en Sistemas, Licenciado en Educación" style="border-radius:8px; height:44px">
              </div>
              <div class="col-md-12 mb-3">
                <label class="font-weight-bold text-dark">Área de Conocimiento</label>
                <select class="form-control bg-light" id="e-area" style="border-radius:8px; height:44px">
                  <option value="">— Seleccione Área —</option>
                  <option>Ciencias Exactas y Naturales</option>
                  <option>Ingeniería y Tecnología</option>
                  <option>Ciencias Médicas y de la Salud</option>
                  <option>Ciencias Agrícolas</option>
                  <option>Ciencias Sociales</option>
                  <option>Humanidades y Arte</option>
                  <option>Educación</option>
                  <option>Técnico</option>
                  <option>Otro</option>
                </select>
              </div>
            </div>

            <!-- Vista previa -->
            <div id="esp-preview" class="w-100" style="display:none;background:#fce4ec;border:1px solid #f48fb1;border-radius:10px;padding:14px 18px;margin-bottom:16px">
              <p class="mb-2" style="font-weight:600;color:#880e4f"><i class="mdi mdi-eye mr-1"></i>Vista Previa</p>
              <div class="row">
                <div class="col-md-5 mb-2 mb-md-0"><small class="text-muted">Código</small><br><strong id="prev-e-codigo" class="text-dark">—</strong></div>
                <div class="col-md-7"><small class="text-muted">Descripción</small><br><strong id="prev-e-desc" class="text-dark">—</strong></div>
              </div>
            </div>

            <div class="d-flex justify-content-start mt-2">
              <button class="btn btn-danger font-weight-bold px-4 mr-3" onclick="guardarEspecialidad()" style="border-radius:8px;">
                <i class="mdi mdi-content-save mr-1"></i>Guardar Especialidad
              </button>
              <button class="btn btn-light border px-4" onclick="limpiarEspecialidad()" style="border-radius:8px;font-weight:600">
                <i class="mdi mdi-refresh mr-1"></i>Limpiar
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- TAB LISTA ESPECIALIDADES -->
      <div class="tab-pane fade" id="tab-lista-esp" role="tabpanel">
        <div class="card border-0 shadow-none w-100 bg-transparent">
          <div class="card-body p-0">
            <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap">
              <h5 class="font-weight-bold mb-2 mb-md-0 text-dark">Especialidades Disponibles</h5>
              <span id="total-esp" class="badge badge-danger" style="border-radius:20px;padding:6px 14px;font-size:.85rem">0 especialidades</span>
            </div>

            <!-- Buscador -->
            <div class="mb-4">
              <div class="input-group" style="max-width:100%; width:360px;">
                <div class="input-group-prepend">
                  <span class="input-group-text bg-light border-right-0" style="border-radius: 8px 0 0 8px;"><i class="mdi mdi-magnify"></i></span>
                </div>
                <input type="text" class="form-control bg-light border-left-0" id="buscar-esp" placeholder="Buscar especialidad..." oninput="filtrarEspecialidades()" style="border-radius: 0 8px 8px 0; height:44px;">
              </div>
            </div>

            <div id="esp-grid" class="row mx-0 w-100">
              <div class="col-12 text-center text-muted py-5 w-100">
                <i class="mdi mdi-certificate" style="font-size:3rem;opacity:.3"></i>
                <p class="mt-2">No hay especialidades registradas aún</p>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div><!-- /tab-content -->

  </div><!-- /content-wrapper -->
  <?php include __DIR__ . '/../include/footer.php'; ?>
</div>

<?php include __DIR__ . '/../include/script.php'; ?>
<script>
// =====================================================================
// DB helpers
// =====================================================================
function getEspecialidadesDB() { return JSON.parse(localStorage.getItem('especialidades') || '[]'); }
function saveEspecialidadesDB(d) { localStorage.setItem('especialidades', JSON.stringify(d)); }

// =====================================================================
// PREVIEW en tiempo real
// =====================================================================
['e-codigo','e-descripcion'].forEach(id => {
  document.getElementById(id).addEventListener('input', actualizarPreviewEsp);
});

function actualizarPreviewEsp() {
  const codigo = document.getElementById('e-codigo').value.trim();
  const desc   = document.getElementById('e-descripcion').value.trim();
  const prev   = document.getElementById('esp-preview');
  if (codigo || desc) {
    prev.style.display = 'block';
    document.getElementById('prev-e-codigo').textContent = codigo || '—';
    document.getElementById('prev-e-desc').textContent   = desc   || '—';
  } else {
    prev.style.display = 'none';
  }
}

// =====================================================================
// CRUD
// =====================================================================
function guardarEspecialidad() {
  const codigo = document.getElementById('e-codigo').value.trim();
  const desc   = document.getElementById('e-descripcion').value.trim();
  const area   = document.getElementById('e-area').value;
  if (!codigo) { alert('Ingrese el código de especialidad'); return; }
  if (!desc)   { alert('Ingrese la descripción / nombre'); return; }
  const esp = getEspecialidadesDB();
  if (esp.find(e => e.codigo === codigo)) { alert('Ya existe una especialidad con ese código'); return; }
  esp.push({ codigo, descripcion: desc, area, id: 'ESP-' + Date.now() });
  saveEspecialidadesDB(esp);
  limpiarEspecialidad();
  renderEspecialidades();
  document.getElementById('tab-lista-esp-link').click();
  if (typeof toast === 'function') toast('Especialidad registrada', desc, 'success');
}

function limpiarEspecialidad() {
  ['e-codigo','e-descripcion'].forEach(id => document.getElementById(id).value = '');
  document.getElementById('e-area').value = '';
  document.getElementById('esp-preview').style.display = 'none';
}

function eliminarEspecialidad(id) {
  if (!confirm('¿Eliminar esta especialidad?')) return;
  saveEspecialidadesDB(getEspecialidadesDB().filter(e => e.id !== id));
  renderEspecialidades();
}

let _espData = [];

function renderEspecialidades(filtro) {
  _espData = getEspecialidadesDB();
  const grid  = document.getElementById('esp-grid');
  const total = document.getElementById('total-esp');
  const datos = filtro ? _espData.filter(e =>
    e.codigo.toLowerCase().includes(filtro.toLowerCase()) ||
    e.descripcion.toLowerCase().includes(filtro.toLowerCase()) ||
    (e.area||'').toLowerCase().includes(filtro.toLowerCase())
  ) : _espData;

  total.textContent = _espData.length + ' especialidad' + (_espData.length !== 1 ? 'es' : '');

  if (!_espData.length) {
    grid.innerHTML = `<div class="col-12 text-center text-muted py-5 w-100">
      <i class="mdi mdi-certificate" style="font-size:3rem;opacity:.3"></i>
      <p class="mt-2">No hay especialidades registradas aún</p></div>`;
    return;
  }
  if (!datos.length) {
    grid.innerHTML = `<div class="col-12 text-center text-muted py-4 w-100">
      <i class="mdi mdi-magnify" style="font-size:2.5rem;opacity:.3"></i>
      <p class="mt-2">No se encontraron resultados</p></div>`;
    return;
  }

  // Modificación en el grid para diseño responsivo fluido
  grid.innerHTML = datos.map(e => `
    <div class="col-md-6 col-lg-4 mb-4 pl-0 pr-lg-3">
      <div class="card mb-0 h-100 bg-white border-0" style="border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,.05);border-left:5px solid #c62828 !important;">
        <div class="card-body p-4">
          <div class="d-flex justify-content-between align-items-start mb-3">
            <span class="badge badge-danger" style="border-radius:6px;padding:6px 12px;font-size:.78rem;font-weight:bold;">${e.codigo}</span>
            <button class="btn btn-sm btn-light border p-2" onclick="eliminarEspecialidad('${e.id}')" style="border-radius:6px;line-height:1" title="Eliminar">
              <i class="mdi mdi-delete text-danger" style="font-size:.9rem"></i>
            </button>
          </div>
          <h6 class="font-weight-bold mb-2 text-dark" style="font-size:1rem;">${e.descripcion}</h6>
          ${e.area ? `<small class="text-muted d-block mt-2 px-2 py-1 bg-light rounded" style="border: 1px solid #eee;"><i class="mdi mdi-tag-outline mr-1 text-primary"></i>${e.area}</small>` : ''}
        </div>
      </div>
    </div>`).join('');
}

function filtrarEspecialidades() {
  renderEspecialidades(document.getElementById('buscar-esp').value);
}

// =====================================================================
// INIT
// =====================================================================
document.addEventListener('DOMContentLoaded', () => {
  renderEspecialidades();
  document.getElementById('tab-lista-esp-link').addEventListener('click', renderEspecialidades);
});
</script>