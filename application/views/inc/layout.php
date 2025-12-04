<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<?= isset($header_content) ? $header_content : '' ?>
<div class="wrapper">
    <!-- Header Bar (AdminLTE) -->
    <?= isset($header_bar_content) ? $header_bar_content : '' ?>
    
    <!-- Sidebar -->
    <?= isset($sidebar_content) ? $sidebar_content : '' ?>
    
    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <!-- Content Header (Breadcrumb) -->
        <?= isset($content_header) ? $content_header : '' ?>
        
        <!-- Main Content -->
        <section class="content">
            <?= isset($content_view) ? $content_view : '' ?>
        </section>
    </div>
    
    <!-- Footer -->
    <?= isset($footer_content) ? $footer_content : '' ?>
</div>

<?= isset($js_content) ? $js_content : '' ?>

<!-- Additional JavaScript jika ada -->
<?php if (isset($additional_js)): ?>
    <?php foreach ($additional_js as $js): ?>
        <script src="<?= $js ?>"></script>
    <?php endforeach; ?>
<?php endif; ?>
</body>
</html>

