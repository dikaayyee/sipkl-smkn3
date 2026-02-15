// ============================================
// SIDEBAR TOGGLE & NAVIGATION
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const toggleSidebar = document.getElementById('toggleSidebar');
    const sidebarClose = document.getElementById('sidebarClose');

    console.log('🚀 Sidebar script loaded');
    console.log('📋 Elements check:', {
        sidebar: sidebar ? '✅' : '❌',
        overlay: sidebarOverlay ? '✅' : '❌',
        toggle: toggleSidebar ? '✅' : '❌',
        close: sidebarClose ? '✅' : '❌'
    });

    // Function to check if mobile
    function isMobile() {
        return window.innerWidth <= 992;
    }

    // Toggle sidebar on hamburger button click
    if (toggleSidebar) {
        toggleSidebar.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            console.log('🍔 Burger clicked! Mobile:', isMobile());
            
            if (!sidebar) return;
            
            const mainContent = document.getElementById('mainContent');
            
            if (isMobile()) {
                // MOBILE: Show/hide sidebar with overlay
                const isActive = sidebar.classList.contains('active');
                
                console.log('📱 Mobile mode - Current state:', isActive ? 'open' : 'closed');
                
                if (isActive) {
                    // Close sidebar
                    sidebar.classList.remove('active');
                    if (sidebarOverlay) sidebarOverlay.classList.remove('active');
                    document.body.style.overflow = 'auto';
                    console.log('➡️ Closing sidebar');
                } else {
                    // Open sidebar
                    sidebar.classList.add('active');
                    if (sidebarOverlay) sidebarOverlay.classList.add('active');
                    document.body.style.overflow = 'hidden';
                    console.log('⬅️ Opening sidebar');
                }
            } else {
                // DESKTOP: Collapse/expand sidebar
                const isCollapsed = sidebar.classList.contains('collapsed');
                
                console.log('💻 Desktop mode - Current state:', isCollapsed ? 'collapsed' : 'expanded');
                
                if (isCollapsed) {
                    sidebar.classList.remove('collapsed');
                    if (mainContent) mainContent.classList.remove('expanded');
                    console.log('⬅️ Expanding sidebar');
                } else {
                    sidebar.classList.add('collapsed');
                    if (mainContent) mainContent.classList.add('expanded');
                    console.log('➡️ Collapsing sidebar');
                }
            }
        });
    } else {
        console.error('❌ Toggle button (#toggleSidebar) not found!');
    }

    // Close sidebar when clicking close button (X)
    if (sidebarClose) {
        sidebarClose.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            console.log('❌ Close button clicked');
            
            if (sidebar && sidebarOverlay) {
                sidebar.classList.remove('active');
                sidebarOverlay.classList.remove('active');
                document.body.style.overflow = 'auto';
            }
        });
    }

    // Close sidebar when clicking overlay
    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', function(e) {
            console.log('🌑 Overlay clicked');
            
            if (sidebar) {
                sidebar.classList.remove('active');
                sidebarOverlay.classList.remove('active');
                document.body.style.overflow = 'auto';
            }
        });
    }

    // Handle window resize - reset states
    let resizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            console.log('📐 Window resized to:', window.innerWidth);
            
            const mainContent = document.getElementById('mainContent');
            
            if (isMobile()) {
                // Mobile: Remove desktop collapse, keep mobile toggle
                if (sidebar) {
                    sidebar.classList.remove('collapsed');
                }
                if (mainContent) {
                    mainContent.classList.remove('expanded');
                }
            } else {
                // Desktop: Remove mobile active state
                if (sidebar) {
                    sidebar.classList.remove('active');
                }
                if (sidebarOverlay) {
                    sidebarOverlay.classList.remove('active');
                }
                document.body.style.overflow = 'auto';
            }
        }, 250);
    });

    // Active link highlight
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('.nav-link');
    
    navLinks.forEach(link => {
        try {
            const linkPath = new URL(link.href).pathname;
            if (currentPath === linkPath || currentPath.startsWith(linkPath + '/')) {
                link.classList.add('active');
            }
        } catch (e) {
            // Skip invalid URLs
        }
    });

    // Close sidebar on navigation (mobile)
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            if (window.innerWidth <= 992) {
                setTimeout(() => {
                    if (sidebar && sidebarOverlay) {
                        sidebar.classList.remove('active');
                        sidebarOverlay.classList.remove('active');
                        document.body.style.overflow = 'auto';
                    }
                }, 200);
            }
        });
    });

    // ============================================
    // LOGOUT CONFIRMATION
    // ============================================
    
    const logoutBtn = document.getElementById('logoutBtn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            
            console.log('🚪 Logout button clicked');
            
            Swal.fire({
                title: 'Konfirmasi Logout',
                text: 'Apakah Anda yakin ingin keluar dari sistem?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Logout!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup: 'animated fadeInDown'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    console.log('✅ Logout confirmed');
                    
                    Swal.fire({
                        title: 'Logging out...',
                        text: 'Mohon tunggu sebentar',
                        icon: 'info',
                        allowOutsideClick: false,
                        showConfirmButton: false,
                        willOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    
                    const logoutForm = document.getElementById('logout-form');
                    if (logoutForm) {
                        setTimeout(() => {
                            logoutForm.submit();
                        }, 500);
                    }
                } else {
                    console.log('❌ Logout cancelled');
                }
            });
        });
    }

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href !== '#' && href.length > 1) {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });

    // ============================================
    // UPLOAD FOTO PROFIL
    // ============================================
    
    const avatarTrigger = document.getElementById('avatarTrigger');
    const uploadFotoModalElement = document.getElementById('uploadFotoModal');
    const fotoInput = document.getElementById('fotoInput');
    const previewContainer = document.getElementById('previewContainer');
    const uploadFotoForm = document.getElementById('uploadFotoForm');
    const uploadBtn = document.getElementById('uploadBtn');

    // Cek apakah elemen upload foto tersedia
    if (!avatarTrigger || !uploadFotoModalElement) {
        console.log('Upload foto elements not found on this page');
        return;
    }

    console.log('📸 Upload foto script initialized');

    // Inisialisasi modal Bootstrap
    const uploadFotoModal = new bootstrap.Modal(uploadFotoModalElement);
    
    // Event: Klik avatar untuk membuka modal
    avatarTrigger.addEventListener('click', function(e) {
        e.preventDefault();
        console.log('📸 Avatar clicked - opening upload modal');
        uploadFotoModal.show();
    });
    
    // Event: Preview foto sebelum upload
    fotoInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        
        if (!file) return;
        
        // Validasi ukuran file (2MB)
        const maxSize = 2 * 1024 * 1024;
        if (file.size > maxSize) {
            Swal.fire({
                icon: 'error',
                title: 'File Terlalu Besar',
                text: 'Ukuran file maksimal 2MB',
                confirmButtonColor: '#3085d6'
            });
            fotoInput.value = '';
            return;
        }
        
        // Validasi tipe file
        if (!file.type.match('image.*')) {
            Swal.fire({
                icon: 'error',
                title: 'Format File Salah',
                text: 'Hanya file gambar yang diperbolehkan (JPG, JPEG, PNG)',
                confirmButtonColor: '#3085d6'
            });
            fotoInput.value = '';
            return;
        }
        
        // Preview foto
        const reader = new FileReader();
        reader.onload = function(e) {
            previewContainer.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
        };
        reader.onerror = function() {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Gagal membaca file',
                confirmButtonColor: '#3085d6'
            });
        };
        reader.readAsDataURL(file);
    });
    
    // Event: Submit form upload
    uploadFotoForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Validasi file
        if (!fotoInput.files || fotoInput.files.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Belum Ada Foto',
                text: 'Silakan pilih foto terlebih dahulu',
                confirmButtonColor: '#3085d6'
            });
            return;
        }
        
        const formData = new FormData(this);
        
        // Set loading state
        setUploadButtonState(true);
        
        // Kirim request upload
        fetch(uploadFotoForm.dataset.uploadUrl || '/profile/update-foto', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': getCSRFToken()
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            handleUploadSuccess(data);
        })
        .catch(error => {
            handleUploadError(error);
        })
        .finally(() => {
            setUploadButtonState(false);
        });
    });
    
    // Fungsi: Set state upload button
    function setUploadButtonState(isLoading) {
        if (!uploadBtn) return;
        
        uploadBtn.disabled = isLoading;
        uploadBtn.innerHTML = isLoading 
            ? '<i class="fas fa-spinner fa-spin"></i> Uploading...'
            : '<i class="fas fa-upload"></i> Upload';
    }
    
    // Fungsi: Handle upload success
    function handleUploadSuccess(data) {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: data.message || 'Foto profil berhasil diperbarui',
                confirmButtonColor: '#3085d6',
                timer: 2000
            }).then(() => {
                updateAvatarDisplay(data.foto_url);
                uploadFotoModal.hide();
                resetUploadForm();
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: data.message || 'Terjadi kesalahan saat mengupload foto',
                confirmButtonColor: '#3085d6'
            });
        }
    }
    
    // Fungsi: Handle upload error
    function handleUploadError(error) {
        console.error('Upload error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Terjadi kesalahan saat mengupload foto. Silakan coba lagi.',
            confirmButtonColor: '#3085d6'
        });
    }
    
    // Fungsi: Update avatar display
    function updateAvatarDisplay(fotoUrl) {
        const currentAvatar = document.getElementById('currentAvatar');
        const avatarContainer = document.getElementById('avatarTrigger');
        
        if (!currentAvatar || !avatarContainer) {
            console.error('Avatar elements not found');
            return;
        }
        
        const urlWithTimestamp = fotoUrl + '?t=' + new Date().getTime();
        
        if (currentAvatar.tagName === 'IMG') {
            currentAvatar.src = urlWithTimestamp;
        } else {
            avatarContainer.innerHTML = `<img src="${urlWithTimestamp}" alt="Foto Profil" id="currentAvatar">`;
        }
        
        console.log('✅ Avatar updated successfully');
    }
    
    // Fungsi: Reset form upload
    function resetUploadForm() {
        uploadFotoForm.reset();
        previewContainer.innerHTML = `
            <div class="preview-placeholder">
                <i class="fas fa-image"></i>
                <p>Pilih foto profil</p>
            </div>
        `;
    }
    
    // Fungsi: Get CSRF token
    function getCSRFToken() {
        const metaTag = document.querySelector('meta[name="csrf-token"]');
        if (metaTag) {
            return metaTag.getAttribute('content');
        }
        
        const tokenInput = document.querySelector('input[name="_token"]');
        if (tokenInput) {
            return tokenInput.value;
        }
        
        console.warn('CSRF token not found');
        return '';
    }
    
    // Reset preview saat modal ditutup
    uploadFotoModalElement.addEventListener('hidden.bs.modal', function() {
        resetUploadForm();
    });
    
    console.log('✅ All scripts initialized successfully');
});