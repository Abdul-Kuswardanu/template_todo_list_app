<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="container-fluid">
    <!-- Info Cards -->
    <div class="row">
        <div class="col-lg-3 col-6">
            <?php $this->load->view('inc/components/card', array(
                'title' => 'Total Users',
                'value' => '150',
                'icon' => 'users',
                'color' => 'primary'
            )); ?>
        </div>
        <div class="col-lg-3 col-6">
            <?php $this->load->view('inc/components/card', array(
                'title' => 'Active Sessions',
                'value' => '45',
                'icon' => 'user-check',
                'color' => 'success'
            )); ?>
        </div>
        <div class="col-lg-3 col-6">
            <?php $this->load->view('inc/components/card', array(
                'title' => 'Pending Tasks',
                'value' => '12',
                'icon' => 'tasks',
                'color' => 'warning'
            )); ?>
        </div>
        <div class="col-lg-3 col-6">
            <?php $this->load->view('inc/components/card', array(
                'title' => 'Messages',
                'value' => '8',
                'icon' => 'envelope',
                'color' => 'info'
            )); ?>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Welcome to Admin Panel</h3>
                </div>
                <div class="card-body">
                    <p>Selamat datang di dashboard admin. Gunakan menu di sidebar untuk navigasi.</p>
                    <p>Dan semoga pekerjaan anda lancar.</p>
                </div>
            </div>
        </div>
    </div>
</div>

