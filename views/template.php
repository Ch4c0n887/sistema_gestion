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
  }
?>
<!DOCTYPE html>
<html lang="es">
<?php include_once './views/include/head.php'; ?>
<body>
  <?php
  require_once "./controllers/viewController.php";
  // Instancia a controlador de vistas
  $ins_view = new viewController();
  $view = $ins_view->get_view_controller();

    if ($view == "login" || $view == "recovery" || $view == "404") :
      require_once "./views/content/" . $view . "-view.php";
    else :
  ?>
<div class="container-scroller">
  <?php include_once './views/include/navbar.php'; ?>

  <div class="container-fluid page-body-wrapper">
    <?php include_once './views/include/sidebar.php'; ?>

    <div class="main-panel">
      <div class="content-wrapper<?php echo basename($view) === 'dashboard-view.php' ? ' dashboard-content-wrapper' : ''; ?>">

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
