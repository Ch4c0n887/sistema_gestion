<div class="page-header d-flex justify-content-between align-items-center mb-4">
  <div>
    <h3 class="page-title font-weight-bold text-dark mb-1">
      <span class="page-title-icon bg-primary text-white mr-2 shadow-sm" style="width:36px;height:36px;display:inline-flex;align-items:center;justify-content:center;border-radius:4px;">
        <i class="mdi mdi-file-document-edit"></i>
      </span>
      Planilla de Inscripción
    </h3>
    <p class="text-muted mb-0 ml-5">Vincule a un estudiante registrado con un curso y lapso</p>
  </div>
</div>

<ul class="nav nav-tabs nav-tabs-custom" id="main-tabs" role="tablist">
  <li class="nav-item">
    <a class="nav-link active" data-toggle="tab" href="#tab-nueva" role="tab">
      <i class="mdi mdi-plus-circle text-primary"></i> Nueva Inscripción
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link" data-toggle="tab" href="#tab-lista" role="tab">
      <i class="mdi mdi-format-list-bulleted text-info"></i> Planillas Registradas
    </a>
  </li>
</ul>

<div class="tab-content border-top-0 bg-white shadow-sm mb-4 pt-4 card-custom">
  
  <div class="tab-pane fade show active" id="tab-nueva" role="tabpanel">
    
    <div class="card border mb-4 mx-4 shadow-sm">
      <div class="card-header bg-white border-bottom">
        <form class="panel FormularioAjax" action="<?php echo APP_URL;?>router/requestUser.php" method="POST" data-form="save" autocomplete="off">
        <h5 class="text-primary font-weight-bold mb-0"><i class="mdi mdi-account-search mr-2"></i>Selección de Estudiante</h5>
       <input type="hidden" name="guardarUsuario" value="1">
      </div>
      <div class="card-body">
        <div class="row align-items-center">
          <div class="col-md-5">
            <label class="font-weight-bold text-dark">Buscar Cédula Estudiante (CF)</label>
            <div class="input-group">
              <input type="text" id="buscar-cedula" class="form-control" placeholder="Ej: V-12345678">
              <div class="input-group-append">
                <button class="btn btn-primary" type="button" onclick="buscarEstudiantePlanilla()">
                  <i class="mdi mdi-magnify"></i> Buscar
                </button>
              </div>
            </div>
          </div>
          <div class="col-md-7">
            <div class="alert alert-info align-items-center mb-0" id="est-found-banner" style="display:none; border-left: 4px solid #E1C074;">
              <i class="mdi mdi-account-check mr-3" style="font-size: 24px;"></i>
              <div>
                <h6 class="mb-0 font-weight-bold" id="est-found-name">—</h6>
                <small id="est-found-cedula">Cédula: —</small>
              </div>
            </div>
            <input type="hidden" id="p-cod-estudiante" name="cod_estudiante">
          </div>
        </div>
      </div>
    </div>

    <div class="card border mb-4 mx-4 shadow-sm">
      <div class="card-header bg-white border-bottom">
        <h5 class="text-primary font-weight-bold mb-0"><i class="mdi mdi-clipboard-text mr-2"></i>Datos de la Planilla</h5>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-md-4 form-group mb-0">
            <label class="font-weight-bold text-dark">Código Planilla (CP)</label>
            <input class="form-control" id="p-codPlanilla" type="text" placeholder="Auto-generado" readonly>
          </div>
          <div class="col-md-4 form-group mb-0">
            <label class="font-weight-bold text-dark">Fecha de Inscripción <span class="text-danger">*</span></label>
            <input class="form-control" id="p-fechaInscripcion" type="date" required>
          </div>
          <div class="col-md-2 form-group mb-0">
            <label class="font-weight-bold text-dark">Turno</label>
            <select class="form-control" id="p-turno" required>
              <option value="">—</option>
              <option>Mañana</option>
              <option>Tarde</option>
              <option>Noche</option>
              <option>Fin de semana</option>
            </select>
          </div>
          <div class="col-md-2 form-group mb-0">
            <label class="font-weight-bold text-dark">Cancelación Ficha</label>
            <select class="form-control border-warning" id="p-cancelacionFicha" required>
              <option value="0">Pendiente</option>
              <option value="1">Cancelado</option>
            </select>
          </div>
        </div>
      </div>
    </div>

    <div class="card border mb-4 mx-4 shadow-sm">
      <div class="card-header bg-white border-bottom pb-0">
        <h5 class="text-primary font-weight-bold mb-3"><i class="mdi mdi-chart-bell-curve-cumulative mr-2"></i>Catálogo de Capacitación (Curso CF)</h5>
      </div>
      <div class="card-body bg-light">
        <div class="row form-row">
          <div class="col-md-4 mb-3">
            <label class="font-weight-bold text-dark">Motor Asociado <span class="text-danger">*</span></label>
            <select class="form-control" id="sel-motor" required>
              <option value="">— Seleccione Motor —</option>
            </select>
            <div id="motor-desc" class="mt-2" style="display:none">
              <p class="text-muted mt-2 mb-0" id="motor-desc-txt" style="font-size:0.85rem; font-style:italic;"></p>
            </div>
          </div>

          <div class="col-md-4 mb-3">
            <label class="font-weight-bold text-dark">Programa <span class="text-danger">*</span></label>
            <select class="form-control" id="sel-programa" disabled required>
              <option value="">— Seleccione Programa —</option>
            </select>
          </div>

          <div class="col-md-4 mb-3">
            <label class="font-weight-bold text-dark">Código de Curso <span class="text-danger">*</span></label>
            <select class="form-control" id="sel-curso" disabled required name="cod_curso">
              <option value="">— Seleccione Curso —</option>
            </select>
          </div>
        </div>
        
        <div class="alert alert-info mt-3 mb-0" id="infoPreview" style="display: none;">
          <i class="mdi mdi-information-outline mr-2" style="font-size: 1.2rem; vertical-align:middle;"></i>
          <strong>Selección actual:</strong> <span id="preview-text">—</span>
        </div>
        
      </div>
    </div>

    <div class="card border mb-4 mx-4 shadow-sm">
      <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
        <h5 class="text-primary font-weight-bold mb-0"><i class="mdi mdi-calendar-range mr-2"></i>Asignar a Lapso</h5>
      </div>
      <div class="card-body">
        <div class="row align-items-center">
          <div class="col-md-6 form-group mb-0">
            <label class="font-weight-bold text-dark">Lapso (CF) <span class="text-danger">*</span></label>
            <select class="form-control" id="p-lapso" name="codigo_lapso" required>
              <option value="">— Seleccione Lapso —</option>
              </select>
            <small class="text-muted d-block mt-2">
              El lapso activo se preselecciona automáticamente.
            </small>
          </div>
          <div class="col-md-6" id="lapso-info-box" style="display:none">
            <div class="alert alert-success d-inline-block px-4 py-2 mb-0" id="lapso-pill-info">
              <i class="mdi mdi-calendar-check"></i> Lapso seleccionado
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="d-flex pb-4 mx-4">
      <button class="btn btn-ocre btn-lg font-weight-bold mr-3" onclick="guardarPlanillaDefinitiva()">
        <i class="mdi mdi-content-save mr-1"></i> Guardar Planilla
      </button>
      <button class="btn btn-secondary btn-lg font-weight-bold" onclick="limpiarPlanilla()">
        <i class="mdi mdi-refresh mr-1"></i> Limpiar
      </button>
    </div>
  </div>
  
  <div class="tab-pane fade" id="tab-lista" role="tabpanel" aria-labelledby="tab-lista-tab">
    <div class="table-responsive p-3">
      <table class="table table-hover table-bordered table-categorizada" id="tabla-planillas">
        <thead>
          <tr>
            <th>Cod Planilla</th>
            <th>Fecha Insc.</th>
            <th>Estudiante (Cédula)</th>
            <th>Curso</th>
            <th>Lapso</th>
            <th>Turno</th>
            <th>Ficha Cancelada</th>
          </tr>
        </thead>
        <tbody id="tbody-planillas">
          <tr><td colspan="7" class="text-center text-muted py-4">Sin planillas registradas</td></tr>
        </tbody>
      </table>
    </div>
  </div>

