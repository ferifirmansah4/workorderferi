<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pelanggan;
use App\Models\Teknisi;
use App\Models\Paket;
   
class PelangganController extends Controller
{
    // tampil data
    public function index()
    {
            $data = Pelanggan::with('teknisi','paket')->get();
        return view('home.pelanggan.index', compact('data'));
    }

    // form tambah
    public function create()
    {
         $teknisi = Teknisi::all();
         $paket = Paket::all();
        return view('home.pelanggan.create' , compact('paket','teknisi'));
    }

    // simpan data
public function store(Request $request)
{
    // 🔥 VALIDASI (biar gak masuk null lagi)
    $request->validate([
        'nama_pelanggan' => 'required',
        'alamat' => 'required',
        'no_hp' => 'required',
        'workzone' => 'required',
        'product' => 'required',
        'paket_id' => 'required',
        'teknisi_id' => 'required',
    ]);

    $teknisi = Teknisi::find($request->teknisi_id);

    // 🚨 validasi teknisi
    if ($teknisi && ($teknisi->status == 'sibuk' || $teknisi->workzone != $request->workzone)) {
        return back()->with('error', 'Teknisi tidak sesuai zona / sedang sibuk!');
    }

    Pelanggan::create([
        'nama_pelanggan' => $request->nama_pelanggan,
        'alamat' => $request->alamat,
        'no_hp' => $request->no_hp,
        'workzone' => $request->workzone,
        'product' => $request->product,
        'paket_id' => $request->paket_id,     // ✅ pastikan ini dari form
        'type' => $request->type,
        'teknisi_id' => $request->teknisi_id, // ✅ pastikan ini dari form
        'latitude' => $request->latitude,
        'longitude' => $request->longitude,
    ]);

    // 🔥 ubah status teknisi
    if ($teknisi) {
        $teknisi->update([
            'status' => 'sibuk'
        ]);
    }

    return redirect()->route('pelanggan.index')
        ->with('success', 'Data berhasil ditambah');
}

    // form edit
    public function edit($id)
    {
        $data = Pelanggan::findOrFail($id);
         
    $paket = Paket::all();
    $teknisi = Teknisi::all();

    return view('home.pelanggan.edit', compact('data','paket','teknisi'));
    }

    // update
    public function update(Request $request, $id)
{
    $request->validate([
        'nama_pelanggan' => 'required',
        'paket_id' => 'required',
        'teknisi_id' => 'required',
    ]);

    $pelanggan = Pelanggan::findOrFail($id);

    // 🔥 ambil teknisi lama & baru
    $teknisiLama = Teknisi::find($pelanggan->teknisi_id);
    $teknisiBaru = Teknisi::find($request->teknisi_id);

    // 🚨 validasi teknisi baru
    if ($teknisiBaru && ($teknisiBaru->status == 'sibuk' && $teknisiBaru->id != $pelanggan->teknisi_id)) {
        return back()->with('error', 'Teknisi sedang sibuk!');
    }

    // 🔥 update pelanggan
    $pelanggan->update([
        'nama_pelanggan' => $request->nama_pelanggan,
        'alamat' => $request->alamat,
        'no_hp' => $request->no_hp,
        'workzone' => $request->workzone,
        'product' => $request->product,
        'paket_id' => $request->paket_id,
        'type' => $request->type,
        'teknisi_id' => $request->teknisi_id,
    ]);

    // 🔥 balikin teknisi lama jadi tersedia
    if ($teknisiLama && $teknisiLama->id != $request->teknisi_id) {
        $teknisiLama->update(['status' => 'tersedia']);
    }

    // 🔥 set teknisi baru jadi sibuk
    if ($teknisiBaru) {
        $teknisiBaru->update(['status' => 'sibuk']);
    }

    return redirect()->route('pelanggan.index')
        ->with('success', 'Data berhasil diupdate');
}

    // hapus
    public function destroy($id)
    {
        Pelanggan::findOrFail($id)->delete();
        return redirect()->route('pelanggan.index')->with('success', 'Data berhasil dihapus');
    }
}