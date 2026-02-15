// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    initializeForm();
    initializeImageUpload();
    initializeCharCounter();
    initializeTimeValidation();
    initializeDateLimit();
});

// Initialize Form
function initializeForm() {
    const form = document.getElementById('laporanForm');
    if (!form) return;

    form.addEventListener('submit', function(e) {
        // Validate time
        if (!validateTime()) {
            e.preventDefault();
            return false;
        }

        // Show loading state
        showLoadingState();
    });
}

// Image Upload Handler
function initializeImageUpload() {
    const fileInput = document.getElementById('foto_kegiatan');
    if (!fileInput) return;

    fileInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            // Validate file size (max 2MB)
            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran file terlalu besar! Maksimal 2MB');
                fileInput.value = '';
                return;
            }

            // Validate file type
            if (!file.type.match('image.*')) {
                alert('File harus berupa gambar!');
                fileInput.value = '';
                return;
            }

            // Show preview
            previewImage(file);
        }
    });

    // Drag and drop
    const uploadLabel = document.querySelector('.file-upload-label');
    if (uploadLabel) {
        uploadLabel.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.style.borderColor = 'var(--primary)';
            this.style.background = 'rgba(59, 130, 246, 0.1)';
        });

        uploadLabel.addEventListener('dragleave', function(e) {
            e.preventDefault();
            this.style.borderColor = '';
            this.style.background = '';
        });

        uploadLabel.addEventListener('drop', function(e) {
            e.preventDefault();
            this.style.borderColor = '';
            this.style.background = '';

            const file = e.dataTransfer.files[0];
            if (file) {
                fileInput.files = e.dataTransfer.files;
                
                // Validate and preview
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran file terlalu besar! Maksimal 2MB');
                    fileInput.value = '';
                    return;
                }

                if (!file.type.match('image.*')) {
                    alert('File harus berupa gambar!');
                    fileInput.value = '';
                    return;
                }

                previewImage(file);
            }
        });
    }
}

// Preview Image
function previewImage(file) {
    const reader = new FileReader();
    const preview = document.getElementById('imagePreview');
    const previewImage = document.getElementById('previewImage');
    const uploadLabel = document.querySelector('.file-upload-label');

    reader.onload = function(e) {
        previewImage.src = e.target.result;
        preview.style.display = 'block';
        if (uploadLabel) {
            uploadLabel.style.display = 'none';
        }
    };

    reader.readAsDataURL(file);
}

// Remove Image
function removeImage() {
    const fileInput = document.getElementById('foto_kegiatan');
    const preview = document.getElementById('imagePreview');
    const uploadLabel = document.querySelector('.file-upload-label');

    fileInput.value = '';
    preview.style.display = 'none';
    if (uploadLabel) {
        uploadLabel.style.display = 'flex';
    }
}

// Character Counter
function initializeCharCounter() {
    const textarea = document.getElementById('kegiatan');
    const charCount = document.getElementById('charCount');

    if (!textarea || !charCount) return;

    textarea.addEventListener('input', function() {
        const length = this.value.length;
        charCount.textContent = length;

        // Change color if near limit
        if (length > 900) {
            charCount.style.color = 'var(--danger)';
        } else if (length > 800) {
            charCount.style.color = 'var(--warning)';
        } else {
            charCount.style.color = 'var(--gray-500)';
        }

        // Limit to 1000 characters
        if (length > 1000) {
            this.value = this.value.substring(0, 1000);
            charCount.textContent = '1000';
        }
    });
}

// Time Validation
function initializeTimeValidation() {
    const mulaiPukul = document.getElementById('mulai_pukul');
    const selesaiPukul = document.getElementById('selesai_pukul');

    if (!mulaiPukul || !selesaiPukul) return;

    mulaiPukul.addEventListener('change', validateTime);
    selesaiPukul.addEventListener('change', validateTime);
}

