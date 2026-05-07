@extends('layouts.master')

@section('content')
<div class="content-wrapper">
<div class="card">
<div class="card-body">

<h4 class="mb-3">Pembayaran Transaksi</h4>

<table class="table table-bordered">
    <tr>
        <td><b>Pelanggan</b></td>
        <td>{{ $data->pelanggan->nama_pelanggan ?? '-' }}</td>
    </tr>
    <tr>
        <td><b>Paket</b></td>
        <td>{{ $data->paket->nama_paket ?? '-' }}</td>
    </tr>
    <tr>
        <td><b>Teknisi</b></td>
        <td>{{ $data->teknisi->nama_teknisi ?? '-' }}</td>
    </tr>
    <tr>
        <td><b>Total Tagihan</b></td>
        <td><b>Rp {{ number_format($data->total, 0, ',', '.') }}</b></td>
    </tr>
    <tr>
        <td><b>Status</b></td>
        <td>
            @if($data->status_pembayaran == 'lunas')
                <span class="badge bg-success">Lunas</span>
            @else
                <span class="badge bg-danger">Belum Bayar</span>
            @endif
        </td>
    </tr>
</table>

{{-- 🔥 QR CODE --}}
@if($data->status_pembayaran != 'lunas')
<div class="text-center mt-4">
    <h5>Scan QR untuk Pembayaran</h5>

    <img 
        src="https://chart.googleapis.com/chart?chs=200x200&cht=qr&chl=ID:{{ $data->id }}|Nama:{{ $data->pelanggan->nama_pelanggan }}|Total:{{ $data->total }}" 
        alt="QR Code"
    >

    <p class="mt-2">Scan pakai Dana / OVO / GoPay</p>
</div>
@endif

{{-- FORM BAYAR --}}
@if($data->status_pembayaran != 'lunas')

<form action="{{ route('transaksi.prosesBayar', $data->id) }}" method="POST">
@csrf

<div class="mb-3 mt-3">
    <label>Metode Pembayaran</label>
    <select name="metode_pembayaran" class="form-control" required>
        <option value="Dana">Dana</option>
        <option value="OVO">OVO</option>
        <option value="GoPay">GoPay</option>
        <option value="Cash">Cash</option>
    </select>
</div>

<button class="btn btn-success">
    Saya Sudah Bayar
</button>

</form>

@else
    <a href="{{ route('transaksi.struk', $data->id) }}" class="btn btn-primary">
        Cetak Struk
    </a>
@endif

<a href="{{ route('transaksi.index') }}" class="btn btn-secondary mt-2">
    Kembali
</a>

</div>
</div>
</div>
@endsection