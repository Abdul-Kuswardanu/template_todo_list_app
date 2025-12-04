<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$type = isset($type) ? $type : 'info'; // success, danger, warning, info
$message = isset($message) ? $message : '';
$dismissible = isset($dismissible) ? $dismissible : true;
$icon = isset($icon) ? $icon : 'info-circle';
?>
<?php if (!empty($message)): ?>
    <div class="alert alert-<?= $type ?> <?= $dismissible ? 'alert-dismissible' : '' ?> fade show" role="alert">
        <?php if (!empty($icon)): ?>
            <i class="fas fa-<?= $icon ?> mr-2"></i>
        <?php endif; ?>
        <?= htmlspecialchars($message) ?>
        <?php if ($dismissible): ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        <?php endif; ?>
    </div>
<?php endif; ?>

