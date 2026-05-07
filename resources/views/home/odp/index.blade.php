@extends('layouts.master')

@section('content')

<div class="content-wrapper">
<div class="row">
<div class="col-md-12 grid-margin">

<div class="card">
<div class="card-body">

<a href="{{ route('odp.create') }}" class="btn btn-primary mb-2">Tambah ODP</a>
<form method="GET" action="{{ route('odp.index') }}" class="mb-3">
    <div style="display:flex; gap:10px; flex-wrap:wrap;">

        <!-- SEARCH -->
        <input type="text" name="search" value="{{ request('search') }}" 
            class="form-control" placeholder="Cari nama ODP...">

        <!-- FILTER SEKTOR (DINAMIS) -->
        <select name="sektor" class="form-control">
            <option value="">-- Semua Sektor --</option>

            @foreach($sektorList as $s)
                <option value="{{ $s }}" {{ request('sektor') == $s ? 'selected' : '' }}>
                    {{ $s }}
                </option>
            @endforeach
        </select>

        <button class="btn btn-primary">Filter</button>

    </div>
</form>
<div class="table-responsive">
<table class="table table-bordered">

<thead>
<tr>
    <th>Nama ODP</th>
    <th>Sektor</th>
    <th>STO</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>
@foreach($data as $d)
<tr>
    <td>{{ $d->nama_odp }}</td>
    <td>{{ $d->sektor }}</td>
    <td>{{ $d->sto_real }}</td>
    <td>
        <a href="{{ route('odp.edit',$d->id) }}" class="btn btn-warning btn-sm">Edit</a>

        <form action="{{ route('odp.destroy',$d->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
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