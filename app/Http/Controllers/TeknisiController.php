<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Teknisi;

class TeknisiController extends Controller
{
    // tampil data
    public function index()
    {
        $data = Teknisi::all();
        return view('home.teknisi.index', compact('data'));
    }

    // form tambah
    public function create()
    {
        return view('home.teknisi.create');
    }

    // simpan data
public function store(Request $request)
{
    $fileName = null;

if ($request->hasFile('image')) {
    $fileName = time().'.'.$request->image->extension();
    $request->image->move(public_path('assets/teknisi'), $fileName);
}

    Teknisi::create([
        'image' => $fileName,
        'nama_teknisi' => $request->nama_teknisi,
        'no_hp' => $request->no_hp,
        'status' => $request->status ?? 'available',
        'workzone' => $request->workzone
        
    ]);

    return redirect()->route('teknisi.index')->with('success','Berhasil tambah');
}

    // form edit
    public function edit($id)
    {
        $data = Teknisi::findOrFail($id);
        return view('home.teknisi.edit', compact('data'));
    }

    // update data
public function update(Request $request, $id)
{
    $data = Teknisi::findOrFail($id);

    $fileName = $data->image;

if ($request->hasFile('image')) {

    // hapus lama
    if ($data->image && file_exists(public_path('assets/teknisi/'.$data->image))) {
        unlink(public_path('assets/teknisi/'.$data->image));
    }

    $fileName = time().'.'.$request->image->extension();
    $request->image->move(public_path('assets/teknisi'), $fileName);
}
    $data->update([
        'image' => $fileName,
        'nama_teknisi' => $request->nama_teknisi,
        'no_hp' => $request->no_hp,
        'status' => $request->status ?? 'available',
        'workzone' => $request->workzone
        
    ]);

    return redirect()->route('teknisi.index')->with('success','Berhasil update');
}

    // hapus
public function destroy($id)
{
    $data = Teknisi::findOrFail($id);

if ($data->image && file_exists(public_path('assets/teknisi/'.$data->image))) {
    unlink(public_path('assets/teknisi/'.$data->image));
}

    $data->delete();

    return redirect()->route('teknisi.index')->with('success','Berhasil hapus');
}
}