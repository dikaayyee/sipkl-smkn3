// ==========================================
// GURU MANAGEMENT JAVASCRIPT
// ==========================================

document.addEventListener('DOMContentLoaded', function() {
    initAlerts();
    initFormValidation();
    initSearch();
    initPhoneFormatting();
});

// ==========================================
// ALERT MANAGEMENT
// ==========================================
function initAlerts() {
    const alert = document.getElementById('successAlert');
    if (alert) {
        setTimeout(() => {
            alert.style.animation = 'slideUp 0.3s ease';
            setTimeout(() => {
                alert.remove();
            }, 300);
        }, 5000);
    }
}

function closeAlert() {
    const alert = document.getElementById('successAlert');
    if (alert) {
        alert.style.animation = 'slideUp 0.3s ease';
        setTimeout(() => {
            alert.remove();
        }, 300);
    }
}

// ==========================================
// SEARCH FUNCTIONALITY
// ==========================================
function initSearch() {
    const searchInput = document.getElementById('searchInput');
    const clearButton = document.getElementById('clearSearch');
    const tableBody = document.getElementById('tableBody');
    const noResults = document.getElementById('noResults');
    const showingCount = document.getElementById('showingCount');
    const totalCount = document.getElementById('totalCount');
    
    if (!searchInput || !tableBody) return;
    
    // Get total count on load
    const allRows = tableBody.querySelectorAll('.table-row');
    const totalRows = allRows.length;
    
    if (totalCount) {
        totalCount.textContent = totalRows;
    }
    
    // Search input event
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase().trim();
        
        // Show/hide clear button
        if (clearButton) {
            clearButton.style.display = searchTerm ? 'flex' : 'none';
        }
        
        performSearch(searchTerm);
    });
    
    // Clear button event
    if (clearButton) {
        clearButton.addEventListener('click', function() {
            searchInput.value = '';
            this.style.display = 'none';
            performSearch('');
            searchInput.focus();
        });
    }
    
    // Perform search function
    function performSearch(searchTerm) {
        let visibleCount = 0;
        let rowNumber = 1;
        
        allRows.forEach(row => {
            // Get text content from each column
            const nama = row.querySelector('.user-name')?.textContent.toLowerCase() || '';
            const nip = row.querySelector('.nip-column')?.textContent.toLowerCase() || '';
            const email = row.querySelector('.email-column')?.textContent.toLowerCase() || '';
            const phone = row.querySelector('.phone-column')?.textContent.toLowerCase() || '';
            
            // Check if search term matches any column
            const isMatch = !searchTerm || 
                           nama.includes(searchTerm) || 
                           nip.includes(searchTerm) || 
                           email.includes(searchTerm) || 
                           phone.includes(searchTerm);
            
            if (isMatch) {
                row.classList.remove('hidden');
                row.style.display = '';
                
                // Update row number
                const numberCell = row.querySelector('.row-number');
                if (numberCell) {
                    numberCell.textContent = rowNumber;
                }
                rowNumber++;
                visibleCount++;
            } else {
                row.classList.add('hidden');
                row.style.display = 'none';
            }
        });
        
        // Update showing count
        if (showingCount) {
            showingCount.textContent = visibleCount;
        }
        
        // Show/hide no results message
        if (noResults) {
            if (visibleCount === 0 && searchTerm) {
                noResults.style.display = 'block';
                tableBody.style.display = 'none';
            } else {
                noResults.style.display = 'none';
                tableBody.style.display = '';
            }
        }
        
        // Hide empty state row if exists
        const emptyRow = document.getElementById('emptyRow');
        if (emptyRow) {
            emptyRow.style.display = searchTerm ? 'none' : '';
        }
    }
    
    // Add search shortcut (Ctrl/Cmd + K)
    document.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            searchInput.focus();
            searchInput.select();
        }
    });
}

