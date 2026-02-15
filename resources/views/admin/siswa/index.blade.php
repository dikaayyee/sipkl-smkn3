@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/siswa.css') }}">
<div class="siswa-container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="header-content">
            <h1 class="page-title">
                <i class="fas fa-user-graduate"></i>
                Daftar Siswa
            </h1>
            <p class="page-subtitle">Kelola data siswa sekolah</p>
        </div>
        <a href="{{ route('siswa.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i>
            Tambah Siswa
        </a>
        <a href="{{ route('admin.template.siswa') }}" class="btn btn-success">
            <i class="fas fa-download"></i>
            Download Template
        </a>

        <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#importModal">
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
        <span><strong>✅ Berhasil!</strong> {{ session('import_success') }} data siswa berhasil diimport</span>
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
                   placeholder="Cari siswa berdasarkan nama, NISN, kelas, atau jurusan...">
            <button class="search-clear" id="clearSearch" style="display: none;">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="filter-actions">
            <div class="results-info">
                <span class="results-count">
                    <i class="fas fa-users"></i>
                    Menampilkan <strong id="showingCount">{{ $siswas->count() }}</strong> dari <strong id="totalCount">{{ $siswas->count() }}</strong> siswa
                </span>
            </div>
        </div>
    </div>

    <!-- Filter Pills (Hidden by default) -->
    <div class="filter-pills" id="filterPills" style="display: none;">
        <div class="pills-container" id="pillsContainer"></div>
        <button class="clear-filters" onclick="clearAllFilters()">
            <i class="fas fa-times-circle"></i>
            Hapus Semua Filter
        </button>
    </div>

    <!-- Table Container -->
    <div class="table-container">
        <!-- Table Stats -->
        <div class="table-header">
            <div class="table-stats">
                <div class="stat-item">
                    <i class="fas fa-list"></i>
                    <span>Total: <strong>{{ $siswas->count() }}</strong></span>
                </div>
                <div class="stat-item">
                    <i class="fas fa-user-check"></i>
                    <span>Sudah Pembimbing: <strong id="countWithGuru">{{ $siswas->whereNotNull('guru_id')->count() }}</strong></span>
                </div>
                <div class="stat-item">
                    <i class="fas fa-user-clock"></i>
                    <span>Belum Pembimbing: <strong id="countWithoutGuru">{{ $siswas->whereNull('guru_id')->count() }}</strong></span>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="data-table" id="siswaTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Profil</th>
                        <th>NISN</th>
                        <th>Kelas</th>
                        <th>Jurusan</th>
                        <th>Guru Pembimbing</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    @forelse($siswas as $index => $s)
                    <tr class="table-row" 
                        data-index="{{ $index + 1 }}"
                        data-kelas="{{ $s->kelas }}"
                        data-jurusan="{{ $s->jurusan }}"
                        data-has-guru="{{ $s->guru_id ? 'yes' : 'no' }}">
                        <td class="row-number">{{ $index + 1 }}</td>

                        {{-- FOTO + NAMA --}}
                        <td>
                            <div class="user-info">
                                <div class="user-avatar student-avatar">
                                    @if($s->foto)
                                        <img 
                                            src="{{ asset('storage/' . $s->foto) }}" 
                                            alt="Foto {{ $s->nama }}"
                                            class="avatar-img"
                                            loading="lazy">
                                    @else
                                        <span class="avatar-text">
                                            {{ strtoupper(substr($s->nama, 0, 1)) }}
                                        </span>
                                    @endif
                                </div>
                                <span class="user-name">{{ $s->nama }}</span>
                            </div>
                        </td>

                        {{-- NISN --}}
                        <td>
                            <span class="badge badge-info nisn-column">{{ $s->nisn }}</span>
                        </td>

                        {{-- KELAS --}}
                        <td>
                            <span class="badge badge-secondary kelas-column">{{ $s->kelas }}</span>
                        </td>

                        {{-- JURUSAN --}}
                        <td>
                            <span class="badge badge-primary jurusan-column">{{ $s->jurusan }}</span>
                        </td>

                        {{-- GURU --}}
                        <td class="guru-column">
                            @if($s->guru)
                                <div class="guru-info">
                                    <i class="fas fa-chalkboard-teacher"></i>
                                    <span>{{ $s->guru->nama }}</span>
                                </div>
                            @else
                                <span class="text-muted">Belum ditentukan</span>
                            @endif
                        </td>

                        {{-- AKSI --}}
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('siswa.edit', $s->id) }}" 
                                   class="btn btn-edit" 
                                   title="Edit"
                                   data-tooltip="Edit Data">
                                    <i class="fas fa-edit"></i>
                                    <span class="btn-text">Edit</span>
                                </a>

                                <form action="{{ route('siswa.destroy', $s->id) }}" 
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
                            <i class="fas fa-user-graduate"></i>
                            <p>Belum ada data siswa</p>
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
            <p>Coba ubah kata kunci pencarian atau filter Anda</p>
        </div>
    </div>
</div>

<!-- ================= MODAL IMPORT ================= -->
<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-file-import"></i>
                    Import Data Siswa
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('admin.import.siswa') }}" 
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

{{-- JS --}}
<script src="{{ asset('js/siswa.js') }}"></script>
@endsection