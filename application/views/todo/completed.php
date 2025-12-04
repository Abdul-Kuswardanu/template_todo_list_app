<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$tasks = isset($tasks) ? $tasks : array();
$filter_date = isset($filter_date) ? $filter_date : '';
$filter_date_from = isset($filter_date_from) ? $filter_date_from : '';
$filter_date_to = isset($filter_date_to) ? $filter_date_to : '';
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
        <h2><i class="fas fa-check-circle text-success"></i> Log Tasks Selesai</h2>
        <a href="<?= base_url('todo') ?>" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    <!-- Filter Tanggal -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="get" action="<?= base_url('todo/completed') ?>" class="row g-3">
                <div class="col-md-4">
                    <label for="date" class="form-label">Filter Tanggal Spesifik</label>
                    <input type="date" class="form-control" id="date" name="date" value="<?= htmlspecialchars($filter_date) ?>">
                </div>
                <div class="col-md-3">
                    <label for="date_from" class="form-label">Dari Tanggal</label>
                    <input type="date" class="form-control" id="date_from" name="date_from" value="<?= htmlspecialchars($filter_date_from) ?>">
                </div>
                <div class="col-md-3">
                    <label for="date_to" class="form-label">Sampai Tanggal</label>
                    <input type="date" class="form-control" id="date_to" name="date_to" value="<?= htmlspecialchars($filter_date_to) ?>">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> Filter
                    </button>
                </div>
            </form>
            <?php if ($filter_date || $filter_date_from || $filter_date_to): ?>
                <div class="mt-2">
                    <a href="<?= base_url('todo/completed') ?>" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-times"></i> Reset Filter
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Tasks List - Log Format -->
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">
                <i class="fas fa-list"></i> Daftar Tasks yang Selesai
            </h5>
        </div>
        <div class="card-body">
            <?php if (empty($tasks)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Belum ada task yang selesai.</p>
                </div>
            <?php else: ?>
                <!-- Log Timeline -->
                <div class="timeline">
                    <?php 
                    $current_date = '';
                    foreach ($tasks as $task): 
                        $completed_date = date('Y-m-d', strtotime($task['completed_at']));
                        $completed_time = date('H:i', strtotime($task['completed_at']));
                        
                        // Group by date
                        if ($current_date != $completed_date):
                            $current_date = $completed_date;
                            $date_label = date('d F Y', strtotime($completed_date));
                            $day_name = date('l', strtotime($completed_date));
                            $day_names = array(
                                'Sunday' => 'Minggu',
                                'Monday' => 'Senin',
                                'Tuesday' => 'Selasa',
                                'Wednesday' => 'Rabu',
                                'Thursday' => 'Kamis',
                                'Friday' => 'Jumat',
                                'Saturday' => 'Sabtu'
                            );
                            $day_name_id = $day_names[$day_name] ?? $day_name;
                    ?>
                        <div class="timeline-date">
                            <h6 class="mb-0">
                                <i class="fas fa-calendar-day"></i> <?= $day_name_id ?>, <?= $date_label ?>
                            </h6>
                        </div>
                    <?php endif; ?>
                    
                    <div class="timeline-item">
                        <div class="timeline-marker">
                            <i class="fas fa-check-circle text-success"></i>
                        </div>
                        <div class="timeline-content">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1"><?= htmlspecialchars($task['title']) ?></h6>
                                    <?php if (!empty($task['description'])): ?>
                                        <p class="mb-1 text-muted small"><?= htmlspecialchars($task['description']) ?></p>
                                    <?php endif; ?>
                                </div>
                                <div class="ms-3 text-end">
                                    <small class="text-muted d-block"><?= $completed_time ?></small>
                                    <span class="badge bg-<?= $task['priority'] == 'high' ? 'danger' : ($task['priority'] == 'medium' ? 'warning' : 'secondary') ?>">
                                        <?= ucfirst($task['priority']) ?>
                                    </span>
                                </div>
                            </div>
                            <div class="d-flex gap-2 flex-wrap">
                                <span class="badge bg-info"><?= ucfirst($task['task_type']) ?></span>
                                <?php if (!empty($task['categories'])): ?>
                                    <?php foreach ($task['categories'] as $category): ?>
                                        <span class="badge" style="background-color: <?= $category['color'] ?>">
                                            <i class="fas fa-<?= $category['icon'] ?? 'folder' ?>"></i> <?= htmlspecialchars($category['name']) ?>
                                        </span>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
