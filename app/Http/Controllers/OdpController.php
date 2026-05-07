<?php

namespace App\Http\Controllers;
use App\Models\Odp;
use Illuminate\Http\Request;

class OdpController extends Controller
{
public function index(Request $request)
{
    $query = Odp::query();

    // SEARCH
    if ($request->search) {
        $query->where('nama_odp', 'like', '%' . $request->search . '%');
    }

    // FILTER SEKTOR
    if ($request->sektor) {
        $query->where('sektor', $request->sektor);
    }

    $data = $query->get();

    // 🔥 ambil sektor unik dari database (biar gak salah)
    $sektorList = Odp::select('sektor')->distinct()->pluck('sektor');

    return view('home.odp.index', compact('data', 'sektorList'));
}

    public function create()
    {
        return view('home.odp.create');
    }

    public function store(Request $request)
    {
        Odp::create($request->all());
        return redirect()->route('odp.index')->with('success','Berhasil tambah');
    }

    public function edit($id)
    {
        $data = Odp::findOrFail($id);
        return view('home.odp.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = Odp::findOrFail($id);
        $data->update($request->all());

        return redirect()->route('odp.index')->with('success','Berhasil update');
    }

    public function destroy($id)
    {
        Odp::findOrFail($id)->delete();
        return redirect()->route('odp.index')->with('success','Berhasil hapus');
    }
}