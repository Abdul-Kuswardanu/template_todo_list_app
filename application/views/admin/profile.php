<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Data profile dari controller atau default
$profile = isset($profile) ? $profile : array();
$profile['name'] = isset($profile['name']) ? $profile['name'] : 'Admin User';
$profile['email'] = isset($profile['email']) ? $profile['email'] : 'admin@example.com';
$profile['phone'] = isset($profile['phone']) ? $profile['phone'] : '081234567890';
$profile['address'] = isset($profile['address']) ? $profile['address'] : 'Jl. Contoh No. 123';
$profile['role'] = isset($profile['role']) ? $profile['role'] : 'Administrator';
$profile['status'] = isset($profile['status']) ? $profile['status'] : 'Aktif';

// Tab aktif (default: profil)
$active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'profil';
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
    
    <div class="card">
        <div class="card-header">
            <ul class="nav nav-tabs card-header-tabs" id="profileTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link <?= $active_tab == 'profil' ? 'active' : '' ?>" id="profil-tab" data-toggle="tab" href="#profil" role="tab" aria-controls="profil" aria-selected="<?= $active_tab == 'profil' ? 'true' : 'false' ?>">
                        <i class="fas fa-user mr-2"></i> Profil
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link <?= $active_tab == 'password' ? 'active' : '' ?>" id="password-tab" data-toggle="tab" href="#password" role="tab" aria-controls="password" aria-selected="<?= $active_tab == 'password' ? 'true' : 'false' ?>">
                        <i class="fas fa-key mr-2"></i> Ganti Password
                    </a>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content" id="profileTabsContent">
                <!-- Tab Profil -->
                <div class="tab-pane fade <?= $active_tab == 'profil' ? 'show active' : '' ?>" id="profil" role="tabpanel" aria-labelledby="profil-tab">
                    <form action="<?= base_url('admin/profile/update') ?>" method="post">
                        <?= form_hidden('csrf_token', $csrf_token) ?>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">
                                    Nama <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($profile['name']) ?>" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    Email <span class="text-danger">*</span>
                                </label>
                                <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($profile['email']) ?>" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">No. Telepon</label>
                                <input type="text" class="form-control" name="phone" value="<?= htmlspecialchars($profile['phone']) ?>">
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    Role <span class="text-danger">*</span>
                                </label>
                                <select class="form-control" name="role" required>
                                    <option value="">-- Pilih Role --</option>
                                    <option value="Administrator" <?= $profile['role'] == 'Administrator' ? 'selected' : '' ?>>Administrator</option>
                                    <option value="Manager" <?= $profile['role'] == 'Manager' ? 'selected' : '' ?>>Manager</option>
                                    <option value="User" <?= $profile['role'] == 'User' ? 'selected' : '' ?>>User</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group" style="flex: 0 0 100%; max-width: 100%;">
                                <label class="form-label">Alamat</label>
                                <textarea class="form-control" name="address" rows="3"><?= htmlspecialchars($profile['address']) ?></textarea>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">
                                    Status <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" value="<?= htmlspecialchars($profile['status']) ?>" readonly>
                                <small class="form-text text-muted">Status aktivasi pengguna</small>
                            </div>
                        </div>

                        <div class="text-right">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Tab Ganti Password -->
                <div class="tab-pane fade <?= $active_tab == 'password' ? 'show active' : '' ?>" id="password" role="tabpanel" aria-labelledby="password-tab">
                    <form action="<?= base_url('admin/profile/change_password') ?>" method="post">
                        <?= form_hidden('csrf_token', $csrf_token) ?>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">
                                    Password Lama <span class="text-danger">*</span>
                                </label>
                                <input type="password" class="form-control" name="old_password" required>
                                <small class="form-text text-muted">Masukkan password lama Anda</small>
                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    Password Baru <span class="text-danger">*</span>
                                </label>
                                <input type="password" class="form-control" name="new_password" id="new_password" required>
                                <small class="form-text text-muted">Minimal 8 karakter</small>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">
                                    Konfirmasi Password Baru <span class="text-danger">*</span>
                                </label>
                                <input type="password" class="form-control" name="confirm_password" id="confirm_password" required>
                                <small class="form-text text-muted">Ulangi password baru</small>
                            </div>
                        </div>

                        <div class="text-right">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-key"></i> Ganti Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Tab functionality (Bootstrap 5 compatible)
document.addEventListener('DOMContentLoaded', function() {
    const tabLinks = document.querySelectorAll('#profileTabs a[data-toggle="tab"]');
    
    tabLinks.forEach(function(link) {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Remove active class from all tabs and panes
            document.querySelectorAll('#profileTabs .nav-link').forEach(function(tab) {
                tab.classList.remove('active');
                tab.setAttribute('aria-selected', 'false');
            });
            
            document.querySelectorAll('.tab-pane').forEach(function(pane) {
                pane.classList.remove('show', 'active');
            });
            
            // Add active class to clicked tab
            this.classList.add('active');
            this.setAttribute('aria-selected', 'true');
            
            // Show corresponding pane
            const targetId = this.getAttribute('href');
            const targetPane = document.querySelector(targetId);
            if (targetPane) {
                targetPane.classList.add('show', 'active');
            }
        });
    });
    
    // Validasi konfirmasi password
    const passwordForm = document.querySelector('form[action*="change_password"]');
    if (passwordForm) {
        passwordForm.addEventListener('submit', function(e) {
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            
            if (newPassword !== confirmPassword) {
                e.preventDefault();
                alert('Password baru dan konfirmasi password tidak sama!');
                return false;
            }
            
            if (newPassword.length < 8) {
                e.preventDefault();
                alert('Password baru minimal 8 karakter!');
                return false;
            }
        });
    }
});
</script>

<style>
.nav-tabs {
    border-bottom: 2px solid #dee2e6;
}

.nav-tabs .nav-link {
    border: none;
    border-bottom: 2px solid transparent;
    color: #6c757d;
    padding: 0.75rem 1.5rem;
    transition: all 0.3s;
}

.nav-tabs .nav-link:hover {
    border-bottom-color: #007bff;
    color: #007bff;
}

.nav-tabs .nav-link.active {
    color: #007bff;
    background-color: transparent;
    border-bottom-color: #007bff;
    font-weight: 600;
}

.tab-content {
    padding-top: 1.5rem;
}

.tab-pane {
    display: none;
}

.tab-pane.show.active {
    display: block;
}
</style>
