<?php
defined('BASEPATH') OR exit('No direct script access allowed');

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

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-folder"></i> Kategori</h2>
        <a href="<?= base_url('todo/category/create') ?>" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Kategori
        </a>
    </div>

    <!-- Categories List -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="fas fa-list"></i> Daftar Kategori
            </h5>
        </div>
        <div class="card-body">
            <?php if (empty($categories)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Belum ada kategori. <a href="<?= base_url('todo/category/create') ?>">Tambah kategori baru</a></p>
                </div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($categories as $category): ?>
                        <div class="col-md-4 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="category-icon me-3" style="width: 50px; height: 50px; background-color: <?= $category['color'] ?>; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-<?= $category['icon'] ?> text-white fa-lg"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h5 class="mb-0"><?= htmlspecialchars($category['name']) ?></h5>
                                            <small class="text-muted"><?= date('d M Y', strtotime($category['created_at'])) ?></small>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <a href="<?= base_url('todo/category/edit/' . $category['id']) ?>" class="btn btn-sm btn-outline-primary flex-fill">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <a href="<?= base_url('todo/category/delete/' . $category['id']) ?>" 
                                           class="btn btn-sm btn-outline-danger flex-fill" 
                                           onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                                            <i class="fas fa-trash"></i> Hapus
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

