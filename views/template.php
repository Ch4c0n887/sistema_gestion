<!DOCTYPE html>
<html lang="es">
<?php include_once './views/include/head.php'; ?>
<body>
  <?php
  require_once "./controllers/viewController.php";
  // Instancia a controlador de vistas
  $ins_view = new viewController();
  $view = $ins_view->get_view_controller();

  if ($view == "login" || $view == "recovery" || $view == "404"):
    require_once "./views/content/". $view. "-view.php";
   # code...
  else:
  
  ?>
<div class="container-scroller">
  <?php include_once './views/include/navbar.php'; ?>

  <div class="container-fluid page-body-wrapper">
    <?php include_once './views/include/sidebar.php'; ?>

    <div class="main-panel">
      <div class="content-wrapper">

        <?php 
        include $view;
        ?>

      </div><!-- /content-wrapper -->
      <?php include_once './views/include/footer.php'; ?>
    </div><!-- /main-panel -->
  </div><!-- /page-body-wrapper -->
</div><!-- /container-scroller -->
  <?php endif; ?>
<?php include_once './views/include/script.php'; ?>
<script>
</script>
</body>
</html>
