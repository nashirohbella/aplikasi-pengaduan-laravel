@extends('layouts.app')

@section('title', 'Daftar Pengaduan')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h1 class="h3"><i class="fas fa-list"></i> Daftar Pengaduan</h1>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('pengaduan.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Buat Pengaduan Baru
        </a>
    </div>
</div>

@if($pengaduans->count() > 0)
    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th>Prioritas</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pengaduans as $key => $pengaduan)
                    <tr>
                        <td>{{ $pengaduans->firstItem() + $key }}</td>
                        <td>
                            <strong>{{ Str::limit($pengaduan->judul, 50) }}</strong>
                            <br>
                            <small class="text-muted">oleh: {{ $pengaduan->user->name ?? 'Unknown' }}</small>
                        </td>
                        <td>
                            <span class="badge bg-info">{{ ucfirst($pengaduan->kategori) }}</span>
                        </td>
                        <td>
                            <span class="badge badge-{{ $pengaduan->status }}">{{ ucfirst($pengaduan->status) }}</span>
                        </td>
                        <td>
                            @if($pengaduan->prioritas === 'tinggi')
                                <span class="badge bg-danger">{{ ucfirst($pengaduan->prioritas) }}</span>
                            @elseif($pengaduan->prioritas === 'sedang')
                                <span class="badge bg-warning">{{ ucfirst($pengaduan->prioritas) }}</span>
                            @else
                                <span class="badge bg-success">{{ ucfirst($pengaduan->prioritas) }}</span>
                            @endif
                        </td>
                        <td>{{ $pengaduan->tanggal_pengaduan->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('pengaduan.show', $pengaduan) }}" class="btn btn-sm btn-info" title="Lihat">
                                <i class="fas fa-eye"></i>
                            </a>
                            @if(Auth::id() === $pengaduan->user_id || Auth::user()->role === 'admin')
                                <a href="{{ route('pengaduan.edit', $pengaduan) }}" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('pengaduan.destroy', $pengaduan) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus" onclick="return confirm('Yakin ingin menghapus?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <nav aria-label="Page navigation">
        <ul class="pagination justify-content-center">
            {{ $pengaduans->links() }}
        </ul>
    </nav>
@else
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
            <p class="text-muted mb-3">Belum ada pengaduan.</p>
            <a href="{{ route('pengaduan.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Buat Pengaduan Pertama Anda
            </a>
        </div>
    </div>
@endif
@endsection
