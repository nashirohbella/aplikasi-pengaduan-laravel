@extends('layouts.app')

@section('title', 'Preferensi')

@section('content')
<div class="row">
    <div class="col-md-3">
        <div class="list-group">
            <a href="{{ route('settings.profile') }}" class="list-group-item list-group-item-action">
                <i class="fas fa-user me-2"></i> Profil
            </a>
            <a href="{{ route('settings.change-password') }}" class="list-group-item list-group-item-action">
                <i class="fas fa-lock me-2"></i> Ubah Password
            </a>
            <a href="{{ route('settings.preferences') }}" class="list-group-item list-group-item-action active">
                <i class="fas fa-cog me-2"></i> Preferensi
            </a>
        </div>
    </div>

    <div class="col-md-9">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-cog"></i> Preferensi</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('settings.updatePreferences') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <h6 class="mb-3"><i class="fas fa-bell"></i> Notifikasi</h6>
                        
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="notification_email" name="notification_email" value="1" {{ session('notification_email', true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="notification_email">
                                Terima notifikasi email
                                <small class="text-muted d-block">Anda akan menerima email untuk respons pengaduan dan update status</small>
                            </label>
                        </div>
                    </div>

                    <hr>

                    <div class="mb-4">
                        <h6 class="mb-3"><i class="fas fa-palette"></i> Tampilan</h6>
                        
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" id="theme_light" name="theme" value="light" {{ session('user_theme', 'auto') === 'light' ? 'checked' : '' }}>
                            <label class="form-check-label" for="theme_light">
                                Terang
                            </label>
                        </div>

                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" id="theme_dark" name="theme" value="dark" {{ session('user_theme', 'auto') === 'dark' ? 'checked' : '' }}>
                            <label class="form-check-label" for="theme_dark">
                                Gelap
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" id="theme_auto" name="theme" value="auto" {{ session('user_theme', 'auto') === 'auto' ? 'checked' : '' }}>
                            <label class="form-check-label" for="theme_auto">
                                Otomatis (sesuai sistem)
                            </label>
                        </div>
                    </div>

                    <hr>

                    <div class="mb-4">
                        <h6 class="mb-3"><i class="fas fa-eye"></i> Privacy</h6>
                        
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="privacy_profile" checked disabled>
                            <label class="form-check-label" for="privacy_profile">
                                Profil publik
                                <small class="text-muted d-block">Admin dapat melihat profil Anda</small>
                            </label>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="reset" class="btn btn-secondary">Reset</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Preferensi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
