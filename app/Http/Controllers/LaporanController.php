<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laporan;
use App\Models\Pelanggan;
use App\Models\Teknisi;
use App\Models\Odp;
use App\Models\Transaksi;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Laporan::with(['pelanggan', 'teknisi', 'odp']);

        if ($request->dari && $request->sampai) {
            $query->whereBetween('created_at', [$request->dari, $request->sampai]);
        }

        if ($request->teknisi_id) {
            $query->where('teknisi_id', $request->teknisi_id);
        }

        $laporan = $query->latest()->get();
        $teknisi = Teknisi::all();

        return view('home.laporan.index', compact('laporan', 'teknisi'));
    }

public function create()
{
    $pelanggan = Pelanggan::with('teknisi')
        ->whereDoesntHave('transaksi', function ($q) {
            $q->where('status_pembayaran', 'lunas');
        })
        ->get();

    $teknisi = Teknisi::all();
    $odp = Odp::all();

    return view('home.laporan.create', compact('pelanggan','teknisi','odp'));
}

public function store(Request $request)
{
    $request->validate([
        'pelanggan_id' => 'required',
        'odp_id' => 'required',
        'panjang_kabel' => 'required|numeric',
    ]);

    $pelanggan = Pelanggan::findOrFail($request->pelanggan_id);

    $foto = $request->file('foto')?->store('laporan','public');

    $biaya = $request->panjang_kabel * 5000;

    $laporan = Laporan::create([
        'pelanggan_id' => $request->pelanggan_id,
        'teknisi_id' => $pelanggan->teknisi_id,
        'odp_id' => $request->odp_id,
        'panjang_kabel' => $request->panjang_kabel,
        'signal' => $request->signal,
        'status_pekerjaan' => $request->status_pekerjaan,
        'biaya' => $biaya,
        'foto' => $foto,
        'ttd_pelanggan' => $request->ttd_pelanggan,
        'ttd_teknisi' => $request->ttd_teknisi,
    ]);

    // 🔥 AUTO
    if ($laporan->status_pekerjaan == 'selesai') {

        // ✅ UBAH STATUS TEKNISI
        Teknisi::where('id', $laporan->teknisi_id)
            ->update(['status' => 'tidak_sibuk']);

        // ✅ BUAT TRANSAKSI
        if (!$laporan->transaksi) {
            Transaksi::create([
                'laporan_id' => $laporan->id,
                'pelanggan_id' => $laporan->pelanggan_id,
                'paket_id' => $pelanggan->paket_id,
                'teknisi_id' => $laporan->teknisi_id,
                'total' => $laporan->biaya,
                'tanggal' => now(),
                'status_pembayaran' => 'belum_bayar',
                'status' => 'proses'
            ]);
        }

    } else {
        // 🔥 KALO BELUM SELESAI
        Teknisi::where('id', $laporan->teknisi_id)
            ->update(['status' => 'sibuk']);
    }

    return redirect()->route('laporan.index')->with('success','Berhasil tambah');
}
public function edit($id)
{
    $data = Laporan::findOrFail($id);
    $pelanggan = Pelanggan::all();
    $teknisi = Teknisi::all();
    $odp = Odp::all();

    return view('home.laporan.edit', compact('data','pelanggan','teknisi','odp'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'pelanggan_id' => 'required',
        'odp_id' => 'required',
        'panjang_kabel' => 'required|numeric',
    ]);

    $data = Laporan::findOrFail($id);
    $pelanggan = Pelanggan::findOrFail($request->pelanggan_id);

    if ($request->hasFile('foto')) {
        $data->foto = $request->file('foto')->store('laporan','public');
    }

    $biaya = $request->panjang_kabel * 5000;

    $data->update([
        'pelanggan_id' => $request->pelanggan_id,
        'teknisi_id' => $pelanggan->teknisi_id,
        'odp_id' => $request->odp_id,
        'panjang_kabel' => $request->panjang_kabel,
        'signal' => $request->signal,
        'status_pekerjaan' => $request->status_pekerjaan,
        'biaya' => $biaya,
        'ttd_pelanggan' => $request->ttd_pelanggan,
        'ttd_teknisi' => $request->ttd_teknisi,
    ]);

    // 🔥 LOGIC STATUS
    if ($request->status_pekerjaan == 'selesai') {

        // ✅ TEKNISI JADI FREE
        Teknisi::where('id', $data->teknisi_id)
            ->update(['status' => 'tidak_sibuk']);

        // ✅ CEK TRANSAKSI
        $cek = Transaksi::where('laporan_id', $data->id)->first();

        if (!$cek) {
            Transaksi::create([
                'laporan_id' => $data->id,
                'pelanggan_id' => $data->pelanggan_id,
                'paket_id' => $pelanggan->paket_id,
                'teknisi_id' => $data->teknisi_id,
                'total' => $data->biaya,
                'tanggal' => now(),
                'status_pembayaran' => 'belum_bayar',
                'status' => 'proses'
            ]);
        }

    } else {

        // 🔥 BALIK JADI SIBUK
        Teknisi::where('id', $data->teknisi_id)
            ->update(['status' => 'sibuk']);
    }

    return redirect()->route('laporan.index')->with('success','Berhasil update');
}

    public function destroy($id)
    {
        Laporan::findOrFail($id)->delete();
        return redirect()->route('laporan.index')->with('success','Berhasil hapus');
    }

    public function print(Request $request)
    {
        $query = Laporan::with(['pelanggan', 'teknisi', 'odp']);

        if ($request->dari && $request->sampai) {
            $query->whereBetween('created_at', [$request->dari, $request->sampai]);
        }

        if ($request->teknisi_id) {
            $query->where('teknisi_id', $request->teknisi_id);
        }

        $laporan = $query->get();

        return view('home.laporan.print', compact('laporan'));
    }
}   