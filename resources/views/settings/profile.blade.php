@extends('layouts.app')

@section('title', 'Pengaturan Profil')

@section('content')
<div class="row">
    <div class="col-md-3">
        <div class="list-group">
            <a href="{{ route('settings.profile') }}" class="list-group-item list-group-item-action active">
                <i class="fas fa-user me-2"></i> Profil
            </a>
            <a href="{{ route('settings.change-password') }}" class="list-group-item list-group-item-action">
                <i class="fas fa-lock me-2"></i> Ubah Password
            </a>
            <a href="{{ route('settings.preferences') }}" class="list-group-item list-group-item-action">
                <i class="fas fa-cog me-2"></i> Preferensi
            </a>
        </div>
    </div>

    <div class="col-md-9">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-user"></i> Pengaturan Profil</h5>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-2 text-center">
                        <div class="avatar-placeholder" style="width: 80px; height: 80px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                            <i class="fas fa-user fa-3x" style="color: white;"></i>
                        </div>
                    </div>
                    <div class="col-md-10">
                        <h4>{{ Auth::user()->name }}</h4>
                        <p class="text-muted mb-1">{{ Auth::user()->email }}</p>
                        <span class="badge bg-primary">{{ ucfirst(Auth::user()->role) }}</span>
                    </div>
                </div>

                <hr>

                <form method="POST" action="{{ route('settings.updateProfile') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', Auth::user()->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', Auth::user()->email) }}" required>
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Nomor Telepon (Opsional)</label>
                        <input type="tel" class="form-control" id="phone" name="phone" placeholder="Nomor telepon Anda">
                    </div>

                    <div class="mb-3">
                        <label for="gender" class="form-label">Jenis Kelamin</label>
                        <select class="form-select" id="gender" name="gender" disabled>
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="laki-laki" {{ Auth::user()->gender === 'laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="perempuan" {{ Auth::user()->gender === 'perempuan' ? 'selected' : '' }}>Perempuan</option>
                            <option value="lainnya" {{ Auth::user()->gender === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        <small class="text-muted">Jenis kelamin tidak dapat diubah setelah registrasi</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <input type="text" class="form-control" value="{{ ucfirst(Auth::user()->role) }}" disabled>
                        <small class="text-muted">Role tidak dapat diubah</small>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="reset" class="btn btn-secondary">Batal</button>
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
