// Penempatan PKL Modern JavaScript
document.addEventListener('DOMContentLoaded', function() {
    
    // Initialize all features
    init();
    
    function init() {
        restructureHeader();
        enhanceTable();
        addSearchFunctionality();
        addStatusBadges();
        animateElements();
        autoHideAlerts();
        enhanceDeleteConfirmation();
        addTotalCount();
    }
    
    // Restructure header with icon
    function restructureHeader() {
        const h4 = document.querySelector('.container h4');
        const addBtn = document.querySelector('.btn-primary');
        
        if (!h4 || !addBtn) return;
        
        // Create page header structure
        const headerDiv = document.createElement('div');
        headerDiv.className = 'page-header';
        
        const titleWrapper = document.createElement('div');
        titleWrapper.className = 'page-title-wrapper';
        
        const iconDiv = document.createElement('div');
        iconDiv.className = 'page-icon';
        iconDiv.innerHTML = '<i class="fas fa-users-cog"></i>';
        
        h4.parentNode.insertBefore(headerDiv, h4);
        headerDiv.appendChild(titleWrapper);
        titleWrapper.appendChild(iconDiv);
        titleWrapper.appendChild(h4);
        headerDiv.appendChild(addBtn);
    }
    
    // Enhance table with modern styling
    function enhanceTable() {
        const table = document.querySelector('.table');
        if (!table) return;
        
        // Wrap table if not already wrapped
        if (!table.parentElement.classList.contains('table-container')) {
            const wrapper = document.createElement('div');
            wrapper.className = 'table-container';
            table.parentNode.insertBefore(wrapper, table);
            wrapper.appendChild(table);
        }
        
        // Enhance number column
        const rows = document.querySelectorAll('.table tbody tr:not(.empty-state)');
        rows.forEach((row, index) => {
            const firstCell = row.querySelector('td:first-child');
            if (firstCell && !firstCell.querySelector('.number-badge')) {
                const number = firstCell.textContent.trim();
                firstCell.innerHTML = `<span class="number-badge">${number}</span>`;
            }
        });
        
        // Enhance name column with icon
        rows.forEach(row => {
            const nameCell = row.querySelector('td:nth-child(2)');
            if (nameCell && !nameCell.querySelector('.name-with-icon')) {
                const name = nameCell.textContent.trim();
                if (name && name !== '-') {
                    nameCell.innerHTML = `
                        <div class="name-with-icon">
                            <div class="name-icon">
                                <i class="fas fa-building"></i>
                            </div>
                            <span class="name-text">${name}</span>
                        </div>
                    `;
                }
            }
        });
        
        // Enhance action buttons
        rows.forEach(row => {
            const actionCell = row.querySelector('td:last-child');
            if (!actionCell) return;
            
            const editBtn = actionCell.querySelector('.btn-warning');
            const deleteForm = actionCell.querySelector('form');
            
            if (!actionCell.querySelector('.action-buttons')) {
                const actionDiv = document.createElement('div');
                actionDiv.className = 'action-buttons';
                
                if (editBtn) {
                    editBtn.className = 'btn-icon btn-edit';
                    editBtn.innerHTML = '<i class="fas fa-edit"></i>';
                    editBtn.title = 'Edit';
                    actionDiv.appendChild(editBtn);
                }
                
                if (deleteForm) {
                    const deleteBtn = deleteForm.querySelector('button');
                    if (deleteBtn) {
                        deleteBtn.className = 'btn-icon btn-delete';
                        deleteBtn.innerHTML = '<i class="fas fa-trash"></i>';
                        deleteBtn.title = 'Hapus';
                    }
                    actionDiv.appendChild(deleteForm);
                }
                
                actionCell.textContent = '';
                actionCell.appendChild(actionDiv);
            }
        });
        
        // Add data labels for mobile
        addDataLabels();
    }
    
    // Add data labels for responsive
    function addDataLabels() {
        const headers = Array.from(document.querySelectorAll('.table thead th'))
            .map(th => th.textContent.trim());
        const rows = document.querySelectorAll('.table tbody tr');
        
        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            cells.forEach((cell, index) => {
                if (headers[index]) {
                    cell.setAttribute('data-label', headers[index]);
                }
            });
        });
    }
    
    // Add search functionality
    function addSearchFunctionality() {
        const table = document.querySelector('.table');
        if (!table) return;
        
        // Check if search already exists
        if (document.querySelector('.search-section')) return;
        
        // Create search section
        const searchSection = document.createElement('div');
        searchSection.className = 'search-section';
        
        const searchBox = document.createElement('div');
        searchBox.className = 'search-box';
        
        const searchInput = document.createElement('input');
        searchInput.type = 'text';
        searchInput.placeholder = 'Cari Penempatan PKL,berdasarkan Nama,status,dan tempat pkl...';
        searchInput.id = 'searchInput';
        
        searchBox.appendChild(searchInput);
        searchSection.appendChild(searchBox);
        
        // Add total count
        const totalCount = document.createElement('div');
        totalCount.className = 'total-count';
        totalCount.id = 'totalCount';
        searchSection.appendChild(totalCount);
        
        // Insert before table container
        const tableContainer = document.querySelector('.table-container');
        if (tableContainer) {
            tableContainer.parentNode.insertBefore(searchSection, tableContainer);
        }
        
        // Search functionality
        searchInput.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('.table tbody tr:not(.empty-state)');
            let visibleCount = 0;
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });
            
            updateTotalCount(visibleCount);
            showEmptyState(visibleCount);
        });
    }
    
    // Add total count
    function addTotalCount() {
        const totalCountEl = document.getElementById('totalCount');
        if (!totalCountEl) return;
        
        const rows = document.querySelectorAll('.table tbody tr:not(.empty-state)');
        const total = rows.length;
        
        totalCountEl.innerHTML = `Total: <strong>${total}</strong> Penempatan`;
    }
    
    // Update total count
    function updateTotalCount(count) {
        const totalCountEl = document.getElementById('totalCount');
        if (totalCountEl) {
            totalCountEl.innerHTML = `Total: <strong>${count}</strong> Tempat`;
        }
    }
    
    // Show empty state
    function showEmptyState(visibleCount) {
        const tbody = document.querySelector('.table tbody');
        let emptyState = tbody.querySelector('.empty-state');
        
        if (visibleCount === 0) {
            if (!emptyState) {
                emptyState = document.createElement('tr');
                emptyState.className = 'empty-state';
                emptyState.innerHTML = `
                    <td colspan="8">
                        <div class="empty-state-content">
                            <div class="empty-state-icon">🔍</div>
                            <h5>Tidak ada data ditemukan</h5>
                            <p>Coba gunakan kata kunci lain</p>
                        </div>
                    </td>
                `;
                tbody.appendChild(emptyState);
            }
        } else {
            if (emptyState) {
                emptyState.remove();
            }
        }
    }
    
    // Add status badges with styling
    function addStatusBadges() {
        const statusCells = document.querySelectorAll('.table tbody tr td:nth-child(7)');
        
        statusCells.forEach(cell => {
            const status = cell.textContent.trim().toLowerCase();
            if (status && status !== '-' && !cell.querySelector('.status-badge')) {
                const badge = document.createElement('span');
                badge.className = `status-badge status-${status}`;
                badge.textContent = cell.textContent;
                cell.textContent = '';
                cell.appendChild(badge);
            }
        });
    }
    
    // Animate elements on load
    function animateElements() {
        const rows = document.querySelectorAll('.table tbody tr');
        
        rows.forEach((row, index) => {
            row.style.opacity = '0';
            row.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                row.style.transition = 'all 0.4s ease';
                row.style.opacity = '1';
                row.style.transform = 'translateY(0)';
            }, index * 50);
        });
    }
    
    // Auto hide alerts
    function autoHideAlerts() {
        const alerts = document.querySelectorAll('.alert');
        
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.style.transition = 'all 0.4s ease';
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';
                
                setTimeout(() => {
                    alert.remove();
                }, 400);
            }, 5000);
        });
    }
    
    // Enhanced delete confirmation
    function enhanceDeleteConfirmation() {
        const deleteForms = document.querySelectorAll('form[action*="destroy"]');
        
        deleteForms.forEach(form => {
            const deleteBtn = form.querySelector('button');
            
            if (deleteBtn) {
                deleteBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    const row = form.closest('tr');
                    const name = row.querySelector('td:nth-child(2) .name-text')?.textContent || 
                                 row.querySelector('td:nth-child(2)')?.textContent.trim() || 'item ini';
                    
                    const confirmed = confirm(`Apakah Anda yakin ingin menghapus ${name}?\n\nTindakan ini tidak dapat dibatalkan.`);
                    
                    if (confirmed) {
                        deleteBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                        deleteBtn.disabled = true;
                        form.submit();
                    }
                });
            }
        });
    }
    
    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl/Cmd + K to focus search
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                searchInput.focus();
                searchInput.select();
            }
        }
    });
});

// Add Font Awesome spinner animation
const style = document.createElement('style');
style.textContent = `
    @keyframes fa-spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
    .fa-spin {
        animation: fa-spin 1s infinite linear;
    }
`;
document.head.appendChild(style);