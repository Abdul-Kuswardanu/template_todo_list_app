/**
 * Todo List JavaScript
 * Select tasks dan mark as done
 */

// Set baseUrl untuk JavaScript
if (typeof window.baseUrl === 'undefined' || !window.baseUrl) {
    const path = window.location.pathname;
    const appPath = path.substring(0, path.indexOf('/index.php')) || path.substring(0, path.lastIndexOf('/'));
    window.baseUrl = window.location.origin + appPath + '/';
}

(function() {
    'use strict';
    
    const baseUrl = window.baseUrl;

    // Update Done button state
    function updateDoneButton() {
        const doneBtn = document.getElementById('doneBtn');
        if (!doneBtn) return;
        
        const taskCheckboxes = document.querySelectorAll('.task-select-checkbox:checked:not(:disabled)');
        const count = taskCheckboxes.length;
        
        if (count > 0) {
            doneBtn.disabled = false;
            doneBtn.innerHTML = '<i class="fas fa-check"></i> Done (' + count + ')';
        } else {
            doneBtn.disabled = true;
            doneBtn.innerHTML = '<i class="fas fa-check"></i> Done';
        }
    }

    // Update Select All checkbox state
    function updateSelectAll() {
        const selectAllCheckbox = document.getElementById('selectAllCheckbox');
        if (!selectAllCheckbox) return;
        
        const taskCheckboxes = document.querySelectorAll('.task-select-checkbox:not(:disabled)');
        if (taskCheckboxes.length === 0) return;
        
        const allChecked = Array.from(taskCheckboxes).every(cb => cb.checked);
        const someChecked = Array.from(taskCheckboxes).some(cb => cb.checked);
        
        selectAllCheckbox.checked = allChecked;
        selectAllCheckbox.indeterminate = someChecked && !allChecked;
    }

    // Select All Checkbox
    function initSelectAll() {
        const selectAllCheckbox = document.getElementById('selectAllCheckbox');
        if (!selectAllCheckbox) return;
        
        selectAllCheckbox.addEventListener('change', function(e) {
            e.stopPropagation();
            const isChecked = this.checked;
            const taskCheckboxes = document.querySelectorAll('.task-select-checkbox:not(:disabled)');
            
            taskCheckboxes.forEach(function(checkbox) {
                checkbox.checked = isChecked;
            });
            
            updateDoneButton();
        });
    }

    // Update individual checkboxes
    function initTaskSelect() {
        const taskCheckboxes = document.querySelectorAll('.task-select-checkbox');
        
        taskCheckboxes.forEach(function(checkbox) {
            checkbox.addEventListener('change', function(e) {
                e.stopPropagation();
                updateSelectAll();
                updateDoneButton();
            });
        });
    }

    // Done Button - Mark selected tasks as completed
    function initDoneButton() {
        const doneBtn = document.getElementById('doneBtn');
        if (!doneBtn) return;
        
        // Flag untuk mencegah double-click
        let isProcessing = false;
        
        doneBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            // Cegah double-click
            if (isProcessing || this.disabled) {
                return false;
            }
            
            const selectedCheckboxes = document.querySelectorAll('.task-select-checkbox:checked:not(:disabled)');
            
            if (selectedCheckboxes.length === 0) {
                alert('Pilih minimal satu task untuk ditandai selesai');
                return false;
            }
            
            if (!confirm('Tandai ' + selectedCheckboxes.length + ' task sebagai selesai?')) {
                return false;
            }
            
            // Set flag processing
            isProcessing = true;
            
            // Get selected task IDs
            const taskIds = Array.from(selectedCheckboxes).map(cb => parseInt(cb.value));
            
            // Disable button selama proses
            const originalHTML = this.innerHTML;
            this.disabled = true;
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            
            // Disable semua checkbox untuk mencegah perubahan selama proses
            selectedCheckboxes.forEach(cb => cb.disabled = true);
            
            // AJAX request
            fetch(baseUrl + 'todo/mark_done', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    task_ids: taskIds
                })
            })
            .then(response => {
                // Check if response is ok
                if (!response.ok) {
                    return response.text().then(text => {
                        throw new Error('HTTP ' + response.status + ': ' + text);
                    });
                }
                
                // Try to parse as JSON
                return response.text().then(text => {
                    try {
                        return JSON.parse(text);
                    } catch (e) {
                        console.error('Invalid JSON response:', text);
                        throw new Error('Invalid JSON response from server');
                    }
                });
            })
            .then(data => {
                if (data && data.success) {
                    // Show success message if available
                    if (data.message) {
                        console.log('Success:', data.message);
                    }
                    // Reload page immediately (tidak perlu delay)
                    window.location.reload();
                } else {
                    const errorMsg = (data && data.message) ? data.message : 'Gagal menandai task sebagai selesai';
                    alert(errorMsg);
                    // Reset state
                    isProcessing = false;
                    this.disabled = false;
                    this.innerHTML = originalHTML;
                    selectedCheckboxes.forEach(cb => cb.disabled = false);
                }
            })
            .catch(error => {
                console.error('Error details:', error);
                let errorMsg = 'Terjadi kesalahan saat menandai task sebagai selesai';
                if (error.message) {
                    errorMsg += ': ' + error.message;
                }
                alert(errorMsg);
                // Reset state
                isProcessing = false;
                this.disabled = false;
                this.innerHTML = originalHTML;
                selectedCheckboxes.forEach(cb => cb.disabled = false);
            });
            
            return false;
        });
    }

    // Initialize all functions
    function init() {
        try {
            initSelectAll();
            initTaskSelect();
            initDoneButton();
            updateDoneButton();
            updateSelectAll();
        } catch (error) {
            console.error('Error initializing Todo JS:', error);
        }
    }

    // Initialize when DOM is ready - multiple attempts
    function tryInit() {
        const selectAllCheckbox = document.getElementById('selectAllCheckbox');
        const doneBtn = document.getElementById('doneBtn');
        
        if (selectAllCheckbox || doneBtn) {
            init();
        } else {
            // Retry after 100ms if elements not found yet
            setTimeout(tryInit, 100);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(tryInit, 50);
        });
    } else {
        setTimeout(tryInit, 100);
    }
    
    // Also try after a longer delay as fallback
    setTimeout(function() {
        if (document.getElementById('selectAllCheckbox') || document.getElementById('doneBtn')) {
            init();
        }
    }, 500);
})();
