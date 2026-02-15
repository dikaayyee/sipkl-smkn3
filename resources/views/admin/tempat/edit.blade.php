@extends('layouts.app')
@section('content')
<link rel="stylesheet" href="{{ asset('css/tempat/tempat-form.css') }}">

<div class="form-container">
    <!-- Header Section -->
    <div class="form-header">
        <button class="btn-back" onclick="window.history.back()">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            <span>Kembali</span>
        </button>
        <div class="header-content">
            <div class="icon-wrapper edit">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                </svg>
            </div>
            <div class="header-text">
                <h1 class="page-title">Edit Tempat PKL</h1>
                <p class="page-subtitle">Perbarui informasi tempat PKL: <strong>{{ $tempat->nama_tempat }}</strong></p>
            </div>
        </div>
    </div>

    <!-- Form Card -->
    <div class="form-card">
        <form action="{{ route('tempat.update', $tempat->id) }}" method="POST" id="tempatForm">
            @csrf
            @method('PUT')
            
            <!-- Nama Tempat -->
            <div class="form-group">
                <label for="nama_tempat" class="form-label">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                    Nama Tempat PKL
                    <span class="required">*</span>
                </label>
                <input 
                    type="text" 
                    class="form-control @error('nama_tempat') is-invalid @enderror" 
                    id="nama_tempat" 
                    name="nama_tempat" 
                    value="{{ old('nama_tempat', $tempat->nama_tempat) }}"
                    placeholder="Contoh: PT. Teknologi Indonesia"
                    required
                >
                @error('nama_tempat')
                    <div class="error-message">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Alamat -->
            <div class="form-group">
                <label for="alamat" class="form-label">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                        <circle cx="12" cy="10" r="3"></circle>
                    </svg>
                    Alamat Lengkap
                    <span class="required">*</span>
                </label>
                <textarea 
                    class="form-control @error('alamat') is-invalid @enderror" 
                    id="alamat" 
                    name="alamat" 
                    rows="4"
                    placeholder="Masukkan alamat lengkap beserta kota/kabupaten"
                    required
                >{{ old('alamat', $tempat->alamat) }}</textarea>
                @error('alamat')
                    <div class="error-message">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                        {{ $message }}
                    </div>
                @enderror
                <div class="form-hint">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                        <line x1="12" y1="17" x2="12.01" y2="17"></line>
                    </svg>
                    Sertakan nama jalan, nomor, dan kota untuk informasi yang lengkap
                </div>
            </div>

            <!-- Kontak -->
            <div class="form-group">
                <label for="kontak" class="form-label">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                    </svg>
                    Nomor Kontak
                    <span class="required">*</span>
                </label>
                <input 
                    type="tel" 
                    class="form-control @error('kontak') is-invalid @enderror" 
                    id="kontak" 
                    name="kontak" 
                    value="{{ old('kontak', $tempat->kontak) }}"
                    placeholder="Contoh: 08123456789 atau (021) 12345678"
                    required
                >
                @error('kontak')
                    <div class="error-message">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="8" x2="12" y2="12"></line>
                            <line x1="12" y1="16" x2="12.01" y2="16"></line>
                        </svg>
                        {{ $message }}
                    </div>
                @enderror
                <div class="form-hint">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
                        <line x1="12" y1="17" x2="12.01" y2="17"></line>
                    </svg>
                    Masukkan nomor telepon atau WhatsApp yang dapat dihubungi
                </div>
            </div>

            <!-- Change Log Info -->
            <div class="change-info">
                <div class="change-item">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                    <span>Terakhir diperbarui: <strong>{{ $tempat->updated_at ? $tempat->updated_at->format('d M Y, H:i') : 'Belum ada update' }}</strong></span>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="form-actions">
                <button type="button" class="btn-cancel" onclick="window.history.back()">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                    Batal
                </button>
                <button type="submit" class="btn-submit">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="20 6 9 17 4 12"></polyline>
                    </svg>
                    Update Data
                </button>
            </div>
        </form>
    </div>

    <!-- Info Card -->
    <div class="info-card warning">
        <div class="info-header">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path>
                <line x1="12" y1="9" x2="12" y2="13"></line>
                <line x1="12" y1="17" x2="12.01" y2="17"></line>
            </svg>
            <h3>Perhatian</h3>
        </div>
        <ul class="info-list">
            <li>Perubahan data akan langsung tersimpan ke sistem</li>
            <li>Pastikan data yang diubah sudah benar sebelum menyimpan</li>
            <li>Jika ada siswa yang terdaftar di tempat ini, informasi akan otomatis terupdate</li>
            <li>Backup data lama tidak tersimpan, pastikan perubahan sudah tepat</li>
        </ul>
    </div>
</div>

<script src="{{ asset('js/tempat/tempat-form.js') }}"></script>
@endsection