// ==========================================
// FORM VALIDATION
// ==========================================
function initFormValidation() {
    const form = document.getElementById('guruForm');
    if (!form) return;
    
    form.addEventListener('submit', function(e) {
        const inputs = form.querySelectorAll('.form-control[required]');
        let isValid = true;

        inputs.forEach(input => {
            if (!input.value.trim()) {
                isValid = false;
                input.classList.add('is-invalid');
            } else {
                input.classList.remove('is-invalid');
            }
        });

        // Email validation
        const emailInput = form.querySelector('input[type="email"]');
        if (emailInput && emailInput.value) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(emailInput.value)) {
                isValid = false;
                emailInput.classList.add('is-invalid');
                showError(emailInput, 'Format email tidak valid');
            }
        }

        // Phone validation
        const phoneInput = form.querySelector('input[name="no_telp"]');
        if (phoneInput && phoneInput.value) {
            const phoneRegex = /^[0-9]{10,13}$/;
            if (!phoneRegex.test(phoneInput.value.replace(/[-\s]/g, ''))) {
                isValid = false;
                phoneInput.classList.add('is-invalid');
                showError(phoneInput, 'Nomor telepon harus 10-13 digit');
            }
        }

        if (!isValid) {
            e.preventDefault();
            
            // Scroll to first error
            const firstError = form.querySelector('.is-invalid');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstError.focus();
            }
        }
    });

    // Real-time validation
    form.querySelectorAll('.form-control').forEach(input => {
        input.addEventListener('input', function() {
            if (this.value.trim()) {
                this.classList.remove('is-invalid');
                removeError(this);
            }
        });
        
        // Focus effect
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.classList.remove('focused');
        });
    });
}

// ==========================================
// PHONE NUMBER FORMATTING
// ==========================================
function initPhoneFormatting() {
    const phoneInput = document.querySelector('input[name="no_telp"]');
    if (phoneInput) {
        phoneInput.addEventListener('input', function(e) {
            // Remove non-numeric characters
            this.value = this.value.replace(/[^0-9]/g, '');
            
            // Limit to 13 digits
            if (this.value.length > 13) {
                this.value = this.value.slice(0, 13);
            }
        });
        
        // Prevent paste of non-numeric
        phoneInput.addEventListener('paste', function(e) {
            e.preventDefault();
            const pastedText = (e.clipboardData || window.clipboardData).getData('text');
            const numericOnly = pastedText.replace(/[^0-9]/g, '');
            this.value = numericOnly.slice(0, 13);
        });
    }
}

// ==========================================
// DELETE CONFIRMATION
// ==========================================
let deleteFormToSubmit = null; // Store form reference globally

