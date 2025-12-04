<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Admin Controller
 * 
 * Controller untuk halaman admin dengan contoh penggunaan Template library
 */
class Admin extends MY_Controller {
    
    public function __construct() {
        parent::__construct();
    }
    
    /**
     * Dashboard
     */
    public function index() {
        $this->template->set('title', 'Dashboard')
                       ->set('active_menu', 'dashboard')
                       ->render('admin/dashboard');
    }
    
    /**
     * Users - List
     */
    public function users() {
        // Contoh data users (biasanya dari model)
        $data['users'] = array(
            array('id' => 1, 'name' => 'John Doe', 'email' => 'john@example.com', 'status' => 'active'),
            array('id' => 2, 'name' => 'Jane Smith', 'email' => 'jane@example.com', 'status' => 'active'),
            array('id' => 3, 'name' => 'Bob Johnson', 'email' => 'bob@example.com', 'status' => 'inactive'),
        );
        
        // CSRF token untuk form
        $data['csrf_token'] = $this->security->get_csrf_hash();
        
        $this->template->set('title', 'Users')
                       ->set('active_menu', 'users')
                       ->set($data)
                       ->render('admin/users/index');
    }
    
    /**
     * Users - Create Form
     */
    public function create() {
        $data['csrf_token'] = $this->security->get_csrf_hash();
        
        $this->template->set('title', 'Tambah User')
                       ->set('active_menu', 'users')
                       ->set($data)
                       ->render('admin/users/create');
    }
    
    /**
     * Users - Edit Form
     */
    public function edit($id = null) {
        // Contoh data user (biasanya dari model)
        $data['user'] = array(
            'id' => $id ? $id : 1,
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'status' => 'active'
        );
        
        // CSRF token untuk form
        $data['csrf_token'] = $this->security->get_csrf_hash();
        
        $this->template->set('title', 'Edit User')
                       ->set('active_menu', 'users')
                       ->set($data)
                       ->render('admin/users/edit');
    }
    
    /**
     * Profile
     */
    public function profile() {
        // Contoh data profile (biasanya dari session/model)
        $data['profile'] = array(
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'phone' => '081234567890',
            'address' => 'Jl. Contoh No. 123',
            'role' => 'Administrator',
            'status' => 'Aktif'
        );
        
        // CSRF token untuk form
        $data['csrf_token'] = $this->security->get_csrf_hash();
        
        $this->template->set('title', 'Profile')
                       ->set('active_menu', 'profile')
                       ->set($data)
                       ->render('admin/profile');
    }
    
    /**
     * Pengaturan
     */
    public function pengaturan() {
        // Contoh data pengaturan (biasanya dari model/config)
        $data['settings'] = array(
            'site_name' => 'Admin Panel',
            'site_email' => 'admin@example.com',
            'maintenance_mode' => false,
            'max_upload_size' => '5MB'
        );
        
        // CSRF token untuk form
        $data['csrf_token'] = $this->security->get_csrf_hash();
        
        $this->template->set('title', 'Pengaturan')
                       ->set('active_menu', 'pengaturan')
                       ->set($data)
                       ->render('admin/pengaturan');
    }
    
