<?php
// Obtener Nombre, Rol y Foto del usuario que accedió
$nombre_usuario_nav = $_SESSION['nombre_ea'] ?? $_SESSION['usuario_ea'] ?? 'Usuario';
$rol_id_nav         = $_SESSION['rol_ea'] ?? '';

$roles_lista = [
    1 => 'Administrador',
    5 => 'Director',
    6 => 'Administrativo'
];
$rol_usuario_nav = $_SESSION['rol_nombre_ea'] ?? ($roles_lista[$rol_id_nav] ?? 'Sin rol');

// Cargar foto del usuario si aún no está en sesión
if (!array_key_exists('foto_ea', $_SESSION) && !empty($_SESSION['id_ea'])) {
    $_SESSION['foto_ea'] = '';
    try {
        require_once __DIR__ . '/../../config/SERVER.php';
        $pdoNav = new PDO('mysql:host=' . SERVER . ';dbname=' . DB . ';charset=utf8mb4', USER, PASS);
        $stFoto = $pdoNav->prepare("SELECT usuario_foto FROM usuario WHERE usuario_id = :ID LIMIT 1");
        $stFoto->bindValue(':ID', (int)$_SESSION['id_ea'], PDO::PARAM_INT);
        $stFoto->execute();
        $fotoDb = $stFoto->fetchColumn();
        if (is_string($fotoDb) && $fotoDb !== '') {
            $_SESSION['foto_ea'] = $fotoDb;
        }
    } catch (Throwable $e) {}
}

$fotoRelNav = ltrim(str_replace('\\', '/', (string)($_SESSION['foto_ea'] ?? '')), '/');
$fotoAbsNav = ($fotoRelNav !== '' && strpos($fotoRelNav, 'views/assets/images/profiles/') === 0)
    ? dirname(__DIR__, 2) . '/' . $fotoRelNav
    : '';
$fotoUrlNav = ($fotoAbsNav !== '' && is_file($fotoAbsNav))
    ? APP_URL . $fotoRelNav . '?v=' . filemtime($fotoAbsNav)
    : APP_URL . 'views/assets/images/profiles/avatar-default.svg';

if (!isset($prefix)) {
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_FILENAME']));
    $viewsDir  = str_replace('\\', '/', realpath(__DIR__ . '/..'));
    $relative  = ltrim(str_replace($viewsDir, '', $scriptDir), '/');
    $levels    = $relative === '' ? 0 : count(explode('/', $relative));
    $prefix    = str_repeat('../', $levels);
}
?>
<nav class="navbar default-layout-navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
  <!-- Logo -->
  <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
    <a class="navbar-brand brand-logo" href="<?php echo APP_URL; ?>dashboard/">
      <img src="<?php echo APP_URL; ?>views/assets/images/brand_icons/1000780653.jpg" alt="logo" />
    </a>
    <a class="navbar-brand brand-logo-mini" href="<?php echo APP_URL; ?>dashboard/">
      <img src="<?php echo APP_URL; ?>views/assets/images/brand_icons/1000780653.jpg" alt="logo" />
    </a>
  </div>

  <!-- Contenedor derecho -->
  <div class="navbar-menu-wrapper d-flex align-items-stretch">
    <button class="navbar-toggler align-self-center" type="button" data-toggle="minimize" title="Contraer menú">
      <span class="mdi mdi-menu"></span>
    </button>

    <div class="search-field d-none d-xl-block">
      <form class="d-flex align-items-center h-100" action="#">
        <div class="input-group d-none">
          <div class="input-group-prepend bg-transparent"></div>
        </div>
      </form>
    </div>

    <!-- Menú derecho -->
    <ul class="navbar-nav navbar-nav-right ml-auto">

      <!-- Perfil de Usuario -->
      <li class="nav-item nav-profile dropdown">
        <a class="nav-link dropdown-toggle" id="profileDropdown" href="#" data-toggle="dropdown" aria-expanded="false">
          <div class="nav-profile-img">
            <img src="<?php echo htmlspecialchars($fotoUrlNav, ENT_QUOTES, 'UTF-8'); ?>" alt="Foto de perfil" style="width:32px;height:32px;object-fit:cover;border-radius:50%;" onerror="this.onerror=null;this.src='<?php echo APP_URL; ?>views/assets/images/profiles/avatar-default.svg';">
          </div>
          <div class="nav-profile-text">
            <p class="mb-0 text-black font-weight-bold" style="line-height: 1.1;">
              <?php echo htmlspecialchars($nombre_usuario_nav, ENT_QUOTES, 'UTF-8'); ?>
            </p>
            <small class="text-muted d-block" style="font-size: 0.75rem;">
              <?php echo htmlspecialchars($rol_usuario_nav, ENT_QUOTES, 'UTF-8'); ?>
            </small>
          </div>
        </a>
        <div class="dropdown-menu navbar-dropdown dropdown-menu-right p-0 border-0 font-size-sm" aria-labelledby="profileDropdown" data-x-placement="bottom-end">
          <div class="p-3 text-center bg-primary">
            <img class="img-avatar img-avatar48 img-avatar-thumb" src="<?php echo htmlspecialchars($fotoUrlNav, ENT_QUOTES, 'UTF-8'); ?>" alt="Avatar" style="width:54px;height:54px;object-fit:cover;border-radius:50%;" onerror="this.onerror=null;this.src='<?php echo APP_URL; ?>views/assets/images/profiles/avatar-default.svg';">
            <div class="mt-2 font-weight-bold text-dark" style="font-size: 0.9rem;">
              <?php echo htmlspecialchars($nombre_usuario_nav, ENT_QUOTES, 'UTF-8'); ?>
            </div>
            <small class="text-muted">
              <?php echo htmlspecialchars($rol_usuario_nav, ENT_QUOTES, 'UTF-8'); ?>
            </small>
          </div>
          <div class="p-2">
            <h5 class="dropdown-header text-uppercase pl-2 text-muted" style="font-size: 0.72rem;">Opciones de Usuario</h5>
            <a class="dropdown-item py-2 d-flex align-items-center justify-content-between" href="<?php echo APP_URL; ?>dashboard/">
              <span>Panel Principal</span>
              <i class="mdi mdi-view-dashboard-outline text-warning ml-1"></i>
            </a>
            <a class="dropdown-item py-2 d-flex align-items-center justify-content-between" href="<?php echo APP_URL; ?>perfil/">
              <span>Mi Perfil y Foto</span>
              <i class="mdi mdi-camera-account text-warning ml-1"></i>
            </a>
            <div role="separator" class="dropdown-divider"></div>
            <h5 class="dropdown-header text-uppercase pl-2 text-muted mt-1" style="font-size: 0.72rem;">Sesión</h5>
            <a class="dropdown-item py-2 d-flex align-items-center justify-content-between text-danger" href="<?php echo APP_URL; ?>router/requestLogin.php?logout=1">
              <span>Cerrar Sesión</span>
              <i class="mdi mdi-logout ml-1"></i>
            </a>
          </div>
        </div>
      </li>

    </ul>

    <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
      <span class="mdi mdi-menu"></span>
    </button>
  </div>
</nav>