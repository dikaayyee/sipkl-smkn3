// ==========================================
// SISWA MANAGEMENT JAVASCRIPT
// ==========================================

// Global variables
let activeFilters = {
    kelas: [],
    jurusan: []
};

document.addEventListener('DOMContentLoaded', function() {
    initAlerts();
    initFormValidation();
    initSearch();
    initFilters();
    initNISNFormatting();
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
    
    const allRows = tableBody.querySelectorAll('.table-row');
    const totalRows = allRows.length;
    
    if (totalCount) {
        totalCount.textContent = totalRows;
    }
    
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase().trim();
        
        if (clearButton) {
            clearButton.style.display = searchTerm ? 'flex' : 'none';
        }
        
        performSearchAndFilter();
    });
    
    if (clearButton) {
        clearButton.addEventListener('click', function() {
            searchInput.value = '';
            this.style.display = 'none';
            performSearchAndFilter();
            searchInput.focus();
        });
    }
    
    // Keyboard shortcut Ctrl/Cmd + K
    document.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            searchInput.focus();
            searchInput.select();
        }
    });
}

// ==========================================
// FILTER FUNCTIONALITY
// ==========================================
function initFilters() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    
    filterButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const filterType = this.dataset.filter;
            toggleFilterDropdown(filterType, this);
        });
    });
}

function toggleFilterDropdown(filterType, button) {
    const tableBody = document.getElementById('tableBody');
    const allRows = tableBody.querySelectorAll('.table-row');
    
    // Get unique values
    const uniqueValues = new Set();
    allRows.forEach(row => {
        const value = row.dataset[filterType];
        if (value) uniqueValues.add(value);
    });
    
    // Create dropdown menu
    const existingDropdown = document.querySelector('.filter-dropdown');
    if (existingDropdown) {
        existingDropdown.remove();
        return;
    }
    
    const dropdown = document.createElement('div');
    dropdown.className = 'filter-dropdown';
    dropdown.innerHTML = `
        <div class="filter-dropdown-header">
            <span>Pilih ${filterType === 'kelas' ? 'Kelas' : 'Jurusan'}</span>
            <button class="close-dropdown" onclick="closeFilterDropdown()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="filter-dropdown-body">
            ${Array.from(uniqueValues).sort().map(value => `
                <label class="filter-option">
                    <input type="checkbox" 
                           value="${value}" 
                           onchange="updateFilter('${filterType}', '${value}')"
                           ${activeFilters[filterType].includes(value) ? 'checked' : ''}>
                    <span>${value}</span>
                </label>
            `).join('')}
        </div>
    `;
    
    button.parentElement.appendChild(dropdown);
    
    // Close on outside click
    setTimeout(() => {
        document.addEventListener('click', closeOnOutsideClick);
    }, 10);
}

function closeFilterDropdown() {
    const dropdown = document.querySelector('.filter-dropdown');
    if (dropdown) {
        dropdown.remove();
        document.removeEventListener('click', closeOnOutsideClick);
    }
}

function closeOnOutsideClick(e) {
    const dropdown = document.querySelector('.filter-dropdown');
    const filterButtons = document.querySelectorAll('.filter-btn');
    
    let clickedInside = false;
    filterButtons.forEach(btn => {
        if (btn.contains(e.target)) clickedInside = true;
    });
    
    if (dropdown && !dropdown.contains(e.target) && !clickedInside) {
        closeFilterDropdown();
    }
}

function updateFilter(filterType, value) {
    const index = activeFilters[filterType].indexOf(value);
    
    if (index > -1) {
        activeFilters[filterType].splice(index, 1);
    } else {
        activeFilters[filterType].push(value);
    }
    
    updateFilterPills();
    performSearchAndFilter();
}

function updateFilterPills() {
    const filterPills = document.getElementById('filterPills');
    const pillsContainer = document.getElementById('pillsContainer');
    
    if (!filterPills || !pillsContainer) return;
    
    pillsContainer.innerHTML = '';
    
    let hasActiveFilters = false;
    
    Object.keys(activeFilters).forEach(filterType => {
        activeFilters[filterType].forEach(value => {
            hasActiveFilters = true;
            const pill = document.createElement('div');
            pill.className = 'filter-pill';
            pill.innerHTML = `
                <span>${filterType === 'kelas' ? 'Kelas' : 'Jurusan'}: ${value}</span>
                <i class="fas fa-times" onclick="removeFilter('${filterType}', '${value}')"></i>
            `;
            pillsContainer.appendChild(pill);
        });
    });
    
    filterPills.style.display = hasActiveFilters ? 'flex' : 'none';
}

