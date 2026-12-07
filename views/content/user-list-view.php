<?php
  $peticionAjax = false;
  if(file_exists("./controller/userController.php")){
      require_once "./controller/userController.php";
  }else{
      require_once "./controllers/userController.php";
  }
  $ins_usuario = new userController();

  $lista_roles_activos = [];
  $metricas_usuarios   = ["total" => 0, "activos" => 0, "inactivos" => 0, "roles" => 0];

  $lista_roles_activos = $ins_usuario->obtener_roles_controller();
  $metricas_usuarios   = $ins_usuario->obtener_metricas_usuarios_controller();
?>

<div class="main-panel w-100">
  <div class="content-wrapper w-100 px-4 py-4 dash-wrapper">

    <!-- Encabezado -->
    <div class="welcome-banner p-3 px-4 mb-4 shadow-sm">
      <div class="d-flex align-items-center">
        <span class="welcome-icon mr-3 shadow-sm">
          <i class="mdi mdi-account-multiple"></i>
        </span>
        <div>
          <h4 class="font-weight-bold text-dark mb-0">Gestión de Usuarios</h4>
          <p class="text-muted mb-0 welcome-subtitle">Revise las cuentas registradas, roles asignados y el estado de los usuarios en el sistema.</p>
        </div>
      </div>
    </div>

    <!-- Tarjetas de Resumen (Conservando la sección de métricas de la vista de usuarios) -->
    <section class="row mb-4" aria-label="User summary">
      <div class="col-12 col-sm-6 col-xl-3 mb-3 mb-xl-0">
        <div class="card dash-subcard h-100 shadow-sm">
          <div class="card-body d-flex align-items-center justify-content-between">
            <div>
              <p class="text-muted small font-weight-bold mb-1">Total Usuarios</p>
              <h3 class="font-weight-bold text-dark mb-0"><?php echo $metricas_usuarios['total']; ?></h3>
              <small class="text-muted">Registrados en BD</small>
            </div>
            <span class="welcome-icon shadow-sm">
              <i class="mdi mdi-account-group text-warning"></i>
            </span>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-xl-3 mb-3 mb-xl-0">
        <div class="card dash-subcard h-100 shadow-sm">
          <div class="card-body d-flex align-items-center justify-content-between">
            <div>
              <p class="text-muted small font-weight-bold mb-1">Activos</p>
              <h3 class="font-weight-bold text-success mb-0"><?php echo $metricas_usuarios['activos']; ?></h3>
              <small class="text-success">Cuentas habilitadas</small>
            </div>
            <span class="welcome-icon shadow-sm">
              <i class="mdi mdi-check-circle-outline text-success"></i>
            </span>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-xl-3 mb-3 mb-sm-0">
        <div class="card dash-subcard h-100 shadow-sm">
          <div class="card-body d-flex align-items-center justify-content-between">
            <div>
              <p class="text-muted small font-weight-bold mb-1">Roles Activos</p>
              <h3 class="font-weight-bold text-dark mb-0"><?php echo $metricas_usuarios['roles']; ?></h3>
              <small class="text-warning">Perfiles disponibles</small>
            </div>
            <span class="welcome-icon shadow-sm">
              <i class="mdi mdi-shield-account-outline text-warning"></i>
            </span>
          </div>
        </div>
      </div>

      <div class="col-12 col-sm-6 col-xl-3">
        <div class="card dash-subcard h-100 shadow-sm">
          <div class="card-body d-flex align-items-center justify-content-between">
            <div>
              <p class="text-muted small font-weight-bold mb-1">Inactivos</p>
              <h3 class="font-weight-bold text-danger mb-0"><?php echo $metricas_usuarios['inactivos']; ?></h3>
              <small class="text-danger">Cuentas suspendidas</small>
            </div>
            <span class="welcome-icon shadow-sm">
              <i class="mdi mdi-cancel text-danger"></i>
            </span>
          </div>
        </div>
      </div>
    </section>

    <!-- Contenedor Principal de Lista de Usuarios -->
    <section class="dash-card p-4 mb-4">
      <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap">
        <div>
          <h5 class="font-weight-bold mb-1 text-dark">
            <i class="mdi mdi-table text-warning mr-1"></i> Lista de Usuarios
          </h5>
          <p class="text-muted small mb-0">Busque, revise y administre las cuentas de usuario del sistema.</p>
        </div>
        <div class="d-flex align-items-center mt-2 mt-md-0">
          <span id="total-usuarios" class="badge dash-badge-pill mr-3"><?php echo $metricas_usuarios['total']; ?> usuarios</span>
          <a class="btn btn-dash-primary btn-sm px-3" href="<?php echo APP_URL; ?>user-add/">
            <i class="mdi mdi-account-plus mr-1"></i> Agregar Usuario
          </a>
        </div>
      </div>

      <!-- Buscador estilo estudiante-view -->
      <div class="mb-4">
        <div class="search-box-dash">
          <i class="mdi mdi-magnify"></i>
          <input type="text" class="form-control" id="buscar-usuario" placeholder="Buscar usuario por username, nombre, correo o rol..." oninput="filtrarTablaUsuarios()">
        </div>
      </div>

      <!-- Tabla de Usuarios -->
      <div class="table-responsive">
        <table class="table table-hover table-bordered table-categorizada dash-table" id="usersTable">
          <thead>
            <tr>
              <th class="font-weight-bold">Usuario</th>
              <th class="font-weight-bold">Nombre y Correo</th>
              <th class="font-weight-bold">Teléfono</th>
              <th class="font-weight-bold">Rol</th>
              <th class="font-weight-bold text-center">Estado</th>
              <th class="font-weight-bold text-center">Acciones</th>
            </tr>
          </thead>
          <tbody id="tbody-usuarios">
            <?php
              echo $ins_usuario->list_users_controller();
            ?>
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
              <input class="form-control dash-input" name="Email_reg" id="up-email" type="email" required>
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
              <select class="form-control dash-input" name="usuario_estatus" id="up-estatus">
                <option value="1">Activo</option>
                <option value="0">Inactivo</option>
              </select>
            </div>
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
          <div class="col-md-6"><strong>ID:</strong> <br><span id="c-usuario_id" class="text-muted"></span></div>
          <div class="col-md-6"><strong>Usuario:</strong> <br><span id="c-username" class="text-muted"></span></div>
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
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-dash-light" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<script>
function cargarDatosUpdateUsuario(boton) {
    let datos = JSON.parse(boton.getAttribute('data-usuario'));
    document.getElementById('up-usuario_id').value = datos.usuario_id || '';
    document.getElementById('up-nombres').value    = datos.usuario_nombre || '';
    document.getElementById('up-apellidos').value  = datos.usuario_apellido || '';
    document.getElementById('up-email').value      = datos.usuario_email || '';
    document.getElementById('up-telefono').value   = datos.usuario_telefono || '';
    document.getElementById('up-rol').value        = datos.usuario_rol || '';
    document.getElementById('up-username').value   = datos.usuario_username || '';
    document.getElementById('up-estatus').value    = (datos.usuario_estatus !== undefined) ? datos.usuario_estatus : '1';
}

