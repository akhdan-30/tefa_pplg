@extends('layouts.app')
@section('title', 'Detail Peminjaman')
@section('content')
<div class="card" style="max-width:550px;">
    <div class="card-header bg-white d-flex align-items-center">
        <i class="bi bi-clipboard-check me-2 text-info"></i>
        <h6 class="mb-0">Detail Peminjaman</h6>
    </div>
    <div class="card-body">
        <table class="table table-borderless">
            <tr>
                <th width="180">Pengguna</th>
                <td>{{ $peminjaman->pengguna->nama ?? '-' }}</td>
            </tr>
            <tr>
                <th>Kelas</th>
                <td>{{ $peminjaman->pengguna->kelas ?? '-' }}</td>
            </tr>
            <tr>
                <th>Peralatan</th>
                <td>{{ $peminjaman->peralatan->nama_peralatan ?? '-' }}</td>
            </tr>
            <tr>
                <th>Kategori</th>
                <td>{{ $peminjaman->peralatan->kategori ?? '-' }}</td>
            </tr>
            <tr>
                <th>Jumlah Pinjam</th>
                <td>{{ $peminjaman->jumlah_pinjam }}</td>
            </tr>
            <tr>
                <th>Tanggal Pinjam</th>
                <td>{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d M Y') }}</td>
            </tr>
            <tr>
                <th>Tanggal Kembali</th>
                <td>{{ $peminjaman->tanggal_kembali ? \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d M Y') : '-' }}</td>
            </tr>
        </table>
        <div class="d-flex gap-2 mt-3">
            <a href="{{ route('peminjaman.edit', $peminjaman) }}" class="btn btn-warning btn-sm">
                <i class="bi bi-pencil me-1"></i> Edit
            </a>
            <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>
</div>
@endsection