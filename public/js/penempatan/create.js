// Penempatan Create Form JavaScript
document.addEventListener('DOMContentLoaded', function() {
    
    // Initialize all features
    init();
    
    function init() {
        restructureHeader();
        wrapFormInCard();
        enhanceFormControls();
        addFormValidation();
        addDateValidation();
        enhanceButtons();
        addInfoBox();
        addAutoSave();
        animateForm();
    }
    
    // Restructure header with icon
    function restructureHeader() {
        const h4 = document.querySelector('.container h4');
        if (!h4) return;
        
        const headerDiv = document.createElement('div');
        headerDiv.className = 'page-header';
        
        const iconDiv = document.createElement('div');
        iconDiv.className = 'page-icon';
        iconDiv.innerHTML = '<i class="fas fa-plus-circle"></i>';
        
        h4.parentNode.insertBefore(headerDiv, h4);
        headerDiv.appendChild(iconDiv);
        headerDiv.appendChild(h4);
    }
    
    // Wrap form in card
    function wrapFormInCard() {
        const form = document.querySelector('form');
        if (!form || form.parentElement.classList.contains('form-card')) return;
        
        const card = document.createElement('div');
        card.className = 'form-card';
        form.parentNode.insertBefore(card, form);
        card.appendChild(form);
    }
    
    // Enhance form controls with icons
    function enhanceFormControls() {
        const formGroups = document.querySelectorAll('.mb-3');
        
        formGroups.forEach(group => {
            group.classList.remove('mb-3');
            group.classList.add('form-group');
            
            const label = group.querySelector('label');
            const input = group.querySelector('input, select, textarea');
            
            if (label && !label.querySelector('i')) {
                let icon = 'fas fa-circle';
                const labelText = label.textContent.toLowerCase();
                
                if (labelText.includes('siswa')) {
                    icon = 'fas fa-user-graduate';
                } else if (labelText.includes('tempat')) {
                    icon = 'fas fa-building';
                } else if (labelText.includes('pembimbing') || labelText.includes('guru')) {
                    icon = 'fas fa-chalkboard-teacher';
                } else if (labelText.includes('tanggal')) {
                    icon = 'fas fa-calendar-alt';
                } else if (labelText.includes('status')) {
                    icon = 'fas fa-info-circle';
                }
                
                const iconEl = document.createElement('i');
                iconEl.className = icon;
                label.insertBefore(iconEl, label.firstChild);
            }
            
            // Add required badge
            if (input && input.hasAttribute('required') && !label.querySelector('.required-badge')) {
                const required = document.createElement('span');
                required.className = 'required-badge';
                required.textContent = '*';
                label.appendChild(required);
            }
        });
        
        // Group date inputs
        const tanggalMulai = document.querySelector('input[name="tanggal_mulai"]');
        const tanggalSelesai = document.querySelector('input[name="tanggal_selesai"]');
        
        if (tanggalMulai && tanggalSelesai) {
            const mulaiGroup = tanggalMulai.closest('.form-group');
            const selesaiGroup = tanggalSelesai.closest('.form-group');
            
            if (mulaiGroup && selesaiGroup && mulaiGroup.nextElementSibling === selesaiGroup) {
                const rowDiv = document.createElement('div');
                rowDiv.className = 'form-row';
                
                mulaiGroup.parentNode.insertBefore(rowDiv, mulaiGroup);
                rowDiv.appendChild(mulaiGroup);
                rowDiv.appendChild(selesaiGroup);
            }
        }
    }
    
    // Add info box
    function addInfoBox() {
        const form = document.querySelector('form');
        if (!form || document.querySelector('.info-box')) return;
        
        const infoBox = document.createElement('div');
        infoBox.className = 'info-box';
        infoBox.innerHTML = `
            <div class="info-box-icon">
                <i class="fas fa-lightbulb"></i>
            </div>
            <div class="info-box-content">
                <h6>Informasi Penting</h6>
                <p>Pastikan semua data yang diisi sudah benar. Tanggal selesai harus lebih besar dari tanggal mulai. Status dapat diubah sesuai dengan kondisi PKL siswa.</p>
            </div>
        `;
        
        form.insertBefore(infoBox, form.firstChild);
    }
    
    // Enhance buttons
    function enhanceButtons() {
        const form = document.querySelector('form');
        if (!form) return;
        
        const submitBtn = form.querySelector('button[type="submit"]');
        const backBtn = form.querySelector('a[href*="penempatan"]');
        
        if (submitBtn || backBtn) {
            const buttonGroup = document.createElement('div');
            buttonGroup.className = 'button-group';
            
            if (submitBtn) {
                submitBtn.classList.remove('btn-success');
                submitBtn.classList.add('btn', 'btn-success');
                submitBtn.innerHTML = '<i class="fas fa-save"></i> Simpan Data';
                buttonGroup.appendChild(submitBtn);
            }
            
            if (backBtn) {
                backBtn.classList.remove('btn-secondary');
                backBtn.classList.add('btn', 'btn-secondary');
                backBtn.innerHTML = '<i class="fas fa-arrow-left"></i> Kembali';
                buttonGroup.appendChild(backBtn);
            }
            
            // Remove original buttons parent if exists
            if (submitBtn && submitBtn.parentNode) {
                submitBtn.parentNode.insertBefore(buttonGroup, submitBtn);
            } else if (backBtn && backBtn.parentNode) {
                backBtn.parentNode.insertBefore(buttonGroup, backBtn);
            }
            
            if (submitBtn) buttonGroup.appendChild(submitBtn);
            if (backBtn) buttonGroup.appendChild(backBtn);
        }
    }
    
    // Add form validation
    function addFormValidation() {
        const form = document.querySelector('form');
        if (!form) return;
        
        form.addEventListener('submit', function(e) {
            e.preventDefault(); // Prevent default submission
            let isValid = true;
            
            // Clear previous errors
            document.querySelectorAll('.is-invalid').forEach(el => {
                el.classList.remove('is-invalid');
            });
            document.querySelectorAll('.invalid-feedback').forEach(el => {
                el.remove();
            });
            
            // Validate required fields
            const requiredFields = form.querySelectorAll('[required]');
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('is-invalid');
                    
                    const error = document.createElement('div');
                    error.className = 'invalid-feedback';
                    error.innerHTML = '<i class="fas fa-exclamation-circle"></i> Field ini wajib diisi';
                    field.parentNode.appendChild(error);
                }
            });
            
            // Validate dates
            const tanggalMulai = form.querySelector('input[name="tanggal_mulai"]');
            const tanggalSelesai = form.querySelector('input[name="tanggal_selesai"]');
            
            if (tanggalMulai && tanggalSelesai && tanggalMulai.value && tanggalSelesai.value) {
                if (new Date(tanggalSelesai.value) <= new Date(tanggalMulai.value)) {
                    isValid = false;
                    tanggalSelesai.classList.add('is-invalid');
                    
                    const error = document.createElement('div');
                    error.className = 'invalid-feedback';
                    error.innerHTML = '<i class="fas fa-exclamation-circle"></i> Tanggal selesai harus lebih besar dari tanggal mulai';
                    tanggalSelesai.parentNode.appendChild(error);
                }
            }
            
            if (!isValid) {
                // Scroll to first error
                const firstError = document.querySelector('.is-invalid');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    firstError.focus();
                }
                
                // Show alert
                showAlert('error', 'Mohon lengkapi semua field yang wajib diisi!');
            } else {
                // Show custom confirmation modal
                showConfirmationModal(form);
            }
        });
        
        // Real-time validation
        form.querySelectorAll('input, select, textarea').forEach(field => {
            field.addEventListener('blur', function() {
                if (this.hasAttribute('required') && !this.value.trim()) {
                    this.classList.add('is-invalid');
                } else {
                    this.classList.remove('is-invalid');
                    const error = this.parentNode.querySelector('.invalid-feedback');
                    if (error) error.remove();
                }
            });
            
            field.addEventListener('input', function() {
                if (this.classList.contains('is-invalid') && this.value.trim()) {
                    this.classList.remove('is-invalid');
                    const error = this.parentNode.querySelector('.invalid-feedback');
                    if (error) error.remove();
                }
            });
        });
    }
    
    // Add date validation
    function addDateValidation() {
        const tanggalMulai = document.querySelector('input[name="tanggal_mulai"]');
        const tanggalSelesai = document.querySelector('input[name="tanggal_selesai"]');
        
        if (!tanggalMulai || !tanggalSelesai) return;
        
        // Set min date to today
        const today = new Date().toISOString().split('T')[0];
        tanggalMulai.setAttribute('min', today);
        
        tanggalMulai.addEventListener('change', function() {
            tanggalSelesai.setAttribute('min', this.value);
            
            if (tanggalSelesai.value && new Date(tanggalSelesai.value) <= new Date(this.value)) {
                tanggalSelesai.value = '';
                showAlert('warning', 'Tanggal selesai harus diatur ulang karena kurang dari tanggal mulai');
            }
        });
        
        tanggalSelesai.addEventListener('change', function() {
            if (tanggalMulai.value && new Date(this.value) <= new Date(tanggalMulai.value)) {
                this.value = '';
                this.classList.add('is-invalid');
                showAlert('error', 'Tanggal selesai harus lebih besar dari tanggal mulai!');
            }
        });
    }
    
    // Auto-save to localStorage (draft)
    function addAutoSave() {
        const form = document.querySelector('form');
        if (!form) return;
        
        const formId = 'penempatan_draft';
        
        // Load draft
        const draft = localStorage.getItem(formId);
        if (draft) {
            try {
                const data = JSON.parse(draft);
                Object.keys(data).forEach(key => {
                    const field = form.querySelector(`[name="${key}"]`);
                    if (field) field.value = data[key];
                });
                
                showAlert('info', 'Draft formulir telah dimuat');
            } catch (e) {
                console.error('Error loading draft:', e);
            }
        }
        
        // Save draft
        let saveTimeout;
        form.querySelectorAll('input, select, textarea').forEach(field => {
            field.addEventListener('input', function() {
                clearTimeout(saveTimeout);
                saveTimeout = setTimeout(() => {
                    const formData = {};
                    new FormData(form).forEach((value, key) => {
                        formData[key] = value;
                    });
                    localStorage.setItem(formId, JSON.stringify(formData));
                }, 1000);
            });
        });
    }
    
    // Show alert
    function showAlert(type, message) {
        // Remove existing alerts
        document.querySelectorAll('.alert').forEach(el => el.remove());
        
        const alert = document.createElement('div');
        alert.className = `alert alert-${type}`;
        alert.innerHTML = `<i class="fas fa-${type === 'error' ? 'exclamation-circle' : type === 'warning' ? 'exclamation-triangle' : 'info-circle'}"></i> ${message}`;
        
        const formCard = document.querySelector('.form-card');
        if (formCard) {
            formCard.parentNode.insertBefore(alert, formCard);
            
            setTimeout(() => {
                alert.style.transition = 'all 0.3s ease';
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';
                setTimeout(() => alert.remove(), 300);
            }, 5000);
        }
    }
    
    // Show custom confirmation modal
    function showConfirmationModal(form) {
        // Create modal overlay
        const overlay = document.createElement('div');
        overlay.className = 'modal-overlay';
        overlay.id = 'confirmModal';
        
        const modal = document.createElement('div');
        modal.className = 'confirmation-modal';
        modal.innerHTML = `
            <div class="modal-icon">
                <i class="fas fa-question-circle"></i>
            </div>
            <h3>Konfirmasi Penyimpanan</h3>
            <p>Apakah Anda yakin ingin menyimpan data penempatan PKL ini?</p>
            <div class="modal-buttons">
                <button type="button" class="btn-modal btn-cancel" id="btnCancelModal">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button type="button" class="btn-modal btn-confirm" id="btnConfirmModal">
                    <i class="fas fa-check"></i> Ya, Simpan
                </button>
            </div>
        `;
        
        overlay.appendChild(modal);
        document.body.appendChild(overlay);
        
        // Animate modal
        setTimeout(() => {
            overlay.classList.add('show');
        }, 10);
        
        // Handle cancel
        document.getElementById('btnCancelModal').addEventListener('click', function() {
            closeModal();
        });
        
        // Handle confirm
        document.getElementById('btnConfirmModal').addEventListener('click', function() {
            closeModal();
            
            // Show loading state
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner"></span> Menyimpan...';
            }
            
            // Clear draft from localStorage
            localStorage.removeItem('penempatan_draft');
            
            // Submit form normally (not using requestSubmit to avoid re-triggering validation)
            HTMLFormElement.prototype.submit.call(form);
        });
        
        // Close on overlay click
        overlay.addEventListener('click', function(e) {
            if (e.target === overlay) {
                closeModal();
            }
        });
        
        // Close on ESC key
        const escHandler = function(e) {
            if (e.key === 'Escape') {
                closeModal();
                document.removeEventListener('keydown', escHandler);
            }
        };
        document.addEventListener('keydown', escHandler);
        
        function closeModal() {
            overlay.classList.remove('show');
            setTimeout(() => {
                overlay.remove();
            }, 300);
        }
    }
    
    // Show custom confirmation modal
    function showConfirmationModal(form) {
        // Create modal overlay
        const overlay = document.createElement('div');
        overlay.className = 'modal-overlay';
        overlay.id = 'confirmModal';
        
        const modal = document.createElement('div');
        modal.className = 'confirmation-modal';
        modal.innerHTML = `
            <div class="modal-icon">
                <i class="fas fa-question-circle"></i>
            </div>
            <h3>Konfirmasi Penyimpanan</h3>
            <p>Apakah Anda yakin ingin menyimpan data penempatan PKL ini?</p>
            <div class="modal-buttons">
                <button type="button" class="btn-modal btn-cancel" id="btnCancelModal">
                    <i class="fas fa-times"></i> Batal
                </button>
                <button type="button" class="btn-modal btn-confirm" id="btnConfirmModal">
                    <i class="fas fa-check"></i> Ya, Simpan
                </button>
            </div>
        `;
        
        overlay.appendChild(modal);
        document.body.appendChild(overlay);
        
        // Animate modal
        setTimeout(() => {
            overlay.classList.add('show');
        }, 10);
        
        // Handle cancel
        document.getElementById('btnCancelModal').addEventListener('click', function() {
            closeModal();
        });
        
        // Handle confirm
        document.getElementById('btnConfirmModal').addEventListener('click', function() {
            closeModal();
            
            // Show loading state
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner"></span> Menyimpan...';
            }
            
            // Clear draft from localStorage
            localStorage.removeItem('penempatan_draft');
            
            // Submit form
            form.submit();
        });
        
        // Close on overlay click
        overlay.addEventListener('click', function(e) {
            if (e.target === overlay) {
                closeModal();
            }
        });
        
        // Close on ESC key
        document.addEventListener('keydown', function escHandler(e) {
            if (e.key === 'Escape') {
                closeModal();
                document.removeEventListener('keydown', escHandler);
            }
        });
        
        function closeModal() {
            overlay.classList.remove('show');
            setTimeout(() => {
                overlay.remove();
            }, 300);
        }
    }
    
    // Animate form
    function animateForm() {
        const formGroups = document.querySelectorAll('.form-group');
        
        formGroups.forEach((group, index) => {
            group.style.opacity = '0';
            group.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                group.style.transition = 'all 0.4s ease';
                group.style.opacity = '1';
                group.style.transform = 'translateY(0)';
            }, index * 50);
        });
    }
    
    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl/Cmd + S to save
        if ((e.ctrlKey || e.metaKey) && e.key === 's') {
            e.preventDefault();
            const form = document.querySelector('form');
            if (form) form.requestSubmit();
        }
        
        // Escape to go back
        if (e.key === 'Escape') {
            const backBtn = document.querySelector('.btn-secondary');
            if (backBtn) {
                const confirm = window.confirm('Yakin ingin kembali? Perubahan yang belum disimpan akan hilang.');
                if (confirm) backBtn.click();
            }
        }
    });
});

