@extends('layouts.master')

@section('content')

<div class="content-wrapper">

<!-- HEADER -->
<div class="page-header">
  <h3 class="page-title">
    <span class="page-title-icon bg-gradient-primary text-white me-2">
      <i class="mdi mdi-home"></i>
    </span> Dashboard
  </h3>

  <h6 class="text-muted">
    👋 Selamat datang, {{ session('nama') }}
  </h6>
</div>

<!-- CARD STATISTIK -->
<div class="row">

<!-- ADMIN -->
<div class="col-md-4 stretch-card grid-margin">
<div class="card bg-gradient-danger card-img-holder text-white">
<div class="card-body">
<h4 class="font-weight-normal mb-3">
Total Admin
<i class="mdi mdi-account mdi-24px float-end"></i>
</h4>
<h2 class="mb-2">{{ $totalAdmin }}</h2>
<p class="card-text">Jumlah akun admin</p>
</div>
</div>
</div>

<!-- PELANGGAN -->
<div class="col-md-4 stretch-card grid-margin">
<div class="card bg-gradient-info card-img-holder text-white">
<div class="card-body">
<h4 class="font-weight-normal mb-3">
Total Pelanggan
<i class="mdi mdi-account-multiple mdi-24px float-end"></i>
</h4>
<h2 class="mb-2">{{ $totalPelanggan }}</h2>
<p class="card-text">Total pelanggan</p>
</div>
</div>
</div>

<!-- TRANSAKSI -->
<div class="col-md-4 stretch-card grid-margin">
<div class="card bg-gradient-success card-img-holder text-white">
<div class="card-body">
<h4 class="font-weight-normal mb-3">
Total Transaksi
<i class="mdi mdi-file-document mdi-24px float-end"></i>
</h4>
<h2 class="mb-2">{{ $totalTransaksi }}</h2>
<p class="card-text">Jumlah transaksi</p>
</div>
</div>
</div>

</div>

<!-- STATISTIK -->
<div class="row">
<div class="col-md-6 grid-margin">
<div class="card">
<div class="card-body">

<h4 class="card-title">Statistik Sistem</h4>

<p class="mb-2">Transaksi</p>
<div class="progress">
  <div class="progress-bar bg-success" style="width: 70%">70%</div>
</div>

<p class="mt-3 mb-2">Pelanggan</p>
<div class="progress">
  <div class="progress-bar bg-info" style="width: 60%">60%</div>
</div>

<p class="mt-3 mb-2">Admin</p>
<div class="progress">
  <div class="progress-bar bg-danger" style="width: 80%">80%</div>
</div>

</div>
</div>
</div>

<!-- TEKNISI IDLE -->
<div class="col-md-6 grid-margin">
<div class="card">
<div class="card-body">

<h4 class="card-title">Teknisi Tidak Bekerja</h4>

@if($teknisiIdle->count() > 0)
<ul class="list-group">
@foreach($teknisiIdle as $t)
<li class="list-group-item d-flex justify-content-between align-items-center">
    {{ $t->nama_teknisi }}
    <span class="badge bg-danger">Idle</span>
</li>
@endforeach
</ul>
@else
<p class="text-success">Semua teknisi sedang bekerja 👍</p>
@endif

</div>
</div>
</div>
</div>

<!-- INFO -->
<div class="row">
<div class="col-md-12 grid-margin">
<div class="card">
<div class="card-body">
<h4 class="card-title">Informasi</h4>
<p class="text-muted">
Sistem Work Order digunakan untuk mengelola data pelanggan, transaksi, dan teknisi secara terstruktur.
</p>
</div>
</div>
</div>
</div>

</div>

@endsection