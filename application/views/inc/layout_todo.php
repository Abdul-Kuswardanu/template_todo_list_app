<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<?= isset($header_content) ? $header_content : '' ?>
<div class="wrapper-todo">
    <!-- Navbar (Header) -->
    <?= isset($navbar_content) ? $navbar_content : '' ?>
    
    <!-- Main Content -->
    <main class="main-content">
        <?= isset($content_view) ? $content_view : '' ?>
    </main>
    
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

