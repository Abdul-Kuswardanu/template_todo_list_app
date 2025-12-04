<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$action = isset($action) ? $action : '#';
$method = isset($method) ? $method : 'post';
$fields = isset($fields) ? $fields : array();
$submit_text = isset($submit_text) ? $submit_text : 'Submit';
$form_id = isset($id) ? $id : 'main-form';
$csrf_token = isset($csrf_token) ? $csrf_token : '';
?>
<form action="<?= $action ?>" method="<?= $method ?>" id="<?= $form_id ?>" data-validate>
    <?php if ($method === 'post'): ?>
        <?php 
        // CSRF token
        if (!empty($csrf_token)) {
            echo form_hidden('csrf_token', $csrf_token);
        }
        ?>
    <?php endif; ?>
    
    <?php foreach ($fields as $field): ?>
        <div class="form-group">
            <label class="form-label">
                <?= isset($field['label']) ? htmlspecialchars($field['label']) : '' ?>
                <?php if (isset($field['required']) && $field['required']): ?>
                    <span class="text-danger">*</span>
                <?php endif; ?>
            </label>
            
            <?php
            $field_type = isset($field['type']) ? $field['type'] : 'text';
            $field_name = isset($field['name']) ? $field['name'] : '';
            $field_value = isset($field['value']) ? $field['value'] : '';
            $field_placeholder = isset($field['placeholder']) ? $field['placeholder'] : '';
            $field_required = isset($field['required']) && $field['required'] ? 'required' : '';
            ?>
            
            <?php if ($field_type === 'select'): ?>
                <select class="form-control" name="<?= $field_name ?>" <?= $field_required ?>>
                    <?php if (isset($field['options'])): ?>
                        <?php foreach ($field['options'] as $opt_value => $opt_label): ?>
                            <option value="<?= $opt_value ?>" <?= ($field_value == $opt_value) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($opt_label) ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            <?php elseif ($field_type === 'textarea'): ?>
                <textarea class="form-control" name="<?= $field_name ?>" <?= $field_required ?> placeholder="<?= $field_placeholder ?>"><?= htmlspecialchars($field_value) ?></textarea>
            <?php elseif ($field_type === 'checkbox'): ?>
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" name="<?= $field_name ?>" value="1" <?= (isset($field['checked']) && $field['checked']) ? 'checked' : '' ?>>
                    <label class="form-check-label"><?= isset($field['label']) ? htmlspecialchars($field['label']) : '' ?></label>
                </div>
            <?php else: ?>
                <input type="<?= $field_type ?>" class="form-control" name="<?= $field_name ?>" value="<?= htmlspecialchars($field_value) ?>" placeholder="<?= $field_placeholder ?>" <?= $field_required ?>>
            <?php endif; ?>
            
            <?php if (isset($field['hint'])): ?>
                <small class="form-text text-muted"><?= htmlspecialchars($field['hint']) ?></small>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
    
    <div class="form-group">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> <?= htmlspecialchars($submit_text) ?>
        </button>
        <?php if (isset($cancel_url)): ?>
            <a href="<?= $cancel_url ?>" class="btn btn-secondary">
                <i class="fas fa-times"></i> Cancel
            </a>
        <?php endif; ?>
    </div>
</form>

