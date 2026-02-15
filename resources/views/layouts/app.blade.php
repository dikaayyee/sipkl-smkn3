<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sistem PKL SMKN 3 Samarinda</title>
    
    <!-- CSS Libraries -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    
    {{-- Tambahan untuk CSS dari halaman lain --}}
    @stack('styles')
</head>
<body>

    <!-- Overlay untuk mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <!-- Header Sidebar -->
        <div class="sidebar-header">
            <div class="logo-container">
                <img src="{{ asset('images/lgo.png') }}" alt="Logo SMKN 3" class="logo-img">
                <div class="logo-text">
                    <h5 class="mb-0">SIPKL</h5>
                    <small>SMKN 3 Samarinda</small>
                </div>
            </div>
            <button class="sidebar-close" id="sidebarClose">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- User Info -->
        <div class="user-info">
            <div class="user-avatar" id="avatarTrigger" title="Klik untuk mengubah foto profil">
                @php
                    $foto = null;
                    if (Auth::user()->role === 'admin') {
                        $foto = Auth::user()->foto ?? null;
                    } elseif (Auth::user()->role === 'guru' && Auth::user()->guru) {
                        $foto = Auth::user()->guru->foto ?? null;
                    } elseif (Auth::user()->role === 'siswa' && Auth::user()->siswa) {
                        $foto = Auth::user()->siswa->foto ?? null;
                    }
                @endphp

                @if($foto)
                    <img src="{{ asset('storage/' . $foto) }}" alt="Foto Profil" id="currentAvatar">
                @else
                    <i class="fas fa-user-circle" id="currentAvatar"></i>
                @endif
            </div>
            <div class="user-details">
                <h6 class="mb-0">{{ Auth::user()->name ?? 'User' }}</h6>
                <small class="text-muted">{{ ucfirst(Auth::user()->role ?? '-') }}</small>
            </div>
        </div>

        <!-- Menu Navigasi -->
        <nav class="sidebar-nav">
            @if(Auth::check())
                @if(Auth::user()->role == 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                    
                    <div class="nav-section-title">
                        <span>Data Master</span>
                    </div>
                    
                    <a href="{{ route('tempat.index') }}" class="nav-link {{ request()->is('tempat*') ? 'active' : '' }}">
                        <i class="fas fa-building"></i>
                        <span>Data Tempat PKL</span>
                    </a>
                    <a href="{{ route('guru.index') }}" class="nav-link {{ request()->is('guru*') ? 'active' : '' }}">
                        <i class="fas fa-chalkboard-teacher"></i>
                        <span>Data Guru</span>
                    </a>
                    <a href="{{ route('siswa.index') }}" class="nav-link {{ request()->is('siswa*') ? 'active' : '' }}">
                        <i class="fas fa-user-graduate"></i>
                        <span>Data Siswa</span>
                    </a>
                    
                    <div class="nav-section-title">
                        <span>Manajemen PKL</span>
                    </div>
                    
                    <a href="{{ route('admin.penempatan.index') }}" class="nav-link {{ request()->is('admin/penempatan*') ? 'active' : '' }}">
                        <i class="fas fa-users-cog"></i>
                        <span>Penempatan PKL</span>
                    </a>
                    <a href="{{ route('admin.laporan.index') }}" class="nav-link {{ request()->is('admin/laporan*') ? 'active' : '' }}">
                        <i class="fas fa-file-alt"></i>
                        <span>Laporan PKL</span>
                    </a>
                @elseif(Auth::user()->role == 'guru')
                    <a href="{{ route('guru.dashboard') }}" class="nav-link {{ request()->is('guru/dashboard') ? 'active' : '' }}">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                    
                    <div class="nav-section-title">
                        <span>Bimbingan</span>
                    </div>
                    <a href="{{ route('guru.bimbingan.index') }}" class="nav-link {{ request()->is('guru/bimbingan*') ? 'active' : '' }}">
                        <i class="fas fa-users"></i>
                        <span>Siswa Bimbingan</span>
                    </a>
                    <a href="{{ route('guru.laporan.index') }}" class="nav-link {{ request()->is('guru/laporan*') ? 'active' : '' }}">
                        <i class="fas fa-clipboard-list"></i>
                        <span>Laporan Siswa</span>
                    </a>
                @elseif(Auth::user()->role == 'siswa')
                    <a href="{{ route('siswa.dashboard') }}" class="nav-link {{ request()->is('siswa/dashboard') ? 'active' : '' }}">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a>
                    
                    <div class="nav-section-title">
                        <span>PKL Saya</span>
                    </div>
                    <a href="{{ route('siswa.tempatpkl') }}" class="nav-link {{ request()->is('siswa/tempatpkl*') ? 'active' : '' }}">
                        <i class="fas fa-building"></i>
                        <span>Tempat PKL</span>
                    </a>
                    <a href="{{ route('siswa.pembimbing.index') }}" class="nav-link {{ request()->is('siswa/pembimbing*') ? 'active' : '' }}">
                        <i class="fas fa-user-tie"></i>
                        <span>Pembimbing</span>
                    </a>
                    
                    <div class="nav-section-title">
                        <span>Laporan</span>
                    </div>

                    <a href="{{ route('siswa.laporan.create') }}" class="nav-link {{ request()->is('siswa/laporan/create') ? 'active' : '' }}">
                        <i class="fas fa-plus-circle"></i>
                        <span>Upload Laporan</span>
                    </a>
                    <a href="{{ route('siswa.laporan.index') }}" class="nav-link {{ request()->is('siswa/laporan') || request()->is('siswa/laporan/index') ? 'active' : '' }}">
                        <i class="fas fa-file-alt"></i>
                        <span>Laporan PKL Saya</span>
                    </a>
                @endif
            @endif
        </nav>

        <!-- Logout Button -->
        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST" id="logout-form" style="display: none;">
                @csrf
            </form>
            <a href="#" class="nav-link logout-link" id="logoutBtn">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Topbar dengan Burger Button -->
        <div class="topbar">
            <button class="toggle-sidebar" id="toggleSidebar">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        <!-- Content Area -->
        <div class="content-wrapper">
            @yield('content')
        </div>
    </div>

    <!-- Modal Upload Foto Profil -->
    <div class="modal fade" id="uploadFotoModal" tabindex="-1" aria-labelledby="uploadFotoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="uploadFotoModalLabel">
                        <i class="fas fa-camera"></i> Ubah Foto Profil
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="uploadFotoForm" enctype="multipart/form-data" data-upload-url="{{ route('profile.update-foto') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="preview-container" id="previewContainer">
                            <div class="preview-placeholder">
                                <i class="fas fa-image"></i>
                                <p>Pilih foto profil</p>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="fotoInput" class="form-label">Pilih Foto</label>
                            <input type="file" class="form-control" id="fotoInput" name="foto" accept="image/*" required>
                            <small class="text-muted">Format: JPG, JPEG, PNG. Maksimal 2MB</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-primary" id="uploadBtn">
                            <i class="fas fa-upload"></i> Upload
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Custom JavaScript -->
    <script src="{{ asset('js/sidebar.js') }}"></script>
    
    {{-- Tambahan untuk JS dari halaman lain --}}
    @stack('scripts')
</body>
</html>