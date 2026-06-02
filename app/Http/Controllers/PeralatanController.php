<?php

namespace App\Http\Controllers;

use App\Models\Peralatan;
use Illuminate\Http\Request;

class PeralatanController extends Controller
{
    public function index()
    {
        $peralatan = Peralatan::latest()->get();
        return view('peralatan.index', compact('peralatan'));
    }

    public function create()
    {
        return view('peralatan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_peralatan' => 'required|string|max:255',
            'kategori'       => 'required|string|max:100',
            'jumlah_stok'    => 'required|integer|min:0',
            'kondisi'        => 'required|string|max:100',
        ]);

        Peralatan::create($request->all());

        return redirect()->route('peralatan.index')
            ->with('success', 'Data peralatan berhasil ditambahkan!');
    }

    public function show(Peralatan $peralatan)
    {
        return view('peralatan.show', compact('peralatan'));
    }

    public function edit(Peralatan $peralatan)
    {
        return view('peralatan.edit', compact('peralatan'));
    }

    public function update(Request $request, Peralatan $peralatan)
    {
        $request->validate([
            'nama_peralatan' => 'required|string|max:255',
            'kategori'       => 'required|string|max:100',
            'jumlah_stok'    => 'required|integer|min:0',
            'kondisi'        => 'required|string|max:100',
        ]);

        $peralatan->update($request->all());

        return redirect()->route('peralatan.index')
            ->with('success', 'Data peralatan berhasil diubah!');
    }

    public function destroy(Peralatan $peralatan)
    {
        $peralatan->delete();
        return redirect()->route('peralatan.index')
            ->with('success', 'Data peralatan berhasil dihapus!');
    }
}