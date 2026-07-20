<?php
/* if (!isset($prefix)) {
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_FILENAME']));
    $viewsDir  = str_replace('\\', '/', realpath(__DIR__ . '/..'));
    $relative  = ltrim(str_replace($viewsDir, '', $scriptDir), '/');
    $levels    = $relative === '' ? 0 : count(explode('/', $relative));
    $prefix    = str_repeat('../', $levels); */
?>
<nav class="sidebar sidebar-offcanvas" id="sidebar">
  <ul class="nav">
    <li class="nav-item nav-category">Principal</li>

    <!-- Dashboard -->
    <li class="nav-item">
      <a class="nav-link" href="<?php echo APP_URL; ?>dashboard/">
        <span class="icon-bg"><i class="mdi mdi-view-dashboard menu-icon"></i></span>
        <span class="menu-title">Menu de Inicio</span>
      </a>
    </li>

    <!-- Inscripciones -->
    <li class="nav-item">
      <a class="nav-link" data-toggle="collapse" href="#menu-inscripciones" aria-expanded="false" aria-controls="menu-inscripciones">
        <span class="icon-bg"><i class="mdi mdi-crosshairs-gps menu-icon"></i></span>
        <span class="menu-title">Inscripciones</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse" id="menu-inscripciones">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"><a class="nav-link" href="<?php echo APP_URL; ?>planilla">Planilla</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo APP_URL; ?>estudiante">Estudiante</a></li>
        </ul>
      </div>
    </li>

        <li class="nav-item">
      <a class="nav-link" data-toggle="collapse" href="#menu-Cursos" aria-expanded="false" aria-controls="menu-Cursos">
        <span class="icon-bg"><i class="mdi mdi-crosshairs-gps menu-icon"></i></span>
        <span class="menu-title">Cursos</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse" id="menu-Cursos">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"><a class="nav-link" href="<?php echo APP_URL; ?>motor">Motores</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo APP_URL; ?>programa">Programas</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo APP_URL; ?>curso">Cursos</a></li>
        </ul>
      </div>
    </li>

    <!-- Lapso -->
    <li class="nav-item">
      <a class="nav-link" data-toggle="collapse" href="#menu-lapso" aria-expanded="false" aria-controls="menu-lapso">
        <span class="icon-bg"><i class="mdi mdi-calendar-range menu-icon"></i></span>
        <span class="menu-title">Lapso</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse" id="menu-lapso">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"><a class="nav-link" href="<?php echo APP_URL; ?>lapso">Gestionar Lapsos</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo APP_URL; ?>inscritos">Inscritos por Lapso</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo APP_URL; ?>egreso">Egreso / Traslado</a></li>
        </ul>
      </div>
    </li>

    <!-- Profesor -->
    <li class="nav-item">
      <a class="nav-link" data-toggle="collapse" href="#menu-profesor" aria-expanded="false" aria-controls="menu-profesor">
        <span class="icon-bg"><i class="mdi mdi-teach menu-icon"></i></span>
        <span class="menu-title">Profesor</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse" id="menu-profesor">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"><a class="nav-link" href="<?php echo APP_URL; ?>profesor">Registrar Profesor</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo APP_URL; ?>profesores">Profesores por Curso</a></li>
        </ul>
      </div>
    </li>

    <!-- Gráficas -->
    <li class="nav-item">
      <a class="nav-link" data-toggle="collapse" href="#menu-formaciones" aria-expanded="false" aria-controls="menu-formaciones">
        <span class="icon-bg"><i class="mdi mdi-chart-bar menu-icon"></i></span>
        <span class="menu-title">Formaciones</span>
         <i class="menu-arrow"></i>
      </a>
            <div class="collapse" id="menu-formaciones">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"><a class="nav-link" href="<?php echo APP_URL; ?>especialidades">Especialidades</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo APP_URL; ?>area">Area de Formacion</a></li>
        </ul>
      </div>
    </li>
    </li>

    <!-- Separador -->
    <li class="nav-item nav-category">Configuración</li>

    <!-- User Pages -->
    <li class="nav-item">
      <a class="nav-link" data-toggle="collapse" href="#menu-auth" aria-expanded="false" aria-controls="menu-auth">
        <span class="icon-bg"><i class="mdi mdi-lock menu-icon"></i></span>
        <span class="menu-title">Páginas de Usuario</span>
        <i class="menu-arrow"></i>
      </a>
      <div class="collapse" id="menu-auth">
        <ul class="nav flex-column sub-menu">
          <li class="nav-item"><a class="nav-link" href="pages/samples/login.html">Configuración</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo APP_URL; ?>login">Cerrar Sesión</a></li>
        </ul>
      </div>
    </li>
    <li class="nav-item sidebar-user-actions">
      <div class="sidebar-user-menu">
</nav>
