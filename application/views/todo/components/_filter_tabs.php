<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$current_filter = isset($current_filter) ? $current_filter : 'all';
?>
<ul class="nav nav-tabs" role="tablist">
    <li class="nav-item" role="presentation">
        <a class="nav-link <?= $current_filter == 'all' ? 'active' : '' ?>" href="<?= base_url('todo') ?>">
            <i class="fas fa-list"></i> Semua
        </a>
    </li>
    <?php
    // Deteksi apakah dari completed page
    $is_completed_page = (strpos(current_url(), 'completed') !== false);
    $filter_base = $is_completed_page ? 'todo/filter/' : 'todo/filter/';
    $filter_param = $is_completed_page ? '?from=completed' : '';
    ?>
    <li class="nav-item" role="presentation">
        <a class="nav-link <?= $current_filter == 'daily' ? 'active' : '' ?>" href="<?= base_url($filter_base . 'daily' . $filter_param) ?>">
            <i class="fas fa-calendar-day"></i> Harian
        </a>
    </li>
    <li class="nav-item" role="presentation">
        <a class="nav-link <?= $current_filter == 'weekly' ? 'active' : '' ?>" href="<?= base_url($filter_base . 'weekly' . $filter_param) ?>">
            <i class="fas fa-calendar-week"></i> Mingguan
        </a>
    </li>
    <li class="nav-item" role="presentation">
        <a class="nav-link <?= $current_filter == 'monthly' ? 'active' : '' ?>" href="<?= base_url($filter_base . 'monthly' . $filter_param) ?>">
            <i class="fas fa-calendar-alt"></i> Bulanan
        </a>
    </li>
</ul>

