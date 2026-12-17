<?php
  require_once __DIR__ . '/../../config/APP.php';
  require_once __DIR__ . '/../../config/session.php';
  app_require_authenticated_session();
  app_require_administrator();

  $es_admin_principal = function_exists('app_is_main_admin') && app_is_main_admin();

  $peticionAjax = false;
  if(file_exists("./controller/userController.php")){
      require_once "./controller/userController.php";
  }else{
      require_once "./controllers/userController.php";
  }
  $ins_usuario = new userController();

  $lista_roles_activos = $ins_usuario->obtener_roles_controller();
  $preguntas_seguridad = $ins_usuario->obtener_preguntas_seguridad_controller();
  $metricas_usuarios   = $ins_usuario->obtener_metricas_usuarios_controller();
?>

<div class="main-panel w-100">
  <div class="content-wrapper w-100 px-4 py-4 dash-wrapper">

    <!-- Encabezado -->
    <div class="welcome-banner p-3 px-4 mb-4 shadow-sm">
      <div class="d-flex align-items-center justify-content-between flex-wrap">
        <div class="d-flex align-items-center">
          <span class="welcome-icon mr-3 shadow-sm">
            <i class="mdi mdi-account-multiple"></i>
          </span>
          <div>
            <h4 class="font-weight-bold text-dark mb-0">Gestión de Usuarios Activos</h4>
            <p class="text-muted mb-0 welcome-subtitle">Administra las cuentas activas y sus roles. Solo el usuario ADMIN principal puede desactivar o habilitar otros usuarios.</p>
          </div>
        </div>
        <div class="mt-2 mt-md-0">
          <a class="btn btn-dash-light btn-sm px-3 mr-2" href="<?php echo APP_URL; ?>user-inactive/">
            <i class="mdi mdi-account-off-outline mr-1"></i> Inactivos (<?php echo $metricas_usuarios['inactivos']; ?>)
          </a>
          <a class="btn btn-dash-light btn-sm px-3" href="<?php echo APP_URL; ?>user-history/">
            <i class="mdi mdi-history mr-1"></i> Historial
          </a>
        </div>
      </div>
    </div>

    <!-- Contenedor Principal de Lista de Usuarios -->
    <section class="dash-card p-4 mb-4">
      <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap">
        <div>
          <h5 class="font-weight-bold mb-1 text-dark">
            <i class="mdi mdi-account-group text-warning mr-1"></i> Usuarios Activos
          </h5>
          <p class="text-muted small mb-0">Los usuarios deshabilitados se trasladan automáticamente a la lista de Usuarios Inactivos.</p>
        </div>
        <div class="d-flex align-items-center flex-wrap mt-2 mt-md-0">
          <span id="total-usuarios" class="badge dash-badge-pill mr-2 mb-2 mb-md-0" aria-live="polite"><?php echo $metricas_usuarios['activos']; ?> activos</span>
          <a class="btn btn-dash-primary btn-sm px-3" href="<?php echo APP_URL; ?>user-add/">
            <i class="mdi mdi-account-plus mr-1"></i> Agregar Usuario
          </a>
        </div>
      </div>

      <div class="alert alert-light border py-2 px-3 mb-3 small" role="note">
        <i class="mdi mdi-shield-account-outline text-warning mr-1" aria-hidden="true"></i>
        Para habilitar la recuperación por preguntas aleatorias en cuentas existentes, edítalas y configura sus tres preguntas de seguridad.
      </div>

      <div class="mb-4">
        <div class="search-box-dash">
          <i class="mdi mdi-magnify" aria-hidden="true"></i>
          <input type="search" class="form-control" id="buscar-usuario" aria-label="Buscar usuarios"
            placeholder="Buscar por usuario, nombre, correo o rol..." oninput="filtrarTablaUsuarios()">
        </div>
      </div>

      <!-- Tabla de Usuarios -->
      <div class="table-responsive w-100">
        <table class="table table-hover table-bordered table-categorizada dash-table align-middle w-100" id="usersTable">
          <thead>
            <tr>
              <th scope="col" class="font-weight-bold">Usuario</th>
              <th scope="col" class="font-weight-bold">Nombre y Correo</th>
              <th scope="col" class="font-weight-bold">Teléfono</th>
              <th scope="col" class="font-weight-bold">Rol</th>
              <th scope="col" class="font-weight-bold text-center">Estado</th>
              <th scope="col" class="font-weight-bold text-center">Acciones</th>
            </tr>
          </thead>
          <tbody id="tbody-usuarios">
            <?php
              echo $ins_usuario->list_users_controller();
            ?>
            <tr id="sin-resultados-usuarios" hidden>
              <td colspan="6" class="text-center text-muted py-4">
                <i class="mdi mdi-account-search-outline d-block mb-2" aria-hidden="true"></i>
                No se encontraron usuarios con esos criterios.
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>

  </div>
