<?php
  require_once __DIR__ . '/../../config/APP.php';
  require_once __DIR__ . '/../../config/session.php';
  app_require_authenticated_session();
  app_require_administrator();

  $peticionAjax = false;
  if(file_exists("./controller/userController.php")){
      require_once "./controller/userController.php";
  }else{
      require_once "./controllers/userController.php";
  }
  $ins_usuario = new userController();
  $metricas_usuarios = $ins_usuario->obtener_metricas_usuarios_controller();
?>

<div class="main-panel w-100">
  <div class="content-wrapper w-100 px-4 py-4 dash-wrapper">

    <!-- Encabezado -->
    <div class="welcome-banner p-3 px-4 mb-4 shadow-sm">
      <div class="d-flex align-items-center justify-content-between flex-wrap">
        <div class="d-flex align-items-center">
          <span class="welcome-icon mr-3 shadow-sm">
            <i class="mdi mdi-account-off-outline"></i>
          </span>
          <div>
            <h4 class="font-weight-bold text-dark mb-0">Lista de Usuarios Inactivos</h4>
            <p class="text-muted mb-0 welcome-subtitle">Consulta cuentas deshabilitadas y vuelve a habilitarlas cuando lo necesites.</p>
          </div>
        </div>
        <div class="mt-2 mt-md-0">
          <a class="btn btn-dash-light btn-sm px-3 mr-2" href="<?php echo APP_URL; ?>user-list/">
            <i class="mdi mdi-account-multiple mr-1"></i> Usuarios Activos (<?php echo $metricas_usuarios['activos']; ?>)
          </a>
          <a class="btn btn-dash-light btn-sm px-3" href="<?php echo APP_URL; ?>user-history/">
            <i class="mdi mdi-history mr-1"></i> Historial
          </a>
        </div>
      </div>
    </div>

    <section class="dash-card p-4 mb-4">
      <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap">
        <div>
          <h5 class="font-weight-bold mb-1 text-dark">
            <i class="mdi mdi-account-cancel-outline text-warning mr-1"></i> Cuentas Deshabilitadas
          </h5>
          <p class="text-muted small mb-0">Presiona el interruptor en la columna Acciones para habilitar nuevamente el acceso de un usuario.</p>
        </div>
        <span id="total-usuarios-inactivos" class="badge dash-badge-pill mt-2 mt-md-0" aria-live="polite">
          <?php echo $metricas_usuarios['inactivos']; ?> inactivos
        </span>
      </div>

      <div class="mb-4">
        <div class="search-box-dash">
          <i class="mdi mdi-magnify" aria-hidden="true"></i>
          <input type="search" class="form-control" id="buscar-usuario-inactivo" aria-label="Buscar usuarios inactivos"
            placeholder="Buscar por usuario, nombre, correo o rol..." oninput="filtrarTablaUsuariosInactivos()">
        </div>
      </div>

      <div class="table-responsive w-100">
        <table class="table table-hover table-bordered table-categorizada dash-table align-middle w-100" id="inactiveUsersTable">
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
          <tbody id="tbody-usuarios-inactivos">
            <?php
              echo $ins_usuario->list_inactive_users_controller();
            ?>
            <tr id="sin-resultados-inactivos" hidden>
              <td colspan="6" class="text-center text-muted py-4">
                <i class="mdi mdi-account-search-outline d-block mb-2" aria-hidden="true"></i>
                No se encontraron usuarios inactivos con esos criterios.
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>

  </div>
</div>

<!-- Modal Consulta Usuario Inactivo -->
<div class="modal fade dash-modal" id="ModalConsultaUsuario" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title font-weight-bold">
          <i class="mdi mdi-eye text-warning mr-1"></i> Consultar Usuario Inactivo
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body p-4">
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

function filtrarTablaUsuariosInactivos() {
    const termino = (document.getElementById('buscar-usuario-inactivo')?.value || '').toLowerCase().trim();
    const filas = Array.from(document.querySelectorAll('#tbody-usuarios-inactivos tr'))
        .filter(fila => fila.id !== 'sin-resultados-inactivos' && fila.cells.length > 1);
    let visibles = 0;
    filas.forEach(fila => {
        const coincide = fila.textContent.toLowerCase().includes(termino);
        fila.style.display = coincide ? '' : 'none';
        if (coincide) visibles++;
    });

    const total = document.getElementById('total-usuarios-inactivos');
    const sinResultados = document.getElementById('sin-resultados-inactivos');
    if (total) total.textContent = `${visibles} ${visibles === 1 ? 'inactivo' : 'inactivos'}`;
    if (sinResultados) sinResultados.hidden = filas.length === 0 || visibles > 0;
}
</script>