function confirmDelete(button) {
    const row = button.closest('tr');
    const userName = row.querySelector('.user-name').textContent;
    const form = button.closest('form');
    
    // Store form reference
    deleteFormToSubmit = form;
    
    // Create custom modal
    const modal = document.createElement('div');
    modal.className = 'delete-modal-overlay';
    modal.innerHTML = `
        <div class="delete-modal">
            <div class="delete-modal-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h3>Konfirmasi Hapus</h3>
            <p>Apakah Anda yakin ingin menghapus data guru <strong>"${userName}"</strong>?</p>
            <p class="warning-text">Tindakan ini tidak dapat dibatalkan.</p>
            <div class="delete-modal-actions">
                <button class="btn btn-secondary" onclick="closeDeleteModal()">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button class="btn btn-delete" onclick="submitDelete(this)">
                    <i class="fas fa-trash"></i> Ya, Hapus
                </button>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
    
    // Animate in
    setTimeout(() => {
        modal.classList.add('show');
    }, 10);
    
    // Close on overlay click
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeDeleteModal();
        }
    });
}

function closeDeleteModal() {
    const modal = document.querySelector('.delete-modal-overlay');
    if (modal) {
        modal.classList.remove('show');
        setTimeout(() => {
            modal.remove();
        }, 300);
    }
    deleteFormToSubmit = null;
}

function submitDelete(button) {
    if (deleteFormToSubmit) {
        // Add loading state
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menghapus...';
        
        // Also disable cancel button
        const cancelBtn = button.parentElement.querySelector('.btn-secondary');
        if (cancelBtn) {
            cancelBtn.disabled = true;
            cancelBtn.style.opacity = '0.5';
        }
        
        // Submit form
        deleteFormToSubmit.submit();
    }
}

// ==========================================
// ERROR HANDLING
// ==========================================
function showError(input, message) {
    let errorDiv = input.parentElement.querySelector('.invalid-feedback');
    if (!errorDiv) {
        errorDiv = document.createElement('div');
        errorDiv.className = 'invalid-feedback';
        input.parentElement.appendChild(errorDiv);
    }
    errorDiv.textContent = message;
    errorDiv.style.display = 'block';
}

function removeError(input) {
    const errorDiv = input.parentElement.querySelector('.invalid-feedback');
    if (errorDiv) {
        errorDiv.style.display = 'none';
    }
}

// ==========================================
// ANIMATIONS & STYLES
// ==========================================
const style = document.createElement('style');
style.textContent = `
    @keyframes slideUp {
        from {
            opacity: 1;
            transform: translateY(0);
        }
        to {
            opacity: 0;
            transform: translateY(-10px);
        }
    }
    
    /* Delete Modal Styles */
    .delete-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .delete-modal-overlay.show {
        opacity: 1;
    }
    
    .delete-modal {
        background: white;
        border-radius: 12px;
        padding: 2rem;
        max-width: 450px;
        width: 90%;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        transform: scale(0.9);
        transition: transform 0.3s ease;
    }
    
    .delete-modal-overlay.show .delete-modal {
        transform: scale(1);
    }
    
    .delete-modal-icon {
        width: 64px;
        height: 64px;
        background: linear-gradient(135deg, #fee2e2, #fecaca);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
    }
    
    .delete-modal-icon i {
        font-size: 2rem;
        color: #ef4444;
    }
    
    .delete-modal h3 {
        text-align: center;
        margin-bottom: 1rem;
        color: #1e293b;
        font-size: 1.5rem;
    }
    
    .delete-modal p {
        text-align: center;
        color: #64748b;
        margin-bottom: 1rem;
        line-height: 1.6;
    }
    
    .delete-modal p strong {
        color: #1e293b;
    }
    
    .warning-text {
        font-size: 0.875rem;
        color: #ef4444;
        font-weight: 500;
    }
    
    .delete-modal-actions {
        display: flex;
        gap: 0.75rem;
        margin-top: 1.5rem;
    }
    
    .delete-modal-actions .btn {
        flex: 1;
    }
    
    /* Focus visible for accessibility */
    .form-control:focus-visible {
        outline: 2px solid #4f46e5;
        outline-offset: 2px;
    }
    
    /* Form group focus effect */
    .form-group.focused .form-label {
        color: #4f46e5;
    }
    
    /* Loading spinner */
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    
    .fa-spinner {
        animation: spin 1s linear infinite;
    }
`;
document.head.appendChild(style);

// ==========================================
// UTILITY FUNCTIONS
// ==========================================

// Debounce function for better performance
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Add loading indicator
function showLoading() {
    const loader = document.createElement('div');
    loader.id = 'pageLoader';
    loader.innerHTML = `
        <div style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
                    background: rgba(255,255,255,0.9); display: flex; align-items: center; 
                    justify-content: center; z-index: 9999;">
            <div style="text-align: center;">
                <i class="fas fa-spinner fa-spin" style="font-size: 3rem; color: #4f46e5;"></i>
                <p style="margin-top: 1rem; color: #64748b;">Memuat...</p>
            </div>
        </div>
    `;
    document.body.appendChild(loader);
}

function hideLoading() {
    const loader = document.getElementById('pageLoader');
    if (loader) {
        loader.remove();
    }
}

// Smooth scroll to top
function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}

// Log for debugging
console.log('Guru Management System initialized ✓');