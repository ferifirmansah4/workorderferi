<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>TELKOM</title>

<link rel="stylesheet" href="{{ asset('assets/vendors/mdi/css/materialdesignicons.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendors/ti-icons/css/themify-icons.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendors/css/vendor.bundle.base.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendors/font-awesome/css/font-awesome.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

<style>
body{
    overflow-x: hidden;
}

.page-body-wrapper{
    display: flex;
    width: 100%;
}

.sidebar{
    width: 260px;
    min-width: 260px;
}

.main-panel{
    flex: 1;
    width: 100% !important;
    min-width: 0;
}

.content-wrapper{
    width: 100%;
}
</style>

<link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}">
</head>

<body>
<div class="container-scroller">

@if(empty($noHeader))

<!-- BANNER -->
<div class="row p-0 m-0 proBanner" id="proBanner">
  <div class="col-md-12 p-0 m-0">
    <div class="card-body card-body-padding d-flex align-items-center justify-content-between">
      <div class="ps-lg-3">
        <div class="d-flex align-items-center justify-content-between">
          <p class="mb-0 font-weight-medium me-3 buy-now-text">
            Free 24/7 customer support, updates, and more with this template!
          </p>
          <a href="#" class="btn me-2 buy-now-btn border-0">Buy Now</a>
        </div>
      </div>

      <div class="d-flex align-items-center justify-content-between">
        <a href="#"><i class="mdi mdi-home me-3 text-white"></i></a>
        <button id="bannerClose" class="btn border-0 p-0">
          <i class="mdi mdi-close text-white"></i>
        </button>
      </div>
    </div>
  </div>
</div>

<!-- NAVBAR -->
<nav class="navbar default-layout-navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">

  <div class="navbar-brand-wrapper d-flex align-items-center justify-content-start px-3">
    <div class="text-white">
      <small style="font-size:11px;">Welcome</small><br>
      <strong style="font-size:14px;">{{ session('nama') }}</strong>
    </div>
  </div>

  <div class="navbar-menu-wrapper d-flex align-items-center justify-content-between flex-grow-1 px-3">

    <button class="navbar-toggler align-self-center" type="button" data-toggle="minimize">
      <span class="mdi mdi-menu"></span>
    </button>

    <ul class="navbar-nav navbar-nav-right d-flex flex-row align-items-center mb-0">
      <li class="nav-item">
        <span class="nav-link">👋 {{ session('nama') }}</span>
      </li>
    </ul>

  </div>

</nav>

@endif

<!-- CONTENT -->
<div class="page-body-wrapper">

@if(empty($noSidebar))
<nav class="sidebar sidebar-offcanvas" id="sidebar">
  @include('layouts.sidebar')
</nav>
@endif

<div class="main-panel" style="{{ !empty($noSidebar) ? 'width:100%' : '' }}">

  <div class="content-wrapper">
    @yield('content')
  </div>

  <footer class="footer">
    <div class="d-sm-flex justify-content-center justify-content-sm-between">
      <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">
        Copyright © 2023
      </span>

      <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">
        Made with ❤️
      </span>
    </div>
  </footer>

</div>
</div>
</div>

<!-- JS -->
<script src="{{ asset('assets/vendors/js/vendor.bundle.base.js') }}"></script>
<script src="{{ asset('assets/vendors/chart.js/chart.umd.js') }}"></script>
<script src="{{ asset('assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>

<script src="{{ asset('assets/js/off-canvas.js') }}"></script>
<script src="{{ asset('assets/js/misc.js') }}"></script>
<script src="{{ asset('assets/js/settings.js') }}"></script>
<script src="{{ asset('assets/js/todolist.js') }}"></script>
<script src="{{ asset('assets/js/jquery.cookie.js') }}"></script>
<script src="{{ asset('assets/js/dashboard.js') }}"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: '{{ session('success') }}',
    timer: 2000,
    showConfirmButton: false
});
</script>
@endif

@if(session('error'))
<script>
Swal.fire({
    icon: 'error',
    title: 'Gagal',
    text: '{{ session('error') }}'
});
</script>
@endif

</body>
</html>