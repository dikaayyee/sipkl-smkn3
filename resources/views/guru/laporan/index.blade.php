@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/laporan-guru.css') }}">
@endpush

@section('content')
<div class="guru-laporan-container">
    <!-- Success Alert -->
    @if(session('success'))
        <div class="alert-success-custom" id="successAlert">
            <div class="alert-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
            </div>
            <div class="alert-content">
                <h4>Berhasil!</h4>
                <p>{{ session('success') }}</p>
            </div>
            <button class="alert-close" onclick="closeAlert()">×</button>
        </div>
    @endif

    <!-- Header Section -->
    <div class="page-header">
        <div class="header-left">
            <div class="header-icon-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
            </div>
            <div>
                <h1 class="page-title">Laporan Siswa Bimbingan</h1>
                <p class="page-subtitle">Kelola dan validasi laporan dari siswa yang Anda bimbing</p>
            </div>
        </div>
        
        <div class="header-stats">
            <div class="stat-box stat-total">
                <div class="stat-icon">📊</div>
                <div>
                    <div class="stat-value">{{ $laporan->count() }}</div>
                    <div class="stat-label">Total Laporan</div>
                </div>
            </div>
            <div class="stat-box stat-pending">
                <div class="stat-icon">⏳</div>
                <div>
                    <div class="stat-value">{{ $laporan->where('status', 'menunggu')->count() }}</div>
                    <div class="stat-label">Menunggu</div>
                </div>
            </div>
            <div class="stat-box stat-validated">
                <div class="stat-icon">✅</div>
                <div>
                    <div class="stat-value">{{ $laporan->where('status', 'divalidasi')->count() }}</div>
                    <div class="stat-label">Divalidasi</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Search Section -->
    <div class="control-panel">
        <div class="search-wrapper">
            <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"></circle>
                <path d="m21 21-4.35-4.35"></path>
            </svg>
            <input type="text" id="searchInput" class="search-field" placeholder="Cari nama siswa atau kegiatan...">
        </div>
        
        <div class="filter-group">
            <button class="filter-badge active" data-status="all">
                <span class="badge-dot"></span>
                Semua
            </button>
            <button class="filter-badge" data-status="menunggu">
                <span class="badge-dot"></span>
                Menunggu
            </button>
            <button class="filter-badge" data-status="divalidasi">
                <span class="badge-dot"></span>
                Divalidasi
            </button>
            <button class="filter-badge" data-status="ditolak">
                <span class="badge-dot"></span>
                Ditolak
            </button>
        </div>
    </div>

    <!-- Laporan List -->
    <div class="laporan-list" id="laporanGrid">
        @forelse($laporan as $item)
            <div class="laporan-card-horizontal" data-status="{{ $item->status }}">
                <!-- Left Section: Student Info & Photo -->
                <div class="card-left">
                    <div class="student-section">
                        <div class="avatar">{{ substr($item->siswa->nama, 0, 1) }}</div>
                        <div class="student-info">
                            <h3 class="student-name">{{ $item->siswa->nama }}</h3>
                            <p class="student-class">{{ $item->siswa->kelas ?? 'Kelas XI' }}</p>
                        </div>
                    </div>
                    
                    @if($item->foto_kegiatan)
                        <div class="photo-container">
                            <img src="{{ asset('storage/' . $item->foto_kegiatan) }}" 
                                 alt="Dokumentasi" 
                                 class="activity-photo"
                                 data-image-src="{{ asset('storage/' . $item->foto_kegiatan) }}">
                            <div class="photo-overlay">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"></path>
                                </svg>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Middle Section: Details -->
                <div class="card-middle">
                    <div class="detail-grid">
                        <div class="detail-item">
                            <div class="detail-label">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                                Tanggal
                            </div>
                            <div class="detail-value">{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</div>
                        </div>
                        
                        <div class="detail-item">
                            <div class="detail-label">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                                Jam Kerja
                            </div>
                            <div class="detail-value">{{ $item->mulai_pukul }} - {{ $item->selesai_pukul }}</div>
                        </div>
                    </div>

                    <div class="activity-content">
                        <div class="activity-header">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                <line x1="16" y1="17" x2="8" y2="17"></line>
                            </svg>
                            Kegiatan
                        </div>
                        <p class="activity-text">{{ $item->kegiatan }}</p>
                    </div>
                </div>

                <!-- Right Section: Status & Actions -->
                <div class="card-right">
                    <div class="status-badge status-{{ $item->status }}">
                        @if($item->status === 'divalidasi')
                            <span class="status-icon">✓</span>
                            <span class="status-text">Divalidasi</span>
                        @elseif($item->status === 'ditolak')
                            <span class="status-icon">✕</span>
                            <span class="status-text">Ditolak</span>
                        @else
                            <span class="status-icon">⏳</span>
                            <span class="status-text">Menunggu</span>
                        @endif
                    </div>

                    <div class="action-buttons">
                        <form action="{{ route('guru.laporan.validasi', $item->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="status" value="divalidasi">
                            <button type="submit" class="btn-action btn-validate">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                                Validasi
                            </button>
                        </form>

                        <form action="{{ route('guru.laporan.validasi', $item->id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="status" value="ditolak">
                            <button type="submit" class="btn-action btn-reject">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <line x1="18" y1="6" x2="6" y2="18"></line>
                                    <line x1="6" y1="6" x2="18" y2="18"></line>
                                </svg>
                                Tolak
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <div class="empty-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                </div>
                <h3>Belum Ada Laporan</h3>
                <p>Belum ada laporan dari siswa bimbingan Anda saat ini</p>
            </div>
        @endforelse
    </div>
</div>

<!-- Image Modal -->
<div id="imagePreviewModal" class="image-modal" style="display: none;">
    <span class="modal-close-btn">×</span>
    <img class="modal-image-content" id="modalPreviewImage" src="" alt="Preview">
    <div class="modal-caption">Dokumentasi Kegiatan PKL</div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('js/laporan-guru.js') }}"></script>
@endpush