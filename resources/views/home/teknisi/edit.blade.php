@extends('layouts.master')

@section('content')

<div class="content-wrapper">
<div class="card">
<div class="card-body">

<h4>Edit Teknisi</h4>

<form action="{{ route('teknisi.update', $data->id) }}" method="POST" enctype="multipart/form-data">
@csrf

@if($data->image)
<img src="{{ asset('teknisi/'.$data->image) }}" width="100" class="mb-2">
@endif

<input type="file" name="image" class="form-control mb-2">

<input type="text" name="nama_teknisi" value="{{ $data->nama_teknisi }}" class="form-control mb-2">

<input type="text" name="no_hp" value="{{ $data->no_hp }}" class="form-control mb-2">

<select name="status" class="form-control">
    <option value="available">Available</option>
    <option value="sibuk">Sedang Tugas</option>
</select>



<button class="btn btn-primary">Update</button>

</form>

</div>
</div>
</div>

@endsection