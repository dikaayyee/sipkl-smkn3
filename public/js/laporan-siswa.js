// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM Content Loaded - Laporan Siswa');
    initializeSearch();
    initializeFilters();
    initializeAnimations();
    initializeDeleteConfirmation();
    initializeModalListeners();
    attachImageClickHandlers();
});

// Search Functionality
function initializeSearch() {
    const searchInput = document.getElementById('searchInput');
    if (!searchInput) return;

    searchInput.addEventListener('input', debounce(function(e) {
        const searchTerm = e.target.value.toLowerCase().trim();
        filterCards(searchTerm);
    }, 300));
}

// Filter Functionality
function initializeFilters() {
    const filterButtons = document.querySelectorAll('.filter-btn');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Update active state
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            
            const filterStatus = this.dataset.status;
            
            // Filter cards
            const cards = document.querySelectorAll('.laporan-card-horizontal');
            cards.forEach(card => {
                const cardStatus = card.dataset.status;
                
                if (filterStatus === 'all' || cardStatus === filterStatus) {
                    card.classList.remove('hidden');
                } else {
                    card.classList.add('hidden');
                }
            });
            
            // Reset search
            const searchInput = document.getElementById('searchInput');
            if (searchInput) searchInput.value = '';
            
            // Animate filtered cards
            animateVisibleCards();
        });
    });
}

// Filter cards based on search
function filterCards(searchTerm) {
    const cards = document.querySelectorAll('.laporan-card-horizontal');
    let visibleCount = 0;
    
    cards.forEach(card => {
        const activityText = card.querySelector('.activity-text')?.textContent.toLowerCase() || '';
        const dateText = card.querySelector('.date-badge')?.textContent.toLowerCase() || '';
        const timeText = card.querySelector('.time-value')?.textContent.toLowerCase() || '';
        
        const matchesSearch = activityText.includes(searchTerm) || 
                             dateText.includes(searchTerm) || 
                             timeText.includes(searchTerm);
        
        if (matchesSearch || searchTerm === '') {
            card.classList.remove('hidden');
            visibleCount++;
        } else {
            card.classList.add('hidden');
        }
    });
    
    // Show/hide empty state for search
    toggleSearchEmptyState(visibleCount === 0 && searchTerm !== '');
}

// Toggle search empty state
function toggleSearchEmptyState(show) {
    let emptyState = document.querySelector('.search-empty-state');
    const laporanList = document.getElementById('laporanList');
    
    if (show) {
        if (!emptyState) {
            emptyState = document.createElement('div');
            emptyState.className = 'empty-state search-empty-state';
            emptyState.style.gridColumn = '1 / -1';
            emptyState.innerHTML = `
                <div class="empty-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <path d="m21 21-4.35-4.35"></path>
                    </svg>
                </div>
                <h3>Tidak Ditemukan</h3>
                <p>Tidak ada laporan yang sesuai dengan pencarian Anda</p>
            `;
            laporanList.appendChild(emptyState);
        }
    } else {
        if (emptyState) {
            emptyState.remove();
        }
    }
}

// Animate visible cards
function animateVisibleCards() {
    const visibleCards = document.querySelectorAll('.laporan-card-horizontal:not(.hidden)');
    
    visibleCards.forEach((card, index) => {
        card.style.animation = 'none';
        setTimeout(() => {
            card.style.animation = `fadeInUp 0.6s ease-out ${index * 0.1}s both`;
        }, 10);
    });
}

// Initialize animations
function initializeAnimations() {
    const cards = document.querySelectorAll('.laporan-card-horizontal');
    
    cards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
    });
}

// ========================================
// IMAGE MODAL FUNCTIONS - COMPLETELY REWRITTEN
// ========================================

// Attach click handlers to all images
function attachImageClickHandlers() {
    console.log('Attaching image click handlers for siswa...');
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
    const modalImg = document.getElementById('modalImage');
    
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
function handleEscapeKey(e) {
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
    document.addEventListener('keydown', handleEscapeKey);
    
    // Close button click
    const closeBtn = modal.querySelector('.modal-close');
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

// Delete confirmation enhancement
function initializeDeleteConfirmation() {
    const deleteForms = document.querySelectorAll('form[onsubmit*="confirm"]');
    
    deleteForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const button = this.querySelector('button[type="submit"]');
            if (button) {
                button.disabled = true;
                const originalHTML = button.innerHTML;
                button.innerHTML = `
                    <svg class="spinner" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10" opacity="0.25"></circle>
                        <path d="M12 2a10 10 0 0 1 10 10" opacity="0.75"></path>
                    </svg>
                    Menghapus...
                `;
                
                // Add spinner animation
                const style = document.createElement('style');
                style.textContent = `
                    .spinner {
                        animation: spin 1s linear infinite;
                        width: 18px;
                        height: 18px;
                        display: inline-block;
                    }
                    @keyframes spin {
                        from { transform: rotate(0deg); }
                        to { transform: rotate(360deg); }
                    }
                `;
                if (!document.querySelector('style[data-spinner]')) {
                    style.setAttribute('data-spinner', 'true');
                    document.head.appendChild(style);
                }
            }
        });
    });
}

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
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: var(--white);
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 20px rgba(59, 130, 246, 0.4);
            display: none;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
            z-index: 1000;
            animation: fadeIn 0.3s ease;
        }
        
        .scroll-to-top:hover {
            background: linear-gradient(135deg, var(--primary-dark), #1e40af);
            transform: translateY(-4px);
            box-shadow: 0 8px 30px rgba(59, 130, 246, 0.5);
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

// Stat cards animation on scroll
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver(function(entries) {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.animation = 'fadeInUp 0.6s ease-out';
            observer.unobserve(entry.target);
        }
    });
}, observerOptions);

// Observe stat cards
document.querySelectorAll('.stat-card').forEach(card => {
    observer.observe(card);
});

// Log initialization
console.log('Laporan Siswa script loaded successfully');