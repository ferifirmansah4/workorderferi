@extends('layouts.master')

@section('content')
<div class="content-wrapper">

<div class="row">
<div class="col-md-12 grid-margin">

<div class="card">
<div class="card-body">
 <h4 class="mb-3">Data Paket</h4>
<a href="{{ route('paket.create') }}" class="btn btn-primary mb-2">Tambah</a>

<div class="table-responsive">
<table class="table">

<thead>
<tr>
<th>Nama</th>
<th>Harga</th>
<th>Kecepatan</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>
@foreach($data as $d)
<tr>
<td>{{ $d->nama_paket }}</td>
<td>{{ $d->harga }}</td>
<td>{{ $d->kecepatan }}</td>
<td>
<a href="{{ route('paket.edit',$d->id) }}" class="btn btn-warning btn-sm">Edit</a>
<form action="{{ route('paket.destroy',$d->id) }}" method="POST" style="display:inline;">
@csrf @method('DELETE')
<button class="btn btn-danger btn-sm">Hapus</button>
</form>
</td>
</tr>
@endforeach
</tbody>

</table>
</div>

</div>
</div>

</div>
</div>

</div>
@endsection