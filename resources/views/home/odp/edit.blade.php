@extends('layouts.master')

@section('content')

<div class="content-wrapper">

<div class="card">
<div class="card-body">

<h4 class="card-title">Edit Paket</h4>

<form action="{{ route('odp.update',$data->id) }}" method="POST">
@csrf
@method('PUT')

<input type="text" name="nama_odp" value="{{ $data->nama_odp }}" class="form-control mb-2">
<input type="text" name="sektor" value="{{ $data->sektor }}" class="form-control mb-2">
<input type="text" name="sto_real" value="{{ $data->sto_real }}" class="form-control mb-2">

<button class="btn btn-primary">Update</button>
</form>

</div>
</div>

</div>

@endsection