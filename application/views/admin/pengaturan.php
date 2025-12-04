<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="container-fluid">
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $this->session->flashdata('success') ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= $this->session->flashdata('error') ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>
    
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-cog"></i> Pengaturan Sistem
                    </h3>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('admin/pengaturan/save') ?>" method="post">
                        <?= form_hidden('csrf_token', $csrf_token) ?>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">
                                    Nama Situs <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" name="site_name" value="<?= htmlspecialchars($settings['site_name']) ?>" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    Email Situs <span class="text-danger">*</span>
                                </label>
                                <input type="email" class="form-control" name="site_email" value="<?= htmlspecialchars($settings['site_email']) ?>" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Max Upload Size</label>
                                <input type="text" class="form-control" name="max_upload_size" value="<?= htmlspecialchars($settings['max_upload_size']) ?>">
                                <small class="form-text text-muted">Contoh: 5MB, 10MB</small>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Maintenance Mode</label>
                                <div class="form-check" style="margin-top: 0.5rem;">
                                    <input type="checkbox" class="form-check-input" name="maintenance_mode" id="maintenance_mode" value="1" <?= $settings['maintenance_mode'] ? 'checked' : '' ?>>
                                    <label class="form-check-label" for="maintenance_mode">
                                        Aktifkan Maintenance Mode
                                    </label>
                                </div>
                                <small class="form-text text-muted">Situs akan dalam mode maintenance</small>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Pengaturan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
