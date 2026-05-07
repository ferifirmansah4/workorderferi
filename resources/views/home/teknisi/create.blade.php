@extends('layouts.master')

@section('content')

<div class="content-wrapper">
<div class="card">
<div class="card-body">

<h4>Tambah Teknisi</h4>

<form action="{{ route('teknisi.store') }}" method="POST" enctype="multipart/form-data">
@csrf

<input type="file" name="image" class="form-control mb-2">

<input type="text" name="nama_teknisi" placeholder="Nama Teknisi" class="form-control mb-2">

<input type="text" name="no_hp" placeholder="No HP" class="form-control mb-2">

<select name="status" class="form-control">
    <option value="available">Tidak Sibuk</option>
    <option value="sibuk">Sedang Tugas</option>
</select>

<select name="workzone" class="form-control mb-2">
    <option value="">-- Pilih Zona --</option>
    <option value="LBG">Lembong (LBG)</option>
    <option value="CCD">Cicadas (CCD)</option>
    <option value="UBR">Ujung Berung (UBR)</option>
</select>


<button class="btn btn-success">Simpan</button>

</form>

</div>
</div>
</div>

@endsection