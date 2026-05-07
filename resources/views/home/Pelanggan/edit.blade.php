  @extends('layouts.master')

  @section('content')

  <div class="content-wrapper">
      <div class="card">
          <div class="card-body">

              <h4 class="card-title">Edit Data Pelanggan</h4>

              <form action="{{ route('pelanggan.update', $data->id_pelanggan) }}" method="POST">
                  @csrf
                  @method('PUT')

                  <div class="form-group mb-3">
                      <label>Nama Pelanggan</label>
                      <input type="text" name="nama_pelanggan" class="form-control"
                          value="{{ $data->nama_pelanggan }}" required>
                  </div>

                  <div class="form-group mb-3">
                      <label>Alamat</label>
                      <textarea name="alamat" class="form-control" required>{{ $data->alamat }}</textarea>
                  </div>

                  <div class="form-group mb-3">
                      <label>No HP</label>
                      <input type="text" name="no_hp" class="form-control"
                          value="{{ $data->no_hp }}" required>
                  </div>

                  <div class="form-group mb-3">
                      <label>Workzone</label>
                      <input type="text" name="workzone" class="form-control"
                          value="{{ $data->workzone }}" required>
                  </div>

                  <div class="form-group mb-3">
                      <label>Product</label>
                      <input type="text" name="product" class="form-control"
                          value="{{ $data->product }}" required>
                  </div>

                  <div class="form-group mb-3">
                      <label>Type</label>
                      <input type="text" name="type" class="form-control"
                          value="{{ $data->type }}" required>
                  </div>

                  <div class="form-group mb-3">
                      <label>Paket</label>
<select name="paket_id" class="form-control">
    @foreach($paket as $p)
        <option value="{{ $p->id }}"
            {{ $data->paket_id == $p->id ? 'selected' : '' }}>
            {{ $p->nama_paket }}
        </option>
    @endforeach
</select>
                  </div>

                  <div class="form-group mb-3">
                      <label>Teknisi</label>
<select name="teknisi_id" class="form-control">
    @foreach($teknisi as $t)
        <option value="{{ $t->id }}"
            {{ $data->teknisi_id == $t->id ? 'selected' : '' }}>
            {{ $t->nama_teknisi }}
        </option>
    @endforeach
</select>
                  </div>

                  <button type="submit" class="btn btn-success">
                      Update
                  </button>

                  <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">
                      Kembali
                  </a>

              </form>

          </div>
      </div>
  </div>

  @endsection