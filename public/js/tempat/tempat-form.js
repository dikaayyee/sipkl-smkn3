// ==================== Form Validation ====================
const form = document.getElementById('tempatForm');
const inputs = form.querySelectorAll('.form-control');

// Real-time validation
inputs.forEach(input => {
    // Add focus effect
    input.addEventListener('focus', function() {
        this.parentElement.classList.add('focused');
        // Add bounce animation
        this.style.animation = 'inputFocus 0.3s ease';
    });

    input.addEventListener('blur', function() {
        this.parentElement.classList.remove('focused');
        this.style.animation = '';
        
        // Validate on blur
        validateField(this);
    });

    // Real-time validation on input
    input.addEventListener('input', function() {
        if (this.value.length > 0) {
            validateField(this);
        }
    });
});

// Validate individual field
function validateField(field) {
    const value = field.value.trim();
    const fieldName = field.name;
    
    // Remove previous error if exists
    removeError(field);
    
    // Validation rules
    if (field.hasAttribute('required') && value === '') {
        showError(field, 'Field ini wajib diisi');
        return false;
    }
    
    if (fieldName === 'nama_tempat' && value.length < 3) {
        showError(field, 'Nama tempat minimal 3 karakter');
        return false;
    }
    
    if (fieldName === 'alamat' && value.length < 10) {
        showError(field, 'Alamat terlalu singkat, minimal 10 karakter');
        return false;
    }
    
    if (fieldName === 'kontak') {
        const phoneRegex = /^[\d\s\(\)\-\+]+$/;
        if (!phoneRegex.test(value)) {
            showError(field, 'Nomor kontak hanya boleh mengandung angka dan karakter (+, -, (), spasi)');
            return false;
        }
        if (value.replace(/\D/g, '').length < 8) {
            showError(field, 'Nomor kontak terlalu pendek');
            return false;
        }
    }
    
    // If valid, show success
    showSuccess(field);
    return true;
}

// Show error message
function showError(field, message) {
    field.classList.add('is-invalid');
    field.classList.remove('is-valid');
    
    // Check if custom error already exists
    let errorDiv = field.parentElement.querySelector('.custom-error');
    if (!errorDiv) {
        errorDiv = document.createElement('div');
        errorDiv.className = 'error-message custom-error';
        errorDiv.innerHTML = `
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
            </svg>
            <span>${message}</span>
        `;
        field.parentElement.appendChild(errorDiv);
    } else {
        errorDiv.querySelector('span').textContent = message;
    }
}

// Show success state
function showSuccess(field) {
    field.classList.remove('is-invalid');
    field.classList.add('is-valid');
    removeError(field);
}

// Remove error message
function removeError(field) {
    const errorDiv = field.parentElement.querySelector('.custom-error');
    if (errorDiv) {
        errorDiv.remove();
    }
}

// ==================== Form Submission ====================
form.addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Validate all fields
    let isValid = true;
    inputs.forEach(input => {
        if (!validateField(input)) {
            isValid = false;
        }
    });
    
    if (!isValid) {
        // Scroll to first error
        const firstError = form.querySelector('.is-invalid');
        if (firstError) {
            firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            firstError.focus();
        }
        
        // Show error notification
        showNotification('error', 'Mohon lengkapi semua field yang wajib diisi dengan benar');
        return;
    }
    
    // Show loading state
    const submitBtn = form.querySelector('.btn-submit');
    submitBtn.classList.add('loading');
    submitBtn.disabled = true;
    
    // Submit form
    form.submit();
});

// ==================== Character Counter ====================
const textarea = document.getElementById('alamat');
if (textarea) {
    const maxLength = 500;
    const counterDiv = document.createElement('div');
    counterDiv.className = 'char-counter';
    counterDiv.style.cssText = 'text-align: right; margin-top: 0.5rem; font-size: 0.85rem; color: #6b7280;';
    textarea.parentElement.appendChild(counterDiv);
    
    function updateCounter() {
        const remaining = maxLength - textarea.value.length;
        counterDiv.textContent = `${textarea.value.length} / ${maxLength} karakter`;
        
        if (remaining < 50) {
            counterDiv.style.color = '#ef4444';
        } else if (remaining < 100) {
            counterDiv.style.color = '#f59e0b';
        } else {
            counterDiv.style.color = '#6b7280';
        }
    }
    
    textarea.addEventListener('input', updateCounter);
    updateCounter();
}

// ==================== Phone Number Formatting ====================
const kontakInput = document.getElementById('kontak');
if (kontakInput) {
    kontakInput.addEventListener('input', function(e) {
        let value = e.target.value;
        
        // Remove all non-digit characters except +, -, (, ), and space
        value = value.replace(/[^\d\s\(\)\-\+]/g, '');
        
        // Auto-format Indonesian phone numbers
        if (value.startsWith('08')) {
            // Format: 08XX-XXXX-XXXX
            value = value.replace(/(\d{4})(\d{4})(\d{0,4})/, '$1-$2-$3');
        } else if (value.startsWith('+62')) {
            // Format: +62 8XX-XXXX-XXXX
            value = value.replace(/(\+62)(\d{3})(\d{4})(\d{0,4})/, '$1 $2-$3-$4');
        }
        
        e.target.value = value;
    });
}

