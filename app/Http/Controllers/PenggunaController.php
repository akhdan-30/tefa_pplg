<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;

class PenggunaController extends Controller
{
    public function index()
    {
        $pengguna = Pengguna::latest()->get();
        return view('pengguna.index', compact('pengguna'));
    }

    public function create()
    {
        return view('pengguna.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'    => 'required|string|max:255',
            'kelas'   => 'required|string|max:100',
            'jurusan' => 'required|string|max:100',
            'no_hp'   => 'required|string|max:20',
        ]);

        Pengguna::create($request->all());

        return redirect()->route('pengguna.index')
            ->with('success', 'Data pengguna berhasil ditambahkan!');
    }

    public function show(Pengguna $pengguna)
    {
        return view('pengguna.show', compact('pengguna'));
    }

    public function edit(Pengguna $pengguna)
    {
        return view('pengguna.edit', compact('pengguna'));
    }

    public function update(Request $request, Pengguna $pengguna)
    {
        $request->validate([
            'nama'    => 'required|string|max:255',
            'kelas'   => 'required|string|max:100',
            'jurusan' => 'required|string|max:100',
            'no_hp'   => 'required|string|max:20',
        ]);

        $pengguna->update($request->all());

        return redirect()->route('pengguna.index')
            ->with('success', 'Data pengguna berhasil diubah!');
    }

    public function destroy(Pengguna $pengguna)
    {
        $pengguna->delete();
        return redirect()->route('pengguna.index')
            ->with('success', 'Data pengguna berhasil dihapus!');
    }
}
