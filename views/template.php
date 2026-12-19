<?php
  require_once "./config/session.php";
  $peticionAjax=false;
  require_once "./controllers/viewController.php";
  $ins_view = new viewController();
  $view = $ins_view->get_view_controller();

  if($view === "recovery"){
    app_start_session();
    header("Cache-Control: no-store, private");
    header("Referrer-Policy: no-referrer");
  } elseif (!in_array($view, ["login", "404"], true)) {
    app_require_authenticated_session();
    if(!app_refresh_current_role()){
      $loginUrl = defined("APP_URL") ? APP_URL . "login/" : "../";
      header("Location: " . $loginUrl, true, 303);
      exit();
    }
    if(in_array($view, [
      "./views/content/user-add-view.php",
      "./views/content/user-list-view.php",
      "./views/content/user-inactive-view.php"
    ], true)){
      app_require_administrator();
    } elseif ($view === "./views/content/user-history-view.php") {
      app_require_history_access();
    }
  }
?>
<!DOCTYPE html>
<html lang="es">
<?php include_once './views/include/head.php'; ?>
<body>
  <?php

    if ($view == "login" || $view == "recovery" || $view == "404") :
      require_once "./views/content/" . $view . "-view.php";
    else :
  ?>
<div class="container-scroller">
  <?php include_once './views/include/navbar.php'; ?>

  <div class="container-fluid page-body-wrapper">
    <?php include_once './views/include/sidebar.php'; ?>

    <div class="main-panel">
      <div id="app-pjax-container" class="content-wrapper<?php echo basename($view) === 'dashboard-view.php' ? ' dashboard-content-wrapper' : ''; ?>">

        <?php
          $requestedRoute = isset($_GET['views']) ? explode('/', $_GET['views'])[0] : '';
          $returnContexts = [
            'estudiante' => [
              'label' => 'registro del estudiante',
              'catalogs' => ['estado', 'municipio', 'parroquia', 'institucion', 'grado-instruccion', 'lugar-trabajo'],
              'form' => 'formEstudiante'
            ],
            'planilla' => [
              'label' => 'planilla de inscripción',
              'catalogs' => ['lapso', 'motor', 'programa', 'curso'],
              'form' => 'form-planilla-inscripcion'
            ],
            'profesor' => [
              'label' => 'registro del profesor',
              'catalogs' => ['especialidades'],
              'form' => 'form-profesor'
            ],
            'profesor-curso' => [
              'label' => 'asignación del profesor con el curso',
              'catalogs' => ['curso'],
              'form' => 'form-profesor-curso'
            ],
            'especialidades' => [
              'label' => 'registro de especialidad',
              'catalogs' => ['area-conocimiento'],
              'form' => 'form-especialidad'
            ]
          ];
          $returnSource = $_GET['return_to'] ?? '';
          $returnContext = is_string($returnSource) ? ($returnContexts[$returnSource] ?? null) : null;
          $showSourceReturn = $returnContext !== null
            && in_array($requestedRoute, $returnContext['catalogs'], true);
        ?>
        <?php if($showSourceReturn): ?>
          <div class="alert alert-warning d-flex align-items-center justify-content-between flex-wrap mb-4" role="status">
            <span class="mr-3 mb-2 mb-md-0">
              <i class="mdi mdi-arrow-left-circle-outline mr-1" aria-hidden="true"></i>
              ¿Terminaste de agregar el dato? Puedes volver al <?php echo htmlspecialchars($returnContext['label'], ENT_QUOTES, 'UTF-8'); ?>; tu información seguirá guardada.
            </span>
            <a class="btn btn-dash-primary btn-sm" href="<?php echo APP_URL . rawurlencode($returnSource); ?>/?restore_draft=1&amp;draft_source=<?php echo rawurlencode($returnSource); ?>&amp;draft_form=<?php echo rawurlencode($returnContext['form']); ?>">
              <i class="mdi mdi-arrow-left mr-1" aria-hidden="true"></i> Volver al registro
            </a>
          </div>
        <?php endif; ?>

        <?php 
        include $view;
        ?>

      </div><!-- /content-wrapper -->
      <?php include_once './views/include/footer.php'; ?>
    </div><!-- /main-panel -->
  </div><!-- /page-body-wrapper -->
</div><!-- /container-scroller -->
  <?php endif; ?>
<?php if (!in_array($view, ["login", "recovery", "404"], true)) : ?>
<script>
  window.addEventListener("pageshow", function (event) {
    if (event.persisted) {
      window.location.reload();
    }
  });
</script>
<?php endif; ?>
<?php include_once './views/include/script.php'; ?>
<script>
</script>
</body>
</html>
