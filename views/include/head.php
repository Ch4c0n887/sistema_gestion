<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Amalia Morandi</title>

  <script>
    document.documentElement.classList.add('app-loading');
  </script>
  <script src="<?php echo APP_URL; ?>views/assets/js/jquery-3.6.0.min.js"></script>
  <!-- plugins:css -->
  <link rel="stylesheet" href="<?php echo APP_URL; ?>views/assets/vendors/mdi/css/materialdesignicons.min.css">
  <link rel="stylesheet" href="<?php echo APP_URL; ?>views/assets/vendors/flag-icon-css/css/flag-icon.min.css">
  <link rel="stylesheet" href="<?php echo APP_URL; ?>views/assets/vendors/css/vendor.bundle.base.css">
  <!-- endinject -->
  <!-- Plugin css for this page -->
  <link rel="stylesheet" href="<?php echo APP_URL; ?>views/assets/vendors/font-awesome/css/font-awesome.min.css" />
  <link rel="stylesheet" href="<?php echo APP_URL; ?>views/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css">
  <link rel="stylesheet" href="<?php echo APP_URL; ?>views/assets/vendors/datatables/dataTables.bootstrap4.min.css">
  <!-- End plugin css for this page -->
  <!-- Layout styles -->
  <link rel="stylesheet" href="<?php echo APP_URL; ?>views/assets/css/style.css?v=<?php echo time(); ?>">
  <!-- End layout styles -->
  <link rel="shortcut icon" href="<?php echo APP_URL; ?>views/assets/images/favicon.png" />

  <!-- Sweet Alert ALL v11.14.4 JS file -->
  <script src="<?php echo APP_URL; ?>views/assets/js/sweetalert2@11.js"></script>

  <!-- Estilos globales del entorno (Unificados con el Dashboard) -->
  <style>
    :root {
      --white: #FCF8EE;
    }
    body,
    .content-wrapper,
    .auth {
      background-color: #F7F1E1 !important;
    }
    .card,
    .dash-card,
    .dropdown-menu,
    .modal-content,
    .bg-white {
      background-color: #FCF8EE !important;
      border-color: #E6DEC8 !important;
    }
    .auth .auth-form-light {
      background-color: #FAF1E2 !important;
      border-color: #E6DEC8 !important;
    }
    .navbar .navbar-brand-wrapper,
    .sidebar {
      background-color: #FAF1E2 !important;
    }
    .form-control,
    select.form-control,
    .select2-container--default .select2-selection--single,
    .auth form .form-group .form-control {
      background-color: #F9F3E3 !important;
      border-color: #DFD6BE !important;
      color: #2c3e50 !important;
    }
    .form-control:focus,
    select.form-control:focus,
    .auth form .form-group .form-control:focus {
      background-color: #FCF8EE !important;
      border-color: #f6c23e !important;
    }
    .table {
      background-color: #FCF8EE;
    }
    .table thead th,
    .table .thead-light th,
    thead.bg-light th {
      background-color: #F3EAD3 !important;
      border-color: #E2D8C0 !important;
      color: #2c3e50 !important;
    }
    .table td,
    .table th {
      border-color: #EAE2CE !important;
    }
    .table-striped tbody tr:nth-of-type(odd),
    .table-hover tbody tr:hover {
      background-color: #F6EFE0 !important;
    }
    .badge-light {
      background-color: #F3EAD3 !important;
      border-color: #DFD5BC !important;
      color: #2c3e50 !important;
    }
    .dropdown-item:hover,
    .dropdown-item:focus {
      background-color: #F6EFE0 !important;
    }
    .main-panel,
    .auth,
    .error-page {
      transition: opacity 180ms ease-out, transform 180ms ease-out;
    }
    html.app-loading .main-panel,
    html.app-loading .auth,
    html.app-loading .error-page {
      opacity: 0;
      transform: translateY(4px);
    }
    @media (prefers-reduced-motion: reduce) {
      .main-panel,
      .auth,
      .error-page {
        transition: none;
      }
      html.app-loading .main-panel,
      html.app-loading .auth,
      html.app-loading .error-page {
        opacity: 1;
        transform: none;
      }
    }
  </style>
</head>