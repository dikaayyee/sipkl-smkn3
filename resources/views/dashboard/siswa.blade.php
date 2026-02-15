@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/dashboard/siswa.css') }}">

@php
    // Ambil user yang sedang login
    $userId = Auth::id();
    
    // Cari data siswa berdasarkan user_id - PERBAIKAN: gunakan 'siswas' bukan 'siswa'
    $siswa = DB::table('siswas')->where('user_id', $userId)->first();
    
    // Jika tidak ada data siswa, gunakan user_id sebagai fallback
    $siswaId = $siswa ? $siswa->id : $userId;
    
    // Ambil data penempatan berdasarkan siswa_id (dari tabel siswas)
    $penempatan = DB::table('penempatan_pkl')->where('siswa_id', $siswaId)->first();
    
    // Hitung statistik laporan berdasarkan siswa_id
    $totalLaporan = DB::table('laporan_pkl')->where('siswa_id', $siswaId)->count();
    $laporanPending = DB::table('laporan_pkl')->where('siswa_id', $siswaId)->where('status', 'menunggu')->count();
    $laporanDisetujui = DB::table('laporan_pkl')->where('siswa_id', $siswaId)->where('status', 'divalidasi')->count();
    
    // Ambil tempat PKL jika ada penempatan
    $tempatPkl = null;
    if($penempatan && isset($penempatan->tempat_pkl_id)) {
        $tempatPkl = DB::table('tempat_pkls')->where('id', $penempatan->tempat_pkl_id)->first();
    }
    
    // Ambil data guru pembimbing
    $guru = null;
    if($penempatan && isset($penempatan->guru_id)) {
        $guru = DB::table('users')->where('id', $penempatan->guru_id)->first();
    }
@endphp

