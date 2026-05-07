@extends('layouts.master')

@section('content')

<div class="content-wrapper">
  <div class="card">
    <div class="card-body">

      <h4 class="mb-3">Data Teknisi</h4>

      <a href="{{ route('teknisi.create') }}" class="btn btn-primary mb-3">
        + Tambah Teknisi
      </a>

      <div class="table-responsive">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>No</th>
              <th>Foto</th>
              <th>Nama Teknisi</th>
              <th>No HP</th>
              <th>Status</th>
              <th>Zona</th>
              <th>Aksi</th>
            </tr>
          </thead>

          <tbody>
            @foreach($data as $key => $t)
            <tr>
              <td>{{ $key + 1 }}</td>

              <td>
                @if($t->image)
                <img src="{{ asset('assets/teknisi/'.$t->image) }}" width="60">
                @else
                  <span>Tidak ada</span>
                @endif
              </td>

              <td>{{ $t->nama_teknisi }}</td>
              <td>{{ $t->no_hp }}</td>

              <td>
@if($t->status == 'sibuk')
    <span class="badge bg-danger">Sedang Tugas</span>
@else
    <span class="badge bg-success">Tidak Sibuk</span>
@endif
              </td>
              <td>{{ $t->workzone }}</td>

              <td>
                <a href="{{ route('teknisi.edit', $t->id) }}" class="btn btn-warning btn-sm">
                  Edit
                </a>

                <a href="{{ route('teknisi.destroy', $t->id) }}"
                   onclick="return confirm('Yakin hapus?')"
                   class="btn btn-danger btn-sm">
                  Hapus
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

@endsection