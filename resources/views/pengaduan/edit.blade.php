@extends('layouts.app')

@section('title', 'Edit Pengaduan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-edit"></i> Edit Pengaduan</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('pengaduan.update', $pengaduan) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="judul" class="form-label">Judul Pengaduan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul" placeholder="Masukkan judul pengaduan" value="{{ old('judul', $pengaduan->judul) }}" required>
                        @error('judul')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi Detail <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="6" placeholder="Jelaskan pengaduan Anda secara detail..." required>{{ old('deskripsi', $pengaduan->deskripsi) }}</textarea>
                        <small class="text-muted">Minimal 10 karakter</small>
                        @error('deskripsi')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                                <select class="form-select @error('kategori') is-invalid @enderror" id="kategori" name="kategori" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <option value="akademik" {{ old('kategori', $pengaduan->kategori) === 'akademik' ? 'selected' : '' }}>Akademik</option>
                                    <option value="fasilitas" {{ old('kategori', $pengaduan->kategori) === 'fasilitas' ? 'selected' : '' }}>Fasilitas</option>
                                    <option value="dosen" {{ old('kategori', $pengaduan->kategori) === 'dosen' ? 'selected' : '' }}>Dosen</option>
                                    <option value="teman" {{ old('kategori', $pengaduan->kategori) === 'teman' ? 'selected' : '' }}>Teman</option>
                                    <option value="lainnya" {{ old('kategori', $pengaduan->kategori) === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                                @error('kategori')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="prioritas" class="form-label">Prioritas <span class="text-danger">*</span></label>
                                <select class="form-select @error('prioritas') is-invalid @enderror" id="prioritas" name="prioritas" required>
                                    <option value="">-- Pilih Prioritas --</option>
                                    <option value="rendah" {{ old('prioritas', $pengaduan->prioritas) === 'rendah' ? 'selected' : '' }}>Rendah</option>
                                    <option value="sedang" {{ old('prioritas', $pengaduan->prioritas) === 'sedang' ? 'selected' : '' }}>Sedang</option>
                                    <option value="tinggi" {{ old('prioritas', $pengaduan->prioritas) === 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                                </select>
                                @error('prioritas')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="file_lampiran" class="form-label">File Lampiran (Opsional)</label>
                        @if($pengaduan->file_lampiran)
                            <div class="alert alert-info mb-2">
                                <i class="fas fa-file"></i> File saat ini: {{ $pengaduan->file_lampiran }}
                            </div>
                        @endif
                        <input type="file" class="form-control @error('file_lampiran') is-invalid @enderror" id="file_lampiran" name="file_lampiran" accept=".pdf,.doc,.docx,.jpg,.png">
                        <small class="text-muted">Tipe file: PDF, DOC, DOCX, JPG, PNG (Maksimal 2MB). Biarkan kosong jika tidak ingin mengganti file.</small>
                        @error('file_lampiran')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('pengaduan.show', $pengaduan) }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
