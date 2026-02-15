@extends('layouts.app')

@section('title', 'Siswa Bimbingan')

@section('content')
<link rel="stylesheet" href="{{ asset('css/siswa-bimbingan.css') }}">

<div class="container">
    <!-- Header Section -->
    <div class="page-header">
        <div class="header-content">
            <div class="header-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="header-text">
                <h1>Daftar Siswa Bimbingan</h1>
                <p>Kelola dan pantau siswa yang Anda bimbing</p>
            </div>
        </div>
        <div class="header-stats">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-value">{{ $bimbingan->count() }}</span>
                    <span class="stat-label">Total Siswa</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon active">
                    <i class="fas fa-spinner"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-value">{{ $bimbingan->where('status', 'aktif')->count() }}</span>
                    <span class="stat-label">Aktif</span>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon completed">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-value">{{ $bimbingan->where('status', 'selesai')->count() }}</span>
                    <span class="stat-label">Selesai</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Search Section -->
    <div class="filter-section">
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" id="searchInput" placeholder="Cari nama siswa atau tempat PKL...">
        </div>
        <div class="filter-buttons">
            <button class="filter-btn active" data-filter="all">
                <i class="fas fa-list"></i> Semua
            </button>
            <button class="filter-btn" data-filter="aktif">
                <i class="fas fa-play-circle"></i> Aktif
            </button>
            <button class="filter-btn" data-filter="selesai">
                <i class="fas fa-check-circle"></i> Selesai
            </button>
        </div>
    </div>

    <!-- Table Card -->
    <div class="table-card">
        <div class="table-responsive">
            <table class="data-table" id="bimbinganTable">
                <thead>
                    <tr>
                        <th class="sortable" data-sort="no">
                            <div class="th-content">
                                <span>No</span>
                                <i class="fas fa-sort"></i>
                            </div>
                        </th>
                        <th class="sortable" data-sort="nama">
                            <div class="th-content">
                                <span>Nama Siswa</span>
                                <i class="fas fa-sort"></i>
                            </div>
                        </th>
                        <th class="sortable" data-sort="tempat">
                            <div class="th-content">
                                <span>Tempat PKL</span>
                                <i class="fas fa-sort"></i>
                            </div>
                        </th>
                        <th class="sortable" data-sort="mulai">
                            <div class="th-content">
                                <span>Tanggal Mulai</span>
                                <i class="fas fa-sort"></i>
                            </div>
                        </th>
                        <th class="sortable" data-sort="selesai">
                            <div class="th-content">
                                <span>Tanggal Selesai</span>
                                <i class="fas fa-sort"></i>
                            </div>
                        </th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bimbingan as $index => $item)
                        <tr class="table-row" data-status="{{ $item->status }}">
                            <td>
                                <span class="row-number">{{ $index + 1 }}</span>
                            </td>
                            <td>
                               <div class="student-info">
                                <div class="student-avatar">
                                    @if($item->siswa && $item->siswa->foto)
                                        <img 
                                            src="{{ asset('storage/' . $item->siswa->foto) }}" 
                                            alt="Foto {{ $item->siswa->nama }}"
                                            class="avatar-img"
                                            loading="lazy">
                                    @else
                                        <span class="avatar-text">
                                            {{ strtoupper(substr($item->siswa->nama ?? 'S', 0, 1)) }}
                                        </span>
                                    @endif
                                </div>
                                <div class="student-details">
                                    <span class="student-name">{{ $item->siswa->nama ?? '-' }}</span>
                                    <span class="student-nis">NISN: {{ $item->siswa->nisn ?? '-' }}</span>
                                </div>
                            </div>
                            </td>
                            <td>
                                <div class="tempat-info">
                                    <i class="fas fa-building"></i>
                                    <span>{{ $item->tempat->nama_tempat ?? '-' }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="date-info">
                                    <i class="fas fa-calendar-alt"></i>
                                    <span>{{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d M Y') }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="date-info">
                                    <i class="fas fa-calendar-check"></i>
                                    <span>{{ \Carbon\Carbon::parse($item->tanggal_selesai)->format('d M Y') }}</span>
                                </div>
                            </td>
                            <td>
                                @if($item->status == 'aktif')
                                    <span class="status-badge status-active">
                                        <i class="fas fa-circle"></i> Aktif
                                    </span>
                                @elseif($item->status == 'selesai')
                                    <span class="status-badge status-completed">
                                        <i class="fas fa-check-circle"></i> Selesai
                                    </span>
                                @else
                                    <span class="status-badge status-pending">
                                        <i class="fas fa-clock"></i> {{ ucfirst($item->status) }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr class="empty-row">
                            <td colspan="6">
                                <div class="empty-state">
                                    <div class="empty-icon">
                                        <i class="fas fa-inbox"></i>
                                    </div>
                                    <h3>Belum Ada Data</h3>
                                    <p>Belum ada siswa bimbingan yang terdaftar</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="{{ asset('js/siswa-bimbingan.js') }}"></script>
@endsection