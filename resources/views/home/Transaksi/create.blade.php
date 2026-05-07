@extends('layouts.master')

@section('content')
<div class="content-wrapper">
<div class="card">
<div class="card-body">

<h4 class="mb-3">Tambah Transaksi</h4>

<form action="{{ route('transaksi.store') }}" method="POST">
@csrf

<div class="mb-2">
    <label>Pilih Laporan</label>
    <select name="laporan_id" id="laporan" class="form-control" required>
        <option value="">-- Pilih Laporan --</option>
        @foreach($laporan as $l)
        <option 
            value="{{ $l->id }}"
            data-pelanggan="{{ $l->pelanggan_id }}"
            data-teknisi="{{ $l->teknisi_id }}"
            data-paket="{{ $l->pelanggan->paket_id }}"
            data-total="{{ $l->biaya }}"
        >
            {{ $l->pelanggan->nama_pelanggan }} - Kabel {{ $l->panjang_kabel }}m
        </option>
        @endforeach
    </select>
</div>

<!-- AUTO ISI -->
<input type="hidden" name="pelanggan_id" id="pelanggan_id">
<input type="hidden" name="paket_id" id="paket_id">
<input type="hidden" name="teknisi_id" id="teknisi_id">

<div class="mb-2">
    <label>Total</label>
    <input type="number" name="total" id="total" class="form-control" readonly>
</div>

<div class="mb-2">
    <label>Tanggal</label>
    <input type="date" name="tanggal" class="form-control" required>
</div>

<div class="form-group mb-3">
    <label>Metode Pembayaran</label>
    <select name="metode_pembayaran" class="form-control">
        <option value="Dana">Dana</option>
        <option value="OVO">OVO</option>
        <option value="GoPay">GoPay</option>
        <option value="Cash">Cash</option>
    </select>
</div>

<div class="form-group mb-3">
    <label>Status Pembayaran</label>
    <select name="status_pembayaran" class="form-control">
        <option value="belum_bayar">Belum Bayar</option>
        <option value="lunas">Lunas</option>
    </select>
</div>

<div class="mb-3">
    <label>Status</label>
    <select name="status" class="form-control">
        <option value="proses">Proses</option>
        <option value="selesai">Selesai</option>
    </select>
</div>
<button class="btn btn-primary">Simpan</button>

</form>

</div>
</div>
</div>

<!-- JS -->
<script>
function hitungTotal() {
    let paket = document.getElementById('paket');
    let laporan = document.getElementById('laporan');

    let harga = paket.options[paket.selectedIndex]?.getAttribute('data-harga') || 0;
    let biaya = laporan.options[laporan.selectedIndex]?.getAttribute('data-biaya') || 0;

    document.getElementById('total').value = parseInt(harga) + parseInt(biaya);
}

document.getElementById('paket').addEventListener('change', hitungTotal);
document.getElementById('laporan').addEventListener('change', hitungTotal);

document.addEventListener("DOMContentLoaded", function(){
    hitungTotal();
});



</script>

@endsection