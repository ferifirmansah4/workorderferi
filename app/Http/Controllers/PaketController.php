<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paket;

class PaketController extends Controller
{
    // tampil data
    public function index()
    {
        $data = Paket::all();
        return view('home.paket.index', compact('data'));
    }

    // form tambah
    public function create()
    {
        return view('home.paket.create');
    }

    // simpan data
    public function store(Request $request)
    {
        Paket::create([
            'nama_paket' => $request->nama_paket,
            'harga' => $request->harga,
            'kecepatan' => $request->kecepatan
        ]);

        return redirect()->route('paket.index')->with('success', 'Data berhasil ditambah');
    }

    // form edit
    public function edit($id)
    {
        $data = Paket::findOrFail($id);
        return view('home.paket.edit', compact('data'));
    }

    // update data
    public function update(Request $request, $id)
    {
        $data = Paket::findOrFail($id);

        $data->update([
            'nama_paket' => $request->nama_paket,
            'harga' => $request->harga,
            'kecepatan' => $request->kecepatan
        ]);

        return redirect()->route('paket.index')->with('success', 'Data berhasil diupdate');
    }

    // hapus
    public function destroy($id)
    {
        Paket::findOrFail($id)->delete();

        return redirect()->route('paket.index')->with('success', 'Data berhasil dihapus');
    }
}