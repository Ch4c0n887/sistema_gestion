<?php
  $peticionAjax = false;
  require_once "./controllers/estudianteController.php";
  $ins_estudiante = new estudianteController();

  $lista_estados_activos = [];
  $lista_municipios_js   = [];
  $lista_parroquias_js   = [];
  $lista_trabajos_act    = [];
  $lista_inst_act        = [];
  $lista_grados_act      = [];

  try {
      $lista_estados_activos = $ins_estudiante->obtener_catalogo_activo("SELECT id_estado, codigo_estado, nombre_estado FROM estado WHERE estado = 'Activo' ORDER BY nombre_estado ASC");
  } catch (Throwable $e) {}

  try {
      $lista_municipios_js = $ins_estudiante->obtener_catalogo_activo("
          SELECT m.id_municipio, m.nombre_municipio, m.id_estado 
          FROM municipio m 
          INNER JOIN estado e ON m.id_estado = e.id_estado 
          WHERE m.estado = 'Activo' AND e.estado = 'Activo' 
          ORDER BY m.nombre_municipio ASC
      ");
  } catch (Throwable $e) {}

  try {
      $lista_parroquias_js = $ins_estudiante->obtener_catalogo_activo("
          SELECT p.id_parroquia, p.nombre_parroquia, p.id_municipio 
          FROM parroquia p 
          INNER JOIN municipio m ON p.id_municipio = m.id_municipio 
          INNER JOIN estado e ON m.id_estado = e.id_estado 
          WHERE p.estado = 'Activo' AND m.estado = 'Activo' AND e.estado = 'Activo' 
          ORDER BY p.nombre_parroquia ASC
      ");
  } catch (Throwable $e) {}

  try {
      $lista_trabajos_act = $ins_estudiante->obtener_catalogo_activo("SELECT id_lugar_trabajo, nombre_lugar_trabajo, sector FROM lugar_trabajo WHERE estado = 'Activo' ORDER BY nombre_lugar_trabajo ASC");
  } catch (Throwable $e) {}

  try {
      $lista_inst_act = $ins_estudiante->obtener_catalogo_activo("SELECT id_institucion, nombre_institucion, tipo_institucion FROM institucion_educativa WHERE estado = 'Activo' ORDER BY nombre_institucion ASC");
  } catch (Throwable $e) {}

  try {
      $lista_grados_act = $ins_estudiante->obtener_catalogo_activo("SELECT id_grado, nombre_grado FROM grado_instruccion WHERE estado = 'Activo' ORDER BY id_grado ASC");
  } catch (Throwable $e) {}
?>

<div class="main-panel w-100">
  <div class="content-wrapper w-100 px-4 py-4 dash-wrapper">

    <!-- Encabezado -->
    <div class="welcome-banner p-3 px-4 mb-4 shadow-sm">
      <div class="d-flex align-items-center">
        <span class="welcome-icon mr-3 shadow-sm">
          <i class="mdi mdi-account-multiple-plus"></i>
        </span>
        <div>
          <h4 class="font-weight-bold text-dark mb-0">Gestión de Estudiantes</h4>
          <p class="text-muted mb-0 welcome-subtitle">Registre y administre los datos personales, territoriales y socioeconómicos</p>
        </div>
      </div>
    </div>

    <!-- Contenedor Principal -->
    <div class="dash-card mb-4">
      <div class="px-4 pt-2 dash-tabs-header">
        <ul class="nav nav-tabs dash-tabs" id="estudiante-tabs" role="tablist">
          <li class="nav-item">
            <a class="nav-link active font-weight-bold" id="tab-nuevo-est-tab" data-toggle="tab" href="#tab-nuevo-est" role="tab">
              <i class="mdi mdi-plus-circle mr-1"></i> Nuevo Estudiante
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link font-weight-bold" id="tab-lista-est-tab" data-toggle="tab" href="#tab-lista-est" role="tab">
              <i class="mdi mdi-format-list-bulleted mr-1"></i> Estudiantes Registrados
            </a>
          </li>
        </ul>
      </div>

      <div class="tab-content dash-tab-content" id="estudiante-tabsContent">
        
        <!-- PESTAÑA 1: NUEVO ESTUDIANTE -->
        <div class="tab-pane fade show active" id="tab-nuevo-est" role="tabpanel">
          <form class="FormularioAjax dash-form" id="formEstudiante" action="<?php echo APP_URL; ?>router/requestEstudiante.php" method="POST" data-form="save" autocomplete="off">
            <input type="hidden" name="guardarEstudiante" value="1">

            <!-- 1. Datos Personales -->
            <div class="card dash-subcard mb-4 shadow-none">
              <div class="card-header dash-subcard-header">
                <h6 class="text-dark font-weight-bold mb-0"><i class="mdi mdi-account-card-details text-warning mr-2"></i>Datos Personales</h6>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-4 form-group">
                    <label class="font-weight-bold text-dark">Cédula <span class="text-gold">*</span></label>
                    <input class="form-control dash-input" name="cedula" id="e-cedula" type="text" inputmode="numeric" pattern="([VE]-?)?[0-9]{6,15}" title="Ingrese solo números o el prefijo V/E seguido de números." required placeholder="Ej: V-12345678">
                  </div>
                  <div class="col-md-4 form-group">
                    <label class="font-weight-bold text-dark">Nombres <span class="text-gold">*</span></label>
                    <input class="form-control dash-input" name="nombres" id="e-nombres" type="text" required placeholder="Nombres">
                  </div>
                  <div class="col-md-4 form-group">
                    <label class="font-weight-bold text-dark">Apellidos <span class="text-gold">*</span></label>
                    <input class="form-control dash-input" name="apellidos" id="e-apellidos" type="text" required placeholder="Apellidos">
                  </div>
                  
                  <div class="col-md-4 form-group">
                    <label class="font-weight-bold text-dark">Fecha de Nacimiento <span class="text-gold">*</span></label>
                    <input class="form-control dash-input" name="fecha_nacimiento" id="e-fechaNacimiento" type="date" required>
                  </div>
                  <div class="col-md-8 form-group">
                    <label class="font-weight-bold text-dark">Sexo <span class="text-gold">*</span></label>
                    <select class="form-control dash-input" name="sexo" id="e-sexo" required>
                      <option value="">— Seleccione —</option>
                      <option value="M">Masculino</option>
                      <option value="F">Femenino</option>
                      <option value="O">Otro</option>
                    </select>
                  </div>

                  <!-- Lugar de Nacimiento: Estado / Municipio / Parroquia -->
                  <div class="col-md-12 mb-2">
                    <label class="font-weight-bold text-dark mb-1">
                      <i class="mdi mdi-map-marker-radius text-warning mr-1"></i>Lugar de Nacimiento (Estado / Municipio / Parroquia)
                    </label>
                  </div>
                  <div class="col-md-4 form-group">
                    <label class="font-weight-bold text-dark">
                      1. Estado <span class="text-gold">*</span>
                      <a href="<?php echo APP_URL; ?>estado/?return_to=estudiante" class="ml-2 dash-link-sm"><i class="mdi mdi-view-dashboard"></i> Gestionar</a>
                    </label>
                    <select class="form-control dash-input" name="id_estado" id="e-id_estado" onchange="filtrarMunicipiosEstudiante(this.value, 'e-id_municipio', 'e-id_parroquia', 'e-lugarNacimiento')" required>
                      <option value="">— Seleccione Estado —</option>
                      <?php foreach ($lista_estados_activos as $est): ?>
                        <option value="<?php echo $est['id_estado']; ?>">
                          <?php echo htmlspecialchars($est['nombre_estado'], ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="col-md-4 form-group">
                    <label class="font-weight-bold text-dark">
                      2. Municipio <span class="text-gold">*</span>
                      <a href="<?php echo APP_URL; ?>municipio/?return_to=estudiante" class="ml-2 dash-link-sm"><i class="mdi mdi-view-dashboard"></i> Gestionar</a>
                    </label>
                    <select class="form-control dash-input" name="id_municipio" id="e-id_municipio" onchange="filtrarParroquiasEstudiante(this.value, 'e-id_parroquia', 'e-id_estado', 'e-lugarNacimiento')" disabled required>
                      <option value="">Seleccione primero el estado...</option>
                    </select>
                  </div>
                  <div class="col-md-4 form-group">
                    <label class="font-weight-bold text-dark">
                      3. Parroquia <span class="text-gold">*</span>
                      <a href="<?php echo APP_URL; ?>parroquia/?return_to=estudiante" class="ml-2 dash-link-sm"><i class="mdi mdi-view-dashboard"></i> Gestionar</a>
                    </label>
                    <select class="form-control dash-input" name="id_parroquia" id="e-id_parroquia" onchange="actualizarTextoLugarNacimiento('e-id_estado', 'e-id_municipio', 'e-id_parroquia', 'e-lugarNacimiento')" disabled required>
                      <option value="">Seleccione primero el municipio...</option>
                    </select>
                  </div>

                  <input type="hidden" name="lugar_nacimiento" id="e-lugarNacimiento">

                  <div class="col-md-4 form-group">
                    <label class="font-weight-bold text-dark">Teléfono</label>
                    <input class="form-control dash-input" name="telefono" id="e-telefono" type="tel" inputmode="numeric" pattern="[0-9]{7,15}" placeholder="04121234567">
                  </div>
                  <div class="col-md-8 form-group">
                    <label class="font-weight-bold text-dark">Correo</label>
                    <input class="form-control dash-input" name="correo" id="e-correo" type="email" placeholder="usuario@correo.com">
                  </div>
                  
                  <div class="col-md-12 form-group mb-0">
                    <label class="font-weight-bold text-dark">Dirección de Habitación</label>
                    <input class="form-control dash-input" name="direccion_habitacion" id="e-direccionHabitacion" type="text" placeholder="Calle, Urb., Municipio…">
                  </div>

                  <div class="col-12 mt-3 mb-2">
                    <h6 class="text-dark font-weight-bold border-bottom pb-2"><i class="mdi mdi-view-dashboard text-warning mr-1"></i>Medidas y Tallas</h6>
                  </div>
                  <div class="col-md-4 form-group">
                    <label class="font-weight-bold text-dark">Lateralidad</label>
                    <input class="form-control dash-input" name="lateralidad" id="e-lateralidad" type="text" maxlength="20" placeholder="Ej: D o I">
                  </div>
                  <div class="col-md-4 form-group">
                    <label class="font-weight-bold text-dark">Peso (kg)</label>
                    <input class="form-control dash-input" name="peso" id="e-peso" type="text" inputmode="decimal" maxlength="6" pattern="[0-9]+([.,][0-9]{1,2})?" data-decimal-field="1" title="Ingrese un peso válido (ej: 69 o 69.50)" placeholder="Ej: 69.50">
                  </div>
                  <div class="col-md-4 form-group">
                    <label class="font-weight-bold text-dark">Estatura (m)</label>
                    <input class="form-control dash-input" name="talla" id="e-talla" type="text" inputmode="decimal" maxlength="4" pattern="[0-9]+([.,][0-9]{1,2})?" data-decimal-field="1" title="Ingrese la estatura en metros con decimal (ej: 1.65 o 1,65)" placeholder="Ej: 1.65">
                  </div>
                  <div class="col-md-4 form-group mb-md-0">
                    <label class="font-weight-bold text-dark">Talla de Camisa</label>
                    <input class="form-control dash-input" name="talla_camisa" id="e-tallaCamisa" type="text" maxlength="15" placeholder="Ej: M, L, XL">
                  </div>
                  <div class="col-md-4 form-group mb-md-0">
                    <label class="font-weight-bold text-dark">Talla de Pantalón</label>
                    <input class="form-control dash-input" name="talla_pantalon" id="e-tallaPantalon" type="text" maxlength="15" placeholder="Ej: 32">
                  </div>
                  <div class="col-md-4 form-group mb-0">
                    <label class="font-weight-bold text-dark">Talla de Zapatos</label>
                    <input class="form-control dash-input" name="talla_zapatos" id="e-tallaZapatos" type="text" maxlength="15" placeholder="Ej: 39">
                  </div>
                </div>
              </div>
            </div>

            <!-- 2. Datos Socioeconómicos y Académicos -->
            <div class="card dash-subcard mb-4 shadow-none">
              <div class="card-header dash-subcard-header">
                <h6 class="text-dark font-weight-bold mb-0"><i class="mdi mdi-briefcase-outline text-warning mr-2"></i>Datos Socioeconómicos y Académicos</h6>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-4 form-group">
                    <label class="font-weight-bold text-dark">Profesión u Oficio</label>
                    <input class="form-control dash-input" name="profesion_oficio" id="e-profesion" type="text" data-letters-only placeholder="Ej: Técnico, Obrero…">
                  </div>
                  <div class="col-md-2 form-group">
                    <label class="font-weight-bold text-dark">¿Trabaja?</label>
                    <select class="form-control dash-input" name="trabaja" id="e-trabaja" onchange="toggleCampoCondicional(this.value, 'e-lugarTrabajo')">
                      <option value="1">Sí</option>
                      <option value="0">No</option>
                    </select>
                  </div>
                  <div class="col-md-6 form-group">
                    <label class="font-weight-bold text-dark">
                      Lugar de Trabajo
                      <a href="<?php echo APP_URL; ?>lugar-trabajo/?return_to=estudiante" class="ml-2 dash-link-sm"><i class="mdi mdi-view-dashboard"></i> Gestionar</a>
                    </label>
                    <select class="form-control dash-input" name="lugar_trabajo" id="e-lugarTrabajo">
                      <option value="No aplica">— Seleccione Lugar de Trabajo —</option>
                      <?php foreach ($lista_trabajos_act as $tr): ?>
                        <option value="<?php echo htmlspecialchars($tr['nombre_lugar_trabajo'], ENT_QUOTES, 'UTF-8'); ?>">
                          <?php echo htmlspecialchars($tr['nombre_lugar_trabajo'] . ' (' . $tr['sector'] . ')', ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>

                  <div class="col-md-3 form-group">
                    <label class="font-weight-bold text-dark">Carga Familiar (N.º)</label>
                    <input class="form-control dash-input" name="carga_familiar" id="e-cargaFamiliar" type="number" min="0" value="0">
                  </div>
                  <div class="col-md-3 form-group">
                    <label class="font-weight-bold text-dark">Religión</label>
                    <input class="form-control dash-input" name="religion" id="e-religion" type="text" data-letters-only placeholder="Ej: Católica…">
                  </div>
                  <div class="col-md-2 form-group">
                    <label class="font-weight-bold text-dark">¿Estudia?</label>
                    <select class="form-control dash-input" name="estudia" id="e-estudia" onchange="toggleCampoCondicional(this.value, 'e-institucion')">
                      <option value="1">Sí</option>
                      <option value="0">No</option>
                    </select>
                  </div>
                  <div class="col-md-4 form-group">
                    <label class="font-weight-bold text-dark">
                      Institución Educativa
                      <a href="<?php echo APP_URL; ?>institucion/?return_to=estudiante" class="ml-2 dash-link-sm"><i class="mdi mdi-view-dashboard"></i> Gestionar</a>
                    </label>
                    <select class="form-control dash-input" name="institucion" id="e-institucion">
                      <option value="Ninguna">— Seleccione Institución Educativa —</option>
                      <?php foreach ($lista_inst_act as $inst): ?>
                        <option value="<?php echo htmlspecialchars($inst['nombre_institucion'], ENT_QUOTES, 'UTF-8'); ?>">
                          <?php echo htmlspecialchars($inst['nombre_institucion'], ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                  <div class="col-md-12 form-group mb-0">
                    <label class="font-weight-bold text-dark">
                      Grado de Instrucción <span class="text-gold">*</span>
                      <a href="<?php echo APP_URL; ?>grado-instruccion/?return_to=estudiante" class="ml-2 dash-link-sm"><i class="mdi mdi-view-dashboard"></i> Gestionar</a>
                    </label>
                    <select class="form-control dash-input" name="grado_instruccion" id="e-gradoInstruccion" required>
                      <option value="">— Seleccione Grado de Instrucción —</option>
                      <?php foreach ($lista_grados_act as $grd): ?>
                        <option value="<?php echo htmlspecialchars($grd['nombre_grado'], ENT_QUOTES, 'UTF-8'); ?>">
                          <?php echo htmlspecialchars($grd['nombre_grado'], ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                </div>
              </div>
            </div>

            <div class="d-flex justify-content-start">
              <button type="submit" class="btn btn-dash-primary px-4 mr-3">
                <i class="mdi mdi-content-save mr-1"></i> Guardar Estudiante
              </button>
              <button type="reset" class="btn btn-dash-light px-4" onclick="resetFormularioEstudiante()">
                <i class="mdi mdi-refresh mr-1"></i> Limpiar
              </button>
            </div>
          </form>
        </div>
        
        <!-- PESTAÑA 2: ESTUDIANTES REGISTRADOS -->
        <div class="tab-pane fade" id="tab-lista-est" role="tabpanel">
          <div class="card border-0 shadow-none w-100 bg-transparent">
            <div class="card-body p-0">
              <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap">
                <h5 class="font-weight-bold mb-2 mb-md-0 text-dark">Estudiantes Registrados</h5>
                <span id="total-estudiantes" class="badge dash-badge-pill">0 estudiantes</span>
              </div>

              <div class="mb-4">
                <div class="search-box-dash">
                  <i class="mdi mdi-magnify"></i>
                  <input type="text" class="form-control" id="buscar-estudiante" placeholder="Buscar estudiante por cédula, nombre o lugar..." oninput="filtrarTablaEstudiantes()">
                </div>
              </div>

              <div class="table-responsive">
                <table class="table table-hover table-bordered table-categorizada dash-table" id="tabla-estudiantes">
                  <thead>
                    <tr>
                      <th class="font-weight-bold">Cédula</th>
                      <th class="font-weight-bold">Apellidos y Nombres</th>
                      <th class="font-weight-bold text-center">Edad</th>
                      <th class="font-weight-bold">Lugar Nacimiento</th>
                      <th class="font-weight-bold">Teléfono</th>
                      <th class="font-weight-bold">Grado Instrucción</th>
                      <th class="font-weight-bold">Lateralidad / Peso / Estatura</th>
                      <th class="font-weight-bold">Camisa / Pantalón / Zapatos</th>
                      <th class="font-weight-bold text-center">Estado</th>
                      <th class="font-weight-bold text-center">Acciones</th>
                    </tr>
                  </thead>
                  <tbody id="tbody-estudiantes">
                    <?php
                      echo $ins_estudiante->lista_estudiante_controller();
                    ?>  
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>

  </div>
</div>

<!-- Modal Modificar Estudiante -->
<div class="modal fade dash-modal" id="ModalModificarEstudiante" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-pencil text-warning mr-1"></i> Modificar Datos del Estudiante</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form class="FormularioAjax dash-form" action="<?php echo APP_URL; ?>router/requestEstudiante.php" method="POST" data-form="update" autocomplete="off">
        <div class="modal-body">
          <input type="hidden" name="actualizarEstudiante" value="1">
          <input type="hidden" name="cedula_up" id="up-cedula">
          
          <h6 class="text-dark font-weight-bold mb-3"><i class="mdi mdi-account-card-details text-warning mr-1"></i> Datos Personales</h6>
          <div class="row">
            <div class="col-md-6 form-group">
              <label class="font-weight-bold text-dark">Nombres <span class="text-gold">*</span></label>
              <input class="form-control dash-input" name="nombres_up" id="up-nombres" type="text" required>
            </div>
            <div class="col-md-6 form-group">
              <label class="font-weight-bold text-dark">Apellidos <span class="text-gold">*</span></label>
              <input class="form-control dash-input" name="apellidos_up" id="up-apellidos" type="text" required>
            </div>
            
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Fecha Nacimiento</label>
              <input class="form-control dash-input" name="fecha_nacimiento_up" id="up-fecha_nacimiento" type="date" required>
            </div>
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Sexo</label>
              <select class="form-control dash-input" name="sexo_up" id="up-sexo">
                <option value="">—</option>
                <option value="M">Masculino</option>
                <option value="F">Femenino</option>
                <option value="O">Otro</option>
              </select>
            </div>

            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">1. Estado</label>
              <select class="form-control dash-input" name="id_estado_up" id="up-id_estado" onchange="filtrarMunicipiosEstudiante(this.value, 'up-id_municipio', 'up-id_parroquia', 'up-lugar_nacimiento')">
                <option value="">— Seleccione Estado —</option>
                <?php foreach ($lista_estados_activos as $est): ?>
                  <option value="<?php echo $est['id_estado']; ?>">
                    <?php echo htmlspecialchars($est['nombre_estado'], ENT_QUOTES, 'UTF-8'); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">2. Municipio</label>
              <select class="form-control dash-input" name="id_municipio_up" id="up-id_municipio" onchange="filtrarParroquiasEstudiante(this.value, 'up-id_parroquia', 'up-id_estado', 'up-lugar_nacimiento')">
                <option value="">— Seleccione Municipio —</option>
              </select>
            </div>
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">3. Parroquia</label>
              <select class="form-control dash-input" name="id_parroquia_up" id="up-id_parroquia" onchange="actualizarTextoLugarNacimiento('up-id_estado', 'up-id_municipio', 'up-id_parroquia', 'up-lugar_nacimiento')">
                <option value="">— Seleccione Parroquia —</option>
              </select>
            </div>

            <div class="col-md-12 form-group">
              <label class="font-weight-bold text-dark">Lugar de Nacimiento</label>
              <input class="form-control dash-input" name="lugar_nacimiento_up" id="up-lugar_nacimiento" type="text" readonly>
            </div>

            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Teléfono</label>
              <input class="form-control dash-input" name="telefono_up" id="up-telefono" type="tel" inputmode="numeric" pattern="[0-9]{7,15}">
            </div>
            <div class="col-md-8 form-group">
              <label class="font-weight-bold text-dark">Correo</label>
              <input class="form-control dash-input" name="correo_up" id="up-correo" type="email">
            </div>
            
            <div class="col-md-12 form-group">
              <label class="font-weight-bold text-dark">Dirección de Habitación</label>
              <input class="form-control dash-input" name="direccion_habitacion_up" id="up-direccion" type="text">
            </div>
            <div class="col-12 mt-2 mb-2">
              <h6 class="text-dark font-weight-bold border-bottom pb-2"><i class="mdi mdi-view-dashboard text-warning mr-1"></i>Medidas y Tallas</h6>
            </div>
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Lateralidad</label>
              <input class="form-control dash-input" name="lateralidad_up" id="up-lateralidad" type="text" maxlength="20">
            </div>
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Peso (kg)</label>
              <input class="form-control dash-input" name="peso_up" id="up-peso" type="text" inputmode="decimal" maxlength="6" pattern="[0-9]+([.,][0-9]{1,2})?" data-decimal-field="1" title="Ingrese un peso válido (ej: 69 o 69.50)" placeholder="Ej: 69.50">
            </div>
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Estatura (m)</label>
              <input class="form-control dash-input" name="talla_up" id="up-talla" type="text" inputmode="decimal" maxlength="4" pattern="[0-9]+([.,][0-9]{1,2})?" data-decimal-field="1" title="Ingrese la estatura en metros con decimal (ej: 1.65 o 1,65)" placeholder="Ej: 1.65">
            </div>
            <div class="col-md-4 form-group mb-md-0">
              <label class="font-weight-bold text-dark">Talla de Camisa</label>
              <input class="form-control dash-input" name="talla_camisa_up" id="up-tallaCamisa" type="text" maxlength="15">
            </div>
            <div class="col-md-4 form-group mb-md-0">
              <label class="font-weight-bold text-dark">Talla de Pantalón</label>
              <input class="form-control dash-input" name="talla_pantalon_up" id="up-tallaPantalon" type="text" maxlength="15">
            </div>
            <div class="col-md-4 form-group mb-0">
              <label class="font-weight-bold text-dark">Talla de Zapatos</label>
              <input class="form-control dash-input" name="talla_zapatos_up" id="up-tallaZapatos" type="text" maxlength="15">
            </div>
          </div>

          <hr class="dash-divider">
          <h6 class="text-dark font-weight-bold mb-3"><i class="mdi mdi-briefcase-outline text-warning mr-1"></i> Datos Socioeconómicos y Académicos</h6>
          <div class="row">
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Profesión u Oficio</label>
              <input class="form-control dash-input" name="profesion_oficio_up" id="up-profesion" type="text" data-letters-only>
            </div>
            <div class="col-md-2 form-group">
              <label class="font-weight-bold text-dark">¿Trabaja?</label>
              <select class="form-control dash-input" name="trabaja_up" id="up-trabaja" onchange="toggleCampoCondicional(this.value, 'up-lugar_trabajo')">
                <option value="1">Sí</option>
                <option value="0">No</option>
              </select>
            </div>
            <div class="col-md-6 form-group">
              <label class="font-weight-bold text-dark">Lugar de Trabajo</label>
              <select class="form-control dash-input" name="lugar_trabajo_up" id="up-lugar_trabajo">
                <option value="No aplica">— Seleccione Lugar de Trabajo —</option>
                <?php foreach ($lista_trabajos_act as $tr): ?>
                  <option value="<?php echo htmlspecialchars($tr['nombre_lugar_trabajo'], ENT_QUOTES, 'UTF-8'); ?>">
                    <?php echo htmlspecialchars($tr['nombre_lugar_trabajo'], ENT_QUOTES, 'UTF-8'); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="col-md-3 form-group">
              <label class="font-weight-bold text-dark">Carga Familiar (N.º)</label>
              <input class="form-control dash-input" name="carga_familiar_up" id="up-carga" type="number" min="0">
            </div>
            <div class="col-md-3 form-group">
              <label class="font-weight-bold text-dark">Religión</label>
              <input class="form-control dash-input" name="religion_up" id="up-religion" type="text" data-letters-only>
            </div>
            <div class="col-md-2 form-group">
              <label class="font-weight-bold text-dark">¿Estudia?</label>
              <select class="form-control dash-input" name="estudia_up" id="up-estudia" onchange="toggleCampoCondicional(this.value, 'up-institucion')">
                <option value="1">Sí</option>
                <option value="0">No</option>
              </select>
            </div>
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Institución Educativa</label>
              <select class="form-control dash-input" name="institucion_up" id="up-institucion">
                <option value="Ninguna">— Seleccione Institución Educativa —</option>
                <?php foreach ($lista_inst_act as $inst): ?>
                  <option value="<?php echo htmlspecialchars($inst['nombre_institucion'], ENT_QUOTES, 'UTF-8'); ?>">
                    <?php echo htmlspecialchars($inst['nombre_institucion'], ENT_QUOTES, 'UTF-8'); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-12 form-group mb-0">
              <label class="font-weight-bold text-dark">Grado de Instrucción</label>
              <select class="form-control dash-input" name="grado_instruccion_up" id="up-grado">
                <option value="">— Seleccione Grado de Instrucción —</option>
                <?php foreach ($lista_grados_act as $grd): ?>
                  <option value="<?php echo htmlspecialchars($grd['nombre_grado'], ENT_QUOTES, 'UTF-8'); ?>">
                    <?php echo htmlspecialchars($grd['nombre_grado'], ENT_QUOTES, 'UTF-8'); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-dash-primary"><i class="mdi mdi-content-save mr-1"></i> Guardar Cambios</button>
          <button type="button" class="btn btn-dash-light" data-dismiss="modal">Cancelar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Consulta Estudiante -->
<div class="modal fade dash-modal" id="ModalConsultaEstudiante" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-eye text-warning mr-1"></i> Consultar Datos del Estudiante</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body p-4">
        <h6 class="text-dark font-weight-bold mb-3 border-bottom dash-divider pb-2"><i class="mdi mdi-account-card-details text-warning mr-1"></i> Datos Personales</h6>
        <div class="row mb-3">
          <div class="col-md-4"><strong>Cédula:</strong> <br><span id="c-cedula" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Nombres:</strong> <br><span id="c-nombres" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Apellidos:</strong> <br><span id="c-apellidos" class="text-muted"></span></div>
        </div>
        <div class="row mb-3">
          <div class="col-md-4"><strong>Fecha Nacimiento:</strong> <br><span id="c-fecha_nacimiento" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Edad:</strong> <br><span id="c-edad" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Sexo:</strong> <br><span id="c-sexo" class="text-muted"></span></div>
        </div>
        <div class="row mb-3">
          <div class="col-md-4"><strong>Lateralidad:</strong> <br><span id="c-lateralidad" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Peso:</strong> <br><span id="c-peso" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Estatura:</strong> <br><span id="c-talla" class="text-muted"></span></div>
        </div>
        <div class="row mb-3">
          <div class="col-md-4"><strong>Talla de Camisa:</strong> <br><span id="c-talla-camisa" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Talla de Pantalón:</strong> <br><span id="c-talla-pantalon" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Talla de Zapatos:</strong> <br><span id="c-talla-zapatos" class="text-muted"></span></div>
        </div>
        <div class="row mb-3">
          <div class="col-md-4"><strong>Lugar Nacimiento:</strong> <br><span id="c-lugar_nacimiento" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Teléfono:</strong> <br><span id="c-telefono" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Correo:</strong> <br><span id="c-correo" class="text-muted"></span></div>
        </div>
        <div class="row mb-4">
          <div class="col-md-12"><strong>Dirección:</strong> <br><span id="c-direccion" class="text-muted"></span></div>
        </div>
        
        <h6 class="text-dark font-weight-bold mb-3 border-bottom dash-divider pb-2"><i class="mdi mdi-briefcase-outline text-warning mr-1"></i> Datos Socioeconómicos y Académicos</h6>
        <div class="row mb-3">
          <div class="col-md-4"><strong>Profesión/Oficio:</strong> <br><span id="c-profesion" class="text-muted"></span></div>
          <div class="col-md-4"><strong>¿Trabaja?:</strong> <br><span id="c-trabaja" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Lugar de Trabajo:</strong> <br><span id="c-lugar_trabajo" class="text-muted"></span></div>
        </div>
        <div class="row mb-3">
          <div class="col-md-4"><strong>Carga Familiar:</strong> <br><span id="c-carga" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Religión:</strong> <br><span id="c-religion" class="text-muted"></span></div>
          <div class="col-md-4"><strong>¿Estudia?:</strong> <br><span id="c-estudia" class="text-muted"></span></div>
        </div>
        <div class="row mb-3">
          <div class="col-md-6"><strong>Institución Educativa:</strong> <br><span id="c-institucion" class="text-muted"></span></div>
          <div class="col-md-6"><strong>Grado de Instrucción:</strong> <br><span id="c-grado" class="text-muted"></span></div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-dash-light" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<script>
const municipiosGeoGlob = <?php echo json_encode($lista_municipios_js, JSON_UNESCAPED_UNICODE); ?>;
const parroquiasGeoGlob = <?php echo json_encode($lista_parroquias_js, JSON_UNESCAPED_UNICODE); ?>;

function filtrarMunicipiosEstudiante(idEstado, selectMunId, selectParId, inputLugarId, munSeleccionado = "") {
    const selMun = document.getElementById(selectMunId);
    const selPar = document.getElementById(selectParId);
    if (!selMun || !selPar) return;

    selMun.innerHTML = '<option value="">— Seleccione Municipio —</option>';
    selPar.innerHTML = '<option value="">Seleccione primero el municipio...</option>';
    selPar.disabled = true;

    if (idEstado && String(idEstado).trim() !== "") {
        const filtrados = municipiosGeoGlob.filter(m => String(m.id_estado).trim() === String(idEstado).trim());
        if (filtrados.length > 0) {
            filtrados.forEach(m => {
                const opt = document.createElement('option');
                opt.value = m.id_municipio;
                opt.textContent = m.nombre_municipio;
                if (String(munSeleccionado) === String(m.id_municipio)) opt.selected = true;
                selMun.appendChild(opt);
            });
            selMun.disabled = false;
            selMun.removeAttribute('disabled');
        } else {
            selMun.innerHTML = '<option value="">Sin municipios activos</option>';
            selMun.disabled = true;
        }
    } else {
        selMun.disabled = true;
    }
    const idEstadoInput = selectMunId === 'e-id_municipio' ? 'e-id_estado' : 'up-id_estado';
    actualizarTextoLugarNacimiento(idEstadoInput, selectMunId, selectParId, inputLugarId);
}

function filtrarParroquiasEstudiante(idMunicipio, selectParId, selectEstId, inputLugarId, parSeleccionada = "") {
    const selPar = document.getElementById(selectParId);
    if (!selPar) return;

    selPar.innerHTML = '<option value="">— Seleccione Parroquia —</option>';

    if (idMunicipio && String(idMunicipio).trim() !== "") {
        const filtradas = parroquiasGeoGlob.filter(p => String(p.id_municipio).trim() === String(idMunicipio).trim());
        if (filtradas.length > 0) {
            filtradas.forEach(p => {
                const opt = document.createElement('option');
                opt.value = p.id_parroquia;
                opt.textContent = p.nombre_parroquia;
                if (String(parSeleccionada) === String(p.id_parroquia)) opt.selected = true;
                selPar.appendChild(opt);
            });
            selPar.disabled = false;
            selPar.removeAttribute('disabled');
        } else {
            selPar.innerHTML = '<option value="">Sin parroquias activas</option>';
            selPar.disabled = true;
        }
    } else {
        selPar.disabled = true;
    }
    const idMunInput = selectParId === 'e-id_parroquia' ? 'e-id_municipio' : 'up-id_municipio';
    actualizarTextoLugarNacimiento(selectEstId, idMunInput, selectParId, inputLugarId);
}

function actualizarTextoLugarNacimiento(selEstId, selMunId, selParId, inputDestinoId) {
    const selEst = document.getElementById(selEstId);
    const selMun = document.getElementById(selMunId);
    const selPar = document.getElementById(selParId);
    const inputLugar = document.getElementById(inputDestinoId);
    if (!inputLugar) return;

    const txtEst = selEst && selEst.selectedIndex > 0 ? selEst.options[selEst.selectedIndex].text.trim() : '';
    const txtMun = selMun && selMun.selectedIndex > 0 ? selMun.options[selMun.selectedIndex].text.trim() : '';
    const txtPar = selPar && selPar.selectedIndex > 0 ? selPar.options[selPar.selectedIndex].text.trim() : '';

    const partes = [txtPar, txtMun, txtEst].filter(Boolean);
    if (partes.length > 0) {
        inputLugar.value = partes.join(', ');
    }
}

function toggleCampoCondicional(valor, selectId) {
    const sel = document.getElementById(selectId);
    if (!sel) return;
    if (String(valor) === '0') {
        sel.selectedIndex = 0;
        sel.disabled = true;
    } else {
        sel.disabled = false;
        sel.removeAttribute('disabled');
    }
}

function resetFormularioEstudiante() {
    sessionStorage.removeItem('estudiante_draft');
    sessionStorage.removeItem('estudiante_draft_pending');
    setTimeout(() => {
        document.getElementById('e-id_municipio').disabled = true;
        document.getElementById('e-id_parroquia').disabled = true;
    }, 50);
}

function guardarBorradorEstudiante() {
    const form = document.getElementById('formEstudiante');
    if (!form) return;

    const values = {};
    Array.from(form.elements).forEach(field => {
        if (!field.name || ['button', 'submit', 'reset', 'file'].includes(field.type)) return;
        if (field.type === 'checkbox' || field.type === 'radio') {
            if (field.checked) values[field.name] = field.value;
        } else if (field.multiple) {
            values[field.name] = Array.from(field.selectedOptions).map(option => option.value);
        } else {
            values[field.name] = field.value;
        }
    });

    sessionStorage.setItem('estudiante_draft', JSON.stringify({
        values: values,
        savedAt: Date.now()
    }));
    sessionStorage.setItem('estudiante_draft_pending', '1');
}

function restaurarBorradorEstudiante() {
    if (sessionStorage.getItem('estudiante_draft_pending') !== '1') return;

    const rawDraft = sessionStorage.getItem('estudiante_draft');
    if (!rawDraft) {
        sessionStorage.removeItem('estudiante_draft_pending');
        return;
    }

    let draft;
    try {
        draft = JSON.parse(rawDraft);
    } catch (error) {
        sessionStorage.removeItem('estudiante_draft');
        sessionStorage.removeItem('estudiante_draft_pending');
        return;
    }

    if (!draft.values || Date.now() - draft.savedAt > 4 * 60 * 60 * 1000) {
        sessionStorage.removeItem('estudiante_draft');
        sessionStorage.removeItem('estudiante_draft_pending');
        return;
    }

    const form = document.getElementById('formEstudiante');
    if (!form) return;

    const values = draft.values;
    const camposGeograficos = ['id_estado', 'id_municipio', 'id_parroquia', 'lugar_nacimiento'];
    Object.keys(values).forEach(name => {
        if (camposGeograficos.includes(name)) return;
        const field = form.elements.namedItem(name);
        if (!field) return;
        if (field.type === 'checkbox' || field.type === 'radio') {
            field.checked = field.value === values[name];
        } else if (field.multiple && Array.isArray(values[name])) {
            Array.from(field.options).forEach(option => {
                option.selected = values[name].includes(option.value);
            });
        } else {
            field.value = values[name];
        }
    });

    const estado = form.elements.namedItem('id_estado');
    const municipio = form.elements.namedItem('id_municipio');
    const parroquia = form.elements.namedItem('id_parroquia');
    if (estado && values.id_estado) {
        estado.value = values.id_estado;
        filtrarMunicipiosEstudiante(estado.value, 'e-id_municipio', 'e-id_parroquia', 'e-lugarNacimiento', values.id_municipio || '');
        if (municipio && values.id_municipio) {
            municipio.value = values.id_municipio;
            filtrarParroquiasEstudiante(municipio.value, 'e-id_parroquia', 'e-id_estado', 'e-lugarNacimiento', values.id_parroquia || '');
            if (parroquia && values.id_parroquia) parroquia.value = values.id_parroquia;
        }
    }

    const trabaja = form.elements.namedItem('trabaja');
    const estudia = form.elements.namedItem('estudia');
    if (trabaja) toggleCampoCondicional(trabaja.value, 'e-lugarTrabajo');
    if (estudia) toggleCampoCondicional(estudia.value, 'e-institucion');
    if (values.lugar_nacimiento) {
        form.elements.namedItem('lugar_nacimiento').value = values.lugar_nacimiento;
    }
    sessionStorage.removeItem('estudiante_draft');
    sessionStorage.removeItem('estudiante_draft_pending');
}

function agregarOpcionSiNoExiste(selectEl, valor) {
    if (!selectEl || !valor) return;
    const existe = Array.from(selectEl.options).some(opt => opt.value === valor);
    if (!existe) {
        const opt = document.createElement('option');
        opt.value = valor;
        opt.textContent = valor;
        selectEl.appendChild(opt);
    }
    selectEl.value = valor;
}

function cargarDatosUpdate(boton) {
    let datos = JSON.parse(boton.getAttribute('data-estudiante'));
    
    document.getElementById('up-cedula').value = datos.cedula || '';
    document.getElementById('up-nombres').value = datos.nombres || '';
    document.getElementById('up-apellidos').value = datos.apellidos || '';
    document.getElementById('up-fecha_nacimiento').value = datos.fecha_nacimiento || '';
    
    let sexoVal = (datos.sexo || '').toUpperCase();
    if (sexoVal.startsWith('M')) sexoVal = 'M';
    else if (sexoVal.startsWith('F')) sexoVal = 'F';
    else if (sexoVal !== '') sexoVal = 'O';
    document.getElementById('up-sexo').value = sexoVal;
    
    document.getElementById('up-lugar_nacimiento').value = datos.lugar_nacimiento || '';
    if (datos.id_estado) {
        document.getElementById('up-id_estado').value = datos.id_estado;
        filtrarMunicipiosEstudiante(datos.id_estado, 'up-id_municipio', 'up-id_parroquia', 'up-lugar_nacimiento', datos.id_municipio || '');
        if (datos.id_municipio) {
            filtrarParroquiasEstudiante(datos.id_municipio, 'up-id_parroquia', 'up-id_estado', 'up-lugar_nacimiento', datos.id_parroquia || '');
        }
    }

    document.getElementById('up-telefono').value = datos.telefono || '';
    document.getElementById('up-correo').value = datos.correo || '';
    document.getElementById('up-direccion').value = datos.direccion_habitacion || '';
    document.getElementById('up-lateralidad').value = datos.lateralidad || '';
    document.getElementById('up-peso').value = datos.peso || '';
    document.getElementById('up-talla').value = datos.talla || '';
    document.getElementById('up-tallaCamisa').value = datos.talla_camisa || '';
    document.getElementById('up-tallaPantalon').value = datos.talla_pantalon || '';
    document.getElementById('up-tallaZapatos').value = datos.talla_zapatos || '';
    
    document.getElementById('up-profesion').value = datos.profesion_oficio || '';
    document.getElementById('up-trabaja').value = (datos.trabaja !== null && datos.trabaja !== '') ? datos.trabaja : '0';
    agregarOpcionSiNoExiste(document.getElementById('up-lugar_trabajo'), datos.lugar_trabajo || 'No aplica');
    toggleCampoCondicional(document.getElementById('up-trabaja').value, 'up-lugar_trabajo');

    document.getElementById('up-carga').value = datos.carga_familiar || 0;
    document.getElementById('up-religion').value = datos.religion || '';
    document.getElementById('up-estudia').value = (datos.estudia !== null && datos.estudia !== '') ? datos.estudia : '0';
    agregarOpcionSiNoExiste(document.getElementById('up-institucion'), datos.institucion || 'Ninguna');
    toggleCampoCondicional(document.getElementById('up-estudia').value, 'up-institucion');

    agregarOpcionSiNoExiste(document.getElementById('up-grado'), datos.grado_instruccion || '');
}

function cargarDatosConsulta(boton) {
    let datos = JSON.parse(boton.getAttribute('data-estudiante'));
    
    document.getElementById('c-cedula').textContent = datos.cedula || 'N/A';
    document.getElementById('c-nombres').textContent = datos.nombres || 'N/A';
    document.getElementById('c-apellidos').textContent = datos.apellidos || 'N/A';
    document.getElementById('c-fecha_nacimiento').textContent = datos.fecha_nacimiento || 'N/A';
    document.getElementById('c-edad').textContent = (datos.edad !== null && datos.edad !== '') ? datos.edad + ' años' : 'N/A';
    document.getElementById('c-lateralidad').textContent = datos.lateralidad || 'N/A';
    document.getElementById('c-peso').textContent = datos.peso ? datos.peso + ' kg' : 'N/A';
    document.getElementById('c-talla').textContent = datos.talla ? datos.talla + ' m' : 'N/A';
    document.getElementById('c-talla-camisa').textContent = datos.talla_camisa || 'N/A';
    document.getElementById('c-talla-pantalon').textContent = datos.talla_pantalon || 'N/A';
    document.getElementById('c-talla-zapatos').textContent = datos.talla_zapatos || 'N/A';
    
    let sexoVal = datos.sexo || 'N/A';
    if(sexoVal === 'M') sexoVal = 'Masculino';
    if(sexoVal === 'F') sexoVal = 'Femenino';
    if(sexoVal === 'O') sexoVal = 'Otro';
    document.getElementById('c-sexo').textContent = sexoVal;
    
    document.getElementById('c-lugar_nacimiento').textContent = datos.lugar_nacimiento || 'N/A';
    document.getElementById('c-telefono').textContent = datos.telefono || 'N/A';
    document.getElementById('c-correo').textContent = datos.correo || 'N/A';
    document.getElementById('c-direccion').textContent = datos.direccion_habitacion || 'N/A';
    
    document.getElementById('c-profesion').textContent = datos.profesion_oficio || 'N/A';
    
    let trabajaTexto = 'No';
    if(datos.trabaja == '1') trabajaTexto = 'Sí';
    document.getElementById('c-trabaja').textContent = trabajaTexto;
    
    document.getElementById('c-lugar_trabajo').textContent = datos.lugar_trabajo || 'N/A';
    document.getElementById('c-carga').textContent = datos.carga_familiar || '0';
    document.getElementById('c-religion').textContent = datos.religion || 'N/A';
    
    let estudiaTexto = 'No';
    if(datos.estudia == '1') estudiaTexto = 'Sí';
    document.getElementById('c-estudia').textContent = estudiaTexto;
    
    document.getElementById('c-institucion').textContent = datos.institucion || 'N/A';
    document.getElementById('c-grado').textContent = datos.grado_instruccion || 'N/A';
}

function filtrarTablaEstudiantes() {
    const termino = (document.getElementById('buscar-estudiante')?.value || '').toLowerCase().trim();
    const filas = document.querySelectorAll('#tbody-estudiantes tr');
    filas.forEach(fila => {
        if (fila.cells.length <= 1) return;
        fila.style.display = fila.textContent.toLowerCase().includes(termino) ? '' : 'none';
    });
}

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('a[href*="return_to=estudiante"]').forEach(link => {
        link.addEventListener('click', guardarBorradorEstudiante);
    });
    restaurarBorradorEstudiante();

    const tbody = document.getElementById('tbody-estudiantes');
    const badge = document.getElementById('total-estudiantes');
    if (tbody && badge) {
        const filas = Array.from(tbody.querySelectorAll('tr')).filter(tr => tr.cells.length > 1);
        badge.textContent = filas.length + ' estudiante' + (filas.length !== 1 ? 's' : '');
    }

    const formularios = document.querySelectorAll('.FormularioAjax');
    formularios.forEach(form => {
        form.addEventListener('submit', function () {
            this.querySelectorAll('select:disabled').forEach(sel => {
                sel.disabled = false;
                sel.removeAttribute('disabled');
            });
            const btnSubmit = this.querySelector('button[type="submit"]');
            if (btnSubmit) {
                btnSubmit.disabled = true;
                setTimeout(() => {
                    btnSubmit.disabled = false;
                }, 5000);
            }
        });
    });
});
function actualizarBloqueoTrabajoEstudio() {
    const selTrabaja      = document.getElementById('trabaja');
    const selLugarTrabajo = document.getElementById('id_lugar_trabajo');
    const selEstudia      = document.getElementById('estudia');
    const selInstitucion  = document.getElementById('id_institucion');

    if (selTrabaja && selLugarTrabajo) {
        if (selTrabaja.value === '1') {
            selLugarTrabajo.disabled = false;
            selLugarTrabajo.required = true;
        } else {
            selLugarTrabajo.value = '';
            selLugarTrabajo.disabled = true;
            selLugarTrabajo.required = false;
        }
    }

    if (selEstudia && selInstitucion) {
        if (selEstudia.value === '1') {
            selInstitucion.disabled = false;
            selInstitucion.required = true;
        } else {
            selInstitucion.value = '';
            selInstitucion.disabled = true;
            selInstitucion.required = false;
        }
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const selTrabaja = document.getElementById('trabaja');
    const selEstudia = document.getElementById('estudia');
    if (selTrabaja) selTrabaja.addEventListener('change', actualizarBloqueoTrabajoEstudio);
    if (selEstudia) selEstudia.addEventListener('change', actualizarBloqueoTrabajoEstudio);
    actualizarBloqueoTrabajoEstudio();
});

/* decimal-estatura-guard */
(function () {
    function sanitizarDecimal(valor) {
        let limpio = String(valor || '').replace(',', '.').replace(/[^0-9.]/g, '');
        const partes = limpio.split('.');
        if (partes.length > 2) {
            limpio = partes[0] + '.' + partes.slice(1).join('');
        }
        const p = limpio.split('.');
        if (p.length === 2 && p[1].length > 2) {
            limpio = p[0] + '.' + p[1].slice(0, 2);
        }
        return limpio;
    }

    ['keydown', 'keypress'].forEach(function (tipo) {
        window.addEventListener(tipo, function (e) {
            const el = e.target;
            if (!el || !el.matches || !el.matches('[data-decimal-field="1"]')) return;
            e.stopPropagation();
        }, true);
    });

    window.addEventListener('input', function (e) {
        const el = e.target;
        if (!el || !el.matches || !el.matches('[data-decimal-field="1"]')) return;
        e.stopPropagation();
        const pos = el.selectionStart;
        const antes = el.value;
        const limpio = sanitizarDecimal(antes);
        if (antes !== limpio) {
            el.value = limpio;
            if (typeof pos === 'number') {
                const nuevaPos = Math.max(0, pos - (antes.length - limpio.length));
                try { el.setSelectionRange(nuevaPos, nuevaPos); } catch (err) {}
            }
        }
    }, true);

    window.addEventListener('blur', function (e) {
        const el = e.target;
        if (!el || !el.matches || !el.matches('[data-decimal-field="1"]')) return;
        const limpio = sanitizarDecimal(el.value);
        if (limpio !== '' && !isNaN(Number(limpio))) {
            el.value = Number(limpio).toFixed(2);
        }
    }, true);

    window.addEventListener('submit', function (e) {
        const form = e.target;
        if (!form || !form.querySelectorAll) return;
        form.querySelectorAll('[data-decimal-field="1"]').forEach(function (el) {
            const limpio = sanitizarDecimal(el.value);
            if (limpio !== '' && !isNaN(Number(limpio))) {
                el.value = Number(limpio).toFixed(2);
            } else {
                el.value = limpio;
            }
        });
    }, true);
})();
</script>