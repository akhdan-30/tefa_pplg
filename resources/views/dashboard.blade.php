@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card stat-card" style="background: linear-gradient(135deg, #667eea, #764ba2);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="mb-1 opacity-75 small">Total Pengguna</p>
                    <h3 class="fw-bold mb-0">{{ $totalPengguna }}</h3>
                </div>
                <i class="bi bi-people fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card" style="background: linear-gradient(135deg, #f093fb, #f5576c);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="mb-1 opacity-75 small">Total Peralatan</p>
                    <h3 class="fw-bold mb-0">{{ $totalPeralatan }}</h3>
                </div>
                <i class="bi bi-tools fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="mb-1 opacity-75 small">Total Peminjaman</p>
                    <h3 class="fw-bold mb-0">{{ $totalPeminjaman }}</h3>
                </div>
                <i class="bi bi-clipboard-check fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card stat-card" style="background: linear-gradient(135deg, #43e97b, #38f9d7);">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="mb-1 opacity-75 small">Total Stok</p>
                    <h3 class="fw-bold mb-0">{{ $totalStok }}</h3>
                </div>
                <i class="bi bi-box-seam fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-people me-2"></i>Pengguna Terbaru</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Jurusan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(App\Models\Pengguna::latest()->take(5)->get() as $p)
                        <tr>
                            <td>{{ $p->nama }}</td>
                            <td>{{ $p->kelas }}</td>
                            <td>{{ $p->jurusan }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-clipboard-check me-2"></i>Peminjaman Terbaru</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Pengguna</th>
                            <th>Peralatan</th>
                            <th>Tgl Pinjam</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(App\Models\Peminjaman::with(['pengguna','peralatan'])->latest()->take(5)->get() as $p)
                        <tr>
                            <td>{{ $p->pengguna->nama ?? '-' }}</td>
                            <td>{{ $p->peralatan->nama_peralatan ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection