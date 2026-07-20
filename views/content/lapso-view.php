<div class="main-panel w-100">
  <div class="content-wrapper w-100 px-4 py-4" style="background-color: #FAF7EE; min-height: 100vh;">
    
    <!-- HEADER -->
    <div class="page-header d-flex justify-content-between align-items-center mb-4">
      <div class="d-flex align-items-center">
        <div style="background:linear-gradient(135deg,#ffb300e0,#E8B828);border-radius:12px;width:48px;height:48px;display:flex;align-items:center;justify-content:center;margin-right:16px;box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
          <i class="mdi mdi-calendar-range" style="font-size:1.6rem;color:#fff"></i>
        </div>
        <div>
          <h3 class="mb-0 font-weight-bold" style="color:#2c3e50">Gestión de Lapsos</h3>
          <p class="text-muted mb-0">Crea y administra los períodos de formación</p>
        </div>
      </div>
    </div>
    
    <hr style="margin:14px 0 20px;border-color:#e3e5ef">

    <!-- LAPSO ACTIVO BANNER -->
    <div id="banner-lapso-activo" style="display:none; border-radius:10px; border-left: 5px solid #28a745;" class="alert alert-success d-flex align-items-center mb-4 shadow-sm bg-white">
      <i class="mdi mdi-calendar-check mr-3 text-success" style="font-size:1.8rem"></i>
      <div>
        <strong class="text-dark">Lapso Activo:</strong> <span id="banner-codigo-activo" class="font-weight-bold text-success"></span>
        &nbsp;<span class="text-muted">|</span>&nbsp; <span id="banner-fechas-activo" class="text-muted" style="font-size:.9rem"></span>
      </div>
    </div>

    <!-- TABS (Alineadas con el estilo de los otros módulos) -->
    <ul class="nav nav-tabs nav-tabs-custom border-bottom-0" id="lapsoTabs" role="tablist">
      <li class="nav-item">
        <a class="nav-link active font-weight-bold" id="tab-crear-link" data-toggle="tab" href="#tab-crear" role="tab" style="color: #d19a22;">
          <i class="mdi mdi-plus-circle mr-1"></i> Crear Lapso
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link text-muted font-weight-bold" id="tab-lista-link" data-toggle="tab" href="#tab-lista" role="tab">
          <i class="mdi mdi-format-list-bulleted mr-1"></i> Lapsos Registrados
        </a>
      </li>
    </ul>

    <!-- Contenedor Principal de Pestañas -->
    <div class="tab-content bg-white shadow-sm mb-4 p-4" style="border: 1px solid #dee2e6; border-top: none;">

      <!-- TAB CREAR LAPSO -->
      <div class="tab-pane fade show active" id="tab-crear" role="tabpanel">
        <div class="card border mb-4 shadow-none w-100">
          <div class="card-header bg-white border-bottom py-3">
            <h6 class="text-dark font-weight-bold mb-0">
              <i class="mdi mdi-calendar-plus mr-2 text-success"></i>Nuevo Lapso
            </h6>
          </div>
          
          <div class="card-body">
            <div class="row">
              <div class="col-md-12 mb-3">
                <label class="font-weight-bold text-dark">
                  Código del Lapso <span style="color:#d19a22">*</span>
                </label>
                <input type="text" class="form-control bg-light" id="l-codigo" placeholder="Ej: LAPSO-2024-I" style="border-radius:8px;">
                <small class="text-muted">Identificador único del lapso</small>
              </div>

              <!-- Atributos del ER: Descripcion de lapso -->
              <div class="col-md-12 mb-3">
                <label class="font-weight-bold text-dark">Descripción del Lapso</label>
                <textarea class="form-control bg-light" id="l-descripcion" rows="2" placeholder="Descripción del período de formación" style="border-radius:8px; resize:none"></textarea>
              </div>

              <!-- Atributos del ER: fecha de lapso (inicio y fin) -->
              <div class="col-md-6 mb-3">
                <label class="font-weight-bold text-dark">
                  Fecha de Inicio <span style="color:#d19a22">*</span>
                </label>
                <input type="date" class="form-control bg-light" id="l-inicio" style="border-radius:8px;">
              </div>
              <div class="col-md-6 mb-3">
                <label class="font-weight-bold text-dark">
                  Fecha de Fin <span style="color:#d19a22">*</span>
                </label>
                <input type="date" class="form-control bg-light" id="l-fin" style="border-radius:8px;">
              </div>

              <!-- Estado activo/inactivo -->
              <div class="col-md-12 mb-3">
                <label class="font-weight-bold text-dark mb-2">Estado del Lapso</label>
                <div class="d-flex align-items-center" style="gap:20px">
                  <div class="custom-control custom-radio">
                    <input type="radio" id="l-activo-si" name="l-estado" value="activo" class="custom-control-input" checked>
                    <label class="custom-control-label font-weight-bold text-success" for="l-activo-si" style="cursor:pointer;">
                      <i class="mdi mdi-check-circle mr-1"></i>Activo
                    </label>
                  </div>
                  <div class="custom-control custom-radio">
                    <input type="radio" id="l-activo-no" name="l-estado" value="inactivo" class="custom-control-input">
                    <label class="custom-control-label font-weight-bold text-secondary" for="l-activo-no" style="cursor:pointer;">
                      <i class="mdi mdi-close-circle mr-1"></i>Inactivo
                    </label>
                  </div>
                </div>
                <small class="text-muted d-block mt-1">Solo un lapso activo se preselecciona automáticamente en las inscripciones</small>
              </div>
            </div>

            <!-- Vista previa del lapso -->
            <div id="lapso-preview" class="w-100" style="display:none; background:#f0f8f0; border:1px solid #c8e6c9; border-radius:10px; padding:14px 18px; margin-bottom:16px;">
              <p class="mb-2" style="font-weight:600;color:#2e7d32"><i class="mdi mdi-eye mr-1"></i>Vista Previa</p>
              <div class="row">
                <div class="col-md-4 mb-2 mb-md-0"><small class="text-muted">Código</small><br><strong id="prev-codigo" class="text-dark">—</strong></div>
                <div class="col-md-4 mb-2 mb-md-0"><small class="text-muted">Inicio</small><br><strong id="prev-inicio" class="text-dark">—</strong></div>
                <div class="col-md-4"><small class="text-muted">Fin</small><br><strong id="prev-fin" class="text-dark">—</strong></div>
              </div>
            </div>

            <div class="d-flex justify-content-start mt-2">
              <button class="btn btn-warning text-dark font-weight-bold px-4 mr-3" onclick="guardarLapso()" style="background-color: #f6c23e; border-color: #f6c23e; border-radius:8px;">
                <i class="mdi mdi-content-save mr-1"></i>Guardar Lapso
              </button>
              <button class="btn btn-light border px-4" onclick="limpiarLapso()" style="border-radius:8px;">
                <i class="mdi mdi-refresh mr-1"></i>Limpiar
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- TAB LISTA LAPSOS -->
      <div class="tab-pane fade" id="tab-lista" role="tabpanel">
        <div class="card border-0 shadow-none w-100 bg-transparent">
          <div class="card-body p-0">
            <div class="d-flex align-items-center justify-content-between mb-4">
              <h5 class="font-weight-bold mb-0 text-dark">Lapsos Registrados</h5>
              <span id="total-lapsos" class="badge bg-warning text-dark font-weight-bold px-3 py-2" style="border-radius:20px; font-size:.9rem;">0 lapsos</span>
            </div>
            <!-- Grid 100% fluido -->
            <div id="lapsos-grid" class="row mx-0 w-100">
              <div class="col-12 text-center text-muted py-5 w-100">
                <i class="mdi mdi-calendar-blank" style="font-size:3rem;opacity:.3"></i>
                <p class="mt-2">No hay lapsos registrados aún</p>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<script>
