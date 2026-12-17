<?php
  if (!class_exists('mainModel')) {
      if (file_exists("./models/mainModel.php")) require_once "./models/mainModel.php";
      elseif (file_exists(__DIR__ . "/../../models/mainModel.php")) require_once __DIR__ . "/../../models/mainModel.php";
  }
  require_once __DIR__ . "/../../models/profesorModel.php";

  if (!class_exists('puenteSqlHelper') && class_exists('mainModel')) {
      class puenteSqlHelper extends mainModel {
          public function consultar($sql) { return self::ejecutar_consulta_simple($sql); }
      }
  }

  $estados_act            = [];
  $municipios_act         = [];
  $parroquias_act         = [];
  $especialidades_act     = [];
  $profesores_bd          = [];
  $director_activo_actual = null;

  try {
      profesorModel::asegurar_estructura_profesor();
      $director_activo_actual = profesorModel::existe_director_activo_model();
  } catch (Throwable $e) {}

  if (class_exists('puenteSqlHelper')) {
      $ins_hpr = new puenteSqlHelper();

      try {
          $estados_act = $ins_hpr->consultar("SELECT id_estado, codigo_estado, nombre_estado FROM estado WHERE estado = 'Activo' ORDER BY nombre_estado ASC")->fetchAll(PDO::FETCH_ASSOC);
      } catch (Throwable $e) {}

      try {
          $municipios_act = $ins_hpr->consultar("SELECT id_municipio, codigo_municipio, nombre_municipio, id_estado FROM municipio WHERE estado = 'Activo' ORDER BY nombre_municipio ASC")->fetchAll(PDO::FETCH_ASSOC);
      } catch (Throwable $e) {}

      try {
          $parroquias_act = $ins_hpr->consultar("SELECT id_parroquia, codigo_parroquia, nombre_parroquia, id_municipio FROM parroquia WHERE estado = 'Activo' ORDER BY nombre_parroquia ASC")->fetchAll(PDO::FETCH_ASSOC);
      } catch (Throwable $e) {}

      try {
          $especialidades_act = $ins_hpr->consultar("
              SELECT e.*, ac.nombre_area_conocimiento
              FROM especialidad e
              LEFT JOIN area_conocimiento ac ON e.id_area_conocimiento = ac.id_area_conocimiento
              WHERE e.estado = 'Activo'
              ORDER BY e.descripcion ASC
          ")->fetchAll(PDO::FETCH_ASSOC);
      } catch (Throwable $e) {}

      try {
          $profesores_bd = $ins_hpr->consultar("
              SELECT p.*,
                     est.nombre_estado,
                     mun.nombre_municipio,
                     par.nombre_parroquia,
                     e.codigo AS cod_esp_txt, e.descripcion AS nombre_especialidad,
                     ac.nombre_area_conocimiento
              FROM profesor p
              LEFT JOIN estado est ON p.id_estado = est.id_estado
              LEFT JOIN municipio mun ON p.id_municipio = mun.id_municipio
              LEFT JOIN parroquia par ON p.id_parroquia = par.id_parroquia
              LEFT JOIN especialidad e ON p.codigo_especialidad = e.codigo_especialidad
              LEFT JOIN area_conocimiento ac ON e.id_area_conocimiento = ac.id_area_conocimiento
              ORDER BY FIELD(p.cargo, 'Director', 'Administrativo', 'Docente'), p.apellidos ASC
          ")->fetchAll(PDO::FETCH_ASSOC);
      } catch (Throwable $e) {}
  }
?>

<div class="main-panel w-100">
  <div class="content-wrapper w-100 px-4 py-4 dash-wrapper">

    <!-- HEADER -->
    <div class="welcome-banner p-3 px-4 mb-4 shadow-sm">
      <div class="d-flex align-items-center justify-content-between flex-wrap">
        <div class="d-flex align-items-center">
          <span class="welcome-icon mr-3 shadow-sm">
            <i class="mdi mdi-account-tie"></i>
          </span>
          <div>
            <h4 class="mb-0 font-weight-bold text-dark">Registro y Directorio de Personal / Profesores</h4>
            <p class="text-muted mb-0 welcome-subtitle">Registre los datos personales, cargo (Docente, Administrativo o Director), ubicación y especialidad</p>
          </div>
        </div>
        <?php if ($director_activo_actual): ?>
          <div class="mt-2 mt-md-0">
            <span class="badge badge-warning text-dark px-3 py-2 font-weight-bold">
              <i class="mdi mdi-star-circle mr-1"></i>
              Director Activo: <?php echo htmlspecialchars(trim(($director_activo_actual['nombre_profesor'] ?? '') . ' ' . ($director_activo_actual['apellidos'] ?? '')) . ' (C.I: ' . $director_activo_actual['cedula'] . ')', ENT_QUOTES, 'UTF-8'); ?>
            </span>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <div class="dash-card mb-4">
      <div class="px-4 pt-2 dash-tabs-header">
        <ul class="nav nav-tabs dash-tabs mb-0" id="profesoresTabs" role="tablist">
          <li class="nav-item">
            <a class="nav-link active font-weight-bold mr-2" id="tab-reg-prof-link" data-toggle="tab" href="#tab-registro" role="tab">
              <i class="mdi mdi-account-plus mr-1"></i> Registrar Profesor + Cargo
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link font-weight-bold" id="tab-lista-prof-link" data-toggle="tab" href="#tab-lista" role="tab">
              <i class="mdi mdi-account-multiple mr-1"></i> Profesores Registrados
            </a>
          </li>
        </ul>
      </div>

      <div class="tab-content dash-tab-content">

        <!-- PESTAÑA 1: REGISTRAR DATOS DEL PROFESOR + CARGO + UBICACIÓN + ESPECIALIDAD -->
        <div class="tab-pane fade show active" id="tab-registro" role="tabpanel">
          <form class="FormularioAjax dash-form w-100" id="form-profesor" action="<?php echo APP_URL; ?>router/requestProfesor.php" method="POST" data-form="save" autocomplete="off">
            <input type="hidden" name="guardarProfesor" value="1">

            <!-- 1. Datos Personales -->
            <div class="card dash-subcard shadow-none w-100 mb-4">
              <div class="card-header dash-subcard-header d-flex justify-content-between align-items-center flex-wrap">
                <h6 class="text-dark font-weight-bold mb-0">
                  <i class="mdi mdi-card-account-details-outline text-warning mr-2"></i>1. Datos Personales y Cargo
                </h6>
                <span class="badge dash-badge-pill">Expediente Personal</span>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-3 form-group">
                    <label class="text-dark font-weight-bold">Cédula <span class="text-gold">*</span></label>
                    <input type="text" class="form-control dash-input" name="cedula" maxlength="15" inputmode="numeric" pattern="[0-9]{6,15}" required placeholder="Ej: 15432987">
                  </div>
                  <div class="col-md-4 form-group">
                    <label class="text-dark font-weight-bold">Nombres <span class="text-gold">*</span></label>
                    <input type="text" class="form-control dash-input" name="nombres" maxlength="50" required placeholder="Nombres del docente">
                  </div>
                  <div class="col-md-5 form-group">
                    <label class="text-dark font-weight-bold">Apellidos <span class="text-gold">*</span></label>
                    <input type="text" class="form-control dash-input" name="apellidos" maxlength="50" required placeholder="Apellidos del docente">
                  </div>

                  <div class="col-md-3 form-group">
                    <label class="text-dark font-weight-bold">Fecha Nacimiento <span class="text-gold">*</span></label>
                    <input type="date" class="form-control dash-input" name="fecha_nacimiento" onchange="calcularEdadDocente(this.value, 'prof-edad')" oninput="calcularEdadDocente(this.value, 'prof-edad')" required>
                  </div>
                  <div class="col-md-2 form-group">
                    <label class="text-dark font-weight-bold">Edad (Auto)</label>
                    <input type="number" class="form-control dash-input" name="edad" id="prof-edad" readonly placeholder="Años">
                  </div>
                  <div class="col-md-3 form-group">
                    <label class="text-dark font-weight-bold">Sexo <span class="text-gold">*</span></label>
                    <select class="form-control dash-input" name="sexo">
                      <option value="M">Masculino</option>
                      <option value="F">Femenino</option>
                    </select>
                  </div>
                  <div class="col-md-4 form-group">
                    <label class="text-dark font-weight-bold">Cargo <span class="text-gold">*</span></label>
                    <select class="form-control dash-input" name="cargo" id="prof-cargo" required>
                      <option value="Docente" selected>Docente</option>
                      <option value="Administrativo">Administrativo</option>
                      <option value="Director" <?php echo $director_activo_actual ? 'disabled' : ''; ?>>
                        Director<?php echo $director_activo_actual ? ' (Ya existe un Director activo)' : ''; ?>
                      </option>
                    </select>
                    <small class="text-muted d-block mt-1">Solo puede existir un Director activo en el sistema.</small>
                  </div>

                  <div class="col-md-4 form-group mb-md-0">
                    <label class="text-dark font-weight-bold">Teléfono</label>
                    <input type="tel" class="form-control dash-input" name="telefono" maxlength="15" inputmode="numeric" pattern="[0-9]{7,15}" placeholder="04140000000">
                  </div>
                  <div class="col-md-8 form-group mb-0">
                    <label class="text-dark font-weight-bold">Correo Electrónico</label>
                    <input type="email" class="form-control dash-input" name="correo" maxlength="80" placeholder="docente@correo.com">
                  </div>
                </div>
              </div>
            </div>

            <!-- 2. Ubicación Geográfica (Estado, Municipio, Parroquia y Dirección) -->
            <div class="card dash-subcard shadow-none w-100 mb-4">
              <div class="card-header dash-subcard-header">
                <h6 class="text-dark font-weight-bold mb-0">
                  <i class="mdi mdi-map-marker-radius text-warning mr-2"></i>2. Ubicación Geográfica y Dirección de Habitación
                </h6>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-12 mt-2 mb-2">
                    <h6 class="text-dark font-weight-bold border-bottom pb-2">
                      <i class="mdi mdi-map-marker-radius text-warning mr-1"></i>Lugar de Nacimiento
                    </h6>
                  </div>

                  <div class="col-md-4 form-group">
                    <label class="font-weight-bold text-dark">Estado de Nacimiento <span class="text-gold">*</span></label>
                    <select class="form-control dash-input" name="id_estado" id="prof-estado" required onchange="filtrarMunicipiosProfesor()">
                      <option value="">Seleccione Estado...</option>
                      <?php foreach ($estados_act as $est): ?>
                        <option value="<?php echo $est['id_estado']; ?>" data-nombre="<?php echo htmlspecialchars($est['nombre_estado'], ENT_QUOTES, 'UTF-8'); ?>">
                          <?php echo htmlspecialchars($est['nombre_estado'], ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>

                  <div class="col-md-4 form-group">
                    <label class="font-weight-bold text-dark">Municipio de Nacimiento <span class="text-gold">*</span></label>
                    <select class="form-control dash-input" name="id_municipio" id="prof-municipio" required disabled onchange="filtrarParroquiasProfesor()">
                      <option value="">Seleccione primero Estado...</option>
                    </select>
                  </div>

                  <div class="col-md-4 form-group">
                    <label class="font-weight-bold text-dark">Parroquia de Nacimiento <span class="text-gold">*</span></label>
                    <select class="form-control dash-input" name="id_parroquia" id="prof-parroquia" required disabled onchange="actualizarTextoLugarNacimientoProfesor()">
                      <option value="">Seleccione primero Municipio...</option>
                    </select>
                    <input type="hidden" name="lugar_nacimiento" id="prof-lugar-nacimiento" value="">
                  </div>

                  <div class="col-md-12 form-group mb-0">
                    <label class="font-weight-bold text-dark">Dirección de Habitación <span class="text-gold">*</span></label>
                    <input type="text" class="form-control dash-input" name="direccion_habitacion" id="prof-direccion" required placeholder="Ej: Av. Libertador, Urb. El Pilar, Casa N° 15">
                  </div>
                </div>
              </div>
            </div>

            <!-- 3. Especialidad del Profesor -->
            <div class="card dash-subcard shadow-none w-100 mb-4">
              <div class="card-header dash-subcard-header">
                <h6 class="text-dark font-weight-bold mb-0">
                  <i class="mdi mdi-certificate text-warning mr-2"></i>3. Especialidad Académica
                </h6>
              </div>
              <div class="card-body">
                <div class="row">
                  <div class="col-md-12 form-group mb-0">
                    <label class="text-dark font-weight-bold">
                      Especialidad <span class="text-gold">*</span>
                      <a href="<?php echo APP_URL; ?>especialidades/?return_to=profesor" class="ml-2 dash-link-sm" data-save-form-draft="profesor" data-draft-form="#form-profesor"><i class="mdi mdi-cog-outline"></i> Gestionar Especialidades</a>
                    </label>
                    <select class="form-control dash-input" name="codigo_especialidad" required>
                      <option value="">— Seleccione la Especialidad —</option>
                      <?php foreach ($especialidades_act as $esp): ?>
                        <option value="<?php echo $esp['codigo_especialidad']; ?>">
                          <?php echo htmlspecialchars($esp['descripcion'] . ($esp['nombre_area_conocimiento'] ? ' — Área de Conocimiento: ' . $esp['nombre_area_conocimiento'] : ''), ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                </div>
              </div>
            </div>

            <div class="d-flex justify-content-start">
              <button type="submit" class="btn btn-dash-primary px-4 mr-3">
                <i class="mdi mdi-content-save mr-1"></i>Guardar Profesor
              </button>
              <button type="reset" class="btn btn-dash-light px-4" onclick="resetearUbicacionProfesor()">
                <i class="mdi mdi-refresh mr-1"></i>Limpiar
              </button>
            </div>
          </form>
        </div>

        <!-- PESTAÑA 2: VISUALIZACIÓN DE PROFESORES REGISTRADOS -->
        <div class="tab-pane fade" id="tab-lista" role="tabpanel">
          <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap">
            <div>
              <h5 class="text-dark font-weight-bold mb-1">Directorio de Profesores Registrados</h5>
              <p class="text-muted mb-0">Visualice y gestione los datos personales, cargo, ubicación geográfica y especialidad</p>
            </div>
            <span class="badge dash-badge-pill"><?php echo count($profesores_bd); ?> registros</span>
          </div>

          <div class="mb-4">
            <div class="search-box-dash">
              <i class="mdi mdi-magnify"></i>
              <input type="text" class="form-control" id="buscar-profesor" placeholder="Buscar por cédula, nombre, cargo, especialidad o ubicación..." oninput="filtrarProfesoresTabla()">
            </div>
          </div>

          <div class="table-responsive w-100">
            <table class="table table-hover table-bordered dash-table align-middle w-100 mb-0">
              <thead>
                <tr>
                  <th>Cédula</th>
                  <th>Nombres y Apellidos</th>
                  <th class="text-center">Cargo</th>
                  <th>Especialidad</th>
                  <th>Estado / Municipio / Parroquia</th>
                  <th>Teléfono / Correo</th>
                  <th class="text-center">Estado</th>
                  <th class="text-center">Acciones</th>
                </tr>
              </thead>
              <tbody id="tbody-profesores">
                <?php if (!empty($profesores_bd)): ?>
                  <?php foreach ($profesores_bd as $p):
                    $esAct    = (($p['estado'] ?? 'Activo') === 'Activo');
                    $cedP     = htmlspecialchars($p['cedula'] ?? '', ENT_QUOTES, 'UTF-8');
                    $nomP     = htmlspecialchars($p['nombre_profesor'] ?? '', ENT_QUOTES, 'UTF-8');
                    $apeP     = htmlspecialchars($p['apellidos'] ?? '', ENT_QUOTES, 'UTF-8');
                    $cargoRaw = $p['cargo'] ?? 'Docente';
                    $cargoP   = htmlspecialchars($cargoRaw, ENT_QUOTES, 'UTF-8');
                    $cargoBadge = $cargoRaw === 'Director'
                        ? 'bg-warning text-dark'
                        : ($cargoRaw === 'Administrativo' ? 'bg-info text-white' : 'bg-light text-dark border');
                    $espP     = htmlspecialchars($p['nombre_especialidad'] ?? 'Sin especialidad', ENT_QUOTES, 'UTF-8');
                    $aconP    = htmlspecialchars($p['nombre_area_conocimiento'] ?? '—', ENT_QUOTES, 'UTF-8');
                    $estGeo   = htmlspecialchars($p['nombre_estado'] ?? '—', ENT_QUOTES, 'UTF-8');
                    $munGeo   = htmlspecialchars($p['nombre_municipio'] ?? '—', ENT_QUOTES, 'UTF-8');
                    $parGeo   = htmlspecialchars($p['nombre_parroquia'] ?? '—', ENT_QUOTES, 'UTF-8');
                    $ubicTxt  = ($p['nombre_estado'] || $p['nombre_municipio'] || $p['nombre_parroquia'])
                                ? ($estGeo . ' / ' . $munGeo . ' / ' . $parGeo)
                                : 'No especificada';
                    $dirP     = htmlspecialchars($p['direccion_habitacion'] ?? '—', ENT_QUOTES, 'UTF-8');
                    $fnacP    = htmlspecialchars($p['fecha_nacimiento'] ?? '—', ENT_QUOTES, 'UTF-8');
                    $edadP    = htmlspecialchars((string)($p['edad'] ?? '—'), ENT_QUOTES, 'UTF-8');
                    $sexoP    = (($p['sexo'] ?? 'M') === 'F') ? 'Femenino' : 'Masculino';
                    $lnacP    = htmlspecialchars($p['lugar_nacimiento'] ?? '—', ENT_QUOTES, 'UTF-8');
                    $corP     = htmlspecialchars($p['correo_electronico'] ?? '—', ENT_QUOTES, 'UTF-8');
                    $telP     = htmlspecialchars($p['telefono'] ?? '—', ENT_QUOTES, 'UTF-8');
                    $estP     = htmlspecialchars($p['estado'] ?? 'Activo', ENT_QUOTES, 'UTF-8');
                  ?>
                    <tr>
                      <td class="font-weight-bold text-dark"><?php echo $cedP; ?></td>
                      <td class="font-weight-bold text-dark"><?php echo $nomP . ' ' . $apeP; ?></td>
                      <td class="text-center">
                        <span class="badge <?php echo $cargoBadge; ?> px-2 py-1 font-weight-bold"><?php echo $cargoP; ?></span>
                      </td>
                      <td>
                        <span class="badge badge-light text-dark border font-weight-bold"><?php echo $espP; ?></span>
                        <?php if (!empty($p['nombre_area_conocimiento'])): ?>
                          <br><small class="text-muted"><?php echo $aconP; ?></small>
                        <?php endif; ?>
                      </td>
                      <td>
                        <small class="text-dark font-weight-bold"><?php echo $ubicTxt; ?></small>
                        <?php if (!empty($p['direccion_habitacion'])): ?>
                          <br><small class="text-muted"><?php echo $dirP; ?></small>
                        <?php endif; ?>
                      </td>
                      <td>
                        <?php echo $telP; ?>
                        <br><small class="text-muted"><?php echo $corP; ?></small>
                      </td>
                      <td class="text-center"><span class="badge <?php echo $esAct ? 'bg-success' : 'bg-secondary'; ?> text-white px-2 py-1"><?php echo $estP; ?></span></td>
                      <td class="text-center">
                        <div class="acciones-grupo">
                          <button type="button" class="btn btn-accion-ver"
                                  data-cedula="<?php echo $cedP; ?>"
                                  data-nombres="<?php echo $nomP; ?>"
                                  data-apellidos="<?php echo $apeP; ?>"
                                  data-cargo="<?php echo $cargoP; ?>"
                                  data-fnac="<?php echo $fnacP; ?>"
                                  data-edad="<?php echo $edadP; ?>"
                                  data-sexo="<?php echo $sexoP; ?>"
                                  data-lnac="<?php echo $lnacP; ?>"
                                  data-esp="<?php echo $espP; ?>"
                                  data-acon="<?php echo $aconP; ?>"
                                  data-ubicacion="<?php echo $ubicTxt; ?>"
                                  data-direccion="<?php echo $dirP; ?>"
                                  data-correo="<?php echo $corP; ?>"
                                  data-tel="<?php echo $telP; ?>"
                                  data-estado="<?php echo $estP; ?>"
                                  data-toggle="modal" data-target="#ModalConsultaProfesor"
                                  onclick="verProfesorModal(this)" title="Visualizar"><i class="mdi mdi-eye"></i></button>
                          <button type="button" class="btn btn-accion-editar"
                                  data-cedula="<?php echo $cedP; ?>"
                                  data-nombres="<?php echo $nomP; ?>"
                                  data-apellidos="<?php echo $apeP; ?>"
                                  data-cargo="<?php echo $cargoP; ?>"
                                  data-espid="<?php echo (int)($p['codigo_especialidad'] ?? 0); ?>"
                                  data-estadoid="<?php echo (int)($p['id_estado'] ?? 0); ?>"
                                  data-municipioid="<?php echo (int)($p['id_municipio'] ?? 0); ?>"
                                  data-parroquiaid="<?php echo (int)($p['id_parroquia'] ?? 0); ?>"
                                  data-direccion="<?php echo htmlspecialchars($p['direccion_habitacion'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                  data-correo="<?php echo htmlspecialchars($p['correo_electronico'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                  data-tel="<?php echo htmlspecialchars($p['telefono'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                                  data-estado="<?php echo $estP; ?>"
                                  data-toggle="modal" data-target="#ModalModificarProfesor"
                                  onclick="editarProfesorModal(this)" title="Modificar"><i class="mdi mdi-pencil"></i></button>
                          <form class="FormularioAjax d-inline" action="<?php echo APP_URL; ?>router/requestProfesor.php" method="POST" data-form="update">
                            <input type="hidden" name="cambiarEstadoProfesor" value="1">
                            <input type="hidden" name="cedula_status" value="<?php echo $cedP; ?>">
                            <input type="hidden" name="estado_actual" value="<?php echo $estP; ?>">
                            <button type="submit" class="btn btn-accion-estado <?php echo $esAct ? 'btn-accion-activo' : 'btn-accion-inactivo'; ?>" title="Activar / Desactivar">
                              <i class="mdi mdi-<?php echo $esAct ? 'toggle-switch' : 'toggle-switch-off'; ?>"></i>
                            </button>
                          </form>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr><td colspan="8" class="text-center text-muted py-5">Sin profesores registrados</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

      </div>
    </div>

  </div>
</div>

<!-- Modal Consulta Profesor -->
<div class="modal fade dash-modal" id="ModalConsultaProfesor" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-eye text-warning mr-1"></i> Expediente del Personal</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body p-4">
        <div class="row mb-3">
          <div class="col-md-3"><strong>Cédula:</strong> <br><span id="cp-cedula" class="text-dark font-weight-bold"></span></div>
          <div class="col-md-3"><strong>Nombres:</strong> <br><span id="cp-nombres" class="text-muted"></span></div>
          <div class="col-md-3"><strong>Apellidos:</strong> <br><span id="cp-apellidos" class="text-muted"></span></div>
          <div class="col-md-3"><strong>Cargo:</strong> <br><span id="cp-cargo" class="badge bg-warning text-dark font-weight-bold"></span></div>
        </div>
        <div class="row mb-3">
          <div class="col-md-3"><strong>Fecha Nac.:</strong> <br><span id="cp-fnac" class="text-muted"></span></div>
          <div class="col-md-2"><strong>Edad:</strong> <br><span id="cp-edad" class="text-muted"></span></div>
          <div class="col-md-3"><strong>Sexo:</strong> <br><span id="cp-sexo" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Lugar Nac.:</strong> <br><span id="cp-lnac" class="text-muted"></span></div>
        </div>
        <div class="row mb-3">
          <div class="col-md-4"><strong>Teléfono:</strong> <br><span id="cp-telefono" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Correo:</strong> <br><span id="cp-correo" class="text-muted"></span></div>
          <div class="col-md-4"><strong>Estado:</strong> <br><span id="cp-estado" class="text-muted"></span></div>
        </div>
        <hr class="dash-divider">
        <div class="row mb-3">
          <div class="col-md-6"><strong>Estado / Municipio / Parroquia:</strong> <br><span id="cp-ubicacion" class="text-dark font-weight-bold"></span></div>
          <div class="col-md-6"><strong>Dirección de Habitación:</strong> <br><span id="cp-direccion" class="text-muted"></span></div>
        </div>
        <div class="row mb-0">
          <div class="col-md-6"><strong>Especialidad Registrada:</strong> <br><span id="cp-especialidad" class="text-success font-weight-bold"></span></div>
          <div class="col-md-6"><strong>Área de Conocimiento:</strong> <br><span id="cp-acon" class="text-dark font-weight-bold"></span></div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-dash-light" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal Modificar Profesor -->
<div class="modal fade dash-modal" id="ModalModificarProfesor" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold"><i class="mdi mdi-pencil text-warning mr-1"></i> Modificar Datos del Profesor</h5>
        <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <form class="FormularioAjax dash-form" action="<?php echo APP_URL; ?>router/requestProfesor.php" method="POST" data-form="update">
        <div class="modal-body">
          <input type="hidden" name="actualizarProfesor" value="1">
          <input type="hidden" name="cedula_up" id="up-prof-cedula">
          <input type="hidden" name="lugar_nacimiento_up" id="up-prof-lugar-nacimiento">
          <div class="row">
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Nombres <span class="text-gold">*</span></label>
              <input type="text" class="form-control dash-input" name="nombres_up" id="up-prof-nombres" maxlength="50" required>
            </div>
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Apellidos <span class="text-gold">*</span></label>
              <input type="text" class="form-control dash-input" name="apellidos_up" id="up-prof-apellidos" maxlength="50" required>
            </div>
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Cargo <span class="text-gold">*</span></label>
              <select class="form-control dash-input" name="cargo_up" id="up-prof-cargo" required>
                <option value="Docente">Docente</option>
                <option value="Administrativo">Administrativo</option>
                <option value="Director">Director</option>
              </select>
            </div>
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Teléfono</label>
              <input type="tel" class="form-control dash-input" name="telefono_up" id="up-prof-telefono" maxlength="15" inputmode="numeric" pattern="[0-9]{7,15}">
            </div>
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Correo Electrónico</label>
              <input type="email" class="form-control dash-input" name="correo_up" id="up-prof-correo" maxlength="80">
            </div>
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Especialidad <span class="text-gold">*</span></label>
              <select class="form-control dash-input" name="especialidad_up" id="up-prof-esp" required>
                <?php foreach ($especialidades_act as $esp): ?>
                  <option value="<?php echo $esp['codigo_especialidad']; ?>"><?php echo htmlspecialchars($esp['descripcion'], ENT_QUOTES, 'UTF-8'); ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Estado <span class="text-gold">*</span></label>
              <select class="form-control dash-input" name="id_estado_up" id="up-prof-estado-geo" onchange="filtrarMunicipiosProfesor('up-prof-estado-geo', 'up-prof-municipio-geo', 'up-prof-parroquia-geo')" required>
                <option value="">— Seleccione Estado —</option>
                <?php foreach ($estados_act as $est): ?>
                  <option value="<?php echo $est['id_estado']; ?>"><?php echo htmlspecialchars($est['nombre_estado'], ENT_QUOTES, 'UTF-8'); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Municipio <span class="text-gold">*</span></label>
              <select class="form-control dash-input" name="id_municipio_up" id="up-prof-municipio-geo" onchange="filtrarParroquiasProfesor('up-prof-municipio-geo', 'up-prof-parroquia-geo')" required>
                <option value="">— Seleccione Municipio —</option>
              </select>
            </div>
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Parroquia <span class="text-gold">*</span></label>
              <select class="form-control dash-input" name="id_parroquia_up" id="up-prof-parroquia-geo" onchange="actualizarTextoLugarNacimientoProfesor('up-prof-lugar-nacimiento', 'up-prof-estado-geo', 'up-prof-municipio-geo', 'up-prof-parroquia-geo')" required>
                <option value="">— Seleccione Parroquia —</option>
              </select>
            </div>

            <div class="col-md-8 form-group mb-0">
              <label class="font-weight-bold text-dark">Dirección de Habitación</label>
              <input type="text" class="form-control dash-input" name="direccion_up" id="up-prof-direccion" maxlength="150" required>
            </div>
            <div class="col-md-4 form-group mb-0">
              <label class="font-weight-bold text-dark">Estado</label>
              <select class="form-control dash-input" name="estado_up" id="up-prof-estado">
                <option value="Activo">Activo</option>
                <option value="Inactivo">Inactivo</option>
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

<script>
const municipiosProfGlob = <?php echo json_encode($municipios_act, JSON_UNESCAPED_UNICODE); ?>;
const parroquiasProfGlob = <?php echo json_encode($parroquias_act, JSON_UNESCAPED_UNICODE); ?>;
const directorActivoCedula = <?php echo json_encode($director_activo_actual['cedula'] ?? '', JSON_UNESCAPED_UNICODE); ?>;

function calcularEdadDocente(fechaStr, inputId) {
  const el = document.getElementById(inputId);
  if (!el || !fechaStr) return;
  const hoy = new Date();
  const p = fechaStr.split('-');
  let edad = hoy.getFullYear() - parseInt(p[0], 10);
  const m = hoy.getMonth() - (parseInt(p[1], 10) - 1);
  if (m < 0 || (m === 0 && hoy.getDate() < parseInt(p[2], 10))) edad--;
  el.value = edad >= 0 ? edad : 0;
}

function filtrarMunicipiosProfesor(idEstSel = 'prof-estado', idMunSel = 'prof-municipio', idParSel = 'prof-parroquia', munPreseleccionado = null, parPreseleccionada = null) {
  const selEst = document.getElementById(idEstSel);
  const selMun = document.getElementById(idMunSel);
  const selPar = document.getElementById(idParSel);
  if (!selEst || !selMun || !selPar) return;
  const estId = selEst.value;

  selMun.innerHTML = '<option value="">— Seleccione Municipio —</option>';
  selPar.innerHTML = '<option value="">— Seleccione Parroquia —</option>';
  selPar.disabled  = true;

  if (!estId) {
    selMun.disabled = true;
    actualizarTextoLugarNacimientoProfesor(idEstSel === 'prof-estado' ? 'prof-lugar-nacimiento' : 'up-prof-lugar-nacimiento', idEstSel, idMunSel, idParSel);
    return;
  }

  const filtrados = municipiosProfGlob.filter(m => String(m.id_estado) === String(estId));
  filtrados.forEach(m => {
    const op = document.createElement('option');
    op.value = m.id_municipio;
    op.textContent = m.nombre_municipio;
    if (munPreseleccionado && String(m.id_municipio) === String(munPreseleccionado)) {
      op.selected = true;
    }
    selMun.appendChild(op);
  });

  selMun.disabled = false;

  if (munPreseleccionado) {
    filtrarParroquiasProfesor(idMunSel, idParSel, parPreseleccionada);
  }
  actualizarTextoLugarNacimientoProfesor(idEstSel === 'prof-estado' ? 'prof-lugar-nacimiento' : 'up-prof-lugar-nacimiento', idEstSel, idMunSel, idParSel);
  if (typeof window.syncSearchableSelects === 'function') window.syncSearchableSelects();
}

function filtrarParroquiasProfesor(idMunSel = 'prof-municipio', idParSel = 'prof-parroquia', parPreseleccionada = null) {
  const selMun = document.getElementById(idMunSel);
  const selPar = document.getElementById(idParSel);
  if (!selMun || !selPar) return;
  const munId = selMun.value;

  selPar.innerHTML = '<option value="">— Seleccione Parroquia —</option>';

  if (!munId) {
    selPar.disabled = true;
    actualizarTextoLugarNacimientoProfesor(idMunSel === 'prof-municipio' ? 'prof-lugar-nacimiento' : 'up-prof-lugar-nacimiento', idMunSel === 'prof-municipio' ? 'prof-estado' : 'up-prof-estado-geo', idMunSel, idParSel);
    return;
  }

  const filtradas = parroquiasProfGlob.filter(p => String(p.id_municipio) === String(munId));
  filtradas.forEach(p => {
    const op = document.createElement('option');
    op.value = p.id_parroquia;
    op.textContent = p.nombre_parroquia;
    if (parPreseleccionada && String(p.id_parroquia) === String(parPreseleccionada)) {
      op.selected = true;
    }
    selPar.appendChild(op);
  });

  selPar.disabled = false;
  actualizarTextoLugarNacimientoProfesor(idMunSel === 'prof-municipio' ? 'prof-lugar-nacimiento' : 'up-prof-lugar-nacimiento', idMunSel === 'prof-municipio' ? 'prof-estado' : 'up-prof-estado-geo', idMunSel, idParSel);
  if (typeof window.syncSearchableSelects === 'function') window.syncSearchableSelects();
}

function actualizarTextoLugarNacimientoProfesor(targetId = 'prof-lugar-nacimiento', idEstSel = 'prof-estado', idMunSel = 'prof-municipio', idParSel = 'prof-parroquia') {
  const hidden = document.getElementById(targetId);
  const selects = [idEstSel, idMunSel, idParSel].map(id => document.getElementById(id));
  if (!hidden || selects.some(select => !select) || !selects[2].value) {
    if (hidden) hidden.value = '';
    return;
  }
  hidden.value = selects.map(select => select.options[select.selectedIndex]?.textContent.trim() || '').join(', ');
}

function resetearUbicacionProfesor() {
  window.setTimeout(() => {
    const selEstado = document.getElementById('prof-estado');
    const selMun = document.getElementById('prof-municipio');
    const selPar = document.getElementById('prof-parroquia');
    if (selEstado) selEstado.value = '';
    if (selMun) {
      selMun.innerHTML = '<option value="">Seleccione primero Estado...</option>';
      selMun.disabled = true;
    }
    if (selPar) {
      selPar.innerHTML = '<option value="">Seleccione primero Municipio...</option>';
      selPar.disabled = true;
    }
    actualizarTextoLugarNacimientoProfesor();
    if (typeof window.syncSearchableSelects === 'function') window.syncSearchableSelects();
  }, 0);
}

function verProfesorModal(b) {
  document.getElementById('cp-cedula').textContent       = b.getAttribute('data-cedula') || '—';
  document.getElementById('cp-nombres').textContent      = b.getAttribute('data-nombres') || '—';
  document.getElementById('cp-apellidos').textContent    = b.getAttribute('data-apellidos') || '—';
  document.getElementById('cp-cargo').textContent        = b.getAttribute('data-cargo') || 'Docente';
  document.getElementById('cp-fnac').textContent         = b.getAttribute('data-fnac') || '—';
  document.getElementById('cp-edad').textContent         = b.getAttribute('data-edad') || '—';
  document.getElementById('cp-sexo').textContent         = b.getAttribute('data-sexo') || '—';
  document.getElementById('cp-lnac').textContent         = b.getAttribute('data-lnac') || '—';
  document.getElementById('cp-especialidad').textContent = b.getAttribute('data-esp') || '—';
  document.getElementById('cp-acon').textContent         = b.getAttribute('data-acon') || '—';
  document.getElementById('cp-ubicacion').textContent    = b.getAttribute('data-ubicacion') || '—';
  document.getElementById('cp-direccion').textContent    = b.getAttribute('data-direccion') || '—';
  document.getElementById('cp-correo').textContent       = b.getAttribute('data-correo') || '—';
  document.getElementById('cp-telefono').textContent     = b.getAttribute('data-tel') || '—';
  document.getElementById('cp-estado').textContent       = b.getAttribute('data-estado') || 'Activo';
}

function editarProfesorModal(b) {
  const cedula = b.getAttribute('data-cedula') || '';
  const cargo  = b.getAttribute('data-cargo') || 'Docente';

  document.getElementById('up-prof-cedula').value    = cedula;
  document.getElementById('up-prof-nombres').value   = b.getAttribute('data-nombres') || '';
  document.getElementById('up-prof-apellidos').value = b.getAttribute('data-apellidos') || '';
  document.getElementById('up-prof-telefono').value  = b.getAttribute('data-tel') || '';
  document.getElementById('up-prof-correo').value    = b.getAttribute('data-correo') || '';
  document.getElementById('up-prof-esp').value       = b.getAttribute('data-espid') || '';
  document.getElementById('up-prof-direccion').value = b.getAttribute('data-direccion') || '';
  document.getElementById('up-prof-estado').value    = b.getAttribute('data-estado') || 'Activo';

  const selCargo = document.getElementById('up-prof-cargo');
  if (selCargo) {
    const optDir = Array.from(selCargo.options).find(o => o.value === 'Director');
    if (optDir) {
      const bloqueado = directorActivoCedula !== '' && String(directorActivoCedula) !== String(cedula);
      optDir.disabled = bloqueado;
      optDir.textContent = bloqueado ? 'Director (Ya existe un Director activo)' : 'Director';
    }
    selCargo.value = cargo;
  }

  const estId = b.getAttribute('data-estadoid') || '';
  const munId = b.getAttribute('data-municipioid') || '';
  const parId = b.getAttribute('data-parroquiaid') || '';

  const selEst = document.getElementById('up-prof-estado-geo');
  if (selEst) {
    selEst.value = estId;
    filtrarMunicipiosProfesor('up-prof-estado-geo', 'up-prof-municipio-geo', 'up-prof-parroquia-geo', munId, parId);
  }
  if (typeof window.syncSearchableSelects === 'function') window.syncSearchableSelects();
}

function filtrarProfesoresTabla() {
  const q = (document.getElementById('buscar-profesor')?.value || '').toLowerCase().trim();
  document.querySelectorAll('#tbody-profesores tr').forEach(tr => {
    if (tr.cells.length <= 1) return;
    tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
  });
}

window.addEventListener('formdraft:restored', function (event) {
  if (!event.detail || event.detail.source !== 'profesor') return;
  const values = event.detail.values;
  const estado = document.getElementById('prof-estado');
  if (estado && values['prof-estado']) {
    estado.value = values['prof-estado'];
    filtrarMunicipiosProfesor(
      'prof-estado',
      'prof-municipio',
      'prof-parroquia',
      values['prof-municipio'] || null,
      values['prof-parroquia'] || null
    );
  }
  if (values['fecha_nacimiento']) {
    calcularEdadDocente(values['fecha_nacimiento'], 'prof-edad');
  }
});
</script>