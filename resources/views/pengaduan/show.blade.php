@extends('layouts.app')

@section('title', 'Detail Pengaduan')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-eye"></i> Detail Pengaduan</h5>
                    <div>
                        @if(Auth::id() === $pengaduan->user_id || Auth::user()->role === 'admin')
                            <a href="{{ route('pengaduan.edit', $pengaduan) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('pengaduan.destroy', $pengaduan) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-8">
                        <h2 class="mb-3">{{ $pengaduan->judul }}</h2>
                        <div class="mb-3">
                            <span class="badge bg-info me-2">{{ ucfirst($pengaduan->kategori) }}</span>
                            @if($pengaduan->prioritas === 'tinggi')
                                <span class="badge bg-danger me-2">{{ ucfirst($pengaduan->prioritas) }}</span>
                            @elseif($pengaduan->prioritas === 'sedang')
                                <span class="badge bg-warning me-2">{{ ucfirst($pengaduan->prioritas) }}</span>
                            @else
                                <span class="badge bg-success me-2">{{ ucfirst($pengaduan->prioritas) }}</span>
                            @endif
                            <span class="badge badge-{{ $pengaduan->status }}">{{ ucfirst($pengaduan->status) }}</span>
                        </div>
                    </div>
                    <div class="col-md-4 text-end">
                        <div>
                            <strong>Tanggal Pengaduan:</strong><br>
                            {{ $pengaduan->tanggal_pengaduan->format('d M Y H:i') }}
                        </div>
                    </div>
                </div>

                <hr>

                <div class="mb-4">
                    <h5>Informasi Pelapor</h5>
                    <p class="mb-1"><strong>Nama:</strong> {{ $pengaduan->user->name }}</p>
                    <p class="mb-0"><strong>Email:</strong> {{ $pengaduan->user->email }}</p>
                </div>

                <hr>

                <div class="mb-4">
                    <h5>Deskripsi Pengaduan</h5>
                    <p style="white-space: pre-wrap;">{{ $pengaduan->deskripsi }}</p>
                </div>

                @if($pengaduan->file_lampiran)
                    <hr>
                    <div class="mb-4">
                        <h5>File Lampiran</h5>
                        <a href="{{ asset('storage/pengaduans/' . $pengaduan->file_lampiran) }}" class="btn btn-sm btn-outline-primary" download>
                            <i class="fas fa-download"></i> Download File
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Respons Section -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-comments"></i> Respons ({{ count($respons) }})</h5>
            </div>
            <div class="card-body">
                @if(count($respons) > 0)
                    @foreach($respons as $r)
                        <div class="border-bottom pb-3 mb-3">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <strong>{{ $r->user->name }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        {{ $r->created_at->format('d M Y H:i') }}
                                    </small>
                                </div>
                                @if(Auth::user()->role === 'admin' || Auth::user()->role === 'staff')
                                    <form action="{{ route('respons.destroy', $r) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus respons ini?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                            <p style="white-space: pre-wrap;">{{ $r->isi_respons }}</p>
                        </div>
                    @endforeach
                @else
                    <p class="text-muted text-center py-3">Belum ada respons untuk pengaduan ini.</p>
                @endif
            </div>
        </div>

        <!-- Form Tambah Respons (Hanya untuk Admin/Staff) -->
        @if(Auth::user()->role === 'admin' || Auth::user()->role === 'staff')
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-reply"></i> Berikan Respons</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('respons.store', $pengaduan) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="isi_respons" class="form-label">Isi Respons <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('isi_respons') is-invalid @enderror" id="isi_respons" name="isi_respons" rows="4" placeholder="Tulis respons Anda di sini..." required>{{ old('isi_respons') }}</textarea>
                            @error('isi_respons')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Kirim Respons
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle"></i> Informasi</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label"><strong>Status:</strong></label>
                    <div>
                        <span class="badge badge-{{ $pengaduan->status }} fs-6">{{ ucfirst($pengaduan->status) }}</span>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label"><strong>Prioritas:</strong></label>
                    <div>
                        @if($pengaduan->prioritas === 'tinggi')
                            <span class="badge bg-danger fs-6">{{ ucfirst($pengaduan->prioritas) }}</span>
                        @elseif($pengaduan->prioritas === 'sedang')
                            <span class="badge bg-warning fs-6">{{ ucfirst($pengaduan->prioritas) }}</span>
                        @else
                            <span class="badge bg-success fs-6">{{ ucfirst($pengaduan->prioritas) }}</span>
                        @endif
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label"><strong>Kategori:</strong></label>
                    <p>{{ ucfirst($pengaduan->kategori) }}</p>
                </div>

                <div class="mb-3">
                    <label class="form-label"><strong>Dibuat:</strong></label>
                    <p>{{ $pengaduan->created_at->format('d M Y H:i') }}</p>
                </div>

                <div class="mb-3">
                    <label class="form-label"><strong>Diperbarui:</strong></label>
                    <p>{{ $pengaduan->updated_at->format('d M Y H:i') }}</p>
                </div>

                @if(Auth::user()->role === 'admin' || Auth::user()->role === 'staff')
                    <hr>
                    <label class="form-label"><strong>Ubah Status:</strong></label>
                    <div class="btn-group-vertical w-100" role="group">
                        <form action="{{ route('pengaduan.updateStatus', $pengaduan) }}" method="POST" class="w-100">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="form-select form-select-sm mb-2">
                                <option value="pending" {{ $pengaduan->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="diproses" {{ $pengaduan->status === 'diproses' ? 'selected' : '' }}>Diproses</option>
                                <option value="selesai" {{ $pengaduan->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="ditolak" {{ $pengaduan->status === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                            <button type="submit" class="btn btn-sm btn-primary w-100">
                                <i class="fas fa-save"></i> Update Status
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>

        <a href="{{ route('pengaduan.index') }}" class="btn btn-secondary w-100 mt-3">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Auto-dismiss alerts after 5 seconds
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }, 5000);
        });
    });
</script>
@endsection
