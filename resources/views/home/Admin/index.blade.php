@extends('layouts.master')

@section('content')

<div class="content-wrapper">
<div class="row">
<div class="col-md-12 grid-margin">



<div class="card">
<div class="card-body">
<div class="page-header">
    <h3 class="page-title"> Data Admin </h3>
</div>
<a href="{{ route('admin.create') }}" class="btn btn-primary mb-3">
    + Tambah Admin
</a>

<div class="table-responsive">
<table class="table table-bordered">

<thead>
<tr>
    <th>ID</th>
    <th>Username</th>
    <th>Nama</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>
@foreach($data as $d)
<tr>
    <td>{{ $d->id_admin }}</td>
    <td>{{ $d->username }}</td>
    <td>{{ $d->nama }}</td>
    <td>
        <a href="{{ route('admin.edit', $d->id_admin) }}" class="btn btn-warning btn-sm">Edit</a>

        <a href="{{ route('admin.destroy', $d->id_admin) }}"
           onclick="return confirm('Yakin hapus?')"
           class="btn btn-danger btn-sm">
           Hapus
        </a>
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