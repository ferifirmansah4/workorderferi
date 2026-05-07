@extends('layouts.master')

@section('content')

<div class="content-wrapper">
<div class="row">
<div class="col-md-12 grid-margin">

<div class="card">
<div class="card-body">

<h4>Data Laporan</h4>

<!-- 🔍 FILTER -->
<form method="GET" action="{{ route('laporan.index') }}" class="mb-3">
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <h5>Dari</h5>
        <input type="date" name="dari" value="{{ request('dari') }}" class="form-control">
         <h5>Sampai</h5>
        <input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control">

        <select name="teknisi_id" class="form-control">
            <option value="">-- Semua Teknisi --</option>
            @foreach($teknisi as $t)
                <option value="{{ $t->id }}" {{ request('teknisi_id') == $t->id ? 'selected' : '' }}>
                    {{ $t->nama_teknisi }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="btn btn-primary">Filter</button>

        <!-- 🖨️ PRINT -->
        <a href="{{ route('laporan.print', request()->all()) }}" target="_blank" class="btn btn-success">
            Print
        </a>
    </div>
</form>

<!-- ➕ TAMBAH -->
<a href="{{ route('laporan.create') }}" class="btn btn-primary mb-2">Tambah</a>

<!-- TABLE -->
<div class="table-responsive">
<table class="table table-bordered">

<thead>
<tr>
    <th>Pelanggan</th>
    <th>Teknisi</th>
    <th>ODP</th>
    <th>Kabel</th>
    <th>Signal</th>
    <th>Status</th>
    <th>Biaya</th>
    <th>TTD Pelanggan</th>
    <th>TTD Teknisi</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>
@foreach($laporan as $d)
<tr>
    <td>{{ $d->pelanggan->nama_pelanggan ?? '-' }}</td>
    <td>{{ $d->teknisi->nama_teknisi ?? '-' }}</td>
    <td>{{ $d->odp->nama_odp ?? '-' }}</td>
    <td>{{ $d->panjang_kabel }}</td>
    <td>{{ $d->signal }}</td>
    <td>{{ $d->status_pekerjaan }}</td>

<td>
    Rp {{ number_format($d->biaya, 0, ',', '.') }}
</td>

    <td>
@if($d->ttd_pelanggan)
    <img src="{{ $d->ttd_pelanggan }}" width="100">
@else
    -
@endif
    </td>

    <td>
@if($d->ttd_pelanggan)
    <img src="{{ $d->ttd_teknisi }}" width="100">
@else
    -
@endif
    </td>

    <td>
        <a href="{{ route('laporan.edit',$d->id) }}" class="btn btn-warning btn-sm">Edit</a>

        <form action="{{ route('laporan.destroy',$d->id) }}" method="POST" style="display:inline;">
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