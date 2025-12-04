<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$task = isset($task) ? $task : array();
$csrf_token = isset($csrf_token) ? $csrf_token : '';

$is_completed = ($task['status'] == 'completed');
$priority_colors = array(
    'low' => 'secondary',
    'medium' => 'warning',
    'high' => 'danger'
);
$type_labels = array(
    'daily' => 'Harian',
    'weekly' => 'Mingguan',
    'monthly' => 'Bulanan'
);
?>
<div class="list-group-item task-item <?= $is_completed ? 'completed' : '' ?>" data-task-id="<?= $task['id'] ?>">
    <div class="d-flex align-items-start">
        <!-- Checkbox untuk Select (bukan toggle) -->
        <div class="form-check me-3 mt-1">
            <input class="form-check-input task-select-checkbox" type="checkbox" 
                   name="selected_tasks[]" 
                   value="<?= $task['id'] ?>"
                   data-task-id="<?= $task['id'] ?>"
                   <?= $is_completed ? 'disabled style="cursor: not-allowed;"' : '' ?>>
        </div>
        
        <!-- Task Content -->
        <div class="flex-grow-1">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <h6 class="mb-1 <?= $is_completed ? 'text-decoration-line-through text-muted' : '' ?>">
                        <?= htmlspecialchars($task['title']) ?>
                    </h6>
                    <?php if (!empty($task['description'])): ?>
                        <p class="mb-1 text-muted small <?= $is_completed ? 'text-decoration-line-through' : '' ?>">
                            <?= htmlspecialchars($task['description']) ?>
                        </p>
                    <?php endif; ?>
                </div>
                <div class="ms-3">
                    <!-- Badges -->
                    <span class="badge bg-<?= $priority_colors[$task['priority']] ?> me-1">
                        <?= ucfirst($task['priority']) ?>
                    </span>
                    <span class="badge bg-info me-1">
                        <?= $type_labels[$task['task_type']] ?>
                    </span>
                    <?php if (!empty($task['categories'])): ?>
                        <?php foreach ($task['categories'] as $category): ?>
                            <span class="badge me-1" style="background-color: <?= $category['color'] ?>">
                                <i class="fas fa-<?= $category['icon'] ?? 'folder' ?>"></i> <?= htmlspecialchars($category['name']) ?>
                            </span>
                        <?php endforeach; ?>
                    <?php elseif (!empty($task['category_name'])): ?>
                        <!-- Backward compatibility -->
                        <span class="badge" style="background-color: <?= $task['category_color'] ?>">
                            <i class="fas fa-<?= $task['category_icon'] ?? 'folder' ?>"></i> <?= htmlspecialchars($task['category_name']) ?>
                        </span>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="btn-group btn-group-sm" role="group">
                <a href="<?= base_url('todo/edit/' . $task['id']) ?>" class="btn btn-outline-primary">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <a href="<?= base_url('todo/delete/' . $task['id']) ?>" 
                   class="btn btn-outline-danger" 
                   onclick="return confirm('Yakin ingin menghapus task ini?')">
                    <i class="fas fa-trash"></i> Hapus
                </a>
            </div>
        </div>
    </div>
</div>

