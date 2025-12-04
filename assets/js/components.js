/**
 * Component Interactions JavaScript
 * JavaScript untuk component-specific interactions
 */

(function() {
    'use strict';

    // Table row click handler
    function initTableInteractions() {
        document.querySelectorAll('table tbody tr').forEach(function(row) {
            row.addEventListener('click', function(e) {
                // Skip if clicking on buttons or links
                if (e.target.tagName === 'BUTTON' || e.target.tagName === 'A' || e.target.closest('button') || e.target.closest('a')) {
                    return;
                }
                
                // Add row selection functionality if needed
                // this.classList.toggle('table-row-selected');
            });
        });
    }

    // Form validation
    function initFormValidation() {
        const forms = document.querySelectorAll('form[data-validate]');
        
        forms.forEach(function(form) {
            form.addEventListener('submit', function(e) {
                const requiredFields = form.querySelectorAll('[required]');
                let isValid = true;
                
                requiredFields.forEach(function(field) {
                    if (!field.value.trim()) {
                        isValid = false;
                        field.classList.add('is-invalid');
                    } else {
                        field.classList.remove('is-invalid');
                    }
                });
                
                if (!isValid) {
                    e.preventDefault();
                    alert('Please fill in all required fields.');
                }
            });
        });
    }

    // Auto-dismiss alerts
    function initAutoDismissAlerts() {
        document.querySelectorAll('.alert[data-auto-dismiss]').forEach(function(alert) {
            const delay = parseInt(alert.getAttribute('data-auto-dismiss')) || 5000;
            
            setTimeout(function() {
                alert.classList.remove('show');
                setTimeout(function() {
                    alert.remove();
                }, 150);
            }, delay);
        });
    }

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            initTableInteractions();
            initFormValidation();
            initAutoDismissAlerts();
        });
    } else {
        initTableInteractions();
        initFormValidation();
        initAutoDismissAlerts();
    }
})();

