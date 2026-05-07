<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // tampil data
    public function index()
    {
        $data = Admin::all();
        return view('home.admin.index', compact('data'));
    }

    // form tambah
    public function create()
    {
        return view('home.admin.create');
    }

    // simpan data
    public function store(Request $request)
    {
        Admin::create([
            'id_admin' => $request->id_admin,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'nama' => $request->nama
        ]);

        return redirect()->route('admin.index')->with('success', 'Data berhasil ditambah');
    }

    // form edit
    public function edit($id)
    {
        $data = Admin::findOrFail($id);
        return view('home.admin.edit', compact('data'));
    }

    // update data
    public function update(Request $request, $id)
    {
        $data = Admin::findOrFail($id);

        $data->update([
            'username' => $request->username,
            'nama' => $request->nama,
            'password' => $request->password 
                ? Hash::make($request->password) 
                : $data->password
        ]);

        return redirect()->route('admin.index')->with('success', 'Data berhasil diupdate');
    }

    // hapus
    public function destroy($id)
    {
        Admin::findOrFail($id)->delete();
        return redirect()->route('admin.index')->with('success', 'Data berhasil dihapus');
    }
}