// ==================== Auto-save Draft (Optional) ====================
let autoSaveTimer;
const AUTOSAVE_DELAY = 3000; // 3 seconds

function autoSaveDraft() {
    const formData = {
        nama_tempat: document.getElementById('nama_tempat')?.value || '',
        alamat: document.getElementById('alamat')?.value || '',
        kontak: document.getElementById('kontak')?.value || '',
        timestamp: new Date().toISOString()
    };
    
    localStorage.setItem('tempat_form_draft', JSON.stringify(formData));
    showNotification('info', 'Draft otomatis tersimpan', 2000);
}

// Load draft on page load
function loadDraft() {
    const draft = localStorage.getItem('tempat_form_draft');
    if (draft && confirm('Ditemukan draft yang tersimpan. Muat draft tersebut?')) {
        const data = JSON.parse(draft);
        document.getElementById('nama_tempat').value = data.nama_tempat || '';
        document.getElementById('alamat').value = data.alamat || '';
        document.getElementById('kontak').value = data.kontak || '';
        
        showNotification('success', 'Draft berhasil dimuat');
    }
}

// Clear draft after successful submission
form.addEventListener('submit', function() {
    localStorage.removeItem('tempat_form_draft');
});

// Auto-save on input (only on create page)
if (window.location.pathname.includes('/create')) {
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            clearTimeout(autoSaveTimer);
            autoSaveTimer = setTimeout(autoSaveDraft, AUTOSAVE_DELAY);
        });
    });
    
    // Load draft on page load
    window.addEventListener('DOMContentLoaded', loadDraft);
}

// ==================== Notification System ====================
function showNotification(type, message, duration = 4000) {
    // Remove existing notifications
    const existingNotif = document.querySelector('.custom-notification');
    if (existingNotif) {
        existingNotif.remove();
    }
    
    const notification = document.createElement('div');
    notification.className = `custom-notification ${type}`;
    
    const icons = {
        success: '<polyline points="20 6 9 17 4 12"></polyline>',
        error: '<circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line>',
        info: '<circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line>'
    };
    
    notification.innerHTML = `
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            ${icons[type] || icons.info}
        </svg>
        <span>${message}</span>
    `;
    
    document.body.appendChild(notification);
    
    // Show notification
    setTimeout(() => notification.classList.add('show'), 100);
    
    // Hide and remove notification
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => notification.remove(), 300);
    }, duration);
}

// ==================== Keyboard Shortcuts ====================
document.addEventListener('keydown', function(e) {
    // Ctrl/Cmd + S to save
    if ((e.ctrlKey || e.metaKey) && e.key === 's') {
        e.preventDefault();
        form.dispatchEvent(new Event('submit'));
    }
    
    // ESC to go back
    if (e.key === 'Escape') {
        if (confirm('Apakah Anda yakin ingin kembali? Perubahan yang belum disimpan akan hilang.')) {
            window.history.back();
        }
    }
});

// ==================== Confirm Before Leave ====================
let formChanged = false;

inputs.forEach(input => {
    input.addEventListener('input', function() {
        formChanged = true;
    });
});

window.addEventListener('beforeunload', function(e) {
    if (formChanged && !form.classList.contains('submitting')) {
        e.preventDefault();
        e.returnValue = '';
        return '';
    }
});

form.addEventListener('submit', function() {
    formChanged = false;
    form.classList.add('submitting');
});

// ==================== Custom Styles for Notifications ====================
const notificationStyles = document.createElement('style');
notificationStyles.textContent = `
    .custom-notification {
        position: fixed;
        top: 2rem;
        right: 2rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem 1.5rem;
        border-radius: 0.75rem;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        z-index: 9999;
        transform: translateX(400px);
        opacity: 0;
        transition: all 0.3s ease;
        font-weight: 500;
        font-size: 0.9rem;
    }
    
    .custom-notification.show {
        transform: translateX(0);
        opacity: 1;
    }
    
    .custom-notification svg {
        width: 1.25rem;
        height: 1.25rem;
        flex-shrink: 0;
    }
    
    .custom-notification.success {
        background: #d1fae5;
        color: #065f46;
        border-left: 4px solid #10b981;
    }
    
    .custom-notification.error {
        background: #fee2e2;
        color: #991b1b;
        border-left: 4px solid #ef4444;
    }
    
    .custom-notification.info {
        background: #dbeafe;
        color: #1e40af;
        border-left: 4px solid #3b82f6;
    }
    
    @keyframes inputFocus {
        0% { transform: scale(1); }
        50% { transform: scale(1.01); }
        100% { transform: scale(1); }
    }
    
    .form-control.is-valid {
        border-color: #10b981;
    }
    
    @media (max-width: 768px) {
        .custom-notification {
            left: 1rem;
            right: 1rem;
            top: 1rem;
            transform: translateY(-100px);
        }
        
        .custom-notification.show {
            transform: translateY(0);
        }
    }
`;
document.head.appendChild(notificationStyles);

// ==================== Initialize ====================
console.log('Tempat Form Initialized');
console.log('Features: Real-time validation, Auto-save draft, Phone formatting, Keyboard shortcuts');

// Focus first input on load
window.addEventListener('DOMContentLoaded', function() {
    const firstInput = form.querySelector('.form-control');
    if (firstInput) {
        setTimeout(() => firstInput.focus(), 300);
    }
});