    /**
     * Users - Store (Create)
     */
    public function store() {
        // Validasi CSRF token
        if (!$this->security->get_csrf_hash()) {
            show_error('CSRF token mismatch', 403);
        }
        
        // Validasi input
        $this->load->library('form_validation');
        $this->form_validation->set_rules('name', 'Nama', 'required|trim');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|trim');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[8]');
        $this->form_validation->set_rules('status', 'Status', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            // Jika validasi gagal, kembali ke form create
            $data['csrf_token'] = $this->security->get_csrf_hash();
            $this->template->set('title', 'Tambah User')
                           ->set('active_menu', 'users')
                           ->set($data)
                           ->render('admin/users/create');
        } else {
            // Simpan data (contoh - sesuaikan dengan model jika ada)
            $data = array(
                'name' => $this->input->post('name'),
                'email' => $this->input->post('email'),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'status' => $this->input->post('status'),
                'created_at' => date('Y-m-d H:i:s')
            );
            
            // TODO: Panggil model untuk insert data
            // $this->load->model('User_model');
            // $this->User_model->insert($data);
            
            // Set flash message
            $this->session->set_flashdata('success', 'User berhasil ditambahkan');
            
            // Redirect ke list users
            redirect('admin/users');
        }
    }
    
    /**
     * Users - Update
     */
    public function update($id = null) {
        if (!$id) {
            show_404();
        }
        
        // Validasi CSRF token
        if (!$this->security->get_csrf_hash()) {
            show_error('CSRF token mismatch', 403);
        }
        
        // Validasi input
        $this->load->library('form_validation');
        $this->form_validation->set_rules('name', 'Nama', 'required|trim');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|trim');
        $this->form_validation->set_rules('status', 'Status', 'required');
        
        // Password optional (hanya validasi jika diisi)
        if ($this->input->post('password')) {
            $this->form_validation->set_rules('password', 'Password', 'min_length[8]');
        }
        
        if ($this->form_validation->run() == FALSE) {
            // Jika validasi gagal, kembali ke form edit
            $data['user'] = array(
                'id' => $id,
                'name' => $this->input->post('name'),
                'email' => $this->input->post('email'),
                'status' => $this->input->post('status')
            );
            $data['csrf_token'] = $this->security->get_csrf_hash();
            
            $this->template->set('title', 'Edit User')
                           ->set('active_menu', 'users')
                           ->set($data)
                           ->render('admin/users/edit');
        } else {
            // Update data
            $data = array(
                'name' => $this->input->post('name'),
                'email' => $this->input->post('email'),
                'status' => $this->input->post('status'),
                'updated_at' => date('Y-m-d H:i:s')
            );
            
            // Update password jika diisi
            if ($this->input->post('password')) {
                $data['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
            }
            
            // TODO: Panggil model untuk update data
            // $this->load->model('User_model');
            // $this->User_model->update($id, $data);
            
            // Set flash message
            $this->session->set_flashdata('success', 'User berhasil diupdate');
            
            // Redirect ke list users
            redirect('admin/users');
        }
    }
    
    /**
     * Users - Delete
     */
    public function delete($id = null) {
        if (!$id) {
            show_404();
        }
        
        // TODO: Panggil model untuk delete data
        // $this->load->model('User_model');
        // $this->User_model->delete($id);
        
        // Set flash message
        $this->session->set_flashdata('success', 'User berhasil dihapus');
        
        // Redirect ke list users
        redirect('admin/users');
    }
    
    /**
     * Profile - Update
     */
    public function profile_update() {
        // Validasi CSRF token
        if (!$this->security->get_csrf_hash()) {
            show_error('CSRF token mismatch', 403);
        }
        
        // Validasi input
        $this->load->library('form_validation');
        $this->form_validation->set_rules('name', 'Nama', 'required|trim');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|trim');
        $this->form_validation->set_rules('phone', 'No. Telepon', 'trim');
        $this->form_validation->set_rules('role', 'Role', 'required');
        $this->form_validation->set_rules('address', 'Alamat', 'trim');
        
        if ($this->form_validation->run() == FALSE) {
            // Jika validasi gagal, kembali ke profile
            redirect('admin/profile?tab=profil');
        } else {
            // TODO: Update profile data via model
            // $this->load->model('User_model');
            // $data = array(...);
            // $this->User_model->update_profile($data);
            
            $this->session->set_flashdata('success', 'Profile berhasil diupdate');
            redirect('admin/profile?tab=profil');
        }
    }
    
    /**
     * Profile - Change Password
     */
    public function change_password() {
        // Validasi CSRF token
        if (!$this->security->get_csrf_hash()) {
            show_error('CSRF token mismatch', 403);
        }
        
        // Validasi input
        $this->load->library('form_validation');
        $this->form_validation->set_rules('old_password', 'Password Lama', 'required');
        $this->form_validation->set_rules('new_password', 'Password Baru', 'required|min_length[8]');
        $this->form_validation->set_rules('confirm_password', 'Konfirmasi Password', 'required|matches[new_password]');
        
        if ($this->form_validation->run() == FALSE) {
            redirect('admin/profile?tab=password');
        } else {
            $old_password = $this->input->post('old_password');
            $new_password = $this->input->post('new_password');
            
            // TODO: Verifikasi old password dan update via model
            // $this->load->model('User_model');
            // if ($this->User_model->verify_password($old_password)) {
            //     $this->User_model->update_password($new_password);
            //     $this->session->set_flashdata('success', 'Password berhasil diubah');
            // } else {
            //     $this->session->set_flashdata('error', 'Password lama tidak sesuai');
            // }
            
            $this->session->set_flashdata('success', 'Password berhasil diubah');
            redirect('admin/profile?tab=password');
        }
    }
    
    /**
     * Pengaturan - Save
     */
    public function pengaturan_save() {
        // Validasi CSRF token
        if (!$this->security->get_csrf_hash()) {
            show_error('CSRF token mismatch', 403);
        }
        
        // Validasi input
        $this->load->library('form_validation');
        $this->form_validation->set_rules('site_name', 'Nama Situs', 'required|trim');
        $this->form_validation->set_rules('site_email', 'Email Situs', 'required|valid_email|trim');
        
        if ($this->form_validation->run() == FALSE) {
            redirect('admin/pengaturan');
        } else {
            // TODO: Save settings via model
            // $this->load->model('Settings_model');
            // $data = array(...);
            // $this->Settings_model->save($data);
            
            $this->session->set_flashdata('success', 'Pengaturan berhasil disimpan');
            redirect('admin/pengaturan');
        }
    }
}

