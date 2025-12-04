<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$tasks = isset($tasks) ? $tasks : array();
$statistics = isset($statistics) ? $statistics : array('total' => 0, 'pending' => 0, 'completed' => 0);
$current_filter = isset($current_filter) ? $current_filter : 'all';
$categories = isset($categories) ? $categories : array();
?>
<div class="container py-4">
    <!-- Flash Messages -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= $this->session->flashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <?php $this->load->view('inc/components/card', array(
                'title' => 'Total Tasks',
                'value' => $statistics['total'],
                'icon' => 'tasks',
                'color' => 'info'
            )); ?>
        </div>
        <div class="col-md-4">
            <?php $this->load->view('inc/components/card', array(
                'title' => 'Pending',
                'value' => $statistics['pending'],
                'icon' => 'clock',
                'color' => 'warning'
            )); ?>
        </div>
        <div class="col-md-4">
            <?php $this->load->view('inc/components/card', array(
                'title' => 'Completed',
                'value' => $statistics['completed'],
                'icon' => 'check-circle',
                'color' => 'success'
            )); ?>
        </div>
    </div>

    <!-- Filter Tabs -->
    <?php $this->load->view('todo/components/_filter_tabs', array('current_filter' => $current_filter)); ?>

    <!-- Tasks List -->
    <div class="card mt-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">
                <i class="fas fa-list"></i> Daftar Tasks
            </h5>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-success btn-sm" id="doneBtn" disabled>
                    <i class="fas fa-check"></i> Done
                </button>
                <a href="<?= base_url('todo/create') ?>" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Task
                </a>
            </div>
        </div>
        <div class="card-body">
            <?php if (empty($tasks)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Belum ada task.</p>
                </div>
            <?php else: ?>
                <!-- Select All -->
                <div class="mb-3 pb-3 border-bottom">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="selectAllCheckbox">
                        <label class="form-check-label" for="selectAllCheckbox">
                            <strong>Pilih Semua</strong>
                        </label>
                    </div>
                </div>
                
                <div class="list-group" id="tasksList">
                    <?php foreach ($tasks as $task): ?>
                        <?php $this->load->view('todo/components/_task_item', array('task' => $task, 'csrf_token' => $csrf_token)); ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Ensure baseUrl is set
if (typeof window.baseUrl === 'undefined' || !window.baseUrl) {
    window.baseUrl = '<?= base_url() ?>';
}

// Initialize checkbox functionality (fallback if todo.js fails)
(function() {
    'use strict';
    
    function initCheckboxFunctionality() {
        const selectAll = document.getElementById('selectAllCheckbox');
        const doneBtn = document.getElementById('doneBtn');
        const taskCheckboxes = document.querySelectorAll('.task-select-checkbox');
        
        if (!selectAll && !doneBtn && taskCheckboxes.length === 0) {
            return; // No elements found, might not be on the right page
        }
        
        // Prevent double initialization
        if (window.todoCheckboxInitialized) {
            return;
        }
        window.todoCheckboxInitialized = true;
        
        // Select All functionality
        if (selectAll) {
            selectAll.addEventListener('change', function(e) {
                e.stopPropagation();
                const isChecked = this.checked;
                const checkboxes = document.querySelectorAll('.task-select-checkbox:not(:disabled)');
                checkboxes.forEach(cb => cb.checked = isChecked);
                updateDoneBtn();
            });
        }
        
        // Individual checkbox functionality
        taskCheckboxes.forEach(function(cb) {
            cb.addEventListener('change', function(e) {
                e.stopPropagation();
                updateSelectAllState();
                updateDoneBtn();
            });
        });
        
        // Done button functionality
        if (doneBtn) {
            // Flag untuk mencegah double-click
            let isProcessing = false;
            
            doneBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                // Cegah double-click
                if (isProcessing || this.disabled) {
                    return false;
                }
                
                const selected = document.querySelectorAll('.task-select-checkbox:checked:not(:disabled)');
                if (selected.length === 0) {
                    alert('Pilih minimal satu task untuk ditandai selesai');
                    return false;
                }
                
                if (!confirm('Tandai ' + selected.length + ' task sebagai selesai?')) {
                    return false;
                }
                
                // Set flag processing
                isProcessing = true;
                
                const taskIds = Array.from(selected).map(cb => parseInt(cb.value));
                const originalHTML = this.innerHTML;
                this.disabled = true;
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
                
                // Disable semua checkbox untuk mencegah perubahan selama proses
                selected.forEach(cb => cb.disabled = true);
                
                fetch(window.baseUrl + 'todo/mark_done', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({task_ids: taskIds})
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
                        // Reload page immediately
                        window.location.reload();
                    } else {
                        const errorMsg = (data && data.message) ? data.message : 'Gagal menandai task sebagai selesai';
                        alert(errorMsg);
                        // Reset state
                        isProcessing = false;
                        this.disabled = false;
                        this.innerHTML = originalHTML;
                        selected.forEach(cb => cb.disabled = false);
                    }
                })
                .catch(err => {
                    console.error('Error details:', err);
                    let errorMsg = 'Terjadi kesalahan saat menandai task sebagai selesai';
                    if (err.message) {
                        errorMsg += ': ' + err.message;
                    }
                    alert(errorMsg);
                    // Reset state
                    isProcessing = false;
                    this.disabled = false;
                    this.innerHTML = originalHTML;
                    selected.forEach(cb => cb.disabled = false);
                });
                
                return false;
            });
        }
        
        function updateSelectAllState() {
            if (!selectAll) return;
            const all = document.querySelectorAll('.task-select-checkbox:not(:disabled)');
            const checked = document.querySelectorAll('.task-select-checkbox:checked:not(:disabled)');
            if (all.length > 0) {
                selectAll.checked = checked.length === all.length;
                selectAll.indeterminate = checked.length > 0 && checked.length < all.length;
            }
        }
        
        function updateDoneBtn() {
            if (!doneBtn) return;
            const selected = document.querySelectorAll('.task-select-checkbox:checked:not(:disabled)');
            if (selected.length > 0) {
                doneBtn.disabled = false;
                doneBtn.innerHTML = '<i class="fas fa-check"></i> Done (' + selected.length + ')';
            } else {
                doneBtn.disabled = true;
                doneBtn.innerHTML = '<i class="fas fa-check"></i> Done';
            }
        }
        
        // Initial state
        updateSelectAllState();
        updateDoneBtn();
    }
    
    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(initCheckboxFunctionality, 100);
        });
    } else {
        setTimeout(initCheckboxFunctionality, 100);
    }
    
    // Fallback initialization
    setTimeout(initCheckboxFunctionality, 500);
})();
</script>

