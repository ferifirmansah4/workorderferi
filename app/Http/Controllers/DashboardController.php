<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use App\Models\Teknisi;

class DashboardController extends Controller
{
    public function index()
{
    $totalAdmin = Admin::count();
    $totalPelanggan = Pelanggan::count();
    $totalTransaksi = Transaksi::count();

    $teknisiIdle = Teknisi::where('status', 'idle')->get();

    return view('home.dashboard', compact(
        'totalAdmin',
        'totalPelanggan',
        'totalTransaksi',
        'teknisiIdle'
    ));
}
}
