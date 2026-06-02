@extends('layouts.app')
@section('title', 'Detail Peralatan')
@section('content')
<div class="card editor-panel">
    <div class="card-header bg-white">
        <h6 class="mb-0"><i class="bi bi-tools me-2"></i>Detail Peralatan</h6>
    </div>
    <div class="card-body">
        <table class="table table-borderless">
            <tr><th width="150">Nama Peralatan</th><td>: {{ $peralatan->nama_peralatan }}</td></tr>
            <tr><th>Kategori</th><td>: {{ $peralatan->kategori }}</td></tr>
            <tr><th>Jumlah Stok</th><td>: {{ $peralatan->jumlah_stok }}</td></tr>
            <tr><th>Kondisi</th><td>:
                <span class="badge {{ $peralatan->kondisi == 'baik' ? 'bg-success' : ($peralatan->kondisi == 'rusak' ? 'bg-danger' : 'bg-warning') }}">
                    {{ ucfirst($peralatan->kondisi) }}
                </span>
            </td></tr>
        </table>
        <div class="d-flex gap-2 mt-3">
            <a href="{{ route('peralatan.edit', $peralatan) }}" class="btn btn-warning btn-sm">
                <i class="bi bi-pencil me-1"></i>Edit
            </a>
            <a href="{{ route('peralatan.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </div>
</div>
@endsection