<div class="dashboard-container">
    <!-- Header Section -->
    <div class="dashboard-header">
        <div>
            <h2 class="dashboard-title">Selamat Datang, {{ Auth::user()->name }} 🎓</h2>
            <p class="dashboard-subtitle">Dashboard PKL - Pantau progress dan kelola laporan PKL Anda</p>
        </div>
        <div class="header-actions">
            <button class="btn-refresh" onclick="location.reload()">
                <i class="fas fa-sync-alt"></i> Refresh
            </button>
        </div>
    </div>

    <!-- PKL Status Banner -->
    @if($penempatan && $tempatPkl)
    <div class="pkl-status-banner">
        <div class="banner-icon">
            <i class="fas fa-briefcase"></i>
        </div>
        <div class="banner-content">
            <h3 class="banner-title">Status PKL</h3>
            <p class="banner-company">
                <i class="fas fa-building"></i> {{ $tempatPkl->nama_tempat }}
            </p>
            <p class="banner-period">
                <i class="fas fa-calendar"></i> 
                {{ \Carbon\Carbon::parse($penempatan->tanggal_mulai)->format('d M Y') }} 
                s/d 
                {{ \Carbon\Carbon::parse($penempatan->tanggal_selesai)->format('d M Y') }}
            </p>

            <!-- Info Detail -->
            <div class="info-grid mt-3">
                <div class="info-item">
                    <div class="info-icon">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                    <div class="info-content">
                        <span class="info-label">Durasi PKL</span>
                        <span class="info-value">
                            @php
                                if($penempatan && isset($penempatan->tanggal_mulai) && isset($penempatan->tanggal_selesai)) {
                                    $start = \Carbon\Carbon::parse($penempatan->tanggal_mulai);
                                    $end = \Carbon\Carbon::parse($penempatan->tanggal_selesai);
                                    $duration = $start->diffInDays($end);
                                    echo $duration . ' Hari';
                                } else {
                                    echo '0 Hari';
                                }
                            @endphp
                        </span>
                    </div>
                </div>
            </div>
        </div>
        <div class="banner-status">
            @if($penempatan->status == 'aktif')
                <div class="status-badge status-active">
                    <i class="fas fa-check-circle"></i> Aktif
                </div>
            @elseif($penempatan->status == 'selesai')
                <div class="status-badge status-success">
                    <i class="fas fa-check-double"></i> Selesai
                </div>
            @else
                <div class="status-badge status-pending">
                    <i class="fas fa-clock"></i> {{ ucfirst($penempatan->status) }}
                </div>
            @endif
        </div>
    </div>
    @else
    <div class="pkl-status-banner">
        <div class="banner-icon">
            <i class="fas fa-briefcase"></i>
        </div>
        <div class="banner-content">
            <h3 class="banner-title">Status PKL Anda</h3>
            <p class="banner-company">
                <i class="fas fa-exclamation-circle"></i> 
                Belum ada penempatan
            </p>
            <p class="banner-period">
                <i class="fas fa-clock"></i> 
                Menunggu penempatan PKL dari sekolah
            </p>
        </div>
        <div class="banner-status">
            <div class="status-badge status-pending">
                <i class="fas fa-clock"></i> Belum Aktif
            </div>
        </div>
    </div>
    @endif

    <!-- Statistics Cards -->
    <div class="stats-grid">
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

        <div class="stat-card card-warning">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-number">{{ $laporanPending }}</h3>
                <p class="stat-label">Menunggu Approval</p>
                <div class="stat-change neutral">
                    <i class="fas fa-hourglass-half"></i> Dalam Review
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
                <div class="stat-change positive">
                    <i class="fas fa-thumbs-up"></i> Tervalidasi
                </div>
            </div>
        </div>
        
        <div class="stat-card card-info">
            <div class="stat-icon">
                <i class="fas fa-calendar-check"></i>
            </div>
            <div class="stat-content">
                @php
                    $laporanDisetujui = DB::table('laporan_pkl')->where('siswa_id', $siswaId)->where('status', 'divalidasi')->count();
                @endphp
                <h3 class="stat-number">{{ $laporanDisetujui }}</h3>
                <p class="stat-label">Laporan Disetujui</p>
                <div class="stat-change positive">
                    <i class="fas fa-thumbs-up"></i> Tervalidasi
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="content-grid">
        <!-- Progress PKL -->
        <div class="content-card progress-card">
            <div class="card-header-custom">
                <h3><i class="fas fa-chart-line"></i> Progress PKL</h3>
            </div>
            <div class="card-body-custom">
                <div class="progress-stats">
                    @php
                        $totalHari = 0;
                        $sisaHari = 0;
                        $persenProgress = 0;
                        $hariSelesai = 0;
                        
                        if($penempatan && $penempatan->tanggal_mulai && $penempatan->tanggal_selesai) {
                            $mulai = \Carbon\Carbon::parse($penempatan->tanggal_mulai);
                            $selesai = \Carbon\Carbon::parse($penempatan->tanggal_selesai);
                            $sekarang = \Carbon\Carbon::now();
                            
                            $totalHari = $mulai->diffInDays($selesai);
                            
                            if($sekarang->lessThan($mulai)) {
                                $sisaHari = $totalHari;
                            } elseif($sekarang->greaterThan($selesai)) {
                                $sisaHari = 0;
                                $persenProgress = 100;
                                $hariSelesai = $totalHari;
                            } else {
                                $hariSelesai = $mulai->diffInDays($sekarang);
                                $sisaHari = $sekarang->diffInDays($selesai);
                                $persenProgress = $totalHari > 0 ? round(($hariSelesai / $totalHari) * 100) : 0;
                            }
                        }
                        
                        $targetLaporan = $totalHari > 0 ? ceil($totalHari / 7) : 0;
                    @endphp
                    <div class="progress-circle">
                        <svg viewBox="0 0 36 36" class="circular-chart">
                            <path class="circle-bg"
                                d="M18 2.0845
                                a 15.9155 15.9155 0 0 1 0 31.831
                                a 15.9155 15.9155 0 0 1 0 -31.831"
                            />
                            <path class="circle"
                                stroke-dasharray="{{ $persenProgress }}, 100"
                                d="M18 2.0845
                                a 15.9155 15.9155 0 0 1 0 31.831
                                a 15.9155 15.9155 0 0 1 0 -31.831"
                            />
                            <text x="18" y="20.35" class="percentage">{{ $persenProgress }}%</text>
                        </svg>
                    </div>
                    <div class="progress-details">
                        <div class="progress-item">
                            <i class="fas fa-check-circle text-success"></i>
                            <div>
                                <p class="progress-label">Hari Selesai</p>
                                <p class="progress-value">{{ number_format($hariSelesai, 0) }} dari {{ number_format($totalHari, 0) }} hari</p>
                            </div>
                        </div>
                        <div class="progress-item">
                            <i class="fas fa-clock text-warning"></i>
                            <div>
                                <p class="progress-label">Sisa Waktu</p>
                                <p class="progress-value">{{ $sisaHari > 0 ? number_format($sisaHari, 0).' hari lagi' : ($hariSelesai > 0 ? 'Selesai' : 'Belum dimulai') }}</p>
                            </div>
                        </div>
                        <div class="progress-item">
                            <i class="fas fa-file-alt text-info"></i>
                            <div>
                                <p class="progress-label">Target Laporan</p>
                                <p class="progress-value">{{ $totalLaporan }} / {{ $targetLaporan }} laporan</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="content-card actions-card">
            <div class="card-header-custom">
                <h3><i class="fas fa-bolt"></i> Aksi Cepat</h3>
            </div>
            <div class="card-body-custom">
                <div class="quick-actions">
                    <a href="{{ route('siswa.laporan.create') }}" class="action-button action-link">
                        <div class="action-icon bg-primary">
                            <i class="fas fa-plus"></i>
                        </div>
                        <div class="action-text">
                            <h4>Upload Laporan</h4>
                            <p>Tambah laporan minggu ini</p>
                        </div>
                    </a>
                    
                    <a href="{{ route('siswa.laporan.index') }}" class="action-button action-link">
                        <div class="action-icon bg-success">
                            <i class="fas fa-eye"></i>
                        </div>
                        <div class="action-text">
                            <h4>Lihat Laporan</h4>
                            <p>Cek semua laporan Anda</p>
                        </div>
                    </a>
                    
                    <a href="{{ route('siswa.tempatpkl') }}" class="action-button action-link">
                        <div class="action-icon bg-warning">
                            <i class="fas fa-building"></i>
                        </div>
                        <div class="action-text">
                            <h4>Info Tempat PKL</h4>
                            <p>Detail lokasi PKL</p>
                        </div>
                    </a>
                    
                    <a href="{{ route('siswa.pembimbing.index') }}" class="action-button action-link">
                        <div class="action-icon bg-info">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div class="action-text">
                            <h4>Hubungi Pembimbing</h4>
                            <p>Chat dengan guru pembimbing</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Tata Tertib Section -->
    <div class="reports-section">
        <div class="content-card">
            <div class="card-header-custom">
                <h3><i class="fas fa-clipboard-check"></i> Tata Tertib PKL</h3>
            </div>
            <div class="card-body-custom">
                <div class="tata-tertib-content">
                    <h4 class="section-title"><i class="fas fa-check-double"></i> Siswa Diwajibkan:</h4>
                    <ol class="rules-list">
                        <li>Mematuhi segala peraturan yang berlaku dalam perusahaan atau tempat melaksanakan Program Kerja Lapangan</li>
                        <li>Berada ditempat praktek 15 menit sebelum praktek dimulai</li>
                        <li>Berlaku sopan, jujur, bertanggung jawab, berinisiatif, kreatif terhadap tugas-tugas yang diberikan dalam praktek/bekerja</li>
                        <li>Mengenakan pakaian praktek/pakaian kerja, tidak dibenarkan memakai pakaian bebas</li>
                        <li>Memberi salam pada waktu datang dan memohon diri pada waktu akan pulang</li>
                        <li>Memberitahukan kepada pimpinan/pembimbing lapangan jika berhalangan hadir atau bermaksud untuk meninggalkan tempat praktek</li>
                        <li>Membicarakan dengan segera kepada Pembimbing Lapangan, ketua kelompok atau petugas yang ditunjuk apabila mengalami kesulitan</li>
                        <li>Mentaati peraturan dalam penggunaan peralatan dan bahan yang akan dipakai dalam praktek/bekerja</li>
                        <li>Melaporkan dengan segera kepada yang berwenang bila terjadi kerusakan/salah dalam pelaksanaan praktek/bekerja</li>
                        <li>Membersihkan dan mengatur kembali peralatan dengan rapi seperti semula setelah melakukan praktek</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Info Cards -->
    <div class="info-grid">
        <!-- Siswa Dilarang -->
        <div class="content-card">
            <div class="card-header-custom">
                <h3><i class="fas fa-ban"></i> Siswa Dilarang</h3>
            </div>
            <div class="card-body-custom">
                <div class="prohibition-list">
                    <div class="prohibition-item">
                        <i class="fas fa-smoking-ban"></i>
                        <span>Merokok ditempat praktek</span>
                    </div>
                    <div class="prohibition-item">
                        <i class="fas fa-user-times"></i>
                        <span>Menerima tamu pribadi sewaktu melaksanakan praktek</span>
                    </div>
                    <div class="prohibition-item">
                        <i class="fas fa-phone-slash"></i>
                        <span>Mempergunakan pesawat telepon perusahaan/Industri</span>
                    </div>
                    <div class="prohibition-item">
                        <i class="fas fa-mobile-alt"></i>
                        <span>Mempergunakan HP pada saat praktek, disimpan di loker</span>
                    </div>
                    <div class="prohibition-item">
                        <i class="fas fa-tools"></i>
                        <span>Mempergunakan peralatan perusahan/Industri tanpa izin pembimbing</span>
                    </div>
                    <div class="prohibition-item">
                        <i class="fas fa-exchange-alt"></i>
                        <span>Pindah tempat kegiatan praktek kecuali atas perintah yang berwenang</span>
                    </div>
                    <div class="prohibition-item">
                        <i class="fas fa-female"></i>
                        <span>Khusus siswa perempuan: dilarang memakai rok mini, perhiasan menyolok, atau tata rias berlebihan</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sanksi-Sanksi -->
        <div class="content-card">
            <div class="card-header-custom">
                <h3><i class="fas fa-exclamation-triangle"></i> Sanksi-Sanksi</h3>
            </div>
            <div class="card-body-custom">
                <div class="sanctions-list">
                    <div class="sanction-item sanction-warning">
                        <div class="sanction-icon">
                            <i class="fas fa-exclamation-circle"></i>
                        </div>
                        <div class="sanction-content">
                            <h5>Tingkat 1</h5>
                            <p>Peringatan secara lisan</p>
                        </div>
                    </div>
                    <div class="sanction-item sanction-serious">
                        <div class="sanction-icon">
                            <i class="fas fa-file-contract"></i>
                        </div>
                        <div class="sanction-content">
                            <h5>Tingkat 2</h5>
                            <p>Peringatan secara tertulis</p>
                        </div>
                    </div>
                    <div class="sanction-item sanction-severe">
                        <div class="sanction-icon">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <div class="sanction-content">
                            <h5>Tingkat 3</h5>
                            <p>PKL dinyatakan tidak lulus, tidak bisa mengikuti ujian sekolah dan Ujian Nasional, dikeluarkan dari sekolah</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/dashboard/siswa.js') }}"></script>
@endsection