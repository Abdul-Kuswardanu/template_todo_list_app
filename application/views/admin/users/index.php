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
    
    <div class="row mb-3">
        <div class="col-sm-6">
        </div>
        <div class="col-sm-6">
            <a href="<?= base_url('admin/users/create') ?>" class="btn btn-primary float-right">
                <i class="fas fa-plus"></i> Tambah User
            </a>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Daftar Users</h3>
        </div>
        <div class="card-body">
            <?php
            $this->load->view('inc/components/table', array(
                'headers' => array('ID', 'Name', 'Email', 'Status', 'Action'),
                'data' => $users,
                'id' => 'users-table'
            ));
            ?>
        </div>
    </div>
</div>
