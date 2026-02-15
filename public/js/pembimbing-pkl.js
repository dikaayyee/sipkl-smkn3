// Pembimbing PKL JavaScript
document.addEventListener('DOMContentLoaded', function() {
    
    // Check if guru exists
    if (!window.guruData || !window.guruData.hasGuru) {
        animateEmptyState();
        return;
    }
    
    // Initialize all features
    init();
    
    function init() {
        animateElements();
        initCopyButtons();
        addInteractiveEffects();
        addHoverEffects();
        addParallaxEffect();
    }
    
    // Initialize copy buttons
    function initCopyButtons() {
        const copyButtons = document.querySelectorAll('.btn-copy');
        
        copyButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.stopPropagation();
                
                const contactItem = this.closest('.contact-item');
                const textToCopy = contactItem.dataset.copy;
                
                if (!textToCopy || textToCopy === '-') return;
                
                // Copy to clipboard
                navigator.clipboard.writeText(textToCopy).then(() => {
                    // Change icon temporarily
                    const icon = this.querySelector('i');
                    const originalIcon = icon.className;
                    icon.className = 'fas fa-check';
                    
                    // Visual feedback
                    this.style.background = 'linear-gradient(135deg, #10b981 0%, #059669 100%)';
                    contactItem.style.transform = 'scale(1.02)';
                    
                    // Show notification
                    showNotification('Berhasil disalin!', 'success');
                    
                    // Reset after delay
                    setTimeout(() => {
                        icon.className = originalIcon;
                        this.style.background = '';
                        contactItem.style.transform = '';
                    }, 2000);
                }).catch(err => {
                    console.error('Failed to copy:', err);
                    showNotification('Gagal menyalin!', 'error');
                });
            });
        });
        
        // Also add click to copy on contact items
        const contactItems = document.querySelectorAll('.contact-item');
        contactItems.forEach(item => {
            if (!item.querySelector('.btn-copy')) {
                item.style.cursor = 'default';
                return;
            }
            
            item.style.cursor = 'pointer';
            item.setAttribute('title', 'Klik untuk menyalin');
            
            item.addEventListener('click', function(e) {
                if (e.target.closest('.btn-copy')) return;
                
                const button = this.querySelector('.btn-copy');
                if (button) button.click();
            });
        });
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
        
        // Observe contact items
        document.querySelectorAll('.contact-item').forEach((item, index) => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(20px)';
            item.style.transition = `all 0.5s ease ${index * 0.1}s`;
            observer.observe(item);
        });
        
        // Observe action buttons
        document.querySelectorAll('.btn-action').forEach((btn, index) => {
            btn.style.opacity = '0';
            btn.style.transform = 'translateY(20px)';
            btn.style.transition = `all 0.5s ease ${index * 0.15}s`;
            observer.observe(btn);
        });
        
        // Observe tip cards
        document.querySelectorAll('.tip-card').forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = `all 0.5s ease ${index * 0.1}s`;
            observer.observe(card);
        });
        
        // Observe info cards
        document.querySelectorAll('.info-card').forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = `all 0.5s ease ${index * 0.2}s`;
            observer.observe(card);
        });
    }
    
    // Add interactive effects
    function addInteractiveEffects() {
        // Add ripple effect to buttons
        const buttons = document.querySelectorAll('.btn-action, .btn-empty-action, .btn-copy');
        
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
        
        // Add shake effect on hover for avatar
        const avatar = document.querySelector('.teacher-avatar');
        if (avatar) {
            avatar.addEventListener('mouseenter', function() {
                this.style.animation = 'shake 0.5s ease';
            });
            
            avatar.addEventListener('animationend', function() {
                this.style.animation = '';
            });
        }
    }
    
    // Add hover effects
    function addHoverEffects() {
        // Hover effect for contact items
        const contactItems = document.querySelectorAll('.contact-item');
        contactItems.forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-8px) scale(1.02)';
            });
            
            item.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });
        
        // Hover effect for info cards
        const infoCards = document.querySelectorAll('.info-card');
        infoCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                const icon = this.querySelector('.info-card-icon');
                if (icon) {
                    icon.style.transform = 'rotate(360deg) scale(1.1)';
                }
            });
            
            card.addEventListener('mouseleave', function() {
                const icon = this.querySelector('.info-card-icon');
                if (icon) {
                    icon.style.transform = 'rotate(0deg) scale(1)';
                }
            });
        });
    }
    
    // Add parallax effect
    function addParallaxEffect() {
        const header = document.querySelector('.teacher-header');
        if (!header) return;
        
        document.addEventListener('mousemove', function(e) {
            const x = (e.clientX / window.innerWidth - 0.5) * 20;
            const y = (e.clientY / window.innerHeight - 0.5) * 20;
            
            const avatar = header.querySelector('.teacher-avatar-section');
            if (avatar) {
                avatar.style.transform = `translate(${x}px, ${y}px)`;
                avatar.style.transition = 'transform 0.3s ease';
            }
        });
    }
    
    // Show notification
    function showNotification(message, type = 'success') {
        // Remove existing notification
        const existing = document.querySelector('.notification');
        if (existing) existing.remove();
        
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        
        const icon = type === 'success' ? 'fa-check-circle' : 
                     type === 'error' ? 'fa-exclamation-circle' : 
                     'fa-info-circle';
        
        notification.innerHTML = `
            <i class="fas ${icon}"></i>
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
        const emptyIcon = document.querySelector('.empty-icon');
        if (emptyIcon) {
            emptyIcon.style.animation = 'bounce 2s infinite';
        }
    }
    
    // Add keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl/Cmd + C to copy first contact
        if ((e.ctrlKey || e.metaKey) && e.key === 'c' && !e.shiftKey) {
            const firstCopyBtn = document.querySelector('.btn-copy');
            if (firstCopyBtn && document.activeElement.tagName !== 'INPUT') {
                e.preventDefault();
                firstCopyBtn.click();
            }
        }
        
        // Ctrl/Cmd + P to print
        if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
            e.preventDefault();
            window.print();
        }
    });
    
    // Add smooth scroll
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
    
    // Add loading effect for action buttons
    const actionButtons = document.querySelectorAll('.btn-action');
    actionButtons.forEach(button => {
        button.addEventListener('click', function() {
            if (this.href.startsWith('mailto:') || this.href.startsWith('tel:')) {
                const originalHTML = this.innerHTML;
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Membuka...</span>';
                
                setTimeout(() => {
                    this.innerHTML = originalHTML;
                }, 1500);
            }
        });
    });
});

// Add styles for effects
const style = document.createElement('style');
style.textContent = `
    .btn-action,
    .btn-empty-action,
    .btn-copy {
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
    
    @keyframes shake {
        0%, 100% { transform: rotate(0deg); }
        25% { transform: rotate(-5deg); }
        75% { transform: rotate(5deg); }
    }
    
    @keyframes bounce {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-20px);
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
    
    .notification-success i {
        color: #10b981;
        font-size: 20px;
    }
    
    .notification-error i {
        color: #ef4444;
        font-size: 20px;
    }
    
    .notification span {
        font-weight: 600;
        color: #1a1d2e;
    }
    
    .info-card-icon {
        transition: transform 0.5s ease;
    }
    
    @media print {
        .action-buttons,
        .tips-section,
        .info-cards {
            display: none !important;
        }
        
        .teacher-card {
            box-shadow: none;
            border: 1px solid #e2e8f0;
        }
        
        .btn-copy {
            display: none !important;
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