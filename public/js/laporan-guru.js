// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM Content Loaded');
    initializeSearchFilter();
    initializeStatusFilter();
    initializeAlertAutoClose();
    initializeFormSubmitHandlers();
    initializeAnimations();
    initializeModalListeners();
    attachImageClickHandlers(); // Tambahan untuk attach handler ke gambar
});

// Search and Filter Functionality
function initializeSearchFilter() {
    const searchInput = document.getElementById('searchInput');
    if (!searchInput) return;

    searchInput.addEventListener('input', debounce(function(e) {
        const searchTerm = e.target.value.toLowerCase().trim();
        filterLaporanItems(searchTerm);
    }, 300));
}

// Status Filter Functionality
function initializeStatusFilter() {
    const filterBadges = document.querySelectorAll('.filter-badge');
    
    filterBadges.forEach(badge => {
        badge.addEventListener('click', function() {
            // Update active state
            filterBadges.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            const filterStatus = this.dataset.status;
            
            // Filter items
            const items = document.querySelectorAll('.laporan-card-horizontal');
            items.forEach(item => {
                const itemStatus = item.dataset.status;
                
                if (filterStatus === 'all' || itemStatus === filterStatus) {
                    item.classList.remove('hidden');
                } else {
                    item.classList.add('hidden');
                }
            });
            
            // Clear search input
            const searchInput = document.getElementById('searchInput');
            if (searchInput) searchInput.value = '';
            
            // Re-animate visible items
            animateVisibleItems();
        });
    });
}

// Filter laporan items based on search
function filterLaporanItems(searchTerm) {
    const items = document.querySelectorAll('.laporan-card-horizontal');
    let visibleCount = 0;
    
    items.forEach(item => {
        const studentName = item.querySelector('.student-name')?.textContent.toLowerCase() || '';
        const activityText = item.querySelector('.activity-text')?.textContent.toLowerCase() || '';
        
        const matchesSearch = studentName.includes(searchTerm) || activityText.includes(searchTerm);
        
        if (matchesSearch || searchTerm === '') {
            item.classList.remove('hidden');
            visibleCount++;
        } else {
            item.classList.add('hidden');
        }
    });
    
    // Show empty state if no results
    updateEmptyState(visibleCount === 0, searchTerm);
}

// Update empty state
function updateEmptyState(show, searchTerm) {
    const grid = document.getElementById('laporanGrid');
    let emptyState = grid.querySelector('.search-empty-state');
    
    if (show && searchTerm) {
        if (!emptyState) {
            emptyState = document.createElement('div');
            emptyState.className = 'empty-state search-empty-state';
            emptyState.innerHTML = `
                <div class="empty-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.35-4.35"></path>
                    </svg>
                </div>
                <h3>Tidak Ditemukan</h3>
                <p>Tidak ada laporan yang cocok dengan pencarian "${searchTerm}"</p>
            `;
            grid.appendChild(emptyState);
        }
    } else {
        if (emptyState) {
            emptyState.remove();
        }
    }
}

// Auto-close alert
function initializeAlertAutoClose() {
    const alert = document.getElementById('successAlert');
    if (alert) {
        setTimeout(() => {
            closeAlert();
        }, 5000);
    }
}

// Close alert function
function closeAlert() {
    const alert = document.getElementById('successAlert');
    if (alert) {
        alert.style.animation = 'slideOutUp 0.5s ease-out';
        setTimeout(() => {
            alert.remove();
        }, 500);
    }
}

