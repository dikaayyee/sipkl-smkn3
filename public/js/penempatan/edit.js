// Penempatan Edit Form JavaScript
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
        addEditInfoBox();
        addChangeTracking();
        addResetFunctionality();
        styleEditInfo();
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
        iconDiv.innerHTML = '<i class="fas fa-edit"></i>';
        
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
    
    // Add edit info box
    function addEditInfoBox() {
        const form = document.querySelector('form');
        if (!form || document.querySelector('.info-box')) return;
        
        const infoBox = document.createElement('div');
        infoBox.className = 'info-box';
        infoBox.innerHTML = `
            <div class="info-box-icon">
                <i class="fas fa-info-circle"></i>
            </div>
            <div class="info-box-content">
                <h6>Mode Edit</h6>
                <p>Anda sedang mengedit data penempatan PKL. Perubahan yang Anda buat akan menggantikan data yang sudah ada. Pastikan semua informasi sudah benar sebelum menyimpan.</p>
            </div>
        `;
        
        form.insertBefore(infoBox, form.firstChild);
    }
    
    // Enhance buttons
    function enhanceButtons() {
        const form = document.querySelector('form');
        if (!form) return;
        
        const submitBtn = form.querySelector('button[type="submit"]');
        const backBtn = form.querySelector('#btnKembali');
        const resetBtn = form.querySelector('#btnReset');
        
        if (submitBtn || backBtn || resetBtn) {
            const buttonGroup = document.createElement('div');
            buttonGroup.className = 'button-group';
            
            if (submitBtn) {
                submitBtn.innerHTML = '<i class="fas fa-save"></i> Simpan Perubahan';
                buttonGroup.appendChild(submitBtn);
            }
            
            if (backBtn) {
                backBtn.innerHTML = '<i class="fas fa-arrow-left"></i> Kembali';
                buttonGroup.appendChild(backBtn);
            }
            
            if (resetBtn) {
                buttonGroup.appendChild(resetBtn);
            }
            
            // Insert button group
            if (submitBtn && submitBtn.parentNode) {
                submitBtn.parentNode.insertBefore(buttonGroup, submitBtn);
                if (submitBtn) buttonGroup.appendChild(submitBtn);
                if (backBtn) buttonGroup.appendChild(backBtn);
                if (resetBtn) buttonGroup.appendChild(resetBtn);
            }
        }
    }
    
    // Add change tracking
    function addChangeTracking() {
        const form = document.querySelector('form');
        const originalDataEl = document.getElementById('originalData');
        
        if (!form || !originalDataEl) return;
        
        let originalData;
        try {
            originalData = JSON.parse(originalDataEl.value);
        } catch (e) {
            console.error('Error parsing original data:', e);
            return;
        }
        
        let hasChanges = false;
        let isSubmitting = false;
        
        // Track changes
        form.querySelectorAll('input, select, textarea').forEach(field => {
            field.addEventListener('change', function() {
                checkChanges();
            });
        });
        
        function checkChanges() {
            hasChanges = false;
            
            const formData = new FormData(form);
            for (let [key, value] of formData.entries()) {
                if (originalData[key] != value) {
                    hasChanges = true;
                    break;
                }
            }
            
            // Update button text if changes detected
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                if (hasChanges) {
                    submitBtn.innerHTML = '<i class="fas fa-save"></i> Simpan Perubahan';
                    submitBtn.classList.add('has-changes');
                } else {
                    submitBtn.innerHTML = '<i class="fas fa-check"></i> Tidak Ada Perubahan';
                    submitBtn.classList.remove('has-changes');
                }
            }
            
            return hasChanges;
        }
        
        // Export fungsi untuk digunakan di modal
        window.setFormSubmitting = function() {
            isSubmitting = true;
            // Hapus event listener beforeunload saat submit
            window.removeEventListener('beforeunload', beforeUnloadHandler);
        };
        
        // Handle back button
        const backBtn = document.getElementById('btnKembali');
        if (backBtn) {
            backBtn.addEventListener('click', function(e) {
                if (checkChanges() && !isSubmitting) {
                    e.preventDefault();
                    if (confirm('Anda memiliki perubahan yang belum disimpan. Yakin ingin kembali?')) {
                        window.location.href = this.href;
                    }
                }
            });
        }
    }
    
    // Add reset functionality
    function addResetFunctionality() {
        const resetBtn = document.getElementById('btnReset');
        const originalDataEl = document.getElementById('originalData');
        
        if (!resetBtn || !originalDataEl) return;
        
        resetBtn.addEventListener('click', function() {
            if (!confirm('Yakin ingin mereset semua perubahan ke data awal?')) {
                return;
            }
            
            try {
                const originalData = JSON.parse(originalDataEl.value);
                const form = document.querySelector('form');
                
                // Reset all fields to original values
                Object.keys(originalData).forEach(key => {
                    const field = form.querySelector(`[name="${key}"]`);
                    if (field) {
                        field.value = originalData[key];
                        field.classList.remove('is-invalid');
                        
                        // Remove error messages
                        const error = field.parentNode.querySelector('.invalid-feedback');
                        if (error) error.remove();
                    }
                });
                
                showAlert('info', 'Form telah direset ke data awal');
                
                // Update button
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.innerHTML = '<i class="fas fa-check"></i> Tidak Ada Perubahan';
                    submitBtn.classList.remove('has-changes');
                }
            } catch (e) {
                console.error('Error resetting form:', e);
                showAlert('error', 'Gagal mereset form');
            }
        });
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
            document.querySelectorAll('.invalid-feedback:not([class*="d-block"])').forEach(el => {
                el.remove();
            });
            
            // Validate required fields
            const requiredFields = form.querySelectorAll('[required]');
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('is-invalid');
                    
                    if (!field.parentNode.querySelector('.invalid-feedback')) {
                        const error = document.createElement('div');
                        error.className = 'invalid-feedback';
                        error.innerHTML = '<i class="fas fa-exclamation-circle"></i> Field ini wajib diisi';
                        field.parentNode.appendChild(error);
                    }
                }
            });
            
            // Validate dates
            const tanggalMulai = form.querySelector('input[name="tanggal_mulai"]');
            const tanggalSelesai = form.querySelector('input[name="tanggal_selesai"]');
            
            if (tanggalMulai && tanggalSelesai && tanggalMulai.value && tanggalSelesai.value) {
                if (new Date(tanggalSelesai.value) <= new Date(tanggalMulai.value)) {
                    isValid = false;
                    tanggalSelesai.classList.add('is-invalid');
                    
                    if (!tanggalSelesai.parentNode.querySelector('.invalid-feedback')) {
                        const error = document.createElement('div');
                        error.className = 'invalid-feedback';
                        error.innerHTML = '<i class="fas fa-exclamation-circle"></i> Tanggal selesai harus lebih besar dari tanggal mulai';
                        tanggalSelesai.parentNode.appendChild(error);
                    }
                }
            }
            
            if (!isValid) {
                // Scroll to first error
                const firstError = document.querySelector('.is-invalid');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    firstError.focus();
                }
                
                showAlert('error', 'Mohon perbaiki kesalahan pada form!');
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
                    const error = this.parentNode.querySelector('.invalid-feedback:not([class*="d-block"])');
                    if (error) error.remove();
                }
            });
            
            field.addEventListener('input', function() {
                if (this.classList.contains('is-invalid') && this.value.trim()) {
                    this.classList.remove('is-invalid');
                    const error = this.parentNode.querySelector('.invalid-feedback:not([class*="d-block"])');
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
        
        tanggalMulai.addEventListener('change', function() {
            tanggalSelesai.setAttribute('min', this.value);
            
            if (tanggalSelesai.value && new Date(tanggalSelesai.value) <= new Date(this.value)) {
                showAlert('warning', 'Perhatian: Tanggal selesai harus lebih besar dari tanggal mulai');
            }
        });
        
        tanggalSelesai.addEventListener('change', function() {
            if (tanggalMulai.value && new Date(this.value) <= new Date(tanggalMulai.value)) {
                this.classList.add('is-invalid');
                showAlert('error', 'Tanggal selesai harus lebih besar dari tanggal mulai!');
            }
        });
    }
    
    // Style edit info box
    function styleEditInfo() {
        const editInfo = document.querySelector('.edit-info-box');
        if (!editInfo) return;
        
        // Move to after form card
        const formCard = document.querySelector('.form-card');
        if (formCard) {
            formCard.parentNode.insertBefore(editInfo, formCard.nextSibling);
        }
    }
    
    // Show alert
    function showAlert(type, message) {
        const existingAlert = document.querySelector('.alert');
        if (existingAlert && existingAlert.textContent.includes(message)) return;
        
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
            <p>Apakah Anda yakin ingin menyimpan perubahan data penempatan PKL ini?</p>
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
            
            // Set flag SEBELUM submit untuk mencegah beforeunload
            window.isSubmitting = true;
            
            // Show loading state
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner"></span> Menyimpan...';
            }
            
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
    });
});

// Add button change indicator style
const style = document.createElement('style');
style.textContent = `
    .btn.has-changes {
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0%, 100% {
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
        }
        50% {
            box-shadow: 0 4px 20px rgba(16, 185, 129, 0.6);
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
    
    .edit-info-box {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 30px;
        padding: 24px;
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        border: 1px solid #e8ebf0;
    }
    
    .edit-info-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 16px;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 12px;
        border-left: 4px solid #5b6cf5;
    }
    
    .edit-info-item i {
        font-size: 24px;
        color: #5b6cf5;
        flex-shrink: 0;
    }
    
    .edit-info-item div {
        flex: 1;
    }
    
    .edit-info-item small {
        display: block;
        font-size: 12px;
        color: #64748b;
        margin-bottom: 4px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .edit-info-item strong {
        display: block;
        font-size: 15px;
        color: #1a1d2e;
        font-weight: 600;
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
        
        .edit-info-box {
            grid-template-columns: 1fr;
        }
    }
`;
document.head.appendChild(style);