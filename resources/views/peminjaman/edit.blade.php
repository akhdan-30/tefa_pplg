@extends('layouts.app')
@section('title', 'Edit Peminjaman')
@section('content')
<div class="card" style="max-width:650px;">
    <div class="card-header bg-white d-flex align-items-center">
        <i class="bi bi-pencil me-2 text-warning"></i>
        <h6 class="mb-0">Edit Peminjaman</h6>
    </div>
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('peminjaman.update', $peminjaman) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold">Pengguna</label>
                <select name="pengguna_id" class="form-select" required>
                    <option value="">-- Pilih Pengguna --</option>
                    @foreach($pengguna as $p)
                        <option value="{{ $p->id }}" {{ old('pengguna_id', $peminjaman->pengguna_id) == $p->id ? 'selected' : '' }}>
                            {{ $p->nama }} - {{ $p->kelas }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Peralatan</label>
                <select name="peralatan_id" class="form-select" required>
                    <option value="">-- Pilih Peralatan --</option>
                    @foreach($peralatan as $p)
                        <option value="{{ $p->id }}" {{ old('peralatan_id', $peminjaman->peralatan_id) == $p->id ? 'selected' : '' }}>
                            {{ $p->nama_peralatan }} (Stok: {{ $p->jumlah_stok }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Jumlah Pinjam</label>
                <input type="number" name="jumlah_pinjam" class="form-control"
                    value="{{ old('jumlah_pinjam', $peminjaman->jumlah_pinjam) }}" min="1" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" class="form-control"
                    value="{{ old('tanggal_pinjam', $peminjaman->tanggal_pinjam) }}" required>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Tanggal Kembali <small class="text-muted">(opsional)</small></label>
                <input type="date" name="tanggal_kembali" class="form-control"
                    value="{{ old('tanggal_kembali', $peminjaman->tanggal_kembali) }}">
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-save me-1"></i> Update
                </button>
                <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection