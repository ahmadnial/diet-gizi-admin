<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Diet Gizi | Dashboard</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.6 -->
  <link rel="stylesheet" href=" {{ asset('src/bootstrap/css/bootstrap.min.css') }}">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href=" {{ asset('src/dist/css/AdminLTE.min.css') }}">
  <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
  <link rel="stylesheet" href=" {{ asset('src/dist/css/skins/_all-skins.min.css') }}">
  <!-- iCheck -->
  <link rel="stylesheet" href=" {{ asset('src/plugins/iCheck/flat/blue.css') }}">
  <!-- Morris chart -->
  <link rel="stylesheet" href=" {{ asset('src/plugins/morris/morris.css') }}">
  <!-- jvectormap -->
  <link rel="stylesheet" href=" {{ asset('src/plugins/jvectormap/jquery-jvectormap-1.2.2.css') }}">
  <!-- Date Picker -->
  <link rel="stylesheet" href=" {{ asset('src/plugins/datepicker/datepicker3.css') }}">
  <!-- Daterange picker -->
  <link rel="stylesheet" href=" {{ asset('/src/plugins/daterangepicker/daterangepicker-bs3.css') }}">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
  <!-- bootstrap wysihtml5 - text editor -->
  <link rel="stylesheet" href=" {{ asset('src/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css') }}">
  <!-- Modern Diet Card & Dashboard Styles -->
  <link rel="stylesheet" href="{{ asset('src/dist/css/diet-modern.css') }}">


</head>
<body class="hold-transition skin-blue sidebar-mini">
  @include('sweetalert::alert')
<div class="wrapper">

  <header class="main-header">
    <!-- Logo -->
    <a href="{{ url('/dashboard') }}" class="logo">
      <!-- mini logo for sidebar mini 50x50 pixels -->
      <span class="logo-mini"><b>D</b><span class="brand-highlight">G</span></span>
      <!-- logo for regular state and mobile devices -->
      <span class="logo-lg"><b>DIET</b> <span class="brand-highlight">GIZI</span></span>
    </a>
    <!-- Header Navbar -->
    <nav class="navbar navbar-static-top">
      <!-- Sidebar toggle button-->
      <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button" title="Buka / Tutup Sidebar">
        <span class="sr-only">Toggle navigation</span>
      </a>

      <div class="navbar-custom-menu">
        <ul class="nav navbar-nav navbar-modern-items">
          <!-- Real-Time EMR Sync Indicator -->
          <li class="hidden-xs">
            <span class="nav-status-pill" title="Terhubung dengan Server EMR Rawat Inap Live">
              <span class="status-pulse-dot"></span>
              <span>EMR Live Synced</span>
            </span>
          </li>

          <!-- Live Date Display -->
          <li class="hidden-xs">
            <span class="nav-info-pill">
              <i class="fa fa-calendar-o"></i> {{ date('d M Y') }}
            </span>
          </li>

          <!-- Quick Refresh Button -->
          <li>
            <a href="javascript:location.reload()" class="nav-action-btn" title="Segarkan Data Real-time">
              <i class="fa fa-refresh"></i> <span class="hidden-xs">Refresh Data</span>
            </a>
          </li>
        </ul>
      </div>
    </nav>
  </header>

  <!-- Left side column. contains the logo and sidebar -->
  <aside class="main-sidebar">
    <section class="sidebar">
      <!-- Sidebar Unit Identity -->
      <div class="sidebar-unit-card">
        <div class="unit-avatar-box">
          <i class="fa fa-cutlery"></i>
        </div>
        <div class="unit-info-box">
          <div class="unit-title">Instalasi Gizi</div>
          <div class="unit-sub">RSU Nur Rohmah</div>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <ul class="sidebar-menu">
        <li class="header">MENU UTAMA</li>
        <li class="{{ request()->is('dashboard') || request()->is('home') || request()->is('/') || request()->is('bangsal*') ? 'active' : '' }}">
          <a href="{{ url('/dashboard') }}">
            <i class="fa fa-th-large"></i> <span>Dashboard Gizi</span>
          </a>
        </li>
        <li class="{{ request()->is('rekap-pulang') ? 'active' : '' }}">
          <a href="{{ url('/rekap-pulang') }}">
            <i class="fa fa-history"></i> <span>Arsip Pasien Pulang</span>
          </a>
        </li>
      </ul>
    </section>
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Clean Content Header -->
    <section class="content-header" style="padding-bottom: 12px;">
      <h1>
        @if (request()->is('rekap-pulang'))
          Arsip Pasien Pulang
          <small>Riwayat Pelayanan Diet Rawat Inap</small>
        @else
          Dashboard Pelayanan Gizi
          <small>Monitoring Diet Rawat Inap Real-Time</small>
        @endif
      </h1>
    </section>

    <section class="content">
      @if (isset($errors) && $errors->any())
        <div class="alert alert-danger" style="border-radius: 8px;">
          <ul style="margin-bottom: 0;">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif
      
      @yield('konten')
    </section>
  </div>

  <!-- Modern Footer -->
  <footer class="main-footer">
    <div class="pull-right hidden-xs">
      <span class="footer-status-pill">
        <i class="fa fa-check-circle text-green"></i> Sistem Aktif &bull; v2.5 EMR Live
      </span>
    </div>
    <div>
      &copy; {{ date('Y') }} | IT-RS Nur Rohmah
    </div>
  </footer>

  <!-- Global Loading Overlay -->
  <div id="globalLoadingOverlay" class="global-loading-overlay">
    <div class="loading-card">
      <div class="spinner-dual-ring"></div>
      <div class="loading-title" id="loadingTitle">Memuat Data...</div>
      <div class="loading-subtitle" id="loadingSubtitle">Mohon tunggu sebentar, sedang memproses data.</div>
    </div>
  </div>

