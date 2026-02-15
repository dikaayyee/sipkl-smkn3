// Siswa Bimbingan JavaScript
document.addEventListener('DOMContentLoaded', function() {
    
    // Initialize all features
    init();
    
    function init() {
        initSearch();
        initFilter();
        initSort();
        animateRows();
    }
    
    // Search Functionality
    function initSearch() {
        const searchInput = document.getElementById('searchInput');
        if (!searchInput) return;
        
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            const rows = document.querySelectorAll('.table-row');
            let visibleCount = 0;
            
            rows.forEach(row => {
                const nama = row.querySelector('.student-name')?.textContent.toLowerCase() || '';
                const tempat = row.querySelector('.tempat-info span')?.textContent.toLowerCase() || '';
                const isVisible = nama.includes(searchTerm) || tempat.includes(searchTerm);
                
                if (isVisible) {
                    row.style.display = '';
                    visibleCount++;
                    // Re-animate visible rows
                    row.style.animation = 'none';
                    setTimeout(() => {
                        row.style.animation = 'fadeIn 0.4s ease';
                    }, 10);
                } else {
                    row.style.display = 'none';
                }
            });
            
            // Show empty state if no results
            handleEmptyState(visibleCount);
        });
    }
    
    // Filter Functionality
    function initFilter() {
        const filterButtons = document.querySelectorAll('.filter-btn');
        
        filterButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                // Update active state
                filterButtons.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                
                // Get filter value
                const filter = this.dataset.filter;
                const rows = document.querySelectorAll('.table-row');
                let visibleCount = 0;
                
                rows.forEach(row => {
                    const status = row.dataset.status;
                    const isVisible = filter === 'all' || status === filter;
                    
                    if (isVisible) {
                        row.style.display = '';
                        visibleCount++;
                        // Re-animate
                        row.style.animation = 'none';
                        setTimeout(() => {
                            row.style.animation = 'fadeIn 0.4s ease';
                        }, 10);
                    } else {
                        row.style.display = 'none';
                    }
                });
                
                // Handle empty state
                handleEmptyState(visibleCount);
                
                // Clear search when filtering
                const searchInput = document.getElementById('searchInput');
                if (searchInput) searchInput.value = '';
            });
        });
    }
    
    // Sort Functionality
    function initSort() {
        const sortableHeaders = document.querySelectorAll('.sortable');
        
        sortableHeaders.forEach(header => {
            header.addEventListener('click', function() {
                const sortType = this.dataset.sort;
                const tbody = document.querySelector('.data-table tbody');
                const rows = Array.from(tbody.querySelectorAll('.table-row'));
                
                // Toggle sort direction
                const isAsc = this.classList.contains('asc');
                sortableHeaders.forEach(h => h.classList.remove('asc', 'desc'));
                
                if (isAsc) {
                    this.classList.add('desc');
                } else {
                    this.classList.add('asc');
                }
                
                // Sort rows
                rows.sort((a, b) => {
                    let aVal, bVal;
                    
                    switch(sortType) {
                        case 'no':
                            aVal = parseInt(a.querySelector('.row-number').textContent);
                            bVal = parseInt(b.querySelector('.row-number').textContent);
                            break;
                        case 'nama':
                            aVal = a.querySelector('.student-name')?.textContent.toLowerCase() || '';
                            bVal = b.querySelector('.student-name')?.textContent.toLowerCase() || '';
                            break;
                        case 'tempat':
                            aVal = a.querySelector('.tempat-info span')?.textContent.toLowerCase() || '';
                            bVal = b.querySelector('.tempat-info span')?.textContent.toLowerCase() || '';
                            break;
                        case 'mulai':
                        case 'selesai':
                            const dateIndex = sortType === 'mulai' ? 0 : 1;
                            aVal = a.querySelectorAll('.date-info span')[dateIndex]?.textContent || '';
                            bVal = b.querySelectorAll('.date-info span')[dateIndex]?.textContent || '';
                            aVal = new Date(aVal);
                            bVal = new Date(bVal);
                            break;
                        default:
                            return 0;
                    }
                    
                    if (typeof aVal === 'string') {
                        return isAsc ? aVal.localeCompare(bVal) : bVal.localeCompare(aVal);
                    } else {
                        return isAsc ? aVal - bVal : bVal - aVal;
                    }
                });
                
                // Reorder rows in DOM
                rows.forEach(row => tbody.appendChild(row));
                
                // Re-animate after sort
                animateRows();
                
                // Update row numbers
                updateRowNumbers();
            });
        });
    }
    
    // Update row numbers after sort
    function updateRowNumbers() {
        const visibleRows = Array.from(document.querySelectorAll('.table-row'))
            .filter(row => row.style.display !== 'none');
        
        visibleRows.forEach((row, index) => {
            const numberEl = row.querySelector('.row-number');
            if (numberEl) {
                numberEl.textContent = index + 1;
            }
        });
    }
    
    // Handle empty state
    function handleEmptyState(visibleCount) {
        let emptyRow = document.querySelector('.empty-row');
        const tbody = document.querySelector('.data-table tbody');
        
        if (visibleCount === 0 && !emptyRow) {
            emptyRow = document.createElement('tr');
            emptyRow.className = 'empty-row';
            emptyRow.innerHTML = `
                <td colspan="6">
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h3>Tidak Ada Hasil</h3>
                        <p>Tidak ditemukan data yang sesuai dengan pencarian atau filter Anda</p>
                    </div>
                </td>
            `;
            tbody.appendChild(emptyRow);
        } else if (visibleCount > 0 && emptyRow) {
            emptyRow.remove();
        }
    }
    
    // Animate table rows
    function animateRows() {
        const rows = document.querySelectorAll('.table-row');
        
        rows.forEach((row, index) => {
            if (row.style.display !== 'none') {
                row.style.opacity = '0';
                row.style.transform = 'translateX(-20px)';
                
                setTimeout(() => {
                    row.style.transition = 'all 0.4s ease';
                    row.style.opacity = '1';
                    row.style.transform = 'translateX(0)';
                }, index * 50);
            }
        });
    }
    
    // Add ripple effect to buttons
    const buttons = document.querySelectorAll('.filter-btn');
    buttons.forEach(button => {
        button.addEventListener('click', function(e) {
            const ripple = document.createElement('span');
            ripple.className = 'ripple';
            
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            
            this.appendChild(ripple);
            
            setTimeout(() => ripple.remove(), 600);
        });
    });
    
    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Focus search with Ctrl/Cmd + K
        if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
            e.preventDefault();
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                searchInput.focus();
            }
        }
        
        // Clear search with ESC
        if (e.key === 'Escape') {
            const searchInput = document.getElementById('searchInput');
            if (searchInput && searchInput === document.activeElement) {
                searchInput.value = '';
                searchInput.dispatchEvent(new Event('input'));
                searchInput.blur();
            }
        }
    });
    
    // Add tooltip for keyboard shortcut
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.setAttribute('title', 'Tekan Ctrl+K untuk fokus');
    }
});

// Add ripple animation CSS
const style = document.createElement('style');
style.textContent = `
    .filter-btn {
        position: relative;
        overflow: hidden;
    }
    
    .ripple {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.6);
        transform: scale(0);
        animation: ripple-animation 0.6s ease-out;
        pointer-events: none;
    }
    
    @keyframes ripple-animation {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
    
    .table-row {    
        opacity: 0;
        transform: translateX(-20px);
    }
`;
document.head.appendChild(style);