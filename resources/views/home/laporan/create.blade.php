@extends('layouts.master')

@section('content')

<div class="content-wrapper">
<div class="card">
<div class="card-body">

<h4 class="card-title mb-4">Form Laporan</h4>

<form action="{{ route('laporan.store') }}" method="POST" enctype="multipart/form-data">
@csrf



<div class="mb-3">
    <label class="form-label">Pelanggan</label>
<select name="pelanggan_id" id="pelanggan_id" class="form-control">
    <option value="">-- Pilih Pelanggan --</option>
    @foreach($pelanggan as $p)
    <option value="{{ $p->id_pelanggan }}">
        {{ $p->nama_pelanggan }}
    </option>
    @endforeach
</select>
</div>


<div class="mb-3">
    <label class="form-label">Teknisi</label>
    <input type="text" id="teknisi_nama" class="form-control" readonly placeholder="Otomatis dari pelanggan">
</div>


<label>ODP</label>
<select name="odp_id" class="form-control select2" required>
    <option value="">-- Pilih ODP --</option>
    @foreach($odp as $o)
<option value="{{ $o->id }}" {{ old('odp_id') == $o->id ? 'selected' : '' }}>
    {{ $o->nama_odp }} | {{ $o->sektor }}
</option>
    @endforeach
</select>


<div class="mb-3">
    <label class="form-label">Panjang Kabel (Meter)</label>
    <input type="number" name="panjang_kabel" class="form-control" placeholder="Masukkan panjang kabel">
</div>


<div class="mb-3">
    <label class="form-label">Signal</label>
    <select name="signal" class="form-control" required>
        <option value="">-- Pilih Signal --</option>
        <option value="normal">Normal</option>
        <option value="gangguan">Gangguan</option>
    </select>
</div>


<div class="mb-3">
    <label class="form-label">Status Pekerjaan</label>
    <select name="status_pekerjaan" class="form-control">
        <option value="">-- Pilih Status --</option>
        <option value="selesai">Selesai</option>
        <option value="pending">Pending</option>
        <option value="kendala">Kendala</option>
    </select>
</div>


<div class="mb-3">
    <label class="form-label">Foto Bukti</label>
    <input type="file" name="foto" class="form-control">
</div>


<div class="mb-3">
    <label class="form-label">Tanda Tangan Pelanggan</label><br>
    <canvas id="ttd_pelanggan_canvas" style="border:1px solid #ccc; width:100%; height:200px;"></canvas>
    <input type="hidden" name="ttd_pelanggan" id="ttd_pelanggan">
    <button type="button" class="btn btn-danger btn-sm mt-2" onclick="clearCanvas('pelanggan')">Clear</button>
</div>

<div class="mb-3">
    <label class="form-label">Tanda Tangan Teknisi</label><br>
    <canvas id="ttd_teknisi_canvas" style="border:1px solid #ccc; width:100%; height:200px;"></canvas>
    <input type="hidden" name="ttd_teknisi" id="ttd_teknisi">
    <button type="button" class="btn btn-danger btn-sm mt-2" onclick="clearCanvas('teknisi')">Clear</button>
</div>


<div class="mt-4">
    <button class="btn btn-success">Simpan</button>
    <a href="{{ route('laporan.index') }}" class="btn btn-secondary">Kembali</a>
</div>

</form>

</div>
</div>
</div>

@endsection

<script>
function initCanvas(canvasId, inputId) {
    const canvas = document.getElementById(canvasId);
    const ctx = canvas.getContext("2d");

    let drawing = false;

    // FIX ukuran canvas biar bisa digambar
    canvas.width = canvas.offsetWidth;
    canvas.height = canvas.offsetHeight;

    // MOUSE
    canvas.addEventListener("mousedown", (e) => {
        drawing = true;
        ctx.beginPath();
    });

    canvas.addEventListener("mouseup", () => {
        drawing = false;
        document.getElementById(inputId).value = canvas.toDataURL();
    });

    canvas.addEventListener("mousemove", draw);

    // TOUCH (HP)
    canvas.addEventListener("touchstart", () => {
        drawing = true;
        ctx.beginPath();
    });

    canvas.addEventListener("touchend", () => {
        drawing = false;
        document.getElementById(inputId).value = canvas.toDataURL();
    });

    canvas.addEventListener("touchmove", drawTouch);

    function draw(e) {
        if (!drawing) return;

        const rect = canvas.getBoundingClientRect();
        ctx.lineWidth = 2;
        ctx.lineCap = "round";

        ctx.lineTo(e.clientX - rect.left, e.clientY - rect.top);
        ctx.stroke();

        ctx.beginPath();
        ctx.moveTo(e.clientX - rect.left, e.clientY - rect.top);
    }

    function drawTouch(e) {
        if (!drawing) return;

        e.preventDefault();

        const rect = canvas.getBoundingClientRect();
        const touch = e.touches[0];

        ctx.lineWidth = 2;
        ctx.lineCap = "round";

        ctx.lineTo(touch.clientX - rect.left, touch.clientY - rect.top);
        ctx.stroke();

        ctx.beginPath();
        ctx.moveTo(touch.clientX - rect.left, touch.clientY - rect.top);
    }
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