// El script original se mantiene intacto
// Vista previa en tiempo real
['l-codigo','l-inicio','l-fin'].forEach(id => {
  document.getElementById(id).addEventListener('input', actualizarPreview);
});

function actualizarPreview() {
  const codigo = document.getElementById('l-codigo').value.trim();
  const inicio = document.getElementById('l-inicio').value;
  const fin    = document.getElementById('l-fin').value;
  const prev   = document.getElementById('lapso-preview');
  if (codigo || inicio || fin) {
    prev.style.display = 'block';
    document.getElementById('prev-codigo').textContent = codigo || '—';
    document.getElementById('prev-inicio').textContent = inicio || '—';
    document.getElementById('prev-fin').textContent    = fin    || '—';
  } else {
    prev.style.display = 'none';
  }
}

function guardarLapso() {
  const codigo = document.getElementById('l-codigo').value.trim();
  const inicio = document.getElementById('l-inicio').value;
  const fin    = document.getElementById('l-fin').value;
  const desc   = document.getElementById('l-descripcion').value.trim();
  const estado = document.querySelector('input[name="l-estado"]:checked').value;

  if (!codigo) { alert('El código del lapso es obligatorio'); return; }
  if (!inicio) { alert('Seleccione una fecha de inicio'); return; }
  if (!fin)    { alert('Seleccione una fecha de fin'); return; }
  if (fin < inicio) { alert('La fecha de fin debe ser posterior a la de inicio'); return; }

  const lapsos = DB.getLapsos();
  if (lapsos.find(l => l.codigoLapso === codigo)) {
    alert('Ya existe un lapso con ese código'); return;
  }

  // Si se marca como activo y ya hay un lapso activo, preguntar si desea reemplazarlo
  const activo = estado === 'activo';
  if (activo) {
    const hoy = new Date().toISOString().slice(0, 10);
    const yaActivo = lapsos.find(l => l.activo && l.fechaInicio <= hoy && l.fechaFin >= hoy);
    if (yaActivo) {
      if (!confirm(`Ya existe un lapso activo (${yaActivo.codigoLapso}). ¿Desea marcar este como activo y mantener ambos? (Solo el seleccionado aparecerá como "activo" al inscribir)`)) return;
    }
  }

  DB.saveLapso({
    codigoLapso: codigo,
    fechaInicio: inicio,
    fechaFin:    fin,
    descripcion: desc,
    // Los atributos del ER: Descripcion de lapso, fecha de lapso (inicio/fin), Codigo de lapso
    descripcionLapso: desc,  // alias explícito del ER
    activo: activo
  });
  limpiarLapso();
  renderLapsos();
  mostrarBannerActivo();
  document.getElementById('tab-lista-link').click();
}

