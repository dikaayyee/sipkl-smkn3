@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/penempatan/penempatan.css') }}">
@endpush

@section('content')
<div class="container">
    <div class="page-header">
        <div>
            <h4>
                <i class="fas fa-map-marked-alt"></i>
                Daftar Penempatan PKL
            </h4>
            <p class="text-muted">Kelola data penempatan PKL siswa</p>
        </div>

        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a href="{{ route('admin.penempatan.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Penempatan
            </a>

            <a href="{{ route('admin.template.penempatan') }}" class="btn btn-success">
                <i class="fas fa-download"></i> Download Template
            </a>

            <button class="btn btn-warning"
                    onclick="document.getElementById('importModal').style.display='flex'">
                <i class="fas fa-file-import"></i> Import Excel
            </button>
        </div>
    </div>

    <!-- Success Alert -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
            <button class="alert-close" onclick="this.parentElement.remove()">×</button>
        </div>
    @endif

    <!-- Import Result Alerts -->
    @if(session('import_success'))
        <div class="alert alert-success alert-dismissible">
            <i class="fas fa-check-circle"></i>
            <div>
                <strong>✅ Berhasil!</strong> {{ session('import_success') }} data penempatan berhasil diimport
            </div>
            <button class="alert-close" onclick="this.parentElement.remove()">×</button>
        </div>
    @endif

    @if(session('import_failed') && session('import_failed') > 0)
        <div class="alert alert-danger alert-dismissible">
            <i class="fas fa-exclamation-circle"></i>
            <div>
                <strong>❌ Gagal!</strong> {{ session('import_failed') }} data gagal diimport
            </div>
            <button class="alert-close" onclick="this.parentElement.remove()">×</button>
        </div>
    @endif

    @if(session('import_errors'))
        <div class="alert alert-warning alert-dismissible">
            <i class="fas fa-exclamation-triangle"></i>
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
            <i class="fas fa-file-excel"></i>
            <div>
                <strong>📄 File Kosong!</strong> {{ session('import_empty') }}
            </div>
            <button class="alert-close" onclick="this.parentElement.remove()">×</button>
        </div>
    @endif

    <!-- Table -->
    <div class="table-container">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Tempat PKL</th>
                    <th>Pembimbing Lapangan</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($penempatan as $p)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <div class="user-info">
                            <i class="fas fa-user-graduate text-primary"></i>
                            <span>{{ $p->siswa->nama ?? '-' }}</span>
                        </div>
                    </td>
                    <td>
                        <div class="tempat-info">
                            <i class="fas fa-building text-success"></i>
                            <span>{{ $p->tempat->nama_tempat ?? '-' }}</span>
                        </div>
                    </td>
                    <td>
                        <div class="guru-info">
                            <i class="fas fa-chalkboard-teacher text-info"></i>
                            <span>{{ $p->guru->nama ?? '-' }}</span>
                        </div>
                    </td>
                    <td>
                        <span class="badge badge-info">
                            {{ \Carbon\Carbon::parse($p->tanggal_mulai)->format('d/m/Y') }}
                        </span>
                    </td>
                    <td>
                        <span class="badge badge-info">
                            {{ \Carbon\Carbon::parse($p->tanggal_selesai)->format('d/m/Y') }}
                        </span>
                    </td>
                    <td>
                        @if($p->status == 'aktif')
                            <span class="badge badge-success">
                                <i class="fas fa-check-circle"></i> Aktif
                            </span>
                        @elseif($p->status == 'selesai')
                            <span class="badge badge-secondary">
                                <i class="fas fa-flag-checkered"></i> Selesai
                            </span>
                        @else
                            <span class="badge badge-warning">
                                <i class="fas fa-clock"></i> Menunggu
                            </span>
                        @endif
                    </td>
                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('admin.penempatan.edit', $p->id) }}" 
                               class="btn btn-warning btn-sm"
                               title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.penempatan.destroy', $p->id) }}" 
                                  method="POST" 
                                  class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus penempatan ini?')">
                                @csrf 
                                @method('DELETE')
                                <button type="submit" 
                                        class="btn btn-danger btn-sm"
                                        title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr class="empty-state">
                    <td colspan="8">
                        <div class="empty-content">
                            <div class="empty-state-icon">
                                <i class="fas fa-clipboard-list"></i>
                            </div>
                            <h5>Belum Ada Data Penempatan</h5>
                            <p>Mulai tambahkan data penempatan PKL siswa</p>
                            <a href="{{ route('admin.penempatan.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Tambah Penempatan Pertama
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Import Modal -->
<div class="modal" id="importModal" style="display:none;">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-file-import"></i>
                    Import Data Penempatan PKL
                </h5>
                <button class="modal-close" onclick="document.getElementById('importModal').style.display='none'">
                    ×
                </button>
            </div>

            <form action="{{ route('admin.import.penempatan') }}" 
                  method="POST" 
                  enctype="multipart/form-data">
                @csrf

                <div class="modal-body">
                    <div class="form-group">
                        <label>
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
                            • Pastikan NISN siswa, nama tempat, dan data lainnya sudah benar<br>
                            • Format tanggal: YYYY-MM-DD (contoh: 2024-01-15)
                        </small>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" 
                            class="btn btn-secondary"
                            onclick="document.getElementById('importModal').style.display='none'">
                        <i class="fas fa-times"></i> Batal
                    </button>

                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-upload"></i> Import Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/penempatan/penempatan.js') }}"></script>
@endpush