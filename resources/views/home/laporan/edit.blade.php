@extends('layouts.master')

@section('content')

<div class="content-wrapper">
<div class="card">
<div class="card-body">

<h4 class="mb-3">Edit Laporan</h4>

<form action="{{ route('laporan.update', $data->id) }}" method="POST" enctype="multipart/form-data">
@csrf
@method('PUT')

{{-- PELANGGAN --}}
<div class="mb-3">
    <label>Pelanggan</label>
    <select name="pelanggan_id" id="pelanggan_id" class="form-control">
        @foreach($pelanggan as $p)
        <option value="{{ $p->id_pelanggan }}" {{ $data->pelanggan_id == $p->id_pelanggan ? 'selected' : '' }}>
            {{ $p->nama_pelanggan }}
        </option>
        @endforeach
    </select>
</div>

{{-- TEKNISI AUTO --}}
<div class="mb-3">
    <label>Teknisi</label>
    <input type="text" id="teknisi_nama" class="form-control"
        value="{{ $data->teknisi->nama_teknisi ?? '-' }}" readonly>
</div>

{{-- ODP --}}
<div class="mb-3">
    <label>ODP</label>
    <select name="odp_id" class="form-control">
        @foreach($odp as $o)
        <option value="{{ $o->id }}" {{ $data->odp_id == $o->id ? 'selected' : '' }}>
            {{ $o->nama_odp }} | {{ $o->sektor }}
        </option>
        @endforeach
    </select>
</div>

{{-- PANJANG KABEL --}}
<div class="mb-3">
    <label>Panjang Kabel</label>
    <input type="number" name="panjang_kabel" class="form-control"
        value="{{ $data->panjang_kabel }}">
</div>

{{-- SIGNAL --}}
<div class="mb-3">
    <label>Signal</label>
    <select name="signal" class="form-control">
        <option value="normal" {{ $data->signal == 'normal' ? 'selected' : '' }}>Normal</option>
        <option value="gangguan" {{ $data->signal == 'gangguan' ? 'selected' : '' }}>Gangguan</option>
    </select>
</div>

{{-- STATUS --}}
<div class="mb-3">
    <label>Status</label>
    <select name="status_pekerjaan" class="form-control">
        <option value="selesai" {{ $data->status_pekerjaan == 'selesai' ? 'selected' : '' }}>Selesai</option>
        <option value="pending" {{ $data->status_pekerjaan == 'pending' ? 'selected' : '' }}>Pending</option>
        <option value="kendala" {{ $data->status_pekerjaan == 'kendala' ? 'selected' : '' }}>Kendala</option>
    </select>
</div>

{{-- FOTO --}}
<div class="mb-3">
    <label>Foto</label><br>
    @if($data->foto)
        <img src="{{ asset($data->foto) }}" width="120" class="mb-2"><br>
    @endif
    <input type="file" name="foto" class="form-control">
</div>

{{-- TTD PELANGGAN --}}
<div class="mb-3">
    <label>TTD Pelanggan</label><br>

    @if($data->ttd_pelanggan)
        <img src="{{ $data->ttd_pelanggan }}" width="120" class="mb-2"><br>
    @endif

    <canvas id="ttd_pelanggan_canvas" style="border:1px solid #ccc; width:100%; height:200px;"></canvas>
    <input type="hidden" name="ttd_pelanggan" id="ttd_pelanggan">
    <button type="button" class="btn btn-danger btn-sm mt-2" onclick="clearCanvas('pelanggan')">Clear</button>
</div>

{{-- TTD TEKNISI --}}
<div class="mb-3">
    <label>TTD Teknisi</label><br>

    @if($data->ttd_teknisi)
        <img src="{{ $data->ttd_teknisi }}" width="120" class="mb-2"><br>
    @endif

    <canvas id="ttd_teknisi_canvas" style="border:1px solid #ccc; width:100%; height:200px;"></canvas>
    <input type="hidden" name="ttd_teknisi" id="ttd_teknisi">
    <button type="button" class="btn btn-danger btn-sm mt-2" onclick="clearCanvas('teknisi')">Clear</button>
</div>

<button class="btn btn-success">Update</button>
<a href="{{ route('laporan.index') }}" class="btn btn-secondary">Kembali</a>

</form>

</div>
</div>
</div>

@endsection

<script>
// CANVAS
function initCanvas(canvasId, inputId) {
    const canvas = document.getElementById(canvasId);
    const ctx = canvas.getContext("2d");

    let drawing = false;

    canvas.width = canvas.offsetWidth;
    canvas.height = canvas.offsetHeight;

    canvas.addEventListener("mousedown", () => {
        drawing = true;
        ctx.beginPath();
    });

    canvas.addEventListener("mouseup", () => {
        drawing = false;
        document.getElementById(inputId).value = canvas.toDataURL();
    });

    canvas.addEventListener("mousemove", (e) => {
        if (!drawing) return;

        const rect = canvas.getBoundingClientRect();
        ctx.lineWidth = 2;
        ctx.lineCap = "round";

        ctx.lineTo(e.clientX - rect.left, e.clientY - rect.top);
        ctx.stroke();

        ctx.beginPath();
        ctx.moveTo(e.clientX - rect.left, e.clientY - rect.top);
    });
}

function clearCanvas(type) {
    let canvas = document.getElementById('ttd_' + type + '_canvas');
    let ctx = canvas.getContext("2d");
    ctx.clearRect(0, 0, canvas.width, canvas.height);
}

// INIT
window.onload = function () {
    initCanvas("ttd_pelanggan_canvas", "ttd_pelanggan");
    initCanvas("ttd_teknisi_canvas", "ttd_teknisi");
};

// AUTO TEKNISI
const pelangganData = @json($pelanggan);

document.getElementById('pelanggan_id').addEventListener('change', function () {
    let selected = pelangganData.find(p => p.id_pelanggan == this.value);

    if (selected && selected.teknisi) {
        document.getElementById('teknisi_nama').value = selected.teknisi.nama_teknisi;
    } else {
        document.getElementById('teknisi_nama').value = '-';
    }
});
</script>