@extends('layouts.master', ['noSidebar' => true])
@section('content')

<style>
.form-control {
    border-radius: 10px;
}
.card {
    border-radius: 15px;
}
button {
    border-radius: 10px;
}
.form-control:focus {
    box-shadow: 0 0 6px rgba(0,123,255,0.4);
}
</style>

<div class="content-wrapper">
  <div class="card">
    <div class="card-body">

      <h4 class="mb-4">Tambah Pelanggan</h4>

      <form action="{{ route('pelanggan.store') }}" method="POST">
        @csrf

        {{-- MAP --}}
        <div class="mb-4">
          <label class="mb-2">Lokasi</label>
          <div id="map" style="height: 300px; border-radius:10px;"></div>
        </div>

        <input type="hidden" name="latitude" id="latitude">
        <input type="hidden" name="longitude" id="longitude">

        {{-- GRID --}}
        <div class="row">

          {{-- KIRI --}}
          <div class="col-md-6">

            <label>Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" class="form-control mb-3">

            <label>No HP</label>
            <input type="text" name="no_hp" class="form-control mb-3">

            <label>Zona</label>
            <select name="workzone" id="workzone" class="form-control mb-3">
                <option value="">-- Pilih Zona --</option>
                <option value="LBG">Lembong (LBG)</option>
                <option value="CCD">Cicadas (CCD)</option>
                <option value="UBR">Ujung Berung (UBR)</option>
            </select>

            <label>Pilih Teknisi</label>
            <select name="teknisi_id" class="form-control mb-3">
              <option value="">-- Pilih Teknisi --</option>
              @foreach($teknisi as $t)
                <option value="{{ $t->id }}"
                    data-zone="{{ $t->workzone }}"
                    data-status="{{ $t->status }}">
                    {{ $t->nama_teknisi }} ({{ $t->workzone }}) 
                    - {{ $t->status == 'sibuk' ? '❌ Sibuk' : '✅ Ready' }}
                </option>
              @endforeach
            </select>

          </div>

          {{-- KANAN --}}
          <div class="col-md-6">

            <label>Alamat</label>
            <input type="text" name="alamat" id="alamat" class="form-control mb-3">

            <label>Product</label>
            <input type="text" name="product" class="form-control mb-3">

<select name="paket_id" id="paket" class="form-control">
    <option value="">-- Pilih Paket --</option>
    @foreach($paket as $p)
        <option value="{{ $p->id }}" data-harga="{{ $p->harga }}">
            {{ $p->nama_paket }} - Rp {{ number_format($p->harga) }}
        </option>
    @endforeach
</select>

            <label>Harga</label>
            <input type="text" id="harga" class="form-control mb-3" readonly>
            <input type="hidden" name="harga" id="harga_hidden">

            <label>Type</label>
            <input type="text" name="type" class="form-control mb-3">

          </div>

        </div>

        {{-- BUTTON --}}
        <div class="text-center mt-3">
          <button class="btn btn-success px-4">Simpan</button>
        </div>

      </form>

    </div>
  </div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
// MAP
let map = L.map('map').setView([-6.9147, 107.6098], 13);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

let marker = L.marker([-6.9147, 107.6098], {draggable:true}).addTo(map);

function updateInput(lat, lng){
    document.getElementById("latitude").value = lat;
    document.getElementById("longitude").value = lng;

    fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
    .then(res => res.json())
    .then(data => {
        document.getElementById("alamat").value = data.display_name;
    });
}

updateInput(marker.getLatLng().lat, marker.getLatLng().lng);

marker.on('dragend', function(){
    let latlng = marker.getLatLng();
    updateInput(latlng.lat, latlng.lng);
});

map.on('click', function(e){
    marker.setLatLng(e.latlng);
    updateInput(e.latlng.lat, e.latlng.lng);
});


// AUTO HARGA
document.getElementById("paket").addEventListener("change", function(){
    let selected = this.options[this.selectedIndex];
    let harga = selected.getAttribute("data-harga");

    document.getElementById("harga").value = harga 
        ? "Rp " + Number(harga).toLocaleString('id-ID')
        : "";

    document.getElementById("harga_hidden").value = harga ?? "";
});


// FILTER TEKNISI
document.getElementById("workzone").addEventListener("change", function() {

    let selectedZone = this.value;
    let teknisiSelect = document.querySelector("select[name='teknisi_id']");

    teknisiSelect.value = "";

    let options = teknisiSelect.querySelectorAll("option");

    options.forEach(option => {

        let zona = option.getAttribute("data-zone");
        let status = option.getAttribute("data-status");

        if(option.value == "") return;

        if(zona != selectedZone || status == "sibuk"){
            option.style.display = "none";
        } else {
            option.style.display = "block";
        }

    });

});
</script>

@endsection