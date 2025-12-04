<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$id = isset($id) ? $id : 'modal-default';
$title = isset($title) ? $title : 'Modal Title';
$content = isset($content) ? $content : '';
$footer = isset($footer) ? $footer : '';
$size = isset($size) ? $size : ''; // '', 'modal-sm', 'modal-lg', 'modal-xl'
?>
<div class="modal fade" id="<?= $id ?>" tabindex="-1" role="dialog">
    <div class="modal-dialog <?= $size ?>" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"><?= htmlspecialchars($title) ?></h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <?= $content ?>
            </div>
            <?php if (!empty($footer)): ?>
                <div class="modal-footer">
                    <?= $footer ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