// Add slideOutUp animation
const style = document.createElement('style');
style.textContent = `
    @keyframes slideOutUp {
        from {
            transform: translateY(0);
            opacity: 1;
        }
        to {
            transform: translateY(-100%);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// Form submit handlers
function initializeFormSubmitHandlers() {
    const forms = document.querySelectorAll('.action-form');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const button = this.querySelector('button[type="submit"]');
            if (button) {
                const originalHTML = button.innerHTML;
                button.disabled = true;
                button.innerHTML = `
                    <svg class="spinner" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10" opacity="0.25"></circle>
                        <path d="M12 2a10 10 0 0 1 10 10" opacity="0.75"></path>
                    </svg>
                    Memproses...
                `;
                
                // Add spinner animation
                const spinnerStyle = document.createElement('style');
                spinnerStyle.textContent = `
                    .spinner {
                        animation: spin 1s linear infinite;
                        width: 18px;
                        height: 18px;
                    }
                    @keyframes spin {
                        from { transform: rotate(0deg); }
                        to { transform: rotate(360deg); }
                    }
                `;
                document.head.appendChild(spinnerStyle);
                
                // Restore button after 3 seconds if form doesn't submit
                setTimeout(() => {
                    button.disabled = false;
                    button.innerHTML = originalHTML;
                }, 3000);
            }
        });
    });
}

// Initialize animations
function initializeAnimations() {
    const items = document.querySelectorAll('.laporan-card-horizontal');
    
    items.forEach((item, index) => {
        item.style.animationDelay = `${index * 0.05}s`;
    });
}

// Animate visible items
function animateVisibleItems() {
    const visibleItems = document.querySelectorAll('.laporan-card-horizontal:not(.hidden)');
    
    visibleItems.forEach((item, index) => {
        item.style.animation = 'none';
        setTimeout(() => {
            item.style.animation = `fadeInUp 0.5s ease-out ${index * 0.05}s both`;
        }, 10);
    });
}

// ========================================
// IMAGE MODAL FUNCTIONS - COMPLETELY REWRITTEN
// ========================================

// Attach click handlers to all images
function attachImageClickHandlers() {
    console.log('Attaching image click handlers...');
    const images = document.querySelectorAll('.activity-photo');
    console.log('Found images:', images.length);
    
    images.forEach((img, index) => {
        console.log(`Setting up image ${index}:`, img.src);
        
        // Remove existing onclick attribute if any
        img.removeAttribute('onclick');
        
        // Add event listener
        img.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Image clicked!', this.src);
            openImageModal(this.src);
        });
        
        // Also add to parent container
        const container = img.closest('.photo-container');
        if (container) {
            container.style.cursor = 'pointer';
            container.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                console.log('Container clicked!');
                openImageModal(img.src);
            });
        }
    });
}

// Open modal function
function openImageModal(imageSrc) {
    console.log('Opening modal with image:', imageSrc);
    
    const modal = document.getElementById('imagePreviewModal');
    const modalImg = document.getElementById('modalPreviewImage');
    
    console.log('Modal element:', modal);
    console.log('Modal image element:', modalImg);
    
    if (!modal) {
        console.error('Modal not found!');
        return;
    }
    
    if (!modalImg) {
        console.error('Modal image not found!');
        return;
    }
    
    // Set image source
    modalImg.src = imageSrc;
    
    // Show modal
    modal.style.display = 'flex';
    
    // Force reflow
    void modal.offsetWidth;
    
    // Add opacity transition
    modal.style.opacity = '1';
    
    // Prevent body scroll
    document.body.style.overflow = 'hidden';
    
    console.log('Modal opened successfully');
}

// Close modal function
function closeImageModal() {
    console.log('Closing modal...');
    
    const modal = document.getElementById('imagePreviewModal');
    
    if (!modal) {
        console.error('Modal not found!');
        return;
    }
    
    // Fade out
    modal.style.opacity = '0';
    
    // Hide after transition
    setTimeout(() => {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
        console.log('Modal closed');
    }, 300);
}

// Handle ESC key
function handleModalEscape(e) {
    if (e.key === 'Escape') {
        console.log('ESC pressed');
        closeImageModal();
    }
}

// Initialize modal event listeners
function initializeModalListeners() {
    console.log('Initializing modal listeners...');
    
    const modal = document.getElementById('imagePreviewModal');
    
    if (!modal) {
        console.error('Modal element not found! Make sure the HTML has an element with id="imagePreviewModal"');
        return;
    }
    
    console.log('Modal found:', modal);
    
    // Close on background click
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            console.log('Background clicked');
            closeImageModal();
        }
    });
    
    // Close on ESC key
    document.addEventListener('keydown', handleModalEscape);
    
    // Close button click
    const closeBtn = modal.querySelector('.modal-close-btn');
    if (closeBtn) {
        console.log('Close button found');
        closeBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Close button clicked');
            closeImageModal();
        });
    } else {
        console.warn('Close button not found');
    }
    
    console.log('Modal listeners initialized');
}

// Make functions globally accessible (untuk onclick di HTML jika ada)
window.openImageModal = openImageModal;
window.closeImageModal = closeImageModal;

// Debounce function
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

// Scroll to top functionality
let scrollTopBtn;

window.addEventListener('scroll', function() {
    if (window.pageYOffset > 400) {
        if (!scrollTopBtn) {
            createScrollTopButton();
        }
        scrollTopBtn.style.display = 'flex';
    } else {
        if (scrollTopBtn) {
            scrollTopBtn.style.display = 'none';
        }
    }
});

function createScrollTopButton() {
    scrollTopBtn = document.createElement('button');
    scrollTopBtn.className = 'scroll-to-top';
    scrollTopBtn.innerHTML = `
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <polyline points="18 15 12 9 6 15"></polyline>
        </svg>
    `;
    scrollTopBtn.onclick = scrollToTop;
    document.body.appendChild(scrollTopBtn);
    
    // Add styles
    const scrollBtnStyle = document.createElement('style');
    scrollBtnStyle.textContent = `
        .scroll-to-top {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: var(--primary-color);
            color: var(--white);
            border: none;
            cursor: pointer;
            box-shadow: var(--shadow-xl);
            display: none;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
            z-index: 1000;
            animation: fadeIn 0.3s ease;
        }
        
        .scroll-to-top:hover {
            background: var(--primary-dark);
            transform: translateY(-4px);
            box-shadow: 0 20px 30px -5px rgb(0 0 0 / 0.2);
        }
        
        .scroll-to-top svg {
            width: 24px;
            height: 24px;
        }
        
        @media (max-width: 768px) {
            .scroll-to-top {
                bottom: 1.5rem;
                right: 1.5rem;
                width: 44px;
                height: 44px;
            }
            
            .scroll-to-top svg {
                width: 20px;
                height: 20px;
            }
        }
    `;
    document.head.appendChild(scrollBtnStyle);
}

function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}

// Add fadeOut animation
const fadeOutStyle = document.createElement('style');
fadeOutStyle.textContent = `
    @keyframes fadeOut {
        from { opacity: 1; }
        to { opacity: 0; }
    }
`;
document.head.appendChild(fadeOutStyle);

// Log initialization
console.log('Laporan Guru script loaded successfully');