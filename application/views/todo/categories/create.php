<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$csrf_token = isset($csrf_token) ? $csrf_token : '';
?>
<div class="container py-4">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <!-- Flash Messages -->
            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= $this->session->flashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-plus"></i> Tambah Kategori Baru
                    </h5>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('todo/category/store') ?>" method="post" id="categoryForm">
                        <?= form_hidden('csrf_token', $csrf_token) ?>
                        
                        <!-- Name -->
                        <div class="mb-3">
                            <label for="name" class="form-label">
                                Nama Kategori <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   placeholder="Masukkan nama kategori" required maxlength="100">
                        </div>

                        <div class="row">
                            <!-- Color -->
                            <div class="col-md-6 mb-3">
                                <label for="color" class="form-label">Warna</label>
                                <input type="color" class="form-control form-control-color" id="color" name="color" 
                                       value="#007bff" title="Pilih warna">
                                <small class="form-text text-muted">Warna untuk badge kategori</small>
                            </div>

                            <!-- Icon -->
                            <div class="col-md-6 mb-3">
                                <label for="icon" class="form-label">Icon</label>
                                <select class="form-select" id="icon" name="icon">
                                    <option value="folder">Folder</option>
                                    <option value="briefcase">Briefcase (Pekerjaan)</option>
                                    <option value="user">User (Personal)</option>
                                    <option value="book">Book (Belajar)</option>
                                    <option value="home">Home</option>
                                    <option value="shopping-cart">Shopping Cart</option>
                                    <option value="heart">Heart</option>
                                    <option value="star">Star</option>
                                    <option value="tag">Tag</option>
                                    <option value="flag">Flag</option>
                                </select>
                                <small class="form-text text-muted">Icon Font Awesome</small>
                            </div>
                        </div>

                        <!-- Preview -->
                        <div class="mb-3">
                            <label class="form-label">Preview</label>
                            <div class="p-3 border rounded bg-light">
                                <span class="badge" id="preview-badge" style="background-color: #007bff;">
                                    <i class="fas fa-folder" id="preview-icon"></i> <span id="preview-name">Nama Kategori</span>
                                </span>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="<?= base_url('todo/categories') ?>" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.getElementById('name');
    const colorInput = document.getElementById('color');
    const iconSelect = document.getElementById('icon');
    const previewBadge = document.getElementById('preview-badge');
    const previewIcon = document.getElementById('preview-icon');
    const previewName = document.getElementById('preview-name');
    
    function updatePreview() {
        previewName.textContent = nameInput.value || 'Nama Kategori';
        previewBadge.style.backgroundColor = colorInput.value;
        previewIcon.className = 'fas fa-' + iconSelect.value;
    }
    
    nameInput.addEventListener('input', updatePreview);
    colorInput.addEventListener('input', updatePreview);
    iconSelect.addEventListener('change', updatePreview);
    
    updatePreview();
});
</script>

