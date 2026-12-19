<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Amalia Morandi</title>

  <script>
    document.documentElement.classList.add('app-loading'); setTimeout(function(){ document.documentElement.classList.remove('app-loading'); }, 450); /* app-loading-failsafe */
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
  <link rel="stylesheet" href="<?php echo APP_URL; ?>views/assets/css/style.css?v=<?php echo is_file(dirname(__DIR__) . '/assets/css/style.css') ? filemtime(dirname(__DIR__) . '/assets/css/style.css') : (is_file(__DIR__ . '/assets/css/style.css') ? filemtime(__DIR__ . '/assets/css/style.css') : '1'); ?>">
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

    /* Selectores buscables (estilo Select2 adaptado al tema crema/dorado) */
    .ss-native-hidden {
      position: absolute !important;
      width: 1px !important;
      height: 1px !important;
      padding: 0 !important;
      margin: -1px !important;
      overflow: hidden !important;
      clip: rect(0, 0, 0, 0) !important;
      white-space: nowrap !important;
      border: 0 !important;
      opacity: 0 !important;
      pointer-events: none !important;
    }
    .ss-wrapper {
      position: relative;
      width: 100%;
    }
    .ss-control {
      display: flex;
      align-items: center;
      width: 100%;
      min-height: 44px;
      background-color: #FFFFFF;
      border: 1.5px solid #DFD6BE;
      border-radius: 9px;
      transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
      cursor: text;
    }
    .ss-wrapper.ss-open .ss-control,
    .ss-control:focus-within {
      background-color: #FFFFFF;
      border-color: #f6c23e;
      box-shadow: 0 0 0 3px rgba(246, 194, 62, 0.22);
    }
    .ss-wrapper.ss-disabled .ss-control {
      background-color: #EAE2CE;
      border-color: #D8CEB6;
      cursor: not-allowed;
      box-shadow: none;
    }
    .ss-input {
      flex: 1;
      width: 100%;
      min-width: 0;
      border: 0;
      outline: none;
      background: transparent;
      padding: 9px 10px 9px 14px;
      font-size: 0.9rem;
      color: #2c3e50;
      text-overflow: ellipsis;
    }
    .ss-input::placeholder {
      color: #6c757d;
    }
    .ss-wrapper.ss-disabled .ss-input {
      color: #7c7566;
      cursor: not-allowed;
    }
    .ss-toggle {
      border: 0;
      background: transparent;
      color: #2c3e50;
      padding: 0 12px;
      height: 100%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      outline: none !important;
    }
    .ss-wrapper.ss-disabled .ss-toggle {
      color: #7c7566;
      cursor: not-allowed;
    }
    .ss-toggle i {
      font-size: 1.15rem;
      transition: transform 0.18s ease;
    }
    .ss-wrapper.ss-open .ss-toggle i {
      transform: rotate(180deg);
    }
    .ss-dropdown {
      display: none;
      position: absolute;
      left: 0;
      right: 0;
      top: calc(100% + 4px);
      z-index: 1080;
      max-height: 245px;
      overflow-y: auto;
      background: #FCF8EE;
      border: 1.5px solid #f6c23e;
      border-radius: 9px;
      box-shadow: 0 8px 22px rgba(44, 62, 80, 0.14);
      padding: 4px 0;
    }
    .ss-wrapper.ss-open .ss-dropdown {
      display: block;
    }
    .ss-option {
      padding: 8px 14px;
      font-size: 0.88rem;
      color: #2c3e50;
      cursor: pointer;
      transition: background-color 0.12s ease;
      white-space: normal;
      line-height: 1.25;
    }
    .ss-option:hover,
    .ss-option.ss-highlighted {
      background-color: #F7E8BD;
      color: #1f2d3d;
    }
    .ss-option.ss-selected {
      background-color: #F3DC96;
      font-weight: 700;
    }
    .ss-option.ss-option-disabled {
      color: #9e9687;
      cursor: not-allowed;
      background-color: transparent !important;
    }
    .ss-empty {
      padding: 10px 14px;
      font-size: 0.85rem;
      color: #7c7566;
      text-align: center;
      font-style: italic;
    }
  </style>
<style id="ui-uppercase-polish">
  .search-box-dash {
    max-width: 520px;
    width: 100%;
  }
  .search-box-dash input,
  .search-box-dash input::placeholder,
  input[type="search"],
  input[type="search"]::placeholder,
  [id^="buscar-"],
  [id^="buscar-"]::placeholder,
  [id^="filtro-"],
  [id^="fh-"],
  .select2-search__field,
  .select2-search__field::placeholder,
  .searchable-select-input,
  .searchable-select-input::placeholder {
    text-transform: uppercase !important;
  }
  .btn-accion-archivar {
    background-color: #8c6222 !important;
    border-color: #7a541b !important;
    color: #ffffff !important;
  }
  .btn-accion-archivar:hover {
    background-color: #704d18 !important;
    border-color: #5e4013 !important;
    color: #ffffff !important;
  }
</style>

</head>