</div>

<!-- Modal Modificar Usuario -->
<div class="modal fade dash-modal" id="ModalModificarUsuario" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold">
          <i class="mdi mdi-pencil text-warning mr-1"></i> Modificar Datos del Usuario
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form class="FormularioAjax dash-form" action="<?php echo APP_URL; ?>router/requestUser.php" method="POST" data-form="update" autocomplete="off">
        <div class="modal-body">
          <input type="hidden" name="actualizarUsuario" value="1">
          <input type="hidden" name="usuario_id" id="up-usuario_id">

          <h6 class="text-dark font-weight-bold mb-3">
            <i class="mdi mdi-card-account-details text-warning mr-1"></i> Datos Personales y Rol
          </h6>
          <div class="row">
            <div class="col-md-6 form-group">
              <label class="font-weight-bold text-dark">Nombres <span class="text-gold">*</span></label>
              <input class="form-control dash-input" name="Nombres_reg" id="up-nombres" type="text" required>
            </div>
            <div class="col-md-6 form-group">
              <label class="font-weight-bold text-dark">Apellidos <span class="text-gold">*</span></label>
              <input class="form-control dash-input" name="Apellidos_reg" id="up-apellidos" type="text" required>
            </div>
            <div class="col-md-6 form-group">
              <label class="font-weight-bold text-dark">Email <span class="text-gold">*</span></label>
              <input class="form-control dash-input" name="Email_reg" id="up-email" type="email" maxlength="30" required>
            </div>
            <div class="col-md-6 form-group">
              <label class="font-weight-bold text-dark">Teléfono <span class="text-gold">*</span></label>
              <input class="form-control dash-input" name="Telefono_reg" id="up-telefono" type="tel" inputmode="numeric" pattern="[0-9+]{7,15}" required>
            </div>
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Rol <span class="text-gold">*</span></label>
              <select class="form-control dash-input" name="Rol_reg" id="up-rol" required>
                <option value="">— Seleccione —</option>
                <?php foreach ($lista_roles_activos as $rol): ?>
                  <option value="<?php echo $rol['rol_id']; ?>">
                    <?php echo htmlspecialchars($rol['rol_descripcion'], ENT_QUOTES, 'UTF-8'); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Usuario <span class="text-gold">*</span></label>
              <input class="form-control dash-input" name="Username_reg" id="up-username" type="text" required>
            </div>
            <div class="col-md-4 form-group">
              <label class="font-weight-bold text-dark">Estado</label>
              <?php if($es_admin_principal): ?>
                <select class="form-control dash-input" name="usuario_estatus" id="up-estatus">
                  <option value="1">Activo</option>
                  <option value="0">Inactivo</option>
                </select>
              <?php else: ?>
                <input type="hidden" name="usuario_estatus" id="up-estatus-hidden" value="1">
                <select class="form-control dash-input" id="up-estatus" disabled>
                  <option value="1">Activo</option>
                  <option value="0">Inactivo</option>
                </select>
                <small class="text-muted">Solo ADMIN puede cambiar el estado.</small>
              <?php endif; ?>
            </div>
          </div>

          <hr class="dash-divider">
          <h6 class="text-dark font-weight-bold mb-1">
            <i class="mdi mdi-shield-question text-warning mr-1"></i> Preguntas de Seguridad
          </h6>
          <p class="text-muted small">Opcional al editar. Completa las tres preguntas (sin repetir) para configurar o reemplazar las preguntas de recuperación.</p>
          <div class="row">
            <?php for($i = 1; $i <= 3; $i++): ?>
              <div class="col-md-6 form-group">
                <label class="font-weight-bold text-dark">Pregunta <?php echo $i; ?></label>
                <select class="form-control dash-input js-pregunta-seguridad-up" id="up-pregunta-<?php echo $i; ?>" name="Pregunta<?php echo $i; ?>_up">
                  <option value="">— No modificar —</option>
                  <?php foreach($preguntas_seguridad as $questionId => $questionText): ?>
                    <option value="<?php echo (int)$questionId; ?>"><?php echo htmlspecialchars($questionText, ENT_QUOTES, 'UTF-8'); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-6 form-group">
                <label class="font-weight-bold text-dark">Respuesta <?php echo $i; ?></label>
                <input class="form-control dash-input" id="up-respuesta-<?php echo $i; ?>" name="Respuesta<?php echo $i; ?>_up" type="text" maxlength="100" autocomplete="off">
              </div>
            <?php endfor; ?>
          </div>

          <hr class="dash-divider">
          <h6 class="text-dark font-weight-bold mb-3">
            <i class="mdi mdi-lock-outline text-warning mr-1"></i> Cambiar Contraseña (Opcional)
          </h6>
          <div class="row">
            <div class="col-md-6 form-group mb-0">
              <label class="font-weight-bold text-dark">Nueva Contraseña</label>
              <input class="form-control dash-input" name="Password_up" type="password" placeholder="Dejar vacío para no cambiar">
            </div>
            <div class="col-md-6 form-group mb-0">
              <label class="font-weight-bold text-dark">Confirmar Contraseña</label>
              <input class="form-control dash-input" name="Password_confirm_up" type="password" placeholder="Repita la nueva contraseña">
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-dash-primary">
            <i class="mdi mdi-content-save mr-1"></i> Guardar Cambios
          </button>
          <button type="button" class="btn btn-dash-light" data-dismiss="modal">Cancelar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Consulta Usuario -->
