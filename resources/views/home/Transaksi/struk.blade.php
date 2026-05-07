@extends('layouts.struk')

@section('content')

<div class="content-wrapper">
<div class="card">
<div class="card-body">

<div class="text-center mb-4">
    <h3>STRUK TRANSAKSI</h3>
    <small>Work Order System</small>
</div>

<hr>

<table class="table table-borderless">
    <tr>
        <td><b>ID Transaksi</b></td>
        <td>: {{ $data->id }}</td>
    </tr>
    <tr>
        <td><b>Pelanggan</b></td>
        <td>: {{ $data->pelanggan->nama_pelanggan ?? '-' }}</td>
    </tr>
    <tr>
        <td><b>Paket</b></td>
        <td>: {{ $data->paket->nama_paket ?? '-' }}</td>
    </tr>
    <tr>
        <td><b>Teknisi</b></td>
        <td>: {{ $data->teknisi->nama_teknisi ?? '-' }}</td>
    </tr>
    <tr>
        <td><b>Tanggal</b></td>
        <td>: {{ $data->tanggal }}</td>
    </tr>
    <tr>
        <td><b>Metode Pembayaran</b></td>
        <td>: {{ $data->metode_pembayaran }}</td>
    </tr>
    <tr>
        <td><b>Status Pembayaran</b></td>
        <td>: {{ $data->status_pembayaran }}</td>
    </tr>
</table>

<hr>

<h4 class="text-end">
    TOTAL: Rp {{ number_format($data->total, 0, ',', '.') }}
</h4>

<div class="text-center mt-4">
    <button onclick="window.print()" class="btn btn-primary">
        Cetak Struk
    </button>

    <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</div>

</div>
</div>
</div>

@endsection