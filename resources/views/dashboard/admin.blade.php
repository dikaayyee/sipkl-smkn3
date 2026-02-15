@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/dashboard/admin.css') }}">

<div class="dashboard-wrapper">
    <!-- Overlay for mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="dashboard-container">
        <!-- Header Section -->
        <div class="dashboard-header">
            <div>
                <h2 class="dashboard-title">Selamat Datang, Administrator 👋</h2>
                <p class="dashboard-subtitle">Kelola sistem informasi PKL SMKN 3 Samarinda dengan mudah dan efisien</p>
            </div>
            <div class="header-actions">
                <button class="btn-refresh" onclick="location.reload()">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <!-- Card 1: Guru -->
            <div class="stat-card card-primary">
                <div class="stat-icon">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
                <div class="stat-content">
                    <h3 class="stat-number">{{ \App\Models\User::where('role', 'guru')->count() }}</h3>
                    <p class="stat-label">Total Guru</p>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i> Aktif
                    </div>
                </div>
            </div>

            <!-- Card 2: Siswa -->
            <div class="stat-card card-success">
                <div class="stat-icon">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <div class="stat-content">
                    <h3 class="stat-number">{{ \App\Models\User::where('role', 'siswa')->count() }}</h3>
                    <p class="stat-label">Total Siswa</p>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i> Terdaftar
                    </div>
                </div>
            </div>

            <!-- Card 3: Tempat PKL -->
            <div class="stat-card card-warning">
                <div class="stat-icon">
                    <i class="fas fa-building"></i>
                </div>
                <div class="stat-content">
                    <h3 class="stat-number">{{ \App\Models\TempatPkl::count() }}</h3>
                    <p class="stat-label">Tempat PKL</p>
                    <div class="stat-change positive">
                        <i class="fas fa-check-circle"></i> Tersedia
                    </div>
                </div>
            </div>

            <!-- Card 4: Laporan -->
            <div class="stat-card card-info">
                <div class="stat-icon">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="stat-content">
                    <h3 class="stat-number">{{ \App\Models\LaporanPkl::count() }}</h3>
                    <p class="stat-label">Laporan PKL</p>
                    <div class="stat-change neutral">
                        <i class="fas fa-clock"></i> Tersedia
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="content-grid">
            <!-- Quick Actions -->
            <div class="content-card quick-actions-card">
                <div class="card-header-custom">
                    <h3><i class="fas fa-bolt"></i> Aksi Cepat</h3>
                </div>
                <div class="card-body-custom">
                    <div class="quick-actions-grid">
                        <a href="{{ route('siswa.index') }}" class="quick-action-btn">
                            <div class="qa-icon bg-primary">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <span>Tambah Siswa</span>
                        </a>
                        <a href="{{ route('guru.index') }}" class="quick-action-btn">
                            <div class="qa-icon bg-success">
                                <i class="fas fa-chalkboard-teacher"></i>
                            </div>
                            <span>Tambah Guru</span>
                        </a>
                        <a href="{{ route('tempat.index') }}" class="quick-action-btn">
                            <div class="qa-icon bg-warning">
                                <i class="fas fa-building"></i>
                            </div>
                            <span>Tambah Tempat</span>
                        </a>
                        <a href="{{ route('admin.laporan.index') }}" class="quick-action-btn">
                            <div class="qa-icon bg-info">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <span>Lihat Laporan</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Calendar Widget -->
            <div class="content-card calendar-card">
                <div class="card-header-custom">
                    <h3><i class="fas fa-calendar-alt"></i> Kalender</h3>
                </div>
                <div class="card-body-custom">
                    <div class="calendar-widget">
                        <div class="calendar-header">
                            <button class="calendar-nav" id="prevMonth"><i class="fas fa-chevron-left"></i></button>
                            <h4 id="currentMonth"></h4>
                            <button class="calendar-nav" id="nextMonth"><i class="fas fa-chevron-right"></i></button>
                        </div>
                        <div class="calendar-days">
                            <div class="day-name">Min</div>
                            <div class="day-name">Sen</div>
                            <div class="day-name">Sel</div>
                            <div class="day-name">Rab</div>
                            <div class="day-name">Kam</div>
                            <div class="day-name">Jum</div>
                            <div class="day-name">Sab</div>
                        </div>
                        <div class="calendar-grid" id="calendarGrid"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Progress Overview -->
        @php
            $totalSiswa = \App\Models\User::where('role', 'siswa')->count();
            $siswaDitempatkan = \App\Models\PenempatanPkl::distinct('siswa_id')->count('siswa_id');
            $persentasePenempatan = $totalSiswa > 0 ? round(($siswaDitempatkan / $totalSiswa) * 100, 1) : 0;
            
            $totalLaporan = \App\Models\LaporanPkl::count();
            $laporanSelesai = \App\Models\LaporanPkl::where('status', 'divalidasi')->count();
            $persentaseLaporan = $totalLaporan > 0 ? round(($laporanSelesai / $totalLaporan) * 100, 1) : 0;
        @endphp
        
        <div class="progress-section">
            <div class="content-card">
                <div class="card-header-custom">
                    <h3><i class="fas fa-chart-line"></i> Ringkasan PKL</h3>
                </div>
                <div class="card-body-custom">
                    <div class="progress-grid">
                        <div class="progress-item">
                            <div class="progress-info">
                                <span class="progress-label">Siswa Sudah Ditempatkan ({{ $siswaDitempatkan }}/{{ $totalSiswa }})</span>
                                <span class="progress-value">{{ $persentasePenempatan }}%</span>
                            </div>
                            <div class="progress-bar-container">
                                <div class="progress-bar-fill" style="width: {{ $persentasePenempatan }}%; background: #4299e1;"></div>
                            </div>
                        </div>
                        <div class="progress-item">
                            <div class="progress-info">
                                <span class="progress-label">Laporan Selesai ({{ $laporanSelesai }}/{{ $totalLaporan }})</span>
                                <span class="progress-value">{{ $persentaseLaporan }}%</span>
                            </div>
                            <div class="progress-bar-container">
                                <div class="progress-bar-fill" style="width: {{ $persentaseLaporan }}%; background: #48bb78;"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/dashboard/admin.js') }}"></script>
@endsection