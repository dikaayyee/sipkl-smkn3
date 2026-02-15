@extends('layouts.app')

@section('title', 'Tempat PKL Saya')

@section('content')
<link rel="stylesheet" href="{{ asset('css/tempat-pkl-siswa.css') }}">

<div class="container">
    @if ($penempatan)
        <!-- Page Header -->
        <div class="page-header">
            <div class="header-icon">
                <i class="fas fa-map-marker-alt"></i>
            </div>
            <div class="header-text">
                <h1>Informasi Tempat PKL</h1>
                <p>Detail lengkap mengenai penempatan PKL Anda</p>
            </div>
        </div>

        <!-- Main Info Card -->
        <div class="main-card">
            <div class="card-header-custom">
                <div class="company-logo">
                    <i class="fas fa-building"></i>
                </div>
                <div class="company-info">
                    <h2 class="company-name">{{ $penempatan->tempat->nama_tempat }}</h2>
                    <div class="status-badge">
                        @if($penempatan->status == 'aktif')
                            <span class="badge-active">
                                <i class="fas fa-circle pulse"></i> Sedang Berlangsung
                            </span>
                        @elseif($penempatan->status == 'selesai')
                            <span class="badge-completed">
                                <i class="fas fa-check-circle"></i> Selesai
                            </span>
                        @else
                            <span class="badge-pending">
                                <i class="fas fa-clock"></i> Menunggu
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card-body-custom">
                <!-- Info Grid -->
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="info-content">
                            <span class="info-label">Alamat Tempat PKL</span>
                            <span class="info-value">{{ $penempatan->tempat->alamat }}</span>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <div class="info-content">
                            <span class="info-label">Pembimbing Sekolah</span>
                            <span class="info-value">{{ $penempatan->guru->nama ?? '-' }}</span>
                        </div>
                    </div>

                    @if($penempatan->tempat->kontak)
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="info-content">
                            <span class="info-label">Kontak</span>
                            <span class="info-value">{{ $penempatan->tempat->kontak }}</span>
                        </div>
                    </div>
                    @endif

                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div class="info-content">
                            <span class="info-label">Tanggal Mulai</span>
                            <span class="info-value">{{ \Carbon\Carbon::parse($penempatan->tanggal_mulai)->format('d F Y') }}</span>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="info-content">
                            <span class="info-label">Tanggal Selesai</span>
                            <span class="info-value">{{ \Carbon\Carbon::parse($penempatan->tanggal_selesai)->format('d F Y') }}</span>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-hourglass-half"></i>
                        </div>
                        <div class="info-content">
                            <span class="info-label">Durasi PKL</span>
                            <span class="info-value">
                                @php
                                    $start = \Carbon\Carbon::parse($penempatan->tanggal_mulai);
                                    $end = \Carbon\Carbon::parse($penempatan->tanggal_selesai);
                                    $duration = $start->diffInDays($end);
                                @endphp
                                {{ $duration }} Hari
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Progress Section (jika aktif) -->
                @if($penempatan->status == 'aktif')
                <div class="progress-section">
                    <div class="progress-header">
                        <span class="progress-title">Progress PKL</span>
                        <span class="progress-percentage" id="progressPercent">0%</span>
                    </div>
                    <div class="progress-bar-container">
                        <div class="progress-bar-fill" id="progressBar"></div>
                    </div>
                    <div class="progress-info">
                        <span id="daysElapsed">0 hari</span>
                        <span id="daysRemaining">0 hari tersisa</span>
                    </div>
                </div>
                @endif

                <!-- Timeline -->
                <div class="timeline-section">
                    <h3 class="timeline-title">
                        <i class="fas fa-history"></i> Timeline PKL
                    </h3>
                    <div class="timeline">
                        <div class="timeline-item {{ \Carbon\Carbon::now()->gte(\Carbon\Carbon::parse($penempatan->tanggal_mulai)) ? 'completed' : '' }}">
                            <div class="timeline-marker">
                                <i class="fas fa-play"></i>
                            </div>
                            <div class="timeline-content">
                                <span class="timeline-label">Mulai PKL</span>
                                <span class="timeline-date">{{ \Carbon\Carbon::parse($penempatan->tanggal_mulai)->format('d M Y') }}</span>
                            </div>
                        </div>

                        @if($penempatan->status == 'aktif')
                        <div class="timeline-item active">
                            <div class="timeline-marker">
                                <i class="fas fa-spinner fa-spin"></i>
                            </div>
                            <div class="timeline-content">
                                <span class="timeline-label">Sedang Berlangsung</span>
                                <span class="timeline-date">Hari ini</span>
                            </div>
                        </div>
                        @endif

                        <div class="timeline-item {{ $penempatan->status == 'selesai' ? 'completed' : '' }}">
                            <div class="timeline-marker">
                                <i class="fas fa-flag-checkered"></i>
                            </div>
                            <div class="timeline-content">
                                <span class="timeline-label">Selesai PKL</span>
                                <span class="timeline-date">{{ \Carbon\Carbon::parse($penempatan->tanggal_selesai)->format('d M Y') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="action-buttons">
                    @if($penempatan->tempat->kontak)
                    <a href="tel:{{ $penempatan->tempat->kontak }}" class="btn-action btn-primary">
                        <i class="fas fa-phone"></i>
                        Hubungi Tempat PKL
                    </a>
                    @endif
                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($penempatan->tempat->alamat) }}" target="_blank" class="btn-action btn-secondary">
                        <i class="fas fa-map-marked-alt"></i>
                        Lihat di Maps
                    </a>
                </div>
            </div>
        </div>

        <!-- Additional Info Cards -->
        <div class="info-cards-grid">
            <div class="info-card">
                <div class="info-card-icon">
                    <i class="fas fa-clipboard-check"></i>
                </div>
                <div class="info-card-content">
                    <h4>Catatan Penting</h4>
                    <p>Pastikan untuk selalu hadir tepat waktu dan mengikuti semua peraturan yang berlaku di tempat PKL.</p>
                </div>
            </div>

            <div class="info-card">
                <div class="info-card-icon">
                    <i class="fas fa-book"></i>
                </div>
                <div class="info-card-content">
                    <h4>Jurnal PKL</h4>
                    <p>Jangan lupa untuk mengisi jurnal PKL setiap hari sebagai dokumentasi kegiatan Anda.</p>
                </div>
            </div>

            <div class="info-card">
                <div class="info-card-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <div class="info-card-content">
                    <h4>Butuh Bantuan?</h4>
                    <p>Hubungi pembimbing Anda jika ada kendala atau pertanyaan selama pelaksanaan PKL.</p>
                </div>
            </div>
        </div>

    @else
        <!-- Empty State -->
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-map-marked-alt"></i>
            </div>
            <h2>Belum Ada Penempatan PKL</h2>
            <p>Anda belum memiliki penempatan PKL yang terdaftar. Silakan hubungi administrator atau guru pembimbing untuk informasi lebih lanjut.</p>
            <div class="empty-actions">
                <a href="#" class="btn-empty-action" onclick="alert('Silakan hubungi guru pembimbing Anda'); return false;">
                    <i class="fas fa-envelope"></i>
                    Hubungi Pembimbing
                </a>
            </div>
        </div>
    @endif
</div>

<script>
    // Pass data to JavaScript
    window.pklData = {
        hasPlacement: {{ $penempatan ? 'true' : 'false' }},
        @if($penempatan)
        tanggalMulai: '{{ $penempatan->tanggal_mulai }}',
        tanggalSelesai: '{{ $penempatan->tanggal_selesai }}',
        status: '{{ $penempatan->status }}'
        @endif
    };
</script>
<script src="{{ asset('js/tempat-pkl-siswa.js') }}"></script>
@endsection