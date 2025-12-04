<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$task = isset($task) ? $task : array();
$categories = isset($categories) ? $categories : array();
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
                        <i class="fas fa-edit"></i> Edit Task
                    </h5>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('todo/update/' . $task['id']) ?>" method="post" id="taskForm">
                        <?= form_hidden('csrf_token', $csrf_token) ?>
                        
                        <!-- Title -->
                        <div class="mb-3">
                            <label for="title" class="form-label">
                                Judul Task <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="title" name="title" 
                                   value="<?= htmlspecialchars($task['title']) ?>" 
                                   placeholder="Masukkan judul task" required maxlength="255">
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="description" name="description" 
                                      rows="3" placeholder="Masukkan deskripsi task (opsional)"><?= htmlspecialchars($task['description']) ?></textarea>
                        </div>

                        <div class="row">
                            <!-- Task Type -->
                            <div class="col-md-6 mb-3">
                                <label for="task_type" class="form-label">
                                    Tipe Task <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="task_type" name="task_type" required>
                                    <option value="">-- Pilih Tipe --</option>
                                    <option value="daily" <?= $task['task_type'] == 'daily' ? 'selected' : '' ?>>Harian</option>
                                    <option value="weekly" <?= $task['task_type'] == 'weekly' ? 'selected' : '' ?>>Mingguan</option>
                                    <option value="monthly" <?= $task['task_type'] == 'monthly' ? 'selected' : '' ?>>Bulanan</option>
                                </select>
                            </div>

                            <!-- Priority -->
                            <div class="col-md-6 mb-3">
                                <label for="priority" class="form-label">
                                    Priority <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="priority" name="priority" required>
                                    <option value="">-- Pilih Priority --</option>
                                    <option value="low" <?= $task['priority'] == 'low' ? 'selected' : '' ?>>Low</option>
                                    <option value="medium" <?= $task['priority'] == 'medium' ? 'selected' : '' ?>>Medium</option>
                                    <option value="high" <?= $task['priority'] == 'high' ? 'selected' : '' ?>>High</option>
                                </select>
                            </div>
                        </div>

                        <!-- Category -->
                        <div class="mb-3">
                            <label for="category_id" class="form-label">Kategori</label>
                            <select class="form-select" id="category_id" name="category_id">
                                <option value="">-- Pilih Kategori (Opsional) --</option>
                                <?php 
                                // Get first category ID for selected (support many-to-many)
                                $selected_category_id = null;
                                if (!empty($task['categories'])) {
                                    $selected_category_id = $task['categories'][0]['id'];
                                } elseif (isset($task['category_id'])) {
                                    $selected_category_id = $task['category_id'];
                                }
                                ?>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= $category['id'] ?>" 
                                            <?= $selected_category_id == $category['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($category['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="<?= base_url('todo') ?>" class="btn btn-secondary">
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

