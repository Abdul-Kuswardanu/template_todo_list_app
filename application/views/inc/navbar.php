<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$active_menu = isset($active_menu) ? $active_menu : 'dashboard';
$current_filter = isset($current_filter) ? $current_filter : 'all';
?>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
        <!-- Brand -->
        <a class="navbar-brand" href="<?= base_url('todo') ?>">
            <i class="fas fa-tasks"></i> To Do List
        </a>
        
        <!-- Toggle button untuk mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <!-- Navbar Menu - Rata Tengah -->
        <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link <?= $active_menu == 'dashboard' ? 'active' : '' ?>" href="<?= base_url('todo') ?>">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?= in_array($current_filter, ['daily', 'weekly', 'monthly']) ? 'active' : '' ?>" 
                       href="#" id="waktuDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-calendar"></i> Waktu
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="waktuDropdown">
                        <?php
                        // Deteksi apakah dari completed page
                        $is_completed_page = ($active_menu == 'completed');
                        $filter_param = $is_completed_page ? '?from=completed' : '';
                        ?>
                        <li>
                            <a class="dropdown-item <?= $current_filter == 'daily' ? 'active' : '' ?>" 
                               href="<?= base_url('todo/filter/daily' . $filter_param) ?>">
                                <i class="fas fa-calendar-day"></i> Harian
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item <?= $current_filter == 'weekly' ? 'active' : '' ?>" 
                               href="<?= base_url('todo/filter/weekly' . $filter_param) ?>">
                                <i class="fas fa-calendar-week"></i> Mingguan
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item <?= $current_filter == 'monthly' ? 'active' : '' ?>" 
                               href="<?= base_url('todo/filter/monthly' . $filter_param) ?>">
                                <i class="fas fa-calendar-alt"></i> Bulanan
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $active_menu == 'completed' ? 'active' : '' ?>" href="<?= base_url('todo/completed') ?>">
                        <i class="fas fa-check-circle"></i> Selesai
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $active_menu == 'categories' ? 'active' : '' ?>" href="<?= base_url('todo/categories') ?>">
                        <i class="fas fa-folder"></i> Kategori
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