function validateTime() {
    const mulaiPukul = document.getElementById('mulai_pukul');
    const selesaiPukul = document.getElementById('selesai_pukul');
    const timeError = document.getElementById('timeError');

    if (!mulaiPukul || !selesaiPukul || !timeError) return true;

    const mulai = mulaiPukul.value;
    const selesai = selesaiPukul.value;

    if (mulai && selesai) {
        if (selesai <= mulai) {
            timeError.style.display = 'flex';
            selesaiPukul.style.borderColor = 'var(--danger)';
            return false;
        } else {
            timeError.style.display = 'none';
            selesaiPukul.style.borderColor = '';
            return true;
        }
    }

    return true;
}

// Date Limit (max today)
function initializeDateLimit() {
    const dateInput = document.getElementById('tanggal');
    if (!dateInput) return;

    // Set max date to today
    const today = new Date().toISOString().split('T')[0];
    dateInput.setAttribute('max', today);
}

// Show Loading State
function showLoadingState() {
    const submitBtn = document.getElementById('submitBtn');
    const submitText = document.getElementById('submitText');

    if (!submitBtn || !submitText) return;

    submitBtn.disabled = true;
    submitBtn.classList.add('loading');
    
    const originalText = submitText.textContent;
    submitText.textContent = 'Menyimpan...';

    // Create spinner
    const spinner = document.createElement('div');
    spinner.className = 'spinner';
    spinner.innerHTML = `
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10" opacity="0.25"></circle>
            <path d="M12 2a10 10 0 0 1 10 10" opacity="0.75"></path>
        </svg>
    `;

    // Add spinner styles
    const style = document.createElement('style');
    style.textContent = `
        .spinner {
            display: inline-block;
            animation: spin 1s linear infinite;
        }
        .spinner svg {
            width: 20px;
            height: 20px;
        }
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
    `;
    document.head.appendChild(style);
}

// Form Validation Enhancement
function validateForm() {
    const tanggal = document.getElementById('tanggal').value;
    const mulaiPukul = document.getElementById('mulai_pukul').value;
    const selesaiPukul = document.getElementById('selesai_pukul').value;
    const kegiatan = document.getElementById('kegiatan').value;

    if (!tanggal) {
        showError('Tanggal harus diisi!');
        return false;
    }

    if (!mulaiPukul || !selesaiPukul) {
        showError('Waktu mulai dan selesai harus diisi!');
        return false;
    }

    if (!validateTime()) {
        showError('Waktu selesai harus lebih besar dari waktu mulai!');
        return false;
    }

    if (!kegiatan.trim()) {
        showError('Kegiatan harus diisi!');
        return false;
    }

    if (kegiatan.length < 20) {
        showError('Kegiatan minimal 20 karakter!');
        return false;
    }

    return true;
}

// Show Error
function showError(message) {
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-toast';
    errorDiv.innerHTML = `
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10"></circle>
            <line x1="12" y1="8" x2="12" y2="12"></line>
            <line x1="12" y1="16" x2="12.01" y2="16"></line>
        </svg>
        ${message}
    `;

    // Add styles
    const style = document.createElement('style');
    style.textContent = `
        .error-toast {
            position: fixed;
            top: 2rem;
            right: 2rem;
            background: linear-gradient(135deg, var(--danger), #dc2626);
            color: var(--white);
            padding: 1rem 1.5rem;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(239, 68, 68, 0.3);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 600;
            z-index: 10000;
            animation: slideInRight 0.3s ease-out;
        }
        .error-toast svg {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }
        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
    `;
    document.head.appendChild(style);

    document.body.appendChild(errorDiv);

    // Remove after 3 seconds
    setTimeout(() => {
        errorDiv.style.animation = 'slideOutRight 0.3s ease-out';
        setTimeout(() => errorDiv.remove(), 300);
    }, 3000);
}

// Add slideOutRight animation
const slideOutStyle = document.createElement('style');
slideOutStyle.textContent = `
    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
`;
document.head.appendChild(slideOutStyle);

// Input Animation
document.querySelectorAll('.form-input, .form-textarea').forEach(input => {
    input.addEventListener('focus', function() {
        this.parentElement?.classList.add('focused');
    });

    input.addEventListener('blur', function() {
        this.parentElement?.classList.remove('focused');
    });
});

// Smooth Scroll for Validation Errors
function scrollToError() {
    const errorElement = document.querySelector('.error-message:not([style*="display: none"])');
    if (errorElement) {
        errorElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
}

console.log('Laporan Form script loaded successfully');