function cargarDatosConsultaUsuario(boton) {
    let datos = JSON.parse(boton.getAttribute('data-usuario'));
    document.getElementById('c-usuario_id').textContent = datos.usuario_id || 'N/A';
    document.getElementById('c-username').textContent   = datos.usuario_username || 'N/A';
    document.getElementById('c-nombres').textContent    = datos.usuario_nombre || 'N/A';
    document.getElementById('c-apellidos').textContent  = datos.usuario_apellido || 'N/A';
    document.getElementById('c-email').textContent      = datos.usuario_email || 'N/A';
    document.getElementById('c-telefono').textContent   = datos.usuario_telefono || 'N/A';
    document.getElementById('c-rol').textContent        = datos.rol_descripcion || 'N/A';
    document.getElementById('c-estatus').textContent    = (datos.usuario_estatus == 1) ? 'Activo' : 'Inactivo';
}

function filtrarTablaUsuarios() {
    const termino = (document.getElementById('buscar-usuario')?.value || '').toLowerCase().trim();
    const filas = document.querySelectorAll('#tbody-usuarios tr');
    filas.forEach(fila => {
        if (fila.cells.length <= 1) return;
        fila.style.display = fila.textContent.toLowerCase().includes(termino) ? '' : 'none';
    });
}
</script>