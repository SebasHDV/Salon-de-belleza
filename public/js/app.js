/**
 * AppSalon - JavaScript General
 * Funcionalidades comunes del sistema
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // ===== Auto-dismiss alerts after 5 seconds =====
    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            if (bsAlert) {
                bsAlert.close();
            }
        }, 5000);
    });

    // ===== Form Validation Visual Feedback =====
    const forms = document.querySelectorAll('form[novalidate]');
    forms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            const inputs = form.querySelectorAll('[required]');
            let isValid = true;

            inputs.forEach(function(input) {
                // Remove previous validation state
                input.classList.remove('is-valid', 'is-invalid');
                
                if (!input.value.trim()) {
                    input.classList.add('is-invalid');
                    isValid = false;
                } else {
                    input.classList.add('is-valid');
                }

                // Email validation
                if (input.type === 'email' && input.value.trim()) {
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailRegex.test(input.value)) {
                        input.classList.remove('is-valid');
                        input.classList.add('is-invalid');
                        isValid = false;
                    }
                }

                // Password minimum length
                if (input.type === 'password' && input.minLength && input.value.length < input.minLength) {
                    input.classList.remove('is-valid');
                    input.classList.add('is-invalid');
                    isValid = false;
                }
            });

            // Check password match
            const password = form.querySelector('#password');
            const password2 = form.querySelector('#password2');
            if (password && password2 && password.value !== password2.value) {
                password2.classList.remove('is-valid');
                password2.classList.add('is-invalid');
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
                // Scroll to first invalid input
                const firstInvalid = form.querySelector('.is-invalid');
                if (firstInvalid) {
                    firstInvalid.focus();
                    firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });

        // Real-time validation feedback on blur
        form.querySelectorAll('input, select, textarea').forEach(function(input) {
            input.addEventListener('blur', function() {
                if (this.hasAttribute('required') && !this.value.trim()) {
                    this.classList.add('is-invalid');
                    this.classList.remove('is-valid');
                } else if (this.value.trim()) {
                    this.classList.remove('is-invalid');
                    this.classList.add('is-valid');
                }
            });

            // Clear validation on input
            input.addEventListener('input', function() {
                this.classList.remove('is-invalid');
            });
        });
    });

    // ===== Confirm Actions =====
    document.querySelectorAll('[data-confirm]').forEach(function(el) {
        el.addEventListener('click', function(e) {
            if (!confirm(this.dataset.confirm)) {
                e.preventDefault();
            }
        });
    });

    // ===== Active Nav Link Highlighting =====
    const currentPath = window.location.pathname + window.location.search;
    document.querySelectorAll('.navbar .nav-link').forEach(function(link) {
        const href = link.getAttribute('href');
        if (href && currentPath.includes(href) && href !== '/appsalon/public/') {
            link.classList.add('active');
            link.style.background = 'rgba(255,255,255,0.15)';
        }
    });

    // ===== Smooth scroll =====
    document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

    // ===== Tooltips initialization =====
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltipTriggerList.forEach(function(tooltipTriggerEl) {
        new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // ===== Number formatting for price inputs =====
    document.querySelectorAll('input[name="precio"]').forEach(function(input) {
        input.addEventListener('blur', function() {
            if (this.value) {
                this.value = parseFloat(this.value).toFixed(2);
            }
        });
    });

    console.log('✂️ AppSalon v1.0.0 - Sistema de Gestión de Citas');
});
