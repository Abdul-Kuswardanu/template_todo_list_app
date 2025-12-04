<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$category = isset($category) ? $category : array();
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
                        <i class="fas fa-edit"></i> Edit Kategori
                    </h5>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('todo/category/update/' . $category['id']) ?>" method="post" id="categoryForm">
                        <?= form_hidden('csrf_token', $csrf_token) ?>
                        
                        <!-- Name -->
                        <div class="mb-3">
                            <label for="name" class="form-label">
                                Nama Kategori <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="<?= htmlspecialchars($category['name']) ?>" 
                                   placeholder="Masukkan nama kategori" required maxlength="100">
                        </div>

                        <div class="row">
                            <!-- Color -->
                            <div class="col-md-6 mb-3">
                                <label for="color" class="form-label">Warna</label>
                                <input type="color" class="form-control form-control-color" id="color" name="color" 
                                       value="<?= htmlspecialchars($category['color']) ?>" title="Pilih warna">
                                <small class="form-text text-muted">Warna untuk badge kategori</small>
                            </div>

                            <!-- Icon -->
                            <div class="col-md-6 mb-3">
                                <label for="icon" class="form-label">Icon</label>
                                <select class="form-select" id="icon" name="icon">
                                    <option value="folder" <?= $category['icon'] == 'folder' ? 'selected' : '' ?>>Folder</option>
                                    <option value="briefcase" <?= $category['icon'] == 'briefcase' ? 'selected' : '' ?>>Briefcase (Pekerjaan)</option>
                                    <option value="user" <?= $category['icon'] == 'user' ? 'selected' : '' ?>>User (Personal)</option>
                                    <option value="book" <?= $category['icon'] == 'book' ? 'selected' : '' ?>>Book (Belajar)</option>
                                    <option value="home" <?= $category['icon'] == 'home' ? 'selected' : '' ?>>Home</option>
                                    <option value="shopping-cart" <?= $category['icon'] == 'shopping-cart' ? 'selected' : '' ?>>Shopping Cart</option>
                                    <option value="heart" <?= $category['icon'] == 'heart' ? 'selected' : '' ?>>Heart</option>
                                    <option value="star" <?= $category['icon'] == 'star' ? 'selected' : '' ?>>Star</option>
                                    <option value="tag" <?= $category['icon'] == 'tag' ? 'selected' : '' ?>>Tag</option>
                                    <option value="flag" <?= $category['icon'] == 'flag' ? 'selected' : '' ?>>Flag</option>
                                </select>
                                <small class="form-text text-muted">Icon Font Awesome</small>
                            </div>
                        </div>

                        <!-- Preview -->
                        <div class="mb-3">
                            <label class="form-label">Preview</label>
                            <div class="p-3 border rounded bg-light">
                                <span class="badge" id="preview-badge" style="background-color: <?= htmlspecialchars($category['color']) ?>;">
                                    <i class="fas fa-<?= htmlspecialchars($category['icon']) ?>" id="preview-icon"></i> <span id="preview-name"><?= htmlspecialchars($category['name']) ?></span>
                                </span>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="<?= base_url('todo/categories') ?>" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update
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

