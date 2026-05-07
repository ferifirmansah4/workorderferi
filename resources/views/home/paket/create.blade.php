@extends('layouts.master')

@section('content')

<div class="content-wrapper">

<div class="card">
<div class="card-body">

<h4 class="card-title">Tambah Paket</h4>

<form action="{{ route('paket.store') }}" method="POST">
@csrf

<div class="form-group mb-2">
    <label>Nama Paket</label>
    <input type="text" name="nama_paket" class="form-control" required>
</div>

<div class="form-group mb-2">
    <label>Harga</label>
    <input type="number" name="harga" class="form-control" required>
</div>

<div class="form-group mb-2">
    <label>Kecepatan</label>
    <input type="text" name="kecepatan" class="form-control" placeholder="Contoh: 20 Mbps">
</div>

<button class="btn btn-success">Simpan</button>
<a href="{{ route('paket.index') }}" class="btn btn-light">Kembali</a>

</form>

</div>
</div>

</div>

@endsection