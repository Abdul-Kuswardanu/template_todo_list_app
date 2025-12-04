<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<?php
// Cek apakah ini layout todo atau admin
$is_todo_layout = isset($navbar_content);
?>
<footer class="<?= $is_todo_layout ? 'footer-todo' : 'main-footer' ?>">
    <div class="footer-content">
        <?php if ($is_todo_layout): ?>
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-0">&copy; <?= date('Y') ?> Vramsir De Francoist. All rights reserved.</p>
                    </div>
                    <div class="col-md-6 text-end">
                        <a href="<?= base_url('todo') ?>" class="text-muted me-3">Dashboard</a>
                        <a href="<?= base_url('todo/completed') ?>" class="text-muted me-3">Selesai</a>
                        <a href="<?= base_url('todo/categories') ?>" class="text-muted">Kategori</a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <p>&copy; <?= date('Y') ?> Admin Panel. All rights reserved.</p>
        <?php endif; ?>
    </div>
</footer>