<div class="modal fade dash-modal" id="ModalConsultaUsuario" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold">
          <i class="mdi mdi-eye text-warning mr-1"></i> Consultar Datos del Usuario
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body p-4">
        <h6 class="text-dark font-weight-bold mb-3 border-bottom dash-divider pb-2">
          <i class="mdi mdi-card-account-details text-warning mr-1"></i> Información de la Cuenta
        </h6>
        <div class="row mb-3">
          <div class="col-12"><strong>Usuario:</strong> <br><span id="c-username" class="text-muted"></span></div>
        </div>
        <div class="row mb-3">
          <div class="col-md-6"><strong>Nombres:</strong> <br><span id="c-nombres" class="text-muted"></span></div>
          <div class="col-md-6"><strong>Apellidos:</strong> <br><span id="c-apellidos" class="text-muted"></span></div>
        </div>
        <div class="row mb-3">
          <div class="col-md-6"><strong>Correo:</strong> <br><span id="c-email" class="text-muted"></span></div>
          <div class="col-md-6"><strong>Teléfono:</strong> <br><span id="c-telefono" class="text-muted"></span></div>
        </div>
        <div class="row mb-0">
          <div class="col-md-6"><strong>Rol:</strong> <br><span id="c-rol" class="text-muted"></span></div>
          <div class="col-md-6"><strong>Estado:</strong> <br><span id="c-estatus" class="text-muted"></span></div>
        </div>
        <div class="mt-3"><strong>Acceso:</strong> <br><span id="c-bloqueo" class="text-muted"></span></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-dash-light" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<script>