// Add alert styles
const style = document.createElement('style');
style.textContent = `
    .alert {
        padding: 16px 24px;
        border-radius: 12px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        font-weight: 500;
        animation: slideDown 0.4s ease-out;
    }
    
    .alert-error {
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
        color: #991b1b;
        border-left: 4px solid #dc2626;
    }
    
    .alert-warning {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        color: #92400e;
        border-left: 4px solid #f59e0b;
    }
    
    .alert-info {
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        color: #1e40af;
        border-left: 4px solid #3b82f6;
    }
    
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    /* Custom Confirmation Modal */
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(4px);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .modal-overlay.show {
        opacity: 1;
    }
    
    .confirmation-modal {
        background: white;
        border-radius: 20px;
        padding: 40px;
        max-width: 480px;
        width: 90%;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        text-align: center;
        transform: scale(0.9);
        transition: transform 0.3s ease;
    }
    
    .modal-overlay.show .confirmation-modal {
        transform: scale(1);
    }
    
    .modal-icon {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #5b6cf5 0%, #4c5dd8 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 24px;
        box-shadow: 0 8px 20px rgba(91, 108, 245, 0.3);
    }
    
    .modal-icon i {
        font-size: 40px;
        color: white;
    }
    
    .confirmation-modal h3 {
        font-size: 24px;
        font-weight: 700;
        color: #1a1d2e;
        margin-bottom: 12px;
    }
    
    .confirmation-modal p {
        font-size: 15px;
        color: #64748b;
        line-height: 1.6;
        margin-bottom: 32px;
    }
    
    .modal-buttons {
        display: flex;
        gap: 12px;
        justify-content: center;
    }
    
    .btn-modal {
        padding: 14px 32px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 15px;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-family: inherit;
    }
    
    .btn-cancel {
        background: #f1f5f9;
        color: #64748b;
    }
    
    .btn-cancel:hover {
        background: #e2e8f0;
        transform: translateY(-2px);
    }
    
    .btn-confirm {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
    }
    
    .btn-confirm:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.5);
    }
    
    @media (max-width: 768px) {
        .confirmation-modal {
            padding: 32px 24px;
        }
        
        .modal-buttons {
            flex-direction: column;
        }
        
        .btn-modal {
            width: 100%;
            justify-content: center;
        }
    }
`;
document.head.appendChild(style);