</div>


<script>
  // --------------------------------------------------------------
  // DATOS COMPLETOS (MOTORES PRODUCTIVOS) - INTACTO
  // --------------------------------------------------------------
  const motoresData = [
      {
          id: "agroalimentario", nombre: "Agroalimentario",
          descripcion: "Fortalecer los procesos agro productivos para acelerar el tránsito hacia la seguridad alimentaria y dinamizar la producción nacional, desde la producción de los campos y el desarrollo de la agricultura urbana y la industria agropecuaria.",
          programas: [
              { nombre: "Artes Culinarias", cursos: ["Cocina Básica", "Cocina Nacional", "Cocina Internacional", "Cocina Alternativa", "Cocina Vegetariana", "Dulcería Criolla", "Panadería y Pastelería", "Repostería", "Cocteles y Pasapalos", "Cocina Avanzada", "Cocina para Eventos", "Conservación de Alimentos", "Confitería", "Elaboración de Productos Lácteos", "Elaboración de Embutidos", "Bartender"] },
              { nombre: "Agroecología", cursos: ["Biofertilizantes y Biocontroladores", "Siembra Urbana", "Viveros", "Cultivos Organopónicos", "Patios Productivos", "Producción de Semillas Orgánicas", "Siembra de Ciclo Corto", "Siembra de Ciclo Largo"] },
              { nombre: "Pecuaria", cursos: ["Pesca Tradicional", "Canículas", "Piscicultura"] }
          ]
      },
      {
          id: "farmaceutico", nombre: "Motor Farmacéutico",
          descripcion: "Fortalecer la producción de medicamentos a fin de satisfacer la demanda nacional con productividad interna.",
          programas: [
              { nombre: "Fórmulas Artesanales", cursos: ["Cosmetología", "Perfumería Artesanal", "Elaboración de Aceites Artesanales", "Elaboración de Productos de Limpieza", "Elaboración de Productos de Higiene Personal"] },
              { nombre: "Plantas Medicinales", cursos: ["Herbalia", "Fitoterapia"] }
          ]
      },
      {
          id: "industrial", nombre: "Motor Industrial",
          descripcion: "Dirigido a dinamizar las actividades industriales de las pequeñas y medianas industrias.",
          programas: [
              { nombre: "Mantenimiento y Reparación de Equipos Electrodomésticos", cursos: ["Reparación y Mantenimiento de Artefactos Eléctricos"] },
              { nombre: "Mecánica de Refrigeración", cursos: ["Mecánica de Máquinas de Coser", "Mantenimiento de Equipos de Uso Personal y Domestico"] },
              { nombre: "Electrónica (Refrigeración Doméstica/Industrial)", cursos: ["Instalación, Mantenimiento y Reparación de Equipos de Refrigeración Doméstica e Industrial"] },
              { nombre: "Electrónica (Básica y Avanzada)", cursos: ["Electrónica Básica", "Electrónica Avanzada", "Reparación de Bombillos", "Reparación de Celulares"] },
              { nombre: "Zapatería y Talabartería", cursos: ["Elaboración y Reparación de Calzado y Carteras", "Talabartería", "Tenería", "Diseño de Accesorios en Cuero y Pieles"] },
              { nombre: "Salud y Belleza Integral", cursos: ["Maquillaje", "Cuidado de Manos y Pies", "Sistema de Uñas", "Peluquería", "Barbería", "Estética Facial y Corporal", "Colorimetría", "Técnicas de Visajismo"] },
              { nombre: "Terapias Alternativas y Complementarias", cursos: ["Masajes Descontracturante", "Masajes Relajantes", "Masajes Reductivo", "Reflexología", "Maderoterapia", "Bambuterapia", "Drenaje Linfático", "Vaciado Venoso", "Terapia de par Biomagnético", "Masaje con Piedras Calientes", "Acupuntura"] },
              { nombre: "Primeros Auxilios", cursos: ["Primeros Auxilios"] },
              { nombre: "Arte Creativo", cursos: ["Repujado", "Bisutería", "Orfebrería", "Alambrismo", "Arreglos y Decoraciones", "Piñatería", "Pintura Sobre Tela", "Pirografiado", "Masa Flexible", "Arcilla", "Confección de Juguetes", "Muñequería", "Diseño con Reciclaje", "Creaciones con Madera", "Dibujo y Pintura", "Vitrales", "Puntillismo", "Cerámica"] },
              { nombre: "Artes Gráficas", cursos: ["Encuadernación", "Restauración de Libros", "Diseño Gráfico", "Estampado", "Serigrafía", "Dibujo Computarizado (Autocad)"] }
          ]
      },
      {
          id: "construccion", nombre: "Construcción",
          descripcion: "Desarrollar las capacidades nacionales para construir viviendas y obras públicas.",
          programas: [
              { nombre: "Mantenimiento General de Viviendas", cursos: ["Reparaciones Eléctricas", "Albañilería", "Plomería", "Instalaciones Sanitarias", "Cerrajería", "Tornería"] },
              { nombre: "Herrería", cursos: ["Soldadura General", "Elaboración de Puertas", "Elaboración Ventanas", "Elaboración de Rejas"] }
          ]
      },
      {
          id: "forestal", nombre: "Forestal",
          descripcion: "Desarrolla la actividad de los aserraderos, carpintería, papel y carbón.",
          programas: [
              { nombre: "Diseño de Jardines y Paisajes", cursos: ["Ornamento de Jardines", "Jardinería", "Floristería", "Paisajes Ornamentales", "Plantas Ornamentales"] },
              { nombre: "Carpintería", cursos: ["Diseño y Fabricación de Muebles", "Ebanistería", "Restauración de Muebles", "Creaciones con Madera", "Tallado en Madera"] }
          ]
      },
      {
          id: "telecom", nombre: "Telecomunicaciones e Informática",
          descripcion: "Desarrollar y democratizar los servicios de telecomunicación e informática.",
          programas: [
              { nombre: "Comunicación Alternativa y Comunitaria", cursos: ["Radio Web", "Cine", "Teatro", "Fotografía", "Televisora Comunal", "Operadores de Audio", "Locución", "Producción Radial", "Uso de Redes Sociales", "Oratoria", "Marketing Digital"] },
              { nombre: "Informática", cursos: ["Diseño de Página Web", "Software", "Reparación de Hardware", "Mantenimiento de Software", "Informática y Ofimática", "Soporte Técnico"] }
          ]
      },
      {
          id: "turismo", nombre: "Turismo",
          descripcion: "Fortalecer el desarrollo turístico local y proyectar al país como opción turística.",
          programas: [
              { nombre: "Turismo", cursos: ["Hotelería y Turismo Regional", "Camarero", "Recreadores", "Animadores", "Promotor de Eventos", "Guía Turístico", "Promotor de Viajes", "Protocolo", "Organización de Eventos"] }
          ]
      },
      {
          id: "banca", nombre: "Motor Banca y Finanza Pública y Privada",
          descripcion: "Conformar un engranaje financiero que dinamice la economía promoviendo estrategias financieras.",
          programas: [
              { nombre: "Servicios Administrativos", cursos: ["Asistente Administrativo", "Asistente Contable", "Asistente de Oficina", "Contabilidad"] }
          ]
      },
      {
          id: "automotriz", nombre: "Motor Automotriz",
          descripcion: "Impulsar el desarrollo del parque vehicular y analizar sus componentes.",
          programas: [
              { nombre: "Mecánica Automotriz", cursos: ["Electricidad Automotriz", "Frenos", "Mecánica Básica"] },
              { nombre: "Mecánica de Moto", cursos: ["Mantenimiento y Reparación de Moto"] }
          ]
      },
      {
          id: "poderpopular", nombre: "Fortalecimiento del Poder Popular",
          descripcion: "Área social orientada al arte, cultura, acción comunitaria, idiomas y deporte.",
          programas: [
              { nombre: "Arte y Patrimonio Cultural", cursos: ["Servicios Creativos", "Promoción y Difusión de las Artes", "Gestión y Gerencia Cultural"] },
              { nombre: "Artes Visuales", cursos: ["Técnicas de Expresión Plástica", "Técnicas de Expresión Gráfica", "Dibujo", "Pintura", "Dibujo Manga", "Dibujo Artístico", "Origami", "Marquetería", "Fotografía"] },
              { nombre: "Artes Literarias", cursos: ["Crónica y Poesía", "Teatro", "Cuenta Cuentos", "Oratoria"] },
              { nombre: "Artes Escénicas", cursos: ["Teatro", "Danza"] },
              { nombre: "Artes Musicales", cursos: ["Ejecución de Instrumentos", "Iniciación al Canto", "Canto Popular", "Coral", "Lenguaje Musical"] },
              { nombre: "Acción Comunitaria", cursos: ["Cartografía Social"] },
              { nombre: "Gestión Pública", cursos: ["Gobierno Electrónico"] },
              { nombre: "Idiomas", cursos: ["Inglés", "Francés", "Lengua de Señas Venezolanas"] },
              { nombre: "Actividad Física y Salud", cursos: ["Bailoterapia", "Salsa Casino", "Yoga", "Ajedrez", "Juegos Ecológicos", "Juegos Tradicionales"] },
              { nombre: "Ambiente y Ecología", cursos: ["Seguridad, Higiene y Ambiente", "Ecología Urbana", "Legislación Ambiental"] }
          ]
      }
  ];

  // Elementos DOM
  const selectMotor = document.getElementById('sel-motor');
  const selectPrograma = document.getElementById('sel-programa');
  const selectCurso = document.getElementById('sel-curso');
  const motorDescDiv = document.getElementById('motor-desc');
  const motorDescTxt = document.getElementById('motor-desc-txt');
  const previewTextSpan = document.getElementById('preview-text');
  const infoPreviewDiv = document.getElementById('infoPreview');
  let currentMotorObj = null;

  document.addEventListener('DOMContentLoaded', () => {
    // Default date
    document.getElementById('p-fechaInscripcion').value = new Date().toISOString().slice(0,10);

    // Inicializar cascada del Catálogo
    populateMotores();
    
    // INTEGRACIÓN CON LAPSOS: Llenar el select y preseleccionar activo
    populateLapsosYPreseleccionar();

    // Lapso info dinámico al cambiar
    document.getElementById('p-lapso').addEventListener('change', function() {
      if(typeof DB === 'undefined') return;
      
      const lapsos = DB.getLapsos() || [];
      const l = lapsos.find(lap => lap.codigoLapso === this.value);
      
      const box = document.getElementById('lapso-info-box');
      if (l) {
        document.getElementById('lapso-pill-info').innerHTML =
          `<i class="mdi mdi-calendar-check mr-1"></i>${l.codigoLapso}: ${l.fechaInicio} → ${l.fechaFin}`;
        box.style.display = 'block';
      } else {
        box.style.display = 'none';
      }
    });

  });

  // Funciones de Cascada (Catálogo) - INTACTO
  function populateMotores() {
      selectMotor.innerHTML = '<option value="">— Seleccione Motor —</option>';
      motoresData.forEach(motor => {
          const option = document.createElement('option');
          option.value = motor.id;
          option.textContent = motor.nombre;
          selectMotor.appendChild(option);
      });
  }

  function resetProgramas(enable = false, keepDisabled = true) {
      selectPrograma.innerHTML = '<option value="">— Seleccione Programa —</option>';
      selectPrograma.disabled = !enable || keepDisabled;
      resetCursos(true);
  }

  function resetCursos(forceDisable = true) {
      selectCurso.innerHTML = '<option value="">— Seleccione Curso —</option>';
      selectCurso.disabled = forceDisable;
      updatePreviewText();
  }

  function updatePreviewText() {
      const ms = selectMotor.options[selectMotor.selectedIndex]?.text || '';
      const ps = selectPrograma.options[selectPrograma.selectedIndex]?.text || '';
      const cs = selectCurso.options[selectCurso.selectedIndex]?.text || '';
      
      if (ms && !ms.includes('Seleccione')) {
          infoPreviewDiv.style.display = 'block';
          if (ps && !ps.includes('Seleccione') && cs && !cs.includes('Seleccione')) {
              previewTextSpan.innerText = `${ms} → ${ps} → ${cs}`;
          } else if (ps && !ps.includes('Seleccione')) {
              previewTextSpan.innerText = `${ms} → ${ps} → (seleccione curso)`;
          } else {
              previewTextSpan.innerText = `${ms} → seleccione programa y curso`;
          }
      } else {
          infoPreviewDiv.style.display = 'none';
      }
  }

  selectMotor.addEventListener('change', function(e) {
      const motorId = e.target.value;
      if (!motorId) {
          resetProgramas(false, true);
          motorDescDiv.style.display = 'none';
          currentMotorObj = null;
          resetCursos(true);
          updatePreviewText();
          return;
      }
      currentMotorObj = motoresData.find(m => m.id === motorId);
      if(currentMotorObj){
          motorDescDiv.style.display = 'block';
          motorDescTxt.innerText = currentMotorObj.descripcion;

          selectPrograma.innerHTML = '<option value="">— Seleccione Programa —</option>';
          currentMotorObj.programas.forEach((prog, idx) => {
              const option = document.createElement('option');
              option.value = `${currentMotorObj.id}|${idx}`;
              option.textContent = prog.nombre;
              selectPrograma.appendChild(option);
          });
          selectPrograma.disabled = false;
          resetCursos(true);
          updatePreviewText();
      }
  });

  selectPrograma.addEventListener('change', function(e) {
      const val = e.target.value;
      if (!val || !currentMotorObj) {
          resetCursos(true);
          updatePreviewText();
          return;
      }
      const parts = val.split('|');
      const progIndex = parseInt(parts[1], 10);
      const progSeleccionado = currentMotorObj.programas[progIndex];
      
      selectCurso.innerHTML = '<option value="">— Seleccione Curso —</option>';
      progSeleccionado.cursos.forEach(curso => {
          const option = document.createElement('option');
          option.value = curso;
          option.textContent = curso;
          selectCurso.appendChild(option);
      });
      selectCurso.disabled = false;
      updatePreviewText();
  });

  // INTEGRACIÓN CON LAPSOS
  function populateLapsosYPreseleccionar() {
    if(typeof DB === 'undefined') return;
    
    const selLapso = document.getElementById('p-lapso');
    selLapso.innerHTML = '<option value="">— Seleccione Lapso —</option>';
    
    const lapsos = DB.getLapsos() || [];
    const hoy = new Date().toISOString().slice(0, 10);
    
    let lapsoActivoValue = null;

    lapsos.forEach(l => {
      const option = document.createElement('option');
      option.value = l.codigoLapso;
      option.textContent = `${l.codigoLapso} (${l.fechaInicio} → ${l.fechaFin})`;
      selLapso.appendChild(option);

      // Determinar si este es el lapso activo y vigente
      if (l.activo && l.fechaInicio <= hoy && l.fechaFin >= hoy) {
        lapsoActivoValue = l.codigoLapso;
      }
    });

    // Si hay un lapso activo, preseleccionarlo y disparar el evento change para mostrar el banner verde
    if (lapsoActivoValue) {
      selLapso.value = lapsoActivoValue;
      // Disparar manualmente el evento change
      selLapso.dispatchEvent(new Event('change'));
    }
  }


  // Lógica Funcional Básica
  function buscarEstudiantePlanilla() {
    const cedula = document.getElementById('buscar-cedula').value.trim();
    if(cedula !== "") {
      document.getElementById('p-cod-estudiante').value = cedula; 
      document.getElementById('est-found-name').textContent = "Estudiante Encontrado (Simulación)";
      document.getElementById('est-found-cedula').textContent = `Cédula: ${cedula}`;
      document.getElementById('est-found-banner').style.display = 'flex';
    } else {
      alert("Ingrese una cédula");
    }
  }

  function limpiarPlanilla() {
    document.getElementById('buscar-cedula').value = '';
    document.getElementById('p-cod-estudiante').value = '';
    document.getElementById('est-found-banner').style.display = 'none';
    
    document.getElementById('p-codPlanilla').value = '';
    document.getElementById('p-fechaInscripcion').value = new Date().toISOString().slice(0,10);
    document.getElementById('p-turno').value = '';
    document.getElementById('p-cancelacionFicha').value = '0';
    
    selectMotor.value = '';
    selectMotor.dispatchEvent(new Event('change')); // resetea cascada
    
    // Repoblar lapsos para que vuelva a preseleccionar el activo
    populateLapsosYPreseleccionar(); 
  }

  function guardarPlanillaDefinitiva() {
    const codEstudiante = document.getElementById('p-cod-estudiante').value;
    const curso = document.getElementById('sel-curso').value;
    const turno = document.getElementById('p-turno').value;
    const lapso = document.getElementById('p-lapso').value;

    if(!codEstudiante) { alert("Debe buscar y seleccionar un estudiante primero"); return; }
    if(!curso) { alert("Debe seleccionar el curso"); return; }
    if(!turno) { alert("Seleccione el turno"); return; }
    if(!lapso) { alert("Debe seleccionar un Lapso"); return; }

    alert(`Planilla Guardada:\nEstudiante: ${codEstudiante}\nCurso: ${curso}\nTurno: ${turno}\nLapso: ${lapso}`);
    limpiarPlanilla();
  }
</script>