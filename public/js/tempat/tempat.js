// ==================== Auto-close Alert ====================
function closeAlert() {
    const alert = document.getElementById('successAlert');
    if (alert) {
        alert.style.animation = 'slideUp 0.3s ease';
        setTimeout(() => {
            alert.remove();
        }, 300);
    }
}

// Auto-close success alert after 5 seconds
setTimeout(() => {
    closeAlert();
}, 5000);

// ==================== Search Functionality ====================
const searchInput = document.getElementById('searchInput');
const tableBody = document.getElementById('tableBody');
const totalCount = document.getElementById('totalCount');

if (searchInput) {
    searchInput.addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        
        // For desktop table view
        if (tableBody) {
            const rows = tableBody.querySelectorAll('tr.table-row');
            let visibleCount = 0;
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    row.style.display = '';
                    visibleCount++;
                    // Add highlight animation
                    row.style.animation = 'fadeIn 0.3s ease';
                } else {
                    row.style.display = 'none';
                }
            });
            
            // Update count
            if (totalCount) {
                totalCount.textContent = visibleCount;
            }
        }
        
        // For mobile card view
        const cards = document.querySelectorAll('.card-item');
        if (cards.length > 0) {
            let visibleCount = 0;
            
            cards.forEach(card => {
                const text = card.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    card.style.display = '';
                    visibleCount++;
                    card.style.animation = 'fadeIn 0.3s ease';
                } else {
                    card.style.display = 'none';
                }
            });
            
            // Update count for mobile view
            if (totalCount) {
                totalCount.textContent = visibleCount;
            }
        }
    });
}

// ==================== Delete Confirmation Modal ====================
const deleteModal = document.getElementById('deleteModal');
const deleteForm = document.getElementById('deleteForm');

function confirmDelete(actionUrl) {
    if (deleteForm && deleteModal) {
        deleteForm.action = actionUrl;
        deleteModal.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
}

function closeModal() {
    if (deleteModal) {
        deleteModal.classList.remove('show');
        document.body.style.overflow = 'auto';
    }
}

// Close modal on outside click
if (deleteModal) {
    deleteModal.addEventListener('click', function(e) {
        if (e.target === deleteModal) {
            closeModal();
        }
    });
}

// Close modal on ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && deleteModal && deleteModal.classList.contains('show')) {
        closeModal();
    }
});

// ==================== Smooth Scroll Animation ====================
document.addEventListener('DOMContentLoaded', function() {
    // Add intersection observer for fade-in animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    // Observe table rows
    const tableRows = document.querySelectorAll('.table-row');
    tableRows.forEach((row, index) => {
        row.style.opacity = '0';
        row.style.transform = 'translateY(20px)';
        row.style.transition = `all 0.5s ease ${index * 0.05}s`;
        observer.observe(row);
    });
    
    // Observe cards
    const cards = document.querySelectorAll('.card-item');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = `all 0.5s ease ${index * 0.1}s`;
        observer.observe(card);
    });
});

// ==================== Table Row Hover Effect ====================
const tableRows = document.querySelectorAll('.table-row');
tableRows.forEach(row => {
    row.addEventListener('mouseenter', function() {
        this.style.boxShadow = '0 4px 6px -1px rgba(0, 0, 0, 0.1)';
    });
    
    row.addEventListener('mouseleave', function() {
        this.style.boxShadow = 'none';
    });
});

// ==================== Utility Functions ====================
// Add slide up animation
const style = document.createElement('style');
style.textContent = `
    @keyframes slideUp {
        from {
            opacity: 1;
            transform: translateY(0);
        }
        to {
            opacity: 0;
            transform: translateY(-20px);
        }
    }
`;
document.head.appendChild(style);

// ==================== Print Functionality (Optional) ====================
function printTable() {
    window.print();
}

// Add print styles
const printStyle = document.createElement('style');
printStyle.textContent = `
    @media print {
        .btn-add, .search-section, .action-buttons, .card-actions {
            display: none !important;
        }
        
        .tempat-container {
            padding: 0;
        }
        
        .table-wrapper {
            box-shadow: none;
        }
        
        .modern-table {
            page-break-inside: auto;
        }
        
        .modern-table tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }
    }
`;
document.head.appendChild(printStyle);

// ==================== Loading State (Optional) ====================
function showLoading() {
    const container = document.querySelector('.tempat-container');
    if (container) {
        const loader = document.createElement('div');
        loader.id = 'pageLoader';
        loader.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        `;
        loader.innerHTML = `
            <div style="text-align: center;">
                <div style="width: 50px; height: 50px; border: 4px solid #e5e7eb; border-top-color: #4f46e5; border-radius: 50%; animation: spin 1s linear infinite;"></div>
                <p style="margin-top: 1rem; color: #6b7280;">Loading...</p>
            </div>
        `;
        document.body.appendChild(loader);
        
        const spinStyle = document.createElement('style');
        spinStyle.textContent = `
            @keyframes spin {
                to { transform: rotate(360deg); }
            }
        `;
        document.head.appendChild(spinStyle);
    }
}

function hideLoading() {
    const loader = document.getElementById('pageLoader');
    if (loader) {
        loader.remove();
    }
}

// ==================== Export to CSV (Optional) ====================
function exportToCSV() {
    const rows = document.querySelectorAll('.modern-table tbody tr.table-row');
    let csv = 'No,Nama Tempat,Alamat,Pembimbing Lapangan,Kontak\n';
    
    rows.forEach(row => {
        const cols = row.querySelectorAll('td');
        const rowData = [];
        
        // Skip action column (last column)
        for (let i = 0; i < cols.length - 1; i++) {
            let data = cols[i].textContent.trim();
            // Escape quotes and wrap in quotes if contains comma
            if (data.includes(',') || data.includes('"')) {
                data = '"' + data.replace(/"/g, '""') + '"';
            }
            rowData.push(data);
        }
        
        csv += rowData.join(',') + '\n';
    });
    
    // Download CSV
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    link.setAttribute('href', url);
    link.setAttribute('download', 'daftar-tempat-pkl.csv');
    link.style.visibility = 'hidden';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// ==================== Responsive Table ====================
function makeTableResponsive() {
    const table = document.querySelector('.modern-table');
    if (table && window.innerWidth < 1024) {
        table.style.fontSize = '0.875rem';
    } else if (table) {
        table.style.fontSize = '0.95rem';
    }
}

window.addEventListener('resize', makeTableResponsive);
makeTableResponsive();

// ==================== Initialize ====================
console.log('Tempat PKL Page Initialized');
console.log('Features: Search, Delete Confirmation, Responsive Design, Smooth Animations');