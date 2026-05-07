@extends('layouts.master')

@section('content')

<div class="content-wrapper">
    <div class="card">
        <div class="card-body">

            <h4 class="card-title">Data Pelanggan</h4>

            <a href="{{ route('pelanggan.create') }}" class="btn btn-primary mb-3">
                Tambah
            </a>

            {{-- 🔥 BIAR BISA SCROLL --}}
            <div class="table-responsive">

                <table class="table table-bordered table-striped text-nowrap">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Alamat</th>
                            <th>No HP</th>
                            <th>Workzone</th>
                            <th>Product</th>
                            <th>Type</th>
                            <th>Paket</th>
                            <th>Teknisi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($data as $d)
                        <tr>
                            <td>{{ $d->nama_pelanggan }}</td>
                            <td>{{ $d->alamat }}</td>
                            <td>{{ $d->no_hp }}</td>
                            <td>{{ $d->workzone }}</td>
                            <td>{{ $d->product }}</td>
                            <td>{{ $d->type }}</td>

                            {{-- RELASI --}}
                            <td>{{ $d->paket->nama_paket ?? '-' }}</td>
                            <td>{{ $d->teknisi->nama_teknisi ?? '-' }}</td>
                        
                            
                            <td>
                                <a href="{{ route('pelanggan.edit', $d->id_pelanggan) }}" class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('pelanggan.destroy', $d->id_pelanggan) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">
                                        Hapus
                                    </button>
                                </form>
                                 @if($d->transaksi)
        @if($d->transaksi->status_pembayaran == 'belum_bayar')
<a href="{{ route('transaksi.bayar', $d->transaksi->id) }}" class="btn btn-success btn-sm">
    Bayar
</a>
        @else
            <span class="badge bg-primary">Lunas</span>
        @endif
    @else
        <span class="badge bg-secondary">Belum Ada Transaksi</span>
    @endif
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