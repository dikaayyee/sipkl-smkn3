@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/laporan-form.css') }}">
@endpush

@section('content')
<div class="form-container">
    <!-- Header -->
    <div class="form-header">
        <div class="header-content">
            <div class="header-icon header-icon-edit">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                </svg>
            </div>
            <div>
                <h1 class="page-title">Edit Laporan PKL</h1>
                <p class="page-subtitle">Perbarui informasi laporan praktik kerja lapangan Anda</p>
            </div>
        </div>
    </div>

    <!-- Form Card -->
    <div class="form-card">
        <form action="{{ route('siswa.laporan.update', $laporan->id) }}" method="POST" enctype="multipart/form-data" id="laporanForm">
            @csrf
            @method('PUT')

            <!-- Date Section -->
            <div class="form-section">
                <div class="section-header">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg>
                    <h2>Tanggal Kegiatan</h2>
                </div>
                
                <div class="form-group">
                    <label for="tanggal" class="form-label">
                        Pilih Tanggal <span class="required">*</span>
                    </label>
                    <div class="input-wrapper">
                        <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                        <input type="date" 
                               name="tanggal" 
                               id="tanggal" 
                               class="form-input" 
                               required
                               value="{{ $laporan->tanggal }}"
                               max="{{ date('Y-m-d') }}">
                    </div>
                    <span class="form-hint">Pilih tanggal kegiatan PKL yang dilakukan</span>
                </div>
            </div>

            <!-- Time Section -->
            <div class="form-section">
                <div class="section-header">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12 6 12 12 16 14"></polyline>
                    </svg>
                    <h2>Waktu Kegiatan</h2>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="mulai_pukul" class="form-label">
                            Mulai Pukul <span class="required">*</span>
                        </label>
                        <div class="input-wrapper">
                            <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            <input type="time" 
                                   name="mulai_pukul" 
                                   id="mulai_pukul" 
                                   class="form-input" 
                                   required
                                   value="{{ $laporan->mulai_pukul }}">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="selesai_pukul" class="form-label">
                            Selesai Pukul <span class="required">*</span>
                        </label>
                        <div class="input-wrapper">
                            <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            <input type="time" 
                                   name="selesai_pukul" 
                                   id="selesai_pukul" 
                                   class="form-input" 
                                   required
                                   value="{{ $laporan->selesai_pukul }}">
                        </div>
                    </div>
                </div>
                <span class="form-hint">Masukkan waktu mulai dan selesai kegiatan PKL</span>
                <div id="timeError" class="error-message" style="display: none;">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    Waktu selesai harus lebih besar dari waktu mulai
                </div>
            </div>

            <!-- Activity Section -->
            <div class="form-section">
                <div class="section-header">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                    </svg>
                    <h2>Deskripsi Kegiatan</h2>
                </div>
                
                <div class="form-group">
                    <label for="kegiatan" class="form-label">
                        Uraian Kegiatan <span class="required">*</span>
                    </label>
                    <textarea name="kegiatan" 
                              id="kegiatan" 
                              class="form-textarea" 
                              rows="6" 
                              required
                              placeholder="Deskripsikan kegiatan yang Anda lakukan selama PKL secara detail...">{{ $laporan->kegiatan }}</textarea>
                    <div class="char-counter">
                        <span id="charCount">{{ strlen($laporan->kegiatan) }}</span> / 1000 karakter
                    </div>
                    <span class="form-hint">Jelaskan kegiatan yang dilakukan dengan detail</span>
                </div>
            </div>

            <!-- Photo Section -->
            <div class="form-section">
                <div class="section-header">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <circle cx="8.5" cy="8.5" r="1.5"></circle>
                        <polyline points="21 15 16 10 5 21"></polyline>
                    </svg>
                    <h2>Dokumentasi Kegiatan</h2>
                </div>
                
                <div class="form-group">
                    <label for="foto_kegiatan" class="form-label">
                        Upload Foto (Opsional)
                    </label>
                    
                    @if($laporan->foto_kegiatan)
                        <div class="current-image">
                            <label class="current-image-label">Foto Saat Ini:</label>
                            <div class="current-image-wrapper">
                                <img src="{{ asset('storage/' . $laporan->foto_kegiatan) }}" alt="Current Photo">
                                <div class="current-image-overlay">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="11" cy="11" r="8"></circle>
                                        <path d="m21 21-4.35-4.35"></path>
                                    </svg>
                                </div>
                            </div>
                            <span class="current-image-hint">Upload foto baru untuk mengganti foto lama</span>
                        </div>
                    @endif

                    <div class="file-upload-wrapper">
                        <input type="file" 
                               name="foto_kegiatan" 
                               id="foto_kegiatan" 
                               class="file-input" 
                               accept="image/*">
                        <label for="foto_kegiatan" class="file-upload-label">
                            <div class="upload-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="17 8 12 3 7 8"></polyline>
                                    <line x1="12" y1="3" x2="12" y2="15"></line>
                                </svg>
                            </div>
                            <div class="upload-text">
                                <span class="upload-title">Klik untuk upload foto baru</span>
                                <span class="upload-subtitle">atau drag and drop di sini</span>
                            </div>
                            <span class="upload-info">PNG, JPG, JPEG (Max. 2MB)</span>
                        </label>
                        <div id="imagePreview" class="image-preview" style="display: none;">
                            <img id="previewImage" src="" alt="Preview">
                            <button type="button" class="remove-image" onclick="removeImage()">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <line x1="18" y1="6" x2="6" y2="18"></line>
                                    <line x1="6" y1="6" x2="18" y2="18"></line>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <span class="form-hint">Upload foto dokumentasi baru jika ingin mengganti foto lama</span>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="form-actions">
                <a href="{{ route('siswa.laporan.index') }}" class="btn-secondary">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="19" y1="12" x2="5" y2="12"></line>
                        <polyline points="12 19 5 12 12 5"></polyline>
                    </svg>
                    Kembali
                </a>
                <button type="submit" class="btn-primary btn-primary-edit" id="submitBtn">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                        <polyline points="17 21 17 13 7 13 7 21"></polyline>
                        <polyline points="7 3 7 8 15 8"></polyline>
                    </svg>
                    <span id="submitText">Update Laporan</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/laporan-form.js') }}"></script>
@   