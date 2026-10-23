var AuthValidation = (function () {

    // Regular Expressions
    const patterns = {
        email: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
        uppercase: /[A-Z]/,
        lowercase: /[a-z]/,
        number: /[0-9]/,
        special: /[!@#$%^&*(),.?":{}|<>]/,
        length: /.{8,}/
    };

    function validateEmail(input) {
        const value = input.value.trim();
        const parent = input.parentElement; // .form-floating

        let feedback = parent.querySelector('.invalid-feedback');
        if (!feedback) {
            feedback = document.createElement('div');
            feedback.className = 'invalid-feedback';
            parent.appendChild(feedback);
        }

        if (!value) {
            input.classList.remove('is-valid');
            input.classList.add('is-invalid');
            feedback.textContent = 'Email is required.';
            return false;
        }

        if (!patterns.email.test(value)) {
            input.classList.remove('is-valid');
            input.classList.add('is-invalid');
            feedback.textContent = 'Please enter a valid email address.';
            return false;
        } else {
            input.classList.remove('is-invalid');
            input.classList.add('is-valid');
            return true;
        }
    }

    function calculatePasswordStrength(password) {
        let score = 0;
        if (!password) return 0;
        if (patterns.length.test(password)) score++;
        if (patterns.uppercase.test(password)) score++;
        if (patterns.lowercase.test(password)) score++;
        if (patterns.number.test(password)) score++;
        if (patterns.special.test(password)) score++;
        return score; // Max 5
    }

    function updatePasswordMeter(input, meterBar, reqList) {
        const val = input.value;
        const score = calculatePasswordStrength(val);

        // Show meter if typing
        if (val.length > 0) {
            meterBar.parentElement.style.display = 'block';
            reqList.style.display = 'block';
        } else {
            meterBar.parentElement.style.display = 'none';
            reqList.style.display = 'none';
            input.classList.remove('is-valid', 'is-invalid');
            return;
        }

        // Update requirements list
        const updateReq = (id, valid) => {
            const el = reqList.querySelector(`[data-req="${id}"]`);
            if (el) {
                if (valid) {
                    el.classList.add('valid');
                    el.classList.remove('invalid');
                    el.querySelector('i').className = 'bi bi-check-circle-fill';
                } else {
                    el.classList.remove('valid');
                    // el.classList.add('invalid'); // Optional: don't red them, just keep grey
                    el.querySelector('i').className = 'bi bi-circle';
                }
            }
        };

        updateReq('length', patterns.length.test(val));
        updateReq('upper', patterns.uppercase.test(val));
        updateReq('lower', patterns.lowercase.test(val));
        updateReq('number', patterns.number.test(val));
        updateReq('special', patterns.special.test(val));

        // Update Meter
        let width = 0;
        let colorClass = '';

        if (score <= 1) { width = 20; colorClass = 'strength-weak'; }
        else if (score <= 2) { width = 40; colorClass = 'strength-weak'; }
        else if (score <= 3) { width = 60; colorClass = 'strength-medium'; }
        else if (score <= 4) { width = 80; colorClass = 'strength-strong'; }
        else { width = 100; colorClass = 'strength-very-strong'; }

        meterBar.style.width = width + '%';
        meterBar.className = 'password-strength-meter-fill ' + colorClass;

        // Validity
        const parent = input.parentElement;
        if (score >= 4) {
            input.classList.remove('is-invalid');
            input.classList.add('is-valid');
        } else {
            // Don't mark invalid aggressively while typing unless blured
            // But we can mark invalid if it's clearly weak
        }
    }

    function validateConfirmPassword(passwordInput, confirmInput) {
        const pass = passwordInput.value;
        const conf = confirmInput.value;
        const parent = confirmInput.parentElement;

        let feedback = parent.querySelector('.invalid-feedback');
        if (!feedback) {
            feedback = document.createElement('div');
            feedback.className = 'invalid-feedback';
            parent.appendChild(feedback);
        }

        if (!conf) {
            confirmInput.classList.remove('is-valid', 'is-invalid');
            return false;
        }

        if (pass !== conf) {
            confirmInput.classList.remove('is-valid');
            confirmInput.classList.add('is-invalid');
            feedback.textContent = 'Passwords do not match.';
            return false;
        } else {
            confirmInput.classList.remove('is-invalid');
            confirmInput.classList.add('is-valid');
            return true;
        }
    }

    function initHeader() {
        // Any global inits
    }

    return {
        initSignup: function () {
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const confirmInput = document.getElementById('confirm_password');

            // Requirements List HTML to inject
            const reqHtml = `
                <ul class="password-requirements">
                    <li data-req="length"><i class="bi bi-circle"></i> At least 8 characters</li>
                    <li data-req="upper"><i class="bi bi-circle"></i> At least one uppercase letter</li>
                    <li data-req="lower"><i class="bi bi-circle"></i> At least one lowercase letter</li>
                    <li data-req="number"><i class="bi bi-circle"></i> At least one number</li>
                    <li data-req="special"><i class="bi bi-circle"></i> At least one special character</li>
                </ul>
                <div class="password-strength-meter">
                    <div class="password-strength-meter-fill"></div>
                </div>
            `;

            // Insert Meter after password input
            passwordInput.parentElement.insertAdjacentHTML('beforeend', reqHtml);

            const meterBar = passwordInput.parentElement.querySelector('.password-strength-meter-fill');
            const reqList = passwordInput.parentElement.querySelector('.password-requirements');

            // Listeners
            emailInput.addEventListener('input', () => validateEmail(emailInput));
            emailInput.addEventListener('blur', () => validateEmail(emailInput));

            passwordInput.addEventListener('input', () => {
                updatePasswordMeter(passwordInput, meterBar, reqList);
                if (confirmInput.value) validateConfirmPassword(passwordInput, confirmInput);
            });

            confirmInput.addEventListener('input', () => validateConfirmPassword(passwordInput, confirmInput));
        },

        initSignin: function () {
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');

            emailInput.addEventListener('blur', () => validateEmail(emailInput));

            // Basic empty check for password on blur
            passwordInput.addEventListener('blur', function () {
                if (!this.value) {
                    this.classList.add('is-invalid');
                } else {
                    this.classList.remove('is-invalid');
                }
            });
        }
    };

})();
