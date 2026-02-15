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
            <div class="icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                    <circle cx="12" cy="10" r="3"></circle>
                </svg>
            </div>
            <div class="header-text">
                <h1 class="page-title">Tambah Tempat PKL</h1>
                <p class="page-subtitle">Lengkapi form di bawah untuk menambahkan tempat PKL baru</p>
            </div>
        </div>
    </div>

    <!-- Form Card -->
    <div class="form-card">
        <form action="{{ route('tempat.store') }}" method="POST" id="tempatForm">
            @csrf
            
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
                    value="{{ old('nama_tempat') }}"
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
                >{{ old('alamat') }}</textarea>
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
                    value="{{ old('kontak') }}"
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
                    Simpan Data
                </button>
            </div>
        </form>
    </div>

    <!-- Info Card -->
    <div class="info-card">
        <div class="info-header">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"></circle>
                <path d="M12 16v-4"></path>
                <path d="M12 8h.01"></path>
            </svg>
            <h3>Informasi Penting</h3>
        </div>
        <ul class="info-list">
            <li>Pastikan semua data yang diisi sudah benar dan lengkap</li>
            <li>Nama tempat PKL harus sesuai dengan nama resmi perusahaan/instansi</li>
            <li>Alamat harus lengkap untuk memudahkan lokasi</li>
            <li>Pembimbing lapangan adalah kontak person dari perusahaan</li>
            <li>Nomor kontak harus aktif dan dapat dihubungi</li>
        </ul>
    </div>
</div>

<script src="{{ asset('js/tempat/tempat-form.js') }}"></script>
@endsection
