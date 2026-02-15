@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/dashboard/guru.css') }}">

@php
    // Ambil user yang sedang login (guru)
    $userId = Auth::id();
    
    // Ambil data guru dari tabel gurus
    $guru = DB::table('gurus')->where('user_id', $userId)->first();
    
    // Jika tidak ada data guru, gunakan user_id sebagai fallback
    $guruId = $guru ? $guru->id : $userId;
    
    // Ambil siswa yang dibimbing oleh guru ini
    // Relasi: penempatan_pkl.guru_id -> gurus.id (bukan users.id)
    // Jadi kita perlu cari gurus.id dulu dari user_id
    $guruData = DB::table('gurus')->where('user_id', $userId)->first();
    $guruId = $guruData ? $guruData->id : null;
    
    $siswaBimbingan = collect();
    
    if($guruId) {
        $siswaBimbingan = DB::table('penempatan_pkl')
            ->join('siswas', 'penempatan_pkl.siswa_id', '=', 'siswas.id')
            ->join('users', 'siswas.user_id', '=', 'users.id')
            ->leftJoin('tempat_pkls', 'penempatan_pkl.tempat_pkl_id', '=', 'tempat_pkls.id')
            ->where('penempatan_pkl.guru_id', $guruId)
            ->select(
                'siswas.id as siswa_id',
                'siswas.nama',
                'siswas.nisn',
                'siswas.kelas',
                'siswas.jurusan',
                'users.name as nama_user',
                'tempat_pkls.nama_tempat',
                'penempatan_pkl.status',
                'penempatan_pkl.tanggal_mulai',
                'penempatan_pkl.tanggal_selesai'
            )
            ->get();
    }
    
    // Hitung total siswa bimbingan
    $totalSiswaBimbingan = $siswaBimbingan->count();
    
    // Ambil semua siswa_id yang dibimbing
    $siswaIds = $siswaBimbingan->pluck('siswa_id')->toArray();
    
    $totalLaporan = DB::table('laporan_pkl')->where('guru_id', $guruId)->count();

    // Hitung laporan menunggu dari siswa bimbingan
    $laporanMenunggu = 0;
    $laporanDisetujui = 0;
    
    if(count($siswaIds) > 0) {
        $laporanMenunggu = DB::table('laporan_pkl')
            ->whereIn('siswa_id', $siswaIds)
            ->where('status', 'menunggu')
            ->count();
        
        $laporanDisetujui = DB::table('laporan_pkl')
            ->whereIn('siswa_id', $siswaIds)
            ->where('status', 'divalidasi')
            ->count();
    }
    
    // Ambil laporan yang menunggu review (5 terbaru)
    $laporanMenungguReview = [];
    if(count($siswaIds) > 0) {
        $laporanMenungguReview = DB::table('laporan_pkl')
            ->join('siswas', 'laporan_pkl.siswa_id', '=', 'siswas.id')
            ->join('users', 'siswas.user_id', '=', 'users.id')
            ->whereIn('laporan_pkl.siswa_id', $siswaIds)
            ->where('laporan_pkl.status', 'menunggu')
            ->select(
                'laporan_pkl.id',
                'laporan_pkl.kegiatan',
                'laporan_pkl.tanggal',
                'laporan_pkl.created_at',
                'siswas.nama as nama_siswa'
            )
            ->orderBy('laporan_pkl.created_at', 'desc')
            ->limit(5)
            ->get();
    }
@endphp

