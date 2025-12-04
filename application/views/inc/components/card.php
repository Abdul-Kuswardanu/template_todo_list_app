<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$title = isset($title) ? $title : 'Card Title';
$value = isset($value) ? $value : '0';
$icon = isset($icon) ? $icon : 'info-circle';
$color = isset($color) ? $color : 'primary';
$link = isset($link) ? $link : '#';
?>
<div class="info-box">
    <span class="info-box-icon bg-<?= $color ?> elevation-1">
        <i class="fas fa-<?= $icon ?>"></i>
    </span>
    <div class="info-box-content">
        <span class="info-box-text"><?= $title ?></span>
        <span class="info-box-number"><?= $value ?></span>
    </div>
</div>

