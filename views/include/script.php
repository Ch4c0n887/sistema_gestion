<?php
// if (!isset($prefix)) {
//     $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_FILENAME']));
//     $viewsDir  = str_replace('\\', '/', realpath(__DIR__ . '/..'));
//     $relative  = ltrim(str_replace($viewsDir, '', $scriptDir), '/');
//     $levels    = $relative === '' ? 0 : count(explode('/', $relative));
//     $prefix    = str_repeat('../', $levels);
// }
?>
<script src="<?php echo APP_URL; ?>views/assets/vendors/js/vendor.bundle.base.js"></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <script src="<?php echo APP_URL; ?>views/assets/vendors/chart.js/Chart.min.js"></script>
    <script src="<?php echo APP_URL; ?>views/assets/vendors/jquery-circle-progress/js/circle-progress.min.js"></script>
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="<?php echo APP_URL; ?>views/assets/js/db.js"></script>
    <script src="<?php echo APP_URL; ?>views/assets/js/catalogo.js"></script>
    <script src="<?php echo APP_URL; ?>views/assets/js/off-canvas.js"></script>
    <script src="<?php echo APP_URL; ?>views/assets/js/hoverable-collapse.js"></script>
    <script src="<?php echo APP_URL; ?>views/assets/js/misc.js"></script>
    <!-- endinject -->
    <!-- Custom js for this page -->
    <script src="<?php echo APP_URL; ?>views/assets/js/dashboard.js"></script>
    <script src="<?php echo APP_URL; ?>views/assets/js/input-rules.js"></script>
    <script src="<?php echo APP_URL; ?>views/assets/js/form-draft.js"></script>
    <script src="<?php echo APP_URL; ?>views/assets/js/searchable-select.js?v=<?php echo time(); ?>"></script>
    <script src="<?php echo APP_URL; ?>views/assets/js/password-guard.js?v=<?php echo time(); ?>"></script>

    <!-- Page level plugins -->
<script src="<?php echo APP_URL; ?>views/assets/vendors/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo APP_URL; ?>views/assets/vendors/datatables/dataTables.bootstrap4.min.js"></script>
<script src="<?php echo APP_URL; ?>views/assets/js/alertas.js?v=<?php echo time(); ?>"></script>
<script>
  (function () {
    var revealPage = function () {
      window.requestAnimationFrame(function () {
        document.documentElement.classList.remove('app-loading');
      });
    };

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', revealPage, { once: true });
    } else {
      revealPage();
    }
  })();
</script>