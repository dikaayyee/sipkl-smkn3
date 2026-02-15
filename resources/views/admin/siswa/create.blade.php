@extends('layouts.app')

@section('content')
<div class="siswa-container">
    <div class="page-header">
        <div class="header-content">
            <h1 class="page-title">
                <i class="fas fa-user-plus"></i>
                Tambah Siswa Baru
            </h1>
            <p class="page-subtitle">Lengkapi formulir pendaftaran siswa</p>
        </div>
        <a href="{{ route('siswa.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    <div class="form-container">
        <form action="{{ route('siswa.store') }}" 
              method="POST" 
              enctype="multipart/form-data"
              id="siswaForm">
            @csrf

            {{-- ================= FOTO PROFIL ================= --}}
            <div class="form-section">
                <h3 class="section-title">
                    <i class="fas fa-camera"></i>
                    Foto Profil
                </h3>

                <div class="profile-photo-wrapper">
                    <div class="profile-photo-preview">
                        <img 
                            src="{{ asset('images/default-user.png') }}" 
                            id="previewFoto"
                            alt="Preview Foto">
                    </div>

                    <div class="photo-upload">
                        <label class="photo-upload-btn">
                            <i class="fas fa-upload"></i>
                            Upload Foto
                            <input type="file" 
                                   name="foto" 
                                   accept="image/*"
                                   hidden
                                   onchange="previewImage(this)">
                        </label>
                        <small class="text-muted">
                            JPG / PNG • Max 2MB
                        </small>

                        @error('foto')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- ================= DATA PRIBADI ================= --}}
            <div class="form-section">
                <h3 class="section-title">
                    <i class="fas fa-user"></i>
                    Data Pribadi
                </h3>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">
                            Nama Lengkap <span class="required">*</span>
                        </label>
                        <input type="text"
                               class="form-control @error('nama') is-invalid @enderror"
                               name="nama"
                               value="{{ old('nama') }}"
                               required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            NISN <span class="required">*</span>
                        </label>
                        <input type="text"
                               class="form-control @error('nisn') is-invalid @enderror"
                               name="nisn"
                               value="{{ old('nisn') }}"
                               required>
                        @error('nisn')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- ================= DATA AKADEMIK ================= --}}
            <div class="form-section">
                <h3 class="section-title">
                    <i class="fas fa-graduation-cap"></i>
                    Data Akademik
                </h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Kelas *</label>
                            <input type="text" 
                                name="kelas" 
                                class="form-control @error('kelas') is-invalid @enderror"
                                value="{{ old('kelas') }}"
                                placeholder="Contoh: XII PHT 1"
                                required>

                            @error('kelas')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Jurusan *</label>
                        <select name="jurusan" class="form-control @error('jurusan') is-invalid @enderror" required>
                            <option value="">-- Pilih Jurusan --</option>
                            @php
                                $jurusan = [
                                    'Kuliner (KLN)',
                                    'Perhotelan (PHT)',
                                    'Usaha Layanan Wisata (ULW)',
                                    'Tata Kecantikan Kulit & Rambut (TKKR)',
                                    'SPA & Beauty Therapy (SPA)',
                                    'Desain Produksi & Busana (DPB)'
                                ];
                            @endphp
                            @foreach($jurusan as $j)
                                <option value="{{ $j }}" {{ old('jurusan') == $j ? 'selected' : '' }}>
                                    {{ $j }}
                                </option>
                            @endforeach
                        </select>
                        @error('jurusan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group full-width">
                        <label class="form-label">Guru Pembimbing</label>
                        <select name="guru_id" class="form-control @error('guru_id') is-invalid @enderror">
                            <option value="">-- Pilih Guru Pembimbing --</option>
                            @foreach($gurus as $guru)
                                <option value="{{ $guru->id }}" {{ old('guru_id') == $guru->id ? 'selected' : '' }}>
                                    {{ $guru->nama }} - {{ $guru->nip }}
                                </option>
                            @endforeach
                        </select>
                        @error('guru_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- ================= AKSI ================= --}}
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

<link rel="stylesheet" href="{{ asset('css/siswa.css') }}">

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            document.getElementById('previewFoto').src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