function limpiarLapso() {
  ['l-codigo','l-inicio','l-fin','l-descripcion'].forEach(id => {
    document.getElementById(id).value = '';
  });
  document.getElementById('l-activo-si').checked = true;
  document.getElementById('lapso-preview').style.display = 'none';
}

function toggleActivoLapso(codigo) {
  const lapsos = DB.getLapsos();
  const lapso  = lapsos.find(l => l.codigoLapso === codigo);
  if (!lapso) return;
  lapso.activo = !lapso.activo;
  // Guardar todos (reemplazar la lista)
  localStorage.setItem('lapsos', JSON.stringify(lapsos));
  renderLapsos();
  mostrarBannerActivo();
  if (typeof toast === 'function') {
    toast(lapso.activo ? 'Lapso activado' : 'Lapso desactivado', codigo, lapso.activo ? 'success' : 'warning');
  }
}

function mostrarBannerActivo() {
  if (typeof DB === 'undefined') return;
  const hoy    = new Date().toISOString().slice(0, 10);
  const activo = DB.getLapsos().find(l => l.activo && l.fechaInicio <= hoy && l.fechaFin >= hoy);
  const banner = document.getElementById('banner-lapso-activo');
  if (activo) {
    document.getElementById('banner-codigo-activo').textContent = activo.codigoLapso;
    document.getElementById('banner-fechas-activo').textContent = activo.fechaInicio + ' → ' + activo.fechaFin;
    banner.style.display = 'flex';
  } else {
    banner.style.display = 'none';
  }
}

