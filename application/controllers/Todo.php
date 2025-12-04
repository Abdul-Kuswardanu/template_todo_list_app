<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Todo Controller
 * 
 * Controller untuk aplikasi To Do List
 */
class Todo extends MY_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('Todo_model');
        $this->load->model('Category_model');
    }
    
    /**
     * Dashboard - List semua tasks dengan filter
     */
    public function index() {
        $filter_type = $this->input->get('type');
        
        // Get statistics
        $stats = $this->Todo_model->get_statistics($filter_type);
        
        // Get tasks
        $filters = array('status' => 'pending');
        if ($filter_type && in_array($filter_type, ['daily', 'weekly', 'monthly'])) {
            $filters['task_type'] = $filter_type;
        }
        
        $data['tasks'] = $this->Todo_model->get_all($filters);
        $data['statistics'] = $stats;
        $data['current_filter'] = $filter_type ? $filter_type : 'all';
        $data['categories'] = $this->Category_model->get_all();
        $data['csrf_token'] = $this->security->get_csrf_hash();
        
        $this->template->set('title', 'To Do List - Dashboard')
                       ->set('active_menu', 'dashboard')
                       ->set('current_filter', $data['current_filter'])
                       ->set($data)
                       ->render('todo/index', array(), 'todo');
    }
    
    /**
     * Filter tasks by type
     */
    public function filter($type = null) {
        if (!in_array($type, ['daily', 'weekly', 'monthly'])) {
            redirect('todo');
        }
        
        // Cek apakah dari completed page
        $from_completed = $this->input->get('from') == 'completed';
        
        // Get statistics
        $stats = $this->Todo_model->get_statistics($type);
        
        // Get tasks
        $status = $from_completed ? 'completed' : 'pending';
        $data['tasks'] = $this->Todo_model->get_by_type($type, $status);
        $data['statistics'] = $stats;
        $data['current_filter'] = $type;
        $data['categories'] = $this->Category_model->get_all();
        $data['csrf_token'] = $this->security->get_csrf_hash();
        
        // Render sesuai halaman
        if ($from_completed) {
            $this->template->set('title', 'Tasks Selesai - ' . ucfirst($type))
                           ->set('active_menu', 'completed')
                           ->set('current_filter', $type)
                           ->set($data)
                           ->render('todo/completed', array(), 'todo');
        } else {
            $this->template->set('title', 'Tasks ' . ucfirst($type))
                           ->set('active_menu', 'dashboard')
                           ->set('current_filter', $type)
                           ->set($data)
                           ->render('todo/index', array(), 'todo');
        }
    }
    
    /**
     * Form tambah task
     */
    public function create() {
        $data['categories'] = $this->Category_model->get_all();
        $data['csrf_token'] = $this->security->get_csrf_hash();
        
        $this->template->set('title', 'Tambah Task')
                       ->set('active_menu', 'dashboard')
                       ->set($data)
                       ->render('todo/create', array(), 'todo');
    }
    
    /**
     * Simpan task baru
     */
    public function store() {
        // Validasi
        $this->load->library('form_validation');
        $this->form_validation->set_rules('title', 'Judul', 'required|trim|max_length[255]');
        $this->form_validation->set_rules('description', 'Deskripsi', 'trim');
        $this->form_validation->set_rules('task_type', 'Tipe Task', 'required|in_list[daily,weekly,monthly]');
        $this->form_validation->set_rules('priority', 'Priority', 'required|in_list[low,medium,high]');
        $this->form_validation->set_rules('category_id', 'Kategori', 'integer');
        
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('todo/create');
        }
        
        // Prepare data
        $category_id = $this->input->post('category_id');
        $data = array(
            'title' => $this->input->post('title'),
            'description' => $this->input->post('description'),
            'task_type' => $this->input->post('task_type'),
            'priority' => $this->input->post('priority'),
            'status' => 'pending'
        );
        
        // Handle category (support single category_id, convert to array for many-to-many)
        if ($category_id) {
            $data['category_ids'] = array($category_id);
        }
        
        // Insert
        $id = $this->Todo_model->create($data);
        
        if ($id) {
            $this->session->set_flashdata('success', 'Task berhasil ditambahkan');
            redirect('todo');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan task');
            redirect('todo/create');
        }
    }
    
    /**
     * Form edit task
     */
    public function edit($id = null) {
        if (!$id) {
            show_404();
        }
        
        $task = $this->Todo_model->get_by_id($id);
        
        if (!$task) {
            show_404();
        }
        
        $data['task'] = $task;
        $data['categories'] = $this->Category_model->get_all();
        $data['csrf_token'] = $this->security->get_csrf_hash();
        
        $this->template->set('title', 'Edit Task')
                       ->set('active_menu', 'dashboard')
                       ->set($data)
                       ->render('todo/edit', array(), 'todo');
    }
    
    /**
     * Update task
     */
    public function update($id = null) {
        if (!$id) {
            show_404();
        }
        
        // Validasi
        $this->load->library('form_validation');
        $this->form_validation->set_rules('title', 'Judul', 'required|trim|max_length[255]');
        $this->form_validation->set_rules('description', 'Deskripsi', 'trim');
        $this->form_validation->set_rules('task_type', 'Tipe Task', 'required|in_list[daily,weekly,monthly]');
        $this->form_validation->set_rules('priority', 'Priority', 'required|in_list[low,medium,high]');
        $this->form_validation->set_rules('category_id', 'Kategori', 'integer');
        
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('todo/edit/' . $id);
        }
        
        // Prepare data
        $category_id = $this->input->post('category_id');
        $data = array(
            'title' => $this->input->post('title'),
            'description' => $this->input->post('description'),
            'task_type' => $this->input->post('task_type'),
            'priority' => $this->input->post('priority')
        );
        
        // Handle category (support single category_id, convert to array for many-to-many)
        if ($category_id) {
            $data['category_ids'] = array($category_id);
        }
        
        // Update
        if ($this->Todo_model->update($id, $data)) {
            $this->session->set_flashdata('success', 'Task berhasil diupdate');
            redirect('todo');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengupdate task');
            redirect('todo/edit/' . $id);
        }
    }
    
    /**
     * Toggle task status (pending <-> completed) - untuk backward compatibility
     */
    public function toggle_status($id = null) {
        if (!$id) {
            $this->output->set_status_header(400);
            echo json_encode(array('success' => false, 'message' => 'ID tidak valid'));
            return;
        }
        
        if ($this->Todo_model->toggle_status($id)) {
            $task = $this->Todo_model->get_by_id($id);
            $this->output->set_status_header(200);
            echo json_encode(array(
                'success' => true,
                'status' => $task['status'],
                'message' => 'Status berhasil diubah'
            ));
        } else {
            $this->output->set_status_header(400);
            echo json_encode(array('success' => false, 'message' => 'Gagal mengubah status'));
        }
    }
    
    /**
     * Mark multiple tasks as done (completed)
     */
    public function mark_done() {
        // Clear any previous output
        if (ob_get_level() > 0) {
            ob_clean();
        }
        
        // Set output sebagai JSON
        $this->output->set_content_type('application/json');
        
        // Get JSON input
        $raw_input = file_get_contents('php://input');
        $input = json_decode($raw_input, true);
        
        // Validate input
        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->output->set_status_header(400);
            $this->output->set_output(json_encode(array(
                'success' => false, 
                'message' => 'Invalid JSON input'
            )));
            return;
        }
        
        $task_ids = isset($input['task_ids']) ? $input['task_ids'] : array();
        
        if (empty($task_ids) || !is_array($task_ids)) {
            $this->output->set_status_header(400);
            $this->output->set_output(json_encode(array(
                'success' => false, 
                'message' => 'Tidak ada task yang dipilih'
            )));
            return;
        }
        
        $success_count = 0;
        $failed_count = 0;
        $skipped_count = 0;
        
        foreach ($task_ids as $task_id) {
            // Validate task_id
            $task_id = intval($task_id);
            if ($task_id <= 0) {
                $failed_count++;
                continue;
            }
            
            $task = $this->Todo_model->get_by_id($task_id);
            
            // Hanya update jika status masih pending
            if ($task && $task['status'] == 'pending') {
                $data = array(
                    'status' => 'completed',
                    'completed_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                );
                
                if ($this->Todo_model->update($task_id, $data)) {
                    $success_count++;
                } else {
                    $failed_count++;
                }
            } else {
                // Task sudah completed atau tidak ditemukan
                $skipped_count++;
            }
        }
        
        // Jika ada yang berhasil, return success
        if ($success_count > 0) {
            $this->output->set_status_header(200);
            $this->output->set_output(json_encode(array(
                'success' => true,
                'message' => $success_count . ' task berhasil ditandai selesai',
                'success_count' => $success_count,
                'failed_count' => $failed_count,
                'skipped_count' => $skipped_count
            )));
        } 
        // Jika semua task sudah selesai (tidak ada yang failed), anggap sebagai success
        // karena tujuan sudah tercapai (semua task sudah completed)
        else if ($skipped_count > 0 && $failed_count == 0) {
            $this->output->set_status_header(200);
            $this->output->set_output(json_encode(array(
                'success' => true,
                'message' => 'Semua task sudah selesai',
                'success_count' => 0,
                'failed_count' => 0,
                'skipped_count' => $skipped_count
            )));
        }
        // Jika ada yang failed
        else {
            $this->output->set_status_header(400);
            $this->output->set_output(json_encode(array(
                'success' => false,
                'message' => 'Gagal menandai task sebagai selesai. ' . ($skipped_count > 0 ? $skipped_count . ' task sudah selesai atau tidak ditemukan.' : ''),
                'failed_count' => $failed_count,
                'skipped_count' => $skipped_count
            )));
        }
    }
    
    /**
     * Delete task (soft delete)
     */
    public function delete($id = null) {
        if (!$id) {
            show_404();
        }
        
        if ($this->Todo_model->delete($id)) {
            $this->session->set_flashdata('success', 'Task berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus task');
        }
        
        redirect('todo');
    }
    
    /**
     * Halaman tasks yang sudah selesai (completed) - Format Log
     */
    public function completed() {
        $filter_date = $this->input->get('date');
        $filter_date_from = $this->input->get('date_from');
        $filter_date_to = $this->input->get('date_to');
        
        // Get completed tasks dengan filter tanggal
        $filters = array(
            'status' => 'completed',
            'order_by' => 'completed_at',
            'order_dir' => 'DESC'
        );
        
        if ($filter_date) {
            $filters['date'] = $filter_date;
        } elseif ($filter_date_from || $filter_date_to) {
            if ($filter_date_from) {
                $filters['date_from'] = $filter_date_from;
            }
            if ($filter_date_to) {
                $filters['date_to'] = $filter_date_to;
            }
        }
        
        $data['tasks'] = $this->Todo_model->get_all($filters);
        $data['filter_date'] = $filter_date;
        $data['filter_date_from'] = $filter_date_from;
        $data['filter_date_to'] = $filter_date_to;
        $data['categories'] = $this->Category_model->get_all();
        $data['csrf_token'] = $this->security->get_csrf_hash();
        
        $this->template->set('title', 'Log Tasks Selesai')
                       ->set('active_menu', 'completed')
                       ->set($data)
                       ->render('todo/completed', array(), 'todo');
    }
    
    /**
     * Kategori - List semua kategori
     */
    public function categories() {
        $data['categories'] = $this->Category_model->get_all();
        $data['csrf_token'] = $this->security->get_csrf_hash();
        
        $this->template->set('title', 'Kategori')
                       ->set('active_menu', 'categories')
                       ->set($data)
                       ->render('todo/categories/index', array(), 'todo');
    }
    
    /**
     * Kategori - Form tambah kategori
     */
    public function category_create() {
        $data['csrf_token'] = $this->security->get_csrf_hash();
        
        $this->template->set('title', 'Tambah Kategori')
                       ->set('active_menu', 'categories')
                       ->set($data)
                       ->render('todo/categories/create', array(), 'todo');
    }
    
    /**
     * Kategori - Simpan kategori baru
     */
    public function category_store() {
        // Validasi
        $this->load->library('form_validation');
        $this->form_validation->set_rules('name', 'Nama Kategori', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('color', 'Warna', 'trim|max_length[20]');
        $this->form_validation->set_rules('icon', 'Icon', 'trim|max_length[50]');
        
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('todo/category_create');
        }
        
        // Prepare data
        $data = array(
            'name' => $this->input->post('name'),
            'color' => $this->input->post('color') ? $this->input->post('color') : '#007bff',
            'icon' => $this->input->post('icon') ? $this->input->post('icon') : 'folder'
        );
        
        // Insert
        $id = $this->Category_model->create($data);
        
        if ($id) {
            $this->session->set_flashdata('success', 'Kategori berhasil ditambahkan');
            redirect('todo/categories');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan kategori');
            redirect('todo/category_create');
        }
    }
    
    /**
     * Kategori - Form edit kategori
     */
    public function category_edit($id = null) {
        if (!$id) {
            show_404();
        }
        
        $category = $this->Category_model->get_by_id($id);
        
        if (!$category) {
            show_404();
        }
        
        $data['category'] = $category;
        $data['csrf_token'] = $this->security->get_csrf_hash();
        
        $this->template->set('title', 'Edit Kategori')
                       ->set('active_menu', 'categories')
                       ->set($data)
                       ->render('todo/categories/edit', array(), 'todo');
    }
    
    /**
     * Kategori - Update kategori
     */
    public function category_update($id = null) {
        if (!$id) {
            show_404();
        }
        
        // Validasi
        $this->load->library('form_validation');
        $this->form_validation->set_rules('name', 'Nama Kategori', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('color', 'Warna', 'trim|max_length[20]');
        $this->form_validation->set_rules('icon', 'Icon', 'trim|max_length[50]');
        
        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('todo/category_edit/' . $id);
        }
        
        // Prepare data
        $data = array(
            'name' => $this->input->post('name'),
            'color' => $this->input->post('color') ? $this->input->post('color') : '#007bff',
            'icon' => $this->input->post('icon') ? $this->input->post('icon') : 'folder'
        );
        
        // Update
        if ($this->Category_model->update($id, $data)) {
            $this->session->set_flashdata('success', 'Kategori berhasil diupdate');
            redirect('todo/categories');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengupdate kategori');
            redirect('todo/category_edit/' . $id);
        }
    }
    
    /**
     * Kategori - Delete kategori
     */
    public function category_delete($id = null) {
        if (!$id) {
            show_404();
        }
        
        // Cek apakah kategori digunakan oleh task
        $this->db->where('category_id', $id);
        $tasks_count = $this->db->count_all_results('task_categories');
        
        if ($tasks_count > 0) {
            $this->session->set_flashdata('error', 'Kategori tidak bisa dihapus karena masih digunakan oleh ' . $tasks_count . ' task');
        } else {
            if ($this->Category_model->delete($id)) {
                $this->session->set_flashdata('success', 'Kategori berhasil dihapus');
            } else {
                $this->session->set_flashdata('error', 'Gagal menghapus kategori');
            }
        }
        
        redirect('todo/categories');
    }
}

