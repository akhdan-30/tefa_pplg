@extends('layouts.app')
@section('title', 'Data Peralatan')
@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h6 class="mb-0"><i class="bi bi-tools me-2"></i>Data Peralatan</h6>
        <a href="{{ route('peralatan.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Tambah
        </a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Peralatan</th>
                    <th>Kategori</th>
                    <th>Jumlah Stok</th>
                    <th>Kondisi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peralatan as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $p->nama_peralatan }}</td>
                    <td>{{ $p->kategori }}</td>
                    <td>{{ $p->jumlah_stok }}</td>
                    <td>
                        <span class="badge {{ $p->kondisi == 'baik' ? 'bg-success' : ($p->kondisi == 'rusak' ? 'bg-danger' : 'bg-warning') }}">
                            {{ ucfirst($p->kondisi) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('peralatan.show', $p) }}" class="btn btn-info btn-sm">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('peralatan.edit', $p) }}" class="btn btn-warning btn-sm">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('peralatan.destroy', $p) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Yakin hapus data ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data peralatan</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection