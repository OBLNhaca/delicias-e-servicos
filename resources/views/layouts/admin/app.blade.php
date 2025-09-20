<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title')</title>
  <!-- plugins:css -->
  <link rel="stylesheet" href="{{ asset('assets/vendors/feather/feather.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendors/mdi/css/materialdesignicons.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendors/ti-icons/css/themify-icons.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendors/font-awesome/css/font-awesome.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendors/typicons/typicons.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendors/simple-line-icons/css/simple-line-icons.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendors/css/vendor.bundle.base.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css') }}">
  <!-- endinject -->
  <!-- Plugin css for this page -->

  <link rel="stylesheet" href="{{ asset('assets/vendors/datatables.net-bs4/dataTables.bootstrap4.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/js/select.dataTables.min.css') }}">

  <link rel="stylesheet" href="{{ asset('assets/vendors/select2/select2.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendors/select2-bootstrap-theme/select2-bootstrap.min.css') }}">
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
  <!-- endinject -->
  <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}" />

  <link
    rel="stylesheet"
    type="text/css"
    href="{{ asset('assets/extra-libs/multicheck/multicheck.css') }}" />
  <link
    href="{{ asset('assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.css') }}"
    rel="stylesheet" />
  <!-- <link href="../dist/css/style.min.css" rel="stylesheet" /> -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">

  <style>
    :root {
      /* --yellow-theme: #ddab05; */
      --yellow-theme: #f1cf00;
      --green-theme: #00826B;
      --alfa-yellow: #f1cf00b4;
      --alfa-green: #00826B69;
      --color: #fff;
    }

    /* Definir a fonte para toda a página */
    body {
      font-family: 'Inter', sans-serif;
    }

    /* Garantir que todos os elementos herdem essa fonte */
    * {
      font-family: inherit;
    }


    .main {
      padding: 5px;
    }

    .top-section {
      border: solid 2px var(--yellow-theme);
      border-radius: 5px;
      padding: 10px;
      box-sizing: border-box;
      text-align: left;
    }

    .left,
    .right {
      display: inline-block;
      vertical-align: top;
    }

    .left {
      width: 60%;
    }

    .right {
      width: 38%;
      text-align: right;
      margin-top: 30px;
    }

    .logo {
      margin-bottom: 30px;
    }

    .logo img {
      margin-bottom: -10px;
    }

    .logo p {
      font-size: 0.7em;
    }

    .contacts p {
      margin-top: -10px;
    }

    .middle-section {
      margin-top: 20px;
      padding: 3px;
    }

    .bottom-section {
      margin-top: 20px;
      padding: 3px;
    }

    table.modal-table {
      width: 100% !important;
      border-collapse: collapse;
      border: 1px solid #343434;
      margin-top: 10px;
    }

    table.modal-table,
    th.modal-table,
    td.modal-table {
      border: 1px solid #343434;
    }

    th.modal-table,
    td.modal-table {
      padding: 5px;
      text-align: center;
      /* font-size: 10; */
    }

    th.modal-table {
      font-weight: bold;
      color: #f2f2f2;
      background-color: var(--yellow-theme);
    }

    .watermark {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%) rotate(-45deg);
      font-size: 4em;
      color: rgba(175, 69, 69, 0.1);
      white-space: nowrap;
      z-index: -1;
      pointer-events: none;
    }

    .footer {
      font-style: italic;
      margin-top: 20px;
      font-weight: 500;
    }

    .signature {
      margin-top: 80px;
      text-align: center;
    }


    /* Styles comuns */
    .alert-success {
      background-color: #5fd39080 !important;
    }

    .alert {
      background-color: #f5d3bf85;
    }

    /* li.nav-item > a:hover {
        background-color: red;
    } */

    .card {
      border-radius: 2px !important;
    }

    #zero_config td {
      padding: 6px !important;
    }

    #menuBar a {
      padding-top: 15px;
      padding-bottom: 15px;
      border-top-right-radius: 5px !important;
      border-bottom-right-radius: 5px !important;
    }

    #menuBar span {
      text-transform: uppercase !important;
    }

    #menuBar i {
      font-size: 3em !important;
    }

    #zero_config td,
    #zero_config th {
      text-align: center !important;
    }

    #productsTab {
      min-height: 200px !important;
      max-height: 200px !important;
      overflow-y: scroll;
    }

    #salePanel label {
      text-transform: uppercase;
    }

    #historySale tr td:nth-child(1) {
      text-transform: uppercase;
      font-weight: bold;
      color: #555;
    }

    #logo {
      /* width: 350px !important; */
      height: 60px;
    }

    #logo2 {
      width: 200px;
      height: 50px;
    }

    #sidebar {
      /* background-color: #AF4545 !important; */
      background-color: var(--yellow-theme) !important;
      padding-right: 20px;
    }

    .navBar {
      background-color: #555 !important;
    }

    #bg-logo {
      /* background-color: #AF6767 !important; */
      background-color: #555;
      color: #FFF;
      font-weight: bold;
    }

    #sidebar li a,
    #sidebar li a i {
      /* color: #CDCDCD !important; */
      /* color: #fff !important; */
      font-weight: bold;
    }

    .navBar * {
      /* color: #CDCDCD !important; */
      color: #fff;
    }

    .navBar h1 span {
      text-transform: uppercase;
      color: #fff !important;
    }

    .card-info {
      border-radius: 2px !important;
      color: #f5f5f5;
      font-weight: bold;
      background-color: var(--green-theme);
      /* text-transform: uppercase; */
      text-align: center;
    }

    .card-info .card-header {
      text-align: start;
      background-color: #ced4da;
      color: #555;
      border-top-right-radius: 2px;
      border-top-left-radius: 2px;
    }

    .card-info i {
      font-size: 30px;
    }

    .btn-warning {
      background-color: var(--green-theme) !important;
      border: solid 1px var(--green-theme) !important;
      text-transform: uppercase;
      font-weight: bold;
    }

    .btn-success {
      background-color: var(--alfa-yellow) !important;
      border: solid 1px var(--alfa-yellow) !important;
      font-weight: bold;
    }

    .btn-primary,
    .btn-secondary {
      background-color: var(--green-theme) !important;
      border: solid 1px var(--green-theme) !important;
      color: #fff !important;
      font-weight: bold;
    }

    .products {
      text-transform: uppercase;
    }

    .select2-container--default .select2-selection--multiple {
      background-color: #f8f9fa;
      border: 1px solid #ced4da;
      border-radius: 0;
    }

    .select2-container--default .select2-selection--multiple .select2-selection__choice {
      background-color: var(--yellow-theme);
      border: 1px solid #ced4da;
      color: #fff;
    }

    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
      color: #ff6f61;
    }

    .brand-logo h2 {
      color: #FFF !important;
      font-weight: 1000;
    }

    li.nav-item:hover {
      /* background-color: var(--alfa-green) !important; */
    }

    .notification {
      background: rgba(90, 175, 69, 0.1);
      height: 35px !important;
      border-radius: 50px;
      padding-left: 10px;
      text-align: left;
      display: flex;
      align-items: center;
      margin-bottom: 3px;
    }

    .notification-header {
      color: #fff;
      background: rgb(150, 46, 46);
      font-weight: 800;
    }

    .notification a {
      text-decoration: none;
      color: #000;
    }

    #userProfile,
    #userNotifications {
      width: 200px;
      background-color: #F8F8F8 !important;
    }

    #userProfile p,
    #userNotifications p {
      color: #555 !important;
    }

    #userNotifications {
      width: 250px !important;
    }

    #reportsBtn a {
      padding: 12px !important;
      font-size: .8em;
      border-top-right-radius: 20px;
      border-bottom-right-radius: 20px;
      border-top-left-radius: 20px;
      border-bottom-left-radius: 20px;
    }

    #reportsBtn a i {
      font-size: 1.1em !important;
    }

    .custom-sidebar {
      background-color: #f8f9fa;
      color: #343a40;
      border-right: 1px solid #dee2e6;
    }

    .nav-link {
      display: flex;
      align-items: center;
      padding: 10px 20px;
      color: #495057;
      transition: background 0.2s ease, color 0.2s ease;
      border-radius: 6px;
    }

    .nav-link:hover {
      background-color: #e9ecef;
      color: #212529;
    }

    .nav-link.active {
      background-color: #dee2e6;
      font-weight: bold;
    }

    .menu-icon {
      font-size: 1.2rem;
      margin-right: 10px;
    }

    /* Icon colors */
    .icon-blue {
      color: #007bff;
    }

    .icon-green {
      color: #28a745;
    }

    .icon-purple {
      color: #6f42c1;
    }

    .icon-red {
      color: #dc3545;
    }

    .icon-orange {
      color: #fd7e14;
    }

    .icon-gray {
      color: #6c757d;
    }

    .icon-dark-red {
      color: #b02a37;
    }

    .modern-card {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      transition: transform 0.2s ease;
    }

    .modern-card:hover {
      transform: translateY(-4px);
    }

    .modern-card-header {
      font-weight: 600;
      font-size: 1rem;
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 15px 20px;
      border-bottom: 1px solid #eee;
      color: #fff;
      background-color: #6c757d;
      /* fallback if no icon color class */
    }

    .modern-card-body {
      font-size: 1.25rem;
      font-weight: bold;
      color: #343a40;
      padding: 20px;
    }

    /* Color themes */
    .icon-blue-header {
      background-color: #007bff;
    }

    .icon-green-header {
      background-color: #28a745;
    }

    .icon-orange-header {
      background-color: #fd7e14;
    }

    .icon-purple-header {
      background-color: #6f42c1;
    }

    .icon-red-header {
      background-color: #dc3545;
    }

    .icon-dark-green {
      background-color: #198754;
    }
  </style>
