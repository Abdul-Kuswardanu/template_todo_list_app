<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$title = isset($title) ? $title : 'Admin Panel';
$css_files = isset($css_files) ? $css_files : array();
$assets_path = isset($assets_path) ? $assets_path : 'assets/';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?= $title ?></title>
    
    <!-- Bootstrap 5 (CDN - temporary until local file is ready) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome (CDN) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- CSS Files - AdminLTE -->
    <?php
    if (is_array($css_files)) {
        foreach ($css_files as $css_file) {
            echo link_tag(base_url($assets_path . $css_file));
        }
    }
    ?>
    
    <!-- Additional CSS jika ada -->
    <?php if (isset($additional_css)): ?>
        <?php foreach ($additional_css as $css): ?>
            <?php echo link_tag($css); ?>
        <?php endforeach; ?>
    <?php endif; ?>
    
    <style>
        /* Fallback untuk icons jika Font Awesome belum load */
        .nav-icon:before {
            content: "•";
            margin-right: 0.5rem;
        }
    </style>
</head>
<body class="<?= isset($body_class) ? $body_class : 'hold-transition sidebar-mini layout-fixed' ?>">

