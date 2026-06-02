@extends('layouts.app')
@section('title', 'Detail Pengguna')
@section('content')
<div class="card editor-panel">
    <div class="card-header bg-white">
        <h6 class="mb-0"><i class="bi bi-person me-2"></i>Detail Pengguna</h6>
    </div>
    <div class="card-body">
        <table class="table table-borderless">
            <tr><th width="150">Nama</th><td>: {{ $pengguna->nama }}</td></tr>
            <tr><th>Kelas</th><td>: {{ $pengguna->kelas }}</td></tr>
            <tr><th>Jurusan</th><td>: {{ $pengguna->jurusan }}</td></tr>
            <tr><th>No. HP</th><td>: {{ $pengguna->no_hp }}</td></tr>
        </table>
        <div class="d-flex gap-2 mt-3">
            <a href="{{ route('pengguna.edit', $pengguna) }}" class="btn btn-warning btn-sm">
                <i class="bi bi-pencil me-1"></i>Edit
            </a>
            <a href="{{ route('pengguna.index') }}" class="btn btn-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
        </div>
    </div>
</div>
@endsection