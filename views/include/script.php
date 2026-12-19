<?php
// Versión por fecha de modificación para permitir caché rápida del navegador
$sgAssetVer = function ($relPath) {
    $full = dirname(__DIR__) . '/assets/' . ltrim($relPath, '/');
    return is_file($full) ? filemtime($full) : '1';
};
?>
<script src="<?php echo APP_URL; ?>views/assets/vendors/js/vendor.bundle.base.js"></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <script src="<?php echo APP_URL; ?>views/assets/vendors/chart.js/Chart.min.js"></script>
    <script src="<?php echo APP_URL; ?>views/assets/vendors/jquery-circle-progress/js/circle-progress.min.js"></script>
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="<?php echo APP_URL; ?>views/assets/js/off-canvas.js"></script>
    <script src="<?php echo APP_URL; ?>views/assets/js/hoverable-collapse.js?v=<?php echo $sgAssetVer('js/hoverable-collapse.js'); ?>"></script>
    <script src="<?php echo APP_URL; ?>views/assets/js/misc.js?v=<?php echo $sgAssetVer('js/misc.js'); ?>"></script>
    <!-- endinject -->
    <!-- Custom js for this page -->
    <script src="<?php echo APP_URL; ?>views/assets/js/dashboard.js"></script>
    <script src="<?php echo APP_URL; ?>views/assets/js/input-rules.js?v=<?php echo $sgAssetVer('js/input-rules.js'); ?>"></script>
    <script src="<?php echo APP_URL; ?>views/assets/js/form-draft.js?v=<?php echo $sgAssetVer('js/form-draft.js'); ?>"></script>
    <script src="<?php echo APP_URL; ?>views/assets/js/searchable-select.js?v=<?php echo $sgAssetVer('js/searchable-select.js'); ?>"></script>
    <script src="<?php echo APP_URL; ?>views/assets/js/password-guard.js?v=<?php echo $sgAssetVer('js/password-guard.js'); ?>"></script>

    <!-- Page level plugins -->
<script src="<?php echo APP_URL; ?>views/assets/vendors/datatables/jquery.dataTables.min.js"></script>
<script src="<?php echo APP_URL; ?>views/assets/vendors/datatables/dataTables.bootstrap4.min.js"></script>
<script src="<?php echo APP_URL; ?>views/assets/js/flujo-dinamico.js?v=<?php echo $sgAssetVer('js/flujo-dinamico.js'); ?>"></script>
<script src="<?php echo APP_URL; ?>views/assets/js/alertas.js?v=<?php echo $sgAssetVer('js/alertas.js'); ?>"></script>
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