@extends('layouts.app')

@section('title', 'Pembimbing PKL')

@section('content')
<link rel="stylesheet" href="{{ asset('css/pembimbing-pkl.css') }}">

<div class="container">
    @if ($guru)
        <!-- Page Header -->
        <div class="page-header">
            <div class="header-icon">
                <i class="fas fa-chalkboard-teacher"></i>
            </div>
            <div class="header-text">
                <h1>Pembimbing PKL </h1>
                <p>Informasi kontak dan detail pembimbing Anda</p>
            </div>
        </div>

        <!-- Teacher Profile Card -->
        <div class="teacher-card">
            <div class="teacher-header">
                <div class="teacher-avatar-section">
                   <div class="teacher-avatar">
                    @if($guru && $guru->foto)
                        <img 
                            src="{{ asset('storage/' . $guru->foto) }}"
                            alt="Foto {{ $guru->nama }}"
                            class="guru-photo"
                            loading="lazy">
                    @elseif($guru)
                        <div class="guru-photo avatar">
                            {{ strtoupper(substr($guru->nama, 0, 1)) }}
                        </div>
                    @else
                        <div class="guru-photo avatar">
                            G
                        </div>
                    @endif
                </div>
            <div class="avatar-badge">
                <i class="fas fa-certificate"></i>
            </div>
        </div>
                <div class="teacher-intro">
                    <h2 class="teacher-name">{{ $guru->nama }}</h2>
                    <p class="teacher-role">
                        <i class="fas fa-id-badge"></i>
                        Guru Pembimbing PKL
                    </p>
                    <div class="teacher-status">
                        <span class="status-badge">
                            <i class="fas fa-circle pulse"></i> Aktif Membimbing
                        </span>
                    </div>
                </div>
            </div>

            <div class="teacher-body">
                <!-- Contact Information -->
                <div class="section-title">
                    <i class="fas fa-address-card"></i>
                    <span>Informasi Kontak</span>
                </div>

                <div class="contact-grid">
                    <div class="contact-item" data-copy="{{ $guru->nip ?? '-' }}">
                        <div class="contact-icon">
                            <i class="fas fa-id-card"></i>
                        </div>
                        <div class="contact-info">
                            <span class="contact-label">NIP</span>
                            <span class="contact-value">{{ $guru->nip ?? '-' }}</span>
                        </div>
                        @if($guru->nip)
                        <button class="btn-copy" title="Salin NIP">
                            <i class="fas fa-copy"></i>
                        </button>
                        @endif
                    </div>

                    @if($guru->email)
                    <div class="contact-item" data-copy="{{ $guru->email }}">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-info">
                            <span class="contact-label">Email</span>
                            <span class="contact-value">{{ $guru->email }}</span>
                        </div>
                        <button class="btn-copy" title="Salin Email">
                            <i class="fas fa-copy"></i>
                        </button>
                    </div>
                    @endif

                    @if($guru->no_telp)
                    <div class="contact-item" data-copy="{{ $guru->no_telp }}">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="contact-info">
                            <span class="contact-label">No. Telepon</span>
                            <span class="contact-value">{{ $guru->no_telp }}</span>
                        </div>
                        <button class="btn-copy" title="Salin Nomor">
                            <i class="fas fa-copy"></i>
                        </button>
                    </div>
                    @endif
                </div>

                <!-- Quick Actions -->
                <div class="section-title">
                    <i class="fas fa-bolt"></i>
                    <span>Aksi Cepat</span>
                </div>

                <div class="action-buttons">
                    @if($guru->email)
                    <a href="mailto:{{ $guru->email }}" class="btn-action btn-primary">
                        <i class="fas fa-envelope"></i>
                        <span>Kirim Email</span>
                    </a>
                    @endif

                    @if($guru->no_telp)
                    <a href="tel:{{ $guru->no_telp }}" class="btn-action btn-success">
                        <i class="fas fa-phone-alt"></i>
                        <span>Telepon</span>
                    </a>
                    @endif

                    @if($guru->no_telp)
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $guru->no_telp) }}" target="_blank" class="btn-action btn-whatsapp">
                        <i class="fab fa-whatsapp"></i>
                        <span>WhatsApp</span>
                    </a>
                    @endif
                </div>

                <!-- Tips Section -->
                <div class="tips-section">
                    <div class="tips-header">
                        <i class="fas fa-lightbulb"></i>
                        <span>Tips Komunikasi dengan Pembimbing</span>
                    </div>
                    <div class="tips-grid">
                        <div class="tip-card">
                            <div class="tip-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <p>Selalu sapa dengan sopan dan gunakan bahasa yang baik</p>
                        </div>
                        <div class="tip-card">
                            <div class="tip-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <p>Hubungi pada jam kerja yang sesuai</p>
                        </div>
                        <div class="tip-card">
                            <div class="tip-icon">
                                <i class="fas fa-comments"></i>
                            </div>
                            <p>Sampaikan pesan dengan jelas dan ringkas</p>
                        </div>
                        <div class="tip-card">
                            <div class="tip-icon">
                                <i class="fas fa-reply"></i>
                            </div>
                            <p>Segera balas pesan dari pembimbing</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info Cards -->
        <div class="info-cards">
            <div class="info-card">
                <div class="info-card-icon">
                    <i class="fas fa-question-circle"></i>
                </div>
                <div class="info-card-content">
                    <h4>Kapan Menghubungi?</h4>
                    <ul>
                        <li>Ketika menghadapi masalah di tempat PKL</li>
                        <li>Untuk konsultasi laporan atau jurnal</li>
                        <li>Saat ada perubahan jadwal penting</li>
                        <li>Untuk meminta bimbingan akademik</li>
                    </ul>
                </div>
            </div>

            <div class="info-card">
                <div class="info-card-icon">
                    <i class="fas fa-tasks"></i>
                </div>
                <div class="info-card-content">
                    <h4>Tugas Pembimbing</h4>
                    <ul>
                        <li>Memantau progress PKL Anda</li>
                        <li>Memberikan bimbingan dan arahan</li>
                        <li>Menilai laporan dan jurnal PKL</li>
                        <li>Menjadi penghubung dengan sekolah</li>
                    </ul>
                </div>
            </div>

            <div class="info-card">
                <div class="info-card-icon">
                    <i class="fas fa-star"></i>
                </div>
                <div class="info-card-content">
                    <h4>Etika Berkomunikasi</h4>
                    <ul>
                        <li>Gunakan bahasa formal dan sopan</li>
                        <li>Perkenalkan diri dengan jelas</li>
                        <li>Hindari menghubungi di luar jam kerja</li>
                        <li>Ucapkan terima kasih setelah bimbingan</li>
                    </ul>
                </div>
            </div>
        </div>

    @else
        <!-- Empty State -->
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-user-slash"></i>
            </div>
            <h2>Belum Ada Pembimbing</h2>
            <p>Guru pembimbing PKL belum ditugaskan untuk Anda. Silakan hubungi administrator atau tunggu pengumuman lebih lanjut.</p>
            <div class="empty-actions">
                <a href="#" class="btn-empty-action" onclick="alert('Silakan hubungi bagian administrasi sekolah'); return false;">
                    <i class="fas fa-phone"></i>
                    Hubungi Admin
                </a>
                <a href="{{ url('/') }}" class="btn-empty-action btn-secondary">
                    <i class="fas fa-home"></i>
                    Kembali ke Dashboard
                </a>
            </div>
        </div>
    @endif
</div>

<script>
    // Pass data to JavaScript
    window.guruData = {
        hasGuru: {{ $guru ? 'true' : 'false' }}
    };
</script>
<script src="{{ asset('js/pembimbing-pkl.js') }}"></script>
@endsection