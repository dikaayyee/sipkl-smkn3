@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/guru.css') }}">
<div class="guru-container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="header-content">
            <h1 class="page-title">
                <i class="fas fa-chalkboard-teacher"></i>
                Daftar Guru
            </h1>
            <p class="page-subtitle">Kelola data guru sekolah</p>
        </div>
        <a href="{{ route('guru.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i>
            Tambah Guru
        </a>
        <a href="{{ route('admin.template.guru') }}" class="btn btn-success">
            <i class="fas fa-download"></i>
            Download Template
        </a>

        <button type="button" 
                class="btn btn-warning" 
                data-bs-toggle="modal" 
                data-bs-target="#importGuruModal">
            <i class="fas fa-file-excel"></i>
            Import Excel
        </button>
    </div>

    <!-- Success Alert -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i>
        <span>{{ session('success') }}</span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <!-- Import Result Alerts -->
    @if(session('import_success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i>
        <span><strong>✅ Berhasil!</strong> {{ session('import_success') }} data guru berhasil diimport</span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if(session('import_failed') && session('import_failed') > 0)
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle"></i>
        <span><strong>❌ Gagal!</strong> {{ session('import_failed') }} data gagal diimport</span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if(session('import_errors'))
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-triangle"></i>
        <div>
            <strong>⚠️ Detail Error:</strong>
            <ul class="mb-0 mt-2">
                @foreach(session('import_errors') as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if(session('import_empty'))
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <i class="fas fa-file-excel"></i>
        <span><strong>📄 File Kosong!</strong> {{ session('import_empty') }}</span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <!-- Search & Filter Section -->
    <div class="search-filter-section">
        <div class="search-box">
            <i class="fas fa-search search-icon"></i>
            <input type="text" 
                   id="searchInput" 
                   class="search-input" 
                   placeholder="Cari guru berdasarkan nama, NIP, email, atau no telepon...">
            <button class="search-clear" id="clearSearch" style="display: none;">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="filter-actions">
            <div class="results-info">
                <span class="results-count">
                    <i class="fas fa-users"></i>
                    Menampilkan <strong id="showingCount">{{ $gurus->count() }}</strong> dari <strong id="totalCount">{{ $gurus->count() }}</strong> guru
                </span>
            </div>
        </div>
    </div>

    <!-- Table Container -->
    <div class="table-container">
        <!-- Table Stats -->
        <div class="table-header">
            <div class="table-stats">
                <div class="stat-item">
                    <i class="fas fa-list"></i>
                    <span>Total: <strong>{{ $gurus->count() }}</strong></span>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="data-table" id="guruTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama</th>
                        <th>NIP</th>
                        <th>Email</th>
                        <th>No Telp</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    @forelse($gurus as $index => $guru)
                    <tr class="table-row" data-index="{{ $index + 1 }}">
                        <td class="row-number">{{ $index + 1 }}</td>

                        {{-- FOTO --}}
                        <td class="text-center">
                            @if($guru->foto)
                                <img src="{{ asset('storage/' . $guru->foto) }}"
                                    alt="Foto {{ $guru->nama }}"
                                    class="guru-photo"
                                    loading="lazy">
                            @else
                                <div class="guru-photo avatar">
                                    {{ strtoupper(substr($guru->nama, 0, 1)) }}
                                </div>
                            @endif
                        </td>

                        {{-- NAMA --}}
                        <td>
                            <div class="user-info">
                                <span class="user-name">{{ $guru->nama }}</span>
                            </div>
                        </td>

                        <td class="nip-column">{{ $guru->nip }}</td>
                        <td class="email-column">{{ $guru->email ?? '-' }}</td>
                        <td class="phone-column">{{ $guru->no_telp ?? '-' }}</td>

                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('guru.edit', $guru->id) }}" 
                                   class="btn btn-edit" 
                                   title="Edit"
                                   data-tooltip="Edit Data">
                                    <i class="fas fa-edit"></i>
                                    <span class="btn-text">Edit</span>
                                </a>

                                <form action="{{ route('guru.destroy', $guru->id) }}" 
                                      method="POST" 
                                      class="delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" 
                                            class="btn btn-delete"
                                            onclick="confirmDelete(this)" 
                                            title="Hapus"
                                            data-tooltip="Hapus Data">
                                        <i class="fas fa-trash"></i>
                                        <span class="btn-text">Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr id="emptyRow">
                        <td colspan="7" class="text-center empty-state">
                            <i class="fas fa-chalkboard-teacher"></i>
                            <p>Belum ada data guru</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- No Results Message -->
        <div class="no-results" id="noResults" style="display: none;">
            <i class="fas fa-search"></i>
            <h3>Tidak ada hasil ditemukan</h3>
            <p>Coba ubah kata kunci pencarian Anda</p>
        </div>
    </div>
</div>

<!-- ================= MODAL IMPORT GURU ================= -->
<div class="modal fade" id="importGuruModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-file-import"></i>
                    Import Data Guru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('admin.import.guru') }}" 
                  method="POST" 
                  enctype="multipart/form-data">
                @csrf

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-file-excel"></i>
                            Pilih File Excel
                        </label>
                        <input type="file" 
                               name="file" 
                               class="form-control" 
                               accept=".xlsx,.xls" 
                               required>
                    </div>

                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <small>
                            <strong>Petunjuk:</strong><br>
                            • Gunakan template yang sudah disediakan<br>
                            • Format file: .xlsx atau .xls<br>
                            • Pastikan data sudah sesuai dengan kolom template
                        </small>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i>
                        Batal
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-upload"></i>
                        Import Sekarang
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script src="{{ asset('js/guru.js') }}"></script>
@endsection