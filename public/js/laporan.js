// DOM Ready
document.addEventListener('DOMContentLoaded', function() {
    initializeSearch();
    initializeFilters();
    initializeAnimations();
});

// Search Functionality
function initializeSearch() {
    const searchInput = document.getElementById('searchInput');
    if (!searchInput) return;

    searchInput.addEventListener('input', debounce(function(e) {
        const searchTerm = e.target.value.toLowerCase();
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
            
            // Get filter value
            const filterValue = this.dataset.filter;
            
            // Filter cards
            const cards = document.querySelectorAll('.laporan-card');
            cards.forEach(card => {
                if (filterValue === 'all') {
                    card.classList.remove('hidden');
                } else {
                    const cardStatus = card.dataset.status;
                    if (cardStatus === filterValue) {
                        card.classList.remove('hidden');
                    } else {
                        card.classList.add('hidden');
                    }
                }
            });
            
            // Reset search
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                searchInput.value = '';
            }
            
            // Add animation
            animateFilteredCards();
        });
    });
}

// Filter Cards based on search
function filterCards(searchTerm) {
    const cards = document.querySelectorAll('.laporan-card');
    let visibleCount = 0;
    
    cards.forEach(card => {
        const studentName = card.querySelector('.student-name')?.textContent.toLowerCase() || '';
        const teacherName = card.querySelector('.teacher-name')?.textContent.toLowerCase() || '';
        const activity = card.querySelector('.activity-text')?.textContent.toLowerCase() || '';
        
        const matchesSearch = studentName.includes(searchTerm) || 
                             teacherName.includes(searchTerm) || 
                             activity.includes(searchTerm);
        
        if (matchesSearch) {
            card.classList.remove('hidden');
            visibleCount++;
        } else {
            card.classList.add('hidden');
        }
    });
    
    // Show/hide empty state
    toggleEmptyState(visibleCount === 0);
}

// Toggle Empty State
function toggleEmptyState(show) {
    let emptyState = document.querySelector('.empty-state-search');
    
    if (show) {
        if (!emptyState) {
            emptyState = document.createElement('div');
            emptyState.className = 'empty-state empty-state-search';
            emptyState.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"></circle>
                    <path d="m21 21-4.35-4.35"></path>
                </svg>
                <h3>Tidak Ada Hasil</h3>
                <p>Tidak ada laporan yang sesuai dengan pencarian Anda</p>
            `;
            document.querySelector('.table-container').appendChild(emptyState);
        }
    } else {
        if (emptyState) {
            emptyState.remove();
        }
    }
}

// Animate Filtered Cards
function animateFilteredCards() {
    const visibleCards = document.querySelectorAll('.laporan-card:not(.hidden)');
    
    visibleCards.forEach((card, index) => {
        card.style.animation = 'none';
        setTimeout(() => {
            card.style.animation = `fadeIn 0.5s ease ${index * 0.05}s both`;
        }, 10);
    });
}

// Initialize Animations
function initializeAnimations() {
    // Animate cards on load
    const cards = document.querySelectorAll('.laporan-card');
    cards.forEach((card, index) => {
        card.style.animation = `fadeIn 0.5s ease ${index * 0.1}s both`;
    });
    
    // Add hover effect to buttons
    const buttons = document.querySelectorAll('.btn');
    buttons.forEach(button => {
        button.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
        });
        
        button.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
}

// Modal Functions
function openModal(imageSrc) {
    const modal = document.getElementById('imageModal');
    const modalImg = document.getElementById('modalImage');
    
    if (modal && modalImg) {
        modal.style.display = 'flex';
        modal.style.alignItems = 'center';
        modal.style.justifyContent = 'center';
        modalImg.src = imageSrc;
        
        // Prevent body scroll
        document.body.style.overflow = 'hidden';
        
        // Close on outside click
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeModal();
            }
        });
        
        // Close on ESC key
        document.addEventListener('keydown', handleEscapeKey);
    }
}

function closeModal() {
    const modal = document.getElementById('imageModal');
    
    if (modal) {
        modal.style.display = 'none';
        document.body.style.overflow = 'auto';
        document.removeEventListener('keydown', handleEscapeKey);
    }
}

function handleEscapeKey(e) {
    if (e.key === 'Escape') {
        closeModal();
    }
}

// Debounce Function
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

// Form Confirmation
document.addEventListener('submit', function(e) {
    const form = e.target;
    
    if (form.querySelector('button[type="submit"]')) {
        const button = form.querySelector('button[type="submit"]');
        const originalText = button.innerHTML;
        
        // Don't prevent default for delete forms (they have onsubmit attribute)
        if (!form.hasAttribute('onsubmit')) {
            button.disabled = true;
            button.innerHTML = '<span>Memproses...</span>';
            
            // Re-enable after a delay (in case of errors)
            setTimeout(() => {
                button.disabled = false;
                button.innerHTML = originalText;
            }, 3000);
        }
    }
});

// Smooth Scroll to Top
function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}

// Add scroll to top button
window.addEventListener('scroll', function() {
    let scrollBtn = document.getElementById('scrollTopBtn');
    
    if (window.pageYOffset > 300) {
        if (!scrollBtn) {
            scrollBtn = document.createElement('button');
            scrollBtn.id = 'scrollTopBtn';
            scrollBtn.className = 'scroll-top-btn';
            scrollBtn.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="18 15 12 9 6 15"></polyline>
                </svg>
            `;
            scrollBtn.onclick = scrollToTop;
            document.body.appendChild(scrollBtn);
            
            // Add CSS for scroll button
            const style = document.createElement('style');
            style.textContent = `
                .scroll-top-btn {
                    position: fixed;
                    bottom: 2rem;
                    right: 2rem;
                    width: 50px;
                    height: 50px;
                    border-radius: 50%;
                    background: var(--primary);
                    color: white;
                    border: none;
                    cursor: pointer;
                    box-shadow: var(--shadow-lg);
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    transition: var(--transition);
                    z-index: 100;
                    animation: fadeIn 0.3s ease;
                }
                
                .scroll-top-btn:hover {
                    background: var(--primary-dark);
                    transform: translateY(-4px);
                }
                
                .scroll-top-btn svg {
                    width: 24px;
                    height: 24px;
                }
            `;
            document.head.appendChild(style);
        }
    } else {
        if (scrollBtn) {
            scrollBtn.remove();
        }
    }
});