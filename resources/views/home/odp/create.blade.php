@extends('layouts.master')

@section('content')

<div class="content-wrapper">

<div class="card">
<div class="card-body">

<h4 class="card-title">Tambah Paket</h4>

<form action="{{ route('odp.store') }}" method="POST">
@csrf

<input type="text" name="nama_odp" placeholder="Nama ODP" class="form-control mb-2">
<input type="text" name="sektor" placeholder="Sektor" class="form-control mb-2">
<input type="text" name="sto_real" placeholder="STO" class="form-control mb-2">

<button class="btn btn-success">Simpan</button>
</form>

</div>
</div>

</div>

@endsection