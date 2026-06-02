@extends('layouts.app')
@section('title', 'Tambah Peralatan')
@section('content')
<div class="card editor-panel">
    <div class="card-header bg-white">
        <h6 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Tambah Peralatan</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('peralatan.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Peralatan</label>
                <input type="text" name="nama_peralatan" class="form-control @error('nama_peralatan') is-invalid @enderror"
                       value="{{ old('nama_peralatan') }}" placeholder="Nama peralatan">
                @error('nama_peralatan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Kategori</label>
                <input type="text" name="kategori" class="form-control @error('kategori') is-invalid @enderror"
                       value="{{ old('kategori') }}" placeholder="Contoh: Laptop, Aksesoris">
                @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Jumlah Stok</label>
                <input type="number" name="jumlah_stok" class="form-control @error('jumlah_stok') is-invalid @enderror"
                       value="{{ old('jumlah_stok') }}" min="0" placeholder="0">
                @error('jumlah_stok')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Kondisi</label>
                <select name="kondisi" class="form-select @error('kondisi') is-invalid @enderror">
                    <option value="baik" {{ old('kondisi') == 'baik' ? 'selected' : '' }}>Baik</option>
                    <option value="rusak ringan" {{ old('kondisi') == 'rusak ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                    <option value="rusak" {{ old('kondisi') == 'rusak' ? 'selected' : '' }}>Rusak</option>
                </select>
                @error('kondisi')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>Simpan
                </button>
                <a href="{{ route('peralatan.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection