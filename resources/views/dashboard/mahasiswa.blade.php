@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')

@section('content')
<div class="mb-4">
    <h1 class="h3"><i class="fas fa-chart-pie"></i> Dashboard Saya</h1>
    <p class="text-muted">Selamat datang kembali, {{ Auth::user()->name }}!</p>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="text-muted mb-2"><i class="fas fa-list"></i> Total Pengaduan Saya</h5>
                <h2 class="text-primary">{{ $totalMyPengaduans }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="text-muted mb-2"><i class="fas fa-clock"></i> Menunggu Respons</h5>
                <h2 class="text-warning">{{ $myPengaduansPending }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="text-muted mb-2"><i class="fas fa-check-circle"></i> Selesai</h5>
                <h2 class="text-success">{{ $myPengaduansSelesai }}</h2>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <h5 class="mb-3"><i class="fas fa-lightning-bolt"></i> Aksi Cepat</h5>
                <a href="{{ route('pengaduan.create') }}" class="btn btn-primary me-2">
                    <i class="fas fa-plus"></i> Buat Pengaduan Baru
                </a>
                <a href="{{ route('pengaduan.index') }}" class="btn btn-info">
                    <i class="fas fa-list"></i> Lihat Semua Pengaduan
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Recent Pengaduans -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-history"></i> Pengaduan Terbaru Saya</h5>
    </div>
    <div class="card-body">
        @if($myPengaduans->count() > 0)
            <div class="table-responsive">
                <table class="table table-sm table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Prioritas</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($myPengaduans as $pengaduan)
                            <tr>
                                <td>{{ Str::limit($pengaduan->judul, 40) }}</td>
                                <td><span class="badge bg-info">{{ ucfirst($pengaduan->kategori) }}</span></td>
                                <td><span class="badge badge-{{ $pengaduan->status }}">{{ ucfirst($pengaduan->status) }}</span></td>
                                <td>
                                    @if($pengaduan->prioritas === 'tinggi')
                                        <span class="badge bg-danger">{{ ucfirst($pengaduan->prioritas) }}</span>
                                    @elseif($pengaduan->prioritas === 'sedang')
                                        <span class="badge bg-warning">{{ ucfirst($pengaduan->prioritas) }}</span>
                                    @else
                                        <span class="badge bg-success">{{ ucfirst($pengaduan->prioritas) }}</span>
                                    @endif
                                </td>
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
            <p class="text-muted text-center">Anda belum membuat pengaduan</p>
        @endif
    </div>
</div>
@endsection
