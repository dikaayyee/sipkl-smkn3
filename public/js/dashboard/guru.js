// Guru Dashboard JavaScript

document.addEventListener('DOMContentLoaded', function() {
    initAnimations();
    initButtons();
    initNotifications();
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
    const cards = document.querySelectorAll('.stat-card, .content-card, .student-card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });

    // Animate progress bars
    const progressBars = document.querySelectorAll('.progress-bar-fill');
    progressBars.forEach((bar, index) => {
        const width = bar.style.width;
        bar.style.width = '0%';
        
        setTimeout(() => {
            bar.style.width = width;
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

    // Approve buttons
    const approveButtons = document.querySelectorAll('.btn-approve');
    approveButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const reportItem = this.closest('.report-item');
            
            // Show confirmation
            if (confirm('Apakah Anda yakin ingin menyetujui laporan ini?')) {
                // Add success animation
                reportItem.style.transition = 'all 0.3s ease';
                reportItem.style.background = '#c6f6d5';
                
                // Show success message
                showNotification('Laporan berhasil disetujui!', 'success');
                
                // Remove item after animation
                setTimeout(() => {
                    reportItem.style.opacity = '0';
                    reportItem.style.transform = 'translateX(-100%)';
                    setTimeout(() => {
                        reportItem.remove();
                        updateReportCount();
                    }, 300);
                }, 1000);
            }
        });
    });

    // View buttons
    const viewButtons = document.querySelectorAll('.btn-view');
    viewButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const reportItem = this.closest('.report-item');
            const studentName = reportItem.querySelector('.report-student').textContent;
            
            showNotification(`Membuka detail laporan ${studentName}...`, 'info');
            
            // Simulate navigation
            setTimeout(() => {
                // window.location.href = '/guru/laporan/detail';
                console.log('Navigate to report detail');
            }, 500);
        });
    });

    // Student detail buttons
    const studentButtons = document.querySelectorAll('.btn-student-action');
    studentButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const studentCard = this.closest('.student-card');
            const studentName = studentCard.querySelector('.student-name').textContent;
            
            showNotification(`Membuka detail siswa ${studentName}...`, 'info');
            
            // Simulate navigation
            setTimeout(() => {
                // window.location.href = '/guru/siswa/detail';
                console.log('Navigate to student detail');
            }, 500);
        });
    });

    // Add schedule button
    const addScheduleBtn = document.querySelector('.btn-add-schedule');
    if (addScheduleBtn) {
        addScheduleBtn.addEventListener('click', function(e) {
            e.preventDefault();
            showNotification('Membuka form jadwal kunjungan...', 'info');
            
            // Simulate modal opening
            setTimeout(() => {
                // Open modal or navigate
                console.log('Open schedule form');
            }, 500);
        });
    }

    // Filter select
    const filterSelect = document.querySelector('.filter-select');
    if (filterSelect) {
        filterSelect.addEventListener('change', function() {
            const value = this.value;
            showNotification(`Memfilter siswa: ${this.options[this.selectedIndex].text}`, 'info');
            
            // Simulate filtering
            filterStudents(value);
        });
    }
}

// Initialize notification system
function initNotifications() {
    const notificationBtn = document.querySelector('.btn-notification');
    if (notificationBtn) {
        notificationBtn.addEventListener('click', function(e) {
            e.preventDefault();
            showNotification('Membuka panel notifikasi...', 'info');
            
            // Reset badge
            const badge = this.querySelector('.notification-badge');
            if (badge) {
                badge.style.animation = 'fadeOut 0.3s ease';
                setTimeout(() => {
                    badge.textContent = '0';
                    badge.style.display = 'none';
                }, 300);
            }
        });
    }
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

// Update report count
function updateReportCount() {
    const reportsList = document.querySelector('.reports-list');
    const reportCount = reportsList ? reportsList.children.length : 0;
    
    // Update stat card
    const reportStatCard = document.querySelectorAll('.stat-card')[1];
    if (reportStatCard) {
        const numberElement = reportStatCard.querySelector('.stat-number');
        if (numberElement) {
            numberElement.textContent = reportCount;
        }
    }
}

// Filter students by location
function filterStudents(filterValue) {
    const studentCards = document.querySelectorAll('.student-card');
    
    studentCards.forEach((card, index) => {
        card.style.transition = 'all 0.3s ease';
        
        if (filterValue === 'all') {
            card.style.display = 'block';
            setTimeout(() => {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 50);
        } else {
            // Simulate filtering logic
            const company = card.querySelector('.student-company').textContent.toLowerCase();
            
            if (company.includes(filterValue)) {
                card.style.display = 'block';
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 50);
            } else {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    card.style.display = 'none';
                }, 300);
            }
        }
    });
}

// Add custom styles for notifications
const style = document.createElement('style');
style.textContent = `
    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    
    @keyframes fadeOut {
        from { opacity: 1; }
        to { opacity: 0; }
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
`;
document.head.appendChild(style);