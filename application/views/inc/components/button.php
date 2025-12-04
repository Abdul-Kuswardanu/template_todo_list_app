<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$text = isset($text) ? $text : 'Button';
$type = isset($type) ? $type : 'button';
$class = isset($class) ? $class : 'btn-primary';
$icon = isset($icon) ? $icon : '';
$url = isset($url) ? $url : '#';
$onclick = isset($onclick) ? $onclick : '';
?>
<?php if ($type === 'link'): ?>
    <a href="<?= $url ?>" class="btn <?= $class ?>" <?= !empty($onclick) ? 'onclick="' . $onclick . '"' : '' ?>>
        <?php if (!empty($icon)): ?>
            <i class="fas fa-<?= $icon ?>"></i>
        <?php endif; ?>
        <?= htmlspecialchars($text) ?>
    </a>
<?php else: ?>
    <button type="<?= $type ?>" class="btn <?= $class ?>" <?= !empty($onclick) ? 'onclick="' . $onclick . '"' : '' ?>>
        <?php if (!empty($icon)): ?>
            <i class="fas fa-<?= $icon ?>"></i>
        <?php endif; ?>
        <?= htmlspecialchars($text) ?>
    </button>
<?php endif; ?>

