// Siswa Dashboard JavaScript - FIXED VERSION

document.addEventListener('DOMContentLoaded', function() {
    initAnimations();
    initButtons();
    initProgressCircle();
});

// Initialize animations for cards and stats
function initAnimations() {
    // Animate stat numbers
    const statNumbers = document.querySelectorAll('.stat-number');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateNumber(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    statNumbers.forEach(stat => {
        observer.observe(stat);
    });

    // Fade-in animation for cards
    const cards = document.querySelectorAll('.stat-card, .content-card, .pkl-status-banner');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });

    // Animate table rows
    const reportRows = document.querySelectorAll('.report-row:not(.report-header)');
    reportRows.forEach((row, index) => {
        row.style.opacity = '0';
        row.style.transform = 'translateX(-20px)';
        
        setTimeout(() => {
            row.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
            row.style.opacity = '1';
            row.style.transform = 'translateX(0)';
        }, 500 + (index * 100));
    });
}

// Animate numbers counting up
function animateNumber(element) {
    const target = parseInt(element.textContent);
    const duration = 1000;
    const increment = target / (duration / 16);
    let current = 0;

    const timer = setInterval(() => {
        current += increment;
        if (current >= target) {
            element.textContent = target;
            clearInterval(timer);
        } else {
            element.textContent = Math.floor(current);
        }
    }, 16);
}

// Initialize progress circle animation
function initProgressCircle() {
    const circle = document.querySelector('.circle');
    if (circle) {
        // Get the percentage from the text
        const percentageText = document.querySelector('.percentage');
        if (percentageText) {
            const percentage = parseFloat(percentageText.textContent);
            
            // Animate the circle
            setTimeout(() => {
                circle.style.strokeDasharray = `${percentage}, 100`;
            }, 500);
        }
    }
}

// Initialize button functionalities
function initButtons() {
    // Refresh button
    const refreshBtn = document.querySelector('.btn-refresh');
    if (refreshBtn) {
        refreshBtn.addEventListener('click', function() {
            const icon = this.querySelector('i');
            icon.style.animation = 'spin 0.5s linear';
            setTimeout(() => {
                icon.style.animation = '';
            }, 500);
        });
    }

    // PERBAIKAN: Quick action buttons - HANYA tambahkan hover effect, JANGAN preventDefault
    const actionButtons = document.querySelectorAll('.action-link');
    actionButtons.forEach(btn => {
        // Hanya tambahkan hover effect
        btn.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
            this.style.boxShadow = '0 8px 16px rgba(0,0,0,0.1)';
        });
        
        btn.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '';
        });
    });

    // View buttons in table
    const viewButtons = document.querySelectorAll('.btn-view');
    viewButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const row = this.closest('.report-row');
            const weekBadge = row.querySelector('.week-badge');
            const week = weekBadge ? weekBadge.textContent : 'Laporan';
            
            showNotification(`Membuka detail ${week}`, 'info');
            
            // Simulate opening modal or navigation
            setTimeout(() => {
                console.log('View report details');
            }, 500);
        });
    });

    // Edit buttons
    const editButtons = document.querySelectorAll('.btn-edit');
    editButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const row = this.closest('.report-row');
            const weekBadge = row.querySelector('.week-badge');
            const week = weekBadge ? weekBadge.textContent : 'Laporan';
            
            showNotification(`Membuka editor untuk ${week}`, 'info');
            
            // Simulate opening edit form
            setTimeout(() => {
                console.log('Edit report');
            }, 500);
        });
    });

    // Download buttons
    const downloadButtons = document.querySelectorAll('.btn-download');
    downloadButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const row = this.closest('.report-row');
            const weekBadge = row.querySelector('.week-badge');
            const week = weekBadge ? weekBadge.textContent : 'Laporan';
            
            showNotification(`Mengunduh ${week}...`, 'success');
            
            // Simulate download
            setTimeout(() => {
                console.log('Download report');
            }, 500);
        });
    });

    // Contact pembimbing button
    const contactBtn = document.querySelector('.btn-contact');
    if (contactBtn) {
        contactBtn.addEventListener('click', function(e) {
            e.preventDefault();
            
            showNotification('Membuka chat dengan pembimbing...', 'info');
            
            // Simulate opening chat
            setTimeout(() => {
                console.log('Open chat with pembimbing');
            }, 500);
        });
    }

    // Add hover effects to report rows
    const reportRows = document.querySelectorAll('.report-row:not(.report-header)');
    reportRows.forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.background = '#f7fafc';
            this.style.transform = 'translateX(5px)';
            this.style.transition = 'all 0.3s ease';
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.background = 'white';
            this.style.transform = 'translateX(0)';
        });
    });
}

