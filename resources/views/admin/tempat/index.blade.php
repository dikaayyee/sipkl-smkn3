@extends('layouts.app')
@section('content')
<link rel="stylesheet" href="{{ asset('css/tempat/tempat.css') }}">

<div class="tempat-container">
    <!-- Header Section -->
    <div class="header-section">
        <div class="header-content">
            <div class="title-wrapper">
                <div class="icon-wrapper">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                        <circle cx="12" cy="10" r="3"></circle>
                    </svg>
                </div>
                <h1 class="page-title">Daftar Tempat PKL</h1>
            </div>

            <!-- Button Actions -->
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <button class="btn-add" onclick="window.location.href='{{ route('tempat.create') }}'">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    <span>Tambah Tempat PKL</span>
                </button>

                <a href="{{ route('admin.template.tempat') }}" class="btn-add" style="background:#16a34a;">
                    ⬇ Download Template
                </a>

                <button class="btn-add" style="background:#f59e0b;"
                        onclick="document.getElementById('importModal').style.display='flex'">
                    📂 Import Excel
                </button>
            </div>
        </div>
    </div>

    <!-- Success Alert -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible" id="successAlert">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
            <span>{{ session('success') }}</span>
            <button class="alert-close" onclick="closeAlert()">×</button>
        </div>
    @endif

    <!-- Import Result Alerts -->
    @if(session('import_success'))
        <div class="alert alert-success alert-dismissible">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="20 6 9 17 4 12"></polyline>
            </svg>
            <div>
                <strong>✅ Berhasil!</strong> {{ session('import_success') }} data tempat PKL berhasil diimport
            </div>
            <button class="alert-close" onclick="this.parentElement.remove()">×</button>
        </div>
    @endif

    @if(session('import_failed') && session('import_failed') > 0)
        <div class="alert alert-danger alert-dismissible">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <div>
                <strong>❌ Gagal!</strong> {{ session('import_failed') }} data gagal diimport
            </div>
            <button class="alert-close" onclick="this.parentElement.remove()">×</button>
        </div>
    @endif

    @if(session('import_errors'))
        <div class="alert alert-warning alert-dismissible">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                <line x1="12" y1="9" x2="12" y2="13"></line>
                <line x1="12" y1="17" x2="12.01" y2="17"></line>
            </svg>
            <div>
                <strong>⚠️ Detail Error:</strong>
                <ul style="margin:8px 0 0 20px; padding:0;">
                    @foreach(session('import_errors') as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button class="alert-close" onclick="this.parentElement.remove()">×</button>
        </div>
    @endif

    @if(session('import_empty'))
        <div class="alert alert-warning alert-dismissible">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                <polyline points="14 2 14 8 20 8"></polyline>
            </svg>
            <div>
                <strong>📄 File Kosong!</strong> {{ session('import_empty') }}
            </div>
            <button class="alert-close" onclick="this.parentElement.remove()">×</button>
        </div>
    @endif

    <!-- Search and Filter Section -->
    <div class="search-section">
        <div class="search-wrapper">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"></circle>
                <path d="m21 21-4.35-4.35"></path>
            </svg>
            <input type="text" id="searchInput" class="search-input" placeholder="Cari tempat PKL...">
        </div>
        <div class="info-badge">
            <span>Total: <strong id="totalCount">{{ count($tempat) }}</strong> Tempat</span>
        </div>
    </div>

    <!-- Table Section - Desktop -->
    <div class="table-wrapper desktop-view">
        <table class="modern-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Tempat</th>
                    <th>Alamat</th>
                    <th>Kontak</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                @forelse($tempat as $t)
                <tr class="table-row">
                    <td><span class="badge-number">{{ $loop->iteration }}</span></td>
                    <td>
                        <div class="nama-tempat">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                                <polyline points="9 22 9 12 15 12 15 22"></polyline>
                            </svg>
                            <strong>{{ $t->nama_tempat }}</strong>
                        </div>
                    </td>
                    <td>{{ $t->alamat }}</td>
                    <td>
                        <a href="tel:{{ $t->kontak }}" class="contact-link">{{ $t->kontak }}</a>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('tempat.edit', $t->id) }}" class="btn-edit" title="Edit">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                </svg>
                            </a>
                            <button class="btn-delete" onclick="confirmDelete('{{ route('tempat.destroy', $t->id) }}')" title="Hapus">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="3 6 5 6 21 6"></polyline>
                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                </svg>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="empty-state">
                        <div class="empty-content">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                            <p>Belum ada data tempat PKL</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Card View - Mobile -->
    <div class="card-container mobile-view">
        @foreach($tempat as $t)
        <div class="card-item">
            <div class="card-header">
                <div class="card-number">{{ $loop->iteration }}</div>
                <div class="card-actions">
                    <a href="{{ route('tempat.edit', $t->id) }}" class="btn-edit-mobile">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                        </svg>
                    </a>
                    <button class="btn-delete-mobile" onclick="confirmDelete('{{ route('tempat.destroy', $t->id) }}')">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="3 6 5 6 21 6"></polyline>
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <h3 class="card-title">{{ $t->nama_tempat }}</h3>
                <div class="card-info">
                    <div class="info-item">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                            <circle cx="12" cy="10" r="3"></circle>
                        </svg>
                        <span>{{ $t->alamat }}</span>
                    </div>
                    <div class="info-item">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                        </svg>
                        <a href="tel:{{ $t->kontak }}" class="contact-link">{{ $t->kontak }}</a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal" id="deleteModal">
    <div class="modal-content">
        <div class="modal-icon">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
        </div>
        <h3>Konfirmasi Hapus</h3>
        <p>Apakah Anda yakin ingin menghapus tempat PKL ini?</p>
        <div class="modal-actions">
            <button class="btn-cancel" onclick="closeModal()">Batal</button>
            <form id="deleteForm" method="POST" style="display: inline;">
                @csrf @method('DELETE')
                <button type="submit" class="btn-confirm">Ya, Hapus</button>
            </form>
        </div>
    </div>
