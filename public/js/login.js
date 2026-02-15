document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('.login-form');
    const inputs = document.querySelectorAll('.form-input');
    const submitBtn = document.querySelector('.btn-signin');

    // Add floating label effect
    inputs.forEach(input => {
        // Add focus effect
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });

        input.addEventListener('blur', function() {
            if (this.value === '') {
                this.parentElement.classList.remove('focused');
            }
        });

        // Check if input has value on page load
        if (input.value !== '') {
            input.parentElement.classList.add('focused');
        }
    });

    // Form validation
    form.addEventListener('submit', function(e) {
        let isValid = true;
        const username = document.querySelector('input[name="username"]');
        const password = document.querySelector('input[name="password"]');

        // Remove previous error messages
        document.querySelectorAll('.error-message').forEach(el => el.remove());

        // Validate username
        if (username.value.trim() === '') {
            showError(username, 'Username harus diisi');
            isValid = false;
        }

        // Validate password
        if (password.value.trim() === '') {
            showError(password, 'Password harus diisi');
            isValid = false;
        }

        if (!isValid) {
            e.preventDefault();
            return false;
        }

        // Show loading state
        submitBtn.innerHTML = '<span>Loading...</span>';
        submitBtn.disabled = true;
    });

    // Function to show error
    function showError(input, message) {
        const formGroup = input.parentElement;
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message';
        errorDiv.style.color = '#c33';
        errorDiv.style.fontSize = '0.85rem';
        errorDiv.style.marginTop = '5px';
        errorDiv.textContent = message;
        formGroup.appendChild(errorDiv);
        input.classList.add('error');
        input.style.borderColor = '#c33';
    }

    // Clear error on input
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            this.classList.remove('error');
            this.style.borderColor = '';
            const errorMsg = this.parentElement.querySelector('.error-message');
            if (errorMsg) {
                errorMsg.remove();
            }
        });
    });

    // Password visibility toggle
    const passwordInput = document.querySelector('input[name="password"]');
    if (passwordInput) {
        const passwordWrapper = passwordInput.parentElement;
        
        // Create toggle button with emoji
        const toggleBtn = document.createElement('span');
        toggleBtn.className = 'password-toggle';
        toggleBtn.innerHTML = '🙈'; // Monkey covering eyes
        toggleBtn.title = 'Show password';
        
        passwordWrapper.classList.add('password-wrapper');
        passwordWrapper.appendChild(toggleBtn);
        
        toggleBtn.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Change emoji
            if (type === 'text') {
                this.innerHTML = '👁️'; // Open eye
                this.title = 'Hide password';
            } else {
                this.innerHTML = '🙈'; // Monkey covering eyes
                this.title = 'Show password';
            }
        });
    }

    // Auto-dismiss alert after 5 seconds
    const alert = document.querySelector('.alert-error');
    if (alert) {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    }

    // Animate elements on page load
    setTimeout(() => {
        document.querySelector('.login-container').style.opacity = '1';
    }, 100);
});