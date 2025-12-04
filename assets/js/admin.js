/**
 * Admin Panel JavaScript
 * Sidebar toggle dan localStorage persistence
 */

(function() {
    'use strict';

    // Sidebar Toggle Functionality
    function initSidebarToggle() {
        const pushMenuBtn = document.querySelector('[data-widget="pushmenu"]');
        const body = document.body;
        const sidebarState = localStorage.getItem('sidebar-collapsed');

        // Restore sidebar state
        if (sidebarState === 'true') {
            body.classList.add('sidebar-collapse');
        }

        // Toggle sidebar on button click
        if (pushMenuBtn) {
            pushMenuBtn.addEventListener('click', function(e) {
                e.preventDefault();
                body.classList.toggle('sidebar-collapse');
                
                // Save state to localStorage
                const isCollapsed = body.classList.contains('sidebar-collapse');
                localStorage.setItem('sidebar-collapsed', isCollapsed);
            });
        }
    }

    // Dropdown Toggle (Bootstrap 5 compatible)
    function initDropdowns() {
        const dropdownToggles = document.querySelectorAll('[data-toggle="dropdown"]');
        
        dropdownToggles.forEach(function(toggle) {
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                const dropdown = this.nextElementSibling;
                
                if (dropdown && dropdown.classList.contains('dropdown-menu')) {
                    // Close other dropdowns
                    document.querySelectorAll('.dropdown-menu.show').forEach(function(menu) {
                        if (menu !== dropdown) {
                            menu.classList.remove('show');
                        }
                    });
                    
                    // Toggle current dropdown
                    dropdown.classList.toggle('show');
                }
            });
        });

        // Close dropdowns when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.dropdown')) {
                document.querySelectorAll('.dropdown-menu.show').forEach(function(menu) {
                    menu.classList.remove('show');
                });
            }
        });
    }

    // Modal Toggle (Bootstrap 5 compatible)
    function initModals() {
        const modalTriggers = document.querySelectorAll('[data-toggle="modal"]');
        
        modalTriggers.forEach(function(trigger) {
            trigger.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('data-target') || this.getAttribute('href');
                const modal = document.querySelector(targetId);
                
                if (modal) {
                    modal.classList.add('show');
                    modal.style.display = 'block';
                    document.body.classList.add('modal-open');
                }
            });
        });

        // Close modal on close button click
        document.querySelectorAll('.modal .close, .modal [data-dismiss="modal"]').forEach(function(closeBtn) {
            closeBtn.addEventListener('click', function() {
                const modal = this.closest('.modal');
                if (modal) {
                    modal.classList.remove('show');
                    modal.style.display = 'none';
                    document.body.classList.remove('modal-open');
                }
            });
        });

        // Close modal on backdrop click
        document.querySelectorAll('.modal').forEach(function(modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('show');
                    this.style.display = 'none';
                    document.body.classList.remove('modal-open');
                }
            });
        });
    }

    // Alert Dismiss
    function initAlerts() {
        document.querySelectorAll('.alert-dismissible .close').forEach(function(closeBtn) {
            closeBtn.addEventListener('click', function() {
                const alert = this.closest('.alert');
                if (alert) {
                    alert.classList.remove('show');
                    setTimeout(function() {
                        alert.remove();
                    }, 150);
                }
            });
        });
    }

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            initSidebarToggle();
            initDropdowns();
            initModals();
            initAlerts();
        });
    } else {
        initSidebarToggle();
        initDropdowns();
        initModals();
        initAlerts();
    }
})();

