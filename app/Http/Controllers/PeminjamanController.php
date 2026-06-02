<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Pengguna;
use App\Models\Peralatan;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjaman = Peminjaman::with(['pengguna', 'peralatan'])
            ->latest()->get();
        return view('peminjaman.index', compact('peminjaman'));
    }

    public function create()
    {
        $pengguna   = Pengguna::all();
        $peralatan  = Peralatan::all();
        return view('peminjaman.create', compact('pengguna', 'peralatan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pengguna_id'     => 'required|exists:pengguna,id',
            'peralatan_id'    => 'required|exists:peralatan,id',
            'tanggal_pinjam'  => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
            'jumlah_pinjam'   => 'required|integer|min:1',
        ]);

        Peminjaman::create($request->all());

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil ditambahkan!');
    }

    public function show(Peminjaman $peminjaman)
    {
        return view('peminjaman.show', compact('peminjaman'));
    }

    public function edit(Peminjaman $peminjaman)
    {
        $pengguna  = Pengguna::all();
        $peralatan = Peralatan::all();
        return view('peminjaman.edit', compact('peminjaman', 'pengguna', 'peralatan'));
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'pengguna_id'     => 'required|exists:pengguna,id',
            'peralatan_id'    => 'required|exists:peralatan,id',
            'tanggal_pinjam'  => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
            'jumlah_pinjam'   => 'required|integer|min:1',
        ]);

        $peminjaman->update($request->all());

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil diubah!');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        $peminjaman->delete();
        return redirect()->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil dihapus!');
    }
}