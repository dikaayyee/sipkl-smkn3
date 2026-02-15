@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/laporan-siswa.css') }}">
@endpush

@section('content')
<div class="siswa-laporan-container">
    <!-- Header Section -->
    <div class="page-header">
        <div class="header-content">
            <div class="header-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <div>
                <h1 class="page-title">Laporan PKL</h1>
                <p class="page-subtitle">Kelola dan pantau laporan praktik kerja lapangan Anda</p>
            </div>
        </div>

        <div class="header-actions">
            <a href="{{ route('siswa.laporan.create') }}" class="btn-add-report">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="16"></line>
                    <line x1="8" y1="12" x2="16" y2="12"></line>
                </svg>
                Tambah Laporan Baru
            </a>
        </div>
    </div>

    <!-- Stats Section -->
    <div class="stats-grid">
        <div class="stat-card stat-total">
            <div class="stat-icon">📊</div>
            <div class="stat-info">
                <div class="stat-value">{{ $laporan->count() }}</div>
                <div class="stat-label">Total Laporan</div>
            </div>
        </div>
        <div class="stat-card stat-pending">
            <div class="stat-icon">⏳</div>
            <div class="stat-info">
                <div class="stat-value">{{ $laporan->where('status', 'menunggu')->count() }}</div>
                <div class="stat-label">Menunggu Validasi</div>
            </div>
        </div>
        <div class="stat-card stat-approved">
            <div class="stat-icon">✅</div>
            <div class="stat-info">
                <div class="stat-value">{{ $laporan->where('status', 'divalidasi')->count() }}</div>
                <div class="stat-label">Divalidasi</div>
            </div>
        </div>
        <div class="stat-card stat-rejected">
            <div class="stat-icon">❌</div>
            <div class="stat-info">
                <div class="stat-value">{{ $laporan->where('status', 'ditolak')->count() }}</div>
                <div class="stat-label">Ditolak</div>
            </div>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="control-panel">
        <div class="search-wrapper">
            <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"></circle>
                <path d="m21 21-4.35-4.35"></path>
            </svg>
            <input type="text" id="searchInput" class="search-field" placeholder="Cari kegiatan atau tanggal...">
        </div>
        
        <div class="filter-group">
            <button class="filter-btn active" data-status="all">Semua</button>
            <button class="filter-btn" data-status="menunggu">Menunggu</button>
            <button class="filter-btn" data-status="divalidasi">Divalidasi</button>
            <button class="filter-btn" data-status="ditolak">Ditolak</button>
        </div>
    </div>

    <!-- Laporan List - Horizontal Cards -->
    <div class="laporan-list" id="laporanList">
        @forelse($laporan as $item)
            <div class="laporan-card-horizontal" data-status="{{ $item->status }}">
                <!-- Left Section: Date & Photo -->
                <div class="card-left">
                    <div class="date-section">
                        <div class="date-badge">
                            <div class="date-day">{{ \Carbon\Carbon::parse($item->tanggal)->format('d') }}</div>
                            <div class="date-month">{{ \Carbon\Carbon::parse($item->tanggal)->format('M') }}</div>
                            <div class="date-year">{{ \Carbon\Carbon::parse($item->tanggal)->format('Y') }}</div>
                        </div>
                        <div class="time-info">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            <div>
                                <div class="time-label">Jam Kerja</div>
                                <div class="time-value">{{ $item->mulai_pukul }} - {{ $item->selesai_pukul }}</div>
                            </div>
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

                <!-- Middle Section: Activity Details -->
                <div class="card-middle">
                    <div class="activity-header">
                        <h3>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                <line x1="16" y1="17" x2="8" y2="17"></line>
                            </svg>
                            Deskripsi Kegiatan
                        </h3>
                    </div>
                    <div class="activity-content">
                        <p class="activity-text">{{ $item->kegiatan }}</p>
                    </div>
                </div>

                <!-- Right Section: Status & Actions -->
                <div class="card-right">
                    <div class="status-section">
                        <div class="status-label">Status Laporan</div>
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
                    </div>

                    <div class="action-buttons">
                        <a href="{{ route('siswa.laporan.edit', $item->id) }}" class="btn-action btn-edit">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                            </svg>
                            Edit
                        </a>
                        <form action="{{ route('siswa.laporan.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-action btn-delete">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="3 6 5 6 21 6"></polyline>
                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                    <line x1="10" y1="11" x2="10" y2="17"></line>
                                    <line x1="14" y1="11" x2="14" y2="17"></line>
                                </svg>
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <div class="empty-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <h3>Belum Ada Laporan</h3>
                <p>Mulai buat laporan PKL pertama Anda dengan klik tombol "Tambah Laporan Baru"</p>
                <a href="{{ route('siswa.laporan.create') }}" class="btn-start">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="16"></line>
                        <line x1="8" y1="12" x2="16" y2="12"></line>
                    </svg>
                    Buat Laporan
                </a>
            </div>
        @endforelse
    </div>
</div>

<!-- Image Modal -->
<div id="imagePreviewModal" class="image-modal" style="display: none;">
    <span class="modal-close">×</span>
    <img class="modal-content" id="modalImage" src="" alt="Preview">
    <div class="modal-caption">Dokumentasi Kegiatan PKL</div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('js/laporan-siswa.js') }}"></script>
@endpush