function actualizarPreguntasUnicasUpdate() {
    const selects = Array.from(document.querySelectorAll('.js-pregunta-seguridad-up'));
    const seleccionadas = selects.map(sel => sel.value).filter(Boolean);

    selects.forEach(sel => {
        const valorPropio = sel.value;
        Array.from(sel.options).forEach(opt => {
            if (!opt.value) {
                opt.hidden = false;
                opt.disabled = false;
                return;
            }
            const usadaEnOtro = seleccionadas.includes(opt.value) && opt.value !== valorPropio;
            opt.hidden = usadaEnOtro;
            opt.disabled = usadaEnOtro;
        });
    });

    if (typeof window.syncSearchableSelects === 'function') {
        window.syncSearchableSelects();
    }
}

function cargarDatosUpdateUsuario(boton) {
    let datos = JSON.parse(boton.getAttribute('data-usuario'));
    const estVal = (datos.usuario_estatus !== undefined) ? String(datos.usuario_estatus) : '1';
    document.getElementById('up-usuario_id').value = datos.usuario_id || '';
    document.getElementById('up-nombres').value    = datos.usuario_nombre || '';
    document.getElementById('up-apellidos').value  = datos.usuario_apellido || '';
    document.getElementById('up-email').value      = datos.usuario_email || '';
    document.getElementById('up-telefono').value   = datos.usuario_telefono || '';
    document.getElementById('up-rol').value        = datos.usuario_rol || '';
    document.getElementById('up-username').value   = datos.usuario_username || '';
    document.getElementById('up-estatus').value    = estVal;
    const hiddenEst = document.getElementById('up-estatus-hidden');
    if (hiddenEst) hiddenEst.value = estVal;

    document.querySelectorAll('.js-pregunta-seguridad-up').forEach(sel => { sel.value = ''; });
    for (let i = 1; i <= 3; i++) {
        const resp = document.getElementById('up-respuesta-' + i);
        if (resp) resp.value = '';
    }
    actualizarPreguntasUnicasUpdate();
}

function cargarDatosConsultaUsuario(boton) {
    let datos = JSON.parse(boton.getAttribute('data-usuario'));
    document.getElementById('c-username').textContent   = datos.usuario_username || 'N/A';
    document.getElementById('c-nombres').textContent    = datos.usuario_nombre || 'N/A';
    document.getElementById('c-apellidos').textContent  = datos.usuario_apellido || 'N/A';
    document.getElementById('c-email').textContent      = datos.usuario_email || 'N/A';
    document.getElementById('c-telefono').textContent   = datos.usuario_telefono || 'N/A';
    document.getElementById('c-rol').textContent        = datos.rol_descripcion || 'N/A';
    document.getElementById('c-estatus').textContent    = (datos.usuario_estatus == 1) ? 'Activo' : 'Inactivo';
    document.getElementById('c-bloqueo').textContent    = (datos.usuario_bloqueado == 1) ? 'Bloqueado; debe recuperarse con preguntas de seguridad.' : 'Sin bloqueo';
}

function filtrarTablaUsuarios() {
    const termino = (document.getElementById('buscar-usuario')?.value || '').toLowerCase().trim();
    const filas = Array.from(document.querySelectorAll('#tbody-usuarios tr'))
        .filter(fila => fila.id !== 'sin-resultados-usuarios' && fila.cells.length > 1);
    let visibles = 0;
    filas.forEach(fila => {
        const coincide = fila.textContent.toLowerCase().includes(termino);
        fila.style.display = coincide ? '' : 'none';
        if (coincide) visibles++;
    });

    const total = document.getElementById('total-usuarios');
    const sinResultados = document.getElementById('sin-resultados-usuarios');
    if (total) total.textContent = `${visibles} ${visibles === 1 ? 'activo' : 'activos'}`;
    if (sinResultados) sinResultados.hidden = filas.length === 0 || visibles > 0;
}

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.js-pregunta-seguridad-up').forEach(sel => {
        sel.addEventListener('change', actualizarPreguntasUnicasUpdate);
    });
});
</script>