</div>

<!-- Import Modal -->
<div class="modal" id="importModal" style="display:none;">
    <div class="modal-content" style="max-width:500px;">
        <div style="display:flex; align-items:center; gap:10px; margin-bottom:20px;">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:24px; height:24px; color:#3b82f6;">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                <polyline points="17 8 12 3 7 8"></polyline>
                <line x1="12" y1="3" x2="12" y2="15"></line>
            </svg>
            <h3 style="margin:0;">Import Data Tempat PKL</h3>
        </div>

        <form action="{{ route('admin.import.tempat') }}" 
              method="POST" 
              enctype="multipart/form-data">
            @csrf

            <div style="margin:20px 0;">
                <label style="display:block; margin-bottom:8px; font-weight:500; color:#374151;">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px; height:16px; display:inline; vertical-align:middle;">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                    </svg>
                    Pilih File Excel
                </label>
                <input type="file" 
                       name="file" 
                       accept=".xlsx,.xls" 
                       required
                       style="width:100%; padding:10px; border:1px solid #d1d5db; border-radius:6px;">
            </div>

            <div style="background:#dbeafe; padding:12px; border-radius:6px; margin:15px 0; font-size:0.9rem; color:#1e40af;">
                <strong>ℹ️ Petunjuk:</strong><br>
                • Gunakan template yang sudah disediakan<br>
                • Format file: .xlsx atau .xls<br>
                • Pastikan data sudah sesuai dengan kolom template
            </div>

            <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
                <button type="button" 
                        class="btn-cancel"
                        onclick="document.getElementById('importModal').style.display='none'">
                    Batal
                </button>

                <button type="submit" class="btn-confirm">
                    📤 Import Sekarang
                </button>
            </div>
        </form>
    </div>
</div>

<script src="{{ asset('js/tempat/tempat.js') }}"></script>
@endsection