@extends('layouts.master')

@section('content')

<div class="content-wrapper">

<div class="card">
<div class="card-body">

<h4 class="card-title">Edit Paket</h4>

<form action="{{ route('paket.update', $data->id) }}" method="POST">
@csrf


<div class="form-group mb-2">
    <label>Nama Paket</label>
    <input type="text" name="nama_paket" class="form-control" value="{{ $data->nama_paket }}" required>
</div>

<div class="form-group mb-2">
    <label>Harga</label>
    <input type="number" name="harga" class="form-control" value="{{ $data->harga }}" required>
</div>

<div class="form-group mb-2">
    <label>Kecepatan</label>
    <input type="text" name="kecepatan" class="form-control" value="{{ $data->kecepatan }}">
</div>

<button class="btn btn-success">Update</button>
<a href="{{ route('paket.index') }}" class="btn btn-light">Kembali</a>

</form>

</div>
</div>

</div>

@endsection