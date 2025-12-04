<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-sm-6">
        </div>
        <div class="col-sm-6">
            <a href="<?= base_url('admin/users') ?>" class="btn btn-secondary float-right">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-user-edit"></i> Form Edit User
            </h3>
        </div>
        <div class="card-body">
            <form action="<?= base_url('admin/users/update/' . $user['id']) ?>" method="post" id="userForm">
                <?= form_hidden('csrf_token', $csrf_token) ?>
                
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">
                            Nama <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Email <span class="text-danger">*</span>
                        </label>
                        <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" placeholder="Kosongkan jika tidak diubah">
                        <small class="form-text text-muted">Minimal 8 karakter (kosongkan jika tidak ingin mengubah)</small>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Status <span class="text-danger">*</span>
                        </label>
                        <select class="form-control" name="status" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="active" <?= $user['status'] == 'active' ? 'selected' : '' ?>>Active</option>
                            <option value="inactive" <?= $user['status'] == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="<?= base_url('admin/users') ?>" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
