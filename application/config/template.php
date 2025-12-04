<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| Template Configuration - AdminLTE
|--------------------------------------------------------------------------
|
| Konfigurasi untuk AdminLTE Template System
| Template menggunakan AdminLTE style dengan Bootstrap 5
|
*/

// Bootstrap version
$config['bootstrap_version'] = '5';

// Base path untuk assets
$config['assets_path'] = 'assets/';

// CSS files untuk AdminLTE
$config['css_files'] = array(
    'vendor/bootstrap5/css/bootstrap.min.css',
    'css/admin.css',
    'css/components.css'
);

// JavaScript files untuk AdminLTE
$config['js_files'] = array(
    'vendor/bootstrap5/js/bootstrap.bundle.min.js',
    'js/admin.js',
    'js/components.js'
);

// Template features (AdminLTE)
$config['template_features'] = array(
    'header_bar' => true,        // Header bar dengan navbar
    'sidebar_collapse' => true,   // Sidebar bisa collapse
    'sidebar_mini' => true,       // Sidebar mini mode
    'breadcrumb' => true,         // Breadcrumb navigation
    'widgets' => true,            // Widget support
    'charts' => true,             // Chart support
);

// Default page title
$config['default_title'] = 'Admin Panel';

// Default active menu
$config['default_active_menu'] = 'dashboard';

