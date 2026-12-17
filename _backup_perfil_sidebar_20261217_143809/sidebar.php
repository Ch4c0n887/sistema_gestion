<?php
  // Detectar la ruta actual de forma ligera para marcar el menú activo automáticamente
  $uri_actual = isset($_GET['views']) ? trim($_GET['views'], '/') : basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
  $es_administrador_nav    = function_exists('app_is_administrator') && app_is_administrator();
  $puede_ver_historial_nav = function_exists('app_can_view_history') ? app_can_view_history() : $es_administrador_nav;
?>
<nav class="sidebar sidebar-offcanvas" id="sidebar">
  <div class="sidebar-brand-wrapper">
    <a class="sidebar-brand" href="<?php echo APP_URL; ?>dashboard/" aria-label="Ir al inicio">
      <img src="<?php echo APP_URL; ?>views/assets/images/brand_icons/1000780653.jpg" alt="Logo de Amalia Morandi">
    </a>
  </div>
  <ul class="nav">

    <!-- CATEGORÍA PRINCIPAL -->
    <li class="nav-item nav-category">Principal</li>

    <!-- Dashboard -->
    <li class="nav-item <?php echo ($uri_actual == 'dashboard' || $uri_actual == '') ? 'active' : ''; ?>">
      <a class="nav-link" href="<?php echo APP_URL; ?>dashboard/">
        <span class="icon-bg"><i class="mdi mdi-view-dashboard menu-icon"></i></span>
        <span class="menu-title">Menú de Inicio</span>
      </a>
    </li>

    <!-- Cursos -->
    <?php $en_cursos = in_array($uri_actual, ['motor', 'programa', 'curso']); ?>
    <li class="nav-item <?php echo $en_cursos ? 'active' : ''; ?>">
      <a class="nav-link" data-toggle="collapse" href="javascript:void(0)" data-target="#menu-Cursos" aria-expanded="<?php echo $en_cursos ? 'true' : 'false'; ?>" aria-controls="menu-Cursos">
        <span class="icon-bg"><i class="mdi mdi-school menu-icon"></i></span>
        <span class="menu-title">Cursos</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse <?php echo $en_cursos ? 'show' : ''; ?>" id="menu-Cursos">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item">
            <a class="nav-link <?php echo ($uri_actual == 'motor') ? 'active' : ''; ?>" href="<?php echo APP_URL; ?>motor">Motores</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?php echo ($uri_actual == 'programa') ? 'active' : ''; ?>" href="<?php echo APP_URL; ?>programa">Programas</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?php echo ($uri_actual == 'curso') ? 'active' : ''; ?>" href="<?php echo APP_URL; ?>curso">Cursos</a>
          </li>
        </ul>
      </div>
    </li>

    <!-- Lapso -->
    <?php $en_lapso = in_array($uri_actual, ['lapso', 'inscritos', 'archivados', 'egreso']); ?>
    <li class="nav-item <?php echo $en_lapso ? 'active' : ''; ?>">
      <a class="nav-link" data-toggle="collapse" href="javascript:void(0)" data-target="#menu-lapso" aria-expanded="<?php echo $en_lapso ? 'true' : 'false'; ?>" aria-controls="menu-lapso">
        <span class="icon-bg"><i class="mdi mdi-calendar-range menu-icon"></i></span>
        <span class="menu-title">Lapso</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse <?php echo $en_lapso ? 'show' : ''; ?>" id="menu-lapso">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item">
            <a class="nav-link <?php echo ($uri_actual == 'lapso') ? 'active' : ''; ?>" href="<?php echo APP_URL; ?>lapso">Gestionar Lapsos</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?php echo ($uri_actual == 'inscritos') ? 'active' : ''; ?>" href="<?php echo APP_URL; ?>inscritos">Inscritos por Lapso</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?php echo ($uri_actual == 'archivados') ? 'active' : ''; ?>" href="<?php echo APP_URL; ?>archivados">Estudiantes Archivados</a>
          </li>
        </ul>
      </div>
    </li>

    <!-- Profesor -->
    <?php $en_profesor = in_array($uri_actual, ['profesor', 'profesores', 'profesor-curso']); ?>
    <li class="nav-item <?php echo $en_profesor ? 'active' : ''; ?>">
      <a class="nav-link" data-toggle="collapse" href="javascript:void(0)" data-target="#menu-profesor" aria-expanded="<?php echo $en_profesor ? 'true' : 'false'; ?>" aria-controls="menu-profesor">
        <span class="icon-bg"><i class="mdi mdi-teach menu-icon"></i></span>
        <span class="menu-title">Profesor</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse <?php echo $en_profesor ? 'show' : ''; ?>" id="menu-profesor">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item">
            <a class="nav-link <?php echo ($uri_actual == 'profesor') ? 'active' : ''; ?>" href="<?php echo APP_URL; ?>profesor">Registrar Profesor</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?php echo ($uri_actual == 'profesores') ? 'active' : ''; ?>" href="<?php echo APP_URL; ?>profesores">Visualizar Profesores</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?php echo ($uri_actual == 'profesor-curso') ? 'active' : ''; ?>" href="<?php echo APP_URL; ?>profesor-curso">Asignar Cursos</a>
          </li>
        </ul>
      </div>
    </li>

    <!-- Formaciones -->
    <?php $en_formaciones = in_array($uri_actual, ['especialidades']); ?>
    <li class="nav-item <?php echo $en_formaciones ? 'active' : ''; ?>">
      <a class="nav-link" data-toggle="collapse" href="javascript:void(0)" data-target="#menu-formaciones" aria-expanded="<?php echo $en_formaciones ? 'true' : 'false'; ?>" aria-controls="menu-formaciones">
        <span class="icon-bg"><i class="mdi mdi-chart-bar menu-icon"></i></span>
        <span class="menu-title">Formaciones</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse <?php echo $en_formaciones ? 'show' : ''; ?>" id="menu-formaciones">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item">
            <a class="nav-link <?php echo ($uri_actual == 'especialidades') ? 'active' : ''; ?>" href="<?php echo APP_URL; ?>especialidades">Especialidades</a>
          </li>
        </ul>
      </div>
    </li>

    <!-- Inscripciones -->
    <?php $en_inscripciones = in_array($uri_actual, ['planilla', 'estudiante']); ?>
    <li class="nav-item <?php echo $en_inscripciones ? 'active' : ''; ?>">
      <a class="nav-link" data-toggle="collapse" href="javascript:void(0)" data-target="#menu-inscripciones" aria-expanded="<?php echo $en_inscripciones ? 'true' : 'false'; ?>" aria-controls="menu-inscripciones">
        <span class="icon-bg"><i class="mdi mdi-file-document-edit-outline menu-icon"></i></span>
        <span class="menu-title">Inscripciones</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse <?php echo $en_inscripciones ? 'show' : ''; ?>" id="menu-inscripciones">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item">
            <a class="nav-link <?php echo ($uri_actual == 'estudiante') ? 'active' : ''; ?>" href="<?php echo APP_URL; ?>estudiante">Estudiante</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?php echo ($uri_actual == 'planilla') ? 'active' : ''; ?>" href="<?php echo APP_URL; ?>planilla">Planilla</a>
          </li>
        </ul>
      </div>
    </li>

    <!-- Adicionales -->
    <?php $en_adiccionales = in_array($uri_actual, ['estado', 'municipio', 'parroquia', 'institucion', 'grado-instruccion', 'lugar-trabajo', 'area-conocimiento']); ?>
    <li class="nav-item <?php echo $en_adiccionales ? 'active' : ''; ?>">
      <a class="nav-link" data-toggle="collapse" href="javascript:void(0)" data-target="#menu-adiccionales" aria-expanded="<?php echo $en_adiccionales ? 'true' : 'false'; ?>" aria-controls="menu-adiccionales">
        <span class="icon-bg"><i class="mdi mdi-map-marker-multiple menu-icon"></i></span>
        <span class="menu-title">Adicionales</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse <?php echo $en_adiccionales ? 'show' : ''; ?>" id="menu-adiccionales">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item">
            <a class="nav-link <?php echo ($uri_actual == 'estado') ? 'active' : ''; ?>" href="<?php echo APP_URL; ?>estado">Estado</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?php echo ($uri_actual == 'municipio') ? 'active' : ''; ?>" href="<?php echo APP_URL; ?>municipio">Municipio</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?php echo ($uri_actual == 'parroquia') ? 'active' : ''; ?>" href="<?php echo APP_URL; ?>parroquia">Parroquia</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?php echo ($uri_actual == 'institucion') ? 'active' : ''; ?>" href="<?php echo APP_URL; ?>institucion">Institución</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?php echo ($uri_actual == 'grado-instruccion') ? 'active' : ''; ?>" href="<?php echo APP_URL; ?>grado-instruccion">Grado de Instrucción</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?php echo ($uri_actual == 'lugar-trabajo') ? 'active' : ''; ?>" href="<?php echo APP_URL; ?>lugar-trabajo">Lugar de Trabajo</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?php echo ($uri_actual == 'area-conocimiento') ? 'active' : ''; ?>" href="<?php echo APP_URL; ?>area-conocimiento">Área de Conocimiento</a>
          </li>
        </ul>
      </div>
    </li>

    <?php if($es_administrador_nav || $puede_ver_historial_nav): ?>
      <li class="nav-item nav-category">Configuración</li>
      <?php if($es_administrador_nav): ?>
        <?php $en_usuarios = in_array($uri_actual, ['user-add', 'user-list', 'user-inactive', 'user-history']); ?>
        <li class="nav-item <?php echo $en_usuarios ? 'active' : ''; ?>">
          <a class="nav-link" data-toggle="collapse" href="javascript:void(0)" data-target="#menu-auth" aria-expanded="<?php echo $en_usuarios ? 'true' : 'false'; ?>" aria-controls="menu-auth">
            <span class="icon-bg"><i class="mdi mdi-lock-outline menu-icon"></i></span>
            <span class="menu-title">Páginas de Usuario</span>
            <i class="menu-arrow"></i>
          </a>
          <div class="collapse <?php echo $en_usuarios ? 'show' : ''; ?>" id="menu-auth">
            <ul class="nav flex-column sub-menu">
              <li class="nav-item">
                <a class="nav-link <?php echo ($uri_actual == 'user-add') ? 'active' : ''; ?>" href="<?php echo APP_URL; ?>user-add">Agregar usuario</a>
              </li>
              <li class="nav-item">
                <a class="nav-link <?php echo ($uri_actual == 'user-list') ? 'active' : ''; ?>" href="<?php echo APP_URL; ?>user-list">Lista de usuarios</a>
              </li>
              <li class="nav-item">
                <a class="nav-link <?php echo ($uri_actual == 'user-inactive') ? 'active' : ''; ?>" href="<?php echo APP_URL; ?>user-inactive">Usuarios inactivos</a>
              </li>
              <li class="nav-item">
                <a class="nav-link <?php echo ($uri_actual == 'user-history') ? 'active' : ''; ?>" href="<?php echo APP_URL; ?>user-history">Historial de movimientos</a>
              </li>
            </ul>
          </div>
        </li>
      <?php else: ?>
        <li class="nav-item <?php echo ($uri_actual == 'user-history') ? 'active' : ''; ?>">
          <a class="nav-link" href="<?php echo APP_URL; ?>user-history">
            <span class="icon-bg"><i class="mdi mdi-history menu-icon"></i></span>
            <span class="menu-title">Historial de movimientos</span>
          </a>
        </li>
      <?php endif; ?>
    <?php endif; ?>

    <!-- Acceso directo limpio para salir -->
    <li class="nav-item sidebar-user-actions">
      <div class="sidebar-user-menu">
        <a href="<?php echo APP_URL; ?>router/requestLogin.php?logout=1" class="nav-link">
          <span class="icon-bg"><i class="mdi mdi-logout menu-icon"></i></span>
          <span class="menu-title">Salir del Sistema</span>
        </a>
      </div>
    </li>

  </ul>
</nav>