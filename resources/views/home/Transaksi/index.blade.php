@extends('layouts.master')

@section('content')

<div class="content-wrapper">
<div class="row">
<div class="col-md-12 grid-margin">



<div class="card">
<div class="card-body">
<div class="page-header">
    <h3 class="page-title"> Data Transaksi </h3>
</div>
<a href="{{ route('transaksi.create') }}" class="btn btn-primary mb-3">
    + Tambah Transaksi
</a>

<div class="table-responsive">
<table class="table table-bordered">

<thead>
<tr>
    <th>No</th>
    <th>Pelanggan</th>
    <th>Paket</th>
    <th>Teknisi</th>
    <th>Tanggal</th>
    <th>Total</th>
    <th>Status</th>
    <th>Pembayaran</th>
<th>Status Bayar</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>
@foreach($data as $key => $t)
<tr>
    <td>{{ $key + 1 }}</td>
    <td>{{ $t->pelanggan->nama_pelanggan ?? '-' }}</td>
    <td>{{ $t->paket->nama_paket ?? '-' }}</td>
    <td>{{ $t->teknisi->nama_teknisi ?? '-' }}</td>
    <td>{{ $t->tanggal }}</td>
    <td>Rp {{ number_format($t->total, 0, ',', '.') }}</td>

<td>
    @if($t->status_pembayaran == 'lunas')
        <span class="badge bg-success">Lunas</span>
    @else
        <span class="badge bg-danger">Belum Bayar</span>
    @endif
</td>

    <td>{{ $t->metode_pembayaran }}</td>

<td>
    @if($t->status_pembayaran == 'lunas')
        <button class="btn btn-secondary btn-sm" disabled>
            Lunas
        </button>
    @else
        <a href="{{ route('transaksi.bayar', $t->id) }}" class="btn btn-success btn-sm">
            Bayar
        </a>
    @endif
</td>

    <td>
        <a href="{{ route('transaksi.edit', $t->id) }}" class="btn btn-warning btn-sm">
            Edit
        </a>

<a href="{{ route('transaksi.struk', $t->id) }}" class="btn btn-info btn-sm">
    Struk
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