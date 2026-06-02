@extends('layouts.app')
@section('title', 'Tambah Pengguna')
@section('content')
<div class="card editor-panel">
    <div class="card-header bg-white">
        <h6 class="mb-0"><i class="bi bi-person-plus me-2"></i>Tambah Pengguna</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('pengguna.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama</label>
                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                       value="{{ old('nama') }}" placeholder="Nama lengkap">
                @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Kelas</label>
                <input type="text" name="kelas" class="form-control @error('kelas') is-invalid @enderror"
                       value="{{ old('kelas') }}" placeholder="Contoh: XI PPLG 1">
                @error('kelas')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Jurusan</label>
                <input type="text" name="jurusan" class="form-control @error('jurusan') is-invalid @enderror"
                       value="{{ old('jurusan') }}" placeholder="Contoh: PPLG">
                @error('jurusan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">No. HP</label>
                <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror"
                       value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx">
                @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>Simpan
                </button>
                <a href="{{ route('pengguna.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection