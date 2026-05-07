<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Pelanggan;
use App\Models\Paket;
use App\Models\Teknisi;
use App\Models\Laporan;

class TransaksiController extends Controller
{
    public function index()
    {
        $data = Transaksi::with(['pelanggan','paket','teknisi','laporan'])->get();
        return view('home.Transaksi.index', compact('data'));
    }

    public function create()
    {
        $laporan = Laporan::with('pelanggan')
            ->where('status_pekerjaan', 'selesai')
            ->doesntHave('transaksi')
            ->get();

        $pelanggan = Pelanggan::all();
        $paket = Paket::all();
        $teknisi = Teknisi::all();

        return view('home.Transaksi.create', compact('pelanggan','paket','teknisi','laporan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'laporan_id' => 'required',
            'tanggal' => 'required',
            'status' => 'required',
            'metode_pembayaran' => 'required',
            'status_pembayaran' => 'required'
        ]);

        // 🔥 AMBIL DATA DARI DATABASE (BIAR TIDAK NULL)
        $laporan = Laporan::with('pelanggan')->findOrFail($request->laporan_id);

        $paket = Paket::find($laporan->pelanggan->paket_id ?? null);

        $total = ($paket->harga ?? 0) + ($laporan->biaya ?? 0);

        Transaksi::create([
            'laporan_id' => $laporan->id,
            'pelanggan_id' => $laporan->pelanggan_id,
            'paket_id' => $laporan->pelanggan->paket_id,
            'teknisi_id' => $laporan->teknisi_id,
            'total' => $total,
            'tanggal' => $request->tanggal,
            'status' => $request->status,
            'metode_pembayaran' => $request->metode_pembayaran,
            'status_pembayaran' => $request->status_pembayaran,
        ]);

        return redirect()->route('transaksi.index')->with('success','Berhasil tambah');
    }

    public function edit($id)
    {
        $data = Transaksi::findOrFail($id);
        $pelanggan = Pelanggan::all();
        $paket = Paket::all();
        $teknisi = Teknisi::all();
        $laporan = Laporan::all();

        return view('home.Transaksi.edit', compact('data','pelanggan','paket','teknisi','laporan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'pelanggan_id' => 'required',
            'paket_id' => 'required',
            'teknisi_id' => 'required',
            'laporan_id' => 'required',
            'tanggal' => 'required',
            'status' => 'required',
            'metode_pembayaran' => 'required',
            'status_pembayaran' => 'required'
        ]);

        $data = Transaksi::findOrFail($id);

        $paket = Paket::findOrFail($request->paket_id);
        $laporan = Laporan::findOrFail($request->laporan_id);

        $total = $paket->harga + ($laporan->biaya ?? 0);

        $data->update([
            'pelanggan_id' => $request->pelanggan_id,
            'paket_id' => $request->paket_id,
            'teknisi_id' => $request->teknisi_id,
            'laporan_id' => $request->laporan_id,
            'tanggal' => $request->tanggal,
            'total' => $total,
            'status' => $request->status,
            'metode_pembayaran' => $request->metode_pembayaran,
            'status_pembayaran' => $request->status_pembayaran,
        ]);

        return redirect()->route('transaksi.index')->with('success','Data berhasil diupdate');
    }

    public function destroy($id)
    {
        Transaksi::findOrFail($id)->delete();
        return redirect()->route('transaksi.index')->with('success','Data berhasil dihapus');
    }

public function struk($id)
{
    $data = Transaksi::with(['pelanggan','paket','teknisi'])->findOrFail($id);

    if ($data->status_pembayaran != 'lunas') {
        return redirect()->back()->with('error', 'Transaksi belum lunas, tidak bisa cetak struk!');
    }

    return view('home.Transaksi.struk', compact('data'));
}

public function bayar($id)
{
    $data = Transaksi::with(['pelanggan','paket','teknisi'])->findOrFail($id);

    return view('home.Transaksi.bayar', compact('data'));
}

public function prosesBayar(Request $request, $id)
{
    $data = Transaksi::findOrFail($id);

    $data->update([
        'metode_pembayaran' => $request->metode_pembayaran,
        'status_pembayaran' => 'lunas'
    ]);

    return redirect()->route('transaksi.struk', $id)->with('success', 'Pembayaran berhasil!');
}
}