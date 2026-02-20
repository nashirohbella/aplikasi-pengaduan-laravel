@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="mb-4">
    <h1 class="h3"><i class="fas fa-chart-line"></i> Dashboard Admin</h1>
    <p class="text-muted">Selamat datang, {{ Auth::user()->name }}!</p>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="text-muted mb-2"><i class="fas fa-list"></i> Total Pengaduan</h5>
                <h2 class="text-primary">{{ $totalPengaduan }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="text-muted mb-2"><i class="fas fa-clock"></i> Pending</h5>
                <h2 class="text-warning">{{ $pengaduanPending }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="text-muted mb-2"><i class="fas fa-cog"></i> Diproses</h5>
                <h2 class="text-info">{{ $pengaduanDiproses }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="text-muted mb-2"><i class="fas fa-check"></i> Selesai</h5>
                <h2 class="text-success">{{ $pengaduanSelesai }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="text-muted mb-2"><i class="fas fa-ban"></i> Ditolak</h5>
                <h2 class="text-danger">{{ $pengaduanDitolak }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="text-muted mb-2"><i class="fas fa-users"></i> Total User</h5>
                <h2 class="text-primary">{{ $totalUsers }}</h2>
            </div>
        </div>
    </div>
</div>

<!-- Recent Pengaduans -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-history"></i> Pengaduan Terbaru</h5>
    </div>
    <div class="card-body">
        @if($recentPengaduans->count() > 0)
            <div class="table-responsive">
                <table class="table table-sm table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Judul</th>
                            <th>Pelapor</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentPengaduans as $pengaduan)
                            <tr>
                                <td>{{ Str::limit($pengaduan->judul, 40) }}</td>
                                <td>{{ $pengaduan->user->name }}</td>
                                <td><span class="badge bg-info">{{ ucfirst($pengaduan->kategori) }}</span></td>
                                <td><span class="badge badge-{{ $pengaduan->status }}">{{ ucfirst($pengaduan->status) }}</span></td>
                                <td>{{ $pengaduan->created_at->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('pengaduan.show', $pengaduan) }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted text-center">Belum ada pengaduan</p>
        @endif
    </div>
</div>
@endsection
