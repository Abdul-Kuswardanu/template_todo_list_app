<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$template_features = isset($template_features) ? $template_features : array();
$breadcrumb = isset($breadcrumb) ? $breadcrumb : array();
$page_title = isset($title) ? $title : 'Dashboard';

// Tampilkan breadcrumb (default true untuk AdminLTE)
$show_breadcrumb = isset($template_features['breadcrumb']) ? $template_features['breadcrumb'] : true;

if ($show_breadcrumb):
?>
<div class="content-header">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-sm-6">
                <h1 class="m-0" style="font-size: 1.5rem; font-weight: 600; color: #2c3e50;"><?= $page_title ?></h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right mb-0">
                    <?php if (empty($breadcrumb)): ?>
                        <li class="breadcrumb-item"><a href="<?= base_url('admin') ?>" style="color: #6c757d;">Home</a></li>
                        <li class="breadcrumb-item active" style="color: #495057;"><?= $page_title ?></li>
                    <?php else: ?>
                        <?php foreach ($breadcrumb as $index => $item): ?>
                            <?php if ($index == count($breadcrumb) - 1): ?>
                                <li class="breadcrumb-item active" style="color: #495057;"><?= $item['title'] ?></li>
                            <?php else: ?>
                                <li class="breadcrumb-item">
                                    <a href="<?= isset($item['url']) ? base_url($item['url']) : '#' ?>" style="color: #6c757d;">
                                        <?= $item['title'] ?>
                                    </a>
                                </li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ol>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