// Show notification toast
function showNotification(message, type = 'info') {
    // Remove existing notification
    const existingNotification = document.querySelector('.custom-notification');
    if (existingNotification) {
        existingNotification.remove();
    }

    // Create notification element
    const notification = document.createElement('div');
    notification.className = `custom-notification notification-${type}`;
    
    // Set icon based on type
    let icon = 'fa-info-circle';
    if (type === 'success') icon = 'fa-check-circle';
    if (type === 'error') icon = 'fa-exclamation-circle';
    if (type === 'warning') icon = 'fa-exclamation-triangle';
    
    notification.innerHTML = `
        <i class="fas ${icon}"></i>
        <span>${message}</span>
    `;
    
    // Add to body
    document.body.appendChild(notification);
    
    // Show notification
    setTimeout(() => {
        notification.classList.add('show');
    }, 10);
    
    // Hide and remove notification
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 3000);
}

// Add data labels for responsive table
function addDataLabels() {
    const headers = ['Minggu Ke', 'Tanggal Upload', 'Judul Laporan', 'Status', 'Nilai', 'Aksi'];
    const rows = document.querySelectorAll('.report-row:not(.report-header)');
    
    rows.forEach(row => {
        const cols = row.querySelectorAll('.report-col');
        cols.forEach((col, index) => {
            if (headers[index]) {
                col.setAttribute('data-label', headers[index] + ':');
            }
        });
    });
}

// Initialize on load
addDataLabels();

// Update progress percentage periodically (simulation)
function updateProgress() {
    const percentageElement = document.querySelector('.percentage');
    const circle = document.querySelector('.circle');
    
    if (percentageElement && circle) {
        setInterval(() => {
            let currentPercentage = parseFloat(percentageElement.textContent);
            
            // Simulate small progress increment
            if (Math.random() > 0.7 && currentPercentage < 100) {
                currentPercentage += 0.5;
                percentageElement.textContent = currentPercentage.toFixed(1) + '%';
                circle.style.strokeDasharray = `${currentPercentage}, 100`;
            }
        }, 10000); // Check every 10 seconds
    }
}

// Start progress updates
updateProgress();

// Add custom styles for notifications
const style = document.createElement('style');
style.textContent = `
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    
    .custom-notification {
        position: fixed;
        top: 20px;
        right: 20px;
        background: white;
        padding: 16px 24px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        display: flex;
        align-items: center;
        gap: 12px;
        font-weight: 600;
        z-index: 9999;
        transform: translateX(400px);
        opacity: 0;
        transition: all 0.3s ease;
    }
    
    .custom-notification.show {
        transform: translateX(0);
        opacity: 1;
    }
    
    .notification-success {
        border-left: 4px solid #48bb78;
        color: #22543d;
    }
    
    .notification-success i {
        color: #48bb78;
    }
    
    .notification-error {
        border-left: 4px solid #f56565;
        color: #742a2a;
    }
    
    .notification-error i {
        color: #f56565;
    }
    
    .notification-info {
        border-left: 4px solid #4299e1;
        color: #2c5282;
    }
    
    .notification-info i {
        color: #4299e1;
    }
    
    .notification-warning {
        border-left: 4px solid #ed8936;
        color: #7c2d12;
    }
    
    .notification-warning i {
        color: #ed8936;
    }
    
    .action-link {
        transition: all 0.3s ease;
    }
    
    @media (max-width: 480px) {
        .custom-notification {
            left: 10px;
            right: 10px;
            top: 10px;
        }
    }
`;
document.head.appendChild(style);