<!-- jQuery 2.2.0 -->
<script src="{{ asset('src/plugins/jQuery/jQuery-2.2.0.min.js') }}"></script>
<!-- jQuery UI 1.11.4 --> 
<script src="{{ asset('src/dist/js/jquery.min.js') }}"></script>
<!-- Bootstrap 3.3.6 -->
<script src="{{ asset('src/bootstrap/js/bootstrap.min.js') }}"></script>
<!-- Morris.js charts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/raphael/2.1.0/raphael-min.js"></script>
<script src="{{ asset('src/plugins/morris/morris.min.js') }}"></script>
<!-- Sparkline -->
<script src="{{ asset('src/plugins/sparkline/jquery.sparkline.min.js') }}"></script>
<script src="{{ asset('src/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<!-- jvectormap -->
<script src="{{ asset('src/plugins/jvectormap/jquery-jvectormap-1.2.2.min.js') }}"></script>
<script src="{{ asset('src/plugins/jvectormap/jquery-jvectormap-world-mill-en.js') }}"></script>
<!-- jQuery Knob Chart -->
<script src="{{ asset('src/plugins/knob/jquery.knob.js') }}"></script>
<!-- daterangepicker -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.11.2/moment.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<!-- datepicker -->
<script src="{{ asset('src/plugins/datepicker/bootstrap-datepicker.js') }}"></script>
<!-- Bootstrap WYSIHTML5 -->
<script src="{{ asset('src/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js') }}"></script>
<!-- Slimscroll -->
<script src="{{ asset('src/plugins/slimScroll/jquery.slimscroll.min.js') }}"></script>
<!-- FastClick -->
<script src="{{ asset('src/plugins/fastclick/fastclick.js') }}"></script>
<!-- AdminLTE App -->
<script src="{{ asset('src/dist/js/app.min.js') }}"></script>

<script>
  // Global Loading Spinner Functions
  window.showLoading = function(title, subtitle) {
    if (title) $('#loadingTitle').text(title);
    if (subtitle) $('#loadingSubtitle').text(subtitle);
    $('#globalLoadingOverlay').addClass('active');
  };

  window.hideLoading = function() {
    $('#globalLoadingOverlay').removeClass('active');
  };

  // Auto-hide when page completes loading or restored from cache
  window.addEventListener('pageshow', function() {
    window.hideLoading();
  });
</script>
</body>
</html>
