@extends('layouts.master')

@section('content')
<div class="content-wrapper">
<div class="card">
<div class="card-body">

<h4 class="mb-3">Edit Transaksi</h4>

<form action="{{ route('transaksi.update',$data->id) }}" method="POST">
@csrf
@method('PUT')

<!-- LAPORAN (UTAMA) -->
<select name="laporan_id" class="form-control mb-2" id="laporan">
@foreach($laporan as $l)
<option value="{{ $l->id }}"
    data-pelanggan="{{ $l->pelanggan_id }}"
    data-paket="{{ $l->pelanggan->paket_id }}"
    data-teknisi="{{ $l->teknisi_id }}"
    data-biaya="{{ $l->biaya }}"

    {{ $data->laporan_id == $l->id ? 'selected' : '' }}>
    {{ $l->pelanggan->nama_pelanggan ?? '-' }} - Kabel {{ $l->panjang_kabel ?? 0 }}m
</option>
@endforeach
</select>

<!-- AUTO PELANGGAN -->
<input type="hidden" name="pelanggan_id" id="pelanggan_id" value="{{ $data->pelanggan_id }}">

<!-- PAKET -->
<input type="hidden" name="paket_id" id="paket_id" value="{{ $data->paket_id }}">

<!-- TEKNISI -->
<input type="hidden" name="teknisi_id" id="teknisi_id" value="{{ $data->teknisi_id }}">

<!-- TOTAL -->
<input type="number" name="total" id="total" value="{{ $data->total }}" class="form-control mb-2" readonly>

<!-- TANGGAL -->
<input type="date" name="tanggal" value="{{ $data->tanggal }}" class="form-control mb-2">

<!-- STATUS -->
<select name="status" class="form-control mb-2">
<option value="proses" {{ $data->status=='proses'?'selected':'' }}>Proses</option>
<option value="selesai" {{ $data->status=='selesai'?'selected':'' }}>Selesai</option>
</select>

<!-- METODE PEMBAYARAN -->
<select name="metode_pembayaran" class="form-control mb-2">
<option value="Dana" {{ $data->metode_pembayaran=='Dana'?'selected':'' }}>Dana</option>
<option value="OVO" {{ $data->metode_pembayaran=='OVO'?'selected':'' }}>OVO</option>
<option value="GoPay" {{ $data->metode_pembayaran=='GoPay'?'selected':'' }}>GoPay</option>
<option value="Cash" {{ $data->metode_pembayaran=='Cash'?'selected':'' }}>Cash</option>
</select>

<!-- STATUS PEMBAYARAN -->
<select name="status_pembayaran" class="form-control mb-2">
<option value="belum_bayar" {{ $data->status_pembayaran=='belum_bayar'?'selected':'' }}>Belum Bayar</option>
<option value="lunas" {{ $data->status_pembayaran=='lunas'?'selected':'' }}>Lunas</option>
</select>

<button class="btn btn-success">Update</button>

</form>

</div>
</div>
</div>

<!-- JS AUTO FILL -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    let laporan = document.getElementById('laporan');

    function updateData() {
        let selected = laporan.options[laporan.selectedIndex];

        if (!selected) return;

        document.getElementById('pelanggan_id').value = selected.dataset.pelanggan || '';
        document.getElementById('paket_id').value = selected.dataset.paket || '';
        document.getElementById('teknisi_id').value = selected.dataset.teknisi || '';

        let biaya = parseInt(selected.dataset.biaya || 0);
        document.getElementById('total').value = biaya;
    }

    laporan.addEventListener('change', updateData);

    updateData();
});
</script>

@endsection