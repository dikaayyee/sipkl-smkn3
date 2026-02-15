@extends('layouts.app')

@section('content')
<div class="guru-container">
    <div class="page-header">
        <div class="header-content">
            <h1 class="page-title">
                <i class="fas fa-user-plus"></i>
                Tambah Guru Baru
            </h1>
            <p class="page-subtitle">Lengkapi formulir di bawah ini</p>
        </div>
        <a href="{{ route('guru.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    <div class="form-container">
        <form action="{{ route('guru.store') }}"
              method="POST"
              enctype="multipart/form-data"
              id="guruForm">

            @csrf

            {{-- FOTO PROFIL --}}
            <div class="photo-section">
                <div class="photo-preview">
                    <div id="previewImage" class="avatar-preview">
                        G
                    </div>
                </div>

                <div class="photo-input">
                    <label class="form-label">
                        <i class="fas fa-camera"></i>
                        Foto Profil
                    </label>
                    <input type="file"
                           name="foto"
                           class="form-control @error('foto') is-invalid @enderror"
                           accept="image/*"
                           onchange="previewFoto(this)">
                    @error('foto')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">
                        JPG / PNG • Maks 2MB
                    </small>
                </div>
            </div>

            {{-- FORM DATA --}}
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-user"></i>
                        Nama Lengkap <span class="required">*</span>
                    </label>
                    <input type="text"
                           class="form-control @error('nama') is-invalid @enderror"
                           name="nama"
                           value="{{ old('nama') }}"
                           placeholder="Masukkan nama lengkap"
                           required>
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-id-card"></i>
                        NIP <span class="required">*</span>
                    </label>
                    <input type="text"
                           class="form-control @error('nip') is-invalid @enderror"
                           name="nip"
                           value="{{ old('nip') }}"
                           placeholder="Masukkan NIP"
                           required>
                    @error('nip')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-envelope"></i>
                        Email <span class="required">*</span>
                    </label>
                    <input type="email"
                           class="form-control @error('email') is-invalid @enderror"
                           name="email"
                           value="{{ old('email') }}"
                           placeholder="contoh@email.com"
                           required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-phone"></i>
                        No Telepon <span class="required">*</span>
                    </label>
                    <input type="text"
                           class="form-control @error('no_telp') is-invalid @enderror"
                           name="no_telp"
                           value="{{ old('no_telp') }}"
                           placeholder="08xxxxxxxxxx"
                           required>
                    @error('no_telp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- AKSI --}}
            <div class="form-actions">
                <button type="reset" class="btn btn-secondary">
                    <i class="fas fa-redo"></i>
                    Reset
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>

<link rel="stylesheet" href="{{ asset('css/guru.css') }}">

<script>
function previewFoto(input) {
    const preview = document.getElementById('previewImage');

    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            const img = document.createElement('img');
            img.src = e.target.result;
            img.id = 'previewImage';
            preview.replaceWith(img);
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
