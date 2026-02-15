@extends('layouts.app')

@section('content')
<div class="siswa-container">
    <div class="page-header">
        <div class="header-content">
            <h1 class="page-title">
                <i class="fas fa-user-edit"></i>
                Edit Data Siswa
            </h1>
            <p class="page-subtitle">Perbarui informasi siswa</p>
        </div>
        <a href="{{ route('siswa.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    <div class="form-container">
        <form action="{{ route('siswa.update', $siswa->id) }}" 
              method="POST" 
              enctype="multipart/form-data"
              id="siswaForm">
            @csrf
            @method('PUT')

            {{-- ================= FOTO PROFIL ================= --}}
            <div class="form-section">
                <h3 class="section-title">
                    <i class="fas fa-camera"></i>
                    Foto Profil
                </h3>

                <div class="profile-photo-wrapper">
                    <div class="profile-photo-preview">
                        @if($siswa->foto)
                            <img 
                                src="{{ asset('storage/' . $siswa->foto) }}" 
                                id="previewFoto"
                                alt="Foto {{ $siswa->nama }}">
                        @else
                            <img 
                                src="{{ asset('images/default-user.png') }}" 
                                id="previewFoto"
                                alt="Default Foto">
                        @endif
                    </div>

                    <div class="photo-upload">
                        <label class="photo-upload-btn">
                            <i class="fas fa-upload"></i>
                            Ganti Foto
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
                        <label class="form-label">Nama Lengkap *</label>
                        <input type="text"
                               class="form-control @error('nama') is-invalid @enderror"
                               name="nama"
                               value="{{ old('nama', $siswa->nama) }}"
                               required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">NISN *</label>
                        <input type="text"
                               class="form-control @error('nisn') is-invalid @enderror"
                               name="nisn"
                               value="{{ old('nisn', $siswa->nisn) }}"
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
                        <select name="jurusan" class="form-control" required>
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
                                <option value="{{ $j }}" {{ $siswa->jurusan == $j ? 'selected' : '' }}>
                                    {{ $j }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group full-width">
                        <label class="form-label">Guru Pembimbing</label>
                        <select name="guru_id" class="form-control">
                            <option value="">-- Pilih Guru --</option>
                            @foreach($gurus as $guru)
                                <option value="{{ $guru->id }}" 
                                    {{ $siswa->guru_id == $guru->id ? 'selected' : '' }}>
                                    {{ $guru->nama }} - {{ $guru->nip }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            {{-- ================= AKSI ================= --}}
            <div class="form-actions">
                <a href="{{ route('siswa.index') }}" class="btn btn-secondary">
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
