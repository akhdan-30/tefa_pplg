<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Models\Peralatan;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPengguna  = Pengguna::count();
        $totalPeralatan = Peralatan::count();
        $totalPeminjaman = Peminjaman::count();
        $totalStok      = Peralatan::sum('jumlah_stok');

        return view('dashboard', compact(
            'totalPengguna',
            'totalPeralatan',
            'totalPeminjaman',
            'totalStok'
        ));
    }
}