<div class="dashboard-container">
    <!-- Header Section -->
    <div class="dashboard-header">
        <div>
            <h2 class="dashboard-title">Selamat Datang, {{ Auth::user()->name }} 👋</h2>
            <p class="dashboard-subtitle">Dashboard Pembimbing PKL - Pantau dan kelola bimbingan siswa Anda</p>
        </div>
        <div class="header-actions">
            <button class="btn-refresh" onclick="location.reload()">
                <i class="fas fa-sync-alt"></i> Refresh
            </button>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card card-primary">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-number">{{ $totalSiswaBimbingan }}</h3>
                <p class="stat-label">Siswa Bimbingan</p>
                <div class="stat-change {{ $totalSiswaBimbingan > 0 ? 'positive' : 'neutral' }}">
                    <i class="fas fa-users"></i> Total Bimbingan
                </div>
            </div>
        </div>

        <div class="stat-card card-warning">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-number">{{ $laporanMenunggu }}</h3>
                <p class="stat-label">Laporan Menunggu</p>
                <div class="stat-change {{ $laporanMenunggu > 0 ? 'neutral' : 'positive' }}">
                    <i class="fas fa-exclamation-circle"></i> Perlu Review
                </div>
            </div>
        </div>

        <div class="stat-card card-success">
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-number">{{ $laporanDisetujui }}</h3>
                <p class="stat-label">Laporan Disetujui</p>
                <div class="stat-change {{ $laporanDisetujui > 0 ? 'positive' : 'neutral' }}">
                    <i class="fas fa-check"></i> Total Disetujui
                </div>
            </div>
        </div>
        <div class="stat-card card-primary">
            <div class="stat-icon">
                <i class="fas fa-clipboard-list"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-number">{{ $totalLaporan }}</h3>
                <p class="stat-label">Laporan Dikumpulkan</p>
                <div class="stat-change neutral">
                    <i class="fas fa-file"></i> Total Laporan
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="content-grid-2col">
        <!-- Laporan Menunggu Review -->
        <div class="content-card reports-card">
            <div class="card-header-custom">
                <h3><i class="fas fa-file-alt"></i> Laporan Menunggu Review</h3>
                <a href="{{ route('guru.laporan.index') }}" class="view-all">Lihat Semua</a>
            </div>
            <div class="card-body-custom">
                @if(count($laporanMenungguReview) > 0)
                <div class="reports-list">
                    @foreach($laporanMenungguReview as $laporan)
                    <div class="report-item">
                        <div class="report-avatar">
                            <div class="avatar-placeholder">
                                <i class="fas fa-user"></i>
                            </div>
                        </div>
                        <div class="report-content">
                            <h4 class="report-student">{{ $laporan->nama_siswa }}</h4>
                            <p class="report-title">{{ Str::limit($laporan->kegiatan, 50) }}</p>
                            <p class="report-time">
                                <i class="fas fa-clock"></i>
                                {{ \Carbon\Carbon::parse($laporan->tanggal)->format('d M Y') }} • {{ \Carbon\Carbon::parse($laporan->created_at)->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>Belum ada laporan yang menunggu review</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Siswa Bimbingan Aktif (Preview) -->
        <div class="content-card students-preview-card">
            <div class="card-header-custom">
                <h3><i class="fas fa-user-graduate"></i> Siswa Bimbingan Aktif</h3>
                <a href="{{ route('guru.bimbingan.index') }}" class="view-all">Lihat Semua</a>
            </div>
            <div class="card-body-custom">
                @if(count($siswaBimbingan) > 0)
                <div class="students-preview-list">
                    @foreach($siswaBimbingan->take(5) as $siswa)
                    <div class="student-preview-item">
                        <div class="student-preview-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="student-preview-content">
                            <h4 class="student-preview-name">{{ $siswa->nama }}</h4>
                            <p class="student-preview-company">
                                <i class="fas fa-building"></i>
                                {{ $siswa->nama_tempat ?? 'Belum ditempatkan' }}
                            </p>
                        </div>
                        <div class="student-preview-status">
                            @if($siswa->status == 'aktif')
                                <span class="status-badge status-active">
                                    <i class="fas fa-circle"></i> Aktif
                                </span>
                            @elseif($siswa->status == 'selesai')
                                <span class="status-badge status-success">
                                    <i class="fas fa-check"></i> Selesai
                                </span>
                            @else
                                <span class="status-badge status-pending">
                                    <i class="fas fa-clock"></i> {{ ucfirst($siswa->status) }}
                                </span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="empty-state">
                    <i class="fas fa-user-friends"></i>
                    <p>Belum ada siswa bimbingan</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="quick-actions-section">
        <h3 class="section-title"><i class="fas fa-bolt"></i> Aksi Cepat</h3>
        <div class="quick-actions-grid">
            <a href="{{ route('guru.bimbingan.index') }}" class="quick-action-card">
                <div class="quick-action-icon bg-primary">
                    <i class="fas fa-users"></i>
                </div>
                <div class="quick-action-content">
                    <h4>Lihat Siswa Bimbingan</h4>
                    <p>Kelola dan pantau siswa</p>
                </div>
                <i class="fas fa-arrow-right quick-action-arrow"></i>
            </a>

            <a href="{{ route('guru.laporan.index') }}" class="quick-action-card">
                <div class="quick-action-icon bg-warning">
                    <i class="fas fa-file-alt"></i>
                </div>
                <div class="quick-action-content">
                    <h4>Review Laporan</h4>
                    <p>Validasi laporan siswa</p>
                </div>
                <i class="fas fa-arrow-right quick-action-arrow"></i>
            </a>
        </div>
    </div>
</div>

<script src="{{ asset('js/dashboard/guru.js') }}"></script>
@endsection