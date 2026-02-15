// Tempat PKL Siswa JavaScript
document.addEventListener('DOMContentLoaded', function() {
    
    // Check if placement exists
    if (!window.pklData || !window.pklData.hasPlacement) {
        animateEmptyState();
        return;
    }
    
    // Initialize all features
    init();
    
    function init() {
        animateElements();
        calculateProgress();
        addInteractiveEffects();
        addCopyFeature();
    }
    
    // Calculate and display progress
    function calculateProgress() {
        if (window.pklData.status !== 'aktif') return;
        
        const startDate = new Date(window.pklData.tanggalMulai);
        const endDate = new Date(window.pklData.tanggalSelesai);
        const today = new Date();
        
        // Calculate total days
        const totalDays = Math.ceil((endDate - startDate) / (1000 * 60 * 60 * 24));
        
        // Calculate elapsed days
        const elapsedDays = Math.ceil((today - startDate) / (1000 * 60 * 60 * 24));
        
        // Calculate remaining days
        const remainingDays = Math.ceil((endDate - today) / (1000 * 60 * 60 * 24));
        
        // Calculate percentage
        const percentage = Math.min(Math.max((elapsedDays / totalDays) * 100, 0), 100);
        
        // Update progress bar
        const progressBar = document.getElementById('progressBar');
        const progressPercent = document.getElementById('progressPercent');
        const daysElapsed = document.getElementById('daysElapsed');
        const daysRemaining = document.getElementById('daysRemaining');
        
        if (progressBar && progressPercent) {
            // Animate progress bar
            setTimeout(() => {
                progressBar.style.width = percentage.toFixed(1) + '%';
                progressPercent.textContent = percentage.toFixed(1) + '%';
            }, 500);
            
            // Update day counters
            if (daysElapsed) {
                animateNumber(daysElapsed, 0, elapsedDays, 1500, ' hari berlalu');
            }
            
            if (daysRemaining) {
                animateNumber(daysRemaining, 0, remainingDays, 1500, ' hari tersisa');
            }
        }
    }
    
    // Animate number counting
    function animateNumber(element, start, end, duration, suffix = '') {
        const range = end - start;
        const increment = range / (duration / 16);
        let current = start;
        
        const timer = setInterval(() => {
            current += increment;
            if ((increment > 0 && current >= end) || (increment < 0 && current <= end)) {
                current = end;
                clearInterval(timer);
            }
            element.textContent = Math.floor(current) + suffix;
        }, 16);
    }
    
    // Animate elements on scroll
    function animateElements() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, {
            threshold: 0.1
        });
        
        // Observe info items
        document.querySelectorAll('.info-item').forEach((item, index) => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(20px)';
            item.style.transition = `all 0.5s ease ${index * 0.1}s`;
            observer.observe(item);
        });
        
        // Observe info cards
        document.querySelectorAll('.info-card').forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = `all 0.5s ease ${index * 0.15}s`;
            observer.observe(card);
        });
        
        // Observe timeline items
        document.querySelectorAll('.timeline-item').forEach((item, index) => {
            item.style.opacity = '0';
            item.style.transform = 'translateX(-20px)';
            item.style.transition = `all 0.5s ease ${index * 0.2}s`;
            observer.observe(item);
        });
    }
    
    // Add interactive effects
    function addInteractiveEffects() {
        // Add ripple effect to buttons
        const buttons = document.querySelectorAll('.btn-action, .btn-empty-action');
        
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
        
        // Add hover effect to info items
        document.querySelectorAll('.info-item').forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px) scale(1.02)';
            });
            
            item.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });
        
        // Add parallax effect to header
        const header = document.querySelector('.card-header-custom');
        if (header) {
            document.addEventListener('mousemove', function(e) {
                const x = (e.clientX / window.innerWidth - 0.5) * 20;
                const y = (e.clientY / window.innerHeight - 0.5) * 20;
                
                const logo = header.querySelector('.company-logo');
                if (logo) {
                    logo.style.transform = `translate(${x}px, ${y}px)`;
                }
            });
        }
    }
    
    // Add copy feature for contact info
    function addCopyFeature() {
        const infoValues = document.querySelectorAll('.info-value');
        
        infoValues.forEach(value => {
            // Skip if it's not copyable text (like date or empty)
            const text = value.textContent.trim();
            if (text === '-' || text.length < 3) return;
            
            value.style.cursor = 'pointer';
            value.title = 'Klik untuk menyalin';
            
            value.addEventListener('click', function() {
                const textToCopy = this.textContent.trim();
                
                // Copy to clipboard
                navigator.clipboard.writeText(textToCopy).then(() => {
                    // Show notification
                    showNotification('Disalin: ' + textToCopy);
                    
                    // Visual feedback
                    const originalBg = this.parentElement.style.background;
                    this.parentElement.style.background = 'linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%)';
                    
                    setTimeout(() => {
                        this.parentElement.style.background = originalBg;
                    }, 500);
                }).catch(err => {
                    console.error('Failed to copy:', err);
                    showNotification('Gagal menyalin', 'error');
                });
            });
        });
    }
    
    // Show notification
    function showNotification(message, type = 'success') {
        // Remove existing notification
        const existing = document.querySelector('.notification');
        if (existing) existing.remove();
        
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.innerHTML = `
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
            <span>${message}</span>
        `;
        
        document.body.appendChild(notification);
        
        // Animate in
        setTimeout(() => {
            notification.classList.add('show');
        }, 10);
        
        // Remove after 3 seconds
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }
    
    // Animate empty state
    function animateEmptyState() {
        const emptyState = document.querySelector('.empty-state');
        if (!emptyState) return;
        
        const icon = emptyState.querySelector('.empty-icon');
        if (icon) {
            icon.style.animation = 'bounce 2s infinite';
        }
    }
    
    // Add print functionality
    document.addEventListener('keydown', function(e) {
        // Ctrl/Cmd + P to print
        if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
            e.preventDefault();
            window.print();
        }
    });
    
    // Update time-based content every minute
    setInterval(() => {
        if (window.pklData && window.pklData.status === 'aktif') {
            calculateProgress();
        }
    }, 60000); // Update every minute
    
    // Add smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});

// Add styles for notifications and ripple
const style = document.createElement('style');
style.textContent = `
    .btn-action,
    .btn-empty-action {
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
    
    .notification {
        position: fixed;
        top: 20px;
        right: 20px;
        background: white;
        padding: 16px 24px;
        border-radius: 12px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
        display: flex;
        align-items: center;
        gap: 12px;
        z-index: 9999;
        transform: translateX(400px);
        transition: transform 0.3s ease;
    }
    
    .notification.show {
        transform: translateX(0);
    }
    
    .notification-success {
        border-left: 4px solid #10b981;
    }
    
    .notification-error {
        border-left: 4px solid #ef4444;
    }
    
    .notification i {
        font-size: 20px;
    }
    
    .notification-success i {
        color: #10b981;
    }
    
    .notification-error i {
        color: #ef4444;
    }
    
    .notification span {
        font-weight: 600;
        color: #1a1d2e;
    }
    
    @keyframes bounce {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-20px);
        }
    }
    
    @media print {
        .action-buttons,
        .info-cards-grid {
            display: none;
        }
        
        .main-card {
            box-shadow: none;
            border: 1px solid #e2e8f0;
        }
    }
    
    @media (max-width: 768px) {
        .notification {
            right: 10px;
            left: 10px;
            top: 10px;
        }
    }
`;
document.head.appendChild(style);