function renderLapsos() {
  if (typeof DB === 'undefined') return;
  const lapsos = DB.getLapsos();
  const grid   = document.getElementById('lapsos-grid');
  document.getElementById('total-lapsos').textContent = lapsos.length + ' lapso' + (lapsos.length !== 1 ? 's' : '');
  const hoy = new Date().toISOString().slice(0, 10);

  if (!lapsos.length) {
    grid.innerHTML = `<div class="col-12 text-center text-muted py-5 w-100">
      <i class="mdi mdi-calendar-blank" style="font-size:3rem;opacity:.3"></i>
      <p class="mt-2">No hay lapsos registrados aún</p></div>`;
    return;
  }

  grid.innerHTML = lapsos.map(l => {
    const enRango = l.fechaInicio <= hoy && l.fechaFin >= hoy;
    const futuro  = l.fechaInicio > hoy;
    const pasado  = l.fechaFin < hoy;

    // Color y etiqueta por estado manual + fechas
    let color, label;
    if (!l.activo) {
      color = '#9e9e9e'; label = 'Inactivo';
    } else if (enRango) {
      color = '#43a047'; label = 'Activo';
    } else if (futuro) {
      color = '#3f51b5'; label = 'Próximo';
    } else {
      color = '#ff7043'; label = 'Finalizado';
    }

    const inscritos = DB.getPlanillas().filter(p => p.lapso === l.codigoLapso && !p.egresado).length;

    return `<div class="col-md-6 col-lg-4 mb-4 pl-0 pr-lg-3">
      <div class="card mb-0 h-100 border-0 bg-white" style="border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,.05);border-left:5px solid ${color} !important;">
        <div class="card-body p-4">
          <div class="d-flex justify-content-between align-items-start mb-3">
            <h5 class="font-weight-bold mb-0 text-dark">${l.codigoLapso}</h5>
            <span class="badge" style="background:${color};color:#fff;border-radius:6px;padding:6px 12px;font-size:.75rem;font-weight:bold;">${label}</span>
          </div>
          ${l.descripcion ? `<p class="text-muted mb-3" style="font-size:.85rem; line-height: 1.4;">${l.descripcion}</p>` : ''}
          
          <div class="bg-light p-2 rounded mb-3" style="font-size:.85rem;color:#444; border: 1px solid #eee;">
            <div class="d-flex justify-content-between mb-1">
              <span><i class="mdi mdi-calendar-start mr-1 text-primary"></i> Inicio:</span> <strong>${l.fechaInicio}</strong>
            </div>
            <div class="d-flex justify-content-between">
              <span><i class="mdi mdi-calendar-end mr-1 text-danger"></i> Fin:</span> <strong>${l.fechaFin}</strong>
            </div>
          </div>
          
          <div class="mb-3 font-weight-bold" style="font-size:.9rem;color:#2c3e50">
            <i class="mdi mdi-account-group mr-1 text-info"></i>${inscritos} inscritos activos
          </div>

          <!-- Toggle activo/inactivo y botones -->
          <div class="mt-auto d-flex align-items-center justify-content-between flex-wrap" style="gap:8px">
            <button class="btn btn-sm ${l.activo ? 'btn-success' : 'btn-outline-secondary'}"
                    onclick="toggleActivoLapso('${l.codigoLapso}')"
                    style="border-radius:6px;font-weight:bold;"
                    title="${l.activo ? 'Marcar como inactivo' : 'Marcar como activo'}">
              <i class="mdi mdi-${l.activo ? 'toggle-switch' : 'toggle-switch-off'} mr-1"></i>
              ${l.activo ? 'Activo' : 'Inactivo'}
            </button>
            <div>
              <a href="inscritos.php?lapso=${encodeURIComponent(l.codigoLapso)}"
                 class="btn btn-sm btn-light border mr-1" style="border-radius:6px;" title="Ver inscritos">
                <i class="mdi mdi-eye text-primary"></i>
              </a>
              <button class="btn btn-sm btn-light border" style="border-radius:6px;" title="Eliminar lapso"
                      onclick="eliminarLapso('${l.codigoLapso}')">
                <i class="mdi mdi-delete text-danger"></i>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>`;
  }).join('');
}

function eliminarLapso(codigo) {
  if (!confirm('¿Eliminar el lapso ' + codigo + '?\nEsto no eliminará las planillas asociadas.')) return;
  DB.deleteLapso(codigo);
  renderLapsos();
  mostrarBannerActivo();
}

document.addEventListener('DOMContentLoaded', () => {
  if (typeof DB !== 'undefined') {
    renderLapsos();
    mostrarBannerActivo();
  }
  const tabLink = document.getElementById('tab-lista-link');
  if(tabLink) {
    tabLink.addEventListener('click', renderLapsos);
  }
});
</script>