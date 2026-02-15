@extends('layouts.app')

@section('content')
<div class="guru-container">
    <div class="page-header">
        <div class="header-content">
            <h1 class="page-title">
                <i class="fas fa-user-edit"></i>
                Edit Data Guru
            </h1>
            <p class="page-subtitle">Perbarui informasi guru</p>
        </div>
        <a href="{{ route('guru.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    <div class="form-container">
        <form action="{{ route('guru.update', $guru->id) }}"
              method="POST"
              enctype="multipart/form-data"
              id="guruForm">

            @csrf
            @method('PUT')

            {{-- FOTO PROFIL --}}
            <div class="photo-section">
                <div class="photo-preview">
                    @if($guru->foto)
                        <img id="previewImage"
                             src="{{ asset('storage/'.$guru->foto) }}"
                             alt="Foto Guru">
                    @else
                        <div id="previewImage" class="avatar-preview">
                            {{ strtoupper(substr($guru->nama, 0, 1)) }}
                        </div>
                    @endif
                </div>

                <div class="photo-input">
                    <label class="form-label">
                        <i class="fas fa-camera"></i>
                        Foto Profil
                    </label>
                    <input type="file"
                           name="foto"
                           class="form-control"
                           accept="image/*"
                           onchange="previewFoto(this)">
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
                           value="{{ old('nama', $guru->nama) }}"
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
                           value="{{ old('nip', $guru->nip) }}"
                           required>
                    @error('nip')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-envelope"></i>
                        Email
                    </label>
                    <input type="email"
                           class="form-control @error('email') is-invalid @enderror"
                           name="email"
                           value="{{ old('email', $guru->email) }}">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-phone"></i>
                        No Telepon
                    </label>
                    <input type="text"
                           class="form-control @error('no_telp') is-invalid @enderror"
                           name="no_telp"
                           value="{{ old('no_telp', $guru->no_telp) }}">
                    @error('no_telp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- AKSI --}}
            <div class="form-actions">
                <a href="{{ route('guru.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i>
                    Batal
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Update Data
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
            if (preview.tagName === 'IMG') {
                preview.src = e.target.result;
            } else {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.id = 'previewImage';
                preview.replaceWith(img);
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
