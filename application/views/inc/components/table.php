<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$headers = isset($headers) ? $headers : array();
$data = isset($data) ? $data : array();
$table_id = isset($id) ? $id : 'data-table';
$table_class = isset($class) ? $class : 'table table-bordered table-striped';
?>
<div class="table-responsive">
    <table id="<?= $table_id ?>" class="<?= $table_class ?>">
        <thead>
            <tr>
                <?php foreach ($headers as $header): ?>
                    <th><?= htmlspecialchars($header) ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($data)): ?>
                <tr>
                    <td colspan="<?= count($headers) ?>" class="text-center">No data available</td>
                </tr>
            <?php else: ?>
                <?php foreach ($data as $row): ?>
                    <tr>
                        <?php foreach ($row as $key => $cell): ?>
                            <?php if ($key !== 'id' || in_array('ID', $headers) || in_array('Id', $headers)): ?>
                                <td><?= htmlspecialchars($cell) ?></td>
                            <?php endif; ?>
                        <?php endforeach; ?>
                        <?php if (isset($row['id'])): ?>
                            <td>
                                <a href="<?= base_url('admin/users/edit/' . $row['id']) ?>" class="btn btn-sm btn-primary edit-user-btn" data-user-id="<?= $row['id'] ?>">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <a href="<?= base_url('admin/users/delete/' . $row['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

