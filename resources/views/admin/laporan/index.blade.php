@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/laporan.css') }}">
@endpush

@section('content')
<div class="laporan-container">
    <div class="header-section">
        <div class="header-content">
            <div class="header-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <div>
                <h1 class="header-title">Daftar Laporan PKL</h1>
                <p class="header-subtitle">Kelola dan validasi laporan praktik kerja lapangan siswa</p>
            </div>
        </div>
        <div class="header-stats">
            <div class="stat-card stat-success">
                <div class="stat-icon">✅</div>
                <div class="stat-info">
                    <span class="stat-label">Divalidasi</span>
                    <span class="stat-value">{{ $laporan->where('status', 'divalidasi')->count() }}</span>
                </div>
            </div>
            <div class="stat-card stat-warning">
                <div class="stat-icon">⏳</div>
                <div class="stat-info">
                    <span class="stat-label">Menunggu</span>
                    <span class="stat-value">{{ $laporan->where('status', 'menunggu')->count() }}</span>
                </div>
            </div>
            <div class="stat-card stat-danger">
                <div class="stat-icon">❌</div>
                <div class="stat-info">
                    <span class="stat-label">Ditolak</span>
                    <span class="stat-value">{{ $laporan->where('status', 'ditolak')->count() }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="filter-section">
        <div class="search-box">
            <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"></circle>
                <path d="m21 21-4.35-4.35"></path>
            </svg>
            <input type="text" id="searchInput" class="search-input" placeholder="Cari siswa, guru, atau kegiatan...">
        </div>
        <div class="filter-buttons">
            <button class="filter-btn active" data-filter="all">Semua</button>
            <button class="filter-btn" data-filter="menunggu">Menunggu</button>
            <button class="filter-btn" data-filter="divalidasi">Divalidasi</button>
            <button class="filter-btn" data-filter="ditolak">Ditolak</button>
        </div>
    </div>

    <div class="table-container">
        @forelse($laporan as $item)
            <div class="laporan-card" data-status="{{ $item->status }}">
                <div class="card-header-mobile">
                    <div class="student-info">
                        <div class="student-avatar">{{ substr($item->siswa->nama ?? 'S', 0, 1) }}</div>
                        <div>
                            <h3 class="student-name">{{ $item->siswa->nama ?? '-' }}</h3>
                            <p class="teacher-name">Pembimbing: {{ $item->guru->nama ?? '-' }}</p>
                        </div>
                    </div>
                    <span class="status-badge status-{{ $item->status }}">
                        @if($item->status === 'divalidasi')
                            ✅ Divalidasi
                        @elseif($item->status === 'ditolak')
                            ❌ Ditolak
                        @else
                            ⏳ Menunggu
                        @endif
                    </span>
                </div>

                <div class="card-body">
                    <div class="info-grid">
                        <div class="info-item">
                            <span class="info-label">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                                Tanggal
                            </span>
                            <span class="info-value">{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12 6 12 12 16 14"></polyline>
                                </svg>
                                Waktu
                            </span>
                            <span class="info-value">{{ $item->mulai_pukul }} - {{ $item->selesai_pukul }}</span>
                        </div>
                    </div>

                    <div class="activity-section">
                        <span class="info-label">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                                <line x1="16" y1="13" x2="8" y2="13"></line>
                                <line x1="16" y1="17" x2="8" y2="17"></line>
                                <polyline points="10 9 9 9 8 9"></polyline>
                            </svg>
                            Kegiatan
                        </span>
                        <p class="activity-text">{{ $item->kegiatan }}</p>
                    </div>

                    @if($item->foto_kegiatan)
                        <div class="photo-section">
                            <img src="{{ asset('storage/' . $item->foto_kegiatan) }}" alt="Dokumentasi" class="activity-photo" onclick="openModal('{{ asset('storage/' . $item->foto_kegiatan) }}')">
                        </div>
                    @endif
                </div>

                <div class="card-actions">
                    <form action="{{ route('admin.laporan.validasi', $item->id) }}" method="POST" class="action-form">
                        @csrf
                        <input type="hidden" name="status" value="divalidasi">
                        <button type="submit" class="btn btn-success">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                            Validasi
                        </button>
                    </form>

                    <form action="{{ route('admin.laporan.validasi', $item->id) }}" method="POST" class="action-form">
                        @csrf
                        <input type="hidden" name="status" value="ditolak">
                        <button type="submit" class="btn btn-danger">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="18" y1="6" x2="6" y2="18"></line>
                                <line x1="6" y1="6" x2="18" y2="18"></line>
                            </svg>
                            Tolak
                        </button>
                    </form>

                    <form action="{{ route('admin.laporan.destroy', $item->id) }}" method="POST" class="action-form" onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-secondary">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <polyline points="3 6 5 6 21 6"></polyline>
                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                            </svg>
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <h3>Belum Ada Laporan</h3>
                <p>Belum ada laporan PKL yang tersedia saat ini</p>
            </div>
        @endforelse
    </div>
</div>

<!-- Modal for image preview -->
<div id="imageModal" class="modal">
    <span class="modal-close" onclick="closeModal()">&times;</span>
    <img class="modal-content" id="modalImage">
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/laporan.js') }}"></script>
@endpush