function removeFilter(filterType, value) {
    const index = activeFilters[filterType].indexOf(value);
    if (index > -1) {
        activeFilters[filterType].splice(index, 1);
    }
    
    // Update checkbox
    const checkbox = document.querySelector(`input[value="${value}"]`);
    if (checkbox) {
        checkbox.checked = false;
    }
    
    updateFilterPills();
    performSearchAndFilter();
}

function clearAllFilters() {
    activeFilters = {
        kelas: [],
        jurusan: []
    };
    
    // Uncheck all checkboxes
    document.querySelectorAll('.filter-option input').forEach(cb => {
        cb.checked = false;
    });
    
    updateFilterPills();
    performSearchAndFilter();
}

// ==========================================
// SEARCH AND FILTER COMBINED
// ==========================================
function performSearchAndFilter() {
    const searchInput = document.getElementById('searchInput');
    const tableBody = document.getElementById('tableBody');
    const noResults = document.getElementById('noResults');
    const showingCount = document.getElementById('showingCount');
    const emptyRow = document.getElementById('emptyRow');
    
    if (!tableBody) return;
    
    const searchTerm = searchInput ? searchInput.value.toLowerCase().trim() : '';
    const allRows = tableBody.querySelectorAll('.table-row');
    
    let visibleCount = 0;
    let rowNumber = 1;
    
    allRows.forEach(row => {
        // Get data
        const nama = row.querySelector('.user-name')?.textContent.toLowerCase() || '';
        const nisn = row.querySelector('.nisn-column')?.textContent.toLowerCase() || '';
        const kelas = row.querySelector('.kelas-column')?.textContent || '';
        const jurusan = row.querySelector('.jurusan-column')?.textContent || '';
        const guru = row.querySelector('.guru-column')?.textContent.toLowerCase() || '';
        
        // Check search match
        const searchMatch = !searchTerm || 
                           nama.includes(searchTerm) || 
                           nisn.includes(searchTerm) || 
                           kelas.toLowerCase().includes(searchTerm) || 
                           jurusan.toLowerCase().includes(searchTerm) ||
                           guru.includes(searchTerm);
        
        // Check filter match
        const kelasMatch = activeFilters.kelas.length === 0 || 
                          activeFilters.kelas.includes(kelas);
        const jurusanMatch = activeFilters.jurusan.length === 0 || 
                            activeFilters.jurusan.includes(jurusan);
        
        const filterMatch = kelasMatch && jurusanMatch;
        
        // Show/hide row
        if (searchMatch && filterMatch) {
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
    
    // Show/hide no results
    if (noResults) {
        if (visibleCount === 0 && (searchTerm || activeFilters.kelas.length > 0 || activeFilters.jurusan.length > 0)) {
            noResults.style.display = 'block';
            tableBody.style.display = 'none';
        } else {
            noResults.style.display = 'none';
            tableBody.style.display = '';
        }
    }
    
    // Hide empty row
    if (emptyRow) {
        emptyRow.style.display = (searchTerm || activeFilters.kelas.length > 0 || activeFilters.jurusan.length > 0) ? 'none' : '';
    }
    
    // Update stats
    updateStats();
}

// ==========================================
// UPDATE STATISTICS
// ==========================================
function updateStats() {
    const tableBody = document.getElementById('tableBody');
    const visibleRows = Array.from(tableBody.querySelectorAll('.table-row:not(.hidden)'));
    
    const withGuru = visibleRows.filter(row => row.dataset.hasGuru === 'yes').length;
    const withoutGuru = visibleRows.filter(row => row.dataset.hasGuru === 'no').length;
    
    const countWithGuru = document.getElementById('countWithGuru');
    const countWithoutGuru = document.getElementById('countWithoutGuru');
    
    if (countWithGuru) countWithGuru.textContent = withGuru;
    if (countWithoutGuru) countWithoutGuru.textContent = withoutGuru;
}

// ==========================================
// FORM VALIDATION
// ==========================================
function initFormValidation() {
    const form = document.getElementById('siswaForm');
    if (!form) return;
    
    form.addEventListener('submit', function(e) {
        const inputs = form.querySelectorAll('.form-control[required]');
        let isValid = true;

        inputs.forEach(input => {
            if (!input.value.trim()) {
                isValid = false;
                input.classList.add('is-invalid');
                showError(input, 'Field ini wajib diisi');
            } else {
                input.classList.remove('is-invalid');
                removeError(input);
            }
        });

        // NISN validation
        const nisnInput = form.querySelector('input[name="nisn"]');
        if (nisnInput && nisnInput.value) {
            const nisnRegex = /^[0-9]{10}$/;
            if (!nisnRegex.test(nisnInput.value)) {
                isValid = false;
                nisnInput.classList.add('is-invalid');
                showError(nisnInput, 'NISN harus 10 digit angka');
            }
        }

        if (!isValid) {
            e.preventDefault();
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

        if (input.tagName === 'SELECT') {
            input.addEventListener('change', function() {
                if (this.value) {
                    this.classList.remove('is-invalid');
                    removeError(this);
                }
            });
        }
    });
}

// ==========================================
// NISN FORMATTING
// ==========================================
function initNISNFormatting() {
    const nisnInput = document.querySelector('input[name="nisn"]');
    if (nisnInput) {
        nisnInput.addEventListener('input', function(e) {
            // Remove non-numeric and limit to 10
            this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
        });
    }
}

// ==========================================
// DELETE CONFIRMATION
// ==========================================
let deleteFormToSubmit = null;

function confirmDelete(button) {
    const row = button.closest('tr');
    const userName = row.querySelector('.user-name').textContent;
    const nisn = row.querySelector('.badge-info').textContent;
    const form = button.closest('form');
    
    deleteFormToSubmit = form;
    
    const modal = document.createElement('div');
    modal.className = 'delete-modal-overlay';
    modal.innerHTML = `
        <div class="delete-modal">
            <div class="delete-modal-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h3>Konfirmasi Hapus</h3>
            <p>Apakah Anda yakin ingin menghapus data siswa:</p>
            <div class="delete-details">
                <p><strong>Nama:</strong> ${userName}</p>
                <p><strong>NISN:</strong> ${nisn}</p>
            </div>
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
    
    setTimeout(() => {
        modal.classList.add('show');
    }, 10);
    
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
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menghapus...';
        
        const cancelBtn = button.parentElement.querySelector('.btn-secondary');
        if (cancelBtn) {
            cancelBtn.disabled = true;
            cancelBtn.style.opacity = '0.5';
        }
        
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
    if (errorDiv && !errorDiv.hasAttribute('data-server-error')) {
        errorDiv.style.display = 'none';
    }
}

// ==========================================
// ANIMATIONS & STYLES
// ==========================================
const style = document.createElement('style');
style.textContent = `
    @keyframes slideUp {
        from { opacity: 1; transform: translateY(0); }
        to { opacity: 0; transform: translateY(-10px); }
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    
    .fa-spinner {
        animation: spin 1s linear infinite;
    }
    
    /* Filter Dropdown */
    .filter-dropdown {
        position: absolute;
        top: calc(100% + 0.5rem);
        left: 0;
        background: white;
        border-radius: 0.5rem;
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        z-index: 100;
        min-width: 200px;
        animation: slideDown 0.2s ease;
    }
    
    .filter-dropdown-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.75rem 1rem;
        border-bottom: 1px solid #e2e8f0;
        font-weight: 600;
        color: #1e293b;
    }
    
    .close-dropdown {
        background: none;
        border: none;
        color: #64748b;
        cursor: pointer;
        padding: 0.25rem;
        transition: color 0.2s;
    }
    
    .close-dropdown:hover {
        color: #1e293b;
    }
    
    .filter-dropdown-body {
        padding: 0.5rem;
        max-height: 300px;
        overflow-y: auto;
    }
    
    .filter-option {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 0.75rem;
        cursor: pointer;
        border-radius: 0.375rem;
        transition: background 0.2s;
    }
    
    .filter-option:hover {
        background: #f8fafc;
    }
    
    .filter-option input {
        cursor: pointer;
    }
    
    /* Delete Modal */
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
    
    .delete-details {
        background: #f8fafc;
        padding: 1rem;
        border-radius: 0.5rem;
        margin: 1rem 0;
    }
    
    .delete-details p {
        text-align: left;
        margin-bottom: 0.5rem;
        color: #1e293b;
    }
    
    .delete-details p:last-child {
        margin-bottom: 0;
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
`;
document.head.appendChild(style);

// Log initialization
console.log('Siswa Management System initialized ✓');