</head>

<body class="with-welcome-text">
  <div class="container-scroller">

    <!-- partial:partials/_navbar.html -->
    @include('components.admin.navbar')
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      <!-- partial:partials/_sidebar.html -->
      @include('components.admin.sidebar')
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          <div class="row">
            @yield('content')
          </div>

        </div>
        <footer class="footer">
          <div class="d-sm-flex justify-content-center justify-content-sm-between">
            <span class="float-none float-sm-end d-block mt-1 mt-sm-0 text-center">Copyright © {{ @date('Y') }}. Todos os direitos reservados | Delícias e serviços</span>
          </div>
        </footer>
      </div>
    </div>
  </div>


  <script src="{{ asset('assets/vendors/js/vendor.bundle.base.js') }}"></script>
  <script src="{{ asset('assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
  <!-- endinject -->
  <!-- Plugin js for this page -->
  <script src="{{ asset('assets/vendors/chart.js/chart.umd.js') }}"></script>
  <script src="{{ asset('assets/vendors/progressbar.js/progressbar.min.js') }}"></script>
  <script src="{{ asset('assets/js/off-canvas.js') }}"></script>
  <script src="{{ asset('assets/js/template.js') }}"></script>
  <script src="{{ asset('assets/js/settings.js') }}"></script>
  <script src="{{ asset('assets/js/hoverable-collapse.js') }}"></script>
  <script src="{{ asset('assets/js/todolist.js') }}"></script>
  <script src="{{ asset('assets/js/jquery.cookie.js') }}" type="text/javascript"></script>
  <script src="{{ asset('assets/js/dashboard.js') }}"></script>
  <script src="{{ asset('assets/js/file-upload.js') }}"></script>
  <script src="{{ asset('assets/js/typeahead.js') }}"></script>
  <script src="{{ asset('assets/js/select2.js') }}"></script>

  <script src="{{ asset('assets/vendors/typeahead.js/typeahead.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/vendors/select2/select2.min.js') }}"></script>
  <!-- this page js -->
  {{--<script src="{{ asset('assets/extra-libs/multicheck/datatable-checkbox-init.js') }}"></script>
  <script src="{{ asset('assets/extra-libs/multicheck/jquery.multicheck.js') }}"></script>
  <script src="{{ asset('assets/extra-libs/DataTables/datatables.min.js') }}"></script>--}}
  <script>
    /****************************************
     *       Basic Table                   *
     ****************************************/
    $("#zero_config").DataTable();
  </script>
  <!-- <script src="assets/js/Chart.roundedBarCharts.js"></script> -->
  <!-- End custom js for this page-->
  <!-- Script para Navegação AJAX -->
  <!-- <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> -->


</body>

</html>